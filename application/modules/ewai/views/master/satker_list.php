<table id="datatable-<?=$active?>" class="table table-bordered table-striped table-sm mb-0">
    <thead>
        <tr>
            <td align="center" width="1%">No</td>
            <td>Unit Eselon</td>
            <td>Unit Kerja</td>
            <td>Nama Satker</td>
            <td>Referensi Satker</td>
            <td>Lokasi</td>
            <td>Mitra</td>
            <td>Active</td>
            <td align="center">Aksi</td>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        foreach ($result as $row)
        {
            if ($row->lokasi == 'KP')
            {
                $lokasi = 'Kantor Pusat';
            }
            else
            {
                $lokasi = 'Kantor Daerah';
            }
            ?>
            <tr>
                <td align="center"><?=$no++?>.</td>
                <td><?=$row->esselon?></td>
                <td width="7%"><?=$row->unit_kerja?></td>
                <td><?=$row->nama?></td>
                <td><?php if ($row->nama_referensi != '') { echo $row->nama_referensi; } else { echo '-'; }?></td>
                <td><?=$lokasi?></td>
                <td width="10%"><?=$row->inspektorat?></td>
                <td align="center">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="active<?=$active?>-<?=$row->id?>" onclick="activeChecked('active<?=$active?>-<?=$row->id?>')" <?php if ($row->active == 1) { echo 'checked'; } ?>>
                        <label class="custom-control-label" for="active<?=$active?>-<?=$row->id?>">&nbsp;</label>
                    </div>
                </td>
                <td width="5%" align="center">
                    <div class="btn-group" role="group" aria-label="Basic checkbox toggle button group">
                        <button type="button" class="btn btn-warning btn-sm action-manage" id="<?=$row->id?>" title="Ubah Data Satker"><i class="fa fa-pencil"></i></button>
                        <button type="button" class="btn btn-danger btn-sm action-delete" id="<?=$row->id?>" title="Ubah Data Satker"><i class="fa fa-trash"></i></button>
                        <!-- <a onclick="return confirm('Apakah anda yakin data tersebut akan dihapus?')" href="<?php echo site_url();?>ewai/master/satker_delete/<?=base64_encode($row->id)?>" class="btn btn-danger btn-sm" title="Hapus Data Satker"><i class="fa fa-trash"></i></a> -->
                    </div>
                </td>
            </tr>
            <?php
        }
        ?>
    </tbody>
</table>
<script type="text/javascript">
    $(document).ready(function () {
        $("#datatable-<?=$active?>").dataTable({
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
    });
</script>