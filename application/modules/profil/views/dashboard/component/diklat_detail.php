<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title ffSystemUi fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body ffRoboto fs14" style="overflow: auto;">
				<div class="row">
					<div class="col-sm-12">
                        <table class="table table-sm table-bordered" id="datatable-diklat">
                            <thead>
                                <tr>
                                    <td align="center">No</td>
                                    <td align="center">Diklat</td>
                                    <td align="center">Tempat Diklat</td>
                                    <td align="center">Penyelenggara</td>
                                    <td align="center">Angkatan</td>
                                    <td align="center">Tahun Diklat</td>
                                    <td align="center">Tanggal Mulai</td>
                                    <td align="center">Tanggal Selesai</td>
                                    <td align="center">Jumlah Jam</td>
                                    <td align="center">No STTP</td>
                                    <!-- <td align="center">Arsip Sertifikat</td> -->
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                foreach ($result as $row) {
                                    ?>
                                    <tr>
                                        <td align="center" width="1%"><?=$no++?></td>
                                        <td><?=$row->diklat?></td>
                                        <td><?=$row->tempat?></td>
                                        <td><?=$row->penyelenggara?></td>
                                        <td><?=$row->angkatan?></td>
                                        <td><?=$row->tahun?></td>
                                        <td><?=tanggal2($row->tgl_mulai)?></td>
                                        <td><?=tanggal2($row->tgl_selesai)?></td>
                                        <td align="center"><?=$row->jumlah_jam?> Jam</td>
                                        <td><?=$row->no_sttp?></td>
                                        <!-- <td align="center"><i class="fa fa-file-o"></i></td> -->
                                    </tr>
                                    <?php
                                }
                                ?>
                            </tbody>
                        </table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function () {
		$("#form_modal").modal({
			show:true
		});

        $("#datatable-diklat").dataTable({
            "dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"paging":   false,
			"autoWidth": false,
			"ordering": false,
			"fixedHeader": false,
			"buttons": [
                'colvis',
                'copyHtml5',
                'csvHtml5',
                'print'
			],
		});
	});
</script>