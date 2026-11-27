<?php declare(strict_types=1);

namespace Jikan\JikanPHP\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jikan\JikanPHP\Model\PaginationPlusPaginationItems;
use Jikan\JikanPHP\Runtime\Normalizer\CheckArray;
use Jikan\JikanPHP\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class PaginationPlusPaginationItemsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return PaginationPlusPaginationItems::class === $type;
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && $data instanceof PaginationPlusPaginationItems;
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        if (isset($data['$ref'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }

        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }

        $paginationPlusPaginationItems = new PaginationPlusPaginationItems();
        if (null === $data || !\is_array($data)) {
            return $paginationPlusPaginationItems;
        }

        if (\array_key_exists('count', $data)) {
            $paginationPlusPaginationItems->setCount($data['count']);
            unset($data['count']);
        }

        if (\array_key_exists('total', $data)) {
            $paginationPlusPaginationItems->setTotal($data['total']);
            unset($data['total']);
        }

        if (\array_key_exists('per_page', $data)) {
            $paginationPlusPaginationItems->setPerPage($data['per_page']);
            unset($data['per_page']);
        }

        foreach ($data as $key => $value) {
            if (preg_match('#.*#', (string) $key)) {
                $paginationPlusPaginationItems[$key] = $value;
            }
        }

        return $paginationPlusPaginationItems;
    }

    public function normalize(mixed $object, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $data = [];
        if ($object->isInitialized('count') && null !== $object->getCount()) {
            $data['count'] = $object->getCount();
        }

        if ($object->isInitialized('total') && null !== $object->getTotal()) {
            $data['total'] = $object->getTotal();
        }

        if ($object->isInitialized('perPage') && null !== $object->getPerPage()) {
            $data['per_page'] = $object->getPerPage();
        }

        foreach ($object as $key => $value) {
            if (preg_match('#.*#', (string) $key)) {
                $data[$key] = $value;
            }
        }

        return $data;
    }

    public function getSupportedTypes(?string $format = null): array
    {
        return [PaginationPlusPaginationItems::class => false];
    }
}
