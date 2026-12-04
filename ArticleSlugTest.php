<?php

declare(strict_types=1);

namespace LaravelExamples\StringSlugs\Tests;

use LaravelExamples\StringSlugs\ArticleSlug;
use Illuminate\Support\Str;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class ArticleSlugTest extends TestCase
{
    public function test_normalizes_a_title(): void
    {
        self::assertSame('cafe-release-13', (new ArticleSlug())->fromTitle('Café Release 13!'));
    }

    public function test_rejects_an_empty_slug(): void
    {
        $this->expectException(InvalidArgumentException::class);
        (new ArticleSlug())->fromTitle('!!');
    }
}
