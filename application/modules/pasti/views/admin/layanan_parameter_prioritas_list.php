<div class="row">
    <div class="col-sm-12">
        <button type="button" class="btn btn-success btn-sm mb-2 add-prioritas" title="Tambah Parameter"><i class="fa fa-plus"></i> Tambah</button>
    </div>
    <div class="col-sm-12">
        <h5 class="fw800 text-center text-white rounded" style="background: #0058b4;padding: 8px;font-family: sans-serif;"><?=$toolbar_title?></h5>
    </div>
    <div class="col-sm-12">
        <table class="table table-sm table-bordered ffRoboto" id="dataTablesPrioritas">
            <thead class="ffSystemUi fw600">
                <tr>
                    <td align="center" class="align-middle" width="1%">No</td>
                    <td align="center" class="align-middle">Nama Parameter</td>
                    <td align="center" class="align-middle" width="1%">Aksi</td>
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
                        <td class="align-middle" align="center">
                            <div class="btn-group">
                                <button type="button" class="btn btn-default btn-sm">Action</button>
                                <button type="button" class="btn btn-default btn-sm dropdown-toggle dropdown-icon" data-toggle="dropdown" aria-expanded="false">
                                    <span class="sr-only">Toggle Dropdown</span>
                                </button>
                                <div class="dropdown-menu" role="menu" style="">
                                    <a class="dropdown-item fs14 edit-prioritas" data-id="<?=$row->id?>" href="#"><i class="fa fa-pencil mr-2 text-warning"></i>Ubah Parameter Prioritas</a>
                                    <div class="dropdown-divider m-0"></div>
                                    <a class="dropdown-item fs14 delete-prioritas" data-id="<?=$row->id?>" href="#"><i class="fa fa-trash mr-2 text-danger"></i>Hapus Parameter Prioritas</a>
                                </div>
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
		$("#dataTablesPrioritas").dataTable({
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