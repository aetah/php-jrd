<?php

declare(strict_types=1);

namespace Aetah\Jrd\Tests;

use Aetah\Jrd\Exception\JrdException;
use Aetah\Jrd\Model\Link;
use Aetah\Jrd\Model\ResourceDescriptor;
use Aetah\Jrd\Service\JrdValidator;
use PHPUnit\Framework\TestCase;

final class JrdValidatorTest extends TestCase
{
    public function testValidatesValidDescriptor(): void
    {
        $descriptor = (new ResourceDescriptor(subject: 'acct:alice@example.com'))
            ->withAlias('https://example.com/@alice')
            ->withProperty('https://example.com/property', 'value')
            ->withLink(
                (new Link(rel: 'self', href: 'https://example.com/@alice'))
                    ->withTitle('en', 'Alice')
                    ->withProperty('https://example.com/link-property', 'value')
            );

        (new JrdValidator())->validate($descriptor);

        self::addToAssertionCount(1);
    }

    public function testRejectsInvalidRelationType(): void
    {
        $this->expectException(JrdException::class);

        (new JrdValidator())->validate(
            (new ResourceDescriptor(subject: 'acct:alice@example.com'))
                ->withLink(new Link(rel: 'not a valid rel', href: 'https://example.com'))
        );
    }

    public function testAcceptsLinkWithoutHrefOrTemplate(): void
    {
        $descriptor = new ResourceDescriptor(links: [new Link(rel: 'self')]);
        (new JrdValidator())->validate($descriptor);
        self::assertNull($descriptor->links[0]->href);
    }

    public function testRejectsEmptyHref(): void
    {
        $this->expectException(JrdException::class);
        (new JrdValidator())->validate(new ResourceDescriptor(links: [new Link(rel: 'self', href: '')]));
    }

    public function testRejectsEmptyAlias(): void
    {
        $this->expectException(JrdException::class);

        (new JrdValidator())->validate(
            (new ResourceDescriptor(subject: 'acct:alice@example.com'))->withAlias('')
        );
    }

    public function testAcceptsNonHttpRelationUri(): void
    {
        $link = new Link(rel: 'urn:example:relation');
        $descriptor = new ResourceDescriptor(links: [$link]);
        (new JrdValidator())->validate($descriptor);
        self::assertSame($link, $descriptor->findFirstLinkByRel('urn:example:relation'));
    }
}
