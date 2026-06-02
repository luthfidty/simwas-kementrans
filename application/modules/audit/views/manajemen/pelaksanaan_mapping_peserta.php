<style type="text/css">
	.dt-buttons {
		width: 100%;
		margin-bottom: 10px;
	}
	.dt-buttons.btn-group{
		width: auto !important;
		float: left;
		margin-right: 2%;
	}
	.dataTables_filter {
		float: left;
		margin-top: 4px;
		margin-right: 2%;
		text-align: left;
	}
	.dataTables_info {
		float: right;
	}
	.dataTables_length{
		float: right;
		margin-top: 4px;
		margin-left: 2%;
	}
	.dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
		color: #fff;
		text-decoration: none;
		background-color: #dc3a4a;
		outline: 0;
	}
	.dropdown-menu>li>a {
		display: block;
		padding: 3px 20px;
		clear: both;
		font-weight: 400;
		line-height: 1.42857143;
		color: #333;
		white-space: nowrap;
	}
</style>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-navy">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
			<div class="modal-body">
				<div class="form-group row">
					<div class="col-lg-12 col-sm-12">
						<table class="table table-bordered table-striped" id="datatable_ruangan">
							<thead>
								<tr>
									<th style="font-weight: 700;text-align-last: center;">No</th>
									<th style="font-weight: 700;text-align-last: center;">Nama</th>
									<th style="font-weight: 700;text-align-last: center;">Jabatan</th>
									<?php
									foreach ($room as $row_room) 
									{
										?>
										<th style="font-weight: 700;text-align-last: center;"><?=$row_room->nama?></th>
										<?php
									}
									?>
								</tr>
							</thead>
							<tbody>
								<?php
								$no=0;
								foreach ($auditor_result as $row_auditor) 
								{
									$no++;
									?>
									<tr style="background: <?=$warna?>;color: <?=$warna_font?>;">
										<td align="center"><?=$no?><input type="hidden" name="auditor_id[]" value="<?=$row_auditor->id?>"></td>
										<?php
										if ($row_auditor->kategori == 'EKSTERNAL') 
										{
											?>
											<td style=""><?=$row_auditor->eksternal_nama?></td>
											<td align="center"><?=$row_auditor->eksternal_jabatan?> (<?=$row_auditor->eksternal_instansi?>)</td>
											<?php
										}
										else
										{
											?>
											<td style=""><?=$row_auditor->auditor_name?></td>
											<td align="center"><?=$row_auditor->jabatan?></td>
											<?php
										}
										?>
										<?php
										$no_room = 1;
										foreach ($room as $row_room) 
										{
											if ($row_auditor->internal_schedule_room_id == $row_room->id) 
											{
												$checked = 'checked';
											}
											else
											{
												$checked = '';
											}
											?>
											<td align="center"><input type="radio" name="ruangan_<?=$row_auditor->id?>" id="<?=$row_room->id?>" value="<?=$row_room->id?>" <?=$checked?>></td>
											<?php
											$no_room++;
										}
										?>
									</tr>
									<?php
								}
								?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<div class="col-lg-12">
					<div class="form-group row">
						<div class="col-lg-6">
							<button type="button" class="btn btn-default" data-dismiss="modal" style="width: 100%;">Close</button>
						</div>
						<div class="col-lg-6">
							<input type="hidden" name="internal_id" value="<?=$internal_id?>">
							<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-block bg-gradient-navy" name="submit" value="submit" style="width: 100%;"><i class="fa fa-check"></i> Simpan</button>
						</div>
					</div>
				</div>
			</div>
			<?php echo form_close()?>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$("#form_modal").modal({
			show:true,
			backdrop:'static'
		});

		$('.select3').select2({
			dropdownParent: $('#form_modal') 
		});
	});
</script>
<script type="text/javascript">
	var oTable;
	$(document).ready(function () {
		$('#start_date').datetimepicker({
			format: 'Y-MM-DD'
		});
		$('#end_date').datetimepicker({
			format: 'Y-MM-DD'
		});
		$('.textarea').summernote();
		// oTable = $("#datatable_ruangan").dataTable({
		// 	"dom": '<"dt-buttons"Bfli>rtp',
		// 	"paging": false,
		// 	"responsive": true,
		// 	"autoWidth": false,
		// 	"fixedHeader": true,
		// 	"buttons": [
		// 	'colvis',
		// 	// 'copyHtml5',
		// 	// 'csvHtml5',
		// 	// 'excelHtml5',
		// 	// 'pdfHtml5',
		// 	'print'
		// 	],
		// });
	});
</script>