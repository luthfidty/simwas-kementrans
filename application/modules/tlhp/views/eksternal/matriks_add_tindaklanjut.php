<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/css/fileinput.css" media="all" rel="stylesheet" type="text/css"/>
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.css" media="all" rel="stylesheet" type="text/css"/>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/piexif.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/sortable.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/fileinput.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/fr.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/es.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/fas/theme.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.js" type="text/javascript"></script>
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

	.nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active {
		color: red !important;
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
$list_currency = array(
	'IDR' => 'IDR',
	'USD' => 'USD',
	'SGD' => 'SGD',
	'JPY' => 'JPY',
);
function custom_echo($x, $length)
{
	if (strlen($x) <= $length) {
		echo $x;
	} else {
		$y = substr($x, 0, $length) . '...';
		echo $y;
	}
}
?>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content ffRoboto">
			<div class="modal-header bg-info">
				<h5 class="modal-title fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body fs14">
				<div class="col-lg-12">
					<div class="card card-info card-outline card-outline-tabs">
						<div class="card-header p-0 border-bottom-0">
							<ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
								<li class="nav-item">
									<a class="nav-link" id="profil-lhp-tab" data-toggle="pill" href="#profil-lhp" role="tab" aria-controls="profil-lhp" aria-selected="false"><b>Profil LHP</b></a>
								</li>
								<?php
								if ($tindaklanjut) 
								{
									?>
									<li class="nav-item">
										<a class="nav-link" id="tl-sebelum-tab" data-toggle="pill" href="#tl-sebelum" role="tab" aria-controls="tl-sebelum" aria-selected="false"><b>TL Sebelumnya</b></a>
									</li>
									<?php
								}
								?>
								<li class="nav-item">
									<a class="nav-link active" id="tl-form-tab" data-toggle="pill" href="#tl-form" role="tab" aria-controls="tl-form" aria-selected="true"><b>Form TL</b></a>
								</li>
							</ul>
						</div>
						<div class="card-body" style="padding: 10px;">
							<div class="tab-content" id="custom-tabs-four-tabContent">
								<div class="tab-pane fade" id="profil-lhp" role="tabpanel" aria-labelledby="profil-lhp-tab">
									<table class="table table-sm">
										<tr>
											<th width="20%">Tahun</th>
											<td width="1%">:</td>
											<td><?=$header->tahun_audit?></td>
										</tr>
										<tr>
											<th width="20%">No LHP</th>
											<td width="1%">:</td>
											<td><?=$header->nomor_lhp?></td>
										</tr>
										<tr>
											<th width="20%">Judul LHP</th>
											<td width="1%">:</td>
											<td><?=$header->judul_lhp?></td>
										</tr>
										<tr>
											<th width="20%">Judul Temuan</th>
											<td width="1%">:</td>
											<td><?=$header->judul_temuan?></td>
										</tr>
										<tr>
											<th width="20%">Nilai Temuan</th>
											<td width="1%">:</td>
											<td><?=rupiah($header->nilai_temuan)?></td>
										</tr>
										<tr>
											<th width="20%">Rekomendasi BPK</th>
											<td width="1%">:</td>
											<td><?=$header->judul_rekomendasi?></td>
										</tr>
										<tr>
											<th width="20%">Nilai Rekomendasi BPK</th>
											<td width="1%">:</td>
											<td><?=rupiah($header->nilai_rekomendasi)?></td>
										</tr>
										<tr>
											<th width="20%">Rekomendasi Satker</th>
											<td width="1%">:</td>
											<td><?=$header->judul_rekomendasi_satker?></td>
										</tr>
										<tr>
											<th width="20%">Nilai Rekomendasi Satker</th>
											<td width="1%">:</td>
											<td><?=rupiah($header->nilai_rekomendasi_satker)?></td>
										</tr>
										<tr>
											<th width="20%">Nama Eselon</th>
											<td width="1%">:</td>
											<td><?=$header->eselon?></td>
										</tr>
										<tr>
											<th width="20%">Nama Satker</th>
											<td width="1%">:</td>
											<td><?=$header->satker?></td>
										</tr>
									</table>
								</div>
								<div class="tab-pane fade" id="tl-sebelum" role="tabpanel" aria-labelledby="tl-sebelum-tab">
									<table class="table table-bordered table-sm fs14 ffRoboto">
										<thead class="fw800">
											<tr>
												<td align="center" class="align-middle" rowspan="2">No.</td>
												<td align="center" class="align-middle" rowspan="2" width="40%">Tindak Lanjut</td>
												<td align="center" class="align-middle" rowspan="2">Tanggal TL</td>
												<td align="center" class="align-middle" colspan="2">(%) Progress Penyelesaian TL</td>
												<td align="center" class="align-middle" rowspan="2" width="8%">Nilai</td>
												<td align="center" class="align-middle" rowspan="2" width="40%">Lampiran</td>
											</tr>
											<tr>
												<td align="center" class="align-middle">Ditetapkan Satker</td>
												<td align="center" class="align-middle">Ditetapkan ITJEN</td>
											</tr>
										</thead>
										<tbody>
											<?php
											$no = 1;
											foreach ($tindaklanjut as $row_tindaklanjut) 
											{
												$this->db->select("*", false);
												$this->db->from("z_audit_eksternal_lampiran");
												$this->db->where("kategori", "TINDAKLANJUT");
												$this->db->where("kode", $row_tindaklanjut->id);
												$this->db->where("deleted", 0);
												$lampiran2 = $this->db->get()->result();
												?>
												<tr>
													<td align="center" width="1%"><?=$no++?>.</td>
													<td>
														<?php
														if (trim($row_tindaklanjut->deskripsi) != '') 
														{
															echo $row_tindaklanjut->deskripsi;
														}
														else
														{
															echo $row_tindaklanjut->deskripsi_usulan;
														}
														?>
													</td>
													<td align="center"><?=tanggal($row_tindaklanjut->tanggal)?></td>
													<td align="center"><?php if (($row_tindaklanjut->progress_satker * 1) > 0) { echo $row_tindaklanjut->progress_satker.'%'; } else { echo '-'; } ?></td>
													<td align="center"><?php if (($row_tindaklanjut->progress_itjen * 1) > 0) { echo $row_tindaklanjut->progress_itjen.'%'; } else { echo '-'; } ?></td>
													<td align="right"><?=rupiah2($row_tindaklanjut->nilai)?></td>
													<td>
														<?php
														if ($lampiran2) 
														{
															foreach ($lampiran2 as $row_lampiran) 
															{
																?>
																<i class="fa fa-paperclip"></i> <a href="<?=base_url().'uploads/lampiran/tlhp/'.$row_lampiran->file_pendukung?>" target="_blank" title="<?= $row_lampiran->file_pendukung ?>"><?= custom_echo($row_lampiran->file_pendukung, 150) ?></a>
																<br>
																<?php
															}
														}
														else 
														{
															echo '-';
														}
														?>
													</td>
												</tr>
												<?php
											}
											?>
										</tbody>
									</table>
								</div>
								<div class="tab-pane fade active show" id="tl-form" role="tabpanel" aria-labelledby="tl-form-tab">
									<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-tindaklanjut" '); ?>
									<div class="form-group row">
										<label class="col-sm-12 col-form-label">Rencana Aksi</label>
										<div class="col-sm-12">
											<?=form_dropdown('rencana_aksi_id',$list_rencana_aksi,set_value('rencana_aksi_id',isset($default['rencana_aksi_id']) ? $default['rencana_aksi_id'] : ''),'', "id='rencana_aksi_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
										</div>
									</div>
									<hr class="mb-0" style="border-top: 1px dashed #c1c1c1">
									<div class="form-group row">
										<label class="col-sm-12 col-form-label"><b style="color: red;">*</b> Tindak Lanjut</label>
										<div class="col-sm-12">
											<textarea type="text" class="form-control form-control-sm textarea" name="deskripsi" placeholder="Tindak Lanjut"></textarea>
										</div>
									</div>
									<hr style="border-top: 1px dashed #c1c1c1">
									<div class="form-group row">
										<label class="col-sm-3 col-form-label">Nilai Tindak Lanjut</label>
										<div class="col-sm-2">
											<?=form_dropdown('currency',$list_currency,set_value('currency',isset($default['currency']) ? $default['currency'] : ''),'', "id='currency' class='form-control form-control-sm select2' style='width: 100%;'")?>
										</div>
										<div class="col-sm-3">
											<input type="text" alt="integer" class="form-control form-control-sm" name="nilai" id="nilai" value="<?=$detail->nilai * 1?>" placeholder="Nilai Tindak Lanjut">
										</div>
									</div>
									<hr style="border-top: 1px dashed #c1c1c1">
									<div class="form-group row">
										<label class="col-sm-3 col-form-label">Tanggal Tindak Lanjut</label>
										<div class="col-sm-3">
											<div class="input-group date" id="tanggal" data-target-input="nearest">
												<input type="text" value="<?=$tanggal?>" name="tanggal" class="form-control form-control-sm datetimepicker-input" data-target="#tanggal" />
												<div class="input-group-append" data-target="#tanggal" data-toggle="datetimepicker">
													<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
												</div>
											</div>
										</div>
									</div>
									<hr style="border-top: 1px dashed #c1c1c1">
									<div class="form-group row">
										<label class="col-sm-3 col-form-label">(%) Progress Penyelesaian TL</label>
										<div class="col-sm-3">
											<div class="input-group">
												<input type="number" name="progress_satker" value="<?=$detail->progress_satker * 1?>" class="form-control form-control-sm float-right" placeholder="(%) Progress Penyelesaian TL">
												<div class="input-group-prepend">
													<span class="input-group-text">
														<i class="fa fa-percent"></i>
													</span>
												</div>
											</div>
										</div>
									</div>
									<hr style="border-top: 1px dashed #c1c1c1">
									<div class="form-group row">
										<label class="col-sm-12 col-form-label">Lampiran</label>
										<div class="col-sm-12">
											<div class="file-loading">
												<input name="files[]" id="files" data-show-upload="false" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
											</div>
										</div>
									</div>
									<div class="form-group row">
										<label class="col-sm-12 col-form-label">Keterangan Lampiran</label>
										<div class="col-sm-12">
											<textarea type="text" class="form-control form-control-sm" name="keterangan_lampiran" id="keterangan_lampiran" placeholder="Keterangan Lampiran"></textarea> 
										</div>
									</div>
									<input type="hidden" class="form-control form-control-sm" id="pengajuan" name="pengajuan" value="0">
									<input type="hidden" class="form-control form-control-sm" name="rekomendasi_satker_id" value="<?=$rekomendasi_satker_id?>">
									<?php echo form_close()?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<div class="col-lg-12">
					<div class="form-group row mb-0">
						<div class="col-lg-6">
							<button type="button" id="simpan" class="btn btn-sm btn-block btn-success" name="submit" value="submit">Simpan <i class="fa fa-check"></i></button>
						</div>
						<div class="col-lg-6">
							<button type="button" id="simpan-ajukan" class="btn btn-sm btn-block btn-warning" name="submit" value="submit">Simpan & Ajukan <i class="fa fa-arrow-right"></i></button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$("#form_modal").modal({
			show:true,
			backdrop:'static'
		});

		$('.select2').select2({
			dropdownParent: $('#form_modal') 
		});

		$('#tanggal').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_rencana_aksi').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('.textarea').summernote();

		$('input[type="text"]').setMask();

		$('#simpan').bind('click', function(e) {
			e.preventDefault();
			var setuju = confirm('Apakah anda yakin data sudah benar?');
			if(setuju==true)
			{
				var form = $('#form-tindaklanjut')[0];
				var data = new FormData(form);
				$.ajax({
					type: "POST",
					dataType: 'json',
					enctype: 'multipart/form-data',
					url: "<?php echo site_url('/tlhp/eksternal/save_tindaklanjut_modal/') ?>",
					data: data,
					processData: false,
					contentType: false,
					cache: false,
					beforeSend: function() {
						document.getElementById("simpan").disabled = true;
						document.getElementById("simpan-ajukan").disabled = true;
					},
					success: function (dt) {
						document.getElementById("simpan").disabled = false;
						document.getElementById("simpan-ajukan").disabled = false;
						Toast.fire({
							icon: dt.status,
							title: dt.msg
						});
						$('#form_modal').modal('hide');
						reloadTindakLanjut(dt.data);
					}
				});
			}
		});

		$('#simpan-ajukan').bind('click', function(e) {
			e.preventDefault();
			var setuju = confirm('Apakah anda yakin data sudah benar?');
			if(setuju==true)
			{
				$('#pengajuan').val(1);
				var form = $('#form-tindaklanjut')[0];
				var data = new FormData(form);
				$.ajax({
					type: "POST",
					dataType: 'json',
					enctype: 'multipart/form-data',
					url: "<?php echo site_url('/tlhp/eksternal/save_tindaklanjut_modal/') ?>",
					data: data,
					processData: false,
					contentType: false,
					cache: false,
					beforeSend: function() {
						document.getElementById("simpan").disabled = true;
						document.getElementById("simpan-ajukan").disabled = true;
					},
					success: function (dt) {
						document.getElementById("simpan").disabled = false;
						document.getElementById("simpan-ajukan").disabled = false;
						Toast.fire({
							icon: dt.status,
							title: dt.msg
						});
						$('#form_modal').modal('hide');
						reloadTindakLanjut(dt.data);
					}
				});
			}
		});
	});

	function reloadTindakLanjut(dt){

		var tl_id 			= dt['tl_id'];
		var tl_tanggal 		= dt['tl_tanggal'];
		var tl_deskripsi 	= dt['tl_deskripsi'];
		var tl_nilai 		= dt['tl_nilai'];

		var belum_tl_itjen 	   = dt['belum_tl_itjen'];
		var belum_sesuai_itjen = dt['belum_sesuai_itjen'];
		var belum_tl_bpk 	   = dt['belum_tl_bpk'];
		var belum_sesuai_bpk   = dt['belum_sesuai_bpk'];

		var status_itjen = dt['status_itjen'];
		var status_bpk   = dt['status_bpk'];

		var result_lampiran = dt['result_lampiran'];
		var jumlah_tl 		= '<?=COUNT($tindaklanjut) + 1?>';

		//kondisi option selected itjen
		if (status_itjen == '2') 
		{
			var selected_belum_sesuai_itjen = 'selected="selected"';
			var selected_belum_tl_itjen     = '';
		}
		else
		{
			var selected_belum_sesuai_itjen = '';
			var selected_belum_tl_itjen     = 'selected="selected"';
		}

		//kondisi option selected bpk
		if (status_bpk == '2') 
		{
			var selected_belum_sesuai_bpk = 'selected="selected"';
			var selected_belum_tl_bpk     = '';
		}
		else
		{
			var selected_belum_sesuai_bpk = '';
			var selected_belum_tl_bpk     = 'selected="selected"';
		}

		$("#tbody-<?=$rekomendasi_satker_id?>").append(
			'<tr class="dc" id="'+tl_id+'">'+
			'<td id="'+tl_id+'" align="center">'+jumlah_tl+'</td>'+
			'<td id="'+tl_id+'" align="center">'+tl_tanggal+'</td>'+
			'<td id="'+tl_id+'">'+
			tl_deskripsi+'<br><br>'+
			'<div id="result-lampiran-'+tl_id+'">'+
			result_lampiran+
			'<input type="hidden" name="tl_nilai_tidak_dapat_tl_rekomendasi_itjen" id="tl_nilai_tidak_dapat_tl_rekomendasi_itjen_'+tl_id+'" value="<?=$header->tidak_dapat_tl_itjen * 1?>" alt="integer">'+
			'</div>'+
			'<input type="hidden" name="tindaklanjut_id" value="'+tl_id+'">'+
			'<input type="hidden" id="rekomendasi_satker_id_'+tl_id+'" name="rekomendasi_satker_id" value="<?=$rekomendasi_satker_id?>">'+
			'<input type="hidden" id="jumlah_tl_'+tl_id+'" name="jumlah_tl" value="'+jumlah_tl+'">'+
			'<input type="hidden" id="switch_tl_'+tl_id+'" value="0">'+
			'<input type="hidden" id="switch_file_'+tl_id+'" value="0">'+
			'<input type="hidden" name="tl_nilai_rekomendasi" id="tl_nilai_rekomendasi_'+tl_id+'" value="<?=$header->nilai_rekomendasi_satker * 1?>" alt="integer"><input type="hidden" name="tl_nilai_sesuai_rekomendasi_itjen" id="tl_nilai_sesuai_rekomendasi_itjen_'+tl_id+'" value="<?=$header->sesuai_itjen * 1?>" alt="integer"><input type="hidden" name="tl_nilai_belum_sesuai_rekomendasi_itjen" id="tl_nilai_belum_sesuai_rekomendasi_itjen_'+tl_id+'" value="<?=$header->belum_sesuai_itjen * 1?>" alt="integer"><input type="hidden" name="tl_nilai_belum_tl_rekomendasi_itjen" id="tl_nilai_belum_tl_rekomendasi_itjen_'+tl_id+'" value="<?=$header->belum_tl_itjen * 1?><input type="hidden" name="tl_nilai_tidak_dapat_tl_rekomendasi_itjen" id="tl_nilai_tidak_dapat_tl_rekomendasi_itjen_'+tl_id+'" value="<?=$header->tidak_dapat_tl_itjen * 1?>" alt="integer"><input type="hidden" name="tl_nilai_sesuai_rekomendasi_bpk" id="tl_nilai_sesuai_rekomendasi_bpk_'+tl_id+'" value="<?=$header->sesuai_bpk * 1?>" alt="integer"><input type="hidden" name="tl_nilai_belum_sesuai_rekomendasi_bpk" id="tl_nilai_belum_sesuai_rekomendasi_bpk_'+tl_id+'" value="<?=$header->belum_sesuai_bpk * 1?>" alt="integer"><input type="hidden" name="tl_nilai_belum_tl_rekomendasi_bpk" id="tl_nilai_belum_tl_rekomendasi_bpk_'+tl_id+'" value="<?=$header->belum_tl_bpk * 1?>" alt="integer"><input type="hidden" name="tl_nilai_tidak_dapat_tl_rekomendasi_bpk" id="tl_nilai_tidak_dapat_tl_rekomendasi_bpk_'+tl_id+'" value="<?=$header->tidak_dapat_tl_bpk * 1?>" alt="integer">'+
			'</td>'+
			'<td id="'+tl_id+'" align="right">'+toRp(tl_nilai)+'</td>'+
			'<td id="'+tl_id+'" align="right">'+
			'<input type="text" name="tl_sesuai_itjen" id="tl_sesuai_itjen_'+tl_id+'" value="0" alt="integer" disabled>'+
			'</td>'+
			'<td id="'+tl_id+'" align="right">'+
			'<input type="text" name="tl_belum_sesuai_itjen" id="tl_belum_sesuai_itjen_'+tl_id+'" value="'+belum_sesuai_itjen+'" alt="integer" disabled>'+
			'</td>'+
			'<td id="'+tl_id+'" align="right">'+
			'<input type="text" name="tl_belum_tl_itjen" id="tl_belum_tl_itjen_'+tl_id+'" value="'+belum_tl_itjen+'" alt="integer" disabled>'+
			'</td>'+
			'<td id="'+tl_id+'" align="right">'+
			'<input type="text" name="tl_tidak_dapat_tl_itjen" id="tl_tidak_dapat_tl_itjen_'+tl_id+'" value="0" alt="integer" disabled>'+
			'</td>'+
			'<td id="'+tl_id+'" align="center">'+
			'<div class="control-group">'+
			'<div class="controls">'+
			'<select name="status_tl_itjen" id="tl_status_itjen_'+tl_id+'" style="width: 100%;padding: 2px;" disabled>'+
			'<option value="4">Sesuai</option>'+
			'<option value="2" '+selected_belum_sesuai_itjen+'>Belum Sesuai</option>'+
			'<option value="0" '+selected_belum_tl_itjen+'>Belum Ditindaklanjuti</option>'+
			'<option value="3">Tidak Dapat Ditindaklanjuti</option>'+
			'</select>'+
			'</div>'+
			'</div>'+																	
			'</td>'+
			'<td id="'+tl_id+'">'+
			'<textarea name="tl_catatan_itjen" id="tl_catatan_itjen_'+tl_id+'" placeholder="Catatan ITJEN" style="width: 100%;" disabled></textarea>'+
			'</td>'+
			'<td id="'+tl_id+'" align="right">'+
			'<input type="text" name="tl_sesuai_bpk" id="tl_sesuai_bpk_'+tl_id+'" value="0" alt="integer" disabled>'+
			'</td>'+
			'<td id="'+tl_id+'" align="right">'+
			'<input type="text" name="tl_belum_sesuai_bpk" id="tl_belum_sesuai_bpk_'+tl_id+'" value="'+belum_sesuai_bpk+'" alt="integer" disabled>'+
			'</td>'+
			'<td id="'+tl_id+'" align="right">'+
			'<input type="text" name="tl_belum_tl_bpk" id="tl_belum_tl_bpk_'+tl_id+'" value="'+belum_tl_bpk+'" alt="integer" disabled>'+
			'</td>'+
			'<td id="'+tl_id+'" align="right">'+
			'<input type="text" name="tl_tidak_dapat_tl_bpk" id="tl_tidak_dapat_tl_bpk_'+tl_id+'" value="0" alt="integer" disabled>'+
			'</td>'+
			'<td id="'+tl_id+'" align="center">'+
			'<div class="control-group">'+
			'<div class="controls">'+
			'<select name="status_tl_bpk" id="tl_status_bpk_'+tl_id+'" style="width: 100%;padding: 2px;" disabled>'+
			'<option value="4">Sesuai</option>'+
			'<option value="2" '+selected_belum_sesuai_bpk+'>Belum Sesuai</option>'+
			'<option value="0" '+selected_belum_tl_bpk+'>Belum Ditindaklanjuti</option>'+
			'<option value="3">Tidak Dapat Ditindaklanjuti</option>'+
			'</select>'+
			'</div>'+
			'</div>'+																	
			'</td>'+
			'<td id="'+tl_id+'">'+
			'<textarea name="tl_catatan_bpk" id="tl_catatan_bpk_'+tl_id+'" placeholder="Catatan BPK" style="width: 100%;" disabled></textarea>'+
			'</td>'+
			'</tr>'+
			'');
$('input[type="text"]').setMask();
$("#myTable2 .dc").contextMenu({
	menuSelector: "#contextMenuTL",
	menuSelected: function (invokedOn, selectedMenu) {
		var menu_id = $(selectedMenu).attr('id');
		var tl_id = $(invokedOn).attr('id');
		var rekomendasi_satker_id = $('#rekomendasi_satker_id_'+tl_id).val();
		var switch_tl_value = $('#switch_tl_'+tl_id).val();
		if (menu_id == 1 || menu_id == 2) 
		{
			manageAdjustment(tl_id);
		}
		else if (menu_id == 3) 
		{
			var setuju = confirm('Anda yakin data sudah benar?');
			if(setuju==true)
			{
				saveAdjustmentTindakLanjut(tl_id, rekomendasi_satker_id);
			}
		}
		else if (menu_id == 4 || menu_id == 5) 
		{
			manageFileTindakLanjut(tl_id);
		}
		else if (menu_id == 6) 
		{				
			addFileTindakLanjut(tl_id);
		}
	}
});
}
</script>