<?php declare(strict_types=1);

namespace Jikan\JikanPHP\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jikan\JikanPHP\Model\SeasonsDataItem;
use Jikan\JikanPHP\Runtime\Normalizer\CheckArray;
use Jikan\JikanPHP\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class SeasonsDataItemNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return SeasonsDataItem::class === $type;
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && $data instanceof SeasonsDataItem;
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        if (isset($data['$ref'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }

        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }

        $seasonsDataItem = new SeasonsDataItem();
        if (null === $data || !\is_array($data)) {
            return $seasonsDataItem;
        }

        if (\array_key_exists('year', $data)) {
            $seasonsDataItem->setYear($data['year']);
            unset($data['year']);
        }

        if (\array_key_exists('seasons', $data)) {
            $values = [];
            foreach ($data['seasons'] as $value) {
                $values[] = $value;
            }

            $seasonsDataItem->setSeasons($values);
            unset($data['seasons']);
        }

        foreach ($data as $key => $value_1) {
            if (preg_match('#.*#', (string) $key)) {
                $seasonsDataItem[$key] = $value_1;
            }
        }

        return $seasonsDataItem;
    }

    public function normalize(mixed $object, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $data = [];
        if ($object->isInitialized('year') && null !== $object->getYear()) {
            $data['year'] = $object->getYear();
        }

        if ($object->isInitialized('seasons') && null !== $object->getSeasons()) {
            $values = [];
            foreach ($object->getSeasons() as $season) {
                $values[] = $season;
            }

            $data['seasons'] = $values;
        }

        foreach ($object as $key => $value_1) {
            if (preg_match('#.*#', (string) $key)) {
                $data[$key] = $value_1;
            }
        }

        return $data;
    }

    public function getSupportedTypes(?string $format = null): array
    {
        return [SeasonsDataItem::class => false];
    }
}
