<?php
if ($result) 
{
	foreach ($result as $row) 
	{
		if ($row->metode == 1) 
		{
			$metode = 'Rumah Tangga';
		}
		else
		{
			$metode = 'Mandiri';
		}

		if ($row->nomor_peminjaman == '') {
			$ref_peminjaman = '-';
		} else {
			$ref_peminjaman = '<b class="fcgreen detail-surat-peminjaman" id="'.$row->kode_pengajuan_peminjaman.'">'.$row->nomor_peminjaman.'</b>';
		}

		$status        = Modules::run('ebmn/ebmn/get_status_pemeliharaan', $row->pengajuan_status);
		$aset          = Modules::run('ebmn/ebmn/get_aset', $row->aset_kategori, $row->aset_id);
		$aset_image    = $this->bmn_model->get_aset_image_list($row->aset_kategori, $row->aset_id);
		?>
		<div class="card card-border-hover mb-2" style="overflow:auto;">
			<div class="card-body p-2">
				<div class="row">
					<div class="col-sm-12 mb-0">
						<table class="table table-sm m-0">
							<tr class="fw800">
								<td class="tvalign tborder">Nama</td>
								<td class="tvalign tborder">NIP</td>
								<td class="tvalign tborder">Jabatan</td>
								<td class="tvalign tborder">Referensi Peminjaman</td>
								<td class="tvalign tborder" align="center">Metode Perbaikan</td>
							</tr>
							<tr>
								<td class="tvalign" width="25%"><img src="<?=base_url().'assets/simwas-assets/dist/img/user_blank.png'?>" class="img-circle-sm" title="<?=$row->pegawai_nama?>"> <b class="ml-2 fcgreen"><?=$row->pegawai_nama?></b></td>
								<td class="tvalign"><?=$row->pegawai_nip?></td>
								<td class="tvalign"><?=$row->pegawai_jabatan?></td>
								<td class="tvalign" align="center"><?=$ref_peminjaman?></td>
								<td class="tvalign" align="center"><span class="badge badge-primary fs12"><?=$metode?></span></td>
							</tr>
						</table>
					</div>
					<div class="col-sm-12 accordian-body" id="tr-<?=$row->id?>" data-parent="#verifikasi-content">
						<table class="table table-sm table-bordered m-0">
							<tr class="fcprimary fw800" style="background: aliceblue;">
								<td class="tvalign" colspan="10" align="center">Daftar Unit Yang Diajukan Pemeliharaan</td>
							</tr>
							<tr>
								<th>Gambar</th>
								<th>Kode</th>
								<th>NUP</th>
								<th>Nama Unit</th>
								<th>Merek</th>
								<th><?php if ($row->aset_kategori == 3) { echo 'No Polisi'; } else { echo 'Tahun Perolehan'; } ?></th>
								<th>Tanggal Pengajuan</th>
								<th>Tanggal Rencana Penyerahan</th>
								<th>Perkiraan Biaya</th>
								<th>Status</th>
							</tr>
							<tr>
								<td width="1%" class="tvalign open-detail" id="<?=$row->aset_id?>:<?=$row->aset_kategori?>" title="Klik untuk melihat sekilas" align="center">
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
								<td width="3%" class="tvalign"><?=$aset->kode_barang?></td>
								<td width="2%" class="tvalign"><?=$aset->nup?></td>
								<td width="20%" class="tvalign"><?=$aset->nama_barang?></td>
								<td width="25%" class="tvalign"><?=$aset->merk?></td>
								<td width="10%" class="tvalign" align="center"><?php if ($row->aset_kategori == 3) { echo $aset->no_polisi; } else { echo date('Y', strtotime($aset->tanggal_perolehan)); } ?></td>
								<td width="10%" class="tvalign" align="center"><?=tanggal($row->tanggal_pengajuan)?></td>
								<td width="10%" class="tvalign" align="center"><?php if ($row->tanggal_penyerahan == '') { echo '-'; } else { echo tanggal($row->tanggal_penyerahan); } ?></td>
								<td width="10%" class="tvalign" align="center"><?php if ($row->perkiraan_biaya == '') { echo '-'; } else { echo $row->perkiraan_biaya; } ?></td>
								<td width="10%" class="tvalign" align="center"><?=$status?></td>
							</tr>
						</table>
						<div class="form-group row mb-0">
							<div class="col-sm-6">
								<div class="my-2 p-2" style="border: 1px dashed blue;background: #f6f6f6;">
									<label>Keterangan : </label>
									<?php if ($row->keterangan == '') {echo "-"; } else { echo $row->keterangan; }?>
								</div>
							</div>
							<div class="col-sm-6">
								<?php
								if ($row->pengajuan_status == 1 || $row->pengajuan_status == 2) 
								{
									?>
									<a class="btn btn-secondary btn-sm float-right my-2 fw800 proses-verifikasi-pemeliharaan" id="<?=$row->kode_pengajuan?>" style="border-color: #f96d01;background: #f96d01;color: white;">Proses Verifikasi</a>
									<?php
								} else if ($row->pengajuan_status == 4 || $row->pengajuan_status == 8) {
									?>
									<a class="btn btn-success btn-sm float-right my-2 fw800 text-white proses-verifikasi-pemeliharaan" id="<?=$row->kode_pengajuan?>">Proses Selesai</a>
									<?php
								} else if ($row->pengajuan_status == 7) {
									?>
									<a class="btn btn-info btn-sm float-right my-2 fw800 text-white proses-verifikasi-pemeliharaan" id="<?=$row->kode_pengajuan?>">Proses Perbaikan Ke Vendor</a>
									<?php
								}
								?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php
	}
}
else
{
	?>
	<div class="card card-shadow-none mb-1">
		<div class="card-body p-0">
			<div class="row">
				<div class="col-sm-12">
					<h5 class="fs14 p-3 m-0 fcred no_availaible"><i class="fa fa-info-circle"></i> Data pengajuan tidak tersedia</h5>
				</div>
			</div>
		</div>
	</div>
	<?php
}
?>
<script>
	$(document).ready(function () {
		$('body').on('click', '.detail-surat-peminjaman', function() {
			var kode_pengajuan = $(this).attr("id");
			var url = '<?=site_url()?>ebmn/ebmn/surat_pengajuan_pdf/'+btoa(kode_pengajuan)+'/'+btoa('ALL');
			window.open(url, '_blank');
		});
	});
</script>