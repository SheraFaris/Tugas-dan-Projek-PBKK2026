<?php
namespace App\Libraries;

/**
 * Skala angka/huruf: Peraturan Rektor ITS No. 33 Tahun 2025, Pasal 68.
 * Untuk prototipe S1, lulus diasumsikan minimal C. Tidak menentukan yudisium.
 */
final class HasilStudi
{
    public static function grade($score): ?array
    {
        if ($score === null || $score === '') return null;
        if (!is_numeric($score) || !is_finite((float)$score) || (float)$score < 0 || (float)$score > 100) {
            throw new \InvalidArgumentException('Nilai di luar rentang 0–100.');
        }
        // Batas angka bulat diaplikasikan pada nilai yang dibulatkan ke integer.
        $n = (int) round((float)$score, 0, PHP_ROUND_HALF_UP);
        foreach ([[86,'A',4.0],[76,'AB',3.5],[66,'B',3.0],[61,'BC',2.5],[56,'C',2.0],[41,'D',1.0],[0,'E',0.0]] as [$min,$letter,$weight]) {
            if ($n >= $min) return ['huruf'=>$letter,'bobot'=>$weight,'lulus'=>$weight >= 2.0];
        }
        return null;
    }

    public static function semester(array $rows): array
    {
        $out = [];
        foreach ($rows as $row) {
            $g = self::grade($row['nilai']);
            $row['grade'] = $g;
            $row['mutu'] = $g === null ? null : (int)$row['sks'] * $g['bobot'];
            $out[] = $row;
        }
        return $out;
    }

    // Transkrip memuat nilai terakhir yang sudah diisi per kode MK, bukan nilai tertinggi.
    // Periode harus diurutkan kronologis; pengambilan baru tanpa nilai tidak menimpa nilai lama.
    public static function transcript(array $rows): array
    {
        usort($rows, static function ($a, $b) {
            $key = static fn($r) => [
                $r['tahun_akademik'],
                $r['periode'] === 'Genap' ? 2 : 1,
                (int)$r['id_krs']
            ];
            return $key($a) <=> $key($b);
        });
        $latest = [];
        foreach ($rows as $row) {
            if ($row['nilai'] !== null && $row['nilai'] !== '') $latest[$row['kode_matakuliah']] = $row;
        }
        $out = array_values($latest);
        usort($out, static fn($a,$b) => $a['kode_matakuliah'] <=> $b['kode_matakuliah']);
        return self::semester($out);
    }

    public static function summary(array $rows): array
    {
        $s = ['sks_total'=>0,'sks_dinilai'=>0,'sks_lulus'=>0,'mutu'=>0.0,'ip'=>null,'pending'=>0];
        foreach ($rows as $row) {
            $sks = (int)$row['sks'];
            $s['sks_total'] += $sks;
            if ($row['grade'] === null) { $s['pending']++; continue; }
            $s['sks_dinilai'] += $sks;
            if ($row['grade']['lulus']) {
                $s['sks_lulus'] += $sks;
                $s['mutu'] += $row['mutu'];
            }
        }
        $s['ip'] = $s['sks_lulus'] ? $s['mutu'] / $s['sks_lulus'] : null;
        return $s;
    }
}
