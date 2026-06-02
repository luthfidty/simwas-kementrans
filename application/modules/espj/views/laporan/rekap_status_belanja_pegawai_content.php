<h5 class="fw800 p-2 rounded text-center mb-3" style="background: #e9e9e9;font-family: 'Arial';"><?=$toolbar_title?> Per Tanggal <?=tanggal2($tanggal_awal)?> s.d <?=tanggal2($tanggal_akhir)?></h5>
<table id="datatable-belanja-pegawai" class="table table-bordered table-sm fs14">
    <thead class="fw800">
        <tr>
            <td align="center" class="align-middle" width="1%">No</td>
            <td align="center" class="align-middle">Jenis SPP</td>
            <td align="center" class="align-middle" width="20%">Uraian SPP</td>
            <td align="center" class="align-middle">Nomor SPP</td>
            <td align="center" class="align-middle">Tanggal SPP</td>
            <td align="center" class="align-middle">Nomor SPM</td>
            <td align="center" class="align-middle">Tanggal SPM</td>
            <td align="center" class="align-middle">Nomor SP2D</td>
            <td align="center" class="align-middle">Tanggal SP2D</td>
            <td align="center" class="align-middle">Status</td>
            <td align="center" class="align-middle">Nilai SPP</td>
            <td align="center" class="align-middle">Potongan SPP</td>
            <td align="center" class="align-middle">Nilai Pembayaran</td>
            <td align="center" class="align-middle" width="1%">Aksi</td>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        $tnilai = 0;
        $tpotongan = 0;
        $ttotal = 0;
        for ($i = 0; $i < count($result); $i++) {
            $spm  = $this->spm_model->get_list('BELANJA PEGAWAI', $result[$i]->id);
            $sp2d = $this->sp2d_model->get_list('BELANJA PEGAWAI', $result[$i]->id);

            $tnilai    += $result[$i]->nilai;
            $tpotongan += $result[$i]->potongan;
            $ttotal    += $result[$i]->total;

            if ($result[$i]->status == '0') {
                $status_spj    = 'Belum Diajukan';
            } else if ($result[$i]->status == '1') {
                $status_spj    = 'Menunggu Persetujuan PPK';
            } else if ($result[$i]->status == '2') {
                $status_spj    = 'Diterima PPK';
            } else if ($result[$i]->status == '3') {
                $status_spj    = 'Menunggu Persetujuan Bendahara';
            } else if ($result[$i]->status == '4') {
                $status_spj    = 'Dikembalikan PPK';
            } else if ($result[$i]->status == '5') {
                $status_spj    = 'Proses Pembayaran';
            } else if ($result[$i]->status == '6') {
                $status_spj    = 'Telah Dibayar';
            } else if ($result[$i]->status == '7') {
                $status_spj    = 'Dikembalikan Bendahara';
            }
            ?>
            <tr>
                <td align="center"><?=$no++?>.</td>
                <td>
                    <!-- <?=$result[$i]->kode_spp?> - <?=$result[$i]->nama_spp?><br>
                    <?=$result[$i]->kode_spp_sub?> - <?=$result[$i]->nama_spp_sub?><br>
                    <?=$result[$i]->kode_spp_sub_detail?> - <?=$result[$i]->nama_spp_sub_detail?> -->
                    <?=$result[$i]->kode_spp_sub_detail?> - <?=$result[$i]->nama_spp_sub_detail?>
                </td>
                <td style="word-break: break-word;"><?=$result[$i]->uraian?></td>
                <td><?=$result[$i]->nomor?></td>
                <td><?=tanggal2($result[$i]->tanggal)?></td>
                <td>
                    <?php
                    if ($spm) {
                        foreach ($spm as $row_spm) {
                            echo $row_spm->nomor.'<br>';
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
                <td>
                    <?php
                    if ($sp2d) {
                        foreach ($sp2d as $row_sp2d) {
                            echo $row_sp2d->nomor.'<br>';
                        }
                    } else {
                        echo '-';
                    }
                    ?>
                </td>
                <td>
                    <?php
                    if ($sp2d) {
                        foreach ($sp2d as $row_sp2d) {
                            echo tanggal2($row_sp2d->tanggal).'<br>';
                        }
                    } else {
                        echo '-';
                    }
                    ?>
                </td>
                <td align="center"><?=$status_spj?></td>
                <td align="right"><?=rupiah2($result[$i]->nilai)?></td>
                <td align="right"><?=rupiah2($result[$i]->potongan)?></td>
                <td align="right"><?=rupiah2($result[$i]->total)?></td>
                <td align="center">
                    <a href="<?=site_url('espj/transaksi/pengajuan_belanja_review/'.base64_encode($result[$i]->id))?>" class="btn btn-sm btn-default" title="Detail Belanja Pegawai" target="_blank"><i class="fa fa-eye"></i></a>
                </td>
            </tr>
            <?php
        }
        ?>
    </tbody>
    <tfoot class="fw800" style="background:azure;">
        <tr>
            <td colspan="10" align="center">Grand Total</td>
            <td align="right"><?=rupiah2($tnilai)?></td>
            <td align="right"><?=rupiah2($tpotongan)?></td>
            <td align="right"><?=rupiah2($ttotal)?></td>
            <td></td>
        </tr>
    </tfoot>
</table>
<script type="text/javascript">
	$(document).ready(function () {
		$("#datatable-belanja-pegawai").dataTable({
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
