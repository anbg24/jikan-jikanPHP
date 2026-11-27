<?php declare(strict_types=1);

namespace Jikan\JikanPHP\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jikan\JikanPHP\Model\AnimeVideosDataEpisodesItem;
use Jikan\JikanPHP\Model\CommonImages;
use Jikan\JikanPHP\Runtime\Normalizer\CheckArray;
use Jikan\JikanPHP\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class AnimeVideosDataEpisodesItemNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return AnimeVideosDataEpisodesItem::class === $type;
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && $data instanceof AnimeVideosDataEpisodesItem;
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        if (isset($data['$ref'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }

        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }

        $animeVideosDataEpisodesItem = new AnimeVideosDataEpisodesItem();
        if (null === $data || !\is_array($data)) {
            return $animeVideosDataEpisodesItem;
        }

        if (\array_key_exists('mal_id', $data)) {
            $animeVideosDataEpisodesItem->setMalId($data['mal_id']);
            unset($data['mal_id']);
        }

        if (\array_key_exists('url', $data)) {
            $animeVideosDataEpisodesItem->setUrl($data['url']);
            unset($data['url']);
        }

        if (\array_key_exists('title', $data)) {
            $animeVideosDataEpisodesItem->setTitle($data['title']);
            unset($data['title']);
        }

        if (\array_key_exists('episode', $data)) {
            $animeVideosDataEpisodesItem->setEpisode($data['episode']);
            unset($data['episode']);
        }

        if (\array_key_exists('images', $data)) {
            $animeVideosDataEpisodesItem->setImages($this->denormalizer->denormalize($data['images'], CommonImages::class, 'json', $context));
            unset($data['images']);
        }

        foreach ($data as $key => $value) {
            if (preg_match('#.*#', (string) $key)) {
                $animeVideosDataEpisodesItem[$key] = $value;
            }
        }

        return $animeVideosDataEpisodesItem;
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

        if ($object->isInitialized('episode') && null !== $object->getEpisode()) {
            $data['episode'] = $object->getEpisode();
        }

        if ($object->isInitialized('images') && null !== $object->getImages()) {
            $data['images'] = $this->normalizer->normalize($object->getImages(), 'json', $context);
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
        return [AnimeVideosDataEpisodesItem::class => false];
    }
}
