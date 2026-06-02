<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-perencaan-add"'); ?>
<div class="modal fade" id="form-perencanaan-add-modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fs18 fw200 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<div class="modal-body ffRoboto fs14 p-2">
				<div class="col-lg-12">
					<div class="form-group row mb-2">
						<label class="col-sm-3 fw200 col-form-label">Tahun / Kategori</label>
						<div class="col-sm-2">
							<input type="text" name="tahun" id="tahun" class="form-control form-control-sm" value="<?php if ($detail) { echo $detail->tahun; } else { echo $tahun; } ?>" readonly>
						</div>
						<div class="col-sm-2">
							<?=form_dropdown('kategori',$list_kategori,set_value('kategori',isset($default['kategori']) ? $default['kategori'] : $kategori),'', "id='kategori' class='form-control-sm select3' required")?>
						</div>
					</div>
				</div>
				<div class="col-lg-12">
					<div class="form-group row mb-2">
						<label class="col-sm-3 fw200 col-form-label">Unit Kerja / Satuan Kerja / Tim Kerja</label>
						<div class="col-sm-3">
							<input type="text" name="unit_kerja" class="form-control form-control-sm" value="INSPEKTORAT JENDERAL KEMENTRANS" readonly>
						</div>
						<div class="col-sm-3">
							<?=form_dropdown('pelaksana_id',$list_pelaksana,set_value('pelaksana_id',isset($default['pelaksana_id']) ? $default['pelaksana_id'] : $pelaksana_id),'', "id='satuan_kerja' class='form-control-sm select3' required")?>
						</div>
						<div class="col-sm-3">
							<?=form_dropdown('pelaksana_bidang_id',$list_tim_kerja,set_value('pelaksana_bidang_id',isset($default['pelaksana_bidang_id']) ? $default['pelaksana_bidang_id'] : $pelaksana_bidang_id),'', "id='tim_kerja' class='form-control-sm select3' required")?>
						</div>
					</div>
				</div>
				<div class="col-lg-12">
					<div class="form-group row mb-2">
						<label class="col-sm-3 fw200 col-form-label">Tipe Penugasan</label>
						<div class="col-sm-5">
							<?=form_dropdown('tipe_id',$list_tipe,set_value('tipe_id',isset($default['tipe_id']) ? $default['tipe_id'] : $detail->tipe_id),'', "id='tipe_penugasan' class='form-control-sm select3' required")?>
						</div>
					</div>
				</div>
				<div class="col-lg-12">
					<div class="form-group row mb-2">
						<label class="col-sm-3 fw200 col-form-label">Rencana Alokasi Anggaran</label>
						<div class="col-sm-3">
							<input type="number" class="form-control form-control-sm" name="anggaran_nominal" placeholder="Isian nominal anggaran" value="<?=$detail->anggaran_nominal * 1?>" <?php if ($action == 'detail') { echo 'disabled'; } ?>>
						</div>
					</div>
				</div>
				<div class="col-lg-12">
					<div class="form-group row mb-2">
						<label class="col-sm-3 fw200 col-form-label">Rencana Mulai Penugasan</label>
						<div class="col-sm-3">
							<div class="input-group date" id="start_date" data-target-input="nearest">
								<input type="text" value="<?php if ($detail) { echo $detail->start_date; } else { echo date($tahun.'-m-d'); } ?>" name="start_date" class="form-control form-control-sm datetimepicker-input" data-target="#start_date" placeholder="Tanggal penugasan awal" required <?php if ($action == 'detail') { echo 'disabled'; } ?>/>
								<div class="input-group-append" data-target="#start_date" data-toggle="datetimepicker">
									<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
								</div>
							</div>
						</div>
						<div class="col-sm-1 text-center">
							<center>
								<span>s.d.</span>
							</center>
						</div>
						<div class="col-sm-3">
							<div class="input-group date" id="end_date" data-target-input="nearest">
								<input type="text" value="<?php if ($detail) { echo $detail->end_date; } else { echo date($tahun.'-m-d'); } ?>" name="end_date" class="form-control form-control-sm datetimepicker-input" data-target="#end_date" placeholder="Tanggal penugasan akhir" required <?php if ($action == 'detail') { echo 'disabled'; } ?>/>
								<div class="input-group-append" data-target="#end_date" data-toggle="datetimepicker">
									<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-12">
					<div class="form-group row mb-2">
						<label class="col-sm-3 fw200 col-form-label">Rencana Penerbitan Laporan</label>
						<div class="col-sm-3">
							<div class="input-group date" id="start_date_laporan" data-target-input="nearest">
								<input type="text" value="<?=$detail->start_date_laporan?>" name="start_date_laporan" class="form-control form-control-sm datetimepicker-input" data-target="#start_date_laporan" placeholder="Tanggal pelaporan awal" <?php if ($action == 'detail') { echo 'disabled'; } ?>/>
								<div class="input-group-append" data-target="#start_date_laporan" data-toggle="datetimepicker">
									<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
								</div>
							</div>
						</div>
						<div class="col-sm-1 text-center">
							<center>
								<span>s.d.</span>
							</center>
						</div>
						<div class="col-sm-3">
							<div class="input-group date" id="end_date_laporan" data-target-input="nearest">
								<input type="text" value="<?=$detail->end_date_laporan?>" name="end_date_laporan" class="form-control form-control-sm datetimepicker-input" data-target="#end_date_laporan" placeholder="Tanggal pelaporan akhir" <?php if ($action == 'detail') { echo 'disabled'; } ?>/>
								<div class="input-group-append" data-target="#end_date_laporan" data-toggle="datetimepicker">
									<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="col-lg-12">
					<h6 class="p-2 fw800 fs14" style="background: beige;font-family: system-ui;"><i class="fa fa-angle-double-right"></i> Mapping Program Kerja</h6>
				</div>
				<div class="col-lg-12">
					<div class="form-group row mb-2">
						<label class="col-sm-3 fw200 col-form-label">Program</label>
						<div class="col-sm-1">
							<input type="text" name="kode_program" class="form-control form-control-sm" value="<?php if ($detail) { echo $detail->kode_program; } else { echo $kode_program; } ?>" readonly>
						</div>
						<div class="col-sm-3">
							<input type="text" name="uraian_program" class="form-control form-control-sm" value="<?php if ($detail) { echo $detail->uraian_program; } else { echo $uraian_program; } ?>" readonly>
						</div>
					</div>
				</div>
				<div class="col-lg-12">
					<div class="form-group row mb-2">
						<label class="col-sm-3 fw200 col-form-label">Kegiatan</label>
						<div class="col-sm-1">
							<input type="text" name="kode_kegiatan" class="form-control form-control-sm" value="<?php if ($detail) { echo $detail->kode_kegiatan; } else { echo $kode_kegiatan; } ?>" readonly>
						</div>
						<div class="col-sm-5">
							<input type="text" name="uraian_kegiatan" class="form-control form-control-sm" value="<?php if ($detail) { echo $detail->uraian_kegiatan; } else { echo $uraian_kegiatan; } ?>" readonly>
						</div>
					</div>
				</div>
				<div class="col-lg-12">
					<div class="form-group row mb-2">
						<label class="col-sm-3 fw200 col-form-label">KRO (Klasifikasi Rincian Output)</label>
						<div class="col-sm-1">
							<input type="text" name="kode_output" class="form-control form-control-sm" value="<?php if ($detail) { echo $detail->kode_output; } else { echo $kode_output; } ?>" readonly>
						</div>
						<div class="col-sm-3">
							<input type="text" name="uraian_output" class="form-control form-control-sm" value="<?php if ($detail) { echo $detail->uraian_output; } else { echo $uraian_output; } ?>" readonly>
						</div>
					</div>
				</div>
				<div class="col-lg-12">
					<div class="form-group row mb-2">
						<label class="col-sm-3 fw200 col-form-label">RO (Rincian Output)</label>
						<div class="col-sm-1">
							<input type="text" name="kode_suboutput" class="form-control form-control-sm" value="<?php if ($detail) { echo $detail->kode_rincian_output; } else { echo $kode_suboutput; } ?>" readonly>
						</div>
						<div class="col-sm-7">
							<input type="text" name="uraian_suboutput" class="form-control form-control-sm" value="<?php if ($detail) { echo $detail->rincian_output; } else { echo $uraian_suboutput; } ?>" readonly>
						</div>
					</div>
				</div>
				<div class="col-lg-12">
					<div class="form-group row mb-2">
						<label class="col-sm-3 fw200 col-form-label">Komponen (Detail RO)</label>
						<div class="col-sm-1">
							<input type="text" name="kode_komponen" class="form-control form-control-sm" value="<?php if ($detail) { echo $detail->kode_detail_ro; } else { echo $kode_komponen; } ?>" readonly>
						</div>
						<div class="col-sm-8">
							<input type="text" name="uraian_komponen" class="form-control form-control-sm" value="<?php if ($detail) { echo $detail->detail_ro; } else { echo $uraian_komponen; } ?>" readonly>
						</div>
					</div>
				</div>
				<div class="col-lg-12">
					<div class="form-group row mb-2">
						<label class="col-sm-3 fw200 col-form-label">Sub Komponen (Sub Detail RO)</label>
						<div class="col-sm-1">
							<input type="text" name="kode_subkomponen" class="form-control form-control-sm" value="<?php if ($detail) { echo $detail->kode_sub_detail_ro; } else { echo $kode_subkomponen; } ?>" readonly>
						</div>
						<div class="col-sm-6">
							<input type="text" name="uraian_subkomponen" class="form-control form-control-sm" value="<?php if ($detail) { echo $detail->sub_detail_ro; } else { echo $uraian_subkomponen; } ?>" readonly>
						</div>
					</div>
				</div>
				<!-- <div class="col-lg-12">
					<div class="form-group row mb-2">
						<label class="col-sm-3 fw200 col-form-label">Indikator RO</label>
						<div class="col-sm-9">
							<?=form_dropdown('indikator_ro',$list_indikator_ro,set_value('indikator_ro',isset($default['indikator_ro']) ? $default['indikator_ro'] : $detail->indikator_ro),'', "id='indikator_ro' class='form-control-sm select3'")?>
						</div>
					</div>
				</div> -->
				<div class="col-lg-12">
					<div class="form-group row mb-2">
						<label class="col-sm-3 fw200 col-form-label">Referensi Risiko Mitra</label>
						<div class="col-sm-9">
							<?=form_dropdown('risiko_mitra_id',$list_risiko_mitra,set_value('risiko_mitra_id',isset($default['risiko_mitra_id']) ? $default['risiko_mitra_id'] : $detail->risiko_mitra_id),'', "id='risiko_mitra_id' class='form-control-sm select3'")?>
						</div>
						<div class="col-sm-3">
							&nbsp;
						</div>
						<div class="col-sm-9 mt-1">
							<textarea name="risiko_mitra_uraian" id="risiko_mitra_uraian" rows="3" class="form-control form-control-sm" placeholder="Isian kejadian risiko mitra" <?php if ($action == 'detail') { echo 'disabled'; } else { echo 'readonly'; } ?>><?php if ($detail) { echo $detail->risiko_mitra_uraian; } else { echo $risiko_mitra_uraian; } ?></textarea>
						</div>
					</div>
				</div>
				<div class="col-lg-12">
					<div class="form-group row mb-2">
						<label class="col-sm-3 fw200 col-form-label">Referensi Potensi PKPT</label>
						<div class="col-sm-9">
							<textarea name="risiko_mitra_potensi" id="risiko_mitra_potensi" rows="5" class="form-control form-control-sm" placeholder="Referensi potensi PKPT" <?php if ($action == 'detail') { echo 'disabled'; } ?>><?php if ($detail) { echo $detail->risiko_mitra_potensi; } else { echo $risiko_mitra_potensi; } ?></textarea>
						</div>
					</div>
				</div>
				<div class="col-lg-12">
					<div class="form-group row mb-2">
						<label class="col-sm-3 fw200 col-form-label">Rincian Tahapan</label>
						<div class="col-sm-9">
							<textarea name="rincian_tahapan" class="form-control form-control-sm tiny-textarea" placeholder="Isian rincian tahapan" <?php if ($action == 'detail') { echo 'disabled'; } ?>><?php if ($detail) { echo $detail->rincian_tahapan; } else { echo $rincian_tahapan; } ?></textarea>
						</div>
					</div>
				</div>
				<div class="col-lg-12">
					<div class="form-group row mb-2">
						<label class="col-sm-3 fw200 col-form-label">Tujuan</label>
						<div class="col-sm-9">
							<textarea name="tujuan" class="form-control form-control-sm" placeholder="Isian tujuan" <?php if ($action == 'detail') { echo 'disabled'; } ?>><?php if ($detail) { echo $detail->tujuan; } else { echo $tujuan; } ?></textarea>
						</div>
					</div>
				</div>
				<div class="col-lg-12">
					<div class="form-group row mb-2">
						<label class="col-sm-3 fw200 col-form-label">Output/Produk/Hasil</label>
						<div class="col-sm-9">
							<textarea name="output" class="form-control form-control-sm" placeholder="Isian output" <?php if ($action == 'detail') { echo 'disabled'; } ?>><?php if ($detail) { echo $detail->output; } else { echo $output; } ?></textarea>
						</div>
					</div>
				</div>
				<div class="col-lg-12">
					<h6 class="p-2 fw800 fs14" style="background: beige;font-family: system-ui;"><i class="fa fa-angle-double-right"></i> Mapping Risiko</h6>
				</div>
				<div class="col-lg-12">
					<div class="form-group row mb-2">
						<label class="col-sm-3 fw200 col-form-label">Indikator PK</label>
						<div class="col-sm-9">
							<?=form_dropdown('indikator_pk',$list_indikator_pk,set_value('indikator_pk',isset($default['indikator_pk']) ? $default['indikator_pk'] : $detail->indikator_pk),'', "id='indikator_pk' class='form-control-sm select3'")?>
						</div>
					</div>
				</div>
				
				<div class="col-lg-12">
					<div class="form-group row mb-2">
						<label class="col-sm-3 fw200 col-form-label">Kejadian Risiko</label>
						<div class="col-sm-9">
							<?=form_dropdown('risiko_id',$list_risiko_satker,set_value('risiko_id',isset($default['risiko_id']) ? $default['risiko_id'] : $detail->risiko_id),'', "id='risiko_id' class='form-control-sm select3'")?>
						</div>
						<div class="col-sm-3">
							&nbsp;
						</div>
						<div class="col-sm-9 mt-1">
							<textarea name="risiko_kejadian" id="risiko_kejadian" rows="3" class="form-control form-control-sm" placeholder="Isian kejadian risiko" <?php if ($action == 'detail') { echo 'disabled'; } ?>><?php if ($detail) { echo $detail->risiko_kejadian; } else { echo $risiko_kejadian; } ?></textarea>
						</div>
					</div>
				</div>
				<div class="col-lg-12">
					<div class="form-group row mb-2">
						<label class="col-sm-3 fw200 col-form-label">Penyebab Risiko</label>
						<div class="col-sm-9">
							<textarea name="risiko_penyebab" id="risiko_penyebab" class="form-control form-control-sm" placeholder="Isian penyebab risiko" <?php if ($action == 'detail') { echo 'disabled'; } ?>><?php if ($detail) { echo $detail->risiko_penyebab; } else { echo $risiko_penyebab; } ?></textarea>
						</div>
					</div>
				</div>
				<div class="col-lg-12">
					<div class="form-group row mb-2">
						<label class="col-sm-3 fw200 col-form-label">Penanganan Risiko</label>
						<div class="col-sm-9">
							<textarea name="risiko_penanganan" id="risiko_penanganan" class="form-control form-control-sm" placeholder="Isian penanganan risiko" <?php if ($action == 'detail') { echo 'disabled'; } ?>><?php if ($detail) { echo $detail->risiko_penanganan; } else { echo $risiko_penanganan; } ?></textarea>
						</div>
					</div>
				</div>
				<div class="col-lg-12">
					<h6 class="p-2 fw800 fs14" style="background: beige;font-family: system-ui;"><i class="fa fa-angle-double-right"></i> Mapping Pelaksana Penugasan</h6>
				</div>
				<div class="col-lg-12">
					<div class="table-responsive" id="form-peserta">
						<table class="table table-striped table-bordered table-sm" width="100%">
							<tr>
								<td align="center" width="4%">No</td>
								<td align="center">Nama</td>
								<td align="center">Posisi</td>
								<td width="3%"><?php if ($action != 'detail') { ?><a class="btn btn-sm btn-success btn-sm action-add" href="#"><i class="fa fa-plus"></i></a><?php } ?></td>
							</tr>
							<?php
							$no = 1;
							if ($detail_auditor) 
							{
								foreach ($detail_auditor as $row) 
								{
									?>
									<tr>
										<td align="center" width="1%"><?=$no++?></td>
										<td><input name="internal_auditor_id[]" id="internal_auditor_id" class="form-control form-control-sm binput1" type="hidden" value="<?=$row->id?>"/><?=str_replace(array("\r", "\n"),'',form_dropdown('auditor_id[]',$list_peserta,$row->auditor_id,'', "class='form-control form-control-sm select3' style='width:100%;' required"))?></td>
										<td><?=str_replace(array("\r", "\n"),'',form_dropdown('posisi_id[]',$list_posisi,$row->posisi_id,'', "class='form-control form-control-sm select3' style='width:100%;' required"))?></td>
										<td><?php if ($action != 'detail') { ?><a class="btn btn-sm btn-danger action-delete" href="#"><i class="fa fa-times"></i></a><?php } ?></td>
									</tr>
									<?php
								}
							}
							?>
						</table>
					</div>
				</div>
			</div>
			<?php 
			if ($action != 'detail') {
				?>
				<div class="modal-footer p-2 ffRoboto justify-content-between">
					<div class="col-sm-12">
						<div class="row">
							<div class="col-sm-6 pl-1">
								<button type="button" class="btn btn-default btn-block fs14" data-dismiss="modal"><i class="fa fa-times"></i> Batal</button>
							</div>
							<div class="col-sm-6 pr-2">
								<?php
								if ($action == 'revisi') {
									?>
									<input type="hidden" class="form-control" name="id" value="<?=$detail->id?>">
									<input type="hidden" class="form-control" name="kode_perencanaan" value="<?=$detail->kode?>">
									<button type="submit" name="submit" value="submit" class="btn btn-danger fs14 btn-block form-perencaan-add-save" onclick="return confirm('Apakah anda yakin rencana ini akan direvisi?');"><img class="dnone form-perencaan-add-loading" src="<?php echo base_url(); ?>loading.gif"> Revisi <i class="fa fa-edit"></i></button>
									<?php
								} else if ($action == 'duplicate') {
									?>
									<input type="hidden" class="form-control" name="id" value="">
									<input type="hidden" class="form-control" name="kode_perencanaan" value="">
									<button type="submit" name="submit" value="submit" class="btn btn-danger fs14 btn-block form-perencaan-add-save" onclick="return confirm('Apakah anda yakin rencana ini akan diduplikasi?');"><img class="dnone form-perencaan-add-loading" src="<?php echo base_url(); ?>loading.gif"> Duplikasi <i class="fa fa-recycle"></i></button>
									<?php
								} else {
									?>
									<input type="hidden" class="form-control" name="id" value="<?=$detail->id?>">
									<input type="hidden" class="form-control" name="kode_perencanaan" value="">
									<button type="submit" name="submit" value="submit" class="btn btn-success fs14 btn-block form-perencaan-add-save" onclick="return confirm('Apakah anda yakin data sudah benar?');"><img class="dnone form-perencaan-add-loading" src="<?php echo base_url(); ?>loading.gif"> <?php if ($detail) { echo 'Ubah'; } else { echo 'Simpan'; } ?> <i class="fa fa-check-circle"></i></button>
									<?php
								}
								?>
							</div>
						</div>
					</div>
				</div>
				<?php
			} else {
				?>
				<div class="modal-footer p-2 ffRoboto justify-content-between">
					<div class="col-sm-12">
						<div class="row">
							<div class="col-sm-12">
								<button type="button" class="btn btn-default btn-block fs14" data-dismiss="modal"><i class="fa fa-times"></i> Tutup</button>
							</div>
						</div>
					</div>
				</div>
				<?php
			}
			?>
		</div>
	</div>
</div>
<?php echo form_close()?>
<script type="text/javascript">
	$(document).ready(function(){
		$("#form-perencanaan-add-modal").modal({
			show:true,
			backdrop:'static'
		});

		$('.select3').select2();

		$('#start_date').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#end_date').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#start_date_laporan').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#end_date_laporan').datetimepicker({
			format: 'Y-MM-DD'
		});

		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('#satuan_kerja').on('change', function() {
			var tahun 		 = $('#tahun').val();
			var pelaksana_id = $(this).val();
			var html  = '<option value="">Pilih Indikator PK</option>';
			var html2 = '<option value="0">Pilih Risiko</option>';
			var html3 = '<option value="0">Pilih Risiko</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/pepka/manajemen/get_indikator_pk')?>",
				dataType: "json",
				data: {
					tahun: tahun,
					pelaksana_id: pelaksana_id,
				},
				success: function(json){
					$.each(json, function(i, value) {
						html +='<option value="'+value.indikator+'">'+value.indikator+'</option>';
					});
					$('#indikator_pk').html(html);
				},
			});

			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/pepka/manajemen/get_risiko_mitra')?>",
				dataType: "json",
				data: {
					tahun: tahun,
					pelaksana_id: pelaksana_id,
				},
				success: function(json){
					$.each(json, function(i, value) {
						html2 +='<option value="'+value.risiko_id+'">['+value.unit_kerja+'] '+value.risiko_nama+' - '+value.risiko_uraian+'</option>';
					});
					$('#risiko_mitra_id').html(html2);
					$('#risiko_mitra_uraian').val('');
					$('#risiko_mitra_potensi').val('');
				},
			});

			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/pepka/manajemen/get_risiko_satker')?>",
				dataType: "json",
				data: {
					tahun: tahun,
					pelaksana_id: pelaksana_id,
				},
				success: function(json){
					$.each(json, function(i, value) {
						html3 +='<option value="'+value.risiko_id+'">['+value.satuan_kerja+'] '+value.risiko_nama+' - '+value.risiko_uraian+'</option>';
					});
					$('#risiko_id').html(html3);
					$('#risiko_kejadian').val('');
					$('#risiko_penyebab').val('');
					$('#risiko_penanganan').val('');
				},
			});
		});

		$('#risiko_mitra_id').on('change', function() {
			var risiko_mitra_id = $(this).val();
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/pepka/manajemen/get_risiko_detail')?>",
				dataType: "json",
				data: {
					risiko_mitra_id: risiko_mitra_id,
				},
				success: function(json){
					if (json == null) {
						$('#risiko_mitra_uraian').val('');
						$('#risiko_mitra_potensi').val('');
					} else {
						$('#risiko_mitra_uraian').val(json.risiko_uraian);
						$('#risiko_mitra_potensi').val(json.potensi_pkpt);
					}
				},
			});
		});

		$('#risiko_id').on('change', function() {
			var risiko_mitra_id = $(this).val();
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/pepka/manajemen/get_risiko_detail')?>",
				dataType: "json",
				data: {
					risiko_mitra_id: risiko_mitra_id,
				},
				success: function(json){
					if (json == null) {
						$('#risiko_kejadian').val('');
						$('#risiko_penyebab').val('');
						$('#risiko_penanganan').val('');
					} else {
						$('#risiko_kejadian').val(json.risiko_uraian);
						$('#risiko_penyebab').val(json.risiko_penyebab);
						$('#risiko_penanganan').val(json.rencana_penanganan);
					}
				},
			});
		});

		tinymce.init({
			selector: '.tiny-textarea',
			plugins: 'print preview paste importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount imagetools textpattern noneditable help charmap quickbars emoticons',
			menubar: 'file edit view insert format tools table help',
			toolbar: 'undo redo | bold italic underline strikethrough | fontselect fontsizeselect formatselect | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview save print | insertfile image media template link anchor codesample | ltr rtl',
			height: 300,
			toolbar_mode: 'sliding',
			setup: function(editor) {
				editor.on('change', function() {
					editor.save();
				});
			}
		});

		$('.action-add').bind('click', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random()*500)+1;
			$('#form-peserta table').append("<tr><td class='countrow' align='center'>#</td><td><?=str_replace(array("\r", "\n"),'',form_dropdown('auditor_id[]',$list_peserta,'','', "class='form-control form-control-sm binput1' style='width:100%;' required"))?></td><td><?=str_replace(array("\r", "\n"),'',form_dropdown('posisi_id[]',$list_posisi,'','', "class='form-control form-control-sm binput2' style='width:100%;' required"))?></td><td><a class='btn btn-sm btn-danger action-delete' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$('#form-peserta table tr:last').find('.binput1').attr('id','binput1-'+bcount);
			$('#form-peserta table tr:last').find('.binput2').attr('id','binput2-'+bcount);
			$("#binput1-"+bcount).select2();
			$("#binput2-"+bcount).select2();
			nomorCounter();
		});	

		$("#form-peserta").delegate("a.action-delete", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-peserta table tr').length>1){
				if ( trdel.find('.binput1').val()) {
					var setuju = confirm('Anda Yakin Menghapus Data?');
					if(setuju==true)
					{
						trdel.closest("tr").remove();
						nomorCounter();
					}
				} 
				else 
				{
					trdel.closest("tr").remove();
					nomorCounter();
				}
			}
		});	

		function nomorCounter(){
			$('#form-peserta table tr td.countrow').each(function(index) {
				var rowIndex = $(this).parent().index('#form-peserta table tr');
				$(this).html(rowIndex);
			});
		}

		nomorCounter();

		$("#form-perencaan-add").on("submit", function(e) {
			var form     = $('#form-perencaan-add')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>pepka/manajemen/program_kerja_save';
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
					$('.form-perencaan-add-loading').show(); 
					$('.form-perencaan-add-save').attr('disabled','disabled');
				},
				success: function (dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});

					if (dt.status == 'success') {
						setTimeout(function() {
							loadListPerencanaan(dt.tahun, dt.program, dt.kegiatan, dt.output, dt.suboutput, dt.komponen, dt.subkomponen)
							$('#form-perencanaan-add-modal').modal('hide');
							$('.form-perencaan-add-loading').hide(); 
							$('.form-perencaan-add-save').prop('disabled', false);
						}, 200);
					} else {
						setTimeout(function(){ 
							$('.form-perencaan-add-loading').hide(); 
							$('.form-perencaan-add-save').prop('disabled', false);
						}, 200);
					}
				}
			});
			e.preventDefault();
		});
	});
</script>
