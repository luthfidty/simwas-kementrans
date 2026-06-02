<style type="text/css">
	dl,
	ol,
	ul {
		padding: 0px 0px 0px 15px;
		margin-top: 0;
		margin-bottom: 0rem;
	}

	p {
		margin-top: 0;
		margin-bottom: 0rem;
	}
</style>
<section class="content">
	<div class="container-fluid fs14 ffRoboto">
		<div class="row">
			<div class="col-sm-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-filter"></i> Filter <?=$toolbar_title?></h3>
					</div>
					<div class="card-body">
						<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
						<div class="row">
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tahun Audit</label>
									<?=form_dropdown('tahun_audit',$list_tahun,set_value('tahun_audit',isset($default['tahun_audit']) ? $default['tahun_audit'] : $tahun_audit),'', "id='tahun_audit' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Judul LHP</label>
									<?=form_dropdown('eksternal_id',$list_lhp,set_value('eksternal_id',isset($default['eksternal_id']) ? $default['eksternal_id'] : $eksternal_id),'', "id='eksternal_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Mitra Kerja</label>
									<?=form_dropdown('inspektorat_id',$list_inspektorat,set_value('inspektorat_id',isset($default['inspektorat_id']) ? $default['inspektorat_id'] : $inspektorat_id),'', "id='inspektorat_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Unit Kerja</label>
									<?=form_dropdown('eselon_id',$list_eselon,set_value('eselon_id',isset($default['eselon_id']) ? $default['eselon_id'] : $eselon_id),'', "id='eselon_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Satuan Kerja</label>
									<?=form_dropdown('satker_id',$list_satker,set_value('satker_id',isset($default['satker_id']) ? $default['satker_id'] : $satker_id),'', "id='satker_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Status Tindak Lanjut</label>
									<?=form_dropdown('status_tl',$list_status_tl,set_value('status_tl',isset($default['status_tl']) ? $default['status_tl'] : $status_tl),'', "id='status_tl' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Status Rekomendasi ITJEN</label>
									<?=form_dropdown('status_itjen',$list_status,set_value('status_itjen',isset($default['status_itjen']) ? $default['status_itjen'] : $status_itjen),'', "id='status_itjen' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Status Rekomendasi BPK</label>
									<?=form_dropdown('status_bpk',$list_status,set_value('status_bpk',isset($default['status_bpk']) ? $default['status_bpk'] : $status_bpk),'', "id='status_bpk' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Periode Tindak Lanjut</label>
									<div class="input-group date" id="tanggal_awal" data-target-input="nearest">
										<input type="text" name="tanggal_awal" value="<?=$tanggal_awal?>" class="form-control form-control-sm tanggal_tindaklanjut datetimepicker-input" data-target="#tanggal_awal"/>
										<div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>&nbsp;</label>
									<div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
										<input type="text" name="tanggal_akhir" value="<?=$tanggal_akhir?>" class="form-control form-control-sm tanggal_tindaklanjut datetimepicker-input" data-target="#tanggal_akhir"/>
										<div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-12">
								<!-- <label>&nbsp;</label> -->
								<button class="btn btn-sm btn-default" type="submit" value="cari" name="cari" style="width: 100%;">Cari <i class="fa fa-search"></i></button>
							</div>
						</div>
						<?php echo form_close()?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<section class="content">
	<div class="container-fluid fs14 ffRoboto">
		<div class="row">
			<div class="col-sm-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-file-o"></i> <?=$toolbar_title?></h3>
						<?php
						if ($header) {
							?>
							<div class="card-tools">
								<button type="button" class="btn btn-sm btn-danger download-arsip" title="Export Excel"><i class="fa fa-file-excel-o"></i> Export Excel</button>
							</div>
							<?php
						}
						?>
					</div>
					<div class="card-body" style="overflow: auto;">
						<table class="table table-sm table-bordered" style="width: 150%;">
							<thead>
								<tr>
									<td align="center" width="1%">No</td>
									<td align="center" width="1%">Tahun</td>
									<td align="center" width="5%">Judul LHP</td>
									<td align="center" width="10%">Judul Temuan</td>
									<td align="center" width="10%">Rekomendasi Satker</td>
									<td align="center" width="5%">Nilai Rekomendasi</td>
									<td align="center" width="20%">Uraian Tindak Lanjut</td>
									<td align="center" width="5%">Nilai Tindak Lanjut</td>
									<td align="center" width="5%">Status Tindak Lanjut</td>
									<td align="center" width="10%">Jumlah Tindak Lanjut</td>
								</tr>
							</thead>
							<tbody>
								<?php
								$no = 1;
								foreach ($header as $row) {
									$tindaklanjut = $this->audit_eksternal_model->get_tl_matriks_bpk($tahun_audit, $eksternal_id, $row->id_rekomendasi, $inspektorat_id, $eselon_id, $satker_id, $status_tl, $status_itjen, $status_bpk, $tanggal_awal, $tanggal_akhir);
									?>
									<tr>
										<td align="center"><?=$no++?>.</td>
										<td><?=$row->tahun_audit?></td>
										<td><?=$row->judul_lhp?></td>
										<td><?=$row->judul_temuan?></td>
										<td><?=$row->uraian_rekomendasi?></td>
										<td align="right"><?=rupiah2($row->nilai_rekomendasi)?></td>
										<td>
											<?php
											if ($tindaklanjut) {
												$tl_satker_id = '';
												foreach ($tindaklanjut as $row_tl) {
													if ($tl_satker_id != $row_tl->satker_id) {
														echo '<b style="font-family:system-ui;">'.$row_tl->satker_nama.'</b><br>';
													}
													
													echo '<b style="font-family:system-ui;">'.tanggal2($row_tl->tanggal).'</b><br>';
													echo $row_tl->deskripsi.'<br>';

													$tl_satker_id = $row_tl->satker_id;
												}
											}
											?>
										</td>
										<td></td>
										<td></td>
										<td></td>
									</tr>
									<?php
								}
								?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<script type="text/javascript">
	$(document).ready(function () {
		$('.select2').select2();

		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('.download-excel').on('click', function() {
			var url = '<?=site_url()?>tlhp/eksternal/matriks_bpk_excel/<?=base64_encode($tahun_audit)?>/<?=base64_encode($eksternal_id)?>/<?=base64_encode($inspektorat_id)?>/<?=base64_encode($eselon_id)?>/<?=base64_encode($satker_id)?>/<?=base64_encode($status_tl)?>/<?=base64_encode($status_itjen)?>/<?=base64_encode($status_bpk)?>/<?=base64_encode($tanggal_awal)?>/<?=base64_encode($tanggal_akhir)?>'
			window.open(url, '_blank').focus();
		});

		$('#eselon_id').on('change', function() {
			var esselon_id = $(this).val();
			var html = '<option value="ALL">Pilih Semua</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/tlhp/eksternal/get_satker')?>",
				dataType: "json",
				data: {esselon_id: esselon_id},
				success: function(json){
					$.each(json, function(i, value) {
						html +='<option value="'+value.id+'">'+value.nama+'</option>';
					});
					$('#satker_id').html(html);
				},
			});
		});
	});
</script>