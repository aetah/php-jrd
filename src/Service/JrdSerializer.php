<?php

declare(strict_types=1);

namespace Aetah\Jrd\Service;

use Aetah\Jrd\Model\Link;
use Aetah\Jrd\Model\ResourceDescriptor;
use JsonException;
use RuntimeException;

final class JrdSerializer
{
    /**
     * @return array{
     *     subject?: string,
     *     aliases?: list<string>,
     *     properties?: array<string, string|null>,
     *     links?: list<array{
     *         rel: string,
     *         type?: string,
     *         href?: string,
     *         template?: string,
     *         titles?: array<string, string|null>,
     *         properties?: array<string, string|null>
     *     }>
     * }
     */
    public function toArray(ResourceDescriptor $resourceDescriptor): array
    {
        $data = [];
        if ($resourceDescriptor->subject !== null) {
            $data['subject'] = $resourceDescriptor->subject;
        }

        if ($resourceDescriptor->aliases !== []) {
            $data['aliases'] = $resourceDescriptor->aliases;
        }

        if ($resourceDescriptor->properties !== []) {
            $data['properties'] = $resourceDescriptor->properties;
        }

        if ($resourceDescriptor->links !== []) {
            $data['links'] = array_map($this->toLinkArray(...), $resourceDescriptor->links);
        }

        return $data;
    }

    public function toJson(ResourceDescriptor $resourceDescriptor): string
    {
        try {
            return json_encode(
                (object) $this->toArray($resourceDescriptor),
                JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES
            );
        } catch (JsonException $exception) {
            throw new RuntimeException('Unable to encode JRD JSON.', 0, $exception);
        }
    }

    /**
     * @return array{
     *     rel: string,
     *     type?: string,
     *     href?: string,
     *     template?: string,
     *     titles?: array<string, string|null>,
     *     properties?: array<string, string|null>
     * }
     */
    public function toLinkArray(Link $link): array
    {
        $data = [
            'rel' => $link->rel,
        ];

        if ($link->type !== null) {
            $data['type'] = $link->type;
        }

        if ($link->href !== null) {
            $data['href'] = $link->href;
        }

        if ($link->template !== null) {
            $data['template'] = $link->template;
        }

        if ($link->titles !== []) {
            $data['titles'] = $link->titles;
        }

        if ($link->properties !== []) {
            $data['properties'] = $link->properties;
        }

        return $data;
    }
}
