<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/css/fileinput.css" media="all" rel="stylesheet" type="text/css"/>
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.css" media="all" rel="stylesheet" type="text/css"/>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/piexif.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/sortable.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/fileinput.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/fr.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/es.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/fas/theme.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.js" type="text/javascript"></script>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-lg ffRoboto fs14">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h6>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-upload" '); ?>
			<div class="modal-body">
				<div class="form-group row">
					<div class="col-sm-6">
						<table class="table table-sm table-bordered fs14 ffRoboto mb-0">
							<tr style="background: aliceblue;">
								<td colspan="3" align="center">Data Peminjam</td>
							</tr>
							<tr>
								<td>Nama</td>
								<td width="1%">:</td>
								<td><?=$data_peminjaman->pegawai_nama?></td>
							</tr>
							<tr>
								<td>NIP</td>
								<td width="1%">:</td>
								<td><?=$data_peminjaman->pegawai_nip?></td>
							</tr>
							<tr>
								<td>Jabatan</td>
								<td width="1%">:</td>
								<td><?=$data_peminjaman->pegawai_jabatan?></td>
							</tr>
							<tr>
								<td>Tanggal Peminjaman</td>
								<td width="1%">:</td>
								<td><?=tanggal2($data_peminjaman->tanggal_peminjaman)?></td>
							</tr>
							<tr>
								<td>Tanggal Pengembalian</td>
								<td width="1%">:</td>
								<td><?=tanggal2($data_peminjaman->tanggal_pengembalian)?></td>
							</tr>
							<tr>
								<td>Tanggal Pengambilan</td>
								<td width="1%">:</td>
								<td><?=tanggal2($data_peminjaman->tanggal_pengambilan)?></td>
							</tr>
						</table>
					</div>
					<div class="col-sm-6">
						<table class="table table-sm table-bordered fs14 ffRoboto mb-0">
							<tr style="background: aliceblue;">
								<td colspan="3" align="center">Data Aset</td>
							</tr>
							<tr>
								<td width="30%">NUP</td>
								<td width="1%">:</td>
								<td><?=$detail->nup?></td>
							</tr>
							<tr>
								<td>Kode</td>
								<td width="1%">:</td>
								<td><?=$detail->kode_barang?></td>
							</tr>
							<tr>
								<td>Nama</td>
								<td width="1%">:</td>
								<td><?=$detail->nama_barang?></td>
							</tr>
							<tr>
								<td>Merk</td>
								<td width="1%">:</td>
								<td><?=$detail->merk?></td>
							</tr>
							<tr>
								<td>Sub Kelompok</td>
								<td width="1%">:</td>
								<td><?=$detail->kelompok?></td>
							</tr>
							<tr>
								<td>Kondisi</td>
								<td width="1%">:</td>
								<td><?=$detail->kondisi?></td>
							</tr>
						</table>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-12">Foto Bukti Penyerahan</label>
					<div class="col-sm-12">
						<div class="file-loading">
							<input name="files[]" data-show-upload="false" class="file" type="file" accept="image/png, image/gif, image/jpeg, image/jpg" multiple data-min-file-count="0" data-theme="fas">
						</div>
					</div>
				</div>
				<div class="form-group row mb-0">
					<label class="col-sm-12">Checklist Penyerahan</label>
					<div class="col-sm-12 mb-2">
						<div class="icheck-primary d-inline">
							<input type="checkbox" name="jenis[]" value="KUNCI" id="kunci-mobil">
							<label for="kunci-mobil">Kunci Mobil</label>
						</div>
					</div>
					<div class="col-sm-12 mb-2">
						<div class="icheck-primary d-inline">
							<input type="checkbox" name="jenis[]" value="STNK" id="stnk-mobil">
							<label for="stnk-mobil">STNK</label>
						</div>
					</div>
					<div class="col-sm-12 mb-0">
						<div class="icheck-primary d-inline">
							<input type="checkbox" name="jenis[]" value="KARTU KREDIT" id="cc-mobil">
							<label for="cc-mobil">Kartu Kredit</label>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="peminjaman_id" value="<?=$peminjaman_id?>">
				<button type="button" class="btn btn-sm btn-default" data-dismiss="modal">Close</button>
				<button type="submit" id="submit" class="btn btn-sm btn-success" name="submit" value="submit">Serahkan Aset</button>
			</div>
			<?php echo form_close()?>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$("#form_modal").modal({
			show:true,
			backdrop:'static'
		});

		$("#form-upload").on("submit", function (e) {
			e.preventDefault();
			var setuju = confirm('Apakah anda yakin data sudah benar?');
			if(setuju==true)
			{
				var form = $('#form-upload')[0];
				var data = new FormData(form);
				$.ajax({
					type: "POST",
					dataType: 'json',
					enctype: 'multipart/form-data',
					url: "<?php echo site_url('/ebmn/approval/penyerahan_pesanan_save/') ?>",
					data: data,
					processData: false,
					contentType: false,
					cache: false,
					beforeSend: function() {
						$('#submit').prop('disabled', true);
					},
					success: function (dt) {
						$('#submit').prop('disabled', false);
						Toast.fire({
							icon: dt.status,
							title: dt.msg
						});
						$('#form_modal').modal('hide');

						$('#cari').trigger('click');
					}
				});
			}
		});
	});
</script>
