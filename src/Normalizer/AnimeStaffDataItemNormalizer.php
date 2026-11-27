<?php declare(strict_types=1);

namespace Jikan\JikanPHP\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jikan\JikanPHP\Model\AnimeStaffDataItem;
use Jikan\JikanPHP\Model\AnimeStaffDataItemPerson;
use Jikan\JikanPHP\Runtime\Normalizer\CheckArray;
use Jikan\JikanPHP\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class AnimeStaffDataItemNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return AnimeStaffDataItem::class === $type;
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && $data instanceof AnimeStaffDataItem;
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        if (isset($data['$ref'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }

        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }

        $animeStaffDataItem = new AnimeStaffDataItem();
        if (null === $data || !\is_array($data)) {
            return $animeStaffDataItem;
        }

        if (\array_key_exists('person', $data)) {
            $animeStaffDataItem->setPerson($this->denormalizer->denormalize($data['person'], AnimeStaffDataItemPerson::class, 'json', $context));
            unset($data['person']);
        }

        if (\array_key_exists('positions', $data)) {
            $values = [];
            foreach ($data['positions'] as $value) {
                $values[] = $value;
            }

            $animeStaffDataItem->setPositions($values);
            unset($data['positions']);
        }

        foreach ($data as $key => $value_1) {
            if (preg_match('#.*#', (string) $key)) {
                $animeStaffDataItem[$key] = $value_1;
            }
        }

        return $animeStaffDataItem;
    }

    public function normalize(mixed $object, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $data = [];
        if ($object->isInitialized('person') && null !== $object->getPerson()) {
            $data['person'] = $this->normalizer->normalize($object->getPerson(), 'json', $context);
        }

        if ($object->isInitialized('positions') && null !== $object->getPositions()) {
            $values = [];
            foreach ($object->getPositions() as $position) {
                $values[] = $position;
            }

            $data['positions'] = $values;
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
        return [AnimeStaffDataItem::class => false];
    }
}
