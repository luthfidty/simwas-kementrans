<?php echo form_open($this->uri->uri_string(), 'id="form-susunan-acara"'); ?>
<div class="row">
	<div class="col-sm-12">
		<h6 class="fw800">
			<span><i class="fa fa-angle-double-right"></i> Formulir Susunan Acara</span>
		</h6>
	</div>
	<div class="col-sm-12">
		<table class="table mb-0 fs14">
			<tr>
				<td>
					<div class="row">
						<div class="col-sm-4 ffRoboto">
							
						</div>
						<div class="col-sm-8 ffRoboto">
							<div class="card shadow-none border">
								<div class="card-body px-2 py-1">
									<div class="row mt-1 mb-1">
										<input type="hidden" value="true" name="json" class="form-control form-control-sm"/>
										<input type="hidden" class="form-control form-control-sm" name="internal_id" value="<?=$internal_id?>">
										<div class="col-sm-4">
											<button type="button" onclick="loadDetailPenugasan('<?=$internal_id?>')" class="btn btn-sm btn-danger btn-block"><i class="fa fa-times"></i> Batal</button>
										</div>
										<div class="col-sm-4">
											<button type="button" class="btn btn-sm btn-block btn-success action-add-room"><i class="fa fa-plus"></i> Tambah Ruangan & Pembahasan</button>
										</div>
										<div class="col-sm-4">
											<button type="submit" name="simpan" value="simpan" class="btn btn-sm btn-success btn-block form-susunan-acara-save" onclick="return confirm('Apakah anda yakin data sudah benar?');"><img class="dnone form-susunan-acara-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan <i class="fa fa-check-circle"></i></button>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-sm-12 ffRoboto">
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
															<h6 class="fs14 fw800 btn-action p-2"><i class="ion-clipboard mr-1"></i> Nama Ruangan & Pembahasan</h6>
														</div>
														<div class="col-sm-1">
															<a class="btn btn-sm btn-danger action-delete-room" href="#" style="width:100%;"><i class="fa fa-times"></i> Hapus</a>
														</div>
													</div>
													<div class="form-group row">
														<label class="col-sm-2 col-form-label">Ruangan</label>
														<div class="col-sm-10">
															<input type="hidden" class="form-control form-control-sm" name="id_room[]" value="<?=$row_room->id?>">
															<input type="hidden" class="form-control form-control-sm" name="room_id[]" value="<?=$row_room->id?>">
															<input class="form-control form-control-sm" name="nama[]" value="<?=$row_room->nama?>" placeholder="Nama Ruangan">
														</div>
													</div>
													<div class="form-group row">
														<label class="col-sm-2 col-form-label">Pembahasan</label>
														<div class="col-sm-10">
															<input class="form-control form-control-sm" name="pembahasan[]" value="<?=$row_room->pembahasan?>" placeholder="Pembahasan">
														</div>
													</div>
													<hr style="border-top: 1px dashed #c1c1c1">
													<div class="form-group row">
														<label class="col-sm-12 col-form-label">Susunan Acara</label>
														<div class="col-sm-12">
															<div id="form-schedule-<?=$row_room->id?>">
																<table class="table table-bordered" width="100%">
																	<tr>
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
																					<input type="text" name="tanggal[]" value="<?=$tanggal?>" class="form-control form-control-sm datetimepicker-input" data-target="#tanggal-<?=$row_schedule->id?>"/>
																					<div class="input-group-append" data-target="#tanggal-<?=$row_schedule->id?>" data-toggle="datetimepicker">
																						<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
																					</div>
																				</div>
																			</td>
																			<td><input type="text" value="<?=$row_schedule->waktu?>" name="waktu[]" placeholder='Waktu' class="form-control form-control-sm"></td>
																			<td><input type="hidden" name="id_schedule[]" id="id_schedule" value="<?=$row_schedule->id?>"><input type="hidden" name="schedule_id[]" id="schedule_id" value="<?=$row_room->id?>"><textarea rows="5" name="acara[]" id="acara" class="form-control form-control-sm" placeholder="Acara" type="text" required><?=$row_schedule->acara?></textarea></td>
																			<td><textarea name="pembicara[]" id="pembicara" class="form-control textarea" placeholder="Pembicara"><?=$row_schedule->pembicara?></textarea></td>
																			<td><textarea rows="5" name="keterangan[]" id="keterangan" class="form-control form-control-sm" placeholder="Keterangan"><?=$row_schedule->keterangan?></textarea></td>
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
													$('#form-schedule-<?=$row_room->id?> table').append("<tr><td class='countrow_schedule-<?=$row_room->id?>' align='center'>#</td><td><div class='input-group date' id='tanggal-"+bcount_schedule+"' data-target-input='nearest'><input type='text' name='tanggal[]' value='<?=$header->start_date?>' class='form-control form-control-sm datetimepicker-input' data-target='#tanggal-"+bcount_schedule+"'/><div class='input-group-append' data-target='#tanggal-"+bcount_schedule+"' data-toggle='datetimepicker'><div class='input-group-text'><i class='far fa-calendar-alt'></i></div></div></div></td><td><input type='text' value='' name='waktu[]' placeholder='Waktu' class='form-control form-control-sm'></td><td><input type='hidden' name='id_schedule[]' id='id_schedule' value=''><input type='hidden' name='schedule_id[]' id='schedule_id' value='<?=$row_room->id?>'><textarea rows='5' name='acara[]' id='acara' class='form-control form-control-sm' placeholder='Acara' required></textarea></td><td><textarea name='pembicara[]' id='pembicara' class='form-control textarea-"+bcount_schedule+"' placeholder='Pembicara'></textarea></td><td><textarea rows='5' name='keterangan[]' id='keterangan' class='form-control form-control-sm' placeholder='Keterangan'></textarea></td><td><a class='btn btn-sm btn-danger action-delete-schedule-<?=$row_room->id?>' href='#'><i class='fa fa-times'></i></a></td></tr>");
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
														<h6 class="fs14 fw800 btn-action p-2"><i class="ion-clipboard mr-1"></i> Nama Ruangan & Pembahasan</h6>
													</div>
													<div class="col-sm-1">
														<a class="btn btn-sm btn-danger action-delete-room" href="#" style="width:100%;"><i class="fa fa-times"></i> Hapus</a>
													</div>
												</div>
												<div class="form-group row">
													<label class="col-sm-2 col-form-label">Ruangan</label>
													<div class="col-sm-10">
														<input type="hidden" class="form-control form-control-sm" name="room_id[]" value="1">
														<input class="form-control form-control-sm" name="nama[]" value="" placeholder="Nama Ruangan">
													</div>
												</div>
												<div class="form-group row">
													<label class="col-sm-2 col-form-label">Pembahasan</label>
													<div class="col-sm-10">
														<input class="form-control form-control-sm" name="pembahasan[]" value="" placeholder="Pembahasan">
													</div>
												</div>
												<hr style="border-top: 1px dashed #c1c1c1">
												<div class="form-group row">
													<label class="col-sm-12 col-form-label">Susunan Acara</label>
													<div class="col-sm-12">
														<div id="form-schedule">
															<table class="table table-bordered" width="100%">
																<tr>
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
				</td>
			</tr>
		</table>
	</div>
</div>
<?php echo form_close() ?>
<script type="text/javascript">
	$(document).ready(function(){
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$("#form-susunan-acara").on("submit", function(e) {
			var form     = $('#form-susunan-acara')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>audit/manajemen/save_pelaksanaan_rundown_acara';
			$.ajax({
				type: "POST",
				dataType: 'json',
				enctype: 'multipart/form-data',
				url: send_url,
				data: data,
				processData: false,
				contentType: false,
				cache: false,
				beforeSend: function() {
					$('.form-susunan-acara-loading').show(); 
					$('.form-susunan-acara-save').attr('disabled','disabled');
				},
				success: function (data) {
					Toast.fire({
						icon: data.status,
						title: data.msg
					});

					if (data.status == 'success') 
					{
						setTimeout(function() {
							loadDetailPenugasan(data.internal_id)
							$('.form-susunan-acara-loading').hide(); 
							$('.form-susunan-acara-save').prop('disabled', false);;
						}, 200);
					}
					else
					{
						setTimeout(function(){ 
							$('.form-susunan-acara-loading').hide(); 
							$('.form-susunan-acara-save').prop('disabled', false);;
						}, 200);
					}
				}
			});
			e.preventDefault();
		});

		$('.textarea').summernote();
		$('.action-add-room').bind('click', function(e) {
			e.preventDefault();
			var bcount_room = Math.floor(Math.random()*500)+1;
			$('#form-room').append("<table class='table room' width='100%'><tr><td class'countrow_room'><div class='form-group row'><div class='col-sm-11'><h6 class='fs14 fw800 btn-action p-2'><i class='ion-clipboard mr-1'></i> Nama Ruangan & Pembahasan</h6></div><div class='col-sm-1'><a class='btn btn-sm btn-danger action-delete-room' href='#' style='width:100%;'><i class='fa fa-times'></i> Hapus</a></div></div><div class='form-group row'><label class='col-sm-2 col-form-label'>Ruangan</label><div class='col-sm-10'><input type='hidden' class='form-control form-control-sm' name='room_id[]' value='"+bcount_room+"'><input class='form-control form-control-sm' name='nama[]' value='' placeholder='Nama Ruangan'></div></div><div class='form-group row'><label class='col-sm-2 col-form-label'>Pembahasan</label><div class='col-sm-10'><input class='form-control form-control-sm' name='pembahasan[]' value='' placeholder='Pembahasan'></div></div><hr style='border-top: 1px dashed #c1c1c1'><div class='form-group row'><label class='col-sm-12 col-form-label'>Susunan Acara</label><div class='col-sm-12'><div id='form-schedule-"+bcount_room+"'><table class='table table-bordered' width='100%'><tr><td align='center' width='1%'>#</td><td align='center' width='15%'>Tanggal</td><td align='center' width='15%'>Waktu</td><td align='center' width='20%'>Acara</td><td align='center' width='30%'>Pembicara</td><td align='center' width='10%'>Keterangan</td><td width='3%'><a class='btn btn-sm btn-success btn-sm action-add-schedule-"+bcount_room+"' href='#'><i class='fa fa-plus'></i></a></td></tr></table>");
			$('.action-add-schedule-'+bcount_room).bind('click', function(e) {
				e.preventDefault();
				var bcount_schedule = Math.floor(Math.random()*500)+1;
				$('#form-schedule-'+bcount_room+' table').append("<tr><td class='countrow_schedule' align='center'>#</td><td><div class='input-group date' id='tanggal-"+bcount_schedule+"' data-target-input='nearest'><input type='text' name='tanggal[]' value='<?=$header->start_date?>' class='form-control form-control-sm datetimepicker-input' data-target='#tanggal-"+bcount_schedule+"'/><div class='input-group-append' data-target='#tanggal-"+bcount_schedule+"' data-toggle='datetimepicker'><div class='input-group-text'><i class='far fa-calendar-alt'></i></div></div></div></td><td><input type='text' value='' name='waktu[]' placeholder='Waktu' class='form-control form-control-sm'></td><td><input type='hidden' name='schedule_id[]' id='schedule_id' value='"+bcount_schedule+"'><textarea rows='5' name='acara[]' id='acara' class='form-control form-control-sm' placeholder='Acara' required></textarea></td><td><textarea name='pembicara[]' id='pembicara' class='form-control textarea-"+bcount_schedule+"' placeholder='Pembicara'></textarea></td><td><textarea rows='5' name='keterangan[]' id='keterangan' class='form-control form-control-sm' placeholder='Keterangan'></textarea></td><td><a class='btn btn-sm btn-danger action-delete-schedule-"+bcount_schedule+"' href='#'><i class='fa fa-times'></i></a></td></tr>");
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

$('.action-add-schedule').bind('click', function(e) {
	e.preventDefault();
	var bcount_schedule = Math.floor(Math.random()*500)+1;
	$('#form-schedule table').append("<tr><td class='countrow_schedule'>#</td><td><div class='input-group date' id='tanggal-"+bcount_schedule+"' data-target-input='nearest'><input type='text' name='tanggal[]' value='<?=$header->start_date?>' class='form-control form-control-sm datetimepicker-input' data-target='#tanggal-"+bcount_schedule+"'/><div class='input-group-append' data-target='#tanggal-"+bcount_schedule+"' data-toggle='datetimepicker'><div class='input-group-text'><i class='far fa-calendar-alt'></i></div></div></div></td><td><input type='text' value='' name='waktu[]' placeholder='Waktu' class='form-control form-control-sm'></td><td><input type='hidden' name='schedule_id[]' id='schedule_id' value='1'><textarea rows='5' name='acara[]' id='acara' class='form-control form-control-sm' placeholder='Acara' required></textarea></td><td><textarea name='pembicara[]' id='pembicara' class='form-control textarea-"+bcount_schedule+"' placeholder='Pembicara'></textarea></td><td><textarea rows='5' name='keterangan[]' id='keterangan' class='form-control form-control-sm' placeholder='Keterangan'></textarea></td><td><a class='btn btn-sm btn-danger action-delete-schedule' href='#'><i class='fa fa-times'></i></a></td></tr>");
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