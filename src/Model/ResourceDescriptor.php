<?php

declare(strict_types=1);

namespace Aetah\Jrd\Model;

final class ResourceDescriptor
{
    /**
     * @param list<string> $aliases
     * @param array<string, string|null> $properties
     * @param list<Link> $links
     */
    public function __construct(
        public readonly ?string $subject = null,
        public readonly array $aliases = [],
        public readonly array $properties = [],
        public readonly array $links = []
    ) {
    }

    public function findFirstLinkByRel(string $rel): ?Link
    {
        foreach ($this->links as $link) {
            if ($link->rel === $rel) {
                return $link;
            }
        }

        return null;
    }

    public function withSubject(?string $subject): self
    {
        return new self(
            subject: $subject,
            aliases: $this->aliases,
            properties: $this->properties,
            links: $this->links
        );
    }

    public function withAlias(string $alias): self
    {
        $aliases = $this->aliases;
        $aliases[] = $alias;

        return new self(
            subject: $this->subject,
            aliases: $aliases,
            properties: $this->properties,
            links: $this->links
        );
    }

    public function withoutAlias(string $alias): self
    {
        $aliases = array_values(
            array_filter(
                $this->aliases,
                static fn (string $candidate): bool => $candidate !== $alias
            )
        );

        return new self(
            subject: $this->subject,
            aliases: $aliases,
            properties: $this->properties,
            links: $this->links
        );
    }

    public function withProperty(string $name, ?string $value): self
    {
        $properties = $this->properties;
        $properties[$name] = $value;

        return new self(
            subject: $this->subject,
            aliases: $this->aliases,
            properties: $properties,
            links: $this->links
        );
    }

    public function withoutProperty(string $name): self
    {
        $properties = $this->properties;
        unset($properties[$name]);

        return new self(
            subject: $this->subject,
            aliases: $this->aliases,
            properties: $properties,
            links: $this->links
        );
    }

    public function withLink(Link $link): self
    {
        $links = $this->links;
        $links[] = $link;

        return new self(
            subject: $this->subject,
            aliases: $this->aliases,
            properties: $this->properties,
            links: $links
        );
    }

    public function withoutLink(Link $link): self
    {
        $serializedLink = serialize($link);
        $links = array_values(
            array_filter(
                $this->links,
                static fn (Link $candidate): bool => serialize($candidate) !== $serializedLink
            )
        );

        return new self(
            subject: $this->subject,
            aliases: $this->aliases,
            properties: $this->properties,
            links: $links
        );
    }
}
