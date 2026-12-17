<?php

namespace App\Services;

use App\Models\AnggotaKelas;
use App\Models\BobotKriteria;
use App\Models\KategoriMasalah;
use App\Models\PenilaianSaw;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SawCalculatorService
{
    /**
     * Menghitung matriks keputusan X, normalisasi R, nilai preferensi V_i,
     * peringkat, dan rekomendasi kategori untuk seluruh siswa pada suatu semester.
     *
     * @return array{
     *   kriterias: Collection,
     *   rows: array<int, array<string, mixed>>,
     *   total_bobot: float
     * }
     */
    public function hitungSemester(int $idSemester): array
    {
        $bobotList = BobotKriteria::with('kriteria')
            ->where('id_semester', $idSemester)
            ->orderBy('id_kriteria')
            ->get();

        $totalBobot = (float) $bobotList->sum('bobot');

        $anggotaList = AnggotaKelas::with([
            'siswa.user',
            'rombonganBelajar.kelas',
            'klasifikasiSiswa.kategoriMasalah',
            'penilaianSaws.subKriteria',
        ])
            ->whereHas('rombonganBelajar', fn ($q) => $q->where('id_semester', $idSemester))
            ->get();

        if ($bobotList->isEmpty() || $anggotaList->isEmpty()) {
            return [
                'kriterias' => $bobotList,
                'rows' => [],
                'total_bobot' => $totalBobot,
            ];
        }

        // Ambil nilai mentah x_ij dan hitung max/min per kriteria untuk normalisasi
        $rawMatrix = [];
        $maxPerKriteria = [];
        $minPerKriteria = [];

        foreach ($anggotaList as $anggota) {
            $penilaianByKriteria = $anggota->penilaianSaws->keyBy('id_kriteria');
            foreach ($bobotList as $bk) {
                $nilai = $penilaianByKriteria->has($bk->id_kriteria)
                    ? (float) $penilaianByKriteria[$bk->id_kriteria]->subKriteria->nilai_rating
                    : 0.0;

                $rawMatrix[$anggota->id_anggota_kelas][$bk->id_kriteria] = $nilai;

                if ($nilai > 0) {
                    $maxPerKriteria[$bk->id_kriteria] = max($maxPerKriteria[$bk->id_kriteria] ?? $nilai, $nilai);
                    $minPerKriteria[$bk->id_kriteria] = min($minPerKriteria[$bk->id_kriteria] ?? $nilai, $nilai);
                }
            }
        }

        $kategoris = KategoriMasalah::orderBy('nilai_min')->get();
        $rows = [];

        foreach ($anggotaList as $anggota) {
            $hasAnyScore = $anggota->penilaianSaws->isNotEmpty();
            $nilaiInput = [];
            $nilaiNormal = [];
            $nilaiTerbobot = [];
            $totalPreferensi = 0.0;

            foreach ($bobotList as $bk) {
                $idK = $bk->id_kriteria;
                $x = $rawMatrix[$anggota->id_anggota_kelas][$idK] ?? 0.0;
                $bobotEfektif = $totalBobot > 0 ? ($bk->bobot / $totalBobot) : 0.0;

                $r = 0.0;
                if ($x > 0) {
                    if ($bk->kriteria->atribut === 'benefit') {
                        $max = $maxPerKriteria[$idK] ?? 0.0;
                        $r = $max > 0 ? ($x / $max) : 0.0;
                    } else {
                        $min = $minPerKriteria[$idK] ?? 0.0;
                        $r = $min > 0 ? ($min / $x) : 0.0;
                    }
                }

                $wR = $r * $bobotEfektif;
                $nilaiInput[$idK] = $x;
                $nilaiNormal[$idK] = round($r, 4);
                $nilaiTerbobot[$idK] = round($wR, 4);
                $totalPreferensi += $wR;
            }

            $totalPreferensi = round($totalPreferensi, 4);
            $rekomendasi = $hasAnyScore ? $this->matchKategori($totalPreferensi, $kategoris) : null;

            $rows[] = [
                'anggota' => $anggota,
                'has_score' => $hasAnyScore,
                'nilai_input' => $nilaiInput,
                'nilai_normal' => $nilaiNormal,
                'nilai_terbobot' => $nilaiTerbobot,
                'total_preferensi' => $totalPreferensi,
                'rekomendasi_kategori' => $rekomendasi,
                'klasifikasi_resmi' => $anggota->klasifikasiSiswa,
                'peringkat' => null,
            ];
        }

        // Urutkan descending berdasarkan V_i (yang sudah dinilai didahulukan)
        usort($rows, function (array $a, array $b) {
            if ($a['has_score'] !== $b['has_score']) {
                return $b['has_score'] <=> $a['has_score'];
            }
            return $b['total_preferensi'] <=> $a['total_preferensi'];
        });

        $rank = 1;
        foreach ($rows as &$row) {
            if ($row['has_score']) {
                $row['peringkat'] = $rank++;
            }
        }
        unset($row);

        return [
            'kriterias' => $bobotList,
            'rows' => $rows,
            'total_bobot' => $totalBobot,
        ];
    }

    /**
     * Membaca hasil kalkulasi langsung dari SQL View v_perhitungan_saw.
     */
    public function getViewRows(int $idSemester): Collection
    {
        return DB::table('v_perhitungan_saw')
            ->where('id_semester', $idSemester)
            ->orderBy('nama_siswa')
            ->orderBy('kode_kriteria')
            ->get();
    }

    private function matchKategori(float $nilaiVi, Collection $kategoris): ?KategoriMasalah
    {
        foreach ($kategoris as $kat) {
            if ($nilaiVi >= $kat->nilai_min && $nilaiVi <= $kat->nilai_max) {
                return $kat;
            }
        }

        return $kategoris->last();
    }
}
