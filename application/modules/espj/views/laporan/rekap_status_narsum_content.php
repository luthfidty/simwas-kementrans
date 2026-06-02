<h5 class="fw800 p-2 rounded text-center mb-3" style="background: #e9e9e9;font-family: 'Arial';"><?=$toolbar_title?> Per Tanggal <?=tanggal($tanggal_awal)?> s.d <?=tanggal($tanggal_akhir)?></h5>
<table id="datatable-narsum" class="table table-bordered table-sm fs14">
    <thead class="fw800">
        <tr>
            <td align="center" class="align-middle" width="1%">No</td>
            <td align="center" class="align-middle">Judul Kegiatan</td>
            <td align="center" class="align-middle">Nomor Surat Tugas</td>
            <td align="center" class="align-middle">Satuan Kerja / Tim Kerja</td>
            <td align="center" class="align-middle">Tanggal Mulai</td>
            <td align="center" class="align-middle">Tanggal Selesai</td>
            <td align="center" class="align-middle">Tempat Pelaksanaan</td>
            <td align="center" class="align-middle">Status</td>
            <td align="center" colspan="2" class="align-middle">Nama Penerima Honor</td>
            <td align="center" class="align-middle">Jabatan Penerima Honor</td>
            <td align="center" class="align-middle">Unit Kerja</td>
            <td align="center" class="align-middle">Jumlah Honor (Rp)</td>
            <td align="center" class="align-middle">PPh (Rp)</td>
            <td align="center" class="align-middle">Jumlah Dibayarkan (Rp)</td>
            <td align="center" class="align-middle" width="1%">Aksi</td>
        </tr>
    </thead>
    <tbody>
        <?php
        $nomor = 1;
        $nomor_penerima = 1;
        $thonor = 0;
        $tpph = 0;
        $tdibayarkan = 0;
        $internal_id = '';
        $bulan_pemisah = '';
        $rowspans = array();
        // Hitung rowspan untuk setiap internal_id
        foreach ($result as $row) {
            if (!isset($rowspans[$row->internal_id])) {
                $rowspans[$row->internal_id] = 0;
            }
            $rowspans[$row->internal_id]++;
        }
        $printed = array();
        $actionPrinted = array();
        for ($i = 0; $i < count($result); $i++) {
            $lokasi = $this->spj_model->get_lokasi($result[$i]->internal_id);
            $jumlah_honor = $result[$i]->tarif_total * 1;
            $jumlah_pph = $result[$i]->tarif_pph * 1;
            $jumlah_dibayarkan = $jumlah_honor - $jumlah_pph;
            $thonor += $jumlah_honor;
            $tpph += $jumlah_pph;
            $tdibayarkan += $jumlah_dibayarkan;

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

            echo '<tr>';
            if (!isset($printed[$result[$i]->internal_id])) {
                // Baris pertama untuk internal_id, tampilkan cell utama dengan rowspan
                echo '<td align="center" rowspan="'.$rowspans[$result[$i]->internal_id].'">'.$nomor.'</td>';
                echo '<td rowspan="'.$rowspans[$result[$i]->internal_id].'">'.$result[$i]->judul.'</td>';
                echo '<td align="center" rowspan="'.$rowspans[$result[$i]->internal_id].'">'.$result[$i]->nomor_st.'</td>';
                // Tampilkan pelaksana tanpa duplikat jika sama dengan tim_kerja
                $pelaksana = $result[$i]->pelaksana;
                if (trim($result[$i]->pelaksana) == trim($result[$i]->tim_kerja)) {
                    // Jika sama, tampilkan satu saja
                    $pelaksana = $result[$i]->pelaksana;
                } else if ($result[$i]->tim_kerja != '') {
                    $pelaksana = $result[$i]->pelaksana.' - '.$result[$i]->tim_kerja;
                }
                echo '<td align="center" rowspan="'.$rowspans[$result[$i]->internal_id].'">'.$pelaksana.'</td>';
                echo '<td align="center" rowspan="'.$rowspans[$result[$i]->internal_id].'">'.tanggal2($result[$i]->start_date).'</td>';
                echo '<td align="center" rowspan="'.$rowspans[$result[$i]->internal_id].'">'.tanggal2($result[$i]->end_date).'</td>';
                $tempat_kegiatan = '';
                if (!empty($lokasi)) {
                    $parts = [];
                    foreach ($lokasi as $row_lokasi) {
                        if ($result[$i]->jenis_perjadin == 1) {
                            $parts[] = $row_lokasi->negara_nama;
                        } else {
                            $kota = (!empty($row_lokasi->kota_nama)) ? ', '.$row_lokasi->kota_nama : '';
                            $parts[] = $row_lokasi->provinsi_nama . $kota;
                        }
                    }
                    $tempat_kegiatan = implode('<br>', $parts);
                }
                echo '<td align="center" rowspan="'.$rowspans[$result[$i]->internal_id].'">'.$tempat_kegiatan.'</td>';
                echo '<td align="center" rowspan="'.$rowspans[$result[$i]->internal_id].'">'.$status_spj.'</td>';
                $printed[$result[$i]->internal_id] = true;
            }
            if ($internal_id != $result[$i]->internal_id) {
                $nomor_penerima = 1;
            }
            // Cell penerima honor dan detail
            echo '<td width="1%">'.$nomor_penerima.'</td>';
            echo '<td>'.$result[$i]->nama.'</td>';
            echo '<td>'.$result[$i]->jabatan.'</td>';
            echo '<td>'.$result[$i]->instansi.'</td>';
            echo '<td align="right">'.rupiah2($jumlah_honor).'</td>';
            echo '<td align="right">'.rupiah2($jumlah_pph).'</td>';
            echo '<td align="right">'.rupiah2($jumlah_dibayarkan).'</td>';
            // cetak aksi di ujung kolom, sekali saja per internal_id dengan rowspan
            if (!isset($actionPrinted[$result[$i]->internal_id])) {
                $actionPrinted[$result[$i]->internal_id] = true;
                echo '<td align="center" rowspan="'.$rowspans[$result[$i]->internal_id].'"><a href="'.base_url().'espj/transaksi/pengajuan_narsum_review/'.base64_encode($result[$i]->internal_id).'/'.base64_encode($result[$i]->spj_id).'" class="btn btn-sm btn-default" target="_blank"><i class="fa fa-eye"></i></a></td>';
            }
            echo '</tr>';
            $nomor_penerima++;
            if ($internal_id != $result[$i]->internal_id) {
                $nomor++;
            }
            $internal_id = $result[$i]->internal_id;
        }
        ?>
    </tbody>
    <tfoot class="fw800" style="background:azure;">
        <tr>
            <td colspan="12" align="center">Grand Total</td>
            <td align="right"><?=rupiah2($thonor)?></td>
            <td align="right"><?=rupiah2($tpph)?></td>
            <td align="right"><?=rupiah2($tdibayarkan)?></td>
            <td></td>
        </tr>
    </tfoot>
</table>
<script type="text/javascript">
	$(document).ready(function () {
		// $("#datatable-narsum").dataTable({
		// 	"dom": '<"dt-buttons"Bfli>rtp',
		// 	"responsive": false,
		// 	"autoWidth": false,
		// 	"fixedHeader": true,
        //     "order": [],
        //     "columnDefs": [
        //         { "orderable": false, "targets": [0,1,2,3,4,5,6] }, // kolom rowspan tidak bisa di-sort
        //         { "searchable": false, "targets": [0,1,2,3,4,5,6] } // kolom rowspan tidak bisa di-filter
        //     ],
		// 	"buttons": [
		// 		'colvis',
		// 		'copyHtml5',
		// 		],
		// 	"iDisplayLength": 50
		// });
	});
</script>
