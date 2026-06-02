<h5 class="fw800 p-2 rounded text-center mb-3" style="background: #e9e9e9;font-family: 'Arial';"><?=$toolbar_title?> Per Tanggal <?=tanggal($tanggal_awal)?> s.d <?=tanggal($tanggal_akhir)?></h5>
<table id="datatable-paket-meeting" class="table table-bordered table-sm fs14">
    <thead class="fw800">
        <tr>
            <td align="center" class="align-middle" width="1%">No</td>
            <td align="center" class="align-middle" width="25%">Judul Kegiatan</td>
            <td align="center" class="align-middle" width="10%">Nomor Surat Tugas</td>
            <td align="center" class="align-middle">Satuan Kerja / Tim Kerja</td>
            <td align="center" class="align-middle">Tanggal Mulai</td>
            <td align="center" class="align-middle">Tanggal Selesai</td>
            <td align="center" class="align-middle">Lokasi</td>
            <td align="center" class="align-middle">Nama Penginapan</td>
            <td align="center" class="align-middle">Status</td>
            <td align="center" class="align-middle">Nilai Tagihan/Realisasi</td>
            <td align="center" class="align-middle" width="1%">Aksi</td>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        $tnilai = 0;
        for ($i = 0; $i < count($result); $i++)
        {
            $lokasi    	    = $this->spj_model->get_lokasi($result[$i]->internal_id);
            $jumlah_tagihan = $this->spj_model->get_penugasan_paket_meeting_nilai($result[$i]->id);
            $tnilai += $jumlah_tagihan->nilai;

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
                <td align="center" width="1%"><?=$no++?>.</td>
                <td><?=$result[$i]->judul?></td>
                <td align="center"><?=$result[$i]->nomor_st ? $result[$i]->nomor_st : '-'?></td>
                <td align="center"><?=$result[$i]->pelaksana?><?php if ($result[$i]->pelaksana != $result[$i]->tim_kerja) { echo ' - '.$result[$i]->tim_kerja; } ?></td>
                <td align="center"><?=tanggal($result[$i]->start_date)?></td>
                <td align="center"><?=tanggal($result[$i]->end_date)?></td>
                <td align="center">
                    <?php
                    if ($lokasi)
                    {
                        foreach ($lokasi as $row_lokasi)
                        {
                            if ($result[$i]->jenis_perjadin == 1)
                            {
                                ?>
                                <?=$row_lokasi->negara_nama?>
                                <br>
                                <?php
                            }
                            else
                            {
                                ?>
                                <?=$row_lokasi->provinsi_nama?><?php if ($row_lokasi->kota_nama != '') { echo ", ".$row_lokasi->kota_nama; } ?>
                                <br>
                                <?php
                            }
                        }
                    }
                    ?>
                </td>
                <td><?=$result[$i]->nama_alias?></td>
                <td align="center"><?=$status_spj?></td>
                <td align="right"><?=rupiah2($jumlah_tagihan->nilai)?></td>
                <td align="center">
                    <a href="<?=site_url('espj/transaksi/pengajuan_nonperjadin_review/'.base64_encode($result[$i]->id))?>" class="btn btn-sm btn-default" title="Detail Paket Meeting" target="_blank"><i class="fa fa-eye"></i></a>
                </td>
            </tr>
            <?php
        }
        ?>
    </tbody>
    <tfoot class="fw800" style="background:azure;">
        <tr>
            <td colspan="9" align="center">Grand Total</td>
            <td align="right"><?=rupiah2($tnilai)?></td>
            <td></td>
        </tr>
    </tfoot>
</table>
<script type="text/javascript">
	$(document).ready(function () {
		$("#datatable-paket-meeting").dataTable({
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
