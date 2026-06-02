<table class="table table-sm table-bordered table-striped mb-0 mt-3" id="datatableParameter">
    <thead>
        <tr class="fw800">
            <td>KELOMPOK / SUB KELOMPOK GAP KOMPETENSI</td>
            <td>AKSI</td>
        </tr>
    </thead>
    <tbody>
        <?php
        foreach ($result as $row) {
            $subkelompok = $this->wai_subkelompok_kompetensi_model->get_list_by_kelompok($row->id);
            ?>
            <tr>
                <td><b class="text-primary"><?=$row->nama?></b></td>
                <td width="10%" align="center">
                    <button type="button" class="btn btn-sm btn-warning manage-kelompok" id="<?=$row->id?>" title="Ubah Kelompok Gap Kompetensi"><i class="fa fa-pencil"></i></button>
                    <button type="button" class="btn btn-sm btn-danger delete-kelompok" id="<?=$row->id?>" title="Hapus Kelompok Gap Kompetensi"><i class="fa fa-trash"></i></button>
                </td>
            </tr>
            <?php
            foreach ($subkelompok as $rowsub) {
                ?>
                <tr>
                    <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?=$rowsub->nama?><?php if ($rowsub->jabatan_nama != '') { echo ' ('.$rowsub->jabatan_nama.')'; } ?></td>
                    <td width="10%" align="center">
                        <button type="button" class="btn btn-sm btn-warning manage-subkelompok" id="<?=$rowsub->id?>" title="Ubah Sub Kelompok Gap Kompetensi"><i class="fa fa-pencil"></i></button>
                        <button type="button" class="btn btn-sm btn-danger delete-subkelompok" id="<?=$rowsub->id?>" title="Hapus Sub Kelompok Gap Kompetensi"><i class="fa fa-trash"></i></button>
                    </td>
                </tr>
                <?php
            }
        }
        ?>
    </tbody>
</table>
<script type="text/javascript">
	$(document).ready(function () {
		$("#datatableParameter").dataTable({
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