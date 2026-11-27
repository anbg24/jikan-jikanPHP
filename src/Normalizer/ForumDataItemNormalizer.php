<?php declare(strict_types=1);

namespace Jikan\JikanPHP\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jikan\JikanPHP\Model\ForumDataItem;
use Jikan\JikanPHP\Model\ForumDataItemLastComment;
use Jikan\JikanPHP\Runtime\Normalizer\CheckArray;
use Jikan\JikanPHP\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

class ForumDataItemNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;

    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return ForumDataItem::class === $type;
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && $data instanceof ForumDataItem;
    }

    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        if (isset($data['$ref'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }

        if (isset($data['$recursiveRef'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }

        $forumDataItem = new ForumDataItem();
        if (null === $data || !\is_array($data)) {
            return $forumDataItem;
        }

        if (\array_key_exists('mal_id', $data)) {
            $forumDataItem->setMalId($data['mal_id']);
            unset($data['mal_id']);
        }

        if (\array_key_exists('url', $data)) {
            $forumDataItem->setUrl($data['url']);
            unset($data['url']);
        }

        if (\array_key_exists('title', $data)) {
            $forumDataItem->setTitle($data['title']);
            unset($data['title']);
        }

        if (\array_key_exists('date', $data)) {
            $forumDataItem->setDate($data['date']);
            unset($data['date']);
        }

        if (\array_key_exists('author_username', $data)) {
            $forumDataItem->setAuthorUsername($data['author_username']);
            unset($data['author_username']);
        }

        if (\array_key_exists('author_url', $data)) {
            $forumDataItem->setAuthorUrl($data['author_url']);
            unset($data['author_url']);
        }

        if (\array_key_exists('comments', $data)) {
            $forumDataItem->setComments($data['comments']);
            unset($data['comments']);
        }

        if (\array_key_exists('last_comment', $data)) {
            $forumDataItem->setLastComment($this->denormalizer->denormalize($data['last_comment'], ForumDataItemLastComment::class, 'json', $context));
            unset($data['last_comment']);
        }

        foreach ($data as $key => $value) {
            if (preg_match('#.*#', (string) $key)) {
                $forumDataItem[$key] = $value;
            }
        }

        return $forumDataItem;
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

        if ($object->isInitialized('date') && null !== $object->getDate()) {
            $data['date'] = $object->getDate();
        }

        if ($object->isInitialized('authorUsername') && null !== $object->getAuthorUsername()) {
            $data['author_username'] = $object->getAuthorUsername();
        }

        if ($object->isInitialized('authorUrl') && null !== $object->getAuthorUrl()) {
            $data['author_url'] = $object->getAuthorUrl();
        }

        if ($object->isInitialized('comments') && null !== $object->getComments()) {
            $data['comments'] = $object->getComments();
        }

        if ($object->isInitialized('lastComment') && null !== $object->getLastComment()) {
            $data['last_comment'] = $this->normalizer->normalize($object->getLastComment(), 'json', $context);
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
        return [ForumDataItem::class => false];
    }
}
