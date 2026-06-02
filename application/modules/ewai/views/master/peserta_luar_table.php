<table id="datatable" class="table table-bordered table-striped table-sm">
    <thead>
        <tr>
            <td align="center" width="1%">No</td>
            <td>Nama</td>
            <td>NIP</td>
            <td>Jabatan</td>
            <td>Pangkat - Golongan</td>
            <td>KL / Unit Kerja</td>
            <td>NPWP</td>
            <td>Bank</td>
            <td>Rekening Nomor</td>
            <td>Rekening Nama</td>
            <td>Telp</td>
            <td>Email</td>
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
                <td><?=$row->nama?></td>
                <td><?=$row->nip?></td>
                <td><?=$row->jabatan?></td>
                <td><?=$row->pangkat_golongan?></td>
                <td><?=$row->instansi?> <?=$row->unit_kerja?></td>
                <td><?=$row->npwp?></td>
                <td><?=$row->bank?></td>
                <td><?=$row->rekening_no?></td>
                <td><?=$row->rekening_nama?></td>
                <td><?=$row->telepon_no?></td>
                <td><?=$row->email?></td>
                <td width="5%" align="center">
                    <div class="btn-group" role="group" aria-label="Basic checkbox toggle button group">
                        <button type="button" id="<?=$row->id?>" class="btn btn-warning btn-sm action-ubah" title="Ubah Data Peserta Luar"><i class="fa fa-pencil"></i></button>
                        <button type="button" id="<?=$row->id?>" class="btn btn-danger btn-sm action-delete" title="Hapus Data Peserta Luar"><i class="fa fa-trash"></i></button>
                        <!-- <a onclick="return confirm('Apakah anda yakin data tersebut akan dihapus?')" href="<?php echo site_url();?>ewai/master/peserta_luar_delete/<?=base64_encode($row->id)?>" class="btn btn-danger btn-sm" title="Hapus Data Peserta Luar"><i class="fa fa-trash"></i></a> -->
                    </div>
                </td>
            </tr>
            <?php
        }
        ?>
    </tbody>
</table>

<script>
    $(document).ready(function () {
        $("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": true,
            "paging": false,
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