<?php echo form_open($this->uri->uri_string(), 'id="form-penugasan-peserta"'); ?>
<div class="row">
	<div class="col-sm-12">
		<h6 class="fw800">
			<span><i class="fa fa-angle-double-right"></i> Formulir Peserta</span>
		</h6>
	</div>
	<div class="col-sm-12">
		<table class="table mb-0 fs14">
			<tr>
				<td>
					<div class="row">
						<div class="col-sm-6 ffRoboto">
							<div class="card shadow-none border px-3 py-2">
								<div class="card-body p-0" style="overflow: auto;">
									<table class="mb-0 table-sm fs14 w-100">
										<tr>
											<td width="100px" align="right" style="font-weight: 800;border: none;">Keterangan :</td>
											<td width="80px" class="fcwhite fs12" style="background:#c82333;min-width: 120px;border: none;" align="center">BLOKIR PENUGASAN</td>
											<td width="80px" class="fcwhite fs12" style="background:#ffc008;min-width: 120px;border: none;" align="center">DOUBLE PENUGASAN</td>
											<td width="80px" class="fcblack fs12" style="background:#feffa9;min-width: 120px;border: none;" align="center">TANGGAL TIDAK SESUAI</td>
										</tr>
									</table> 
								</div>
							</div>
						</div>
						<div class="col-sm-6 ffRoboto">
							<div class="card shadow-none border">
								<div class="card-body px-2 py-1">
									<div class="row mt-1 mb-1">
										<input type="hidden" value="true" name="json" class="form-control form-control-sm"/>
										<input type="hidden" name="start_date" value="<?=$detail->start_date?>">
										<input type="hidden" name="end_date" value="<?=$detail->end_date?>">
										<input type="hidden" class="form-control form-control-sm" name="internal_id" value="<?=$detail->id?>">
										<div class="col-sm-6">
											<button type="button" onclick="loadDetailPenugasan('<?=$internal_id?>')" class="btn btn-sm btn-danger btn-block"><i class="fa fa-times"></i> Batal</button>
										</div>
										<div class="col-sm-6">
											<button type="submit" name="simpan" value="simpan" class="btn btn-sm btn-success btn-block form-penugasan-peserta-save" onclick="return confirm('Apakah anda yakin data sudah benar?');"><img class="dnone form-penugasan-peserta-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan <i class="fa fa-check-circle"></i></button>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-sm-12 ffRoboto">
							<div class="card shadow-none border px-3 py-2">
								<div class="card-body p-0" style="overflow: auto;">
									<table class="mb-0 table-sm fs14 w-100">
										<tr>
											<td width="150px" align="right" style="font-weight: 800;border: none;">Sub Jenis Penugasan Blokir :</td>
											<?php
											foreach ($ref_subtipe_blokir as $row_ref) 
											{
												?>
												<td width="80px" class="fcblack fs14" style="min-width: 120px;border: 1px solid #ccc;" align="center"><?=$row_ref->nama?></td>
												<?php
											}
											?>
										</tr>
									</table> 
								</div>
							</div>
						</div>
						<div class="col-sm-12 ffRoboto">
							<div class="card shadow-none border">
								<div class="card-body">
									<div class="form-group row mb-0">
										<div class="col-sm-12 pd0">
											<h6 class="header-bluesky"><b><i class="ion-ios-people ml-2 mr-1"></i> Pelaksana Tugas</b> 
												<span class="header-bluesky-add action-add-eksternal"><b><i class="fa fa-plus"></i></b> Add Eksternal</span>
												<span data-toggle="modal" data-target="#pegawaiModal" class="header-bluesky-add mr-2"><b><i class="fa fa-plus"></i></b> Add Internal</span>
											</h6>
										</div>
										<div class="col-sm-12 pd0">
											<div class="table-responsive" id="form-peserta">
												<table class="table table-sm table-bordered mb-0" width="100%" id="datatable1">
													<thead>
														<tr class="fw800 fs14" style="color: #3c8dbc;">
															<td align="center" class="tvalign">NO</td>
															<td align="center" class="tvalign" width="15%">NAMA</td>
															<td align="center" class="tvalign" width="15%">NIP</td>
															<td align="center" class="tvalign" width="15%">JABATAN</td>
															<td align="center" class="tvalign" width="10%">PANGKAT/GOL</td>
															<td align="center" class="tvalign" width="15%">SATKER/INSTANSI</td>
															<td align="center" class="tvalign" width="10%">
																POSISI
																<?= str_replace(array("\r", "\n"), '', form_dropdown('opt_posisi_id', $list_posisi, '', '', "class='form-control form-control-sm all-jenis-posisi' style='width:100%;'")) ?>
															</td>
															<td align="center" class="tvalign" width="10%">
																ANGKUTAN
																<?= str_replace(array("\r", "\n"), '', form_dropdown('opt_jenis_angkutan', $list_angkutan, '', '', "class='form-control form-control-sm all-jenis-angkutan' style='width:100%;'")) ?>
															</td>
															<td align="center" class="tvalign" width="1%">AKSI</td>
														</tr>
													</thead>
													<tbody class="fs14 fw200">
														<?php
														$no = 1;
														if ($detail_auditor) 
														{
															foreach ($detail_auditor as $row) 
															{
																$this->db->select("*", false);
																$this->db->from("z_audit_internal_auditor_detail");
																$this->db->where("internal_id", $internal_id);
																$this->db->where("internal_auditor_id", $row->id);
																$this->db->where("deleted", 0);
																$this->db->order_by("tanggal", "ASC");
																$tanggal_pelaksana = $this->db->get()->result();
																if ($tanggal_pelaksana) 
																{
																	$pelaksana_date = array(); 
																	foreach($tanggal_pelaksana as $row_tanggal) 
																	{ 
																		$pelaksana_date[] = $row_tanggal->tanggal; 
																	}
																	$pelaksana_list_tanggal = implode("','",$pelaksana_date);
																}
																else
																{
																	$pelaksana_list_tanggal = '';
																}

																if ($list_tanggal != $pelaksana_list_tanggal) 
																{
																	$bg_tanggal = '#feffa9';
																}
																else
																{
																	$bg_tanggal = '';
																}

                          										// CHECK DOUBLE PENUGASAN
																if ($row->kategori == 'EKSTERNAL')
																{
																	$class_tanggal = '';
																	$show_double = false;
																}
																else
																{
																	$data  = $this->audit_internal_model->get_data_penugasan($start_date, $end_date, $internal_id, $row->auditor_id);
																	if ($data['data']) 
																	{
																		$class_tanggal = 'alert-danger';
																		$show_double = true;
																	} 
																	else 
																	{
																		if ($data['data2']) 
																		{
																			$class_tanggal = 'alert-warning';
																			$show_double = true;
																		}
																		else
																		{
																			$class_tanggal = '';
																			$show_double = false;
																		}
																	}
																}

																if ($row->kategori == 'EKSTERNAL')
																{
																	?>
																	<tr class="<?=$class_tanggal?>" style="background: <?=$bg_tanggal?>;">
																		<td class="countrow" align="center" width="5%"><?=$no++?></td>
																		<td><input name="id_auditor_eksternal[]" id="id_auditor_eksternal" class="form-control form-control-sm" type="hidden" value="<?=$row->id?>"/><input name="eksternal_nama[]" id="autocomplete-<?=$row->id?>" class="form-control form-control-sm binput3" placeholder="Nama" type="text" value="<?=$row->eksternal_nama?>" required/></td>
																		<td><input name="eksternal_nip[]" id="eksternal-nip-<?=$row->id?>" class="form-control form-control-sm" placeholder="NIP" type="number" value="<?=$row->eksternal_nip?>"/></td>
																		<td><input name="eksternal_jabatan[]" id="eksternal-jabatan-<?=$row->id?>" class="form-control form-control-sm" placeholder="Jabatan" type="text" value="<?=$row->eksternal_jabatan?>"/></td>
																		<td><input name="eksternal_panggol[]" id="eksternal-panggol-<?=$row->id?>" class="form-control form-control-sm" placeholder="Pangkat/Golongan" type="text" value="<?=$row->eksternal_panggol?>"/></td>
																		<td><input name="eksternal_instansi[]" id="eksternal-instansi-<?=$row->id?>" class="form-control form-control-sm" placeholder="Instansi" type="text" value="<?=$row->eksternal_instansi?>"/></td>
																		<td><?= str_replace(array("\r", "\n"), '', form_dropdown('eksternal_posisi_id[]', $list_posisi, $row->posisi_id, '', "class='form-control form-control-sm posisi-list' style='width:100%;' required")) ?></td>
																		<td class="tvalign"><?= str_replace(array("\r", "\n"), '', form_dropdown('eksternal_jenis_angkutan[]', $list_angkutan, $row->jenis_angkutan, '', "class='form-control form-control-sm angkutan-list' style='width:100%;'")) ?></td>
																		<td align="center"><a class="btn btn-sm btn-danger action-delete-eksternal" href="#"><i class="fa fa-trash"></i></a></td>
																	</tr>
																	<script type="text/javascript">
																		$(document).ready(function() {
																			generateAutocomplete(<?=$row->id?>);
																		});
																	</script>
																	<?php
																}
																else
																{
																	?>
																	<tr id="bg-pelaksana-<?=$row->id?>" class="<?=$class_tanggal?> space-pegawai-<?=$row->auditor_id?>" style="background:<?=$bg_tanggal?>;">
																		<td class="countrow" align="center" width="5%"><?=$no++?></td>
																		<td><input name="id_auditor_internal[]" id="id_auditor_internal" class="form-control form-control-sm" type="hidden" value="<?=$row->id?>"/><?= str_replace(array("\r", "\n"), '', form_dropdown('auditor_id[]', $list_peserta, $row->auditor_id, '', "id='auditor-".$row->id."' class='form-control form-control-sm select2 binput1' style='width:100%;' required")) ?></td>
																		<td><span id="internal-nip-<?=$row->id?>"><?=$row->eksternal_nip?></span></td>
																		<td><input name="internal_jabatan[]" id="internal-jabatan-<?=$row->id?>" class="form-control form-control-sm" placeholder="Jabatan" type="text" value="<?=$row->eksternal_jabatan?>" required/></td>
																		<td><span id="internal-panggol-<?=$row->id?>"><?=$row->eksternal_panggol?></span></td>
																		<td><span id="internal-instansi-<?=$row->id?>"><?=$row->eksternal_instansi?></span></td>
																		<td><?= str_replace(array("\r", "\n"), '', form_dropdown('posisi_id[]', $list_posisi, $row->posisi_id, '', "class='form-control form-control-sm posisi-list' style='width:100%;' required")) ?></td>
																		<td class="tvalign"><?= str_replace(array("\r", "\n"), '', form_dropdown('internal_jenis_angkutan[]', $list_angkutan, $row->jenis_angkutan, '', "class='form-control form-control-sm angkutan-list' style='width:100%;'")) ?></td>
																		<td width="1%" align="center"><a class="btn btn-sm btn-danger action-delete" id="delete-<?=$row->auditor_id?>" href="#"><i class="fa fa-trash"></i></a></td>
																	</tr>
																	<script type="text/javascript">
																		$(document).ready(function() {
																			$("#auditor-<?=$row->id?>").change(function() {
																				var auditor_id = $(this).val();
																				get_data_pegawai(auditor_id, '<?=$row->id?>');
																				get_data_pegawai_penugasan(auditor_id, '<?=$row->id?>');
																			});
																		});
																	</script>
																	<?php
																}
															}
														}
														?>
													</tbody>
												</table>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</td>
			</tr>
		</table>
	</div>
</div>
<?php echo form_close() ?>

<div class="modal fade" id="pegawaiModal" tabindex="-1" role="dialog" aria-labelledby="pegawaiModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-xl ffRoboto">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fs18 fw200 width-available"><i class="fa fa-angle-double-right"></i> Daftar Pegawai</h5>
			</div>
			<div class="modal-body p-3" style="overflow: auto;">
				<div class="row">
					<div class="col-lg-12">
						<h4 class="fs14 fw800 text-center border p-2 text-white" style="background: #0766cc;">FILTER TIM KERJA</h4>
					</div>
					<div class="col-lg-12 p-2 pt-4 mb-2">
						<div class="row">
							<?php
							foreach ($bidang as $row_bidang) {
								?>
								<div class="col-sm-3 col-md-3 col-lg-3">
									<div class="form-group clearfix">
										<div class="icheck-primary d-inline">
											<input type="checkbox" name="tim_kerja[]" class="tim-kerja" id="<?=$row_bidang->nama?>" value="<?=$row_bidang->nama?>">
											<label class="ellipsis" for="<?=$row_bidang->nama?>" title="<?=$row_bidang->nama?>">
												<?=$row_bidang->nama?>
											</label>
										</div>
									</div>
								</div>
								<?php
							}
							?>
						</div>
					</div>
					<div class="col-lg-12">
						<table class="table table-sm table-bordered table-hover fs14" id="datatable-pegawai" width="100%">
							<thead class="text-white fw800" style="background: #0766cc;">
								<tr>
									<td align="center">NO</td>
									<td align="center">NAMA</td>
									<td align="center">SATUAN KERJA</td>
									<td align="center">TIM KERJA</td>
									<td align="center">JABATAN</td>
									<td align="center">ADD <i class="fa fa-check-circle"></i></td>
								</tr>
							</thead>
							<tbody>
								<?php
								$no_pelaksana  = 1;
								$tim_kerja     = '';
								$class_tanggal = '';
								if ($daftar_pegawai) 
								{
									foreach ($daftar_pegawai as $row) 
									{
										if ($row->internal_auditor_id != '') {
											$checked = 'checked';
										} else {
											$checked = '';
										}

										$duplicate = $this->audit_internal_model->get_data_penugasan($start_date, $end_date, $internal_id, $row->id);
										if ($duplicate['data']) 
										{
											$class_tanggal = 'alert-danger text-white';
											$show_double = true;
										} 
										else 
										{
											if ($duplicate['data2']) 
											{
												$class_tanggal = 'alert-warning';
												$show_double = true;
											}
											else
											{
												$class_tanggal = '';
												$show_double = false;
											}
										}

										if ($tim_kerja != $row->tim_kerja) {
											?>
											<tr class="pegawai-search" data-category="<?=$row->tim_kerja?>">
												<td align="center" colspan="6" class="fw800" style="background: aliceblue;"><?=strtoupper(strtolower($row->tim_kerja))?></i></td>
												<td class="d-none">&nbsp;</td>
												<td class="d-none">&nbsp;</td>
												<td class="d-none">&nbsp;</td>
												<td class="d-none">&nbsp;</td>
												<td class="d-none">&nbsp;</td>
											</tr>
											<?php
										}
										?>
										<tr class="pegawai-search <?=$class_tanggal?>" data-category="<?=$row->tim_kerja?>">
											<td class="countrow tvalign" align="center" width="1%"><?=$no_pelaksana++?></td>
											<td>
												<img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm mr-1"> 
												<?=$row->nama?> <?php if ($show_double) { echo '<span class="open-penugasan accordion-toggle" id="duplicate-'.$row->id.'" data-toggle="collapse" data-target="#tr-duplicate-'.$row->id.'" aria-expanded="false" aria-controls="tr-duplicate-'.$row->id.'"><i class="fa fa-eye" title="Lihat Surat Tugas Lain"></i></span>'; } ?>
											</td>
											<td><?=$row->satuan_kerja?></td>
											<td><?=$row->tim_kerja?></td>
											<td><?=$row->jabatan?></td>
											<td align="center" class="tvalign" width="5%">
												<div class="icheck-primary d-inline">
													<input type="checkbox" name="cbAdd[]" id="cb-<?=$row->id?>" value="1" class="form-control cb-add" style="width: 16px;height: 16px;cursor: pointer;" <?=$checked?>>
													<label class="ellipsis" for="cb-<?=$row->id?>">
														&nbsp;
													</label>
												</div>
											</td>
										</tr>
										<?php
										if ($show_double) {
											?>
											<tr class="collapse" id="tr-duplicate-<?=$row->id?>" data-parent="#datatable-pegawai">
												<td colspan="6" class="p-0">
													<div id="space-st-<?=$row->id?>"></div>
												</td>
												<td class="d-none">&nbsp;</td>
												<td class="d-none">&nbsp;</td>
												<td class="d-none">&nbsp;</td>
												<td class="d-none">&nbsp;</td>
												<td class="d-none">&nbsp;</td>
											</tr>
											<?php
										}
										?>
										<?php
										$tim_kerja = $row->tim_kerja;
									}
								}
								else
								{
									?>
									<tr>
										<td align="center" colspan="6"><i class="fcgrey">Pegawai tidak tersedia</i></td>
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
</div>
<script type="text/javascript">
	function get_data_pegawai(auditor_id, id) 
	{
		$.ajax({
			type: "POST",
			url: "<?php echo site_url('/audit/manajemen/get_data_pegawai') ?>",
			dataType: "json",
			data: {
				auditor_id: auditor_id,
			},
			success: function(data) {
				if (data.status == 'success') 
				{
					$("#internal-nip-"+id).html(data.result['nip']);
					$("#internal-jabatan-"+id).val(data.result['jabatan']);
					$("#internal-panggol-"+id).html(data.result['pangkat']+' - '+data.result['golongan']);
					$("#internal-instansi-"+id).html(data.result['satker']);
				}
			}
		});
	}

	function get_data_pegawai_penugasan(auditor_id, id) 
	{
		var start_date  = '<?=$start_date?>';
		var end_date    = '<?=$end_date?>';
		var internal_id = '<?=$internal_id?>';

		$.ajax({
			type: "POST",
			url: "<?php echo site_url('/audit/manajemen/get_data_pegawai_penugasan') ?>",
			dataType: "json",
			data: {
				auditor_id: auditor_id,
				start_date: start_date,
				end_date: end_date,
				internal_id: internal_id
			},
			success: function(dt) {
				var disableDates = dt.dateblock;
				var enableDates  = dt.dateavailable;
				if (disableDates != null) 
				{
					$('#bg-pelaksana-'+id).addClass("alert-danger");
					document.getElementById('bg-pelaksana-'+id).classList.remove("alert-warning");
				}
				else
				{
					if (dt.datadouble == true) 
					{
						$('#bg-pelaksana-'+id).addClass("alert-warning");
						document.getElementById('bg-pelaksana-'+id).classList.remove("alert-danger");
					}
					else
					{
						document.getElementById('bg-pelaksana-'+id).classList.remove("alert-danger");
						document.getElementById('bg-pelaksana-'+id).classList.remove("alert-warning");
					}
				}

				if (dt.showtugas == true) 
				{
					modalPenugasanDouble('<?=$internal_id?>', auditor_id);
				}
			}
		});
	}

	function get_data_pegawai_penugasan2(auditor_id, id) 
	{
		var start_date  = '<?=$start_date?>';
		var end_date    = '<?=$end_date?>';
		var internal_id = '<?=$internal_id?>';

		$.ajax({
			type: "POST",
			url: "<?php echo site_url('/audit/manajemen/get_data_pegawai_penugasan') ?>",
			dataType: "json",
			data: {
				auditor_id: auditor_id,
				start_date: start_date,
				end_date: end_date,
				internal_id: internal_id
			},
			success: function(dt) {
				var disableDates = dt.dateblock;
				var enableDates  = dt.dateavailable;
				if (disableDates != null) 
				{
					$('#bg-pelaksana-'+id).addClass("alert-danger");
					document.getElementById('bg-pelaksana-'+id).classList.remove("alert-warning");
				}
				else
				{
					if (dt.datadouble == true) 
					{
						$('#bg-pelaksana-'+id).addClass("alert-warning");
						document.getElementById('bg-pelaksana-'+id).classList.remove("alert-danger");
					}
					else
					{
						document.getElementById('bg-pelaksana-'+id).classList.remove("alert-danger");
						document.getElementById('bg-pelaksana-'+id).classList.remove("alert-warning");
					}
				}
			}
		});
	}

	function modalPenugasanDouble(internal_id, auditor_id) {
		var start_date  = '<?=$start_date?>';
		var end_date    = '<?=$end_date?>';
		$.ajax({
			url: '<?php echo site_url(); ?>audit/manajemen/get_double_penugasan_sidebar/'+btoa(internal_id)+'/'+btoa(auditor_id)+'/'+btoa(start_date)+'/'+btoa(end_date),
			dataType: 'html',
			beforeSend: function() {
				$.blockUI({ css: { 
					border: 'none', 
					backgroundColor: '#000', 
					'-webkit-border-radius': '10px', 
					'-moz-border-radius': '10px', 
					opacity: .5, 
					color: '#fff'
				} }); 
			},
			success: function (data) {
				$.unblockUI();
				$('.sidebar_penugasan').html(data);
				$(".sidebar_penugasan").toggleClass('is-shift-sidebar-penugasan');
			}
		});
	}

	function nomorCounter() {
		$('#form-peserta table tr td.countrow').each(function(index) {
			var rowIndex = $(this).parent().index('#form-peserta table tr');
			<?php
			if (!$detail_auditor) 
			{
				?>
				$(this).html(rowIndex + 1);
				<?php
			}
			else
			{
				?>
				$(this).html(rowIndex);
				<?php
			}
			?>
		});
	}

	$(document).ready(function(){
		$("#datatable-pegawai").dataTable({
			"responsive": false,
			"paging":   false,
			"autoWidth": false,
			"info":     false,
			"searching": true,
			"ordering": false,
			"fixedHeader": false
		});

		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('.select2').select2();

		$('.all-jenis-posisi').bind('change', function() {
			var jenis_posisi = $(this).val();
			$(".posisi-list").val(jenis_posisi);
		});

		$('.all-jenis-angkutan').bind('change', function() {
			var jenis_angkutan = $(this).val();
			$(".angkutan-list").val(jenis_angkutan);
		});

		$("#form-penugasan-peserta").on("submit", function(e) {
			var form     = $('#form-penugasan-peserta')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>audit/manajemen/save_pelaksanaan_step2';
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
					$('.form-penugasan-peserta-loading').show(); 
					$('.form-penugasan-peserta-save').attr('disabled','disabled');
				},
				success: function (data) {
					Toast.fire({
						icon: data.status,
						title: data.msg
					});

					if (data.status == 'success') 
					{
						setTimeout(function() {
							loadFormPesertaAnggaran(data.internal_id);
							$('#header-detail').hide();
							$('#header-detail-sub').show();
							selectedSuratTugasButton('mapping-anggaran-peserta');

							$('.form-penugasan-peserta-loading').hide(); 
							$('.form-penugasan-peserta-save').prop('disabled', false);
						}, 200);
					}
					else
					{
						setTimeout(function(){ 
							$('.form-penugasan-peserta-loading').hide(); 
							$('.form-penugasan-peserta-save').prop('disabled', false);
						}, 200);
					}
				}
			});
			e.preventDefault();
		});

		$('.open-penugasan').bind('click', function(e) {
			var auditor_id  = $(this).attr('id').split("-")[1];
			var internal_id = '<?=$internal_id?>';
			var start_date  = '<?=$start_date?>';
			var end_date    = '<?=$end_date?>';
			$.ajax({
				url: '<?php echo site_url(); ?>audit/manajemen/get_double_penugasan_table/'+btoa(internal_id)+'/'+btoa(auditor_id)+'/'+btoa(start_date)+'/'+btoa(end_date),
				dataType: 'html',
				success: function (data) {
					$('#space-st-'+auditor_id).html(data);
				}
			});
		});

		$('.cb-add').bind('click', function(e) {
			var auditor_id = $(this).attr('id').split('-')[1];
			var isChecked = $(this).is(":checked");
			if (isChecked) {
				var bcount = Math.floor(Math.random() * 500) + 1;
				$('#form-peserta table').append("<tr id='bg-pelaksana-"+bcount+"' class='space-pegawai-"+auditor_id+"'><td class='countrow' align='center' width='5%'></td><td><input name='id_auditor_internal[]' id='id_auditor_internal' class='form-control form-control-sm' type='hidden' value=''/><?= str_replace(array("\r", "\n"), '', form_dropdown('auditor_id[]', $list_peserta, '', '', "class='form-control form-control-sm binput1' style='width:100%;' required")) ?></td><td><span id='internal-nip-"+bcount+"'>NIP</span></td><td><input name='internal_jabatan[]' id='internal-jabatan-"+bcount+"' class='form-control form-control-sm' placeholder='Jabatan' type='text' value='' required/></td><td><span id='internal-panggol-"+bcount+"'>Pangkat/Golongan</span></td><td><span id='internal-instansi-"+bcount+"'>Satker/Instansi</span></td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('posisi_id[]', $list_posisi, '', '', "class='form-control form-control-sm posisi-list' style='width:100%;' required")) ?></td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('internal_jenis_angkutan[]', $list_angkutan, '', '', "class='form-control form-control-sm angkutan-list' style='width:100%;'")) ?></td><td width='1%' align='center'><a class='btn btn-sm btn-danger action-delete' id='delete-"+auditor_id+"' href='#'><i class='fa fa-trash'></i></a></td></tr>");
				$('#form-peserta table tr:last').find('.binput1').attr('id', 'binput1-' + bcount);
				$("#binput1-" + bcount).select2();
				$("#binput1-" + bcount).val(auditor_id).change();
				get_data_pegawai(auditor_id, bcount);
				get_data_pegawai_penugasan2(auditor_id, bcount);
				nomorCounter();
			} else {
				$('.space-pegawai-'+auditor_id).remove();
				nomorCounter();
			}
		});

		$('.action-add').bind('click', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random() * 500) + 1;
			$('#form-peserta table').append("<tr id='bg-pelaksana-"+bcount+"'><td class='countrow' align='center' width='5%'></td><td><input name='id_auditor_internal[]' id='id_auditor_internal' class='form-control form-control-sm' type='hidden' value=''/><?= str_replace(array("\r", "\n"), '', form_dropdown('auditor_id[]', $list_peserta, '', '', "class='form-control form-control-sm binput1' style='width:100%;' required")) ?></td><td><span id='internal-nip-"+bcount+"'>NIP</span></td><td><input name='internal_jabatan[]' id='internal-jabatan-"+bcount+"' class='form-control form-control-sm' placeholder='Jabatan' type='text' value='' required/></td><td><span id='internal-panggol-"+bcount+"'>Pangkat/Golongan</span></td><td><span id='internal-instansi-"+bcount+"'>Satker/Instansi</span></td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('posisi_id[]', $list_posisi, '', '', "class='form-control form-control-sm posisi-list' style='width:100%;' required")) ?></td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('internal_jenis_angkutan[]', $list_angkutan, '', '', "class='form-control form-control-sm angkutan-list' style='width:100%;'")) ?></td><td width='1%' align='center'><a class='btn btn-sm btn-danger action-delete' href='#'><i class='fa fa-trash'></i></a></td></tr>");
			$('#form-peserta table tr:last').find('.binput1').attr('id', 'binput1-' + bcount);
			$("#binput1-" + bcount).select2();
			$("#binput1-" + bcount).change(function() {
				var auditor_id = $(this).val();
				get_data_pegawai(auditor_id, bcount);
				get_data_pegawai_penugasan(auditor_id, bcount);
			});
			nomorCounter();
		});

		$('.action-add-eksternal').bind('click', function(e) {
			e.preventDefault();
			var bcount_eksternal = Math.floor(Math.random() * 500) + 1;
			$('#form-peserta table').append("<tr><td class='countrow' align='center' width='5%'></td><td><input name='id_auditor_eksternal[]' id='id_auditor_eksternal' class='form-control form-control-sm' type='hidden' value=''/><input name='eksternal_nama[]' id='autocomplete-"+bcount_eksternal+"' class='form-control form-control-sm binput3' placeholder='Nama' type='text' value='' required/><td><input name='eksternal_nip[]' id='eksternal-nip-"+bcount_eksternal+"' class='form-control form-control-sm' placeholder='NIP' type='number' value=''/></td><td><input name='eksternal_jabatan[]' id='eksternal-jabatan-"+bcount_eksternal+"' class='form-control form-control-sm' placeholder='Jabatan' type='text' value=''/></td><td><input name='eksternal_panggol[]' id='eksternal-panggol-"+bcount_eksternal+"' class='form-control form-control-sm' placeholder='Pangkat/Golongan' type='text' value=''/></td><td><input name='eksternal_instansi[]' id='eksternal-instansi-"+bcount_eksternal+"' class='form-control form-control-sm' placeholder='Instansi' type='text' value=''/></td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('eksternal_posisi_id[]', $list_posisi, '', '', "class='form-control form-control-sm posisi-list' style='width:100%;' required")) ?></td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('eksternal_jenis_angkutan[]', $list_angkutan, '', '', "class='form-control form-control-sm angkutan-list' style='width:100%;'")) ?></td><td align='center'><a class='btn btn-sm btn-danger action-delete-eksternal' href='#'><i class='fa fa-trash'></i></a></td></tr>");
			nomorCounter();
			generateAutocomplete(bcount_eksternal);
		});

		$("#form-peserta").delegate("a.action-delete", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			var auditor_id = $(this).attr('id').split('-')[1];
			if ($('#form-peserta table tr').length > 1) {
				if (trdel.find('.binput1').val() || trdel.find('.binput3').val()) {
					var setuju = confirm('Anda Yakin Menghapus Data?');
					if (setuju == true) {
						trdel.closest("tr").remove();
						$('#cb-'+auditor_id).prop('checked', false);
						nomorCounter();
					}
				} else {
					trdel.closest("tr").remove();
					$('#cb-'+auditor_id).prop('checked', false);
					nomorCounter();
				}
			}
		});

		$("#form-peserta").delegate("a.action-delete-eksternal", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-peserta table tr').length > 1) {
				if (trdel.find('.binput1').val() || trdel.find('.binput3').val()) {
					var setuju = confirm('Anda Yakin Menghapus Data?');
					if (setuju == true) {
						trdel.closest("tr").remove();
						nomorCounter();
					}
				} else {
					trdel.closest("tr").remove();
					nomorCounter();
				}
			}
		});

		nomorCounter();
	});

	function generateAutocomplete(id) {
		$("#autocomplete-"+id).autocomplete({
			source: function(request, response) {
				$.ajax({
					url: "<?php echo site_url('/audit/manajemen/get_data_pegawai_eksternal') ?>",
					dataType: "json",
					data: {
						term: request.term
					},
					success: function(data) {
						response(data);
					}
				});
			},
			minLength: 2,
			select: function(event, ui) {
				var nip = ui.item.nip;
				var jabatan = ui.item.jabatan;
				var pangkat_golongan = ui.item.pangkat_golongan;
				var instansi = ui.item.instansi;
				$("#eksternal-nip-"+id).val(nip);
				$("#eksternal-jabatan-"+id).val(jabatan);
				$("#eksternal-panggol-"+id).val(pangkat_golongan);
				$("#eksternal-instansi-"+id).val(instansi);
			}
		});
	}

var $filterCheckboxes = $('.tim-kerja');
var filterFunc = function () {
	var selectedFilters = {};

	$filterCheckboxes.filter(":checked").each(function () {
		if (!selectedFilters.hasOwnProperty(this.name)) {
			selectedFilters[this.name] = [];
		}

		selectedFilters[this.name].push(this.value);
	});

	var $filteredResults = $('.pegawai-search');

	$.each(selectedFilters, function (name, filterValues) {
		$filteredResults = $filteredResults.filter(function () {
			var matched = false,
			currentFilterValues = $(this).data("category").split(";");

			$.each(currentFilterValues, function (_, currentFilterValue) {
				if ($.inArray(currentFilterValue, filterValues) != -1) {
					matched = true;
					return false;
				}
			});

			return matched;
		});
	});

	$('.pegawai-search').hide().filter($filteredResults).show();
};

$filterCheckboxes.on("change", filterFunc);
</script>