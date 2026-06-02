<table class="table table-sm table-bordered mb-0">
    <thead class="text-white" style="background:#445485;">
        <tr>
            <td align="center" class="align-middle" width="1%" rowspan="2">No</td>
            <td align="center" class="align-middle" rowspan="2" width="20%">Satuan Kerja</td>
            <td align="center" class="align-middle" width="10%">Pagu Awal</td>
            <td align="center" class="align-middle" width="10%">Pagu Blokir</td>
            <td align="center" class="align-middle" width="10%">Pagu Pasca Total</td>
            <td align="center" class="align-middle" width="10%">RPD s.d. <?=$nama_bulan?></td>
            <td align="center" class="align-middle" width="10%">Realisasi s.d. <?=$nama_bulan?></td>
            <td align="center" class="align-middle" width="10%">Persentase Realisasi</td>
            <td align="center" class="align-middle" width="10%">Selisih</td>
            <td align="center" class="align-middle" width="10%">Sisa</td>
        </tr>
        <tr>
            <td align="center" class="align-middle">A</td>
            <td align="center" class="align-middle">B</td>
            <td align="center" class="align-middle">C = (A - B)</td>
            <td align="center" class="align-middle">D</td>
            <td align="center" class="align-middle">E</td>
            <td align="center" class="align-middle">F = (E ÷ C) × 100</td>
            <td align="center" class="align-middle">G = (E - D)</td>
            <td align="center" class="align-middle">H = (C - E)</td>
        </tr>
    </thead>
    <tbody>
        <?php
        $no          = 1;
        $tpagu       = 0;
        $tpagublokir = 0;
        $tpagutotal  = 0;
        $trealisasi  = 0;
        $trpd        = 0;
        $tselisih    = 0;
        $tsisa       = 0;
        foreach ($satuan_kerja as $row) {
            $pagu             = $this->pepka_program_kerja_model->get_anggaran_summary_pagu($tahun, $kode_sts_history, $row->id);
		    $realisasi        = $this->pepka_program_kerja_model->get_anggaran_summary_realisasi_periode($tanggal_awal, $tanggal_akhir, $status_tanggal, $row->id);
            $anggaran_satker  = $this->pepka_program_kerja_model->get_anggaran_rpd_satker($tahun, $kode_sts_history, $row->id);
            $nilai_pagu_total = $pagu->nilai_anggaran - $pagu->nilai_blokir;
            $persentase       = ($realisasi->nilai_anggaran / $nilai_pagu_total) * 100;

            if ($bulan == '01') {
                $rpd = $anggaran_satker->pok_nilai_1;
            } elseif ($bulan == '02') {
                $rpd = $anggaran_satker->pok_nilai_1 + $anggaran_satker->pok_nilai_2;
            } elseif ($bulan == '03') {
                $rpd = $anggaran_satker->pok_nilai_1 + $anggaran_satker->pok_nilai_2 + $anggaran_satker->pok_nilai_3;
            } elseif ($bulan == '04') {
                $rpd = $anggaran_satker->pok_nilai_1 + $anggaran_satker->pok_nilai_2 + $anggaran_satker->pok_nilai_3 + $anggaran_satker->pok_nilai_4;
            } elseif ($bulan == '05') {
                $rpd = $anggaran_satker->pok_nilai_1 + $anggaran_satker->pok_nilai_2 + $anggaran_satker->pok_nilai_3 + $anggaran_satker->pok_nilai_4 + $anggaran_satker->pok_nilai_5;
            } elseif ($bulan == '06') {
                $rpd = $anggaran_satker->pok_nilai_1 + $anggaran_satker->pok_nilai_2 + $anggaran_satker->pok_nilai_3 + $anggaran_satker->pok_nilai_4 + $anggaran_satker->pok_nilai_5 + $anggaran_satker->pok_nilai_6;
            } elseif ($bulan == '07') {
                $rpd = $anggaran_satker->pok_nilai_1 + $anggaran_satker->pok_nilai_2 + $anggaran_satker->pok_nilai_3 + $anggaran_satker->pok_nilai_4 + $anggaran_satker->pok_nilai_5 + $anggaran_satker->pok_nilai_6 + $anggaran_satker->pok_nilai_7;
            } elseif ($bulan == '08') {
                $rpd = $anggaran_satker->pok_nilai_1 + $anggaran_satker->pok_nilai_2 + $anggaran_satker->pok_nilai_3 + $anggaran_satker->pok_nilai_4 + $anggaran_satker->pok_nilai_5 + $anggaran_satker->pok_nilai_6 + $anggaran_satker->pok_nilai_7 + $anggaran_satker->pok_nilai_8;
            } elseif ($bulan == '09') {
                $rpd = $anggaran_satker->pok_nilai_1 + $anggaran_satker->pok_nilai_2 + $anggaran_satker->pok_nilai_3 + $anggaran_satker->pok_nilai_4 + $anggaran_satker->pok_nilai_5 + $anggaran_satker->pok_nilai_6 + $anggaran_satker->pok_nilai_7 + $anggaran_satker->pok_nilai_8 + $anggaran_satker->pok_nilai_9;
            } elseif ($bulan == '10') {
                $rpd = $anggaran_satker->pok_nilai_1 + $anggaran_satker->pok_nilai_2 + $anggaran_satker->pok_nilai_3 + $anggaran_satker->pok_nilai_4 + $anggaran_satker->pok_nilai_5 + $anggaran_satker->pok_nilai_6 + $anggaran_satker->pok_nilai_7 + $anggaran_satker->pok_nilai_8 + $anggaran_satker->pok_nilai_9 + $anggaran_satker->pok_nilai_10;
            } elseif ($bulan == '11') {
                $rpd = $anggaran_satker->pok_nilai_1 + $anggaran_satker->pok_nilai_2 + $anggaran_satker->pok_nilai_3 + $anggaran_satker->pok_nilai_4 + $anggaran_satker->pok_nilai_5 + $anggaran_satker->pok_nilai_6 + $anggaran_satker->pok_nilai_7 + $anggaran_satker->pok_nilai_8 + $anggaran_satker->pok_nilai_9 + $anggaran_satker->pok_nilai_10 + $anggaran_satker->pok_nilai_11;
            } elseif ($bulan == '12') {
                $rpd = $anggaran_satker->pok_nilai_1 + $anggaran_satker->pok_nilai_2 + $anggaran_satker->pok_nilai_3 + $anggaran_satker->pok_nilai_4 + $anggaran_satker->pok_nilai_5 + $anggaran_satker->pok_nilai_6 + $anggaran_satker->pok_nilai_7 + $anggaran_satker->pok_nilai_8 + $anggaran_satker->pok_nilai_9 + $anggaran_satker->pok_nilai_10 + $anggaran_satker->pok_nilai_11 + $anggaran_satker->pok_nilai_12;
            }

            $selisih     = $realisasi->nilai_anggaran - $rpd;
            $sisa        = $nilai_pagu_total - $realisasi->nilai_anggaran;

            $tpagu       += $pagu->nilai_anggaran;
            $tpagublokir += $pagu->nilai_blokir;
            $tpagutotal  += $pagu->nilai_anggaran - $pagu->nilai_blokir;
            $trealisasi  += $realisasi->nilai_anggaran;
            $trpd        += $rpd;
            $tselisih    += $selisih;
            $tsisa       += $sisa;
            ?>
            <tr>
                <td align="center"><?=$no++?></td>
                <td><?=$row->nama?></td>
                <td align="right"><?=rupiah2($pagu->nilai_anggaran)?></td>
                <td align="right"><?=rupiah2($pagu->nilai_blokir)?></td>
                <td align="right"><?=rupiah2($pagu->nilai_anggaran - $pagu->nilai_blokir)?></td>
                <td align="right"><?=rupiah2($rpd)?></td>
                <td align="right"><?=rupiah2($realisasi->nilai_anggaran)?></td>
                <td align="center"><?=round($persentase, 2)?>%</td>
                <td align="right"><?=rupiah2($selisih)?></td>
                <td align="right"><?=rupiah2($sisa)?></td>
            </tr>
            <?php
            $tpersentase = ($trealisasi / $tpagutotal) * 100;
        }
        ?>
    </tbody>
    <tfoot>
        <tr>
            <td align="center" colspan="2">Total</td>
            <td align="right"><?=rupiah2($tpagu)?></td>
            <td align="right"><?=rupiah2($tpagublokir)?></td>
            <td align="right"><?=rupiah2($tpagutotal)?></td>
            <td align="right"><?=rupiah2($trpd)?></td>
            <td align="right"><?=rupiah2($trealisasi)?></td>
            <td align="center"><?=round($tpersentase, 2)?>%</td>
            <td align="right"><?=rupiah2($tselisih)?></td>
            <td align="right"><?=rupiah2($tsisa)?></td>
        </tr>
    </tfoot>
</table>