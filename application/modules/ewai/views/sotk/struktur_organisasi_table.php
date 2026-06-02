<table id="datatable" class="table table-bordered table-striped">
    <thead>
        <tr>
            <td align="center" width="1%">No</td>
            <td>Level Struktur</td>
            <td>Tim</td>
            <td>Tugas</td>
            <td>Nama Pegawai</td>
            <td>Parent</td>
            <td align="center">Aksi</td>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        foreach ($result as $row)
        {
        ?>
            <tr>
                <td align="center"><?=$no++?>.</td>
                <td><?=$row->level_struktur?></td>
                <td><?=$row->tim?></td>
                <td><?= !empty($row->tugas) ? $row->tugas : '-' ?></td>
                <td><?=$row->nama_pegawai?></td>
                <td><?=$row->id_parent_level_struktur .' - '.$row->parent_nama_pegawai.' - '.$row->tim?></td>
                <td width="10%" align="center">
                    <div class="btn-group" role="group" aria-label="Basic checkbox toggle button group">
                        <button type="button" class="btn btn-warning btn-sm edit-struktur" id="<?=$row->id?>" title="Ubah Data Struktur Organisasi"><i class="fa fa-pencil"></i></button>
                        <button type="button" class="btn btn-danger btn-sm delete-struktur" id="<?=$row->id?>" title="Delete Data Struktur Organisasi"><i class="fa fa-trash"></i></button>
                        <!-- <a onclick="return confirm('Apakah anda yakin data tersebut akan dihapus?')" href="<?php echo site_url();?>ewai/sotk/struktur_organisasi_delete/<?=base64_encode($row->id)?>" class="btn btn-danger btn-sm delete-struktur" title="Hapus Data Struktur Organisasi"><i class="fa fa-trash"></i></a> -->
                    </div>
                </td>
            </tr>	
        <?php
        }
        ?>
    </tbody>
</table>

<script>
    $(document).ready(function() {
        $("#datatable").dataTable({
            "dom": '<"dt-buttons"Bfli>rtp',
            "pageLength": 25,
                "responsive": true,
                "autoWidth": false,
                "fixedHeader": true,
                "buttons": [
                'colvis',
                'copyHtml5',
                'csvHtml5',
                'excelHtml5',
                'print'
                ],
		});
    })
</script>