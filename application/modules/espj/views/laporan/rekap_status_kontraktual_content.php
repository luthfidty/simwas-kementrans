<h5 class="fw800 p-2 rounded text-center mb-3" style="background: #e9e9e9;font-family: 'Arial';"><?=$toolbar_title?> Per Tanggal <?=tanggal2($tanggal_awal)?> s.d <?=tanggal2($tanggal_akhir)?></h5>
<table id="datatable-kontraktual" class="table table-bordered table-sm fs14">
    <thead class="fw800">
        <tr>
            <td align="center" class="align-middle" rowspan="2" width="1%">No</td>
            <td align="center" class="align-middle" rowspan="2">Jenis Belanja</td>
            <td align="center" class="align-middle" rowspan="2">Program (MAK)</td>
            <td align="center" class="align-middle" rowspan="2">Uraian Kontrak</td>
            <td align="center" class="align-middle" rowspan="2">Penyedia</td>
            <td align="center" class="align-middle" colspan="6">SPK</td>
            <td align="center" class="align-middle" colspan="2">BAST</td>
            <td align="center" class="align-middle" colspan="2">Pembayaran</td>
            <td align="center" class="align-middle" rowspan="2" width="1%">Aksi</td>
        </tr>
        <tr>
            <td align="center" class="align-middle">No Kontrak</td>
            <td align="center" class="align-middle">Tanggal Kontrak</td>
            <td align="center" class="align-middle">Nilai Kontrak</td>
            <td align="center" class="align-middle">Jangka Waktu</td>
            <td align="center" class="align-middle">Tanggal Mulai</td>
            <td align="center" class="align-middle">Tanggal Selesai</td>
            <td align="center" class="align-middle">No BAST</td>
            <td align="center" class="align-middle">Tanggal BAST</td>
            <td align="center" class="align-middle">Nilai</td>
            <td align="center" class="align-middle">Tanggal SPM</td>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        $tnilai_kontrak = 0;
        for ($i = 0; $i < count($result); $i++) {
            $bast = $this->spj_kontraktual_model->get_detail_kontraktual_spj($result[$i]->id, 'BAST/BAPP');
            $spm  = $this->spm_model->get_list('KONTRAKTUAL', $result[$i]->id);

            $tnilai_kontrak += $result[$i]->nilai_kontrak * 1;
            ?>
            <tr>
                <td align="center"><?=$no++?>.</td>
                <td><?=$result[$i]->jenis_belanja?></td>
                <td><?=$result[$i]->mak ? $result[$i]->mak : '-'?></td>
                <td><?=$result[$i]->uraian_kontrak?></td>
                <td><?=$result[$i]->supplier_nama ? $result[$i]->supplier_nama : '-'?></td>
                <td style="word-break: break-word;"><?=$result[$i]->nomor_kontrak?></td>
                <td><?=tanggal2($result[$i]->tanggal_kontrak)?></td>
                <td align="right"><?=rupiah2($result[$i]->nilai_kontrak)?></td>
                <td><?=$result[$i]->jangka_waktu?> Hari</td>
                <td><?=tanggal2($result[$i]->tanggal_mulai_kontrak)?></td>
                <td><?=tanggal2($result[$i]->tanggal_selesai_kontrak)?></td>
                <td style="word-break: break-word;">
                    <?php
                    if ($bast) {
                        foreach ($bast as $row_bast) {
                            echo $row_bast->nomor.'<br>';
                        }
                    } else {
                        echo '-';
                    }
                    ?>
                </td>
                <td>
                    <?php
                    if ($bast) {
                        foreach ($bast as $row_bast) {
                            echo tanggal2($row_bast->tanggal).'<br>';
                        }
                    } else {
                        echo '-';
                    }
                    ?>
                </td>
                <td align="right">
                    <?php
                    if ($spm) {
                        foreach ($spm as $row_spm) {
                            echo rupiah2($row_spm->nominal).'<br>';
                        }
                    } else {
                        echo '-';
                    }
                    ?>
                </td>
                <td>
                <?php
                    if ($spm) {
                        foreach ($spm as $row_spm) {
                            echo tanggal2($row_spm->tanggal).'<br>';
                        }
                    } else {
                        echo '-';
                    }
                    ?>
                </td>
                <td align="center">
                    <a href="<?=site_url('espj/transaksi/pengajuan_kontraktual_review/'.base64_encode($result[$i]->id))?>" class="btn btn-sm btn-default" title="Detail Kontraktual" target="_blank"><i class="fa fa-eye"></i></a>
                </td>
            </tr>
            <?php
        }
        ?>
    </tbody>
    <tfoot class="fw800" style="background:azure;">
        <tr>
            <td align="center" colspan="7">Grand Total</td>
            <td align="right"><?=rupiah2($tnilai_kontrak)?></td>
            <td colspan="8"></td>
        </tr>
    </tfoot>
</table>
<script type="text/javascript">
	$(document).ready(function () {
		$("#datatable-kontraktual").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
				'colvis',
				'copyHtml5',
				],
			"iDisplayLength": 50
		});
	});
</script>
