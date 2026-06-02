<div class="row">
    <div class="col-sm-12">
        <!-- <h5 class="fw800 text-center text-white rounded" style="background: #0058b4;padding: 8px;font-family: sans-serif;">Peta Jabatan <?=$satker->nama?> Tahun <?=$tahun?></h5> -->
    </div>
    <div class="col-sm-12">
        <button type="button" class="btn btn-primary btn-default manage-pj"><i class="mdi mdi-plus me-1"></i> Tambah Peta Jabatan</button>
    </div>
    <div class="col-sm-12">
        <table class="table table-sm table-bordered table-striped" id="dataTablesJabatan">
            <thead class="tb-header-primary">
                <tr>
                    <td align="center" class="tvalign text-white" rowspan="2" width="1%">No</td>
                    <td align="center" class="tvalign text-white" rowspan="2" width="20%">Nomenklatur Jabatan</td>
                    <td align="center" class="tvalign text-white" rowspan="2" width="5%">ABK</td>
                    <td align="center" class="tvalign text-white" rowspan="2" width="5%">Bezetting</td>
                    <td align="center" class="tvalign text-white" rowspan="2" width="5%">+/-</td>
                    <td align="center" class="tvalign text-white" colspan="5">Penataan SDM Formasi</td>
                    <td align="center" class="tvalign text-white" rowspan="2" width="15%">Peruntukan Formasi</td>
                    <td align="center" class="tvalign text-white" rowspan="2" width="15%">Nama Pegawai</td>
                    <td align="center" class="tvalign text-white" rowspan="2" width="5%">Aksi</td>
                </tr>
                <tr>
                    <td align="center" class="tvalign text-white" width="5%">PNS</td>
                    <td align="center" class="tvalign text-white" width="5%">CPNS</td>
                    <td align="center" class="tvalign text-white" width="5%">PPPK</td>
                    <td align="center" class="tvalign text-white" width="5%">Total</td>
                    <td align="center" class="tvalign text-white" width="5%">+/-</td>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($result as $row) {
                    $jumlah_abk_bezetting = $row->abk - $row->bezetting;
                    $jumlah_formasi       = $row->pns + $row->cpns + $row->pppk;
                    $jumlah_formasi2      = $jumlah_abk_bezetting - $jumlah_formasi;
                    ?>
                    <tr>
                        <td class="tvalign text-dark" align="center"><?=$no++?>.</td>
                        <td class="tvalign text-dark"><?=$row->jabatan_nama?></td>
                        <td class="tvalign text-dark" align="center"><?=$row->abk?></td>
                        <td class="tvalign text-dark" align="center"><?=$row->bezetting?></td>
                        <td class="tvalign text-dark" align="center"><?=$jumlah_abk_bezetting?></td>
                        <td class="tvalign text-dark" align="center"><?=$row->pns?></td>
                        <td class="tvalign text-dark" align="center"><?=$row->cpns?></td>
                        <td class="tvalign text-dark" align="center"><?=$row->pppk?></td>
                        <td class="tvalign text-dark" align="center"><?=$jumlah_formasi?></td>
                        <td class="tvalign text-dark" align="center"><?=$jumlah_formasi2?></td>
                        <td class="tvalign text-dark"><?=$row->peruntukan_formasi?></td>
                        <td class="tvalign text-dark"><?=$row->keterangan_pegawai?></td>
                        <td class="tvalign text-dark" align="center">
                            <div class="btn-group" role="group" aria-label="Basic checkbox toggle button group">
                                <button type="button" class="btn btn-sm btn-warning edit-pj" id="<?=$row->id?>"><i class="fa fa-pencil"></i></button>
                                <button type="button" class="btn btn-sm btn-danger delete-pj" id="<?=$row->id?>"><i class="fa fa-trash"></i></button>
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
		$("#dataTablesJabatan").dataTable({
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