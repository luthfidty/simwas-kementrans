<h5 class="fw800 p-2 rounded text-center mb-3" style="background: #e9e9e9;font-family: 'Arial';"><?=$toolbar_title?> Per Tanggal <?=tanggal2($tanggal_awal)?> s.d <?=tanggal2($tanggal_akhir)?></h5>
<table id="datatable-sk" class="table table-bordered table-sm fs14">
    <thead class="fw800">
        <tr>
            <td align="center" class="align-middle" width="1%">No</td>
            <td align="center" class="align-middle">Nomor SK</td>
            <td align="center" class="align-middle">Jenis SK</td>
            <td align="center" class="align-middle" width="20%">Uraian SK</td>
            <td align="center" class="align-middle">Tanggal SK</td>
            <td align="center" class="align-middle" width="20%">Uraian SPJ</td>
            <td align="center" class="align-middle">Periode SPJ</td>
            <td align="center" class="align-middle">Status</td>
            <td align="center" class="align-middle">Nilai Kotor</td>
            <td align="center" class="align-middle">PPH 21</td>
            <td align="center" class="align-middle">Nilai Bersih</td>
            <td align="center" class="align-middle" width="1%">Aksi</td>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        $tnilaikotor  = 0;
        $tpph21       = 0;
        $tnilaibersih = 0;
        for ($i = 0; $i < count($result); $i++) {
            $total_pph21  = $this->laporan_model->get_total_pph21_sk($result[$i]->id);
            $total_bersih = $this->laporan_model->get_total_bersih_sk($result[$i]->id);

            $tnilaikotor  += $result[$i]->total_nominal;
            $tpph21       += $total_pph21;
            $tnilaibersih += $total_bersih;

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
                <td><?=$result[$i]->nomor_sk?></td>
                <td><?=$result[$i]->jenis_sk?></td>
                <td style="word-break: break-word;"><?=$result[$i]->sk_master_uraian?></td>
                <td><?=tanggal2($result[$i]->sk_master_tanggal)?></td>
                <td style="word-break: break-word;"><?=$result[$i]->uraian?></td>
                <td><?=getRangeBulanTahun($result[$i]->periode_awal, $result[$i]->periode_akhir)?></td>
                <td align="center"><?=$status_spj?></td>
                <td align="right"><?=rupiah2($result[$i]->total_nominal)?></td>
                <td align="right"><?=rupiah2($total_pph21)?></td>
                <td align="right"><?=rupiah2($total_bersih)?></td>
                <td align="center">
                    <a href="<?=site_url('espj/transaksi/pengajuan_sk_review/'.base64_encode($result[$i]->id))?>" class="btn btn-sm btn-default" title="Detail Belanja Pegawai" target="_blank"><i class="fa fa-eye"></i></a>
                </td>
            </tr>
            <?php
        }
        ?>
    </tbody>
    <tfoot class="fw800" style="background:azure;">
        <tr>
            <td colspan="8" align="center">Grand Total</td>
            <td align="right"><?=rupiah2($tnilaikotor)?></td>
            <td align="right"><?=rupiah2($tpph21)?></td>
            <td align="right"><?=rupiah2($tnilaibersih)?></td>
            <td></td>
        </tr>
    </tfoot>
</table>
<script type="text/javascript">
	$(document).ready(function () {
		$("#datatable-sk").dataTable({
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
