<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Support\Str;

/**
 * Membaca definisi Buku Himpunan Data dari config/buku.php, menyusun baris/kolom,
 * dan membersihkan isian form menjadi array yang aman disimpan sebagai JSON.
 * Hanya key yang ada di config yang diterima; nilai pilihan di luar opsi dibuang.
 */
class Buku
{
    public static function babs(): array
    {
        return config('buku.bab');
    }

    public static function sections(?string $bab = null): array
    {
        $all = config('buku.sections');

        return $bab === null ? $all : array_filter($all, fn ($s) => $s['bab'] === $bab);
    }

    /** Kolom pilihan/isian sebuah grid (per_kelas dikembangkan menjadi VII/VIII/IX). */
    public static function groups(array $def): array
    {
        if (isset($def['per_kelas'])) {
            $groups = [];
            foreach (config('buku.kelas') as $key => $label) {
                $groups[$key] = ['label' => $label] + $def['per_kelas'];
            }

            return $groups;
        }

        return $def['groups'] ?? [];
    }

    /**
     * Baris grid/table berurutan. Tiap item: kind (heading|sub|row|custom), key, label, indent.
     */
    public static function items(array $def): array
    {
        $items = [];
        $rows = $def['rows'] ?? [];

        if (is_int($rows)) {
            $rows = array_fill(0, $rows, null);
        }

        foreach ($rows as $i => $row) {
            if (is_array($row) && isset($row['heading'])) {
                $items[] = ['kind' => 'heading', 'key' => null, 'label' => $row['heading'], 'indent' => false];
            } elseif (is_array($row) && isset($row['sub'])) {
                $items[] = ['kind' => 'sub', 'key' => null, 'label' => $row['sub'], 'indent' => false];
            } elseif ($row === null) {
                $items[] = ['kind' => 'row', 'key' => (string) $i, 'label' => null, 'indent' => false];
            } elseif (is_array($row)) {
                $items[] = ['kind' => 'row', 'key' => $row['key'], 'label' => $row['label'], 'indent' => $row['indent'] ?? false];
            } elseif (($def['type'] ?? '') === 'table') {
                $items[] = ['kind' => 'row', 'key' => (string) $i, 'label' => $row, 'indent' => false];
            } else {
                $items[] = ['kind' => 'row', 'key' => Str::slug($row, '_'), 'label' => $row, 'indent' => false];
            }
        }

        $base = count(array_filter($items, fn ($it) => $it['kind'] === 'row'));
        for ($c = 1; $c <= ($def['custom_rows'] ?? 0); $c++) {
            $items[] = [
                'kind' => 'custom',
                'key' => ($def['type'] ?? '') === 'table' ? (string) ($base + $c - 1) : 'c' . $c,
                'label' => null,
                'indent' => false,
            ];
        }

        return $items;
    }

    /** Bersihkan input form satu bagian. Mengembalikan [] bila tidak ada isi. */
    public static function normalize(array $def, mixed $input): array
    {
        $input = is_array($input) ? $input : [];

        return match ($def['type']) {
            'grid' => self::normalizeGrid($def, $input),
            'table' => self::normalizeTable($def, $input),
            'fields' => self::normalizeFields($def['fields'], $input),
            'lines' => self::normalizeLines($def, $input),
            default => [],
        };
    }

    private static function normalizeGrid(array $def, array $input): array
    {
        $groups = self::groups($def);
        $data = [];

        foreach (self::items($def) as $item) {
            if (! in_array($item['kind'], ['row', 'custom'], true)) {
                continue;
            }
            $row = is_array($input[$item['key']] ?? null) ? $input[$item['key']] : [];
            $out = [];

            foreach ($groups as $gKey => $g) {
                $value = $row[$gKey] ?? null;
                if (! is_string($value)) {
                    continue;
                }
                if (isset($g['options'])) {
                    if (array_key_exists($value, $g['options'])) {
                        $out[$gKey] = $value;
                    }
                } elseif (($v = self::clean($value, 255)) !== '') {
                    $out[$gKey] = $v;
                }
            }

            if (! empty($def['note']) && ($n = self::clean($row['__note'] ?? null, 255)) !== '') {
                $out['__note'] = $n;
            }
            if ($item['kind'] === 'custom' && ($l = self::clean($row['__label'] ?? null, 120)) !== '') {
                $out['__label'] = $l;
            }

            // Baris isian bebas tanpa nilai dan tanpa label dibuang.
            if ($out !== []) {
                $data[$item['key']] = $out;
            }
        }

        return $data;
    }

    private static function normalizeTable(array $def, array $input): array
    {
        $data = [];

        foreach (self::items($def) as $item) {
            $row = is_array($input[$item['key']] ?? null) ? $input[$item['key']] : [];
            $out = [];

            foreach ($def['columns'] as $cKey => $col) {
                if (($v = self::cleanTyped($col, $row[$cKey] ?? null)) !== null) {
                    $out[$cKey] = $v;
                }
            }
            if ($item['kind'] === 'custom' && ($l = self::clean($row['__label'] ?? null, 120)) !== '') {
                $out['__label'] = $l;
            }
            if ($out !== []) {
                $data[$item['key']] = $out;
            }
        }

        return $data;
    }

    private static function normalizeFields(array $fields, array $input): array
    {
        $data = [];
        foreach ($fields as $key => $f) {
            if (($v = self::cleanTyped($f, $input[$key] ?? null)) !== null) {
                $data[$key] = $v;
            }
        }

        return $data;
    }

    private static function normalizeLines(array $def, array $input): array
    {
        $data = [];
        foreach ($def['items'] as $key => $item) {
            $lines = is_array($input[$key] ?? null) ? $input[$key] : [];
            for ($i = 0; $i < $item['n']; $i++) {
                if (($v = self::clean($lines[$i] ?? null, 255)) !== '') {
                    $data[$key][$i] = $v;
                }
            }
        }

        return $data;
    }

    /** Nilai satu isian menurut tipenya; null bila kosong/tidak valid. */
    private static function cleanTyped(array $spec, mixed $value): int|string|null
    {
        if (! is_string($value) && ! is_int($value)) {
            return null;
        }
        $type = $spec['type'] ?? 'text';
        $value = (string) $value;

        switch ($type) {
            case 'radio':
            case 'select':
                return array_key_exists($value, $spec['options']) ? $value : null;
            case 'date':
                try {
                    return $value !== '' ? Carbon::createFromFormat('Y-m-d', $value)->toDateString() : null;
                } catch (\Throwable) {
                    return null;
                }
            case 'number':
                if (! preg_match('/^\d{1,3}$/', trim($value))) {
                    return null;
                }
                $n = (int) $value;

                return $n >= ($spec['min'] ?? 0) && $n <= ($spec['max'] ?? 999) ? $n : null;
            case 'textarea':
                $v = self::clean($value, 3000);

                return $v === '' ? null : $v;
            default:
                $v = self::clean($value, 255);

                return $v === '' ? null : $v;
        }
    }

    private static function clean(mixed $value, int $max): string
    {
        return is_string($value) ? mb_substr(trim($value), 0, $max) : '';
    }
}
