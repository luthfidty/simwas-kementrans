<div class="card card-shadow-none mb-1" id="data-pesanan-<?=$row->id?>" style="overflow:auto;">
	<div class="card-body p-0">
		<div class="row">
			<div class="col-sm-12">
				<table class="table table-sm m-0">
					<thead>
						<tr>
							<th width="1%" align="center" class="tvalign py-4">
								<div class="form-group m-0 clearfix">
									<div class="icheck-primary d-inline">
										<input type="checkbox" id="ALL" value="ALL" class="check-all" checked>
										<label class="ellipsis" for="ALL"></label>
									</div>
								</div>
							</th>
							<th width="5%" class="tvalign py-4">Gambar</th>
							<th width="12%" class="tvalign py-4">Kode</th>
							<th width="5%" class="tvalign py-4">NUP</th>
							<th width="15%" class="tvalign py-4">Nama</th>
							<th width="20%" class="tvalign py-4">Merk</th>
							<th width="10%" class="tvalign py-4">Metode</th>
							<th width="8%" class="tvalign py-4">Tahun Perolehan</th>
							<th width="8%" class="tvalign py-4">Tanggal Pinjam</th>
							<th width="8%" class="tvalign py-4">Tanggal Kembali</th>
							<th width="8%" class="tvalign py-4">Tanggal Ambil</th>
							<th width="8%" class="tvalign py-4">Keperluan</th>
							<th width="10%" class="tvalign py-4">Aksi</th>
						</tr>
					</thead>
					<tbody>
						<?php
						if ($result) 
						{
							foreach ($result as $row) 
							{
								$aset       = Modules::run('ebmn/ebmn/get_aset', $row->aset_kategori, $row->aset_id);
								$aset_image = $this->bmn_model->get_aset_image_list($row->aset_kategori, $row->aset_id);
								?>
								<tr class="tr-border-hover">
									<td align="center" class="tvalign tborder">
										<div class="form-group m-0 clearfix">
											<div class="icheck-primary d-inline">
												<input type="checkbox" class="cb-check" name="checklist[]" id="<?=$row->id?>" value="<?=$row->id?>" checked>
												<label class="ellipsis" for="<?=$row->id?>"></label>
											</div>
										</div>
									</td>
									<td class="tvalign tborder open-detail" id="<?=$row->aset_id?>:<?=$row->aset_kategori?>" title="Klik untuk melihat sekilas">
										<?php
										if ($aset_image) {
											?>
											<img class="pic-1" src="<?php echo base_url().'uploads/lampiran/ebmn/master/'.$aset_image[0]->file_pendukung?>">
											<?php
										} else {
											?>
											<img class="pic-1" src="<?=base_url().'uploads/icon/noimage placeholder.png'?>">
											<?php
										}
										?>
									</td>
									<td class="tvalign tborder"><?=$aset->kode_barang?></td>
									<td class="tvalign tborder"><?=$aset->nup?></td>
									<td class="tvalign tborder"><?=$aset->nama_barang?></td>
									<td class="tvalign tborder"><?=$aset->merk?></td>
									<td class="tvalign tborder">
										<?php
										if ($row->metode == '1') {
											echo '<span class="badge badge-primary fs12">Pemakaian</span>';
										} else {
											echo '<span class="badge badge-primary fs12">Peminjaman</span>';
										}
										?>
									</td>
									<td class="tvalign tborder"><?=date('Y', strtotime($aset->tanggal_perolehan))?></td>
									<td class="tvalign tborder"><?php if ($row->tanggal_peminjaman != '') { echo tanggal2($row->tanggal_peminjaman); } else { echo '-'; } ?></td>
									<td class="tvalign tborder"><?php if ($row->tanggal_pengembalian != '') { echo tanggal2($row->tanggal_pengembalian); } else { echo '-'; } ?></td>
									<td class="tvalign tborder"><?php if ($row->tanggal_pengambilan != '') { echo tanggal2($row->tanggal_pengambilan); } else { echo '-'; } ?></td>
									<td class="tvalign tborder"><?=$row->keterangan?></td>
									<td class="tvalign tborder">
										<div class="btn-group">
											<a class="btn btn-sm btn-default edit-pesanan" id="<?=$row->aset_id?>:<?=$row->aset_kategori?>:<?=$row->id?>" title="Ubah Pesanan"><i class="fa fa-pencil"></i></a>
											<a class="btn btn-sm btn-danger hapus-pesanan" id="<?=$row->id?>" title="Batalkan Pesanan"><i class="fa fa-trash text-white"></i></a>
										</div>
									</td>
								</tr>
								<?php
							}
						}
						else
						{
							?>
							<tr>
								<td colspan="14" align="center"><h5 class="fs14 p-3 m-0 fcred no_availaible"><i class="fa fa-info-circle"></i> Belum ada pesanan</h5></td>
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
<script type="text/javascript">
	// function deleteOrder(id) 
	// {
	// 	var Toast = Swal.mixin({
	// 		toast: true,
	// 		position: 'bottom-end',
	// 		showConfirmButton: false,
	// 		timer: 3000
	// 	});

	// 	$.ajax({
	// 		url: '<?php echo site_url(); ?>ebmn/manajemen/pesanan_hapus/'+btoa(id),
	// 		dataType: 'json',
	// 		success: function (data) {
	// 			if (data.status == 'success') 
	// 			{
	// 				Toast.fire({
	// 					icon: 'warning',
	// 					title: data.msg
	// 				});

	// 				loadContent();
	// 				stopInterval_<?=$row->id?>();
	// 			}
	// 		}
	// 	});
	// }

	// function updateTimer_<?=$row->id?>() {
	// 	future = Date.parse("<?=$row->expired_on?>");
	// 	now = new Date();
	// 	diff = future - now;

	// 	days = Math.floor(diff / (1000 * 60 * 60 * 24));
	// 	hours = Math.floor(diff / (1000 * 60 * 60));
	// 	mins = Math.floor(diff / (1000 * 60));
	// 	secs = Math.floor(diff / 1000);

	// 	d = days;
	// 	h = hours - days * 24;
	// 	m = mins - hours * 60;
	// 	s = secs - mins * 60;

	// 	if (m < 10) 
	// 	{
	// 		m = '0'+m;
	// 	}

	// 	if (s < 10) 
	// 	{
	// 		s = '0'+s;
	// 	}

	// 	if (m == 0 && s == 0) 
	// 	{
	// 		deleteOrder('<?=$row->id?>');
	// 	}

	// 	document.getElementById("timer-<?=$row->id?>").innerHTML = m + ':' + s;
	// }
	// var interval_<?=$row->id?> = setInterval('updateTimer_<?=$row->id?>()', 1000);

	// function stopInterval_<?=$row->id?>() {
	// 	clearInterval(interval_<?=$row->id?>);
	// }
</script>