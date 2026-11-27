<?php declare(strict_types=1);

/*
 * Jane wraps every generated normalizer in a check of the symfony/http-kernel version:
 *
 *     if (!class_exists(Kernel::class) || (Kernel::MAJOR_VERSION >= 7 || ...)) { typed class } else { legacy class }
 *
 * It uses http-kernel as a proxy for the serializer version, and with http-kernel 8.1+
 * `class_exists(Kernel::class)` is a fatal error when symfony/dependency-injection is not
 * installed (Kernel extends DependencyInjection\Kernel\AbstractKernel). composer.json requires
 * symfony/serializer ^6.4 || ^7.0, so the typed class is always the right one: keep it and
 * drop the check. Runs last in `update-jikan`, on the formatted sources; safe to rerun.
 */

const KERNEL_IMPORT = 'use Symfony\Component\HttpKernel\Kernel;';

$files = new RegexIterator(
    new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__ . '/../src', FilesystemIterator::SKIP_DOTS)),
    '/\.php$/'
);

$patched = 0;
foreach ($files as $file) {
    $path = $file->getPathname();
    $contents = file_get_contents($path);
    if ($contents === false) {
        throw new RuntimeException("Unable to read {$path}.");
    }
    if (!str_contains($contents, 'Kernel::MAJOR_VERSION')) {
        continue;
    }

    $lines = explode("\n", rtrim($contents, "\n"));
    $if = array_keys(array_filter($lines, static fn (string $line): bool => str_starts_with($line, 'if (') && str_contains($line, 'Kernel::MAJOR_VERSION')));
    $else = array_keys($lines, '} else {', true);
    if (count($if) !== 1 || count($else) !== 1 || $if[0] > $else[0] || end($lines) !== '}') {
        throw new RuntimeException("Unexpected Kernel version check layout in {$path}.");
    }

    $head = array_values(array_filter(array_slice($lines, 0, $if[0]), static fn (string $line): bool => $line !== KERNEL_IMPORT));
    $typed = array_map(static function (string $line) use ($path): string {
        if ($line === '') {
            return $line;
        }
        if (!str_starts_with($line, '    ')) {
            throw new RuntimeException("Unexpected indentation in the typed branch of {$path}.");
        }

        return substr($line, 4);
    }, array_slice($lines, $if[0] + 1, $else[0] - $if[0] - 1));

    if (file_put_contents($path, implode("\n", [...$head, ...$typed]) . "\n") === false) {
        throw new RuntimeException("Unable to write {$path}.");
    }
    ++$patched;
}

foreach ($files as $file) {
    if (str_contains((string) file_get_contents($file->getPathname()), 'HttpKernel')) {
        throw new RuntimeException("symfony/http-kernel is still referenced in {$file->getPathname()}.");
    }
}

echo "Removed the http-kernel version check from {$patched} files.\n";
