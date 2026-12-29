<?php

namespace App\Services;

class InvitationConfig
{
    public static function defaults(): array
    {
        $sections = [];
        foreach (array_keys(config('mirae.sections')) as $key) {
            $sections[] = ['key' => $key, 'enabled' => true];
        }

        return [
            'theme' => ['color' => '#A98538', 'font' => 'Playfair Display', 'background' => null, 'variant' => 'classic'],
            'hero' => ['title' => 'The Wedding Of', 'tagline' => 'Kami mengundang Anda untuk hadir di hari bahagia kami'],
            'about' => [
                'text' => 'Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud menyelenggarakan pernikahan putra-putri kami.',
                'groom_bio' => '',
                'bride_bio' => '',
            ],
            'love_story' => [
                'heading' => 'Our Love Story',
                'intro' => 'Dua hati, satu tujuan, menuju bahagia selamanya.',
                'items' => [],
            ],
            'rsvp' => ['max_person' => 5],
            'closing' => [
                'text' => 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.',
                'signature' => 'Kami yang berbahagia',
            ],
            'sections' => $sections,
        ];
    }

    /** Gabungkan default bawaan, default template, dan isi yang disimpan customer. */
    public static function merge(array $template, array $saved): array
    {
        $cfg = array_replace_recursive(self::defaults(), self::withoutLists($template), self::withoutLists($saved));

        foreach ([$saved, $template] as $src) {
            if (isset($src['love_story']['items'])) {
                $cfg['love_story']['items'] = array_values($src['love_story']['items']);
                break;
            }
        }

        $cfg['sections'] = self::normalizeSections($saved['sections'] ?? $template['sections'] ?? []);

        return $cfg;
    }

    private static function withoutLists(array $a): array
    {
        unset($a['sections']);
        if (isset($a['love_story']['items'])) {
            unset($a['love_story']['items']);
        }

        return $a;
    }

    /** Pastikan semua section dikenal ada, urutan dari data, sisanya nonaktif di akhir. */
    public static function normalizeSections(array $sections): array
    {
        $known = array_keys(config('mirae.sections'));
        $out = [];
        $seen = [];
        foreach ($sections as $s) {
            $key = $s['key'] ?? null;
            if ($key && in_array($key, $known, true) && ! isset($seen[$key])) {
                $out[] = ['key' => $key, 'enabled' => (bool) ($s['enabled'] ?? true)];
                $seen[$key] = true;
            }
        }
        foreach ($known as $key) {
            if (! isset($seen[$key])) {
                $out[] = ['key' => $key, 'enabled' => empty($sections)];
            }
        }

        return $out;
    }
}
