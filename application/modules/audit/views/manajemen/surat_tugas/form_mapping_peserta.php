<?php echo form_open($this->uri->uri_string(), 'id="form-mapping-peserta"'); ?>
<div class="row">
	<div class="col-sm-12">
		<h6 class="fw800">
			<span><i class="fa fa-angle-double-right"></i> Formulir Mapping Tanggal Peserta</span>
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
											<button type="submit" name="simpan" value="simpan" class="btn btn-sm btn-success btn-block form-mapping-peserta-save" onclick="return confirm('Apakah anda yakin data sudah benar?');"><img class="dnone form-mapping-peserta-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan <i class="fa fa-check-circle"></i></button>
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
							<div class="alert alert-info alert-dismissible fs14">
								<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
								<h5 class="fs16"><i class="icon fas fa-info"></i> Info!</h5>
								<ol class="pl-3 mb-0">
									<li>Silahkan mapping tanggal pelaksana sesuai dengan yang ditugaskan, dengan cara klik icon kalendar pada setiap baris pelaksana.</li>
									<li>Untuk mereset semua tanggal pelaksana sesuai dengan tanggal penugasan awal, silahkan klik tombol "Reset Tanggal Pelaksana" diatas.</li>
									<li>Untuk mengurutkan pelaksana, silahkan drag baris tabel dibawah untuk menaikan atau menurunkan posisi sesuai urutan yang diinginkan.</li>
								</ol>
							</div>
						</div>
						<div class="col-sm-12 ffRoboto">
							<div class="table-responsive" id="form-peserta">
								<table class="table table-sm table-bordered" width="100%" id="datatable-tanggal">
									<thead>
										<tr class="fw800 fs14" style="color: #3c8dbc;">
											<td align="center" class="tvalign" colspan="2">NO</td>
											<td align="center" class="tvalign" width="15%">NAMA</td>
											<td align="center" class="tvalign" width="10%">NIP</td>
											<td align="center" class="tvalign" width="10%">JABATAN</td>
											<td align="center" class="tvalign" width="10%">PANGKAT/GOL</td>
											<td align="center" class="tvalign" width="10%">SATKER/INSTANSI</td>
											<td align="center" class="tvalign" width="10%">
												LOKASI BERANGKAT
												<?= str_replace(array("\r", "\n"), '', form_dropdown('opt_asal_kabkota_id', $list_berangkat, '', '', "class='form-control form-control-sm all-lokasi-berangkat' style='width:100%;'")) ?>
											</td>
											<td align="center" class="tvalign" width="10%">
												LOKASI TUJUAN
												<?= str_replace(array("\r", "\n"), '', form_dropdown('opt_tujuan_kabkota_id', $list_tujuan, '', '', "class='form-control form-control-sm all-lokasi-tujuan' style='width:100%;'")) ?>
											</td>
											<td align="center" class="tvalign" width="1%">TANGGAL PELAKSANA</td>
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
												$data  = $this->spj_model->cek_double_penugasan1_block($start_date, $end_date, $internal_id, $row->auditor_id);
												$data2 = $this->spj_model->cek_double_penugasan($start_date, $end_date, $internal_id, $row->auditor_id);
												if ($data) 
												{
													$class_tanggal = 'alert-danger';
													$show_double = true;
												} 
												else 
												{
													if ($data2) 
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
												?>
												<tr class="<?=$class_tanggal?>" style="background: <?=$bg_tanggal?>;">
													<td class="countrow tvalign" align="center" width="1%"><?=$no++?></td>
													<td align="center" width="1%" class="tvalign"><img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm"></td>
													<td class="tvalign"><input name="id[]" id="id" class="form-control form-control-sm" type="hidden" value="<?=$row->id?>"/><input name="sort_order[]" id="sort_order" class="form-control form-control-sm sort_order" type="hidden" value="<?=$row->sort_order?>"/><?=$row->eksternal_nama?> <?php if ($show_double == true) { echo '<i class="show-double far fa-eye" title="Lihat Kegiatan Lain" id="'.$row->auditor_id.'"></i>'; } ?></td>
													<td class="tvalign"><?php if ($row->eksternal_nip == '' || $row->eksternal_nip == '0') { echo '-'; } else { echo $row->eksternal_nip; }?></td>
													<td class="tvalign"><?php if ($row->eksternal_jabatan == '') { echo '-'; } else { echo $row->eksternal_jabatan; }?></td>
													<td class="tvalign"><?php if ($row->eksternal_panggol == '') { echo '-'; } else { echo $row->eksternal_panggol; }?></td>
													<td class="tvalign"><?php if ($row->eksternal_instansi == '') { echo '-'; } else { echo $row->eksternal_instansi; }?></td>
													<td class="tvalign"><?= str_replace(array("\r", "\n"), '', form_dropdown('asal_kabkota_id[]', $list_berangkat, $row->asal_kabkota_id, '', "class='form-control form-control-sm lokasi-berangkat-list' style='width:100%;' required")) ?></td>
													<td class="tvalign"><?= str_replace(array("\r", "\n"), '', form_dropdown('tujuan_kabkota_id[]', $list_tujuan, $row->internal_lokasi_id, '', "class='form-control form-control-sm lokasi-tujuan-list' style='width:100%;'")) ?></td>
													<td width="15%" class="tvalign">
														<div class="input-group date" id="tanggal_penugasan_<?=$row->id?>" data-target-input="nearest">
															<input type="text" value="<?=$list_tanggal?>" name="tanggal_penugasan[]" class="form-control form-control-sm datepicker-input tanggal_penugasan_<?=$row->id?>" data-target="#tanggal_penugasan_<?=$row->id?>" placeholder="Tanggal Penugasan" required/>
															<div class="input-group-append" data-target="#tanggal_penugasan_<?=$row->id?>" data-toggle="datepicker">
																<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
															</div>
														</div>
													</td>
												</tr>
												<script type="text/javascript">
													$(document).ready(function() {
														var data = ['<?=$pelaksana_list_tanggal?>'];
														var start_date = '<?=$start_date?>';
														var end_date = '<?=$end_date?>';
														$('#tanggal_penugasan_<?=$row->id?>').datepicker({
															format: "yyyy-mm-dd",
															multidate: true,
															todayHighlight: true,
															startDate : start_date,
															endDate   : end_date
														});
														$('#tanggal_penugasan_<?=$row->id?>').datepicker('setDates', data);

														<?php
														if ($row->kategori == 'INTERNAL') 
														{
															?>
															get_data_pegawai_penugasan('<?=$row->auditor_id?>','<?=$row->id?>', data);
															<?php
														}
														?>
													});
												</script>
												<?php
											}
										}
										?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</td>
			</tr>
		</table>
	</div>
</div>
<?php echo form_close() ?>
<script type="text/javascript">
	function get_data_pegawai_penugasan(auditor_id, id, data) 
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
				if (dt.status == 'success') 
				{
					$('#tanggal_penugasan_'+id).datepicker("destroy");
					$('#tanggal_penugasan_'+id).datepicker({
						format: "yyyy-mm-dd",
						multidate: true,
						todayHighlight: true,
						startDate : start_date,
						endDate   : end_date,
						beforeShowDay: function(date){
							ymd = date.getFullYear() + '-' + ('0' + (date.getMonth()+1)).slice(-2) + '-' + ('0' + date.getDate()).slice(-2);
							if(disableDates.indexOf(ymd) != -1){
								return false;
							}
							else{
								return true;
							}
						}
					});
					$('#tanggal_penugasan_'+id).datepicker("refresh");
					$('#tanggal_penugasan_'+id).datepicker('setDates', enableDates);
				}
				else
				{
					$('#tanggal_penugasan_'+id).datepicker('setDates', data);
				}
			}
		});
	}

	$(document).ready(function(){
		$("#datatable-tanggal").dataTable({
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

		$("#form-mapping-peserta").on("submit", function(e) {
			var form     = $('#form-mapping-peserta')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>audit/manajemen/save_pelaksanaan_step3';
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
					$('.form-mapping-peserta-loading').show(); 
					$('.form-mapping-peserta-save').attr('disabled','disabled');
				},
				success: function (data) {
					Toast.fire({
						icon: data.status,
						title: data.msg
					});

					if (data.status == 'success') 
					{
						setTimeout(function() {
							loadDetailPenugasan(data.internal_id)
							$('.form-mapping-peserta-loading').hide(); 
							$('.form-mapping-peserta-save').prop('disabled', false);;
						}, 200);
					}
					else
					{
						setTimeout(function(){ 
							$('.form-mapping-peserta-loading').hide(); 
							$('.form-mapping-peserta-save').prop('disabled', false);;
						}, 200);
					}
				}
			});
			e.preventDefault();
		});

		$(".select2").select2();

		var fixHelperModified = function(e, tr) {
			var $originals = tr.children();
			var $helper = tr.clone();
			$helper.children().each(function(index) {
				$(this).width($originals.eq(index).width())
			});
			return $helper;
		},

		updateIndex = function(e, ui) {
			$('td.countrow', ui.item.parent()).each(function (i) {
				$(this).html(i+1);
			});
			$('.sort_order', ui.item.parent()).each(function (i) {
				$(this).val(i + 1);
			});
		};

		$("#datatable-tanggal tbody").sortable({
			helper: fixHelperModified,
			stop: updateIndex
		}).disableSelection();

		$("tbody").sortable({
			distance: 5,
			delay: 100,
			opacity: 0.6,
			cursor: 'move',
			update: function() {}
		});

		$('.all-lokasi-berangkat').bind('change', function() {
			var jenis_lokasi = $(this).val();
			$(".lokasi-berangkat-list").val(jenis_lokasi);
		});

		$('.all-lokasi-tujuan').bind('change', function() {
			var jenis_lokasi = $(this).val();
			$(".lokasi-tujuan-list").val(jenis_lokasi);
		});

		$('.show-double').bind('click', function() {
			var internal_id = '<?=$internal_id?>';
			var auditor_id  = $(this).attr("id");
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
		});
	});
</script>