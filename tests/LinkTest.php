<?php

declare(strict_types=1);

namespace Aetah\Jrd\Tests;

use Aetah\Jrd\Model\Link;
use PHPUnit\Framework\TestCase;

final class LinkTest extends TestCase
{
    public function testStoresLinkFields(): void
    {
        $link = new Link(
            rel: 'self',
            type: 'application/json',
            href: 'https://example.com',
            template: 'https://example.com/{id}',
            titles: ['en' => 'Example'],
            properties: ['https://example.com/property' => 'value']
        );

        self::assertSame('self', $link->rel);
        self::assertSame('application/json', $link->type);
        self::assertSame('https://example.com', $link->href);
        self::assertSame('https://example.com/{id}', $link->template);
        self::assertSame(['en' => 'Example'], $link->titles);
        self::assertSame(['https://example.com/property' => 'value'], $link->properties);
    }

    public function testWithMethodsReturnUpdatedCopies(): void
    {
        $link = new Link(rel: 'self', href: 'https://example.com')
            ->withType('application/jrd+json')
            ->withTemplate('https://example.com/{id}')
            ->withTitle('en', 'Example')
            ->withProperty('https://example.com/property', 'value');

        self::assertSame('application/jrd+json', $link->type);
        self::assertSame('https://example.com/{id}', $link->template);
        self::assertSame(['en' => 'Example'], $link->titles);
        self::assertSame(['https://example.com/property' => 'value'], $link->properties);

        $updated = $link
            ->withoutTitle('en')
            ->withoutProperty('https://example.com/property')
            ->withHref('https://example.org');

        self::assertSame([], $updated->titles);
        self::assertSame([], $updated->properties);
        self::assertSame('https://example.org', $updated->href);
        self::assertSame(['en' => 'Example'], $link->titles);
    }
}
