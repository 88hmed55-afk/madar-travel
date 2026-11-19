<?php

namespace Database\Seeders;

use App\Models\Media;
use Illuminate\Database\Seeder;

/**
 * Creates the local demo media index from config/madar_images.php.
 *
 * Media.path is the manifest's BASE path (no "-960.webp" suffix, no leading
 * slash) so responsive components can reverse-lookup the config key and build
 * a srcset. Missing keys are skipped safely. The built-in key list is used
 * only when the curated manifest is entirely absent; it must never add
 * placeholder paths alongside a real manifest because those files do not
 * exist on disk.
 */
final class DemoMediaSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [];
        $manifestKeys = $this->manifestKeys();

        // Curated manifest wins completely: no synthetic pkg-*/hotel-*/* path
        // is indexed once the real image library is available.
        $keys = $manifestKeys !== [] ? $manifestKeys : array_keys(madar_image_builtin_catalog());

        foreach ($keys as $key) {
            $entry = madar_image_entry((string) $key);
            $base = $entry['base_path'];

            if ($base === '' || isset($rows[$base])) {
                continue;
            }

            $rows[$base] = ['key' => (string) $key, 'entry' => $entry];
        }

        foreach ($rows as $base => $meta) {
            $key = $meta['key'];
            $entry = $meta['entry'];
            [$width, $height, $size] = $this->inspectFile($key, $base, $entry);

            Media::updateOrCreate(['path' => $base], [
                'disk' => 'public',
                'mime' => 'image/webp',
                'size' => $size,
                'width' => $width,
                'height' => $height,
                'alt_text' => $entry['alt']['en'] ?? madar_image_alt($key, 'en'),
                'alt_text_ar' => $entry['alt']['ar'] ?? madar_image_alt($key, 'ar'),
                'visibility' => 'public',
            ]);
        }
    }

    /**
     * @return array<int,string>
     */
    private function manifestKeys(): array
    {
        $config = config('madar_images');
        if (! is_array($config)) {
            return [];
        }

        $keys = [];
        $walk = function ($node, string $prefix = '') use (&$walk, &$keys): void {
            foreach ($node as $key => $value) {
                $key = (string) $key;

                if ($key === 'fallback' || $key === 'default') {
                    continue;
                }

                $full = $prefix === '' ? $key : $prefix.'.'.$key;

                if (is_array($value) && (isset($value['path']) || isset($value['src']) || isset($value['file']) || isset($value['base']) || isset($value['base_path']))) {
                    $keys[] = $full;
                } elseif (is_string($value) && str_starts_with($value, 'images/')) {
                    $keys[] = $full;
                } elseif (is_array($value)) {
                    $walk($value, $full);
                }
            }
        };

        $walk($config);

        return array_values(array_unique($keys));
    }

    /**
     * Manifest dimensions win; getimagesize is used only when they are absent.
     * File size is read from disk whenever the generated WebP exists.
     *
     * @return array{0:int,1:int,2:int}
     */
    private function inspectFile(string $key, string $base, array $entry): array
    {
        $width = (int) ($entry['width'] ?? 0) > 0 ? (int) $entry['width'] : 1200;
        $height = (int) ($entry['height'] ?? 0) > 0 ? (int) $entry['height'] : 800;
        $size = 0;
        $dimsFromManifest = (int) ($entry['width'] ?? 0) > 0 && (int) ($entry['height'] ?? 0) > 0;

        $candidates = array_unique(array_filter([
            $base,
            $base.'.webp',
            ltrim((string) madar_image_variant_path('/'.ltrim($base, '/'), 960), '/'),
            ltrim(madar_image($key, 960), '/'),
        ]));

        foreach ($candidates as $candidate) {
            $absolute = public_path(str_replace('/', DIRECTORY_SEPARATOR, ltrim($candidate, '/')));

            if (! is_file($absolute)) {
                continue;
            }

            $size = (int) (@filesize($absolute) ?: 0);
            if (! $dimsFromManifest) {
                $info = @getimagesize($absolute);

                if (is_array($info) && (int) ($info[0] ?? 0) > 0 && (int) ($info[1] ?? 0) > 0) {
                    $width = (int) $info[0];
                    $height = (int) $info[1];
                }
            }

            break;
        }

        return [$width, $height, $size];
    }
}
