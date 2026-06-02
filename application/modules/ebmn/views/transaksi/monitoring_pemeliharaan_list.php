<?php
if ($result)
{
	?>
	<div class="accordion monitoring-content">
		<?php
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

			$this->db->select("*");
			$this->db->from("z_spj_non");
			$this->db->where("deleted", 0);
			$this->db->where("id", $row->ref_nonperjadin_id);
			$spj = $this->db->get()->row();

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
									<td class="tvalign tborder" align="center">Ref Non Perjadin</td>
									<td class="tvalign tborder" align="center">Aksi</td>
								</tr>
								<tr>
									<td class="tvalign" width="25%"><img src="<?=base_url().'assets/simwas-assets/dist/img/user_blank.png'?>" class="img-circle-sm" title="<?=$row->pegawai_nama?>"> <b class="ml-2 fcgreen"><?=$row->pegawai_nama?></b></td>
									<td class="tvalign"><?=$row->pegawai_nip?></td>
									<td class="tvalign"><?=$row->pegawai_jabatan?></td>
									<td class="tvalign" align="center"><?=$ref_peminjaman?></td>
									<td class="tvalign" align="center"><span class="badge badge-primary fs12"><?=$metode?></span></td>
									<td class="tvalign" align="center">
										<?php 
										if ($spj) {
											?>
											<a href="<?=site_url()?>espj/transaksi/pengajuan_nonperjadin_review/<?=base64_encode($spj->id)?>" target="_blank"><b class="fw800"><?=$spj->kode_pengajuan?></b></a>
											<?php
										} else {
											echo '-';
										}
										?>
									</td>
									<td class="tvalign" align="center">
										<button type="button" class="btn btn-sm btn-default detail-pengajuan-pemeliharaan" title="Rincian Pengajuan" id="<?=$row->kode_pengajuan?>"><i class="fa fa-search"></i></button>
									</td>
								</tr>
							</table>
						</div>
						<div class="col-sm-12 accordian-body">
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
								<div class="col-sm-12">
									<div class="my-2 p-2" style="border: 1px dashed blue;background: #f6f6f6;">
										<label>Keterangan : </label>
										<?php if ($row->keterangan == '') {echo "-"; } else { echo $row->keterangan; }?>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<?php
		}
		?>
	</div>
	<?php
}
else
{
	?>
	<div class="col-sm-12 bg-white mb-2" style="text-align-last:center;">
		<img class="w-50" src="<?=base_url().'uploads/empty-bmn.jpg'?>">
		<h3 class="fw800"><b>Tidak di temukan!</b></h3>
		<h5 class="fw400 fs16">Yah.. mohon maaf barang yang anda cari tidak di temukan</h5>
		<br>
		<br>
	</div>
	<?php
}
?>