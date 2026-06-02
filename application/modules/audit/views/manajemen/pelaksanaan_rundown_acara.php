<style type="text/css">
	.fade {
		padding: 50px !important;
	}
</style>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl" style="max-width: -webkit-fill-available;max-height: -webkit-fill-available;margin: 0px;">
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
					<div class="col-lg-12">
						<div class="form-group row">
							<div class="col-lg-12">
								<button type="button" class="btn btn-block bg-gradient-green action-add-room" style="width: 100%;"><i class="fa fa-plus"></i> Tambah Ruangan & Pembahasan</button>
							</div>
						</div>
					</div>
					<div class="col-lg-12 col-sm-12">
						<div class="form-group row">
							<div class="col-lg-12">
								<div id="form-room">
									<?php
									if ($room) 
									{
										foreach ($room as $row_room) 
										{
											?>
											<table class="table room" width="100%">
												<tr>
													<td>
														<div class="form-group row">
															<div class="col-sm-11">
																<h6 style="background: #343a40;padding: 10px;color: white;font-weight: 800;"><i class="ion-clipboard mr-1"></i> Nama Ruangan & Pembahasan</h6>
															</div>
															<div class="col-sm-1">
																<a class="btn btn-sm btn-danger action-delete-room" href="#" style="width:100%;padding:8px;"><i class="fa fa-times"></i> Hapus</a>
															</div>
														</div>
														<div class="form-group row">
															<label class="col-sm-2 col-form-label">Ruangan</label>
															<div class="col-sm-10">
																<input type="hidden" class="form-control" name="id_room[]" value="<?=$row_room->id?>">
																<input type="hidden" class="form-control" name="room_id[]" value="<?=$row_room->id?>">
																<input class="form-control" name="nama[]" value="<?=$row_room->nama?>" placeholder="Nama Ruangan">
															</div>
														</div>
														<div class="form-group row">
															<label class="col-sm-2 col-form-label">Pembahasan</label>
															<div class="col-sm-10">
																<input class="form-control" name="pembahasan[]" value="<?=$row_room->pembahasan?>" placeholder="Pembahasan">
															</div>
														</div>
														<hr style="border-top: 1px dashed #c1c1c1">
														<div class="form-group row">
															<label class="col-sm-12 col-form-label">Susunan Acara</label>
															<div class="col-sm-12">
																<div id="form-schedule-<?=$row_room->id?>">
																	<table class="table table-striped table-bordered" width="100%">
																		<tr class="tb-header-bg">
																			<td align="center" width="1%">#</td>
																			<td align="center" width="15%">Tanggal</td>
																			<td align="center" width="15%">Waktu</td>
																			<td align="center" width="20%">Acara</td>
																			<td align="center" width="30%">Pembicara</td>
																			<td align="center" width="10%">Keterangan</td>
																			<td width="3%"><a class="btn btn-sm btn-success btn-sm action-add-schedule-<?=$row_room->id?>" href="#"><i class="fa fa-plus"></i></a></td>
																		</tr>
																		<?php
																		$no_schedule = 1;
																		$this->db->select("*", false);
																		$this->db->from("z_audit_internal_schedule_detail");
																		$this->db->where("internal_id", $internal_id);
																		$this->db->where("internal_schedule_room_id", $row_room->id);
																		$this->db->where("deleted", 0);
																		$this->db->order_by("tanggal");
																		$this->db->order_by("waktu");
																		$schedule = $this->db->get()->result();
																		foreach ($schedule as $row_schedule) 
																		{
																			if ($row_schedule->tanggal == '') 
																			{
																				$tanggal = $header->start_date;
																			}
																			else
																			{
																				$tanggal = $row_schedule->tanggal;
																			}
																			?>
																			<tr>
																				<td align="center" width="1%"><?=$no_schedule++?></td>
																				<td>
																					<div class="input-group date" id="tanggal-<?=$row_schedule->id?>" data-target-input="nearest">
																						<input type="text" name="tanggal[]" value="<?=$tanggal?>" class="form-control datetimepicker-input" data-target="#tanggal-<?=$row_schedule->id?>"/>
																						<div class="input-group-append" data-target="#tanggal-<?=$row_schedule->id?>" data-toggle="datetimepicker">
																							<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
																						</div>
																					</div>
																				</td>
																				<td><input type="text" value="<?=$row_schedule->waktu?>" name="waktu[]" placeholder='Waktu' class="form-control"></td>
																				<td><input type="hidden" name="id_schedule[]" id="id_schedule" value="<?=$row_schedule->id?>"><input type="hidden" name="schedule_id[]" id="schedule_id" value="<?=$row_room->id?>"><textarea name="acara[]" id="acara" class="form-control " placeholder="Acara" type="text" required><?=$row_schedule->acara?></textarea></td>
																				<td><textarea name="pembicara[]" id="pembicara" class="form-control textarea" placeholder="Pembicara"><?=$row_schedule->pembicara?></textarea></td>
																				<td><textarea name="keterangan[]" id="keterangan" class="form-control " placeholder="Keterangan"><?=$row_schedule->keterangan?></textarea></td>
																				<td><a class="btn btn-sm btn-danger action-delete-schedule-<?=$row_room->id?>" href="#"><i class="fa fa-times"></i></a></td>
																			</tr>
																			<script type="text/javascript">
																				$(document).ready(function(){
																					$('#tanggal-<?=$row_schedule->id?>').datetimepicker({
																						format: 'Y-MM-DD'
																					});
																				});
																			</script>
																			<?php
																		}
																		?>
																	</table>
																</div>
															</div>
														</div>
													</td>
												</tr>
											</table>
											<script type="text/javascript">
												$(document).ready(function(){
													$('.action-add-schedule-<?=$row_room->id?>').bind('click', function(e) {
														e.preventDefault();
														var bcount_schedule = Math.floor(Math.random()*500)+1;
														$('#form-schedule-<?=$row_room->id?> table').append("<tr><td class='countrow_schedule-<?=$row_room->id?>' align='center'>#</td><td><div class='input-group date' id='tanggal-"+bcount_schedule+"' data-target-input='nearest'><input type='text' name='tanggal[]' value='<?=$header->start_date?>' class='form-control datetimepicker-input' data-target='#tanggal-"+bcount_schedule+"'/><div class='input-group-append' data-target='#tanggal-"+bcount_schedule+"' data-toggle='datetimepicker'><div class='input-group-text'><i class='far fa-calendar-alt'></i></div></div></div></td><td><input type='text' value='' name='waktu[]' placeholder='Waktu' class='form-control'></td><td><input type='hidden' name='id_schedule[]' id='id_schedule' value=''><input type='hidden' name='schedule_id[]' id='schedule_id' value='<?=$row_room->id?>'><textarea name='acara[]' id='acara' class='form-control ' placeholder='Acara' required></textarea></td><td><textarea name='pembicara[]' id='pembicara' class='form-control textarea-"+bcount_schedule+"' placeholder='Pembicara'></textarea></td><td><textarea name='keterangan[]' id='keterangan' class='form-control' placeholder='Keterangan'></textarea></td><td><a class='btn btn-sm btn-danger action-delete-schedule-<?=$row_room->id?>' href='#'><i class='fa fa-times'></i></a></td></tr>");
														$('#form-schedule-<?=$row_room->id?> table tr:last').find('.bselect').attr('id','bselect-'+bcount_schedule);
														$('#bselect-'+bcount_schedule).select2();
														$('#tanggal-'+bcount_schedule).datetimepicker({
															format: 'Y-MM-DD'
														});
														$('.textarea-'+bcount_schedule).summernote();
														nomorCounter_schedule();
													});	
													$("#form-schedule-<?=$row_room->id?>").delegate("a.action-delete-schedule-<?=$row_room->id?>", "click", function(e) {
														e.preventDefault();
														var trdel = $(this).closest("tr");
														if ($('#form-schedule-<?=$row_room->id?> table tr').length>1){
															trdel.closest("tr").remove();
															nomorCounter_schedule();
														}
													});	
													function nomorCounter_schedule(){
														$('#form-schedule-<?=$row_room->id?> table tr td.countrow_schedule-<?=$row_room->id?>').each(function(index) {
															var rowIndex = $(this).parent().index('#form-schedule-<?=$row_room->id?> table tr');
															$(this).html(rowIndex);
														});
													}
													nomorCounter_schedule();
												});	
											</script>
											<?php
										}
									}
									else
									{
										?>
										<table class="table room" width="100%">
											<tr>
												<td>
													<div class="form-group row">
														<div class="col-sm-11">
															<h6 style="background: #343a40;padding: 10px;color: white;font-weight: 800;"><i class="ion-clipboard mr-1"></i> Nama Ruangan & Pembahasan</h6>
														</div>
														<div class="col-sm-1">
															<a class="btn btn-sm btn-danger action-delete-room" href="#" style="width:100%;padding:8px;"><i class="fa fa-times"></i> Hapus</a>
														</div>
													</div>
													<div class="form-group row">
														<label class="col-sm-2 col-form-label">Ruangan</label>
														<div class="col-sm-10">
															<input type="hidden" class="form-control" name="room_id[]" value="1">
															<input class="form-control" name="nama[]" value="" placeholder="Nama Ruangan">
														</div>
													</div>
													<div class="form-group row">
														<label class="col-sm-2 col-form-label">Pembahasan</label>
														<div class="col-sm-10">
															<input class="form-control" name="pembahasan[]" value="" placeholder="Pembahasan">
														</div>
													</div>
													<hr style="border-top: 1px dashed #c1c1c1">
													<div class="form-group row">
														<label class="col-sm-12 col-form-label">Susunan Acara</label>
														<div class="col-sm-12">
															<div id="form-schedule">
																<table class="table table-striped table-bordered" width="100%">
																	<tr class="tb-header-bg">
																		<td align="center" width="1%">#</td>
																		<td align="center" width="15%">Tanggal</td>
																		<td align="center" width="15%">Waktu</td>
																		<td align="center" width="20%">Acara</td>
																		<td align="center" width="30%">Pembicara</td>
																		<td align="center" width="10%">Keterangan</td>
																		<td width="3%"><a class="btn btn-sm btn-success btn-sm action-add-schedule" href="#"><i class="fa fa-plus"></i></a></td>
																	</tr>
																</table>
															</div>
														</div>
													</div>
												</td>
											</tr>
										</table>
										<?php
									}
									?>
								</div>
							</div>
						</div>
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

		$('.select2').select2({
			dropdownParent: $('#form_modal') 
		});

		$('.select3').select2({
			dropdownParent: $('#form_modal') 
		});
	});
</script>
<script type="text/javascript">
	$(document).ready(function () {
		$('.textarea').summernote();
		$('.action-add-room').bind('click', function(e) {
			e.preventDefault();
			var bcount_room = Math.floor(Math.random()*500)+1;
			$('#form-room').append("<table class='table room' width='100%'><tr><td class'countrow_room'><div class='form-group row'><div class='col-sm-11'><h6 style='background: #343a40;padding: 10px;color: white;font-weight: 800;'><i class='ion-clipboard mr-1'></i> Nama Ruangan & Pembahasan</h6></div><div class='col-sm-1'><a class='btn btn-sm btn-danger action-delete-room' href='#' style='width:100%;padding:8px;'><i class='fa fa-times'></i> Hapus</a></div></div><div class='form-group row'><label class='col-sm-2 col-form-label'>Ruangan</label><div class='col-sm-10'><input type='hidden' class='form-control' name='room_id[]' value='"+bcount_room+"'><input class='form-control' name='nama[]' value='' placeholder='Nama Ruangan'></div></div><div class='form-group row'><label class='col-sm-2 col-form-label'>Pembahasan</label><div class='col-sm-10'><input class='form-control' name='pembahasan[]' value='' placeholder='Pembahasan'></div></div><hr style='border-top: 1px dashed #c1c1c1'><div class='form-group row'><label class='col-sm-12 col-form-label'>Susunan Acara</label><div class='col-sm-12'><div id='form-schedule-"+bcount_room+"'><table class='table table-striped table-bordered' width='100%'><tr class='tb-header-bg'><td align='center' width='1%'>#</td><td align='center' width='15%'>Tanggal</td><td align='center' width='15%'>Waktu</td><td align='center' width='20%'>Acara</td><td align='center' width='30%'>Pembicara</td><td align='center' width='10%'>Keterangan</td><td width='3%'><a class='btn btn-sm btn-success btn-sm action-add-schedule-"+bcount_room+"' href='#'><i class='fa fa-plus'></i></a></td></tr></table>");
			$('.action-add-schedule-'+bcount_room).bind('click', function(e) {
				e.preventDefault();
				var bcount_schedule = Math.floor(Math.random()*500)+1;
				$('#form-schedule-'+bcount_room+' table').append("<tr><td class='countrow_schedule' align='center'>#</td><td><div class='input-group date' id='tanggal-"+bcount_schedule+"' data-target-input='nearest'><input type='text' name='tanggal[]' value='<?=$header->start_date?>' class='form-control datetimepicker-input' data-target='#tanggal-"+bcount_schedule+"'/><div class='input-group-append' data-target='#tanggal-"+bcount_schedule+"' data-toggle='datetimepicker'><div class='input-group-text'><i class='far fa-calendar-alt'></i></div></div></div></td><td><input type='text' value='' name='waktu[]' placeholder='Waktu' class='form-control'></td><td><input type='hidden' name='schedule_id[]' id='schedule_id' value='"+bcount_schedule+"'><textarea name='acara[]' id='acara' class='form-control ' placeholder='Acara' required></textarea></td><td><textarea name='pembicara[]' id='pembicara' class='form-control textarea-"+bcount_schedule+"' placeholder='Pembicara'></textarea></td><td><textarea name='keterangan[]' id='keterangan' class='form-control' placeholder='Keterangan'></textarea></td><td><a class='btn btn-sm btn-danger action-delete-schedule-"+bcount_schedule+"' href='#'><i class='fa fa-times'></i></a></td></tr>");
				$('#form-schedule-'+bcount_schedule+' table tr:last').find('.bselect').attr('id','bselect-'+bcount_schedule);
				$('#bselect-'+bcount_schedule).select2();
				$('#tanggal-'+bcount_schedule).datetimepicker({
					format: 'Y-MM-DD'
				});
				$('.textarea-'+bcount_schedule).summernote();
				nomorCounter_schedule();
				$("#form-schedule-"+bcount_room).delegate("a.action-delete-schedule-"+bcount_schedule, "click", function(e) {
					e.preventDefault();
					var trdel = $(this).closest("tr");
					if ($('#form-schedule-'+bcount_room+' table tr').length>1){
						trdel.closest("tr").remove();
						nomorCounter_schedule();
					}
				});	
			});	
			function nomorCounter_schedule(){
				$('#form-schedule-'+bcount_room+' table tr td.countrow_schedule').each(function(index) {
					var rowIndex = $(this).parent().index('#form-schedule-'+bcount_room+' table tr');
					$(this).html(rowIndex);
				});
			}
			nomorCounter_schedule();
		});	

$("#form-room").delegate("a.action-delete-room", "click", function(e) {
	e.preventDefault();
	var trdel = $(this).closest("tr");
	if ($('#form-room table').length>1){
		trdel.closest("table").remove();
	}
});
});
</script>
<script type="text/javascript">
	$(document).ready(function(){
		$('.action-add-schedule').bind('click', function(e) {
			e.preventDefault();
			var bcount_schedule = Math.floor(Math.random()*500)+1;
			$('#form-schedule table').append("<tr><td class='countrow_schedule'>#</td><td><div class='input-group date' id='tanggal-"+bcount_schedule+"' data-target-input='nearest'><input type='text' name='tanggal[]' value='<?=$header->start_date?>' class='form-control datetimepicker-input' data-target='#tanggal-"+bcount_schedule+"'/><div class='input-group-append' data-target='#tanggal-"+bcount_schedule+"' data-toggle='datetimepicker'><div class='input-group-text'><i class='far fa-calendar-alt'></i></div></div></div></td><td><input type='text' value='' name='waktu[]' placeholder='Waktu' class='form-control'></td><td><input type='hidden' name='schedule_id[]' id='schedule_id' value='1'><textarea name='acara[]' id='acara' class='form-control ' placeholder='Acara' required></textarea></td><td><textarea name='pembicara[]' id='pembicara' class='form-control textarea-"+bcount_schedule+"' placeholder='Pembicara'></textarea></td><td><textarea name='keterangan[]' id='keterangan' class='form-control ' placeholder='Keterangan'></textarea></td><td><a class='btn btn-sm btn-danger action-delete-schedule' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$('#form-schedule table tr:last').find('.bselect').attr('id','bselect-'+bcount_schedule);
			$('#bselect-'+bcount_schedule).select2();
			$('#tanggal-'+bcount_schedule).datetimepicker({
				format: 'Y-MM-DD'
			});
			$('.textarea-'+bcount_schedule).summernote();
			nomorCounter_schedule();
		});	
		$("#form-schedule").delegate("a.action-delete-schedule", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-schedule table tr').length>1){
				trdel.closest("tr").remove();
				nomorCounter_schedule();
			}
		});	
		function nomorCounter_schedule(){
			$('#form-schedule table tr td.countrow_schedule').each(function(index) {
				var rowIndex = $(this).parent().index('#form-schedule table tr');
				$(this).html(rowIndex);
			});
		}
		nomorCounter_schedule();
	});	
</script>