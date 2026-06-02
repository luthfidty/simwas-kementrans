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
	<button type="button" class="btn btn-block bg-gradient-navy action-add-obrik" title="Tambah Obrik" ><i class="fa fa-plus"></i></button>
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
						<div class="table-responsive" id="form-obrik">
							<?php
							foreach ($obrik_detail as $row_obrik) 
							{
								?>
								<table class="table obrik" width="100%">
									<tr>
										<td>
											<div class="form-group row">
												<div class="col-sm-11">
													<h6 style="background: #343a40;padding: 10px;color: white;font-weight: 800;"><i class="fas fa-building"></i> Data Umum Auditee</h6>
												</div>
												<div class="col-sm-1">
													<a class="btn btn-sm btn-danger action-delete-obrik" href="#" style="width:100%;padding:8px;"><i class="fa fa-times"></i> Hapus</a>
												</div>
											</div>
											<div class="form-group row">
												<label class="col-sm-2 col-form-label">Satker</label>
												<div class="col-sm-10">
													<input type="hidden" class="form-control" name="id_obrik[]" value="<?=$row_obrik->id?>">
													<input type="hidden" class="form-control" name="obrik_id[]" value="<?=$row_obrik->id?>">
													<?=str_replace(array("\r", "\n"),'',form_dropdown('satker_id[]',$list_satker,$row_obrik->satker_id,'', "class='form-control select3' style='width:100%;' required"))?>
												</div>
											</div>
											<div class="form-group row">
												<label class="col-sm-2 col-form-label">Alamat</label>
												<div class="col-sm-10">
													<table class="table">
														<tr>
															<td width="10%">Jalan</td>
															<td width="1%">:</td>
															<td><input type="text" class="form-control" name="jalan[]" value="<?=$row_obrik->jalan?>" placeholder="Nama Jalan"></td>
														</tr>
														<tr>
															<td>Desa</td>
															<td width="1%">:</td>
															<td><input type="text" class="form-control" name="desa[]" value="<?=$row_obrik->desa?>" placeholder="Nama Desa"></td>
														</tr>
														<tr>
															<td>Kelurahan</td>
															<td width="1%">:</td>
															<td><input type="text" class="form-control" name="kelurahan[]" value="<?=$row_obrik->kelurahan?>" placeholder="Nama Kelurahan"></td>
														</tr>
														<tr>
															<td>Kecamatan</td>
															<td width="1%">:</td>
															<td><input type="text" class="form-control" name="kecamatan[]" value="<?=$row_obrik->kecamatan?>" placeholder="Nama Kecamatan"></td>
														</tr>
														<tr>
															<td>Kode Pos</td>
															<td width="1%">:</td>
															<td><input type="text" class="form-control" name="kode_pos[]" value="<?=$row_obrik->kode_pos?>" placeholder="Kode Pos"></td>
														</tr>
														<tr>
															<td>Kab / Kota</td>
															<td width="1%">:</td>
															<td><input type="text" class="form-control" name="kab_kota[]" value="<?=$row_obrik->kab_kota?>" placeholder="Kab / Kota"></td>
														</tr>
													</table>
												</div>
											</div>
											<div class="form-group row">
												<label class="col-sm-2 col-form-label">Telepon</label>
												<div class="col-sm-10">
													<input type="text" class="form-control" name="telepon[]" value="<?=$row_obrik->telepon?>" placeholder="Nomor Telepon">
												</div>
											</div>
											<div class="form-group row">
												<label class="col-sm-2 col-form-label">Fax</label>
												<div class="col-sm-10">
													<input type="text" class="form-control" name="fax[]" value="<?=$row_obrik->fax?>" placeholder="Nomor Fax">
												</div>
											</div>
											<div class="form-group row">
												<label class="col-sm-2 col-form-label">Email</label>
												<div class="col-sm-10">
													<input type="text" class="form-control" name="email[]" value="<?=$row_obrik->email?>" placeholder="Alamat Email">
												</div>
											</div>
											<div class="form-group row">
												<label class="col-sm-2 col-form-label">Nama Kepala Satker</label>
												<div class="col-sm-10">
													<input type="text" class="form-control" name="nama[]" value="<?=$row_obrik->nama?>" placeholder="Nama Kepala Satker">
												</div>
											</div>
											<div class="form-group row">
												<label class="col-sm-2 col-form-label">NIP Kepala Satker</label>
												<div class="col-sm-10">
													<input type="text" class="form-control" name="nip[]" value="<?=$row_obrik->nip?>" placeholder="NIP Kepala Satker">
												</div>
											</div>
											<div class="form-group row">
												<label class="col-sm-2 col-form-label">KPA</label>
												<div class="col-sm-10">
													<input type="text" class="form-control" name="kpa[]" value="<?=$row_obrik->kpa?>" placeholder="Nama KPA">
												</div>
											</div>
											<div class="form-group row">
												<label class="col-sm-2 col-form-label">PPK</label>
												<div class="col-sm-10">
													<input type="text" class="form-control" name="ppk[]" value="<?=$row_obrik->ppk?>" placeholder="Nama PPK">
												</div>
											</div>
											<div class="form-group row">
												<label class="col-sm-2 col-form-label">PPSPM</label>
												<div class="col-sm-10">
													<input type="text" class="form-control" name="ppspm[]" value="<?=$row_obrik->ppspm?>" placeholder="Nama PPSPM">
												</div>
											</div>
											<div class="form-group row">
												<label class="col-sm-2 col-form-label">Bendahara</label>
												<div class="col-sm-10">
													<input type="text" class="form-control" name="bendahara[]" value="<?=$row_obrik->bendahara?>" placeholder="Nama Bendahara">
												</div>
											</div>
											<div class="form-group row">
												<label class="col-sm-2 col-form-label">Staf</label>
												<div class="col-sm-10">
													<input type="text" class="form-control" name="staf[]" value="<?=$row_obrik->staf?>" placeholder="Nama Staf">
												</div>
											</div>
											<hr style="border-top: 1px dashed #c1c1c1">
											<div class="form-group row">
												<label class="col-sm-2 col-form-label">Lainnya</label>
												<div class="col-sm-10">
													<div class="table-responsive" id="form-lainnya-<?=$row_obrik->id?>">
														<table class="table table-striped table-bordered" width="100%">
															<tr class="tb-header-bg">
																<td align="center" width="4%">#</td>
																<td align="center">Jabatan</td>
																<td align="center">NIP</td>
																<td align="center">Nama</td>
																<td width="3%"><a class="btn btn-sm btn-success btn-sm action-add-lainnya-<?=$row_obrik->id?>" href="#"><i class="fa fa-plus"></i></a></td>
															</tr>
															<?php
															$no_lainnya = 1;
															$this->db->select("*", false);
															$this->db->from("z_audit_internal_obrik_detail_lain");
															$this->db->where("internal_id", $internal_id);
															$this->db->where("internal_obrik_id", $internal_obrik_id);
															$this->db->where("internal_obrik_detail_id", $row_obrik->id);
															$this->db->where("deleted", 0);
															$lainnya = $this->db->get()->result();
															foreach ($lainnya as $row_lainnya) 
															{
																?>
																<tr>
																	<td align="center" width="1%"><?=$no_lainnya++?></td>
																	<td>
																		<input type="hidden" name="id_lainnya[]" id="id_lainnya" value="<?=$row_lainnya->id?>">
																		<input type="hidden" name="lainnya_id[]" id="lainnya_id" value="<?=$row_obrik->id?>">
																		<input name="jabatan_lainnya[]" id="jabatan_lainnya" class="form-control binput1" placeholder="Jabatan" type="text" value="<?=$row_lainnya->jabatan?>">
																	</td>
																	<td>
																		<input name="nip_lainnya[]" id="nip_lainnya" class="form-control" placeholder="NIP" type="text" value="<?=$row_lainnya->nip?>">
																	</td>
																	<td>
																		<input name="nama_lainnya[]" id="nama_lainnya" class="form-control" placeholder="Nama" type="text" value="<?=$row_lainnya->nama?>">
																	</td>
																	<td>
																		<a class="btn btn-sm btn-danger action-delete-lainnya-<?=$row_obrik->id?>" href="#"><i class="fa fa-times"></i></a>
																	</td>
																</tr>
																<?php
															}
															?>
														</table>
													</div>
												</div>
											</div>
											<hr style="border-top: 1px dashed #c1c1c1">
											<div class="form-group row">
												<label class="col-sm-2 col-form-label">Data Umum Lainnya</label>
												<div class="col-sm-10">
													<textarea type="text" class="form-control textarea" name="data_umum_lainnya[]" placeholder="Data Umum Lainnya"><?=$row_obrik->data_umum_lainnya?></textarea>
												</div>
											</div>
										</td>
									</tr>
								</table>
								<script type="text/javascript">
									$(document).ready(function(){
										$('.action-add-lainnya-<?=$row_obrik->id?>').bind('click', function(e) {
											e.preventDefault();
											var bcount_lainnya = Math.floor(Math.random()*500)+1;
											$('#form-lainnya-<?=$row_obrik->id?> table').append("<tr><td class='countrow_lainnya-<?=$row_obrik->id?>'>#</td><td><input type='hidden' name='id_lainnya[]' id='lainnya_id' value=''><input type='hidden' name='lainnya_id[]' id='lainnya_id' value='<?=$row_obrik->id?>'><input name='jabatan_lainnya[]' id='jabatan_lainnya' class='form-control binput1' placeholder='Jabatan' type='text' value=''></td><td><input name='nip_lainnya[]' id='nip_lainnya' class='form-control' placeholder='NIP' type='text' value=''></td><td><input name='nama_lainnya[]' id='nama_lainnya' class='form-control' placeholder='Nama' type='text' value=''></td><td><a class='btn btn-sm btn-danger action-delete-lainnya-<?=$row_obrik->id?>' href='#'><i class='fa fa-times'></i></a></td></tr>");
											nomorCounter_lainnya();
										});	
										$("#form-lainnya-<?=$row_obrik->id?>").delegate("a.action-delete-lainnya-<?=$row_obrik->id?>", "click", function(e) {
											e.preventDefault();
											var trdel = $(this).closest("tr");
											if ($('#form-lainnya-<?=$row_obrik->id?> table tr').length>1){
												trdel.closest("tr").remove();
												nomorCounter_lainnya();
											}
										});	
										function nomorCounter_lainnya(){
											$('#form-lainnya-<?=$row_obrik->id?> table tr td.countrow_lainnya-<?=$row_obrik->id?>').each(function(index) {
												var rowIndex = $(this).parent().index('#form-lainnya-<?=$row_obrik->id?> table tr');
												$(this).html(rowIndex);
											});
										}
										nomorCounter_lainnya();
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
								<input type="hidden" name="internal_obrik_id" id="internal_obrik_id" value="<?=$internal_obrik_id?>">
								<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" name="submit" value="submit" class="btn btn-primary" style="width: 100%;">Ubah Data Umum Auditee <i class="ion-android-exit mr-1"></i></button>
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

		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail/<?=base64_encode($internal_id)?>/?tabs=obrik");
		});
	});
</script>
<script type="text/javascript">
	$(document).ready(function(){
		$('.select3').select2();
		$('.action-add-obrik').bind('click', function(e) {
			e.preventDefault();
			var bcount_obrik = Math.floor(Math.random()*500)+1;
			var opt_satker = "<?=str_replace(array("\r", "\n"),'',form_dropdown('satker_id[]',$list_satker,'','', "id='satker_id' class='form-control bselect1' style='width:100%;' required"))?>";
			$('#form-obrik').append(
				'<table class="table obrik" width="100%">'+
				'<tr>'+
				'<td class"countrow_obrik">'+
				'<div class="form-group row">'+
				'<div class="col-sm-11">'+
				'<h6 style="background: #343a40;padding: 10px;color: white;font-weight: 800;"><i class="fas fa-building"></i> Data Umum Auditee</h6>'+
				'</div>'+
				'<div class="col-sm-1">'+
				'<a class="btn btn-sm btn-danger action-delete-obrik" href="#" style="width:100%;padding:8px;"><i class="fa fa-times"></i> Hapus</a>'+
				'</div>'+
				'</div>'+
				'<div class="form-group row">'+
				'<label class="col-sm-2 col-form-label">Satker</label>'+
				'<div class="col-sm-10">'+
				'<input type="hidden" class="form-control" name="obrik_id[]" value="'+bcount_obrik+'">'+
				opt_satker+
				'</div>'+
				'</div>'+
				'<div class="form-group row">'+
				'<label class="col-sm-2 col-form-label">Alamat</label>'+
				'<div class="col-sm-10">'+
				'<table class="table">'+
				'<tr>'+
				'<td width="10%">Jalan</td>'+
				'<td width="1%">:</td>'+
				'<td><input type="text" class="form-control" name="jalan[]" placeholder="Nama Jalan"></td>'+
				'</tr>'+
				'<tr>'+
				'<td>Desa</td>'+
				'<td width="1%">:</td>'+
				'<td><input type="text" class="form-control" name="desa[]" placeholder="Nama Desa"></td>'+
				'</tr>'+
				'<tr>'+
				'<td>Kelurahan</td>'+
				'<td width="1%">:</td>'+
				'<td><input type="text" class="form-control" name="kelurahan[]" placeholder="Nama Kelurahan"></td>'+
				'</tr>'+
				'<tr>'+
				'<td>Kecamatan</td>'+
				'<td width="1%">:</td>'+
				'<td><input type="text" class="form-control" name="kecamatan[]" placeholder="Nama Kecamatan"></td>'+
				'</tr>'+
				'<tr>'+
				'<td>Kode Pos</td>'+
				'<td width="1%">:</td>'+
				'<td><input type="text" class="form-control" name="kode_pos[]" placeholder="Kode Pos"></td>'+
				'</tr>'+
				'<tr>'+
				'<td>Kab / Kota</td>'+
				'<td width="1%">:</td>'+
				'<td><input type="text" class="form-control" name="kab_kota[]" placeholder="Kab / Kota"></td>'+
				'</tr>'+
				'</table>'+
				'</div>'+
				'</div>'+
				'<div class="form-group row">'+
				'<label class="col-sm-2 col-form-label">Telepon</label>'+
				'<div class="col-sm-10">'+
				'<input type="text" class="form-control" name="telepon[]" value="0" placeholder="Nomor Telepon">'+
				'</div>'+
				'</div>'+
				'<div class="form-group row">'+
				'<label class="col-sm-2 col-form-label">Fax</label>'+
				'<div class="col-sm-10">'+
				'<input type="text" class="form-control" name="fax[]" value="0" placeholder="Nomor Fax">'+
				'</div>'+
				'</div>'+
				'<div class="form-group row">'+
				'<label class="col-sm-2 col-form-label">Email</label>'+
				'<div class="col-sm-10">'+
				'<input type="text" class="form-control" name="email[]" value="" placeholder="Alamat Email">'+
				'</div>'+
				'</div>'+
				'<div class="form-group row">'+
				'<label class="col-sm-2 col-form-label">Nama Kepala Satker</label>'+
				'<div class="col-sm-10">'+
				'<input type="text" class="form-control" name="nama[]" value="" placeholder="Nama Kepala Satker">'+
				'</div>'+
				'</div>'+
				'<div class="form-group row">'+
				'<label class="col-sm-2 col-form-label">NIP Kepala Satker</label>'+
				'<div class="col-sm-10">'+
				'<input type="text" class="form-control" name="nip[]" value="" placeholder="NIP Kepala Satker">'+
				'</div>'+
				'</div>'+
				'<div class="form-group row">'+
				'<label class="col-sm-2 col-form-label">KPA</label>'+
				'<div class="col-sm-10">'+
				'<input type="text" class="form-control" name="kpa[]" value="" placeholder="Nama KPA">'+
				'</div>'+
				'</div>'+
				'<div class="form-group row">'+
				'<label class="col-sm-2 col-form-label">PPK</label>'+
				'<div class="col-sm-10">'+
				'<input type="text" class="form-control" name="ppk[]" value="" placeholder="Nama PPK">'+
				'</div>'+
				'</div>'+
				'<div class="form-group row">'+
				'<label class="col-sm-2 col-form-label">PPSPM</label>'+
				'<div class="col-sm-10">'+
				'<input type="text" class="form-control" name="ppspm[]" value="" placeholder="Nama PPSPM">'+
				'</div>'+
				'</div>'+
				'<div class="form-group row">'+
				'<label class="col-sm-2 col-form-label">Bendahara</label>'+
				'<div class="col-sm-10">'+
				'<input type="text" class="form-control" name="bendahara[]" value="" placeholder="Nama Bendahara">'+
				'</div>'+
				'</div>'+
				'<div class="form-group row">'+
				'<label class="col-sm-2 col-form-label">Staf</label>'+
				'<div class="col-sm-10">'+
				'<input type="text" class="form-control" name="staf[]" value="" placeholder="Nama Staf">'+
				'</div>'+
				'</div>'+
				'<hr style="border-top: 1px dashed #c1c1c1">'+
				'<div class="form-group row">'+
				'<label class="col-sm-2 col-form-label">Lainnya</label>'+
				'<div class="col-sm-10">'+
				'<div class="table-responsive" id="form-lainnya-'+bcount_obrik+'">'+
				'<table class="table table-striped table-bordered" width="100%">'+
				'<tr class="tb-header-bg">'+
				'<td align="center" width="4%">#</td>'+
				'<td align="center">Jabatan</td>'+
				'<td align="center">NIP</td>'+
				'<td align="center">Nama</td>'+
				'<td width="3%"><a class="btn btn-sm btn-success btn-sm action-add-lainnya-'+bcount_obrik+'" href="#"><i class="fa fa-plus"></i></a></td>'+
				'</tr>'+
				'</table>'+
				'</div>'+
				'</div>'+
				'</div>'+
				'<hr style="border-top: 1px dashed #c1c1c1">'+
				'<div class="form-group row">'+
				'<label class="col-sm-2 col-form-label">Data Umum Lainnya</label>'+
				'<div class="col-sm-10">'+
				'<textarea type="text" class="form-control textarea-'+bcount_obrik+'" name="data_umum_lainnya[]" placeholder="Data Umum Lainnya"></textarea>'+
				'</div>'+
				'</div>'+
				'</td>'+
				'</tr>'+
				'</table>'
				);

tinymce.init({
	selector: '.textarea-'+bcount_obrik,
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

$('#form-obrik').find('#satker_id').attr('id','bselect1-'+bcount_obrik);
$('#bselect1-'+bcount_obrik).select2();

$('.action-add-lainnya-'+bcount_obrik).bind('click', function(e) {
	e.preventDefault();
	var bcount_lainnya = Math.floor(Math.random()*500)+1;
	$('#form-lainnya-'+bcount_obrik+' table').append("<tr><td class='countrow_lainnya'>#</td><td><input type='hidden' name='lainnya_id[]' id='lainnya_id' value='"+bcount_obrik+"'><input name='jabatan_lainnya[]' id='jabatan_lainnya' class='form-control binput1' placeholder='Jabatan' type='text' value=''></td><td><input name='nip_lainnya[]' id='nip_lainnya' class='form-control' placeholder='NIP' type='text' value=''></td><td><input name='nama_lainnya[]' id='nama_lainnya' class='form-control' placeholder='Nama' type='text' value=''></td><td><a class='btn btn-sm btn-danger action-delete-lainnya-"+bcount_obrik+"' href='#'><i class='fa fa-times'></i></a></td></tr>");
	$('#form-lainnya-'+bcount_obrik+' table tr:last').find('.binput1').attr('id','binput1-'+bcount_lainnya);
	nomorCounter_lainnya();
});	
$("#form-lainnya-"+bcount_obrik).delegate("a.action-delete-lainnya-"+bcount_obrik, "click", function(e) {
	e.preventDefault();
	var trdel = $(this).closest("tr");
	if ($('#form-lainnya-'+bcount_obrik+' table tr').length>1){
		trdel.closest("tr").remove();
		nomorCounter_lainnya();
	}
});	
function nomorCounter_lainnya(){
	$('#form-lainnya-'+bcount_obrik+' table tr td.countrow_lainnya').each(function(index) {
		var rowIndex = $(this).parent().index('#form-lainnya-'+bcount_obrik+' table tr');
		$(this).html(rowIndex);
	});
}
nomorCounter_lainnya();
});	

$("#form-obrik").delegate("a.action-delete-obrik", "click", function(e) {
	e.preventDefault();
	var trdel = $(this).closest("tr");
	if ($('#form-obrik table').length>1){
		trdel.closest("table").remove();
	}
});	

});
</script>