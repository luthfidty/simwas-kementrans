<?php echo form_open($this->uri->uri_string(), 'id="form-mapping-peserta-anggaran"'); ?>
<div class="row">
	<div class="col-sm-12">
		<h6 class="fw800">
			<span><i class="fa fa-angle-double-right"></i> Formulir Mapping Anggaran Peserta</span>
		</h6>
	</div>
	<div class="col-sm-12">
		<table class="table mb-0 fs14">
			<tr>
				<td>
					<div class="row">
						<div class="col-sm-6 ffRoboto">
							
						</div>
						<div class="col-sm-6 ffRoboto">
							<div class="card shadow-none border">
								<div class="card-body px-2 py-1">
									<div class="row mt-1 mb-1">
										<input type="hidden" class="form-control form-control-sm" name="internal_id" value="<?=$detail->id?>">
										<input type="hidden" class="form-control form-control-sm" name="json" value="true">
										<div class="col-sm-6">
											<button type="button" onclick="loadDetailPenugasan('<?=$internal_id?>')" class="btn btn-sm btn-danger btn-block"><i class="fa fa-times"></i> Batal</button>
										</div>
										<div class="col-sm-6">
											<button type="submit" name="simpan" value="simpan" class="btn btn-sm btn-success btn-block form-mapping-peserta-anggaran-save" onclick="return confirm('Apakah anda yakin data sudah benar?');"><img class="dnone form-mapping-peserta-anggaran-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan <i class="fa fa-check-circle"></i></button>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-sm-12 ffRoboto">
							<table class="table table-sm table-bordered" width="100%" id="datatable-anggaran">
								<thead>
									<tr class="fw800 fs14" style="color: #3c8dbc;">
										<td align="center" class="tvalign" colspan="2">NO</td>
										<td align="center" class="tvalign" width="15%">NAMA</td>
										<td align="center" class="tvalign" width="15%">NIP</td>
										<td align="center" class="tvalign" width="15%">JABATAN</td>
										<td align="center" class="tvalign" width="10%">PANGKAT/GOL</td>
										<td align="center" class="tvalign" width="15%">SATKER/INSTANSI</td>
										<td align="center" class="tvalign" width="15%">
											ANGGARAN
											<?= str_replace(array("\r", "\n"), '', form_dropdown('opt_sppd_anggaran', $list_sppd_anggaran, '', '', "class='form-control form-control-sm all-jenis-anggaran' style='width:100%;'")) ?>
										</td>
									</tr>
								</thead>
								<tbody class="fs14 fw200">
									<?php
									$no = 1;
									if ($detail_auditor) 
									{
										foreach ($detail_auditor as $row) 
										{
											?>
											<tr class="<?=$class_tanggal?>">
												<td class="countrow tvalign" align="center" width="1%"><?=$no++?></td>
												<td align="center" width="1%" class="tvalign"><img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm"></td>
												<td class="tvalign"><input name="id[]" id="id" class="form-control form-control-sm" type="hidden" value="<?=$row->id?>"/><?=$row->eksternal_nama?></td>
												<td class="tvalign"><?php if ($row->eksternal_nip == '' || $row->eksternal_nip == '0') { echo '-'; } else { echo $row->eksternal_nip; }?></td>
												<td class="tvalign"><?php if ($row->eksternal_jabatan == '') { echo '-'; } else { echo $row->eksternal_jabatan; }?></td>
												<td class="tvalign"><?php if ($row->eksternal_panggol == '') { echo '-'; } else { echo $row->eksternal_panggol; }?></td>
												<td class="tvalign"><?php if ($row->eksternal_instansi == '') { echo '-'; } else { echo $row->eksternal_instansi; }?></td>
												<td class="tvalign"><?= str_replace(array("\r", "\n"), '', form_dropdown('sppd_anggaran[]', $list_sppd_anggaran, $row->sppd_anggaran, '', "class='form-control form-control-sm anggaran-list' style='width:100%;' required")) ?></td>
											</tr>
											<?php
										}
									}
									?>
								</tbody>
							</table>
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
		$("#datatable-anggaran").dataTable({
			"responsive": false,
			"paging":   false,
			"autoWidth": false,
			"info":     false,
			"searching": false,
			"ordering": false,
			"fixedHeader": true
		});

		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$("#form-mapping-peserta-anggaran").on("submit", function(e) {
			var form     = $('#form-mapping-peserta-anggaran')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>audit/manajemen/save_pelaksanaan_mapping_anggaran';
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
					$('.form-mapping-peserta-anggaran-loading').show(); 
					$('.form-mapping-peserta-anggaran-save').attr('disabled','disabled');
				},
				success: function (dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});

					if (dt.status == 'success') 
					{
						setTimeout(function() {
							loadDetailPenugasan(dt.internal_id)
							$('.form-mapping-peserta-anggaran-loading').hide(); 
							$('.form-mapping-peserta-anggaran-save').prop('disabled', false);;
						}, 200);
					}
					else
					{
						setTimeout(function(){ 
							$('.form-mapping-peserta-anggaran-loading').hide(); 
							$('.form-mapping-peserta-anggaran-save').prop('disabled', false);;
						}, 200);
					}
				}
			});
			e.preventDefault();
		});

		$(".select2").select2();

		$('.all-jenis-anggaran').bind('change', function() {
			var jenis_anggaran = $(this).val();
			$(".anggaran-list").val(jenis_anggaran);
		});
	});
</script>