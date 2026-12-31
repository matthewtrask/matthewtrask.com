<?php

use Illuminate\Support\Str;

return [
    'baseUrl' => '',
    'production' => false,
    'siteName' => 'Matthew Trask',
    'siteDescription' => 'Thoughts on PHP, Leadership, Community, and more.',
    'siteAuthor' => 'Matt Trask',

    // collections
    'collections' => [
        'posts' => [
            'author' => 'Author Name', // Default author, if not provided in a post
            'sort' => '-date',
            'path' => 'blog/{filename}',
            'filter' => function ($item) {
                // Local builds (npm run watch) also show `preview: true` drafts at their
                // normal /blog URL. Production builds never include unpublished posts.
                return $item->published !== false || (! $item->production && $item->preview === true);
            },
        ],
        // Unpublished posts with `preview: true`, copied in by SyncPreviewPosts.
        // Built at an unlisted URL and kept out of every list, feed and the sitemap.
        'previews' => [
            'author' => 'Author Name',
            'sort' => '-date',
            'path' => function ($page) {
                return 'preview/' . $page->getFilename() . '-' . substr(md5('preview:' . $page->getFilename()), 0, 8);
            },
        ],
        'categories' => [
            'path' => '/blog/categories/{filename}',
            'posts' => function ($page, $allPosts) {
                return $allPosts->filter(function ($post) use ($page) {
                    return $post->categories ? in_array($page->getFilename(), $post->categories, true) : false;
                });
            },
        ],
    ],

    // helpers
    'getDate' => function ($page) {
        return Datetime::createFromFormat('U', $page->date);
    },
    'getExcerpt' => function ($page, $length = 255) {
        return $page->description ?? $page->excerpt ?? '';
    },
    'isActive' => function ($page, $path) {
        return Str::endsWith(trimPath($page->getPath()), trimPath($path));
    },
    'getReadTime' => function ($page) {
        return $page->readTime ?? 1;
    }
];
