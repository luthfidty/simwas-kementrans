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

<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-edit"></i> Form <?=$toolbar_title?></h3>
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
						if ($tipe == 'input') 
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
												<li class="nav-item">
													<a class="nav-link" id="tao-tab" data-toggle="pill" href="#tao" role="tab" aria-controls="tao" aria-selected="false" style="font-weight: 800;">TAO</a>
												</li>
												<li class="nav-item">
													<a class="nav-link" id="fao-tab" data-toggle="pill" href="#fao" role="tab" aria-controls="fao" aria-selected="false" style="font-weight: 800;">FAO</a>
												</li>
												<?php
												if ($tao) 
												{
													?>
													<li class="nav-item">
														<a class="nav-link" id="langkah-kerja-tab" data-toggle="pill" href="#langkah-kerja" role="tab" aria-controls="langkah-kerja" aria-selected="false" style="font-weight: 800;">Langkah Kerja</a>
													</li>
													<?php
												}
												?>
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
												<div class="tab-pane fade" id="tao" role="tabpanel" aria-labelledby="tao-tab">
													<div class="table-responsive" id="form-tao">
														<table class="table table-striped table-bordered" width="100%">
															<tr>
																<td align="center" width="4%">#</td>
																<td align="center">Deskripsi TAO</td>
																<td width="3%"><a class="btn btn-small btn-success action-add" href="#"><i class="fa fa-plus"></i></a></td>
															</tr>
															<?php
															$no = 1;
															if ($tao) 
															{
																foreach ($tao as $row) 
																{
																	?>
																	<tr>
																		<td align="center" width="1%"><?=$no++?></td>
																		<td><input type="hidden" name="tao_id[]" id="tao_id" value="<?=$row->id?>"><input name="deskripsi_tao[]" id="deskripsi_tao" class="form-control binput1" placeholder="Deskripsi TAO" type="text" value="<?=$row->judul?>" required/></td>
																		<td><a class="btn btn-small btn-danger action-delete" href="#"><i class="fa fa-times"></i></a></td>
																	</tr>
																	<?php
																}
															}
															?>
														</table>
													</div>
												</div>
												<div class="tab-pane fade" id="fao" role="tabpanel" aria-labelledby="fao-tab">
													<textarea type="text" class="form-control textarea" name="fao" placeholder="FAO">
														<?=$pka->fao?>
													</textarea>
												</div>
												<div class="tab-pane fade" id="langkah-kerja" role="tabpanel" aria-labelledby="langkah-kerja-tab">
													<?php
													if ($tao) 
													{
														$no_tao = 1;
														foreach ($tao as $row) 
														{
															?>
															<div class="form-group row">
																<label class="col-sm-12 col-form-label"><?=$no_tao++?>. <?=$row->judul?></label>
																<div class="col-sm-12">
																	<div class="table-responsive" id="form-kka-<?=$row->id?>">
																		<table class="table table-striped table-bordered" width="100%">
																			<tr>
																				<td align="center" width="4%">#</td>
																				<td align="center" width="60%">Prosedur</td>
																				<td align="center">Auditor</td>
																				<td align="center" width="10%">Waktu (Jam)</td>
																				<td width="3%"><a class="btn btn-small btn-success action-kka-add-<?=$row->id?>" href="#"><i class="fa fa-plus"></i></a></td>
																			</tr>
																			<?php
																			$no_kka = 1;
																			$this->db->select("*", false);
																			$this->db->from("z_audit_internal_kka");
																			$this->db->where("internal_id", $internal_id);
																			$this->db->where("internal_pka_id", $pka->id);
																			$this->db->where("internal_tao_id", $row->id);
																			$this->db->where("deleted", 0);
																			$kka = $this->db->get()->result();
																			if ($kka) 
																			{
																				foreach ($kka as $row_kka) 
																				{
																					?>
																					<tr>
																						<td align="center" width="1%"><?=$no_kka++?></td>
																						<td><input name="kka_id[]" id="kka_id" class="form-control" type="hidden" value="<?=$row_kka->id?>"/><input name="internal_tao_id[]" id="internal_tao_id" class="form-control" type="hidden" value="<?=$row_kka->internal_tao_id?>"/><input name="langkah_kerja[]" id="langkah_kerja" class="form-control binput2" placeholder="Langkah Kerja" type="text" value="<?=$row_kka->langkah_kerja?>" required/></td>
																						<td><?=str_replace(array("\r", "\n"),'',form_dropdown('auditor_id[]',$list_auditor,$row_kka->auditor_id,'', "class='form-control' style='width:100%;' required"))?></td><td><input name="waktu[]" id="waktu" class="form-control" placeholder="Waktu Kerja" type="number" value="<?=$row_kka->waktu?>"/></td>
																						<td><a class="btn btn-small btn-danger action-kka-delete-<?=$row->id?>" href="#"><i class="fa fa-times"></i></a></td>
																					</tr>
																					<?php
																				}
																			}
																			?>
																		</table>
																	</div>
																</div>
															</div>
															<hr style="border-top: 1px dashed #c1c1c1">
															<script type="text/javascript">
																$(document).ready(function(){
																	$('.action-kka-add-<?=$row->id?>').bind('click', function(e) {
																		e.preventDefault();
																		var bcount = Math.floor(Math.random()*500)+1;
																		$('#form-kka-<?=$row->id?> table').append("<tr><td class='countrow-<?=$row->id?>'>#</td><td><input name='internal_tao_id[]' id='internal_tao_id' class='form-control' type='hidden' value='<?=$row->id?>'/><input name='langkah_kerja[]' id='langkah_kerja' class='form-control binput2' placeholder='Langkah Kerja' type='text' value='' required/></td><td><?=str_replace(array("\r", "\n"),'',form_dropdown('auditor_id[]',$list_auditor,'','', "class='form-control' style='width:100%;' required"))?></td><td><input name='waktu[]' id='waktu' class='form-control' placeholder='Waktu Kerja' type='number' value='0'/></td><td><a class='btn btn-small btn-danger action-kka-delete-<?=$row->id?>' href='#'><i class='fa fa-times'></i></a></td></tr>");
																		$('#form-kka-<?=$row->id?> table tr:last').find('.binput2').attr('id','binput2-'+bcount);
																		// $('#form-kka-<?=$row->id?> table tr:last').find('.binput3').attr('id','bselecfs-'+bcount);
																		// $("#bselecfs-"+bcount).select2();
																		nomorCounter_<?=$row->id?>();
																	});	
																	$("#form-kka-<?=$row->id?>").delegate("a.action-kka-delete-<?=$row->id?>", "click", function(e) {
																		e.preventDefault();
																		var trdel = $(this).closest("tr");
																		if ($('#form-kka-<?=$row->id?> table tr').length>2){
																			if ( trdel.find('.binput2').val()) {
																				var setuju = confirm('Anda Yakin Menghapus Data?');
																				if(setuju==true)
																				{
																					trdel.closest("tr").remove();
																					nomorCounter_<?=$row->id?>();
																				}
																			} 
																			else 
																			{
																				trdel.closest("tr").remove();
																				nomorCounter_<?=$row->id?>();
																			}
																		}
																	});	
																	function nomorCounter_<?=$row->id?>(){
																		$('#form-kka-<?=$row->id?> table tr td.countrow-<?=$row->id?>').each(function(index) {
																			var rowIndex = $(this).parent().index('#form-kka-<?=$row->id?> table tr');
																			$(this).html(rowIndex);
																		});
																	}
																	nomorCounter_<?=$row->id?>();
																});
															</script>
															<?php
														}
														?>
														<div class="form-group row">
															<div class="col-sm-12">
																<?php
																if ($pka->status == 0 || $pka->status == 5) 
																{
																	if ($procedure) 
																	{
																		?>
																		<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" name="update_kka" value="submit" class="btn btn-primary" style="width: 100%;">Ubah Prosedur Kerja <i class="fa fa-edit"></i></button>
																		<?php
																	}
																	else
																	{
																		?>
																		<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" name="submit_kka" value="submit" class="btn btn-primary" style="width: 100%;">Simpan Prosedur Kerja <i class="fa fa-check"></i></button>
																		<?php
																	}
																}
																?>
															</div>
														</div>
														<?php
													}
													?>
												</div>
											</div>
										</div>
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
								<div class="col-sm-10">
									<div class="input-group">
										<div class="custom-file">
											<input type="file" name="lampiran" class="custom-file-input" id="exampleInputFile" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*" required>
											<label class="custom-file-label" for="exampleInputFile">Choose file</label>
										</div>
									</div>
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
									<button type="button" id="back" class="btn btn-default" style="width: 100%;border-color: #b9b9b9;font-weight: 800;color: #5f5f5f;background-image: -webkit-linear-gradient(top,#ffffff,#c7c7c7);"><i class="fa fa-arrow-left"></i> Kembali</button>
								</div>
								<div class="col-sm-6">
									<input type="hidden" name="internal_id" id="internal_id" value="<?=$internal_id?>">
									<input type="hidden" name="id" id="id" value="<?=$pka->id?>">
									<input type="hidden" name="tipe" id="tipe" value="<?=$tipe?>">
									<?php
									if ($tipe == 'input') 
									{
										?>
										<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" name="submit" value="submit" class="btn btn-primary" style="width: 100%;">Simpan Revisi PKA <i class="fa fa-save"></i></button>
										<?php
									}
									else
									{
										?>
										<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" name="submit" value="submit" class="btn btn-primary" style="width: 100%;">Upload <i class="fa fa-upload"></i></button>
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
									<button type="button" id="back" class="btn btn-default" style="width: 100%;border-color: #b9b9b9;font-weight: 800;color: #5f5f5f;background-image: -webkit-linear-gradient(top,#ffffff,#c7c7c7);"><i class="fa fa-arrow-left"></i> Kembali</button>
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

		$('.action-add').bind('click', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random()*500)+1;
			$('#form-tao table').append("<tr><td class='countrow'>#</td><td><input name='deskripsi_tao[]' id='deskripsi_tao' class='form-control binput1' placeholder='Deskripsi TAO' type='text' value='' required/></td><td><a class='btn btn-small btn-danger action-delete' href='#'><i class='fa fa-times'></i></a></td></tr>");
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