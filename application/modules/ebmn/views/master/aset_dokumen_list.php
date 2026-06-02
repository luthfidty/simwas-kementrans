<table class="table table-sm table-bordered mb-0">
    <thead>
        <tr style="background: antiquewhite;">
            <td align="center" colspan="4">Data File Pendukung</td>
        </tr>
        <tr>
            <td align="center" width="1%">No</td>
            <td align="center">Nama File</td>
            <td align="center">Keterangan</td>
            <td align="center">Aksi</td>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($result) {
            $no = 1;
            foreach ($result as $row) {
                ?>
                <tr>
                    <td align="center"><?=$no++?>.</td>
                    <td><a href="<?=base_url('uploads/lampiran/ebmn/master/'.$row->file_pendukung)?>" target="_blank"><?=$row->file_pendukung?></a></td>
                    <td><?=$row->keterangan?></td>
                    <td align="center">
                        <button type="button" class="btn btn-danger btn-xs action-delete-dokumen" id="<?=$row->id?>" title="Hapus File Pendukung"><i class="fa fa-trash"></i></button>
                    </td>
                </tr>
                <?php
            }
        } else {
            ?>
            <tr>
                <td colspan="4" align="center"><i class="fa fa-info-circle mr-1"></i>Tidak ada dokumen pendukung</td>
            </tr>
            <?php
        }
        ?>
    </tbody>
</table>
<script>
    $(document).ready(function() {
        const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

        $('.action-delete-dokumen').on('click', function() {
            var id = $(this).attr('id');
            if (confirm('Apakah Anda yakin ingin menghapus dokumen ini?')) {
                $.ajax({
                    url: '<?=base_url('ebmn/master/aset_dokumen_delete')?>',
                    type: 'POST',
                    data: {id: id},
                    dataType: 'json',
                    success: function(dt) {
                        Toast.fire({
                            icon: dt.status,
                            title: dt.msg
                        });

                        if (dt.status == 'success') {
                            loadDokumen();
                        }
                    }
                });
            }
        });
    });
</script>