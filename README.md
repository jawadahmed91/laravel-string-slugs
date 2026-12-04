# Normalize article titles into stable URL slugs

This Laravel 13 example includes a focused implementation and a standalone PHPUnit suite.

~~~sh
composer install
composer test
~~~

## Add this to an existing Laravel project

1. Use a Laravel 13 application on PHP 8.3 or newer.
2. Copy `ArticleSlug.php` to `app/Services/ArticleSlug.php`. Change its namespace to `App\Services` and import `App\Services\ArticleSlug` wherever you use it.
3. Inject ArticleSlug into your article creation service. The Laravel container can construct it directly.
4. Pass the validated title to the service before persisting the article. Add a database unique index on `slug` and handle collisions in your application.
5. Use the example below in the application location described above. Replace model variables with records from your application.

   ~~~php
   $slug = app(ArticleSlug::class)->fromTitle('Café Release 13!');
   // cafe-release-13
   ~~~

6. Submit a title with accented letters and punctuation. Confirm the saved URL uses the normalized slug. Copy `ArticleSlugTest.php` to `tests/Unit/ArticleSlugTest.php`, adapt its namespace and implementation import, and run `php artisan test --filter=ArticleSlugTest`.

[Laravel documentation](https://laravel.com/docs/13.x/strings)
