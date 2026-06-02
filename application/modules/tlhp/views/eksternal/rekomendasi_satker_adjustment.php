<?php 
$optStatusRekomendasi = array(
	'4' => 'Sesuai', 
	'2' => 'Belum Sesuai', 
	'0' => 'Belum Ditindaklanjuti', 
	'3' => 'Tidak Dapat Ditindaklanjuti', 
);

if ($detail->status == 0) 
{
	$status_itjen = 0;
}
else if ($detail->status == 1) 
{
	$status_itjen = 0;
}
else if ($detail->status == 2) 
{
	$status_itjen = 2;
}
else if ($detail->status == 3) 
{
	$status_itjen = 3;
}
else if ($detail->status == 4) 
{
	$status_itjen = 4;
}
else
{
	$status_itjen = 0;
}

if ($detail->status_bpk == 0) 
{
	$status_bpk = 0;
}
else if ($detail->status_bpk == 1) 
{
	$status_bpk = 0;
}
else if ($detail->status_bpk == 2) 
{
	$status_bpk = 2;
}
else if ($detail->status_bpk == 3) 
{
	$status_bpk = 3;
}
else if ($detail->status_bpk == 4) 
{
	$status_bpk = 4;
}
else
{
	$status_bpk = 0;
}
?>
<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-rekomendasi" '); ?>
<div class="modal fade" id="form_modal_rekomendasi">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header bg-info">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="col-lg-12 row">
					<!-- <div class="col-sm-12">
						<table class="table table-sm" style="font-size: 14px;">
							<tr>
								<th width="30%">Tahun</th>
								<td width="1%">:</td>
								<td><?=$detail->tahun_audit?></td>
							</tr>
							<tr>
								<th width="30%">No LHP</th>
								<td width="1%">:</td>
								<td><?=$detail->nomor_lhp?></td>
							</tr>
							<tr>
								<th width="30%">Judul LHP</th>
								<td width="1%">:</td>
								<td><?=$detail->judul_lhp?></td>
							</tr>
							<tr>
								<th width="30%">Judul Temuan</th>
								<td width="1%">:</td>
								<td><?=$detail->judul_temuan?></td>
							</tr>
							<tr>
								<th width="30%">Nilai Temuan</th>
								<td width="1%">:</td>
								<td><?=rupiah($detail->nilai_temuan)?></td>
							</tr>
							<tr>
								<th width="30%">Rekomendasi BPK</th>
								<td width="1%">:</td>
								<td><?=$detail->judul_rekomendasi?></td>
							</tr>
							<tr>
								<th width="30%">Nilai Rekomendasi BPK</th>
								<td width="1%">:</td>
								<td><?=rupiah($detail->nilai_rekomendasi)?></td>
							</tr>
							<tr>
								<th width="30%">Rekomendasi Satker</th>
								<td width="1%">:</td>
								<td><?=$detail->judul_rekomendasi_satker?></td>
							</tr>
							<tr>
								<th width="30%">Nilai Rekomendasi Satker</th>
								<td width="1%">:</td>
								<td><?=rupiah($detail->nilai_rekomendasi_satker)?></td>
							</tr>
							<tr>
								<th width="30%">Nama Eselon</th>
								<td width="1%">:</td>
								<td><?=$detail->eselon?></td>
							</tr>
							<tr>
								<th width="30%">Nama Satker</th>
								<td width="1%">:</td>
								<td><?=$detail->satker?></td>
							</tr>
						</table>
					</div> -->
					<div class="col-sm-12">
						<div class="alert alert-danger alert-dismissible">
							<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
							<h5 class="m-0" style="font-weight: 800;text-align-last: center;">Nilai Rekomendasi : Rp. <?=rupiah($detail->nilai)?></h5>
							<input type="hidden" name="nilai_rekomendasi" id="nilai_rekomendasi" value="<?=$detail->nilai * 1?>" alt="integer">
						</div>
					</div>
					<div class="col-sm-6">
						<center style="margin-bottom: 13px;">
							<hr style="border-top: 1px dashed #c1c1c1" class="mt-0 mb-2">
							<h6><i class="ion-social-usd mr-1" style="color: green;"></i> Penetapan Status <b style="color: red;">ITJEN</b></h6>
							<hr style="border-top: 1px dashed #c1c1c1" class="mt-0 mb-2">
						</center>
						<div class="form-group row">
							<label class="col-sm-5 col-form-label">Status</label>
							<div class="col-sm-7">
								<?=form_dropdown('status_itjen',$optStatusRekomendasi,set_value('status_itjen',isset($default['status_itjen']) ? $default['status_itjen'] : $status_itjen),'', "class='form-control' id='status_itjen' style='width: 100%;'")?>
							</div>
						</div>
						<div class="form-group row">
							<label class="col-sm-5 col-form-label">Nilai Sesuai</label>
							<div class="col-sm-7">
								<input type="text" alt="integer" class="form-control" name="sesuai_itjen" id="sesuai_itjen" value="<?=$detail->sesuai_itjen * 1?>" placeholder="Nilai Sesuai" required>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-5 col-form-label">Nilai Belum Sesuai</label>
							<div class="col-sm-7">
								<input type="text" alt="integer" class="form-control" name="belum_sesuai_itjen" id="belum_sesuai_itjen" value="<?=$detail->belum_sesuai_itjen * 1?>" placeholder="Nilai Belum Sesuai" required>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-5 col-form-label">Nilai Belum TL</label>
							<div class="col-sm-7">
								<input type="text" alt="integer" class="form-control" name="belum_tl_itjen" id="belum_tl_itjen" value="<?=$detail->belum_tl_itjen * 1?>" placeholder="Nilai Belum TL" required>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-5 col-form-label">Nilai Tidak Dapat TL</label>
							<div class="col-sm-7">
								<input type="text" alt="integer" class="form-control" name="tidak_dapat_tl_itjen" id="tidak_dapat_tl_itjen" value="<?=$detail->tidak_dapat_tl_itjen * 1?>" placeholder="Nilai Tidak Dapat TL" required>
							</div>
						</div>
					</div>
					<div class="col-sm-6">
						<center style="margin-bottom: 13px;">
							<hr style="border-top: 1px dashed #c1c1c1" class="mt-0 mb-2">
							<h6><i class="ion-social-usd mr-1" style="color: green;"></i> Penetapan Status <b style="color: red;">BPK</b></h6>
							<hr style="border-top: 1px dashed #c1c1c1" class="mt-0 mb-2">
						</center>
						<div class="form-group row">
							<label class="col-sm-5 col-form-label">Status</label>
							<div class="col-sm-7">
								<?=form_dropdown('status_bpk',$optStatusRekomendasi,set_value('status_bpk',isset($default['status_bpk']) ? $default['status_bpk'] : $status_bpk),'', "class='form-control' id='status_bpk' style='width: 100%;'")?>
							</div>
						</div>
						<div class="form-group row">
							<label class="col-sm-5 col-form-label">Nilai Sesuai</label>
							<div class="col-sm-7">
								<input type="text" alt="integer" class="form-control" name="sesuai_bpk" id="sesuai_bpk" value="<?=$detail->sesuai_bpk * 1?>" placeholder="Nilai Sesuai" required>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-5 col-form-label">Nilai Belum Sesuai</label>
							<div class="col-sm-7">
								<input type="text" alt="integer" class="form-control" name="belum_sesuai_bpk" id="belum_sesuai_bpk" value="<?=$detail->belum_sesuai_bpk * 1?>" placeholder="Nilai Belum Sesuai" required>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-5 col-form-label">Nilai Belum TL</label>
							<div class="col-sm-7">
								<input type="text" alt="integer" class="form-control" name="belum_tl_bpk" id="belum_tl_bpk" value="<?=$detail->belum_tl_bpk * 1?>" placeholder="Nilai Belum TL" required>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-5 col-form-label">Nilai Tidak Dapat TL</label>
							<div class="col-sm-7">
								<input type="text" alt="integer" class="form-control" name="tidak_dapat_tl_bpk" id="tidak_dapat_tl_bpk" value="<?=$detail->tidak_dapat_tl_bpk * 1?>" placeholder="Nilai Tidak Dapat TL" required>
							</div>
						</div>
					</div>
					<input type="hidden" id="rekomendasi_satker_id" class="form-control" name="id" value="<?=$id?>">
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<div class="col-lg-12">
					<div class="form-group row">
						<div class="col-lg-12">
							<button type="button" id="simpan_rekomendasi" class="btn btn-info" name="submit" value="submit" style="width: 100%;">Save Adjustment <i class="fa fa-check-circle"></i></button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php echo form_close()?>

<script type="text/javascript">
	$(document).ready(function(){
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('input[type="text"]').setMask();

		$("#form_modal_rekomendasi").modal({
			show:true,
			backdrop:'static'
		});

		$('.select2').select2({
			dropdownParent: $('#form_modal_rekomendasi') 
		});
		
		$('#simpan_rekomendasi').bind('click', function(e) {
			e.preventDefault();
			var setuju = confirm('Apakah anda yakin data sudah benar?');
			if(setuju==true)
			{
				var rekomendasi_satker_id = $('#rekomendasi_satker_id').val();
				var form = $('#form-rekomendasi')[0];
				var data = new FormData(form);
				$.ajax({
					type: "POST",
					dataType: 'json',
					enctype: 'multipart/form-data',
					url: "<?php echo site_url('/tlhp/eksternal/save_rekomendasi_satker_adjustment/') ?>",
					data: data,
					processData: false,
					contentType: false,
					cache: false,
					beforeSend: function() {
						document.getElementById("simpan_rekomendasi").disabled = true;
					},
					success: function (dt) {
						document.getElementById("simpan_rekomendasi").disabled = false;
						Toast.fire({
							icon: dt.status,
							title: dt.msg
						});
						$('#form_modal_rekomendasi').modal('hide');
						if (dt.status == "success") 
						{
							change_label(rekomendasi_satker_id, dt.show);
						}
					}
				});
			}
		});

		$("#sesuai_itjen").keyup(function(){
			var nilai_rekomendasi = $("#nilai_rekomendasi").val().replace(/\./g, "") * 1;
			var value = $("#sesuai_itjen").val().replace(/\./g, "") * 1;
			var belum_sesuai_itjen = nilai_rekomendasi - value;
			$('#belum_sesuai_itjen').val(toRp(belum_sesuai_itjen));
		});

		$("#sesuai_bpk").keyup(function(){
			var nilai_rekomendasi = $("#nilai_rekomendasi").val().replace(/\./g, "") * 1;
			var value = $("#sesuai_bpk").val().replace(/\./g, "") * 1;
			var belum_sesuai_bpk = nilai_rekomendasi - value;
			$('#belum_sesuai_bpk').val(toRp(belum_sesuai_bpk));
		});
	});
</script>