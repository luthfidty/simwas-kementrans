<div class="row">
    <div class="col-sm-12">
        <table class="table table-sm table-bordered" id="dataTablesKontet">
            <thead>
                <tr>
                    <th align="center" width="1%">No</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <!-- <th>Author</th> -->
                    <th>Tanggal Publish</th>
                    <th>Tanggal Expired</th>
                    <th>Views</th>
                    <th>Pop Up</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($result as $row)
                {
                    $views     = $this->crm_posts_model->get_list_posts_view($row->id);
                    ?>
                    <tr>
                        <td align="center"><?=$no++?>.</td>
                        <td width="30%">
                            <?=$row->title?>
                        </td>
                        <td><?=$row->type?></td>
                        <!-- <td><?=$row->author_name?></td> -->
                        <td><?=tanggal2($row->published_at)?></td>
                        <td align="center"><?php if ($row->expired_at == null) { echo '-'; } else { echo tanggal2($row->expired_at);} ?></td>
                        <td align="center" width="1%"><b class="open-views cpointer" id="<?=$row->id?>"><?=COUNT($views)?></b></td>
                        <td align="center">
                            <?php if ($row->popup == 0) {
                                echo '<span class="badge bg-label-secondary fs12">TIDAK</span>';
                            } else {
                                echo '<span class="badge bg-label-success fs12">YA</span>';
                            } 
                            ?>
                        </td>
                        <td align="center">
                            <?php if ($row->status == 0) {
                                echo '<span class="badge bg-label-secondary fs12">DRAFT</span>';
                            } else {
                                echo '<span class="badge bg-label-success fs12">PUBLISHED</span>';
                            } 
                            ?>
                        </td>
                        <td align="center" width="10%">
                            <div class="btn-group" role="group" aria-label="Basic checkbox toggle button group">
                                <button type="button" class="btn btn-sm btn-outline-secondary fs14 fw200 action-manage" id="<?=$row->id?>" title="Manage Konten"><i class="fa fa-pencil"></i></button>
                                <button type="button" class="btn btn-sm btn-outline-secondary fs14 fw200 action-preview" id="<?=$row->id?>" title="Preview Konten"><i class="fa fa-search"></i></button>
                                <button type="button" class="btn btn-sm btn-outline-secondary fs14 fw200 action-thumbnail" id="<?=$row->id?>" title="Kelola Thumbnail"><i class="fa fa-image"></i></button>
                                <button type="button" class="btn btn-sm btn-danger fs14 fw200 action-delete" id="<?=$row->id?>" title="Hapus Konten"><i class="fa fa-trash"></i></button>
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
		$("#dataTablesKontet").dataTable({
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