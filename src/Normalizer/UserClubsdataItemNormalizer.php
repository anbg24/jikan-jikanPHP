<?php declare(strict_types=1);

namespace Jikan\JikanPHP\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jikan\JikanPHP\Model\UserClubsdataItem;
use Jikan\JikanPHP\Runtime\Normalizer\CheckArray;
use Jikan\JikanPHP\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class UserClubsdataItemNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return UserClubsdataItem::class === $type;
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && $data instanceof UserClubsdataItem;
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        if (isset($data['$ref'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }

        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }

        $userClubsdataItem = new UserClubsdataItem();
        if (null === $data || !\is_array($data)) {
            return $userClubsdataItem;
        }

        if (\array_key_exists('mal_id', $data)) {
            $userClubsdataItem->setMalId($data['mal_id']);
            unset($data['mal_id']);
        }

        if (\array_key_exists('name', $data)) {
            $userClubsdataItem->setName($data['name']);
            unset($data['name']);
        }

        if (\array_key_exists('url', $data)) {
            $userClubsdataItem->setUrl($data['url']);
            unset($data['url']);
        }

        foreach ($data as $key => $value) {
            if (preg_match('#.*#', (string) $key)) {
                $userClubsdataItem[$key] = $value;
            }
        }

        return $userClubsdataItem;
    }

    public function normalize(mixed $object, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $data = [];
        if ($object->isInitialized('malId') && null !== $object->getMalId()) {
            $data['mal_id'] = $object->getMalId();
        }

        if ($object->isInitialized('name') && null !== $object->getName()) {
            $data['name'] = $object->getName();
        }

        if ($object->isInitialized('url') && null !== $object->getUrl()) {
            $data['url'] = $object->getUrl();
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
        return [UserClubsdataItem::class => false];
    }
}
