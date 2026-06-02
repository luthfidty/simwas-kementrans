<style type="text/css">
	.modal-body img {
		width: 100%;
		display: block;
	}
	.modal-body ul {
		padding: 0px;
	}
	.card-wrapper {
		max-width: 1099px;
		margin: 0 auto;
	}
	.a4 {
		font-family: Arial;
		width: 21cm;
		min-height: 29.7cm;
		padding: 1cm;
		margin: 0;
		border: 1px #dadada solid;
		background: white;
		font-size: 12pt;
		line-height: 24px;
		color: #000;
		text-align: justify;
		box-shadow: 0 0 20px rgb(0 0 0 / 20%);
	}
</style>
<div class="modal fade" id="detail_proses">
	<div class="modal-dialog modal-xl" style="width:fit-content;">
		<div class="modal-content">
			<div class="modal-body">
				<div class="row m-0">
					<div class="col-lg-12 card-wrapper m-0">
						<table align="center" width="100%" class="a4">
							<tr>
								<td style="display: initial;">
									<table align="center" width="100%">
										<tr>
											<td align="center">
												<img src="<?php echo base_url(); ?>uploads/kop_surat/<?=$result[0]->kop_surat?>" style="width: 90%">
											</td>
										</tr>
									</table>
									<table align="center" width="85%" style="font-size: 12pt;">
										<tr>
											<?php
											if ($result[0]->metode == 1) 
											{
												?>
												<td colspan="6" align="center"><strong><u>Surat Pemakaian Barang Milik Negara</u></strong></td>
												<?php
											}
											else
											{
												?>
												<td colspan="6" align="center"><strong><u>Surat Peminjaman Barang Milik Negara</u></strong></td>
												<?php
											}
											?>
										</tr>
										<tr style="line-height: 5px;">
											<td colspan="6" align="center"><strong>Nomor : </strong>  
												<input type="text" size="25" name="nomor" value="<?=$result[0]->nomor?>" required>
											</td>
										</tr>
										<tr>
											<td colspan="6" align="center">&nbsp;</td>
										</tr>
									</table>
									<table align="center" width="85%" style="font-size: 11pt;">
										<tr>
											<td colspan="6">Saya yang bertanda tangan dibawah ini :</td>
										</tr>
										<tr>
											<td width="10%">&nbsp;</td>
											<td>Nama</td>
											<td width="2%" align="center"> : </td>
											<td colspan="3"><?=$result[0]->pegawai_nama?></td>
										</tr>
										<tr>
											<td width="10%">&nbsp;</td>
											<td>NIP</td>
											<td width="2%" align="center"> : </td>
											<td colspan="3"><?=$result[0]->pegawai_nip?></td>
										</tr>
										<tr>
											<td width="10%">&nbsp;</td>
											<td>Jabatan</td>
											<td width="2%" align="center"> : </td>
											<td colspan="3"><?=$result[0]->pegawai_jabatan?></td>
										</tr>
										<tr>
											<td width="10%">&nbsp;</td>
											<td>Alamat Kantor</td>
											<td width="2%" align="center"> : </td>
											<td colspan="3">Jln. Medan Merdeka Barat No. 9 Jakarta Pusat</td>
										</tr>
										<tr>
											<td colspan="6" style="line-height: 3;">Menyatakan bahwa benar telah <strong>MEMAKAI BARANG MILIK NEGARA</strong> untuk keperluan dinas berupa:</td>
										</tr>
									</table>
									<table border="1" width="85%" align="center" style="font-size: 11pt;">
										<tr>
											<td align="center" width="1%">No</td>
											<td align="center">Nama Barang</td>
											<td align="center">Merk</td>
											<td align="center">Type/Model</td>
											<td align="center">Tahun Perolehan</td>
											<td align="center">NUP</td>
											<td align="center">Verifikasi</td>
										</tr>
										<?php
										$no = 1;
										foreach ($result as $row) 
										{
											?>
											<tr>
												<td align="center"><?=$no++?></td>
												<td align="center"><?=$row->nama_master?></td>
												<td align="center"><?=$row->merek_master?></td>
												<td align="center"><?=$row->model_master?></td>
												<td align="center"><?=$row->tahun_perolehan?></td>
												<td align="center"><?=$row->nup?></td>
												<td align="center">
													<?=form_dropdown('verifikasi[]',$list_verifikasi,set_value('verifikasi',isset($default['verifikasi']) ? $default['verifikasi'] : ''),'', "id='verifikasi' class='verifikasi' style='width: 100%;' required")?>
												</td>
											</tr>
											<?php
										}
										?>
									</table>
									<table align="center" width="85%" style="font-size: 11pt;">
										<tr>
											<td colspan="6" style="line-height: 1;">&nbsp;</td>
										</tr>
										<tr>
											<td colspan="6">
												Atas pemakaian barang milik negara tersebut saya berjanji untuk memakai dan memelihara dengan baik selama saya pinjam, melaporkan kondisi barang setiap 3 (tiga) bulan sekali; serta sanggup untuk mengembalikan kepada dinas apabila dikemudian hari dinas memerlukan/menentukan lain dalam keadaan baik dan tanpa syarat apapun. 
											</td>
										</tr>
										<tr>
											<td colspan="6" style="line-height: 1;">&nbsp;</td>
										</tr>
										<tr>
											<td colspan="6">
												Apabila terjadi kehilangan atau kerusakan Barang Milik Negara tersebut, sehingga menimbulkan kerugian Negara, saya bertanggung jawab mutlak, dan tunduk pada peraturan yang berlaku; seperti yang telah diatur dalam Undang-Undang RI Nomor 1 Tahun 2004 tanggal 14 Januari 2004 dan Peraturan Pemerintah Nomor 38 Tahun 2016 tanggal 12 Oktober 2016
											</td>
										</tr>
										<tr>
											<td colspan="6" style="line-height: 1;">&nbsp;</td>
										</tr>
										<tr>
											<td colspan="6">
												Surat Pemakaian Barang Milik Negara dimaksud berlaku selama 1 ( satu ) tahun sejak ditandatangani dan akan diperbaharui kembali bila diperlukan.
											</td>
										</tr>
									</table>
									<table align="center" width="85%" style="font-size: 11pt;">
										<tr>
											<td colspan="6" style="line-height: 1;">&nbsp;</td>
										</tr>
										<tr>
											<td colspan="3" align="center">
												Menyetujui
											</td>
											<td colspan="3" align="center">
												Jakarta, <?=tanggal($result[0]->pengajuan_on)?>
											</td>
										</tr>
										<tr>
											<td colspan="3" align="center">
												Sub Koordinator Rumah Tangga,
											</td>
											<td colspan="3" align="center">
												Pemakai,
											</td>
										</tr>
										<tr style="line-height: 50px;">
											<td colspan="6" align="center">&nbsp;</td>
										</tr>
										<tr>
											<td colspan="3" align="center">
												<?=form_dropdown('menyetujui_pegawai_id',$list_menyetujui,set_value('menyetujui_pegawai_id',isset($default['menyetujui_pegawai_id']) ? $default['menyetujui_pegawai_id'] : $result[0]->menyetujui_pegawai_id),'', "id='menyetujui_pegawai_id' class='form-control form-control-sm menyetujui_pegawai_id' style='width: 100%;' required")?>
											</td>
											<td colspan="3" align="center">
												<?=$result[0]->pegawai_nama?>,
											</td>
										</tr>
									</table>
									<table align="center" width="85%" style="font-size: 11pt;">
										<tr>
											<td colspan="6" style="line-height: 1;">&nbsp;</td>
										</tr>
										<tr>
											<td colspan="6" align="center">
												Mengetahui,
											</td>
										</tr>
										<tr>
											<td colspan="6" align="center">
												<?=$pejabat_mengetahui->jabatan?>
											</td>
										</tr>
										<tr style="line-height: 50px;">
											<td colspan="6" align="center">&nbsp;</td>
										</tr>
										<tr>
											<td colspan="6" align="center">
												<?=$pejabat_mengetahui->nama?>
											</td>
										</tr>
									</table>
								</td>
							</tr>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
	$(document).ready(function(){
		$('#detail_proses').modal('show');	
	});
</script>