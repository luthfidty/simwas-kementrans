<div class="row">
    <div class="col-sm-12">
        <table class="table table-sm table-bordered table-striped" id="dataTablesKP">
            <thead>
                <tr>
                    <td align="center" class="align-middle" width="1%">No</td>
                    <td align="center" class="align-middle" width="20%">Nama</td>
                    <td align="center" class="align-middle" width="15%">Jabatan</td>
                    <td align="center" class="align-middle" width="10%">Pangkat Dituju</td>
                    <td align="center" class="align-middle" width="10%">TMT Pangkat Terakhir</td>
                    <td align="center" class="align-middle" width="10%">TMT Pangkat Selanjutnya</td>
                    <td align="center" class="align-middle" width="15%">Keterangan</td>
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
                        <td class="align-middle"><?=$row->nama?></td>
                        <td class="align-middle"><?=$row->jabatan?></td>
                        <td class="align-middle" align="center"><?=$row->jenjang?></td>
                        <td class="align-middle" align="center"><?=date($row->tmt_awal)?></td>
                        <td class="align-middle" align="center"><?=date($row->tmt_akhir)?></td>
                        <td class="align-middle"><?=$row->keterangan?></td>
                        <td class="align-middle" align="center">
                            <div class="btn-group" role="group" aria-label="Basic checkbox toggle button group">
                                <button type="button" class="btn btn-sm btn-warning edit-kp" id="<?=$row->id?>"><i class="fa fa-pencil"></i></button>
                                <button type="button" class="btn btn-sm btn-danger delete-kp" id="<?=$row->id?>"><i class="fa fa-trash"></i></button>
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
		$("#dataTablesKP").dataTable({
            "dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": false,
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