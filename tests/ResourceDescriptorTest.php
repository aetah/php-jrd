<?php

declare(strict_types=1);

namespace Aetah\Jrd\Tests;

use Aetah\Jrd\Model\Link;
use Aetah\Jrd\Model\ResourceDescriptor;
use PHPUnit\Framework\TestCase;

final class ResourceDescriptorTest extends TestCase
{
    public function testFindsFirstLinkByRel(): void
    {
        $expected = new Link(rel: 'self', href: 'https://example.com/self');
        $descriptor = new ResourceDescriptor(
            subject: 'acct:alice@example.com',
            links: [
                new Link(rel: 'alternate', href: 'https://example.com/alternate'),
                $expected,
                new Link(rel: 'self', href: 'https://example.com/other-self'),
            ]
        );

        self::assertSame($expected, $descriptor->findFirstLinkByRel('self'));
        self::assertNull($descriptor->findFirstLinkByRel('missing'));
    }

    public function testWithMethodsReturnUpdatedCopies(): void
    {
        $link = new Link(rel: 'self', href: 'https://example.com/self');
        $descriptor = (new ResourceDescriptor(subject: 'acct:alice@example.com'))
            ->withAlias('https://example.com/@alice')
            ->withProperty('https://example.com/property', 'value')
            ->withLink($link);

        self::assertSame(['https://example.com/@alice'], $descriptor->aliases);
        self::assertSame(['https://example.com/property' => 'value'], $descriptor->properties);
        self::assertSame([$link], $descriptor->links);

        $updated = $descriptor
            ->withoutAlias('https://example.com/@alice')
            ->withoutProperty('https://example.com/property')
            ->withoutLink($link)
            ->withSubject('acct:bob@example.com');

        self::assertSame([], $updated->aliases);
        self::assertSame([], $updated->properties);
        self::assertSame([], $updated->links);
        self::assertSame('acct:bob@example.com', $updated->subject);
        self::assertSame('acct:alice@example.com', $descriptor->subject);
    }
}
