<?php
if ($result) 
{
	foreach ($result as $row) 
	{
		$this->db->select("*", false);
		$this->db->from("z_bmn_peminjaman");
		$this->db->where("deleted", 0);
		$this->db->where("kode_pengajuan", $row->kode_pengajuan);
		$this->db->where("pengajuan_status IN ('1','2')");
		$this->db->order_by("tanggal_peminjaman","ASC");
		$result_rinci = $this->db->get()->result();

		if ($row->tanggal_pengembalian == null) 
		{
			$tanggal_pengembalian = '-';
			$jumlah_hari          = '-';
		}
		else
		{
			$tanggal_pengembalian = tanggal($row->tanggal_pengembalian);

			$awal         = new DateTime($row->tanggal_peminjaman);
			$akhir        = new DateTime($row->tanggal_pengembalian);
			$interval     = $awal->diff($akhir);
			$jumlah_hari  = ($interval->days + 1)." Hari";
		}

		if ($row->metode == 1) 
		{
			$metode = 'Pemakaian';
		}
		else
		{
			$metode = 'Peminjaman';
		}
		?>
		<div class="card card-border-hover mb-2" style="overflow:auto;">
			<div class="card-body p-2">
				<div class="row">
					<div class="col-sm-12 mb-0">
						<table class="table table-sm m-0">
							<tr class="fw800">
								<td class="tvalign tborder">Peminjam</td>
								<td class="tvalign tborder">NIP Peminjam</td>
								<td class="tvalign tborder">Jabatan Peminjam</td>
								<td class="tvalign tborder" align="center">Metode</td>
								<td class="tvalign tborder" align="center">Jumlah Unit</td>
							</tr>
							<tr>
							<!-- <tr data-toggle="collapse" data-target="#tr-<?=$row->id?>" aria-expanded="false" aria-controls="tr-<?=$row->id?>" class="accordion-toggle"> -->
								<td class="tvalign" width="25%"><img src="<?=base_url().'assets/simwas-assets/dist/img/user_blank.png'?>" class="img-circle-sm" title="<?=$row->pegawai_nama?>"> <b class="ml-2 fcgreen"><?=$row->pegawai_nama?></b></td>
								<td class="tvalign">
									<?= !empty($result_rinci[0]->manual_nip) ? $result_rinci[0]->manual_nip : $result_rinci[0]->pegawai_nip ?>
								</td>
								<td class="tvalign">
									<?= !empty($result_rinci[0]->manual_jabatan) ? $result_rinci[0]->manual_jabatan : $result_rinci[0]->pegawai_jabatan ?>
								</td>
								<td class="tvalign" align="center"><span class="badge badge-primary fs12"><?=$metode?></span></td>
								<td class="tvalign" align="center"><?=COUNT($result_rinci)?> Unit</td>
							</tr>
						</table>
					</div>
					<div class="col-sm-12 accordian-body" id="tr-<?=$row->id?>" data-parent="#verifikasi-content">
						<table class="table table-sm table-bordered m-0">
							<tr class="fcprimary fw800" style="background: aliceblue;">
								<td class="tvalign" colspan="11" align="center">Daftar Unit Yang Dipinjam / Dipakai</td>
							</tr>
							<tr>
								<th>Gambar</th>
								<th>Kode</th>
								<th>NUP</th>
								<th>Nama Unit</th>
								<th>Merek</th>
								<th>
									<?php
									if ($result_rinci[0]->aset_kategori == 3) {
										echo 'No Polisi';
									} else {
										echo 'Tahun Perolehan';
									}
									?>
								</th>
								<th>Tanggal Peminjaman</th>
								<th>Tanggal Pengembalian</th>
								<th>Tanggal Pengambilan</th>
								<th>Status</th>
								<th>Ref Surat Tugas</th>
							</tr>
							<?php
							foreach ($result_rinci as $row_rinci) 
							{
								$status        = Modules::run('ebmn/ebmn/get_status', $row_rinci->pengajuan_status);
								$aset          = Modules::run('ebmn/ebmn/get_aset', $row_rinci->aset_kategori, $row_rinci->aset_id);
								$aset_image    = $this->bmn_model->get_aset_image_list($row_rinci->aset_kategori, $row_rinci->aset_id);
								$cek_duplicate = $this->bmn_peminjaman_model->check_duplicate($row_rinci->id, $row_rinci->aset_kategori, $row_rinci->aset_id, $row_rinci->tanggal_peminjaman, $row_rinci->tanggal_pengembalian);
								$cek_penugasan = $this->bmn_model->get_penugasan($row_rinci->internal_id);
								?>
								<tr class="<?php if ($cek_duplicate) { echo 'alert-box text-white'; } ?>" <?php if ($cek_duplicate) { echo 'data-toggle="collapse" data-target="#tr-header-'.$row_rinci->id.'" aria-expanded="false" aria-controls="tr-header-'.$row_rinci->id.'" class="accordion-toggle"'; } ?>>
									<td width="1%" class="tvalign open-detail" id="<?=$row_rinci->aset_id?>:<?=$row_rinci->aset_kategori?>" title="Klik untuk melihat sekilas" align="center">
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
									<td width="15%" class="tvalign"><?=$aset->nama_barang?></td>
									<td width="15%" class="tvalign"><?=$aset->merk?></td>
									<td width="10%" class="tvalign" align="center">
										<?php
										if ($row_rinci->aset_kategori == 3) {
											echo $aset->no_polisi;
										} else {
											echo date('Y', strtotime($aset->tanggal_perolehan));
										}
										?>
									</td>
									<td width="10%" class="tvalign" align="center"><?=tanggal($row_rinci->tanggal_peminjaman)?></td>
									<td width="10%" class="tvalign" align="center"><?=tanggal($row_rinci->tanggal_pengembalian)?></td>
									<td width="10%" class="tvalign" align="center"><?=tanggal($row_rinci->tanggal_pengambilan)?></td>
									<td width="10%" class="tvalign" align="center"><?=$status?></td>
									<td width="5%" class="tvalign" align="center">
										<?php 
										if ($cek_penugasan) {
											?>
											<button type="button" class="btn btn-sm btn-default open-st" title="Buka Surat Tugas" id="<?=$cek_penugasan->id?>"><i class="fa fa-search"></i></button>
											<?php
										} else {
											echo '-';
										}
										?>	
									</td>
								</tr>
								<?php
								if ($cek_duplicate) {
									?>
									<tr class="collapse" id="tr-header-<?=$row_rinci->id?>">
										<td colspan="11" class="p-0">
											<table class="table table-sm table-bordered m-0">
												<tr class="fcred fw800" style="background: antiquewhite;">
													<td class="tvalign" colspan="8" align="center">Tanggal Peminjaman Unit Yang Sama</td>
												</tr>
												<tr>
													<td>Nama</td>
													<td>NIP</td>
													<td>Jabatan</td>
													<td>Waktu Pengajuan</td>
													<td>Tanggal Peminjaman</td>
													<td>Tanggal Pengembalian</td>
													<td>Tanggal Pengambilan</td>
													<td>Status</td>
												</tr>
												<?php
												foreach ($cek_duplicate as $row_duplicate) {
													$status_duplicate = Modules::run('ebmn/ebmn/get_status', $row_duplicate->pengajuan_status);
													?>
													<tr>
														<td><?=$row_duplicate->pegawai_nama?></td>
														<td><?=$row_duplicate->pegawai_nip?></td>
														<td><?=$row_duplicate->pegawai_jabatan?></td>
														<td width="10%" align="center"><?=tanggal($row_duplicate->pengajuan_on)?> - <?=date('H:i', strtotime($row_duplicate->pengajuan_on))?> WIB</td>
														<td width="10%" align="center"><?=tanggal($row_duplicate->tanggal_peminjaman)?></td>
														<td width="10%" align="center"><?=tanggal($row_duplicate->tanggal_pengembalian)?></td>
														<td width="10%" align="center"><?=tanggal($row_duplicate->tanggal_pengambilan)?></td>
														<td width="10%" align="center"><?=$status_duplicate?></td>
													</tr>
													<?php
												}
												?>
											</table>
										</td>
									</tr>
									<?php
								}
								?>
								<?php
							}
							?>
						</table>
						<div class="form-group row mb-0">
							<div class="col-sm-6">
								<div class="my-2 p-2" style="border: 1px dashed blue;background: #f6f6f6;">
									<label>Keterangan : </label>
									<?php if ($row->keterangan == '') {echo "-"; } else { echo $row->keterangan; }?>
								</div>
							</div>
							<div class="col-sm-6">
								<div class="my-2 p-2" style="border: 1px dashed blue;background: #f6f6f6;">
									<label>Catatan Verifikator : </label>
									<?php if ($row->keterangan_tambahan == '') {echo "-"; } else { echo $row->keterangan_tambahan; }?>
								</div>
								<?php
								if ($row->verifikasi == 0) 
								{
									?>
									<a class="btn btn-secondary btn-sm float-right my-2 fw800 proses-verifikasi" type="button" value="verifikasi" name="verifikasi" id="<?=$row->kode_pengajuan?>" style="border-color: #f96d01;background: #f96d01;color: white;">Proses Verifikasi</a>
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