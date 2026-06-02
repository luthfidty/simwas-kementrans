<div class="row">
    <div class="col-sm-12">
        <button type="button" class="btn btn-tool btn-default manage-sk mt-2 mb-0 mx-2"><i class="fas fa-plus"></i> Tambah Data</button>
    </div>
    <div class="col-sm-12">
        <table class="table table-sm table-bordered ffSystemUi" id="dataTablesSK">
            <thead style="background: #323d90;color: white;">
                <tr>
                    <td align="center" class="tvalign" width="1%">No</td>
                    <td align="center" class="tvalign" width="15%">Nomor Surat</td>
                    <td align="center" class="tvalign" width="55%">Judul</td>
                    <td align="center" class="tvalign" width="30%">File Pendukung</td>
                    <td align="center" class="tvalign" width="1%">Aksi</td>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($result as $row) {
                    ?>
                    <tr>
                        <td align="center"><?=$no++?>.</td>
                        <td><?=$row->nomor?></td>
                        <td><?=$row->judul?></td>
                        <td>
                            <a href="<?=base_url()?>uploads/lampiran/tlhp/<?=$row->file_pendukung?>" target="_blank"><i class="fa fa-file-pdf-o mr-1"></i><?=$row->file_pendukung?></a>
                        </td>
                        <td align="center">
                            <button type="button" class="btn btn-sm btn-warning edit-sk" id="<?=$row->id?>"><i class="fa fa-pencil"></i></button>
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
		$("#dataTablesSK").dataTable({
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": false,
			"paging":   false,
			"ordering": false,
			"searching": false,
			"info": false,
		});
	});
</script>