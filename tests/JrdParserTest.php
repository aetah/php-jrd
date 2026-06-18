<?php

declare(strict_types=1);

namespace Aetah\Jrd\Tests;

use Aetah\Jrd\Exception\JrdException;
use Aetah\Jrd\Service\JrdParser;
use PHPUnit\Framework\TestCase;

final class JrdParserTest extends TestCase
{
    public function testParsesValidDescriptor(): void
    {
        $descriptor = (new JrdParser())->parse([
            'subject' => 'acct:alice@example.com',
            'aliases' => ['https://example.com/@alice'],
            'properties' => [
                'http://schemas.openid.net/specs/connect/1.0/issuer' => 'https://issuer.example',
            ],
            'links' => [[
                'rel' => 'http://openid.net/specs/connect/1.0/issuer',
                'href' => 'https://issuer.example',
                'type' => 'application/json',
                'titles' => ['en' => 'Issuer'],
            ]],
        ]);

        self::assertSame('acct:alice@example.com', $descriptor->subject);
        self::assertCount(1, $descriptor->links);
        self::assertSame('https://issuer.example', $descriptor->links[0]->href);
    }

    public function testParseJsonParsesValidDescriptor(): void
    {
        $descriptor = (new JrdParser())->parseJson('{"subject":"acct:alice@example.com"}');

        self::assertSame('acct:alice@example.com', $descriptor->subject);
    }

    public function testRejectsInvalidJson(): void
    {
        $this->expectException(JrdException::class);

        (new JrdParser())->parseJson('{');
    }

    public function testRejectsJsonThatDoesNotDecodeToObject(): void
    {
        $this->expectException(JrdException::class);

        (new JrdParser())->parseJson('"invalid"');
    }

    public function testRejectsDescriptorWithoutSubject(): void
    {
        $this->expectException(JrdException::class);
        (new JrdParser())->parse(['links' => []]);
    }

    public function testRejectsInvalidLinkWithoutHrefOrTemplate(): void
    {
        $this->expectException(JrdException::class);
        (new JrdParser())->parse([
            'subject' => 'acct:alice@example.com',
            'links' => [['rel' => 'self']],
        ]);
    }

    public function testRejectsPropertiesWhenPresentAsNonObject(): void
    {
        $this->expectException(JrdException::class);

        (new JrdParser())->parse([
            'subject' => 'acct:alice@example.com',
            'properties' => 'not-an-object',
        ]);
    }

    public function testRejectsLinkWithEmptyRel(): void
    {
        $this->expectException(JrdException::class);

        (new JrdParser())->parse([
            'subject' => 'acct:alice@example.com',
            'links' => [[
                'rel' => '',
                'href' => 'https://example.com/@alice',
            ]],
        ]);
    }
}
