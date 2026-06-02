<style type="text/css">
	.note-editor.note-frame .note-editing-area, .note-editor.note-airframe .note-editing-area {
		overflow: hidden;
		min-height: 200px;
	}
	.note-editor.note-frame .note-editing-area .note-editable, .note-editor.note-airframe .note-editing-area .note-editable {
		background-color: #fff;
		color: #000;
		padding: 10px;
		overflow: auto;
		min-height: 200px;
		word-wrap: break-word;
	}

	.card.card-outline-tabs .card-header a {
		border-top: 3px solid transparent;
		color: #b3b3b3;
	}

	.card-danger.card-outline-tabs>.card-header a.active {
		border-top: 3px solid #dc3545;
		color: #212529;
	}

</style>
<?php
if ($tipe == 'INPUT') 
{
	?>
	<div id="floatmenu" class="label label-inverse">  
		<button type="button" class="btn btn-block bg-gradient-navy action-add-tao" title="Tambah TAO" ><i class="fa fa-plus"></i></button>
	</div>
	<?php
}
?>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-edit"></i> <?=$toolbar_title?></h3>
					</div>
					<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
					<div class="card-body">
						<div class="form-group row">
							<label class="col-sm-2 col-form-label">Nomor PKA</label>
							<div class="col-sm-4">
								<input type="text" class="form-control" name="nomor" value="<?=$pka->nomor?>" placeholder="Nomor PKA" required>
							</div>
						</div>
						<?php
						if ($tipe == 'INPUT') 
						{
							?>
							<hr style="border-top: 1px dashed #c1c1c1">
							<div class="form-group row">
								<div class="col-lg-12">
									<div class="card card-danger card-outline card-outline-tabs">
										<div class="card-header p-0 border-bottom-0">
											<ul class="nav nav-tabs" id="textArea" role="tablist">
												<li class="nav-item">
													<a class="nav-link active" id="tujuan-tab" data-toggle="pill" href="#tujuan" role="tab" aria-controls="tujuan" aria-selected="true" style="font-weight: 800;">Tujuan</a>
												</li>
												<li class="nav-item">
													<a class="nav-link" id="ruang-lingkup-tab" data-toggle="pill" href="#ruang_lingkup" role="tab" aria-controls="ruang_lingkup" aria-selected="false" style="font-weight: 800;">Ruang Lingkup</a>
												</li>
												<!-- <li class="nav-item">
													<a class="nav-link" id="fao-tab" data-toggle="pill" href="#fao" role="tab" aria-controls="fao" aria-selected="false" style="font-weight: 800;">FAO</a>
												</li> -->
											</ul>
										</div>
										<div class="card-body">
											<div class="tab-content" id="textAreaContent">
												<div class="tab-pane fade show active" id="tujuan" role="tabpanel" aria-labelledby="tujuan-tab">
													<textarea type="text" class="form-control textarea" name="tujuan" placeholder="Tujuan">
														<?=$pka->tujuan?>
													</textarea>
												</div>
												<div class="tab-pane fade" id="ruang_lingkup" role="tabpanel" aria-labelledby="ruang-lingkup-tab">
													<textarea type="text" class="form-control textarea" name="ruang_lingkup" placeholder="Ruang Lingkup">
														<?=$pka->ruang_lingkup?>
													</textarea>
												</div>
												<!-- <div class="tab-pane fade" id="fao" role="tabpanel" aria-labelledby="fao-tab">
													<textarea type="text" class="form-control textarea" name="fao" placeholder="FAO">
														<?=$pka->fao?>
													</textarea>
												</div> -->
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="form-group row">
								<div class="col-lg-12">
									<div id="form-tao">
										<table class="table tao" width="100%">
											<tr>
												<td>
													<div class="form-group row">
														<div class="col-sm-11">
															<h6 style="background: #343a40;padding: 10px;color: white;font-weight: 800;"><i class="ion-clipboard mr-1"></i> TAO, FAO & Procedure</h6>
														</div>
														<div class="col-sm-1">
															<a class="btn btn-sm btn-danger action-delete-tao" href="#" style="width:100%;padding:8px;"><i class="fa fa-times"></i> Hapus</a>
														</div>
													</div>
													<div class="form-group row">
														<label class="col-sm-2 col-form-label">Rincian TAO</label>
														<div class="col-sm-10">
															<input type="hidden" class="form-control" name="tao_id[]" value="1">
															<textarea class="form-control" name="tao[]" value="" placeholder="Tentative Audit Objectives"></textarea>
														</div>
													</div>
													<div class="form-group row">
														<label class="col-sm-2 col-form-label">Rincian FAO</label>
														<div class="col-sm-10">
															<textarea class="form-control" name="fao[]" value="" placeholder=" Firm Audit Objectives"></textarea>
														</div>
													</div>
													<hr style="border-top: 1px dashed #c1c1c1">
													<div class="form-group row">
														<label class="col-sm-12 col-form-label">Langkah Kerja</label>
														<div class="col-sm-12">
															<div id="form-kka">
																<table class="table table-striped table-bordered" width="100%">
																	<tr class="tb-header-bg">
																		<td align="center" width="4%">#</td>
																		<td align="center" width="4%">Urutan</td>
																		<td align="center" width="40%">Prosedur</td>
																		<td align="center">Auditor</td>
																		<td align="center" width="15%">Start Date</td>
																		<td align="center" width="15%">End Date</td>
																		<td width="3%"><a class="btn btn-sm btn-success btn-sm action-add-kka" href="#"><i class="fa fa-plus"></i></a></td>
																	</tr>
																	<tr>
																		<td align="center" width="1%">1</td>
																		<td><input type="number" value="0" name="urutan[]" class="form-control"></td>
																		<td><input type="hidden" name="kka_id[]" id="kka_id" value="1"><textarea name="kka[]" id="kka" class="form-control binput1" placeholder="Langkah Kerja" type="text" required></textarea></td>
																		<td><?=str_replace(array("\r", "\n"),'',form_dropdown('auditor_id[]',$list_auditor,'','', "class='form-control' style='width:100%;' required"))?></td>
																		<td><div class="input-group date" id="start_date" data-target-input="nearest">
																			<input type="text" name="start_date[]" value="<?=date('Y-m-d')?>" class="form-control datetimepicker-input" data-target="#start_date"/>
																			<div class="input-group-append" data-target="#start_date" data-toggle="datetimepicker">
																				<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
																			</div>
																		</div></td>
																		<td><div class="input-group date" id="end_date" data-target-input="nearest">
																			<input type="text" name="end_date[]" value="<?=date('Y-m-d')?>" class="form-control datetimepicker-input" data-target="#end_date"/>
																			<div class="input-group-append" data-target="#end_date" data-toggle="datetimepicker">
																				<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
																			</div>
																		</div></td>
																		<td><a class="btn btn-sm btn-danger action-delete-kka" href="#"><i class="fa fa-times"></i></a></td>
																	</tr>
																</table>
															</div>
														</div>
													</div>
												</td>
											</tr>
										</table>
									</div>
								</div>
							</div>
							<?php
						}
						else
						{
							?>
							<hr style="border-top: 1px dashed #c1c1c1">
							<div class="form-group row">
								<label class="col-sm-2 col-form-label">Lampiran</label>
								<div class="col-sm-5">
									<div class="input-group">
										<div class="custom-file">
											<input type="file" name="lampiran" class="custom-file-input" id="exampleInputFile" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*" required>
											<label class="custom-file-label" for="exampleInputFile">Choose file</label>
										</div>
									</div>
								</div>
							</div>
							<hr style="border-top: 1px dashed #c1c1c1">
							<div class="form-group row">
								<label class="col-sm-2 col-form-label">Keterangan</label>
								<div class="col-sm-6">
									<textarea type="text" class="form-control" name="keterangan" placeholder="Keterangan"></textarea>
								</div>
							</div>
							<?php
						}
						?>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<?php
							if ($pka->status == 0 || $pka->status == 5) 
							{
								?>
								<div class="col-sm-6">
									<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
								</div>
								<div class="col-sm-6">
									<input type="hidden" name="internal_id" id="internal_id" value="<?=$internal_id?>">
									<input type="hidden" name="id" id="id" value="<?=$pka->id?>">
									<input type="hidden" name="tipe" id="tipe" value="<?=$tipe?>">
									<?php
									if ($tipe == 'INPUT') 
									{
										?>
										<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" name="submit" value="submit" class="btn btn-primary" style="width: 100%;">Simpan PKA <i class="ion-android-exit mr-1"></i></button>
										<?php
									}
									else
									{
										?>
										<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" name="upload" value="submit" class="btn btn-primary" style="width: 100%;">Upload <i class="fa fa-upload"></i></button>
										<?php
									}
									?>
								</div>
								<?php
							}
							else
							{
								?>
								<div class="col-sm-12">
									<button type="button" id="back" class="btn btn-default" style="width: 100%;border-color: #b9b9b9;font-weight: 800;color: #5f5f5f;background-image: -webkit-linear-gradient(top,#ffffff,#c7c7c7);"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
								</div>
								<?php
							}
							?>
						</div>
					</div>
					<?php echo form_close()?>
				</div>
			</div>
		</div>
	</div>
</section>
<script type="text/javascript">
	$(document).ready(function(){
		bsCustomFileInput.init();
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('#start_date').datetimepicker({
			format: 'Y-MM-DD'
		});
		$('#end_date').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('.action-add').bind('click', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random()*500)+1;
			$('#form-tao table').append("<tr><td class='countrow'>#</td><td><input name='deskripsi_tao[]' id='deskripsi_tao' class='form-control binput1' placeholder='Deskripsi TAO' type='text' value='' required/></td><td><a class='btn btn-sm btn-danger action-delete' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$('#form-tao table tr:last').find('.binput1').attr('id','binput1-'+bcount);
			nomorCounter();
		});	
		$("#form-tao").delegate("a.action-delete", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-tao table tr').length>2){
				if ( trdel.find('.binput1').val()) {
					var setuju = confirm('Anda Yakin Menghapus Data?');
					if(setuju==true)
					{
						trdel.closest("tr").remove();
						nomorCounter();
					}
				} 
				else 
				{
					trdel.closest("tr").remove();
					nomorCounter();
				}
			}
		});	
		function nomorCounter(){
			$('#form-tao table tr td.countrow').each(function(index) {
				var rowIndex = $(this).parent().index('#form-tao table tr');
				$(this).html(rowIndex);
			});
		}
		nomorCounter();

		$('.textarea').summernote();

		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail/<?=base64_encode($internal_id)?>");
		});
	});
</script>
<script type="text/javascript">
	$(document).ready(function(){
		$('.action-add-tao').bind('click', function(e) {
			e.preventDefault();
			var bcount_tao = Math.floor(Math.random()*500)+1;
			$('#form-tao').append("<table class='table tao' width='100%'><tr><td class'countrow_tao'><div class='form-group row'><div class='col-sm-11'><h6 style='background: #343a40;padding: 10px;color: white;font-weight: 800;'><i class='ion-clipboard mr-1'></i> TAO, FAO & Procedure</h6></div><div class='col-sm-1'><a class='btn btn-sm btn-danger action-delete-tao' href='#' style='width:100%;padding:8px;'><i class='fa fa-times'></i> Hapus</a></div></div><div class='form-group row'><label class='col-sm-2 col-form-label'>Rincian TAO</label><div class='col-sm-10'><input type='hidden' class='form-control' name='tao_id[]' value='"+bcount_tao+"'><textarea class='form-control' name='tao[]' value='' placeholder='Tentative Audit Objectives'></textarea></div></div><div class='form-group row'><label class='col-sm-2 col-form-label'>Rincian FAO</label><div class='col-sm-10'><textarea class='form-control' name='fao[]' value='' placeholder='Firm Audit Objectives'></textarea></div></div><hr style='border-top: 1px dashed #c1c1c1'><div class='form-group row'><label class='col-sm-12 col-form-label'>Langkah Kerja</label><div class='col-sm-12'><div  id='form-kka-"+bcount_tao+"'><table class='table table-striped table-bordered' width='100%'><tr class='tb-header-bg'><td align='center' width='4%'>#</td><td align='center' width='4%'>Urutan</td><td align='center' width='40%'>Prosedur</td><td align='center'>Auditor</td><td align='center' width='15%'>Start Date</td><td align='center' width='15%'>End Date</td><td width='3%'><a class='btn btn-sm btn-success btn-sm action-add-kka-"+bcount_tao+"' href='#'><i class='fa fa-plus'></i></a></td></tr><tr><td align='center' width='1%'>1</td><td><input type='number' value='0' name='urutan[]' class='form-control'></td><td><input type='hidden' name='kka_id[]' id='kka_id' value='"+bcount_tao+"'><textarea name='kka[]' id='kka' class='form-control binput1' placeholder='Langkah Kerja' type='text' required></textarea></td><td><?=str_replace(array("\r", "\n"),'',form_dropdown('auditor_id[]',$list_auditor,'','', "class='form-control' style='width:100%;' required"))?></td><td><div class='input-group date' id='start_date-"+bcount_tao+"' data-target-input='nearest'><input type='text' name='start_date[]' value='<?=date('Y-m-d')?>' class='form-control datetimepicker-input' data-target='#start_date-"+bcount_tao+"'/><div class='input-group-append' data-target='#start_date-"+bcount_tao+"' data-toggle='datetimepicker'><div class='input-group-text'><i class='far fa-calendar-alt'></i></div></div></div></td><td><div class='input-group date' id='end_date-"+bcount_tao+"' data-target-input='nearest'><input type='text' name='end_date[]' value='<?=date('Y-m-d')?>' class='form-control datetimepicker-input' data-target='#end_date-"+bcount_tao+"'/><div class='input-group-append' data-target='#end_date-"+bcount_tao+"' data-toggle='datetimepicker'><div class='input-group-text'><i class='far fa-calendar-alt'></i></div></div></div></td><td><a class='btn btn-sm btn-danger action-delete-kka-"+bcount_tao+"' href='#'><i class='fa fa-times'></i></a></td></tr></table></div></div></div></td></tr></table>");
			$('#start_date-'+bcount_tao).datetimepicker({
				format: 'Y-MM-DD'
			});
			$('#end_date-'+bcount_tao).datetimepicker({
				format: 'Y-MM-DD'
			});
			$('.action-add-kka-'+bcount_tao).bind('click', function(e) {
				e.preventDefault();
				var bcount_kka = Math.floor(Math.random()*500)+1;
				$('#form-kka-'+bcount_tao+' table').append("<tr><td class='countrow_kka' align='center'>#</td><td><input type='number' value='0' name='urutan[]' class='form-control'></td><td><input type='hidden' name='kka_id[]' id='kka_id' value='"+bcount_tao+"'><textarea name='kka[]' id='kka' class='form-control binput1' placeholder='Langkah Kerja' type='text' value='' required></textarea></td><td><?=str_replace(array("\r", "\n"),'',form_dropdown('auditor_id[]',$list_auditor,'','', "class='form-control' style='width:100%;' required"))?></td><td><div class='input-group date' id='start_date-"+bcount_kka+"' data-target-input='nearest'><input type='text' name='start_date[]' value='<?=date('Y-m-d')?>' class='form-control datetimepicker-input' data-target='#start_date-"+bcount_kka+"'/><div class='input-group-append' data-target='#start_date-"+bcount_kka+"' data-toggle='datetimepicker'><div class='input-group-text'><i class='far fa-calendar-alt'></i></div></div></div></td><td><div class='input-group date' id='end_date-"+bcount_kka+"' data-target-input='nearest'><input type='text' name='end_date[]' value='<?=date('Y-m-d')?>' class='form-control datetimepicker-input' data-target='#end_date-"+bcount_kka+"'/><div class='input-group-append' data-target='#end_date-"+bcount_kka+"' data-toggle='datetimepicker'><div class='input-group-text'><i class='far fa-calendar-alt'></i></div></div></div></td><td><a class='btn btn-sm btn-danger action-delete-kka-"+bcount_tao+"' href='#'><i class='fa fa-times'></i></a></td></tr>");
				$('#form-kka-'+bcount_tao+' table tr:last').find('.binput1').attr('id','binput1-'+bcount_kka);
				nomorCounter_kka();
				$('#start_date-'+bcount_kka).datetimepicker({
					format: 'Y-MM-DD'
				});
				$('#end_date-'+bcount_kka).datetimepicker({
					format: 'Y-MM-DD'
				});
			});	
			$("#form-kka-"+bcount_tao).delegate("a.action-delete-kka-"+bcount_tao, "click", function(e) {
				e.preventDefault();
				var trdel = $(this).closest("tr");
				if ($('#form-kka-'+bcount_tao+' table tr').length>1){
					trdel.closest("tr").remove();
					nomorCounter_kka();
				}
			});	
			function nomorCounter_kka(){
				$('#form-kka-'+bcount_tao+' table tr td.countrow_kka').each(function(index) {
					var rowIndex = $(this).parent().index('#form-kka-'+bcount_tao+' table tr');
					$(this).html(rowIndex);
				});
			}
			nomorCounter_kka();
		});	

$("#form-tao").delegate("a.action-delete-tao", "click", function(e) {
	e.preventDefault();
	var trdel = $(this).closest("tr");
	if ($('#form-tao table').length>1){
		trdel.closest("table").remove();
	}
});	
});
</script>
<script type="text/javascript">
	$(document).ready(function(){
		$('.action-add-kka').bind('click', function(e) {
			e.preventDefault();
			var bcount_kka = Math.floor(Math.random()*500)+1;
			$('#form-kka table').append("<tr><td class='countrow_kka'>#</td><td><input type='number' value='0' name='urutan[]' class='form-control'></td><td><input type='hidden' name='kka_id[]' id='kka_id' value='1'><textarea name='kka[]' id='kka' class='form-control binput1' placeholder='Langkah Kerja' type='text' value='' required></textarea></td><td><?=str_replace(array("\r", "\n"),'',form_dropdown('auditor_id[]',$list_auditor,'','', "class='form-control' style='width:100%;' required"))?></td><td><div class='input-group date' id='start_date-"+bcount_kka+"' data-target-input='nearest'><input type='text' name='start_date[]' value='<?=date('Y-m-d')?>' class='form-control datetimepicker-input' data-target='#start_date-"+bcount_kka+"'/><div class='input-group-append' data-target='#start_date-"+bcount_kka+"' data-toggle='datetimepicker'><div class='input-group-text'><i class='far fa-calendar-alt'></i></div></div></div></td><td><div class='input-group date' id='end_date-"+bcount_kka+"' data-target-input='nearest'><input type='text' name='end_date[]' value='<?=date('Y-m-d')?>' class='form-control datetimepicker-input' data-target='#end_date-"+bcount_kka+"'/><div class='input-group-append' data-target='#end_date-"+bcount_kka+"' data-toggle='datetimepicker'><div class='input-group-text'><i class='far fa-calendar-alt'></i></div></div></div></td><td><a class='btn btn-sm btn-danger action-delete-kka' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$('#form-kka table tr:last').find('.binput1').attr('id','binput1-'+bcount_kka);
			nomorCounter_kka();
			$('#start_date-'+bcount_kka).datetimepicker({
				format: 'Y-MM-DD'
			});
			$('#end_date-'+bcount_kka).datetimepicker({
				format: 'Y-MM-DD'
			});
		});	
		$("#form-kka").delegate("a.action-delete-kka", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-kka table tr').length>1){
				trdel.closest("tr").remove();
				nomorCounter_kka();
			}
		});	
		function nomorCounter_kka(){
			$('#form-kka table tr td.countrow_kka').each(function(index) {
				var rowIndex = $(this).parent().index('#form-kka table tr');
				$(this).html(rowIndex);
			});
		}
		nomorCounter_kka();
	});	
</script>