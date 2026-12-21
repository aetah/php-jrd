<?php

declare(strict_types=1);

namespace Aetah\Jrd\Service;

use Aetah\Jrd\Exception\JrdException;
use Aetah\Jrd\Model\Link;
use Aetah\Jrd\Model\ResourceDescriptor;

final class JrdValidator
{
    public function validate(ResourceDescriptor $resourceDescriptor): void
    {
        if ($resourceDescriptor->subject === '') {
            throw new JrdException('JRD subject must be a non-empty string.');
        }

        foreach ($resourceDescriptor->aliases as $alias) {
            if ($alias === '') {
                throw new JrdException('Every JRD alias must be a non-empty string.');
            }
        }

        foreach ($resourceDescriptor->properties as $name => $value) {
            if ($name === '') {
                throw new JrdException('JRD property names must be non-empty strings.');
            }
        }

        foreach ($resourceDescriptor->links as $link) {
            $this->validateLink($link);
        }
    }

    private function validateLink(Link $link): void
    {
        if ($link->rel === '') {
            throw new JrdException('Every JRD link must include non-empty rel.');
        }

        if (!$this->isRegisteredRelationType($link->rel) && !$this->looksLikeUri($link->rel)) {
            throw new JrdException(
                'JRD link rel must be a registered relation type token or a URI.'
            );
        }

        if ($link->type !== null && $link->type === '') {
            throw new JrdException('JRD link type must be a non-empty string when present.');
        }

        if ($link->href !== null && $link->href === '') {
            throw new JrdException('JRD link href must be a non-empty string when present.');
        }

        if ($link->template !== null && $link->template === '') {
            throw new JrdException('JRD link template must be a non-empty string when present.');
        }

        foreach ($link->titles as $locale => $value) {
            if ($locale === '') {
                throw new JrdException('JRD link title keys must be strings.');
            }
        }

        foreach ($link->properties as $name => $value) {
            if ($name === '') {
                throw new JrdException('JRD link property keys must be strings.');
            }
        }
    }

    private function isRegisteredRelationType(string $value): bool
    {
        return preg_match('/^[A-Za-z][A-Za-z0-9.-]*$/', $value) === 1;
    }

    private function looksLikeUri(string $value): bool
    {
        // Extension relations include opaque URIs such as URNs.
        if (str_contains($value, '://')) {
            return filter_var($value, FILTER_VALIDATE_URL) !== false;
        }

        $pattern = "~^[a-zA-Z][a-zA-Z0-9+.-]*:(?:[a-zA-Z0-9._!$&'()*+,;=:@/?#\~-]|%[a-fA-F0-9]{2})+$~D";
        return preg_match($pattern, $value) === 1;
    }
}
