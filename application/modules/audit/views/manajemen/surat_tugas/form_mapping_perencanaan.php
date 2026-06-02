<?php echo form_open($this->uri->uri_string(), 'id="form-mapping-perencanaan"'); ?>
<div class="row">
	<div class="col-sm-12">
		<h6 class="fw800">
			<span><i class="fa fa-angle-double-right"></i> Formulir Mapping Rencana Kerja Tahunan</span>
		</h6>
	</div>
	<div class="col-sm-12">
		<table class="table mb-0 fs14">
			<tr>
				<td>
					<div class="row">
						<div class="col-sm-12 ffRoboto">
							<div class="card shadow-none border">
								<div class="card-body px-2 py-1">
									<div class="row mt-1 mb-1">
										<div class="col-sm-6">
											<div class="row">
												<div class="col-sm-2">
													<div class="form-group mb-0">
														<?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($default['tahun']) ? $default['tahun'] : $tahun),'', "id='perencanaan_tahun' class='form-control form-control-sm'")?>
													</div>
												</div>
												<div class="col-sm-5">
													<div class="form-group mb-0">
														<?=form_dropdown('pelaksana_id',$list_pelaksana,set_value('pelaksana_id',isset($default['pelaksana_id']) ? $default['pelaksana_id'] : $pelaksana_id),'', "id='perencanaan_pelaksana_id' class='form-control form-control-sm'")?>
													</div>
												</div>
												<div class="col-sm-5">
													<div class="form-group mb-0">
														<?=form_dropdown('pelaksana_bidang_id',$list_tim_kerja,set_value('pelaksana_bidang_id',isset($default['pelaksana_bidang_id']) ? $default['pelaksana_bidang_id'] : $pelaksana_bidang_id),'', "id='perencanaan_pelaksana_bidang_id' class='form-control form-control-sm'")?>
													</div>
												</div>
											</div>
										</div>
										<div class="col-sm-3">
											<input type="hidden" name="internal_id" value="<?=$internal_id?>">
											<input type="hidden" name="internal_plan_id" id="internal_plan_id" value="<?=$header->internal_plan_id?>" required="">
											<button type="button" onclick="loadDetailPenugasan('<?=$internal_id?>')" class="btn btn-sm btn-danger btn-block"><i class="fa fa-times"></i> Batal</button>
										</div>
										<div class="col-sm-3">
											<button type="submit" name="simpan" value="simpan" class="btn btn-sm btn-success btn-block form-mapping-perencanaan-save" onclick="return confirm('Apakah anda yakin data sudah benar?');"><img class="dnone form-mapping-perencanaan-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan <i class="fa fa-check-circle"></i></button>
										</div>
									</div>
								</div>
							</div>
						</div>
						<?php
						if ($header->kode_rencana != '') {
							?>
							<div class="col-sm-12 ffRoboto fs14">
								<table class="table table-bordered table-sm" style="font-family: system-ui;">
									<?php
									if ($header->kode_program != '') {
										?>
										<tr class="bg-aliceblue">
											<td colspan="8"><i class="fa fa-info-circle text-success mx-2"></i>PROGRAM / KEGIATAN / KRO / RO / KOMPONEN / SUB KOMPONEN</td>
										</tr>
										<tr>
											<td colspan="8">
												<b><?=$header->kode_program?><?php if ($header->uraian_program != '') { echo ' - '.$header->uraian_program; } ?></b>
											</td>
										</tr>
										<?php
									}
									?>
									<?php
									if ($header->kode_kegiatan != '') {
										?>
										<tr>
											<td colspan="8" class="text-primary">
												<b><?=$header->kode_program?>.<?=$header->kode_kegiatan?><?php if ($header->uraian_kegiatan != '') { echo ' - '.$header->uraian_kegiatan; } ?></b>
											</td>
										</tr>
										<?php
									}
									?>
									<?php
									if ($header->kode_output != '') {
										?>
										<tr>
											<td colspan="8" class="text-danger">
												<b><?=$header->kode_program?>.<?=$header->kode_kegiatan?>.<?=$header->kode_output?><?php if ($header->uraian_output != '') { echo ' - '.$header->uraian_output; } ?></b>
											</td>
										</tr>
										<?php
									}
									?>
									<?php
									if ($header->kode_suboutput != '') {
										?>
										<tr>
											<td colspan="8">
												<b><?=$header->kode_program?>.<?=$header->kode_kegiatan?>.<?=$header->kode_output?>.<?=$header->kode_suboutput?><?php if ($header->uraian_suboutput != '') { echo ' - '.$header->uraian_suboutput; } ?></b>
											</td>
										</tr>
										<?php
									}
									?>
									<?php
									if ($header->kode_komponen != '') {
										?>
										<tr>
											<td colspan="8">
												<b><?=$header->kode_program?>.<?=$header->kode_kegiatan?>.<?=$header->kode_output?>.<?=$header->kode_suboutput?>.<?=$header->kode_komponen?><?php if ($header->uraian_komponen != '') { echo ' - '.$header->uraian_komponen; } ?></b>
											</td>
										</tr>
										<?php
									}
									?>
									<?php
									if ($header->kode_subkomponen != '') {
										?>
										<tr>
											<td colspan="8">
												<b><?=$header->kode_program?>.<?=$header->kode_kegiatan?>.<?=$header->kode_output?>.<?=$header->kode_suboutput?>.<?=$header->kode_komponen?>.<?=$header->kode_subkomponen?><?php if ($header->uraian_subkomponen != '') { echo ' - '.$header->uraian_subkomponen; } ?></b>
											</td>
										</tr>
										<?php
									}
									?>
									<tr class="bg-aliceblue">
										<td colspan="8"><i class="fa fa-check-circle text-success mx-2"></i>Rencana Program Kerja Yang Dipilih</td>
									</tr>
									<tr class="ffRoboto">
										<td>Tahun</td>
										<td>Periode</td>
										<td>Satuan Kerja / Tim Kerja</td>
										<td>Indikator PK</td>
										<td>Rincian Tahapan</td>
										<td>Anggaran</td>
									</tr>
									<tr class="ffRoboto">
										<td><?=$header->tahun_rencana?></td>
										<td><?php if ($header->start_date_rencana == $header->end_date_rencana) { echo tanggal2($header->start_date_rencana); } else { echo tanggal2($header->start_date_rencana).' s.d. '.tanggal2($header->end_date_rencana); } ?></td>
										<td><?=$header->tim_kerja_rencana?></td>
										<td><?=$header->indikator_pk?></td>
										<td><?=$header->rincian_tahapan?></td>
										<td align="right"><?=rupiah($header->anggaran_nominal)?></td>
									</tr>
								</table>
							</div>
							<?php
						}
						?>
						<div class="col-sm-12 ffRoboto">
							<div class="alert alert-info alert-dismissible fs14">
								<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
								<i class="icon fas fa-info"></i> Untuk mapping PKPT/PKPP, silahkan checklist salah satu rencana kerja pada tabel dibawah.
							</div>
						</div>
						<div class="col-sm-12 ffRoboto">
							<table class="table table-bordered table-hover table-sm fs14" id="datatableRencana">
								<thead>
									<tr class="tb-header-bg">
										<th>#</th>
										<th>Tahun</th>
										<th>Periode</th>
										<th>Satuan Kerja / Tim Kerja</th>
										<th>Indikator PK</th>
										<th>Rincian Tahapan</th>
										<th>Anggaran</th>
										<th>Surat Tugas</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$t_anggaran            = 0;
									$kode_program          = '';
									$kode_kegiatan         = '';
									$kode_output           = '';
									$kode_rincian_output   = '';
									$kode_detail_ro        = '';
									$kode_sub_detail_ro    = '';
									foreach ($result as $row) 
									{
										$t_anggaran += $row->anggaran_nominal * 1;
										$this->db->select("a.*, b.nomor as nomot_st");
										$this->db->from("z_audit_internal a");
										$this->db->join("z_audit_internal_surat_tugas b","a.id = b.internal_id");
										$this->db->where("a.kode",$row->kode);
										$this->db->where("a.deleted",0);
										$surat_tugas = $this->db->get()->result();

										if ($kode_program != $row->kode_program) {
											?>
											<tr>
												<td colspan="2"><b class="ffSystemUi">059.02<?=$row->kode_program?></b></td>
												<td colspan="6"><b class="ffSystemUi"><?=$row->uraian_program?></b></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
											</tr>
											<?php
										}

										if ($kode_kegiatan != $row->kode_kegiatan) {
											?>
											<tr>
												<td colspan="2"><b class="ffSystemUi text-primary"><?=$row->kode_kegiatan?></b></td>
												<td colspan="6"><b class="ffSystemUi text-primary"><?=$row->uraian_kegiatan?></b></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
											</tr>
											<?php
										}

										if ($kode_output != $row->kode_output) {
											?>
											<tr>
												<td colspan="2"><b class="ffSystemUi text-danger">&nbsp;<?=$row->kode_output?></b></td>
												<td colspan="6"><b class="ffSystemUi text-danger"><?=$row->uraian_output?></b></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
											</tr>
											<?php
										}

										if ($kode_rincian_output != $row->kode_rincian_output) {
											?>
											<tr>
												<td colspan="2"><b class="ffSystemUi">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?=$row->kode_rincian_output?></b></td>
												<td colspan="6"><b class="ffSystemUi"><?=$row->rincian_output?></b></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
											</tr>
											<?php
										}

										if ($kode_detail_ro != $row->kode_detail_ro) {
											?>
											<tr>
												<td colspan="2"><b class="ffSystemUi">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?=$row->kode_detail_ro?></b></td>
												<td colspan="6"><b class="ffSystemUi"><?=$row->detail_ro?></b></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
											</tr>
											<?php
										}

										if ($kode_sub_detail_ro != $row->kode_sub_detail_ro) {
											?>
											<tr>
												<td colspan="2"><b class="ffSystemUi">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?=$row->kode_sub_detail_ro?></b></td>
												<td colspan="6"><b class="ffSystemUi"><?=$row->sub_detail_ro?></b></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
												<td class="dnone"></td>
											</tr>
											<?php
										}
										?>
										<tr class="choose-rencana cpointer <?php if ($header->internal_plan_id == $row->id) { echo 'tr-active'; } ?>">
											<td width="1%" align="center"><input type="radio" class="radio" name="kode" value="<?=$row->id?>" style="height: 20px;width: 20px;" <?php if ($header->internal_plan_id == $row->id) { echo 'checked'; } ?>></td>
											<td><?=$row->tahun?></td>
											<td width="10%"><?php if ($row->start_date == $row->end_date) { echo tanggal2($row->start_date); } else { echo tanggal2($row->start_date).' s.d. '.tanggal2($row->end_date); } ?></td>
											<td width="15%"><?=$row->unit_bidang?></td>
											<td><?=$row->indikator_pk?></td>
											<td><?=$row->rincian_tahapan?></td>
											<td align="right"><?=rupiah($row->anggaran_nominal)?></td>
											<td align="center">
												<?php
												if ($surat_tugas) 
												{
													?>
													<span class="badge badge-success fs12"><?=COUNT($surat_tugas)?></span>
													<?php
												}
												else
												{
													?>
													<span class="badge badge-warning fs12">Belum Ada</span>
													<?php
												}
												?>
											</td>
										</tr>
										<?php
										$kode_program           = $row->kode_program;
										$kode_kegiatan          = $row->kode_kegiatan;
										$kode_output            = $row->kode_output;
										$kode_rincian_output    = $row->kode_rincian_output;
										$kode_detail_ro         = $row->kode_detail_ro;
										$kode_sub_detail_ro     = $row->kode_sub_detail_ro;
									}
									?>
								</tbody>
								<tfoot>
									<tr class="tb-header-bg">
										<td colspan="6" align="center">Total Rencana Anggaran</td>
										<td align="right"><?=rupiah($t_anggaran)?></td>
										<td>&nbsp;</td>
									</tr>
								</tfoot>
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
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		// $("#datatableRencana").dataTable({
		// 	"dom": '<"dt-buttons"Bfli>rtp',
		// 	"responsive": false,
		// 	"autoWidth": false,
		// 	"fixedHeader": true,
		// 	"ordering": false,
		// 	"paging": false,
		// 	"info": false,
		// 	"searching": false,
		// 	"buttons": [
		// 		'colvis',
		// 	],
		// });

		$('#form-mapping-perencanaan input').on('change', function() {
			var internal_plan_id = $('input[name=kode]:checked', '#form-mapping-perencanaan').val();
			if (internal_plan_id != '') 
			{
				$("#internal_plan_id").val(internal_plan_id);
			}
			else
			{
				$("#internal_plan_id").val('');
			}
		});

		$('.choose-rencana').on('click', function() {
			$(this).find('input[type=radio]').prop("checked", true).trigger("change");
			$(".choose-rencana").removeClass('tr-active');
			$(this).addClass('tr-active');
		});

		$('#perencanaan_tahun').on('change', function() {
			var internal_id 		= '<?=$internal_id?>';
			var pelaksana_id 		= $('#perencanaan_pelaksana_id').val();
			var pelaksana_bidang_id	= $('#perencanaan_pelaksana_bidang_id').val();
			var tahun 				= $(this).val();
			loadFormPerencanaanMapping(internal_id, pelaksana_id, pelaksana_bidang_id, tahun);
		});

		$('#perencanaan_pelaksana_id').on('change', function() {
			var internal_id 		= '<?=$internal_id?>';
			var pelaksana_id 		= $(this).val();
			var pelaksana_bidang_id = $('#perencanaan_pelaksana_bidang_id').val();
			var tahun				= $('#perencanaan_tahun').val();
			loadFormPerencanaanMapping(internal_id, pelaksana_id, pelaksana_bidang_id, tahun);
		});

		$('#perencanaan_pelaksana_bidang_id').on('change', function() {
			var internal_id 		= '<?=$internal_id?>';
			var pelaksana_id 		= $('#perencanaan_pelaksana_id').val();
			var pelaksana_bidang_id = $(this).val();
			var tahun				= $('#perencanaan_tahun').val();
			loadFormPerencanaanMapping(internal_id, pelaksana_id, pelaksana_bidang_id, tahun);
		});

		$("#form-mapping-perencanaan").on("submit", function(e) {
			var form     = $('#form-mapping-perencanaan')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>audit/manajemen/surat_tugas_mapping_perencanaan_save';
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
					$('.form-mapping-perencanaan-loading').show(); 
					$('.form-mapping-perencanaan-save').attr('disabled','disabled');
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
							$('.form-mapping-perencanaan-loading').hide(); 
							$('.form-mapping-perencanaan-save').prop('disabled', false);;
						}, 200);
					}
					else
					{
						setTimeout(function(){ 
							$('.form-mapping-perencanaan-loading').hide(); 
							$('.form-mapping-perencanaan-save').prop('disabled', false);;
						}, 200);
					}
				}
			});
			e.preventDefault();
		});
	});
</script>