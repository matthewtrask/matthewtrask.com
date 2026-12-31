<?php

namespace App\Listeners;

use samdark\sitemap\Sitemap;
use TightenCo\Jigsaw\Jigsaw;
use Illuminate\Support\Str;

class GenerateSitemap
{
    protected $exclude = [
        '/assets/*',
        '/photos/*',
        '/preview/*',
        '/feeds/*',
        '/.well-known/*',
        '*/favicon.ico',
        '*/404*',
        '*.xml',
        '*.txt',
        '*.json',
    ];

    public function handle(Jigsaw $jigsaw)
    {
        $baseUrl = rtrim($jigsaw->getConfig('baseUrl'), '/');

        if (! $baseUrl) {
            echo("\nTo generate a sitemap.xml file, please specify a 'baseUrl' in config.php.\n\n");

            return;
        }

        $posts = $jigsaw->getCollection('posts');

        // Real lastmod for posts; other pages get none rather than a fake build time.
        $postDates = $posts->mapWithKeys(fn ($post) => [$post->getPath() => (int) $post->date])->all();

        // Category pages with no published posts are left out.
        $emptyCategories = $jigsaw->getCollection('categories')
            ->filter(fn ($category) => $category->posts($posts)->count() === 0)
            ->map(fn ($category) => $category->getPath())
            ->values()
            ->all();

        $sitemap = new Sitemap($jigsaw->getDestinationPath() . '/sitemap.xml');

        collect($jigsaw->getOutputPaths())
            ->reject(fn ($path) => $this->isExcluded($path) || in_array($path, $emptyCategories, true))
            ->each(function ($path) use ($baseUrl, $sitemap, $postDates) {
                $sitemap->addItem($baseUrl . $path, $postDates[$path] ?? null);
            });

        $sitemap->write();
    }

    public function isExcluded($path)
    {
        return Str::is($this->exclude, $path);
    }
}
