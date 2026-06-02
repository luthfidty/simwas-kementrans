<h5 class="fw800 p-2 rounded text-center mb-3" style="background: #e9e9e9;font-family: 'Arial';"><?=$toolbar_title?> Per Tanggal <?=tanggal($tanggal_awal)?> s.d <?=tanggal($tanggal_akhir)?></h5>
<table id="datatable-perjadin" class="table table-bordered table-sm fs14">
    <thead class="fw800">
        <tr>
            <td class="align-middle" align="center" width="1%">No</td>
            <td class="align-middle" align="center" width="35%">Judul Kegiatan</td>
            <td class="align-middle" align="center" width="10%">Nomor Surat Tugas</td>
            <td class="align-middle" align="center" width="10%">Satuan Kerja / Tim Kerja</td>
            <td class="align-middle" align="center">Tanggal Mulai</td>
            <td class="align-middle" align="center">Tanggal Selesai</td>
            <td class="align-middle" align="center">Lokasi</td>
            <td class="align-middle" align="center" width="7%">Status</td>
            <!-- <td class="align-middle" align="center" colspan="4">Komponen Biaya</td> -->
            <td class="align-middle" align="center" width="7%">Total</td>
            <td class="align-middle" align="center" width="1%">Aksi</td>
        </tr>
        <!-- <tr>
            <td class="align-middle" align="center" width="7%">Biaya Transportasi</td>
            <td class="align-middle" align="center" width="7%">Uang Harian</td>
            <td class="align-middle" align="center" width="7%">Biaya Penginapan</td>
            <td class="align-middle" align="center" width="7%">Uang Representasi</td>
        </tr> -->
    </thead>
    <tbody>
        <?php
        $no            = 1;
        $ttransportasi = 0;
        $tuangharian   = 0;
        $tpenginapan   = 0;
        $trepresentasi = 0;
        $tuangmuka     = 0;
        $ttotal        = 0;
        for ($i = 0; $i < count($result); $i++)
        {
            $biaya_transportasi = $this->spj_model->get_penugasan_perjadin_pegawai_komponen($result[$i]->id, 'ALL', '1');
            $uang_harian        = $this->spj_model->get_penugasan_perjadin_pegawai_komponen($result[$i]->id, 'ALL', '2');
            $biaya_penginapan   = $this->spj_model->get_penugasan_perjadin_pegawai_komponen($result[$i]->id, 'ALL', '3');
            $uang_representasi  = $this->spj_model->get_penugasan_perjadin_pegawai_komponen($result[$i]->id, 'ALL', '4');
            $lokasi    	        = $this->spj_model->get_lokasi($result[$i]->id);
            $biaya_total        = (($biaya_transportasi->jumlah + $uang_harian->jumlah + $biaya_penginapan->jumlah + $uang_representasi->jumlah) - $uang_muka->jumlah) * 1;

            if ($biaya_total > 0)
            {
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

                $ttransportasi += $biaya_transportasi->jumlah;
                $tuangharian   += $uang_harian->jumlah;
                $tpenginapan   += $biaya_penginapan->jumlah;
                $trepresentasi += $uang_representasi->jumlah;
                $tuangmuka     += $uang_muka->jumlah;
                $ttotal        += $biaya_total;
                ?>
                <tr>
                    <td align="center"><?=$no++?>.</td>
                    <td title="<?=$result[$i]->judul?>"><?=$result[$i]->judul?></td>
                    <td align="center"><?=$result[$i]->nomor_st ? $result[$i]->nomor_st : '-'?></td>
                    <td align="center"><?=$result[$i]->pelaksana?><?php if ($result[$i]->pelaksana != $result[$i]->tim_kerja) { echo ' - '.$result[$i]->tim_kerja; } ?></td>
                    <td align="center"><?=tanggal2($result[$i]->start_date)?></td>
                    <td align="center"><?=tanggal2($result[$i]->end_date)?></td>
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
                    <td align="center"><?=$status_spj?></td>
                    <!-- <td class="fw400" align="right"><?=rupiah2($biaya_transportasi->jumlah)?></td>
                    <td class="fw400" align="right"><?=rupiah2($uang_harian->jumlah)?></td>
                    <td class="fw400" align="right"><?=rupiah2($biaya_penginapan->jumlah)?></td>
                    <td class="fw400" align="right"><?=rupiah2($uang_representasi->jumlah)?></td> -->
                    <td class="fw600" align="right"><?=rupiah2($biaya_total)?></td>
                    <td align="center">
                        <a href="<?=site_url('espj/transaksi/pengajuan_review/'.base64_encode($result[$i]->id).'/'.base64_encode($result[$i]->spj_id))?>" class="btn btn-sm btn-default" title="Detail Perjadin" target="_blank"><i class="fa fa-eye"></i></a>
                    </td>
                </tr>
                <?php
            }
        }
        ?>
    </tbody>
    <tfoot class="fw800" style="background:azure;">
        <tr>
            <td align="center" colspan="8">Grand Total</td>
            <!-- <td class="fw600" align="right"><?=rupiah2($ttransportasi)?></td>
            <td class="fw600" align="right"><?=rupiah2($tuangharian)?></td>
            <td class="fw600" align="right"><?=rupiah2($tpenginapan)?></td>
            <td class="fw600" align="right"><?=rupiah2($trepresentasi)?></td> -->
            <td class="fw600" align="right"><?=rupiah2($ttotal)?></td>
            <td></td>
        </tr>
    </tfoot>
</table>
<script type="text/javascript">
	$(document).ready(function () {
		$("#datatable-perjadin").dataTable({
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
