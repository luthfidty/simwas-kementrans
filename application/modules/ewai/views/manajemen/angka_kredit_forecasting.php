<div class="row">
    <div class="col-sm-12">
        <button type="button" class="btn btn-primary manage-forecasting"><i class="mdi mdi-plus me-1"></i> Tambah Forecasting</button>
    </div>
    <div class="col-sm-12">
        <table class="table table-sm table-bordered table-striped" id="dataTablesForecasting">
            <thead>
                <tr>
                    <td align="center" class="align-middle" rowspan="2" width="1%">No</td>
                    <td align="center" class="align-middle" rowspan="2" width="15%" colspan="2">Nama</td>
                    <td align="center" class="align-middle" rowspan="2" width="15%">Satuan Kerja</td>
                    <td align="center" class="align-middle" rowspan="2" width="8%">Jenjang Dituju</td>
                    <td align="center" class="align-middle" colspan="4">Forecast AK Mencukupi Diklat Penjenjangan</td>
                    <td align="center" class="align-middle" rowspan="2" width="8%">Aksi</td>
                </tr>
                <tr>
                    <td align="center" class="align-middle" width="8%">Skenario I</td>
                    <td align="center" class="align-middle" width="8%">Skenario II</td>
                    <td align="center" class="align-middle" width="8%">Skenario III</td>
                    <td align="center" class="align-middle" width="8%">Skenario IV</td>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($result as $row) {
                    ?>
                    <tr>
                        <td class="align-middle" align="center"><?=$no++?>.</td>
                        <td align="center" class="align-middle" width="1%">
                            <img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm mr-1"> 
                        </td>
                        <td class="align-middle"><?=$row->pegawai_nama?></td>
                        <td class="align-middle"><?=$row->satuan_kerja?></td>
                        <td class="align-middle" align="center"><?php if ($row->jenjang_dituju != '') { echo $row->jenjang_dituju; } else { echo '-'; } ?></td>
                        <td class="align-middle" align="center"><?=$row->skenario1?></td>
                        <td class="align-middle" align="center"><?=$row->skenario2?></td>
                        <td class="align-middle" align="center"><?=$row->skenario3?></td>
                        <td class="align-middle" align="center"><?=$row->skenario4?></td>
                        <td class="align-middle" align="center">
                            <div class="btn-group" role="group" aria-label="Basic checkbox toggle button group">
                                <button type="button" class="btn btn-sm btn-warning edit-forecasting" id="<?=$row->id?>"><i class="fa fa-pencil"></i></button>
                                <button type="button" class="btn btn-sm btn-danger delete-forecasting" id="<?=$row->id?>"><i class="fa fa-trash"></i></button>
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
		$("#dataTablesForecasting").dataTable({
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