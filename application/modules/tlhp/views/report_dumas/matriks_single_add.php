<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
<?php
if ($detail) 
{
	$tanggal_aduan = $detail->tanggal_aduan;
	$eselon_id     = $detail->eselon_id;
	$satker_id     = $detail->satker_id;
}
else
{
	$tanggal_aduan = date('Y-m-d');
	$eselon_id     = $users->eselon_id;
	$satker_id     = $users->satker_id;
}
?>
<section class="content ffRoboto fs14">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-edit"></i> Form <?= $toolbar_title ?></h3>
					</div>
					<div class="card-body">
						<div class="form-group row">
							<label class="col-sm-2 col-form-label">Tanggal Aduan</label>
							<div class="col-sm-2">
								<div class="input-group date" id="tanggal-pengaduan" data-target-input="nearest">
									<input type="text" value="<?=$tanggal_aduan?>" name="tanggal_aduan" class="form-control form-control-sm datetimepicker-input tanggal-pengaduan" data-target="#tanggal-pengaduan" placeholder="Tanggal Pengaduan"/>
									<div class="input-group-append" data-target="#tanggal-pengaduan" data-toggle="datetimepicker">
										<div class="input-group-text">
											<i class="fa fa-calendar-alt"></i>
										</div>
									</div>
								</div>
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row">
							<label class="col-sm-2 col-form-label">Materi</label>
							<div class="col-sm-10">
								<textarea class="form-control form-control-sm" rows="5" name="materi_aduan" placeholder="Materi"><?=$detail->materi_aduan?></textarea>
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row">
							<label class="col-sm-2 col-form-label">Penyebab Aduan</label>
							<div class="col-sm-10">
								<textarea class="form-control form-control-sm" rows="5" name="penyebab_aduan" placeholder="Penhyebab Aduan"><?=$detail->penyebab_aduan?></textarea>
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row">
							<label class="col-sm-2 col-form-label">Jenis Aduan</label>
							<div class="col-sm-3">
								<?= str_replace(array("\r", "\n"), '', form_dropdown('jenis_aduan_id', $list_jenis, $detail->jenis_aduan_id, '', "class='form-control form-control-sm select2' style='width:100%;' required")) ?>
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row">
							<label class="col-sm-2 col-form-label">Kategori Aduan</label>
							<div class="col-sm-3">
								<?= str_replace(array("\r", "\n"), '', form_dropdown('kategori_aduan_id', $list_kategori, $detail->kategori_aduan_id, '', "class='form-control form-control-sm select2' style='width:100%;' required")) ?>
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row">
							<label class="col-sm-2 col-form-label">Posisi / Status Aduan</label>
							<div class="col-sm-2">
								<?= str_replace(array("\r", "\n"), '', form_dropdown('status_aduan', $list_status, $detail->status_aduan, '', "class='form-control form-control-sm select2' style='width:100%;' required")) ?>
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row">
							<label class="col-sm-2 col-form-label">Hasil Penanganan</label>
							<div class="col-sm-10">
								<textarea class="form-control form-control-sm" rows="5" name="hasil_penanganan" placeholder="Hasil Penanganan"><?=$detail->hasil_penanganan?></textarea>
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row">
							<label class="col-sm-2 col-form-label">Tanggapan Pengadu</label>
							<div class="col-sm-10">
								<textarea class="form-control form-control-sm" rows="5" name="tanggapan_pengadu" placeholder="Tanggapan Pengadu"><?=$detail->tanggapan_pengadu?></textarea>
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row">
							<div class="col-sm-6">
								<a href="<?=site_url().'tlhp/report_dumas/matriks'?>" class="btn btn-sm btn-danger" style="width: 100%;">Kembali</a>
							</div>
							<div class="col-sm-6">
								<input type="hidden" class="form-control form-control-sm" name="id_aduan" value="<?=$detail->id?>">
								<input type="hidden" name="eselon_id" value="<?=$eselon_id?>">
								<input type="hidden" name="satker_id" value="<?=$satker_id?>">
								<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-sm btn-success" name="submit" value="submit" style="width: 100%;">Simpan</button>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<?php echo form_close() ?>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function() {
		$('.select2').select2();
		$('#tanggal-pengaduan').datetimepicker({
			format: 'Y-MM-DD'
		});
	});
</script>