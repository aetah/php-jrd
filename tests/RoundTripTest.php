<?php

declare(strict_types=1);

namespace Aetah\Jrd\Tests;

use Aetah\Jrd\Service\JrdParser;
use Aetah\Jrd\Service\JrdSerializer;
use PHPUnit\Framework\TestCase;

final class RoundTripTest extends TestCase
{
    public function testRoundTripsDescriptorThroughJson(): void
    {
        $json = <<<'JSON'
{
    "subject": "acct:alice@example.com",
    "aliases": ["https://example.com/@alice"],
    "properties": {
        "https://example.com/property": "value"
    },
    "links": [
        {
            "rel": "self",
            "href": "https://example.com/.well-known/webfinger?resource=acct:alice@example.com",
            "titles": {
                "en": "Self"
            }
        }
    ]
}
JSON;

        $parser = new JrdParser();
        $serializer = new JrdSerializer();

        $descriptor = $parser->parseJson($json);

        self::assertSame(
            '{"subject":"acct:alice@example.com","aliases":["https://example.com/@alice"],'
            . '"properties":{"https://example.com/property":"value"},"links":[{"rel":"self",'
            . '"href":"https://example.com/.well-known/webfinger?resource=acct:alice@example.com",'
            . '"titles":{"en":"Self"}}]}',
            $serializer->toJson($descriptor)
        );
    }

    public function testOptionalMembersRoundTrip(): void
    {
        $parser = new JrdParser();
        $serializer = new JrdSerializer();
        $json = '{"properties":{"https://example.org/p":null},"links":[{"rel":"self"},'
            . '{"rel":"http://ostatus.org/schema/1.0/subscribe","template":"https://example.org/?uri={uri}"}]}';
        self::assertSame($json, $serializer->toJson($parser->parseJson($json)));
        self::assertSame('{}', $serializer->toJson($parser->parseJson('{}')));
    }

    public function testRejectsTopLevelList(): void
    {
        $this->expectException(\Aetah\Jrd\Exception\JrdException::class);
        (new JrdParser())->parseJson('[]');
    }
}
