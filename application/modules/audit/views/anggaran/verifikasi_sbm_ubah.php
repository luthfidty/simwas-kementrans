<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<?php 
$list_tahun = array(
	'' => 'Pilih Tahun',
	date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
	date('Y') => date('Y'),
	date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
);
?>
<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header bg-navy">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-12">
						<table align="center" class="table table-bordered table-striped table-sm">
							<tr style="background: #00112336;">
								<td colspan="8" align="center">
									<strong>SURAT TUGAS</strong>
									<br>
									<span>
										<b style="color:green;cursor:pointer;"><?=$surat_tugas->nomor?></b>
									</span>
								</td>
							</tr>
							<?php
							if(trim($header->menimbang) != "")
							{
								?>
								<tr style="font-size: 14px;">
									<td align="center" valign="top" width="1%"><i class="ion-ios-copy-outline"></i></td>
									<td valign="top" width="10%">Menimbang</td>
									<td align="center" valign="top" width="2%">:</td>
									<td colspan="4"><?=$header->menimbang?></td>
								</tr>
								<?php
							}
							?>
							<tr style="font-size: 14px;">
								<td align="center" valign="top" width="1%"><i class="ion-flag"></i></td>
								<td valign="top" width="10%">Dasar</td>
								<td align="center" valign="top" width="2%">:</td>
								<td colspan="4"><?=$header->dasar?></td>
							</tr>
							<tr style="font-size: 14px;">
								<td align="center" valign="top" width="1%"><i class="ion-arrow-swap"></i></td>
								<td valign="top">Untuk</td>
								<td align="center" valign="top">:</td>
								<td colspan="4" valign="top"><?=$header->tugas?></td>
							</tr>
							<tr style="font-size: 14px;">
								<td align="center" valign="top" width="1%"><i class="ion-clipboard"></i></td>
								<td valign="top">Pelaksana Penugasan</td>
								<td align="center" valign="top">:</td>
								<td colspan="4" valign="top">
									<?php
									if ($detail->tipe_pengawasan == 'Audit') { $bg_tipe = '#001F3F'; } else if ($detail->tipe_pengawasan == 'Reviu') { $bg_tipe = '#605ca8'; } else if ($detail->tipe_pengawasan == 'Evaluasi') { $bg_tipe = '#0073b7'; } else if ($detail->tipe_pengawasan == 'Pemantauan/Monitoring') { $bg_tipe = '#F012BE'; } else if ($detail->tipe_pengawasan == 'Non Audit') { $bg_tipe = '#00a65a'; } else if ($detail->tipe_pengawasan == 'Pengawasan Lainnya') { $bg_tipe = '#FF851B'; } else { $bg_tipe = '#777'; }
									?>
									<span class="badge badge-secondary" style="font-weight: 500;font-size: small;background: <?=$bg_tipe?>"><i class="fas fa-tags"></i> <?=$detail->tipe_pengawasan?></span>
									<br>
									<i class="ion-clipboard"></i> <?=$detail->sub_tipe_pengawasan?>
									<br>
									<i class="ion-radio-waves" style="color: green;"></i> <?=$detail->pelaksana?>
									<br>
									<i class="ion-android-calendar"></i> <?=tanggal2($detail->start_date)?> s/d <?=tanggal2($detail->end_date)?>
									<br>
									<i class="ion-social-usd" style="color: green;"></i> <?php if ($detail->jenis_anggaran == 1) { echo "Anggaran Itjen"; } else { echo "Anggaran Non Itjen"; } ?>
									<br>
									<i class="ion-android-pin" style="color: orange"></i> <?=$detail->provinsi.', '.$detail->lokasi?>
								</td>
							</tr>
						</table>
					</div>
					<div class="col-12">
						<hr style="border-top: 1px dashed #c1c1c1;margin: 0;">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Tahun Anggaran</label>
							<label class="col-sm-9 col-form-label">Judul Kegiatan</label>
							<div class="col-sm-3">
								<?=form_dropdown('tahun_anggaran',$list_tahun,set_value('tahun_anggaran',isset($default['tahun_anggaran']) ? $default['tahun_anggaran'] : $header_spd->tahun_anggaran),'', "id='tahun_anggaran' class='form-control select2' style='width: 100%;' required")?>
							</div>
							<div class="col-sm-9">
								<textarea type="text" class="form-control textarea" name="keterangan" placeholder="Judul Kegiatan / Keterangan" required><?=$header_spd->keterangan?></textarea>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-4 col-form-label">Kode SPD</label>
							<label class="col-sm-4 col-form-label">Nomor SPD</label>
							<label class="col-sm-4 col-form-label">MAK</label>
							<div class="col-sm-4">
								<input type="text" class="form-control" name="kode_spd" id="kode_spd" value="<?=$header_spd->kode_spd?>" placeholder="Kode SPD">
							</div>
							<div class="col-sm-4">
								<input type="text" class="form-control" name="nomor_spd" id="nomor_spd" value="<?=$header_spd->nomor_spd?>" placeholder="Nomor SPD">
							</div>
							<div class="col-sm-4">
								<input type="text" class="form-control" name="mak" id="mak" value="<?=$header_spd->mak?>" placeholder="MAK">
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<div class="col-sm-6">
								<button type="button" class="btn btn-default" data-dismiss="modal" style="width: 100%;">Close</button>
							</div>
							<div class="col-sm-6">
								<input type="hidden" class="form-control" name="internal_id" value="<?=$internal_id?>">
								<input type="hidden" class="form-control" name="id" value="<?=$id?>">
								<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-block bg-gradient-navy" name="submit" value="submit" style="width: 100%;"><i class="fa fa-pencil-alt"></i> Ubah</button>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php echo form_close()?>
<script type="text/javascript">
	$(document).ready(function () {
		$("#form_modal").modal({
			show:true,
			backdrop:'static'
		});

		$('.select2').select2({
			dropdownParent: $('#form_modal') 
		});

		$('#start_date').datetimepicker({
			format: 'Y-MM-DD'
		});
		$('#end_date').datetimepicker({
			format: 'Y-MM-DD'
		});
	});
</script>