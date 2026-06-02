<table class="table table-sm table-bordered table-striped mb-0 mt-3" id="datatableSaran">
    <thead>
        <tr class="fw800">
            <td width="1%">No</td>
            <td>Kategori</td>
            <td>Nama Pegawai</td>
            <td>Satker</td>
            <td>Program Pengembangan</td>
            <td>Provider</td>
            <td>Link Tautan</td>
            <td>Aksi</td>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        foreach ($result as $row) {
            $subkelompok = $this->wai_subkelompok_kompetensi_model->get_list_by_kelompok($row->id);
            ?>
            <tr>
                <td><?=$no++?></td>
                <td align="center"><b class="text-primary"><?php if ($row->kategori == '1') { echo 'PEGAWAI'; } else if ($row->kategori == '2') { echo 'SDM'; } else { echo '-'; } ?></b></td>
                <td><?=$row->nama_pegawai?></td>
                <td><?=$row->nama_satker?></td>
                <td><?php if ($row->program_pengembangan != '') { echo $row->program_pengembangan; } else { echo '-'; } ?></td>
                <td><?php if ($row->provider != '') { echo $row->provider; } else { echo '-'; } ?></td>
                <td><?php if ($row->link_tautan != '') { echo $row->link_tautan; } else { echo '-'; } ?></td>
                <td width="10%" align="center">
                    <?php
                    if ($row->kategori == '1') {
                        echo '-';
                    } else {
                        ?>
                        <button type="button" class="btn btn-sm btn-warning manage-saran" id="<?=$row->id?>" title="Ubah Saran Kompetensi"><i class="fa fa-pencil"></i></button>
                        <button type="button" class="btn btn-sm btn-danger delete-saran" id="<?=$row->id?>" title="Hapus Saran Kompetensi"><i class="fa fa-trash"></i></button>
                        <?php
                    }
                    ?>
                </td>
            </tr>
            <?php
        }
        ?>
    </tbody>
</table>
<script type="text/javascript">
	$(document).ready(function () {
		$("#datatableSaran").dataTable({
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