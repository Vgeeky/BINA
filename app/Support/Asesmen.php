<?php

namespace App\Support;

/** Pembaca instrumen (config/asesmen.php) dan penghitung skor. */
class Asesmen
{
    public static function jenis(): array
    {
        return array_keys(config('asesmen'));
    }

    public static function ada(string $jenis): bool
    {
        return array_key_exists($jenis, config('asesmen'));
    }

    public static function instrumen(string $jenis): array
    {
        return config("asesmen.$jenis");
    }

    /**
     * Daftar pernyataan: [no => ['no','dimensi','teks','balik']]. Urutan tampil diacak
     * secara tetap (bukan acak tiap muat) agar dimensi tidak tampak berkelompok.
     */
    public static function butir(string $jenis): array
    {
        $out = [];
        foreach (self::instrumen($jenis)['item'] as $i => $it) {
            $no = $i + 1;
            $out[] = ['no' => $no, 'dimensi' => $it[0], 'teks' => $it[1], 'balik' => ($it[2] ?? null) === 'R'];
        }
        usort($out, fn ($a, $b) => crc32($jenis . $a['no']) <=> crc32($jenis . $b['no']));

        return $out;
    }

    public static function jumlahButir(string $jenis): int
    {
        return count(self::instrumen($jenis)['item']);
    }

    /**
     * Hitung skor. $jawaban: [no => 1..4]. Mengembalikan
     * ['skor' => [kode => jumlah], 'ringkasan' => string, 'maks' => int per dimensi].
     */
    public static function nilai(string $jenis, array $jawaban): array
    {
        $skor = array_fill_keys(array_keys(self::instrumen($jenis)['dimensi']), 0);
        $banyak = $skor;

        foreach (self::instrumen($jenis)['item'] as $i => $it) {
            $v = (int) ($jawaban[$i + 1] ?? 0);
            if ($v < 1 || $v > 4) {
                continue;
            }
            if (($it[2] ?? null) === 'R') {
                $v = 5 - $v;
            }
            $skor[$it[0]] += $v;
            $banyak[$it[0]]++;
        }

        $urut = $skor;
        arsort($urut);
        $top = array_slice(array_keys($urut), 0, 3);

        $ringkasan = match ($jenis) {
            'karir' => implode('', $top),
            'majemuk' => implode(', ', array_map(fn ($k) => self::instrumen($jenis)['dimensi'][$k]['nama'], $top)),
            default => '',
        };

        return ['skor' => $skor, 'ringkasan' => $ringkasan, 'maks' => max($banyak) * 4, 'min' => max($banyak)];
    }

    /** Tingkat untuk Kepribadian: rendah / sedang / tinggi. */
    public static function tingkat(int $skor, int $maks): string
    {
        $r = $skor / max($maks, 1);

        return $r >= 0.72 ? 'tinggi' : ($r <= 0.48 ? 'rendah' : 'sedang');
    }
}
