<?php declare(strict_types=1);

namespace Jikan\JikanPHP\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jikan\JikanPHP\Model\WatchEpisodesdataItemEpisodesItem;
use Jikan\JikanPHP\Runtime\Normalizer\CheckArray;
use Jikan\JikanPHP\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class WatchEpisodesdataItemEpisodesItemNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return WatchEpisodesdataItemEpisodesItem::class === $type;
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && $data instanceof WatchEpisodesdataItemEpisodesItem;
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        if (isset($data['$ref'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }

        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }

        $watchEpisodesdataItemEpisodesItem = new WatchEpisodesdataItemEpisodesItem();
        if (null === $data || !\is_array($data)) {
            return $watchEpisodesdataItemEpisodesItem;
        }

        if (\array_key_exists('mal_id', $data)) {
            $watchEpisodesdataItemEpisodesItem->setMalId($data['mal_id']);
            unset($data['mal_id']);
        }

        if (\array_key_exists('url', $data)) {
            $watchEpisodesdataItemEpisodesItem->setUrl($data['url']);
            unset($data['url']);
        }

        if (\array_key_exists('title', $data)) {
            $watchEpisodesdataItemEpisodesItem->setTitle($data['title']);
            unset($data['title']);
        }

        if (\array_key_exists('premium', $data)) {
            $watchEpisodesdataItemEpisodesItem->setPremium($data['premium']);
            unset($data['premium']);
        }

        foreach ($data as $key => $value) {
            if (preg_match('#.*#', (string) $key)) {
                $watchEpisodesdataItemEpisodesItem[$key] = $value;
            }
        }

        return $watchEpisodesdataItemEpisodesItem;
    }

    public function normalize(mixed $object, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $data = [];
        if ($object->isInitialized('malId') && null !== $object->getMalId()) {
            $data['mal_id'] = $object->getMalId();
        }

        if ($object->isInitialized('url') && null !== $object->getUrl()) {
            $data['url'] = $object->getUrl();
        }

        if ($object->isInitialized('title') && null !== $object->getTitle()) {
            $data['title'] = $object->getTitle();
        }

        if ($object->isInitialized('premium') && null !== $object->getPremium()) {
            $data['premium'] = $object->getPremium();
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
        return [WatchEpisodesdataItemEpisodesItem::class => false];
    }
}
