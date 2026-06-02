<style type="text/css">
	.td-valign {
		vertical-align: middle !important;
	}
	.bootstrap-datetimepicker-widget {
		z-index: 99999 !important;
	}
</style>
<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
<section class="content ffRoboto fs14">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-pencil"></i> <?=$toolbar_title?></h3>
						<div class="card-tools">
							<button type="button" class="btn btn-sm btn-primary action-add"><i class="fa fa-plus"></i></button>
						</div>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-sm-12">
								<div class="table-responsive" id="form-matriks" style="overflow:unset;">
									<table class="table table-sm table-bordered mb-0">
										<tr align="center" valign="middle" style="background: #ffd965;">
											<td class="td-valign fw800" width="1%">No</td>
											<td class="td-valign fw800" width="12%">Waktu Penerimaan</td>
											<td class="td-valign fw800" width="12%">Materi</td>
											<td class="td-valign fw800" width="12%">Penyebab Aduan</td>
											<td class="td-valign fw800" width="12%">Jenis Aduan</td>
											<td class="td-valign fw800" width="12%">Kategori Aduan</td>
											<td class="td-valign fw800" width="12%">Posisi / Status Aduan</td>
											<td class="td-valign fw800" width="12%">Hasil Penanganan</td>
											<td class="td-valign fw800" width="12%">Tanggapan Pengadu</td>
											<td class="td-valign fw800">Aksi</td>
										</tr>
										<tr>
											<td class="countrow td-valign" align="center">1</td>
											<td class="td-valign">
												<input name="id_aduan[]" id="id_aduan" class="form-control" type="hidden" value=""/>
												<div class="input-group date" id="tanggal-pengaduan" data-target-input="nearest">
													<input type="text" value="" name="tanggal_aduan[]" class="form-control form-control-sm datetimepicker-input tanggal-pengaduan" data-target="#tanggal-pengaduan" placeholder="Tanggal Pengaduan" required/>
													<div class="input-group-append" data-target="#tanggal-pengaduan" data-toggle="datetimepicker">
														<div class="input-group-text">
															<i class="fa fa-calendar-alt"></i>
														</div>
													</div>
												</div>
											</td>
											<td class="td-valign">
												<textarea class="form-control form-control-sm" name="materi_aduan[]" placeholder="Materi"></textarea>
											</td>
											<td class="td-valign">
												<textarea class="form-control form-control-sm" name="penyebab_aduan[]" placeholder="Penyebab Aduan"></textarea>
											</td>
											<td class="td-valign">
												<?= str_replace(array("\r", "\n"), '', form_dropdown('jenis_aduan_id[]', $list_jenis, '', '', "class='form-control form-control-sm select2' style='width:100%;' required")) ?>
											</td>
											<td class='td-valign'>
												<?= str_replace(array("\r", "\n"), '', form_dropdown('kategori_aduan_id[]', $list_kategori, '', '', "class='form-control form-control-sm select2' style='width:100%;' required")) ?>
											</td>
											<td class='td-valign'>
												<?= str_replace(array("\r", "\n"), '', form_dropdown('status_aduan[]', $list_status, '', '', "class='form-control form-control-sm select2' style='width:100%;' required")) ?>
											</td>
											<td class="td-valign">
												<textarea class="form-control form-control-sm" name="hasil_penanganan[]" placeholder="Hasil Penanganan"></textarea>
											</td>
											<td class="td-valign">
												<textarea class="form-control form-control-sm" name="tanggapan_pengadu[]" placeholder="Tanggapan Pengadu"></textarea>
											</td>
											<td class="td-valign"><a class="btn btn-sm btn-danger action-delete" href="#"><i class="fa fa-times"></i></a></td>
										</tr>
									</table>
								</div>
							</div>
							<div class="col-sm-6">
								<a href="<?=site_url().'tlhp/report_dumas/matriks'?>" class="btn btn-sm btn-danger mt-2" style="width:100%">Kembali</a>
							</div>
							<div class="col-sm-6">
								<input type="hidden" name="eselon_id" value="<?=$users->eselon_id?>">
								<input type="hidden" name="satker_id" value="<?=$users->satker_id?>">
								<button class="btn btn-sm btn-success mt-2" type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?');" name="submit" value="submit" style="width:100%">Simpan</button>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<?php echo form_close()?>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		$('.select2').select2();	

		$('#tanggal-pengaduan').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('.action-add').bind('click', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random() * 500) + 1;
			$('#form-matriks table').append("<tr><td class='countrow td-valign' align='center'>#</td><td class='td-valign'><input name='id_aduan[]' id='id_aduan' class='form-control' type='hidden' value=''/><div class='input-group date' id='tanggal-pengaduan-"+bcount+"' data-target-input='nearest'><input type='text' value='' name='tanggal_aduan[]' class='form-control form-control-sm datetimepicker-input tanggal-pengaduan-"+bcount+"' data-target='#tanggal-pengaduan-"+bcount+"' placeholder='Tanggal Pengaduan'/><div class='input-group-append' data-target='#tanggal-pengaduan-"+bcount+"' data-toggle='datetimepicker'><div class='input-group-text'><i class='fa fa-calendar-alt'></i></div></div></div></td><td class='td-valign'><textarea class='form-control form-control-sm' name='materi_aduan[]' placeholder='Materi'></textarea></td><td class='td-valign'><textarea class='form-control form-control-sm' name='penyebab_aduan[]' placeholder='Penyebab Aduan'></textarea></td><td class='td-valign'><?= str_replace(array("\r", "\n"), '', form_dropdown('jenis_aduan_id[]', $list_jenis, '', '', "class='form-control form-control-sm binput1' style='width:100%;' required")) ?></td><td class='td-valign'><?= str_replace(array("\r", "\n"), '', form_dropdown('kategori_aduan_id[]', $list_kategori, '', '', "class='form-control form-control-sm binput2' style='width:100%;' required")) ?></td><td class='td-valign'><?= str_replace(array("\r", "\n"), '', form_dropdown('status_aduan[]', $list_status, '', '', "class='form-control form-control-sm binput3' style='width:100%;' required")) ?></td><td class='td-valign'><textarea class='form-control form-control-sm' name='hasil_penanganan[]' placeholder='Hasil Penanganan'></textarea></td><td class='td-valign'><textarea class='form-control form-control-sm' name='tanggapan_pengadu[]' placeholder='Tanggapan Pengadu'></textarea></td><td class='td-valign'><a class='btn btn-sm btn-danger action-delete' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$('#form-matriks table tr:last').find('.binput1').attr('id', 'binput1-' + bcount);
			$('#form-matriks table tr:last').find('.binput2').attr('id', 'binput2-' + bcount);
			$('#form-matriks table tr:last').find('.binput3').attr('id', 'binput3-' + bcount);
			$("#binput1-" + bcount).select2();
			$("#binput2-" + bcount).select2();
			$("#binput3-" + bcount).select2();
			$('#tanggal-pengaduan-'+bcount).datetimepicker({
				format: 'Y-MM-DD'
			});
			nomorCounter();
		});

		$("#form-matriks").delegate("a.action-delete", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-matriks table tr').length > 1) {
				if (trdel.find('.binput1').val() || trdel.find('.select2').val()) {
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

		function nomorCounter() {
			$('#form-matriks table tr td.countrow').each(function(index) {
				var rowIndex = $(this).parent().index('#form-matriks table tr');
				$(this).html(rowIndex);
			});
		}

		nomorCounter();
	});
</script>