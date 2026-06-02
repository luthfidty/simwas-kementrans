<div class="row">
    <div class="col-sm-12">
        <button type="button" class="btn btn-primary manage-referensi"><i class="mdi mdi-plus me-1"></i> Tambah Referensi</button>
    </div>
    <div class="col-sm-12">
        <table class="table table-sm table-bordered table-striped" id="dataTablesReferensi">
            <thead>
                <tr>
                    <td align="center" class="align-middle" width="1%">No</td>
                    <td align="center" class="align-middle" width="1%">Tahun</td>
                    <td align="center" class="align-middle" width="15%" colspan="2">Nama</td>
                    <td align="center" class="align-middle" width="15%">Satuan Kerja</td>
                    <td align="center" class="align-middle" width="10%">Jenjang / Target</td>
                    <td align="center" class="align-middle" width="10%">Bulan Pembagi</td>
                    <td align="center" class="align-middle" width="8%">Koefisien</td>
                    <td align="center" class="align-middle" width="8%">Saldo Angka Kredit</td>
                    <td align="center" class="align-middle" width="8%">Nilai Angka Kredit</td>
                    <td align="center" class="align-middle" width="5%">Aksi</td>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($result as $row) {
                    ?>
                    <tr>
                        <td class="align-middle" align="center"><?=$no++?>.</td>
                        <td class="align-middle" align="center"><?=$row->tahun?></td>
                        <td align="center" class="align-middle" width="1%">
                            <img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm mr-1"> 
                        </td>
                        <td class="align-middle"><?=$row->pegawai_nama?></td>
                        <td class="align-middle"><?=$row->satuan_kerja?></td>
                        <td class="align-middle"><?=$row->jenjang_nama?> - <?=$row->jenjang_target * 1?></td>
                        <td class="align-middle" align="center"><?php if ($row->bulan_pembagi != '') { echo $row->bulan_pembagi; } else { echo 'Mengikuti Bulan Berjalan'; } ?></td>
                        <td class="align-middle" align="center"><?=$row->koefisien_konversi?></td>
                        <td class="align-middle" align="center"><?=$row->nilai_saldo?></td>
                        <td class="align-middle" align="center"><?=$row->nilai_angka_kredit?></td>
                        <td class="align-middle" align="center">
                            <div class="btn-group" role="group" aria-label="Basic checkbox toggle button group">
                                <button type="button" class="btn btn-sm btn-warning edit-referensi" id="<?=$row->id?>"><i class="fa fa-pencil"></i></button>
                                <button type="button" class="btn btn-sm btn-danger delete-referensi" id="<?=$row->id?>"><i class="fa fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script type="text/javascript">
	$(document).ready(function () {
		$("#dataTablesReferensi").dataTable({
            "dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": true,
			"paging":   false,
			"ordering": false,
			"searching": true,
			"info": true,
            "buttons": [
                'colvis',
                'copyHtml5',
                // 'csvHtml5',
                // 'excelHtml5',
                // 'pdfHtml5',
                // 'print'
			],
		});
	});
</script>