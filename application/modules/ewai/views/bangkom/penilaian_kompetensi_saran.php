<br>
<div class="row">
    <div class="col-sm-6">
        <h5 class="fw800 text-dark"><i class="fa fa-angle-double-right me-2"></i>Saran Pengembangan Dari Tim SDM</h5>
        <table class="table table-sm table-bordered table-striped mb-0 mt-3" id="datatableSaran">
            <thead>
                <tr class="fw800">
                    <td width="1%">No</td>
                    <td>Program Pengembangan</td>
                    <td>Provider</td>
                    <td>Link Tautan</td>
                    <!-- <td>Aksi</td> -->
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($result_sdm as $row) {
                    ?>
                    <tr>
                        <td><?=$no++?></td>
                        <td><?php if ($row->program_pengembangan != '') { echo $row->program_pengembangan; } else { echo '-'; } ?></td>
                        <td><?php if ($row->provider != '') { echo $row->provider; } else { echo '-'; } ?></td>
                        <td><?php if ($row->link_tautan != '') { echo $row->link_tautan; } else { echo '-'; } ?></td>
                        <!-- <td width="10%" align="center">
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
                        </td> -->
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>
    <div class="col-sm-6">
        <h5 class="fw800 text-dark"><i class="fa fa-angle-double-right me-2"></i>Saran Pengembangan Dari Pegawai</h5>
        <button type="button" class="btn btn-primary btn-block m-0 w-100 manage-saran"><i class="fa fa-plus me-2"></i>Ajukan Saran Pengembangan</button>
        <table class="table table-sm table-bordered table-striped mb-0 mt-3" id="datatableSaran2">
            <thead>
                <tr class="fw800">
                    <td width="1%">No</td>
                    <td>Program Pengembangan</td>
                    <td>Provider</td>
                    <td>Link Tautan</td>
                    <td>Aksi</td>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($result_pegawai as $row) {
                    ?>
                    <tr>
                        <td><?=$no++?></td>
                        <td><?php if ($row->program_pengembangan != '') { echo $row->program_pengembangan; } else { echo '-'; } ?></td>
                        <td><?php if ($row->provider != '') { echo $row->provider; } else { echo '-'; } ?></td>
                        <td><?php if ($row->link_tautan != '') { echo $row->link_tautan; } else { echo '-'; } ?></td>
                        <td width="15%" align="center">
                            <button type="button" class="btn btn-xs btn-warning manage-saran" id="<?=$row->id?>" title="Ubah Saran Kompetensi"><i class="fa fa-pencil"></i></button>
                            <button type="button" class="btn btn-xs btn-danger delete-saran" id="<?=$row->id?>" title="Hapus Saran Kompetensi"><i class="fa fa-trash"></i></button>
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

        $("#datatableSaran2").dataTable({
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