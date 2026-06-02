<?php 
$list_tahun = array(
	'' => 'Pilih Tahun',
	date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
	date('Y') => date('Y'),
	date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
);
?>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-edit"></i> Form <?=$toolbar_title?></h3>
					</div>
					<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
					<div class="card-body">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Tahun</label>
							<div class="col-sm-2">
								<?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($default['tahun']) ? $default['tahun'] : $tahun),'', "id='tahun' class='form-control select2' style='width: 100%;'")?>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Unit Kerja</label>
							<div class="col-sm-3">
								<input type="text" name="unit" id="unit" class="form-control" value="Inspektorat Jenderal" readonly>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Satuan Kerja</label>
							<div class="col-sm-3">
								<?=form_dropdown('unit_id',$list_unit_kerja,set_value('unit_id',isset($default['unit_id']) ? $default['unit_id'] : $unit_id),'', "id='unit_id' class='form-control select2' style='width: 100%;' disabled")?>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Unit Bidang</label>
							<div class="col-sm-3">
								<?=form_dropdown('pelaksana_bidang_id',$list_unit_bidang,set_value('pelaksana_bidang_id',isset($default['pelaksana_bidang_id']) ? $default['pelaksana_bidang_id'] : $pelaksana_bidang_id),'', "id='pelaksana_bidang_id' class='form-control select2' style='width: 100%;required'")?>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Jenis</label>
							<div class="col-sm-4">
								<?=form_dropdown('tipe_id',$list_tipe,set_value('tipe_id',isset($default['tipe_id']) ? $default['tipe_id'] : $detail->tipe_id),'', "id='jenis' class='form-control select2' style='width: 100%;' required")?>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Indikator PK</label>
							<div class="col-sm-9">
								<textarea type="text" class="form-control" name="indikator_pk" placeholder="Indikator PK"><?=$detail->indikator_pk?></textarea>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Kejadian Risiko</label>
							<div class="col-sm-9">
								<textarea type="text" class="form-control" name="risiko_kejadian" placeholder="Kejadian Risiko"><?=$detail->risiko_kejadian?></textarea>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Penyebab Risiko</label>
							<div class="col-sm-9">
								<textarea type="text" class="form-control" name="risiko_penyebab" placeholder="Penyebab Risiko"><?=$detail->risiko_penyebab?></textarea>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Penanganan Risiko</label>
							<div class="col-sm-9">
								<textarea type="text" class="form-control" name="risiko_penanganan" placeholder="Penanganan Risiko"><?=$detail->risiko_penanganan?></textarea>
							</div>
						</div>
						<!-- <hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Risiko</label>
							<div class="col-sm-9">
								<textarea type="text" class="form-control" name="risiko" placeholder="Risiko"><?=$detail->risiko?></textarea>
							</div>
						</div> -->
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Rincian Output</label>
							<div class="col-sm-9">
								<textarea type="text" class="form-control" name="rincian_output" placeholder="Rincian Output"><?=$detail->rincian_output?></textarea>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Indikator RO</label>
							<div class="col-sm-9">
								<textarea type="text" class="form-control" name="indikator_ro" placeholder="Indikator RO"><?=$detail->indikator_ro?></textarea>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Detail RO</label>
							<div class="col-sm-9">
								<textarea type="text" class="form-control" name="detail_ro" placeholder="Detail RO"><?=$detail->detail_ro?></textarea>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Sub Detail RO</label>
							<div class="col-sm-9">
								<textarea type="text" class="form-control" name="sub_detail_ro" placeholder="Sub Detail RO"><?=$detail->sub_detail_ro?></textarea>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Rincian / Tahapan</label>
							<div class="col-sm-9">
								<textarea type="text" class="form-control" name="rincian_tahapan" placeholder="Rincian / Tahapan"><?=$detail->rincian_tahapan?></textarea>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Tujuan</label>
							<div class="col-sm-9">
								<textarea type="text" class="form-control" name="tujuan" placeholder="Tujuan"><?=$detail->tujuan?></textarea>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Pelaksana Penugasan</label>
							<div class="col-sm-12">
								<div class="table-responsive" id="form-peserta">
									<table class="table table-striped table-bordered" width="100%">
										<tr>
											<td align="center" width="4%">#</td>
											<td align="center">Nama</td>
											<td align="center">Posisi</td>
											<td width="3%"><a class="btn btn-sm btn-success btn-sm action-add" href="#"><i class="fa fa-plus"></i></a></td>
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
													<td><input name="internal_auditor_id[]" id="internal_auditor_id" class="form-control binput1" type="hidden" value="<?=$row->id?>"/><?=str_replace(array("\r", "\n"),'',form_dropdown('auditor_id[]',$list_peserta,$row->auditor_id,'', "class='form-control select2' style='width:100%;' required"))?></td>
													<td><?=str_replace(array("\r", "\n"),'',form_dropdown('posisi_id[]',$list_posisi,$row->posisi_id,'', "class='form-control select2' style='width:100%;' required"))?></td>
													<td><a class="btn btn-sm btn-danger action-delete" href="#"><i class="fa fa-times"></i></a></td>
												</tr>
												<?php
											}
										}
										?>
									</table>
								</div>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Anggaran</label>
							<div class="col-sm-4">
								<input type="number" class="form-control" name="anggaran_nominal" placeholder="Anggaran" value="<?=$detail->anggaran_nominal * 1?>">
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Rencana Mulai Penugasan</label>
							<div class="col-sm-4">
								<div class="input-group date" id="start_date" data-target-input="nearest">
									<input type="text" value="<?=$start_date?>" name="start_date" class="form-control datetimepicker-input" data-target="#start_date" />
									<div class="input-group-append" data-target="#start_date" data-toggle="datetimepicker">
										<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
									</div>
								</div>
							</div>
							<div class="col-sm-1" style="align-self: center;">
								<center>
									<span>s/d</span>
								</center>
							</div>
							<div class="col-sm-4">
								<div class="input-group date" id="end_date" data-target-input="nearest">
									<input type="text" value="<?=$end_date?>" name="end_date" class="form-control datetimepicker-input" data-target="#end_date" />
									<div class="input-group-append" data-target="#end_date" data-toggle="datetimepicker">
										<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
									</div>
								</div>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Rencana Penerbitan Laporan</label>
							<div class="col-sm-4">
								<div class="input-group date" id="start_date_laporan" data-target-input="nearest">
									<input type="text" value="<?=$start_date_laporan?>" name="start_date_laporan" class="form-control datetimepicker-input" data-target="#start_date_laporan" />
									<div class="input-group-append" data-target="#start_date_laporan" data-toggle="datetimepicker">
										<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
									</div>
								</div>
							</div>
							<div class="col-sm-1" style="align-self: center;">
								<center>
									<span>s/d</span>
								</center>
							</div>
							<div class="col-sm-4">
								<div class="input-group date" id="end_date_laporan" data-target-input="nearest">
									<input type="text" value="<?=$end_date_laporan?>" name="end_date_laporan" class="form-control datetimepicker-input" data-target="#end_date_laporan" />
									<div class="input-group-append" data-target="#end_date_laporan" data-toggle="datetimepicker">
										<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
									</div>
								</div>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<div class="col-sm-6">
								<button type="button" id="back" class="btn btn-default" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-arrow-left"></i> Kembali</button>
							</div>
							<div class="col-sm-6">
								<input type="hidden" class="form-control" name="pelaksana_id" value="<?=$unit_id?>">
								<input type="hidden" class="form-control" name="internal_id" value="<?=$detail->id?>">
								<input type="hidden" class="form-control" name="kategori" value="<?=$kategori?>">
								<?php
								if ($detail->id) 
								{
									?>
									<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-block bg-gradient-navy" name="submit" value="submit" style="width: 100%;"><i class="fa fa-pencil-alt"></i> Ubah</button>
									<?php
								}
								else
								{
									?>
									<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-block bg-gradient-navy" name="submit" value="submit" style="width: 100%;"><i class="fa fa-check"></i> Simpan</button>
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
	$(document).ready(function () {
		$('.select2').select2();	
		$("#binput1").select2();
		$("#binput2").select2();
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
		// $('.textarea').summernote()

		$('.action-add').bind('click', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random()*500)+1;
			$('#form-peserta table').append("<tr><td class='countrow'>#</td><td><?=str_replace(array("\r", "\n"),'',form_dropdown('auditor_id[]',$list_peserta,'','', "class='form-control binput1' style='width:100%;' required"))?></td><td><?=str_replace(array("\r", "\n"),'',form_dropdown('posisi_id[]',$list_posisi,'','', "class='form-control binput2' style='width:100%;' required"))?></td><td><a class='btn btn-sm btn-danger action-delete' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$('#form-peserta table tr:last').find('.binput1').attr('id','binput1-'+bcount);
			$('#form-peserta table tr:last').find('.binput2').attr('id','binput2-'+bcount);
			$("#binput1-"+bcount).select2();
			$("#binput2-"+bcount).select2();
			nomorCounter();
		});	
		$("#form-peserta").delegate("a.action-delete", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-peserta table tr').length>2){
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

		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/transaksi/perencanaan_detail/<?=base64_encode($unit_id)?>/<?=base64_encode($tahun)?>");
		});	
	});
</script>