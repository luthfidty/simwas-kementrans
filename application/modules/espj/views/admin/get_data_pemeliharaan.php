<?php
if ($result) 
{
	if ($result->metode == 1) 
	{
		$metode = 'Rumah Tangga';
	}
	else
	{
		$metode = 'Mandiri';
	}

	$status        = Modules::run('ebmn/ebmn/get_status_pemeliharaan', $result->pengajuan_status);
	$aset          = Modules::run('ebmn/ebmn/get_aset', $result->aset_kategori, $result->aset_id);
	$aset_image    = $this->bmn_model->get_aset_image_list($result->aset_kategori, $result->aset_id);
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
							<td class="tvalign tborder" align="center">Metode Perbaikan</td>
							<td class="tvalign tborder" align="center">Status</td>
						</tr>
						<tr>
							<td class="tvalign" width="25%"><img src="<?=base_url().'assets/simwas-assets/dist/img/user_blank.png'?>" class="img-circle-sm" title="<?=$result->pegawai_nama?>"> <b class="ml-2 fcgreen"><?=$result->pegawai_nama?></b></td>
							<td class="tvalign"><?=$result->pegawai_nip?></td>
							<td class="tvalign"><?=$result->pegawai_jabatan?></td>
							<td class="tvalign" align="center"><span class="badge badge-primary fs12"><?=$metode?></span></td>
							<td class="tvalign" align="center"><?=$status?></td>
						</tr>
					</table>
				</div>
				<div class="col-sm-12 accordian-body" id="tr-<?=$result->id?>" data-parent="#verifikasi-content">
					<table class="table table-sm table-bordered m-0">
						<tr class="fcprimary fw800" style="background: aliceblue;">
							<td class="tvalign" colspan="9" align="center">Daftar Unit Yang Diajukan Pemeliharaan</td>
						</tr>
						<tr>
							<th>Gambar</th>
							<th>Kode</th>
							<th>NUP</th>
							<th>Nama Unit</th>
							<th>Merek</th>
							<th>Tahun Perolehan</th>
							<th>Tanggal Pengajuan</th>
							<th>Tanggal Rencana Penyerahan</th>
							<th>Perkiraan Biaya</th>
						</tr>
						<tr>
							<td width="1%" class="tvalign open-detail" id="<?=$result->aset_id?>:<?=$result->aset_kategori?>" title="Klik untuk melihat sekilas" align="center">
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
							<td width="10%" class="tvalign" align="center"><?=date('Y', strtotime($aset->tanggal_perolehan))?></td>
							<td width="10%" class="tvalign" align="center"><?=tanggal($result->tanggal_pengajuan)?></td>
							<td width="10%" class="tvalign" align="center"><?php if ($result->tanggal_penyerahan == '') { echo '-'; } else { echo tanggal($result->tanggal_penyerahan); } ?></td>
							<td width="10%" class="tvalign" align="center"><?php if ($result->perkiraan_biaya == '') { echo '-'; } else { echo $result->perkiraan_biaya; } ?></td>
						</tr>
					</table>
					<div class="form-group row mb-0">
						<div class="col-sm-6">
							<div class="my-2 p-2" style="border: 1px dashed blue;background: #f6f6f6;">
								<label>Keterangan : </label>
								<?php if ($result->keterangan == '') {echo "-"; } else { echo $result->keterangan; }?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php
} else {
	?>
	<h5 class="fcwhite fs14 fw800 p-2 mb-3" style="background:#dc3545;text-align: center;"><i class="fa fa-ban fcwhite"></i> Referensi pemeliharaan tidak ditemukan</h5>
	<?php
}
?>