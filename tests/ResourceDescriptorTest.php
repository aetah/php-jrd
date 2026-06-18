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
}
