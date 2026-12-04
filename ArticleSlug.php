<?php

declare(strict_types=1);

namespace LaravelExamples\StringSlugs;

use Illuminate\Support\Str;
use InvalidArgumentException;

final class ArticleSlug
{
    public function fromTitle(string $title): string
    {
        $slug = Str::slug($title);

        if ($slug === '') {
            throw new InvalidArgumentException('Enter a title with letters or numbers.');
        }

        return $slug;
    }
}
