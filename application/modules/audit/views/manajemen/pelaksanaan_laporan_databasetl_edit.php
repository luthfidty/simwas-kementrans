<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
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

	.table {
		margin: 0px;
	}

</style>
<div id="floatmenu" class="label label-inverse">  
	<button type="button" class="btn btn-block bg-gradient-navy action-add-temuan" title="Tambah Temuan" ><i class="fa fa-plus"></i></button>
</div>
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
						<div class="table-responsive" id="form-temuan">
							<?php
							foreach ($temuan as $row_temuan) 
							{
								?>
								<table class="table temuan" width="100%">
									<tr>
										<td>
											<div class="form-group row">
												<div class="col-sm-11">
													<h6 style="background: #343a40;padding: 10px;color: white;font-weight: 800;"><i class="ion-clipboard mr-1"></i> Database TL</h6>
												</div>
												<div class="col-sm-1">
													<a class="btn btn-sm btn-danger action-delete-temuan" href="#" style="width:100%;padding:8px;"><i class="fa fa-times"></i> Hapus</a>
												</div>
											</div>
											<div class="form-group row">
												<label class="col-sm-2 col-form-label"><b style="color: red;">*</b> Database TL</label>
												<div class="col-sm-2">
													<?=str_replace(array("\r", "\n"),'',form_dropdown('database_tl[]',$list_database_tl,$row_temuan->database_tl,'', "class='form-control' style='width:100%;' required"))?>
												</div>
											</div>
											<div class="form-group row">
												<label class="col-sm-2 col-form-label">Nomor Temuan</label>
												<div class="col-sm-2">
													<input type="text" class="form-control" value="<?=$row_temuan->nomor_temuan?>" name="nomor_temuan[]" placeholder="Nomor Temuan" required />
												</div>
											</div>
											<div class="form-group row">
												<label class="col-sm-2 col-form-label">Judul Temuan</label>
												<div class="col-sm-10">
													<input type="hidden" class="form-control" name="id_temuan[]" value="<?=$row_temuan->id?>">
													<input type="hidden" class="form-control" name="temuan_id[]" value="<?=$row_temuan->id?>">
													<textarea type="text" class="form-control" name="judul[]" placeholder="Judul Temuan" required><?=$row_temuan->judul_temuan?></textarea>
												</div>
											</div>
											<div class="form-group row">
												<label class="col-sm-2 col-form-label">Satuan Kerja</label>
												<div class="col-sm-10">
													<div class="table-responsive" id="form-satker-<?=$row_temuan->id?>">
														<table class="table table-striped table-bordered" width="100%" id="tbTemuan-<?=$row_temuan->id?>">
															<tr class="tb-header-bg">
																<td align="center" width="4%">#</td>
																<td align="center">Satker</td>
																<td width="20%">Nilai</td>
																<td width="3%"><a class="btn btn-sm btn-success btn-sm action-add-satker-<?=$row_temuan->id?>" href="#"><i class="fa fa-plus"></i></a></td>
															</tr>
															<?php
															$no_satker = 1;
															$this->db->select("*", false);
															$this->db->from("z_audit_internal_kksar_satker");
															$this->db->where("internal_id", $internal_id);
															$this->db->where("internal_kksar_id", $kksar_id);
															$this->db->where("internal_kksar_temuan_id", $row_temuan->id);
															$this->db->where("deleted", 0);
															$satker = $this->db->get()->result();
															foreach ($satker as $row_satker) 
															{
																?>
																<tr>
																	<td align="center" width="1%"><?=$no_satker++?></td>
																	<td><input type="hidden" name="id_satker[]" id="id_satker" value="<?=$row_satker->id?>"><input type="hidden" name="satker_id[]" id="satker_id" value="<?=$row_temuan->id?>"><?=str_replace(array("\r", "\n"),'',form_dropdown('satker[]',$list_satker,$row_satker->satker_id,'', "class='form-control select2' style='width:100%;'"))?></td>
																	<td><input type="number" class="form-control SumNilaiTemuan-<?=$row_temuan->id?>" name="satker_nilai[]" value="<?=$row_satker->nilai * 1?>" placeholder="Nilai"></td>
																	<td><a class="btn btn-sm btn-danger action-delete-satker-<?=$row_temuan->id?>" href="#"><i class="fa fa-times"></i></a></td>
																</tr>
																<?php
															}
															?>
														</table>
													</div>
												</div>
											</div>
											<div class="form-group row">
												<label class="col-sm-2 col-form-label">Uraian</label>
												<div class="col-sm-10">
													<textarea type="text" class="form-control textarea" name="uraian[]" placeholder="Uraian"><?=$row_temuan->uraian?></textarea>
												</div>
											</div>
											<div class="form-group row">
												<label class="col-sm-2 col-form-label">Nilai</label>
												<div class="col-sm-3">
													<input type="number" class="form-control TotSumNilaiTemuan-<?=$row_temuan->id?>" name="nilai_temuan[]" value="<?=$row_temuan->nilai_temuan * 1?>" placeholder="Nilai" >
												</div>
											</div>
											<hr style="border-top: 1px dashed #c1c1c1">
											<div class="form-group row">
												<label class="col-sm-12 col-form-label">Rekomendasi</label>
												<div class="col-sm-12">
													<div class="table-responsive" id="form-rekomendasi-<?=$row_temuan->id?>">
														<table class="table table-striped table-bordered" width="100%">
															<tr class="tb-header-bg">
																<td align="center" width="4%">#</td>
																<td align="center">Satker</td>
																<td align="center">No Rekomendasi</td>
																<td align="center">Rekomendasi</td>
																<td align="center">Nilai Rekomendasi</td>
																<td width="3%"><a class="btn btn-sm btn-success btn-sm action-add-rekomendasi-<?=$row_temuan->id?>" href="#"><i class="fa fa-plus"></i></a></td>
															</tr>
															<?php
															$no_rekomendasi = 1;
															$this->db->select("*", false);
															$this->db->from("z_audit_internal_kksar_rekomendasi");
															$this->db->where("internal_id", $internal_id);
															$this->db->where("internal_kksar_id", $kksar_id);
															$this->db->where("internal_kksar_temuan_id", $row_temuan->id);
															$this->db->where("deleted", 0);
															$rekomendasi = $this->db->get()->result();
															foreach ($rekomendasi as $row_rekomendasi) 
															{
																?>
																<tr>
																	<td align="center" width="1%"><?=$no_rekomendasi++?></td>
																	<td><?=str_replace(array("\r", "\n"),'',form_dropdown('rekomendasi_satker[]',$list_satker,$row_rekomendasi->satker_id,'', "class='form-control select2' style='width:100%;'"))?></td>
																	<td><input type="text" name="nomor_rekomendasi[]" value="<?=$row_rekomendasi->nomor_rekomendasi?>" class="form-control" placeholder="No Rekomendasi" required /></td>
																	<td><input type="hidden" name="id_rekomendasi[]" id="id_rekomendasi" value="<?=$row_rekomendasi->id?>"><input type="hidden" name="rekomendasi_id[]" id="rekomendasi_id" value="<?=$row_temuan->id?>"><textarea name="rekomendasi[]" id="rekomendasi" class="form-control binput1" placeholder="Rekomendasi" type="text" required><?=$row_rekomendasi->rekomendasi?></textarea></td>
																	<td width="20%"><input name="nilai_rekomendasi[]" type="text" class="form-control" placeholder="Nilai Rekomendasi" value="<?=$row_rekomendasi->nilai_rekomendasi * 1?>"></td>
																	<td><a class="btn btn-sm btn-danger action-delete-rekomendasi-<?=$row_temuan->id?>" href="#"><i class="fa fa-times"></i></a></td>
																</tr>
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
										$('.action-add-rekomendasi-<?=$row_temuan->id?>').bind('click', function(e) {
											e.preventDefault();
											var bcount_rekomendasi = Math.floor(Math.random()*500)+1;
											var nilai_rekomendasi = '<td width="20%"><input name="nilai_rekomendasi[]" type="text" class="form-control" placeholder="Nilai Rekomendasi" value="0"></td>';
											$('#form-rekomendasi-<?=$row_temuan->id?> table').append("<tr><td class='countrow_rekomendasi-<?=$row_temuan->id?>'>#</td><td><input type='hidden' name='id_rekomendasi[]' id='id_rekomendasi' value=''><input type='hidden' name='rekomendasi_id[]' id='rekomendasi_id' value='<?=$row_temuan->id?>'><?=str_replace(array("\r", "\n"),'',form_dropdown('rekomendasi_satker[]',$list_satker,'','', "class='form-control binput-satker' style='width:100%;' required"))?></td><td><input type='text' name='nomor_rekomendasi[]' value='' class='form-control' placeholder='No Rekomendasi' required /></td><td><textarea name='rekomendasi[]' id='rekomendasi' class='form-control binput1' placeholder='Rekomendasi' type='text' value='' required></textarea></td>"+nilai_rekomendasi+"<td><a class='btn btn-sm btn-danger action-delete-rekomendasi-<?=$row_temuan->id?>' href='#'><i class='fa fa-times'></i></a></td></tr>");
											$('#form-rekomendasi-<?=$row_temuan->id?> table tr:last').find('.binput1').attr('id','binput1-'+bcount_rekomendasi);
											$('#form-rekomendasi-<?=$row_temuan->id?> table tr:last').find('.binput-satker').attr('id','binput-satker-'+bcount_rekomendasi);
											$("#binput-satker-"+bcount_rekomendasi).select2();
											nomorCounter_rekomendasi();
										});	
										$('.action-add-satker-<?=$row_temuan->id?>').bind('click', function(e) {
											e.preventDefault();
											var bcount_satker = Math.floor(Math.random()*500)+1;
											$('#form-satker-<?=$row_temuan->id?> table').append("<tr><td class='countrow_satker-<?=$row_temuan->id?>'>#</td><td><input type='hidden' name='id_satker[]' id='id_satker' value=''><input type='hidden' name='satker_id[]' id='satker_id' value='<?=$row_temuan->id?>'><?=str_replace(array("\r", "\n"),'',form_dropdown('satker[]',$list_satker,'','', "class='form-control binput-satker' style='width:100%;' required"))?></td><td><input type='number' class='form-control SumNilaiTemuan-<?=$row_temuan->id?>' name='satker_nilai[]' value='0' placeholder='Nilai'></td><td><a class='btn btn-sm btn-danger action-delete-satker-<?=$row_temuan->id?>' href='#'><i class='fa fa-times'></i></a></td></tr>");
											$('#form-satker-<?=$row_temuan->id?> table tr:last').find('.binput-satker').attr('id','binput-satker-'+bcount_satker);
											$("#binput-satker-"+bcount_satker).select2();
											nomorCounter_satker();
										});	
										$("#form-rekomendasi-<?=$row_temuan->id?>").delegate("a.action-delete-rekomendasi-<?=$row_temuan->id?>", "click", function(e) {
											e.preventDefault();
											var trdel = $(this).closest("tr");
											if ($('#form-rekomendasi-<?=$row_temuan->id?> table tr').length>1){
												trdel.closest("tr").remove();
												nomorCounter_rekomendasi();
											}
										});	
										$("#form-satker-<?=$row_temuan->id?>").delegate("a.action-delete-satker-<?=$row_temuan->id?>", "click", function(e) {
											e.preventDefault();
											var trdel = $(this).closest("tr");
											if ($('#form-satker-<?=$row_temuan->id?> table tr').length>1){
												trdel.closest("tr").remove();
												nomorCounter_satker();
												Calculate_<?=$row_temuan->id?>();
											}
										});	
										function nomorCounter_rekomendasi(){
											$('#form-rekomendasi-<?=$row_temuan->id?> table tr td.countrow_rekomendasi-<?=$row_temuan->id?>').each(function(index) {
												var rowIndex = $(this).parent().index('#form-rekomendasi-<?=$row_temuan->id?> table tr');
												$(this).html(rowIndex);
											});
										}
										function nomorCounter_satker(){
											$('#form-satker-<?=$row_temuan->id?> table tr td.countrow_satker-<?=$row_temuan->id?>').each(function(index) {
												var rowIndex = $(this).parent().index('#form-satker-<?=$row_temuan->id?> table tr');
												$(this).html(rowIndex);
											});
										}
										nomorCounter_rekomendasi();
										nomorCounter_satker();

										tinymce.init({
											selector: '.textarea',
											plugins: 'print preview paste importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount imagetools textpattern noneditable help charmap quickbars emoticons',
											menubar: 'file edit view insert format tools table help',
											toolbar: 'undo redo | bold italic underline strikethrough | fontselect fontsizeselect formatselect | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview save print | insertfile image media template link anchor codesample | ltr rtl',
											height: 300,
											toolbar_mode: 'sliding',
											setup: function (editor) {
												editor.on('change', function () {
													editor.save();
												});
											}
										});

										$("#tbTemuan-<?=$row_temuan->id?>").on('input', '.SumNilaiTemuan-<?=$row_temuan->id?>', function () {
											Calculate_<?=$row_temuan->id?>();
										});

										function Calculate_<?=$row_temuan->id?>() {
											var calculated_total_sum = 0;
											$("#tbTemuan-<?=$row_temuan->id?> .SumNilaiTemuan-<?=$row_temuan->id?>").each(function () {
												var get_textbox_value = $(this).val();
												if ($.isNumeric(get_textbox_value)) {
													calculated_total_sum += parseFloat(get_textbox_value);
												}                  
											});
											$(".TotSumNilaiTemuan-<?=$row_temuan->id?>").val(calculated_total_sum);
										}
									});	
								</script>
								<?php
							}
							?>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<div class="col-sm-6">
								<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
							</div>
							<div class="col-sm-6">
								<input type="hidden" name="internal_id" id="internal_id" value="<?=$internal_id?>">
								<input type="hidden" name="kksar_id" id="kksar_id" value="<?=$kksar_id?>">
								<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" name="submit" value="submit" class="btn btn-primary" style="width: 100%;">Ubah Database TL <i class="ion-android-exit mr-1"></i></button>
							</div>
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
		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_laporan/<?=base64_encode($internal_id)?>");
		});
		$(".select2").select2();
	});
</script>
<script type="text/javascript">
	$(document).ready(function(){
		$('.action-add-temuan').bind('click', function(e) {
			e.preventDefault();
			var bcount_temuan = Math.floor(Math.random()*500)+1;
			var opt_database_tl = "<?=str_replace(array("\r", "\n"),'',form_dropdown('database_tl[]',$list_database_tl,'','', "class='form-control' style='width:100%;' required"))?>";
			$('#form-temuan').append(
				'<table class="table temuan" width="100%">'+
				'<tr>'+
				'<td class"countrow_temuan">'+
				'<div class="form-group row">'+
				'<div class="col-sm-11">'+
				'<h6 style="background: #343a40;padding: 10px;color: white;font-weight: 800;"><i class="ion-clipboard mr-1"></i> Database TL</h6>'+
				'</div>'+
				'<div class="col-sm-1">'+
				'<a class="btn btn-sm btn-danger action-delete-temuan" href="#" style="width:100%;padding:8px;"><i class="fa fa-times"></i> Hapus</a>'+
				'</div>'+
				'</div>'+
				'<div class="form-group row"><label class="col-sm-2 col-form-label"><b style="color: red;">*</b> Database TL</label><div class="col-sm-2">'+opt_database_tl+'</div></div>'+
				'<div class="form-group row">'+
				'<label class="col-sm-2 col-form-label">Nomor Temuan</label>'+
				'<div class="col-sm-2">'+
				'<input type="text" class="form-control" value="<?=$row_temuan->nomor_temuan?>" name="nomor_temuan[]" placeholder="Nomor Temuan" required />'+
				'</div>'+
				'</div>'+
				'<div class="form-group row">'+
				'<label class="col-sm-2 col-form-label">Judul Temuan</label>'+
				'<div class="col-sm-10">'+
				'<input type="hidden" class="form-control" name="temuan_id[]" value="'+bcount_temuan+'">'+
				'<textarea type="text" class="form-control" name="judul[]" value="" placeholder="Judul Temuan" required></textarea>'+
				'</div>'+
				'</div>'+
				'<div class="form-group row">'+
				'<label class="col-sm-2 col-form-label">Satuan Kerja</label>'+
				'<div class="col-sm-10">'+
				'<div class="table-responsive" id="form-satker-'+bcount_temuan+'">'+
				'<table class="table table-striped table-bordered" width="100%" id="tbTemuan-'+bcount_temuan+'">'+
				'<tr class="tb-header-bg">'+
				'<td align="center" width="4%">#</td>'+
				'<td align="center">Satker</td>'+
				'<td width="20%">Nilai</td>'+
				'<td width="3%"><a class="btn btn-sm btn-success btn-sm action-add-satker-'+bcount_temuan+'" href="#"><i class="fa fa-plus"></i></a></td>'+
				'</tr>'+
				'</table>'+
				'</div>'+
				'</div>'+
				'</div>'+
				'<div class="form-group row">'+
				'<label class="col-sm-2 col-form-label">Uraian</label>'+
				'<div class="col-sm-10">'+
				'<textarea type="text" class="form-control textarea-'+bcount_temuan+'" name="uraian[]" value="" placeholder="Uraian"></textarea>'+
				'</div>'+
				'</div>'+
				'<div class="form-group row"><label class="col-sm-2 col-form-label">Nilai</label><div class="col-sm-3"><input type="number" class="form-control TotSumNilaiTemuan-'+bcount_temuan+'" name="nilai_temuan[]" value="0" placeholder="Nilai"></div></div>'+
				'<hr style="border-top: 1px dashed #c1c1c1">'+
				'<div class="form-group row">'+
				'<label class="col-sm-12 col-form-label">Rekomendasi</label>'+
				'<div class="col-sm-12">'+
				'<div class="table-responsive" id="form-rekomendasi-'+bcount_temuan+'">'+
				'<table class="table table-striped table-bordered" width="100%">'+
				'<tr class="tb-header-bg">'+
				'<td align="center" width="4%">#</td>'+
				'<td align="center">Satker</td>'+
				'<td align="center" width="5%">No Rekomendasi</td>'+
				'<td align="center">Rekomendasi</td>'+
				'<td align="center">Nilai Rekomendasi</td>'+
				'<td width="3%"><a class="btn btn-sm btn-success btn-sm action-add-rekomendasi-'+bcount_temuan+'" href="#"><i class="fa fa-plus"></i></a></td>'+
				'</tr>'+
				'</table>'+
				'</div>'+
				'</div>'+
				'</div>'+
				'</td>'+
				'</tr>'+
				'</table>'
				);

			tinymce.init({
				selector: '.textarea-'+bcount_temuan,
				plugins: 'print preview paste importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount imagetools textpattern noneditable help charmap quickbars emoticons',
				menubar: 'file edit view insert format tools table help',
				toolbar: 'undo redo | bold italic underline strikethrough | fontselect fontsizeselect formatselect | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview save print | insertfile image media template link anchor codesample | ltr rtl',
				height: 300,
				toolbar_mode: 'sliding',
				setup: function (editor) {
					editor.on('change', function () {
						editor.save();
					});
				}
			});

			$('.action-add-rekomendasi-'+bcount_temuan).bind('click', function(e) {
				e.preventDefault();
				var bcount_rekomendasi = Math.floor(Math.random()*500)+1;
				var nilai_rekomendasi = '<td width="20%"><input name="nilai_rekomendasi[]" type="text" class="form-control" placeholder="Nilai Rekomendasi" value="0"></td>';
				$('#form-rekomendasi-'+bcount_temuan+' table').append("<tr><td class='countrow_rekomendasi'>#</td><td><input type='hidden' name='rekomendasi_id[]' id='rekomendasi_id' value='"+bcount_temuan+"'><?=str_replace(array("\r", "\n"),'',form_dropdown('rekomendasi_satker[]',$list_satker,'','', "class='form-control binput-satker' style='width:100%;' required"))?></td><td><input type='text' name='nomor_rekomendasi[]' value='' class='form-control' placeholder='No Rekomendasi' required /></td><td><textarea name='rekomendasi[]' id='rekomendasi' class='form-control binput1' placeholder='Rekomendasi' type='text' value='' required></textarea></td>"+nilai_rekomendasi+"<td><a class='btn btn-sm btn-danger action-delete-rekomendasi-"+bcount_temuan+"' href='#'><i class='fa fa-times'></i></a></td></tr>");
				$('#form-rekomendasi-'+bcount_temuan+' table tr:last').find('.binput1').attr('id','binput1-'+bcount_rekomendasi);
				$('#form-rekomendasi-'+bcount_temuan+' table tr:last').find('.binput-satker').attr('id','binput-satker-'+bcount_rekomendasi);
				$("#binput-satker-"+bcount_rekomendasi).select2();
				nomorCounter_rekomendasi();
			});	
			$('.action-add-satker-'+bcount_temuan).bind('click', function(e) {
				e.preventDefault();
				var bcount_satker = Math.floor(Math.random()*500)+1;
				$('#form-satker-'+bcount_temuan+' table').append("<tr><td class='countrow_satker'>#</td><td><input type='hidden' name='satker_id[]' id='satker_id' value='"+bcount_temuan+"'><?=str_replace(array("\r", "\n"),'',form_dropdown('satker[]',$list_satker,'','', "class='form-control binput-satker' style='width:100%;' required"))?></td><td><input type='number' class='form-control SumNilaiTemuan-"+bcount_temuan+"' name='satker_nilai[]' value='0' placeholder='Nilai'></td><td><a class='btn btn-sm btn-danger action-delete-satker-"+bcount_temuan+"' href='#'><i class='fa fa-times'></i></a></td></tr>");
				$('#form-satker-'+bcount_temuan+' table tr:last').find('.binput-satker').attr('id','binput-satker-'+bcount_satker);
				$("#binput-satker-"+bcount_satker).select2();
				nomorCounter_satker();
			});	
			$("#form-rekomendasi-"+bcount_temuan).delegate("a.action-delete-rekomendasi-"+bcount_temuan, "click", function(e) {
				e.preventDefault();
				var trdel = $(this).closest("tr");
				if ($('#form-rekomendasi-'+bcount_temuan+' table tr').length>1){
					trdel.closest("tr").remove();
					nomorCounter_rekomendasi();
				}
			});	
			$("#form-satker-"+bcount_temuan).delegate("a.action-delete-satker-"+bcount_temuan, "click", function(e) {
				e.preventDefault();
				var trdel = $(this).closest("tr");
				if ($('#form-satker-'+bcount_temuan+' table tr').length>1){
					trdel.closest("tr").remove();
					nomorCounter_satker();
					Calculate(bcount_temuan);
				}
			});	
			function nomorCounter_rekomendasi(){
				$('#form-rekomendasi-'+bcount_temuan+' table tr td.countrow_rekomendasi').each(function(index) {
					var rowIndex = $(this).parent().index('#form-rekomendasi-'+bcount_temuan+' table tr');
					$(this).html(rowIndex);
				});
			}
			function nomorCounter_satker(){
				$('#form-satker-'+bcount_temuan+' table tr td.countrow_satker').each(function(index) {
					var rowIndex = $(this).parent().index('#form-satker-'+bcount_temuan+' table tr');
					$(this).html(rowIndex);
				});
			}
			nomorCounter_rekomendasi();
			nomorCounter_satker();

			$("#tbTemuan-"+bcount_temuan).on('input', '.SumNilaiTemuan-'+bcount_temuan, function () {
				Calculate(bcount_temuan);
			});
		});	

$("#form-temuan").delegate("a.action-delete-temuan", "click", function(e) {
	e.preventDefault();
	var trdel = $(this).closest("tr");
	if ($('#form-temuan table').length>1){
		trdel.closest("table").remove();
	}
});	

function Calculate(bcount_temuan) {
	var calculated_total_sum = 0;
	$("#tbTemuan-"+bcount_temuan+" .SumNilaiTemuan-"+bcount_temuan).each(function () {
		var get_textbox_value = $(this).val();
		if ($.isNumeric(get_textbox_value)) {
			calculated_total_sum += parseFloat(get_textbox_value);
		}                  
	});
	$(".TotSumNilaiTemuan-"+bcount_temuan).val(calculated_total_sum);
}
});
</script>