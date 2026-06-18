<?php

declare(strict_types=1);

namespace Aetah\Jrd\Model;

final class Link
{
    /**
     * @param array<string, string|null> $titles
     * @param array<string, string|null> $properties
     */
    public function __construct(
        public readonly string $rel,
        public readonly ?string $type = null,
        public readonly ?string $href = null,
        public readonly ?string $template = null,
        public readonly array $titles = [],
        public readonly array $properties = []
    ) {
    }

    public function withType(?string $type): self
    {
        return new self(
            rel: $this->rel,
            type: $type,
            href: $this->href,
            template: $this->template,
            titles: $this->titles,
            properties: $this->properties
        );
    }

    public function withHref(?string $href): self
    {
        return new self(
            rel: $this->rel,
            type: $this->type,
            href: $href,
            template: $this->template,
            titles: $this->titles,
            properties: $this->properties
        );
    }

    public function withTemplate(?string $template): self
    {
        return new self(
            rel: $this->rel,
            type: $this->type,
            href: $this->href,
            template: $template,
            titles: $this->titles,
            properties: $this->properties
        );
    }

    public function withTitle(string $locale, ?string $value): self
    {
        $titles = $this->titles;
        $titles[$locale] = $value;

        return new self(
            rel: $this->rel,
            type: $this->type,
            href: $this->href,
            template: $this->template,
            titles: $titles,
            properties: $this->properties
        );
    }

    public function withoutTitle(string $locale): self
    {
        $titles = $this->titles;
        unset($titles[$locale]);

        return new self(
            rel: $this->rel,
            type: $this->type,
            href: $this->href,
            template: $this->template,
            titles: $titles,
            properties: $this->properties
        );
    }

    public function withProperty(string $name, ?string $value): self
    {
        $properties = $this->properties;
        $properties[$name] = $value;

        return new self(
            rel: $this->rel,
            type: $this->type,
            href: $this->href,
            template: $this->template,
            titles: $this->titles,
            properties: $properties
        );
    }

    public function withoutProperty(string $name): self
    {
        $properties = $this->properties;
        unset($properties[$name]);

        return new self(
            rel: $this->rel,
            type: $this->type,
            href: $this->href,
            template: $this->template,
            titles: $this->titles,
            properties: $properties
        );
    }
}
