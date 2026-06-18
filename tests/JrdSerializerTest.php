<?php

declare(strict_types=1);

namespace Aetah\Jrd\Tests;

use Aetah\Jrd\Model\Link;
use Aetah\Jrd\Model\ResourceDescriptor;
use Aetah\Jrd\Service\JrdSerializer;
use PHPUnit\Framework\TestCase;

final class JrdSerializerTest extends TestCase
{
    public function testSerializesDescriptorToArray(): void
    {
        $descriptor = new ResourceDescriptor(
            subject: 'acct:alice@example.com',
            aliases: ['https://example.com/@alice'],
            properties: ['https://example.com/property' => 'value'],
            links: [
                new Link(
                    rel: 'self',
                    type: 'application/jrd+json',
                    href: 'https://example.com/.well-known/webfinger?resource=acct:alice@example.com',
                    titles: ['en' => 'Self']
                ),
            ]
        );

        $data = (new JrdSerializer())->toArray($descriptor);

        self::assertSame(
            [
                'subject' => 'acct:alice@example.com',
                'aliases' => ['https://example.com/@alice'],
                'properties' => ['https://example.com/property' => 'value'],
                'links' => [[
                    'rel' => 'self',
                    'type' => 'application/jrd+json',
                    'href' => 'https://example.com/.well-known/webfinger?resource=acct:alice@example.com',
                    'titles' => ['en' => 'Self'],
                ]],
            ],
            $data
        );
    }

    public function testSerializesDescriptorToJson(): void
    {
        $descriptor = new ResourceDescriptor(subject: 'acct:alice@example.com');

        self::assertSame(
            '{"subject":"acct:alice@example.com"}',
            (new JrdSerializer())->toJson($descriptor)
        );
    }
}
