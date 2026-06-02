<style type="text/css">
	.dnone {
		display: none;
	}
	.bg-aliceblue {
		background: aliceblue;
	}
	dl, ol, ul {
		margin-top: 0;
		margin-bottom: 0;
		padding-left: 30px;
	}
	p {
		margin-top: 0;
		margin-bottom: 0;
	}
	.cpointer {
		cursor: pointer;
	}
</style>
<section class="content fs14 ffRoboto">
	<div class="container-fluid">
		<div class="card card-primary card-outline card-outline-tabs">
			<div class="card-header p-0 border-bottom-0">
				<ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
					<li class="nav-item">
						<a class="nav-link active" id="lhp-tab" data-toggle="pill" href="#lhp" role="tab" aria-controls="lhp" aria-selected="true">Per LHP</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" id="unit-kerja-tab" data-toggle="pill" href="#unit-kerja" role="tab" aria-controls="unit-kerja" aria-selected="false">Per LHP & Unit Kerja</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" id="rekomendasi-tab" data-toggle="pill" href="#rekomendasi" role="tab" aria-controls="rekomendasi" aria-selected="false">Per Rekomendasi</a>
					</li>
				</ul>
			</div>
			<div class="card-body">
				<div class="tab-content" id="custom-tabs-four-tabContent">
					<div class="tab-pane fade show active" id="lhp" role="tabpanel" aria-labelledby="lhp-tab">
						<?php echo form_open($this->uri->uri_string(), 'id="form-3" class="form-horizontal form-validation" '); ?>
						<div class="row">
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tahun</label>
									<?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($default['tahun']) ? $default['tahun'] : $tahun),'', "id='tahun_3' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>LHP</label>
									<?=form_dropdown('eksternal_id',$list_lhp,set_value('eksternal_id',isset($default['eksternal_id']) ? $default['eksternal_id'] : $eksternal_id),'', "id='eksternal_id_3' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Unit Kerja</label>
									<?=form_dropdown('eselon_id',$list_eselon,set_value('eselon_id',isset($default['eselon_id']) ? $default['eselon_id'] : $eselon_id),'', "id='eselon_id_3' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Status Rekomendasi ITJEN</label>
									<?=form_dropdown('status',$list_status,set_value('status',isset($default['status']) ? $default['status'] : $status),'', "id='status_3' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Status Rekomendasi BPK</label>
									<?=form_dropdown('status_bpk',$list_status,set_value('status_bpk',isset($default['status_bpk']) ? $default['status_bpk'] : $status_bpk),'', "id='status_bpk_3' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<label>&nbsp;</label>
								<!-- <input type="hidden" name="status" value="ALL">
								<input type="hidden" name="status_bpk" value="ALL"> -->
								<button class="btn btn-sm btn-block btn-default cari" type="submit" value="cari" name="cari"><img id="loading-form-3" class="dnone" src="<?php echo base_url(); ?>loading.gif"> Cari <i class="fa fa-search"></i></button>
							</div>
						</div>
						<?php echo form_close()?>
						<div id="space-3"></div>
					</div>
					<div class="tab-pane fade" id="unit-kerja" role="tabpanel" aria-labelledby="unit-kerja-tab">
						<?php echo form_open($this->uri->uri_string(), 'id="form-2" class="form-horizontal form-validation" '); ?>
						<div class="row">
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tahun</label>
									<?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($default['tahun']) ? $default['tahun'] : $tahun),'', "id='tahun_2' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>LHP</label>
									<?=form_dropdown('eksternal_id',$list_lhp,set_value('eksternal_id',isset($default['eksternal_id']) ? $default['eksternal_id'] : $eksternal_id),'', "id='eksternal_id_2' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Unit Kerja</label>
									<?=form_dropdown('eselon_id',$list_eselon,set_value('eselon_id',isset($default['eselon_id']) ? $default['eselon_id'] : $eselon_id),'', "id='eselon_id_2' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Status Rekomendasi ITJEN</label>
									<?=form_dropdown('status',$list_status,set_value('status',isset($default['status']) ? $default['status'] : $status),'', "id='status_2' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Status Rekomendasi BPK</label>
									<?=form_dropdown('status_bpk',$list_status,set_value('status_bpk',isset($default['status_bpk']) ? $default['status_bpk'] : $status_bpk),'', "id='status_bpk_2' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<label>&nbsp;</label>
								<!-- <input type="hidden" name="status" value="ALL">
									<input type="hidden" name="status_bpk" value="ALL"> -->
									<button class="btn btn-sm btn-block btn-default cari" type="submit" value="cari" name="cari"><img id="loading-form-2" class="dnone" src="<?php echo base_url(); ?>loading.gif"> Cari <i class="fa fa-search"></i></button>
								</div>
							</div>
							<?php echo form_close()?>
							<div id="space-2"></div>
						</div>
						<div class="tab-pane fade" id="rekomendasi" role="tabpanel" aria-labelledby="rekomendasi-tab">
							<?php echo form_open($this->uri->uri_string(), 'id="form-1" class="form-horizontal form-validation" '); ?>
							<div class="row">
								<div class="col-sm-2">
									<div class="form-group">
										<label>Tahun</label>
										<?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($default['tahun']) ? $default['tahun'] : $tahun),'', "id='tahun_1' class='form-control form-control-sm select2' style='width: 100%;'")?>
									</div>
								</div>
								<div class="col-sm-2">
									<div class="form-group">
										<label>LHP</label>
										<?=form_dropdown('eksternal_id',$list_lhp,set_value('eksternal_id',isset($default['eksternal_id']) ? $default['eksternal_id'] : $eksternal_id),'', "id='eksternal_id_1' class='form-control form-control-sm select2' style='width: 100%;'")?>
									</div>
								</div>
								<div class="col-sm-2">
									<div class="form-group">
										<label>Unit Kerja</label>
										<?=form_dropdown('eselon_id',$list_eselon,set_value('eselon_id',isset($default['eselon_id']) ? $default['eselon_id'] : $eselon_id),'', "id='eselon_id_1' class='form-control form-control-sm select2' style='width: 100%;'")?>
									</div>
								</div>
								<div class="col-sm-2">
									<div class="form-group">
										<label>Status Rekomendasi ITJEN</label>
										<?=form_dropdown('status',$list_status,set_value('status',isset($default['status']) ? $default['status'] : $status),'', "id='status_1' class='form-control form-control-sm select2' style='width: 100%;'")?>
									</div>
								</div>
								<div class="col-sm-2">
									<div class="form-group">
										<label>Status Rekomendasi BPK</label>
										<?=form_dropdown('status_bpk',$list_status,set_value('status_bpk',isset($default['status_bpk']) ? $default['status_bpk'] : $status_bpk),'', "id='status_bpk_1' class='form-control form-control-sm select2' style='width: 100%;'")?>
									</div>
								</div>
								<div class="col-sm-2">
									<label>&nbsp;</label>
									<button class="btn btn-sm btn-block btn-default cari" type="submit" value="cari" name="cari"><img id="loading-form-1" class="dnone" src="<?php echo base_url(); ?>loading.gif"> Cari <i class="fa fa-search"></i></button>
								</div>
							</div>
							<?php echo form_close()?>
							<div id="space-1"></div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<div id="activator"></div>
	<script type="text/javascript">
		function loadFormSubmit(div) {
			$("#form-"+div).on("submit", function(e) {
				load(div);
				e.preventDefault();
			});
		}

		function load(div) {
			var dataString = $("#form-"+div).serialize();

			if (div == 1) {
				var url = '<?php echo site_url('/tlhp/report_eksternal/laporan_penyelesaian_tl_rekomendasi')?>';
			} else if (div == 2) {
				var url = '<?php echo site_url('/tlhp/report_eksternal/laporan_penyelesaian_tl_unit_kerja')?>';
			} else {
				var url = '<?php echo site_url('/tlhp/report_eksternal/laporan_penyelesaian_tl_lhp')?>';
			}

			$.ajax({
				type: "POST",
				url: url,
				data: dataString,
				dataType: 'html',
				beforeSend: function() {
					$("#loading-form-"+div).show();
				},
				success: function (dt) {
					$("#space-"+div).html(dt);
					$("#loading-form-"+div).hide();
				}
			});
		}

		$(document).ready(function () {
			loadFormSubmit(3, '<?=$tahun?>', '<?=$eksternal_id?>', '<?=$eselon_id?>', '<?=$status?>', '<?=$status_bpk?>');
			loadFormSubmit(2, '<?=$tahun?>', '<?=$eksternal_id?>', '<?=$eselon_id?>', '<?=$status?>', '<?=$status_bpk?>');
			loadFormSubmit(1, '<?=$tahun?>', '<?=$eksternal_id?>', '<?=$eselon_id?>', '<?=$status?>', '<?=$status_bpk?>');

			load(3);
			load(2);
			load(1);

			$('body').on('click', '.open-detail-lhp', function() {
				var exID               = $(this).attr("id").split(":");
				var eksternal_id       = exID[0];
				var tahun_audit        = exID[1];
				var status_rekomendasi = exID[2];
				var status 			   = exID[3];

				$("#eksternal_id_2").val(eksternal_id).change();
				$("#tahun_2").val(tahun_audit).change();
				if (status == 'status_itjen') {
					$("#status_2").val(status_rekomendasi).change();
					$("#status_bpk_2").val('ALL').change();
				} else if (status == 'status_bpk') {
					$("#status_2").val('ALL').change();
					$("#status_bpk_2").val(status_rekomendasi).change();
				} else {
					$("#status_2").val('ALL').change();
					$("#status_bpk_2").val('ALL').change();
				}

				$("#unit-kerja-tab").trigger("click");
				load(2);
			});

			$('body').on('click', '.open-detail-rekomendasi', function() {
				var exID               = $(this).attr("id").split(":");
				var eksternal_id       = exID[0];
				var tahun_audit        = exID[1];
				var eselon_id          = exID[2];
				var status_rekomendasi = exID[3];
				var status 			   = exID[4];

				$("#eksternal_id_1").val(eksternal_id).change();
				$("#tahun_1").val(tahun_audit).change();
				$("#eselon_id_1").val(eselon_id).change();
				if (status == 'status_itjen') {
					$("#status_1").val(status_rekomendasi).change();
					$("#status_bpk_1").val('ALL').change();
				} else if (status == 'status_bpk') {
					$("#status_1").val('ALL').change();
					$("#status_bpk_1").val(status_rekomendasi).change();
				} else {
					$("#status_1").val('ALL').change();
					$("#status_bpk_1").val('ALL').change();
				}

				$("#rekomendasi-tab").trigger("click");
				load(1);
			});
		});
	</script>
