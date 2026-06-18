<?php

declare(strict_types=1);

namespace Aetah\Jrd\Service;

use Aetah\Jrd\Exception\JrdException;
use Aetah\Jrd\Model\Link;
use Aetah\Jrd\Model\ResourceDescriptor;
use JsonException;

final class JrdParser
{
    /**
     * @param array<string, mixed> $payload
     */
    public function parse(array $payload): ResourceDescriptor
    {
        $subject = $payload['subject'] ?? null;
        if (!is_string($subject) || $subject === '') {
            throw new JrdException('JRD subject must be a non-empty string.');
        }

        return new ResourceDescriptor(
            subject: $subject,
            aliases: $this->parseAliases($payload['aliases'] ?? []),
            properties: $this->parseProperties($payload['properties'] ?? []),
            links: $this->parseLinks($payload['links'] ?? [])
        );
    }

    public function parseJson(string $json): ResourceDescriptor
    {
        try {
            $payload = json_decode($json, true, flags: JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new JrdException('Invalid JRD JSON.', 0, $exception);
        }

        if (!is_array($payload) || array_is_list($payload)) {
            throw new JrdException('JRD payload must decode to an object.');
        }

        foreach ($payload as $key => $_value) {
            if (!is_string($key) || $key === '') {
                throw new JrdException('JRD payload must decode to an object.');
            }
        }

        /** @var array<string, mixed> $payload */
        return $this->parse($payload);
    }

    /**
     * @param mixed $aliases
     *
     * @return list<string>
     */
    private function parseAliases(mixed $aliases): array
    {
        if ($aliases === null) {
            return [];
        }
        if (!is_array($aliases)) {
            throw new JrdException('JRD aliases must be an array when present.');
        }

        $parsed = [];
        foreach ($aliases as $alias) {
            if (!is_string($alias) || $alias === '') {
                throw new JrdException('Every JRD alias must be a non-empty string.');
            }
            $parsed[] = $alias;
        }

        return $parsed;
    }

    /**
     * @param mixed $properties
     *
     * @return array<string, string|null>
     */
    private function parseProperties(mixed $properties): array
    {
        if ($properties === null) {
            return [];
        }
        if (!is_array($properties)) {
            throw new JrdException('JRD properties must be an object when present.');
        }

        $parsed = [];
        foreach ($properties as $name => $value) {
            if (!is_string($name) || $name === '') {
                throw new JrdException('JRD property names must be non-empty strings.');
            }
            if (!is_string($value) && !is_null($value)) {
                throw new JrdException('JRD property values must be string or null.');
            }
            $parsed[$name] = $value;
        }

        return $parsed;
    }

    /**
     * @param mixed $links
     *
     * @return list<Link>
     */
    private function parseLinks(mixed $links): array
    {
        if ($links === null) {
            return [];
        }
        if (!is_array($links)) {
            throw new JrdException('JRD links must be an array when present.');
        }

        $parsed = [];
        foreach ($links as $entry) {
            if (!is_array($entry)) {
                throw new JrdException('Every JRD link entry must be an object.');
            }

            $rel = $entry['rel'] ?? null;
            if (!is_string($rel) || $rel === '') {
                throw new JrdException('Every JRD link must include non-empty rel.');
            }

            $type = $this->nullableString($entry['type'] ?? null, 'link type');
            $href = $this->nullableString($entry['href'] ?? null, 'link href');
            $template = $this->nullableString($entry['template'] ?? null, 'link template');

            if ($href === null && $template === null) {
                throw new JrdException('Every JRD link should contain href or template.');
            }

            $parsed[] = new Link(
                rel: $rel,
                type: $type,
                href: $href,
                template: $template,
                titles: $this->parseObjectMap($entry['titles'] ?? [], 'titles'),
                properties: $this->parseObjectMap($entry['properties'] ?? [], 'properties')
            );
        }

        return $parsed;
    }

    /**
     * @return array<string, string|null>
     */
    private function parseObjectMap(mixed $value, string $name): array
    {
        if ($value === null) {
            return [];
        }
        if (!is_array($value)) {
            throw new JrdException(sprintf('JRD link %s must be an object.', $name));
        }

        $parsed = [];
        foreach ($value as $key => $item) {
            if (!is_string($key) || $key === '') {
                throw new JrdException(sprintf('JRD link %s keys must be strings.', $name));
            }
            if (!is_string($item) && !is_null($item)) {
                throw new JrdException(sprintf('JRD link %s values must be strings or null.', $name));
            }
            $parsed[$key] = $item;
        }

        return $parsed;
    }

    private function nullableString(mixed $value, string $name): ?string
    {
        if ($value === null) {
            return null;
        }
        if (!is_string($value) || $value === '') {
            throw new JrdException(sprintf('JRD %s must be a non-empty string when present.', $name));
        }

        return $value;
    }
}
