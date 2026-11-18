<?php

namespace App\Support;

/**
 * Pembaca instrumen (config/asesmen.php) dan penghitung skor.
 * Tiga tipe: 'skala' (1..N), 'pilihan' (pilih 1 dari 3), 'pk' (paling/paling tidak, gaya DISC).
 */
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

    public static function tipe(string $jenis): string
    {
        return self::instrumen($jenis)['tipe'] ?? 'skala';
    }

    public static function jumlahButir(string $jenis): int
    {
        return count(self::instrumen($jenis)['item']);
    }

    /** Butir untuk ditampilkan, urut sesuai config. Nomor jawaban = urutan (1..n). */
    public static function butir(string $jenis): array
    {
        $tipe = self::tipe($jenis);
        $out = [];
        foreach (self::instrumen($jenis)['item'] as $i => $it) {
            $no = $i + 1;
            $out[] = match ($tipe) {
                'pilihan' => ['no' => $no, 'teks' => $it[0], 'opsi' => $it[1]],
                'pk' => ['no' => $no, 'kata' => array_map(fn ($w) => $w[0], $it)],
                default => ['no' => $no, 'teks' => $it[1]],
            };
        }

        return $out;
    }

    /** Skor tertinggi yang mungkin per dimensi. */
    public static function maks(string $jenis): array
    {
        $ins = self::instrumen($jenis);
        $tipe = self::tipe($jenis);
        $m = array_fill_keys(array_keys($ins['dimensi']), 0);

        foreach ($ins['item'] as $it) {
            if ($tipe === 'pk') {
                foreach ($it as $w) {
                    $m[$w[1]]++;
                }
            } elseif ($tipe === 'pilihan') {
                foreach (array_keys($ins['dimensi']) as $k) {
                    $m[$k]++;
                }
                // tiap pertanyaan memberi 1 poin ke tepat satu dimensi; maksimum per dimensi = jumlah pertanyaan
            } else {
                $m[$it[0]] += max(array_keys($ins['skala']));
            }
        }

        return $m;
    }

    /**
     * Periksa & bersihkan jawaban dari form. Mengembalikan [jawaban_bersih, pesan_galat|null].
     * Jawaban lengkap wajib: semua butir terisi dan valid.
     */
    public static function periksa(string $jenis, mixed $mentah): array
    {
        $tipe = self::tipe($jenis);
        $ins = self::instrumen($jenis);
        $n = self::jumlahButir($jenis);
        $mentah = is_array($mentah) ? $mentah : [];
        $bersih = [];

        for ($no = 1; $no <= $n; $no++) {
            $v = $mentah[$no] ?? $mentah[(string) $no] ?? null;

            if ($tipe === 'pk') {
                $p = is_array($v) ? (int) ($v['p'] ?? 0) : 0;
                $k = is_array($v) ? (int) ($v['k'] ?? 0) : 0;
                if ($p < 1 || $p > 4 || $k < 1 || $k > 4) {
                    continue;
                }
                if ($p === $k) {
                    return [[], "Nomor $no: kata untuk P dan K tidak boleh sama."];
                }
                $bersih[$no] = ['p' => $p, 'k' => $k];
            } elseif ($tipe === 'pilihan') {
                $v = (int) $v;
                if ($v >= 1 && $v <= 3) {
                    $bersih[$no] = $v;
                }
            } else {
                $v = (int) $v;
                if (isset($ins['skala'][$v])) {
                    $bersih[$no] = $v;
                }
            }
        }

        if (count($bersih) < $n) {
            return [[], 'Masih ada ' . ($n - count($bersih)) . ' nomor yang belum dijawab.'];
        }

        return [$bersih, null];
    }

    /**
     * Hitung skor.
     * - skala  : skor[kode] = jumlah nilai
     * - pilihan: skor[kode] = banyak pilihan jatuh ke kode itu
     * - pk     : skor = ['M' => [kode => dipilih paling sesuai], 'L' => [kode => dipilih paling tidak sesuai]]
     * Mengembalikan ['skor' => ..., 'ringkasan' => string].
     */
    public static function nilai(string $jenis, array $jawaban): array
    {
        $ins = self::instrumen($jenis);
        $kode = array_keys($ins['dimensi']);
        $tipe = self::tipe($jenis);
        $nama = fn ($k) => $ins['dimensi'][$k]['nama'];

        if ($tipe === 'pk') {
            $M = array_fill_keys($kode, 0);
            $L = $M;
            foreach ($ins['item'] as $i => $words) {
                $j = $jawaban[$i + 1] ?? null;
                if (! is_array($j) || ! isset($words[$j['p'] - 1], $words[$j['k'] - 1])) {
                    continue;
                }
                $M[$words[$j['p'] - 1][1]]++;
                $L[$words[$j['k'] - 1][1]]++;
            }
            $net = array_map(fn ($k) => $M[$k] - $L[$k], $kode);
            $net = array_combine($kode, $net);
            arsort($net);
            $atas = array_slice(array_keys($net), 0, 2);

            return ['skor' => ['M' => $M, 'L' => $L], 'ringkasan' => implode(' + ', array_map($nama, $atas))];
        }

        $skor = array_fill_keys($kode, 0);

        foreach ($ins['item'] as $i => $it) {
            $v = (int) ($jawaban[$i + 1] ?? 0);
            if ($tipe === 'pilihan') {
                if ($v >= 1 && $v <= 3) {
                    $skor[$kode[$v - 1]]++;
                }
            } elseif (isset($ins['skala'][$v])) {
                $skor[$it[0]] += $v;
            }
        }

        $maks = self::maks($jenis);
        $rasio = [];
        foreach ($skor as $k => $s) {
            $rasio[$k] = $maks[$k] > 0 ? $s / $maks[$k] : 0;
        }
        arsort($rasio);
        $atas = array_slice(array_keys($rasio), 0, $tipe === 'pilihan' ? 1 : 3);

        $ringkasan = $jenis === 'minat'
            ? implode('', $atas)
            : implode(', ', array_map($nama, $atas));

        return ['skor' => $skor, 'ringkasan' => $ringkasan];
    }
}
