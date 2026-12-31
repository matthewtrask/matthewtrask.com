<?php

namespace App\Listeners;

use TightenCo\Jigsaw\Jigsaw;

/**
 * Copies unpublished posts marked `preview: true` into source/_previews, so the
 * `previews` collection builds them at an unlisted URL (see config.php).
 *
 * The folder is kept between builds and only changed files are written, so
 * `npm run watch` does not loop on its own output.
 */
class SyncPreviewPosts
{
    public function handle(Jigsaw $jigsaw)
    {
        $source     = $jigsaw->getSourcePath();
        $previewDir = $source . '/_previews';
        $wanted     = [];

        foreach (glob($source . '/_posts/*.md') as $file) {
            $contents = file_get_contents($file);

            if (! preg_match('/^---\s*\n(.*?)\n---/s', $contents, $block)) {
                continue;
            }

            $isPreview   = preg_match('/^preview:\s*true\s*$/mi', $block[1]);
            $isPublished = ! preg_match('/^published:\s*false\s*$/mi', $block[1]);

            if ($isPreview && ! $isPublished) {
                $wanted[basename($file)] = $contents;
            }
        }

        if (! $wanted && ! is_dir($previewDir)) {
            return;
        }

        if (! is_dir($previewDir)) {
            mkdir($previewDir, 0755, true);
        }

        foreach ($wanted as $name => $contents) {
            $target = $previewDir . '/' . $name;
            if (! file_exists($target) || file_get_contents($target) !== $contents) {
                file_put_contents($target, $contents);
            }
        }

        foreach (glob($previewDir . '/*.md') as $existing) {
            if (! isset($wanted[basename($existing)])) {
                unlink($existing);
            }
        }
    }
}
