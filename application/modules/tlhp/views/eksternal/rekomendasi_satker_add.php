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

	.select2-container--default .select2-selection--multiple .select2-selection__choice {
		background-color: #dc3545;
		border: 1px solid #9e0413;
		border-radius: 4px;
		cursor: default;
		float: left;
		margin-right: 5px;
		margin-top: 5px;
		padding: 0 5px;
	}

	.select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
		color: #ffc822;
		cursor: pointer;
		display: inline-block;
		font-weight: bold;
		margin-right: 2px;
	}
</style>
<?php 
$list_status_tgr = array(
	'0' => 'Pilih Status',
	'1' => 'TGR',
	'2' => 'Non TGR',
);
?>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card card-widget collapsed-card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-bookmark"></i> Detail LHP Eksternal</h3>
						<div class="card-tools">
							<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-plus"></i>
							</button>
							<button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i>
							</button>
						</div>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-sm-12">
								<table class="table table-striped table-sm">
									<tr>
										<th width="25%">Tahun</th>
										<td width="1%">:</td>
										<td><?=$header->tahun_audit?></td>
									</tr>
									<tr>
										<th width="25%">No LHP</th>
										<td width="1%">:</td>
										<td><?=$header->nomor_lhp?></td>
									</tr>
									<tr>
										<th width="25%">Judul LHP</th>
										<td width="1%">:</td>
										<td><?=$header->judul_lhp?></td>
									</tr>
									<tr>
										<th width="25%">Judul Temuan</th>
										<td width="1%">:</td>
										<td><?=$header->judul_temuan?></td>
									</tr>
									<tr>
										<th width="25%">Nilai Temuan</th>
										<td width="1%">:</td>
										<td><?=rupiah($header->nilai_temuan)?></td>
									</tr>
									<tr>
										<th width="25%">Rekomendasi BPK</th>
										<td width="1%">:</td>
										<td><?=$header->judul_rekomendasi?></td>
									</tr>
									<tr>
										<th width="25%">Nilai Rekomendasi BPK</th>
										<td width="1%">:</td>
										<td><?=rupiah($header->nilai_rekomendasi)?></td>
									</tr>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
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
							<label class="col-sm-3 col-form-label"><b style="color: red;">*</b> No Rekomendasi</label>
							<div class="col-sm-2">
								<input type="number" class="form-control" name="nomor" id="nomor" value="<?=$detail->nomor?>" placeholder="Nomor rekomendasi">
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Satuan Kerja Eselon I</label>
							<div class="col-sm-6">
								<?php
								if ($detail) 
								{
									?>
									<?=form_dropdown('esselon_id',$list_eselon,set_value('esselon_id',isset($default['esselon_id']) ? $default['esselon_id'] : $detail->esselon_id),'', "id='esselon_id' class='form-control select2' style='width: 100%;' required")?>
									<?php
								}
								else
								{
									?>
									<?=form_dropdown('esselon_id',$list_eselon,set_value('esselon_id',isset($default['esselon_id']) ? $default['esselon_id'] : $esselon_id),'', "id='esselon_id' class='form-control select2' style='width: 100%;' required")?>
									<?php
								}
								?>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Satuan Kerja Obrik</label>
							<div class="col-sm-6">
								<?=form_dropdown('satker_id',$list_satker,set_value('satker_id',isset($default['satker_id']) ? $default['satker_id'] : $detail->satker_id),'', "id='satker_id' class='form-control select2' style='width: 100%;' required")?>
							</div>
							<div class="col-sm-1" style="align-self: center;">
								<img id="satker_id_loading" src="<?php echo base_url(); ?>loading.gif" style="display: none;">
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row mb-0">
							<div class="col-lg-12">
								<div class="card card-danger card-outline card-outline-tabs">
									<div class="card-header p-0 border-bottom-0">
										<ul class="nav nav-tabs" id="textArea" role="tablist">
											<li class="nav-item">
												<a class="nav-link active" id="kondisi-tab" data-toggle="pill" href="#kondisi" role="tab" aria-controls="kondisi" aria-selected="true" style="font-weight: 800;">Kondisi</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" id="kriteria-tab" data-toggle="pill" href="#kriteria" role="tab" aria-controls="kriteria" aria-selected="false" style="font-weight: 800;">Kriteria</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" id="sebab-tab" data-toggle="pill" href="#sebab" role="tab" aria-controls="sebab" aria-selected="false" style="font-weight: 800;">Sebab</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" id="akibat-tab" data-toggle="pill" href="#akibat" role="tab" aria-controls="akibat" aria-selected="false" style="font-weight: 800;">Akibat</a>
											</li>
										</ul>
									</div>
									<div class="card-body">
										<div class="tab-content" id="textAreaContent">
											<div class="tab-pane fade show active" id="kondisi" role="tabpanel" aria-labelledby="kondisi-tab">
												<textarea type="text" class="form-control textarea" name="kondisi" placeholder="Kondisi">
													<?= isset($detail->kondisi) ? $detail->kondisi : $header->kondisi ?>
												</textarea>
											</div>
											<div class="tab-pane fade" id="kriteria" role="tabpanel" aria-labelledby="kriteria-tab">
												<textarea type="text" class="form-control textarea" name="kriteria" placeholder="Kriteria">
													<?= isset($detail->kriteria) ? $detail->kriteria : $header->kriteria ?>
												</textarea>
											</div>
											<div class="tab-pane fade" id="sebab" role="tabpanel" aria-labelledby="sebab-tab">
												<textarea type="text" class="form-control textarea" name="sebab" placeholder="Sebab">
													<?= isset($detail->sebab) ? $detail->sebab : $header->sebab ?>
												</textarea>
											</div>
											<div class="tab-pane fade" id="akibat" role="tabpanel" aria-labelledby="akibat-tab">
												<textarea type="text" class="form-control textarea" name="akibat" placeholder="Akibat">
													<?= isset($detail->akibat) ? $detail->akibat : $header->akibat ?>
												</textarea>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group row">
							<label class="col-sm-12 col-form-label"><b style="color: red;">*</b> Rekomendasi</label>
							<div class="col-sm-12">
								<textarea type="text" class="form-control textarea" name="deskripsi" placeholder="Deskripsi Rekomendasi">
									<?=$judul_rekomendasi?>
								</textarea>
							</div>
						</div>
						<div class="form-group row">
							<div class="col-sm-8 row">
								<label class="col-sm-12 col-form-label"><b style="color: red;">*</b> Rencana Aksi TTD Menteri</label>
								<div class="col-sm-12">
									<input type="hidden" name="renaksi_id" value="<?=$detail_renaksi->id?>">
									<textarea type="text" class="form-control textarea" name="renaksi_uraian" placeholder="Uraian rencana aksi">
										<?=$detail_renaksi->uraian?>
									</textarea>
								</div>
							</div>
							<div class="col-sm-4">
								<div class="form-group mb-0 row">
									<label class="col-sm-12 col-form-label"><b style="color: red;">*</b> Batas Akhir Rencana Aksi</label>
									<div class="col-sm-12">
										<div class="input-group date" id="renaksi_tanggal" data-target-input="nearest">
											<input type="text" value="<?=$detail_renaksi->tanggal?>" name="renaksi_tanggal" class="form-control datetimepicker-input" data-target="#renaksi_tanggal" placeholder="Tanggal batas akhir rencana aksi"/>
											<div class="input-group-append" data-target="#renaksi_tanggal" data-toggle="datetimepicker">
												<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
											</div>
										</div>
									</div>
								</div>
								<div class="form-group mb-0 row">
									<label class="col-sm-12 col-form-label">Nama PIC</label>
									<div class="col-sm-12">
										<input type="text" class="form-control" name="renaksi_pic_nama" id="renaksi_pic_nama" value="<?=$detail_renaksi->pic_nama?>" placeholder="Nama PIC rencana aksi">
									</div>
								</div>
								<div class="form-group mb-0 row">
									<label class="col-sm-12 col-form-label">Jabatan PIC</label>
									<div class="col-sm-12">
										<input type="text" class="form-control" name="renaksi_pic_jabatan" id="renaksi_pic_jabatan" value="<?=$detail_renaksi->pic_jabatan?>" placeholder="Jabatan PIC rencana aksi">
									</div>
								</div>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Penanggung Jawab / Pimpinan</label>
							<div class="col-sm-6">
								<input type="text" class="form-control" name="pic" id="pic" value="<?=$detail->pic?>" placeholder="Penanggung Jawab / Pimpinan">
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Batas Akhir</label>
							<div class="col-sm-3">
								<div class="input-group date" id="tanggal_target" data-target-input="nearest">
									<input type="text" value="<?=$tanggal_target?>" name="tanggal_target" class="form-control datetimepicker-input" data-target="#tanggal_target" required/>
									<div class="input-group-append" data-target="#tanggal_target" data-toggle="datetimepicker">
										<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
									</div>
								</div>
							</div>
						</div>
						<!-- <hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Status TGR</label>
							<div class="col-sm-3">
								<?=form_dropdown('status_tgr',$list_status_tgr,set_value('status_tgr',isset($default['status_tgr']) ? $default['status_tgr'] : $detail->status_tgr),'', "id='status_tgr' class='form-control select2' onchange='GetTgrTextValue(this)' style='width: 100%;'")?>

							</div>
						</div> -->
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Nilai Rekomendasi</label>
							<div class="col-sm-3">
								<input type="text" alt="integer" class="form-control" name="nilai" id="nilai" value="<?=$detail->nilai * 1?>" placeholder="Nilai Rekomendasi">
							</div>
							<div class="col-sm-6">
								<div class="info-selisih-rekomendasi"></div>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Nilai TGR</label>
							<div class="col-sm-3">
								<input type="text" alt="integer" class="form-control" name="nilai_tgr" id="nilai_tgr" value="<?=$detail->nilai_tgr * 1?>" placeholder="Nilai TGR">
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Nilai Non TGR / Setor / Pengembalian</label>
							<div class="col-sm-3">
								<input type="text" alt="integer" class="form-control" name="nilai_nontgr" id="nilai_nontgr" value="<?=$detail->nilai_nontgr * 1?>" placeholder="Nilai Non TGR / Setor / Pengembalian">
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<div class="col-sm-6">
								<button type="button" id="back" class="btn btn-default" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-arrow-left"></i> Kembali</button>
							</div>
							<div class="col-sm-6">
								<input type="hidden" class="form-control" name="id" value="<?=$detail->id?>">
								<input type="hidden" class="form-control" name="eksternal_id" value="<?=$eksternal_id?>">
								<input type="hidden" class="form-control" name="temuan_id" value="<?=$temuan_id?>">
								<input type="hidden" class="form-control" name="rekomendasi_id" value="<?=$rekomendasi_id?>">
								<input type="hidden" class="form-control" name="filter_eselon" value="<?=$esselon_id?>">
								<input type="hidden" class="form-control" id="nilai_rekomendasi_bpk" value="<?=$header->nilai_rekomendasi * 1?>">
								<input type="hidden" class="form-control" id="nilai_rekomendasi" value="<?=$nilai_rekomendasi_total * 1?>">
								<?php
								if ($detail->id) 
								{
									?>
									<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-block bg-gradient-navy" name="submit" value="submit" style="width: 100%;" id="ubah"><i class="fa fa-pencil-alt"></i> Ubah</button>
									<?php
								}
								else
								{
									?>
									<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-block bg-gradient-navy" name="submit" value="submit" style="width: 100%;" id="simpan"><i class="fa fa-check"></i> Simpan</button>
									<?php
								}
								?>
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
	function GetTgrTextValue(value) {
		var selectedText = value.options[value.selectedIndex].innerHTML;
		var selectedValue = value.value;
		if (selectedValue == 1) 
		{
			$("#nilai_tgr").prop('disabled',false);
		}
		else
		{
			$("#nilai_tgr").prop('disabled',true);
		}
	}

	function toRp(angka){
		var rev     = parseInt(angka, 10).toString().split('').reverse().join('');
		var rev2    = '';
		for(var i = 0; i < rev.length; i++){
			rev2  += rev[i];
			if((i + 1) % 3 === 0 && i !== (rev.length - 1)){
				rev2 += '.';
			}
		}
		return rev2.split('').reverse().join('');
	}

	$(document).ready(function () {
		bsCustomFileInput.init();
		$('#tanggal_target').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#renaksi_tanggal').datetimepicker({
			format: 'Y-MM-DD'
		});
		
		$('.select2').select2();	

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
		// $('.textarea').summernote();

		$('input[type="text"]').setMask();

		$('#esselon_id').on('change', function() {
			var esselon_id = $(this).val();
			var html = '<option value="0">Pilih Sub Tipe Pengawasan</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/tlhp/eksternal/get_satker')?>",
				dataType: "json",
				data: {esselon_id: esselon_id},
				beforeSend: function() {
					$("#satker_id_loading").show();
				},
				success: function(json){		
					$.each(json, function(i, value) {
						html +='<option value="'+value.id+'">'+value.nama+'</option>';
					});
					$('#satker_id').html(html);
				},
				complete: function(){
					$("#satker_id_loading").hide(); 
				}
			});
		});

		$("#nilai").keyup(function(){
			var value                 = $("#nilai").val().replace(/\./g, "") * 1;
			var nilai_rekomendasi     = $("#nilai_rekomendasi").val() * 1;
			var nilai_rekomendasi_bpk = $("#nilai_rekomendasi_bpk").val() * 1;
			var total_rekomendasi     = value + nilai_rekomendasi;
			var selisih_rekomendasi   = nilai_rekomendasi_bpk - total_rekomendasi;
			if (total_rekomendasi > nilai_rekomendasi_bpk) 
			{
				$(".info-selisih-rekomendasi").html('<div class="alert alert-danger alert-dismissible" style="font-size: 14px;padding: 10px;margin: 0px;"><h6><i class="icon fas fa-ban"></i> <b>Information!</b></h6><i>Nilai rekomendasi atas jumlah keseluruhan rekomendasi sudah melebihi nilai rekomendasi BPK dengan selisih Rp. '+toRp(selisih_rekomendasi)+'</i></div>');
				<?php
				if ($detail->id) 
				{
					?>
					document.getElementById("ubah").disabled = true;
					<?php
				}
				else
				{
					?>
					document.getElementById("simpan").disabled = true;
					<?php
				}
				?>
			}
			else
			{
				$(".info-selisih-rekomendasi").html('');
				<?php
				if ($detail->id) 
				{
					?>
					document.getElementById("ubah").disabled = false;
					<?php
				}
				else
				{
					?>
					document.getElementById("simpan").disabled = false;
					<?php
				}
				?>
			}
		});

		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>tlhp/eksternal/rekomendasi_satker/<?=base64_encode($eksternal_id)?>/<?=base64_encode($temuan_id)?>/<?=base64_encode($rekomendasi_id)?>/<?=base64_encode($esselon_id)?>");
		});	

	});
</script>