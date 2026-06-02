<style type="text/css">
	.ui-datepicker-calendar thead th {
		padding: 0.25rem 0;
		text-align: center;
		font-size: 0.75rem;
		font-weight: 400;
		color: #78909C;
	}
	.ui-state-disabled {
		color: #546e7a;
	}
	.ui-datepicker-calendar tbody td {
		width: 2.5rem;
		line-height: 2rem;
		text-align: center;
		padding: 0;
	}
	.ui-datepicker-calendar tbody td a {
		display: block;
		border-radius: 0.25rem;
		line-height: 2rem;
		transition: 0.3s all;
		color: #ffc107;
		font-weight: 700;
		font-size: 0.875rem;
		text-decoration: none;
	}
	.ui-datepicker-calendar tbody td a:hover {	
		background-color: #E0F2F1;
	}
	.ui-datepicker-calendar tbody td a.ui-state-active {
		background-color: #009688;
		color: white;
	}
	.ui-datepicker-header a.ui-corner-all {
		cursor: pointer;
		position: absolute;
		top: 0;
		width: 2rem;
		height: 2rem;
		margin: 0.5rem;
		border-radius: 0.25rem;
		transition: 0.3s all;
	}
	.ui-datepicker-header a.ui-corner-all:hover {
		background-color: #ECEFF1;
	}
	.ui-datepicker-header a.ui-datepicker-prev {	
		left: 0;	
		background: url("data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMyIgaGVpZ2h0PSIxMyIgdmlld0JveD0iMCAwIDEzIDEzIj48cGF0aCBmaWxsPSIjNDI0NzcwIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik03LjI4OCA2LjI5NkwzLjIwMiAyLjIxYS43MS43MSAwIDAgMSAuMDA3LS45OTljLjI4LS4yOC43MjUtLjI4Ljk5OS0uMDA3TDguODAzIDUuOGEuNjk1LjY5NSAwIDAgMSAuMjAyLjQ5Ni42OTUuNjk1IDAgMCAxLS4yMDIuNDk3bC00LjU5NSA0LjU5NWEuNzA0LjcwNCAwIDAgMS0xLS4wMDcuNzEuNzEgMCAwIDEtLjAwNi0uOTk5bDQuMDg2LTQuMDg2eiIvPjwvc3ZnPg==");
		background-repeat: no-repeat;
		background-size: 0.5rem;
		background-position: 50%;
		transform: rotate(180deg);
	}
	.ui-datepicker-header a.ui-datepicker-next {
		right: 0;
		background: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMyIgaGVpZ2h0PSIxMyIgdmlld0JveD0iMCAwIDEzIDEzIj48cGF0aCBmaWxsPSIjNDI0NzcwIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik03LjI4OCA2LjI5NkwzLjIwMiAyLjIxYS43MS43MSAwIDAgMSAuMDA3LS45OTljLjI4LS4yOC43MjUtLjI4Ljk5OS0uMDA3TDguODAzIDUuOGEuNjk1LjY5NSAwIDAgMSAuMjAyLjQ5Ni42OTUuNjk1IDAgMCAxLS4yMDIuNDk3bC00LjU5NSA0LjU5NWEuNzA0LjcwNCAwIDAgMS0xLS4wMDcuNzEuNzEgMCAwIDEtLjAwNi0uOTk5bDQuMDg2LTQuMDg2eiIvPjwvc3ZnPg==');
		background-repeat: no-repeat;
		background-size: 10px;
		background-position: 50%;
	}
	.ui-datepicker-header a>span {
		display: none;
	}
	.ui-datepicker-title {
		text-align: center;
		line-height: 2rem;
		margin-bottom: 0.25rem;
		font-size: 0.875rem;
		font-weight: 500;
		padding-bottom: 0.25rem;
	}
	.ui-datepicker-week-col {
		color: #78909C;
		font-weight: 400;
		font-size: 0.75rem;
	}
	.ui-datepicker select.ui-datepicker-month, .ui-datepicker select.ui-datepicker-year {
		width: 39%;
	}
	#ui-datepicker-div {
		display: none;
		background-color: #fff;
		border: 1px solid #ccc;
		box-shadow: 0 0.125rem 0.5rem rgba(0,0,0,0.1);
		margin-top: 0.25rem;
		border-radius: 0.5rem;
		padding: 0.5rem;
	}
	.lha {
		width: 21cm;
		min-height: 29.7cm;
		padding: 1cm;
		margin: 1cm auto;
		border: 1px #eee solid;
		background: white;
		font-size: 14px;
		line-height: 24px;
		color: #555;
		box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
	}
	.table_risk {
		width: 100%;
		font-size: 8pt;
	}
	:-webkit-any(article,aside,nav,section) :-webkit-any(article,aside,nav,section) h1 {
		font-size: 1.17em;
		margin-block-start: 1em;
		margin-block-end: 1em;
	}
	.width_3_quarter {
		width: 95%;
		margin-right: 0;
	}
	.module {
		border: 1px solid #9BA0AF;
		width: 95%;
		margin: 3%;
		-webkit-border-radius: 5px;
		-moz-border-radius: 5px;
		border-radius: 5px;
		background: #ffffff;
	}
	.table_risk th {
		border: 1px #ccc solid;
		height: 34px;
		background: #F5F3BA;
	}
	th {
		display: table-cell;
		vertical-align: inherit;
		font-weight: bold;
		text-align: -internal-center;
	}
	h1 {
		display: block;
		font-size: 2em;
		margin-block-start: 0.67em;
		margin-block-end: 0.67em;
		margin-inline-start: 0px;
		margin-inline-end: 0px;
		font-weight: bold;
	}
</style>
<?php
if($surat_tugas->status == 2 || $surat_tugas->status == 1)
{
	$spt_final = true;
}
else
{
	$spt_final = false;
}

if ($surat_tugas->tanggal_ro == '') 
{
	$tanggal_spt = date('Y-m-d');
	$tanggal_ro  = date('Y-m-d');
}
else
{
	$tanggal_spt = $surat_tugas->tanggal;
	$tanggal_ro  = $surat_tugas->tanggal_ro;
}
?>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-list-alt"></i> <?=$toolbar_title?></h3>
					</div>
					<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
					<div class="card-body">
						<table align="center" width="100%" class="lha">
							<tr>
								<td>
									<table align="center" width="100%">
										<tr>
											<td align="center">
												<?php
												if ($header->inspektorat_name == 'Sekretariat ItJen') 
												{
													?>
													<img src="<?php echo base_url(); ?>uploads/kop_surat/INSPEKTORAT-JENDERAL-2026">
													<?php
												}
												else if ($header->inspektorat_name == 'Inspektur Jenderal')
												{
													?>
													<img src="<?php echo base_url(); ?>uploads/kop_surat/INSPEKTORAT-JENDERAL-2026">
													<?php
												}
												else if ($header->inspektorat_name == 'Inspektorat I')
												{
													?>
													<img src="<?php echo base_url(); ?>uploads/kop_surat/INSPEKTORAT-JENDERAL-2026">
													<?php
												}
												else if ($header->inspektorat_name == 'Inspektorat II')
												{
													?>
													<img src="<?php echo base_url(); ?>uploads/kop_surat/INSPEKTORAT-JENDERAL-2026">
													<?php
												}
												else if ($header->inspektorat_name == 'Inspektorat III')
												{
													?>
													<img src="<?php echo base_url(); ?>uploads/kop_surat/INSPEKTORAT-JENDERAL-2026">
													<?php
												}
												else if ($header->inspektorat_name == 'Inspektorat IV')
												{
													?>
													<img src="<?php echo base_url(); ?>uploads/kop_surat/INSPEKTORAT-JENDERAL-2026">
													<?php
												}
												else
												{
													?>
													<img src="<?php echo base_url(); ?>uploads/kop_surat/INSPEKTORAT-JENDERAL-2026">
													<?php
												}
												?>
											</td>
										</tr>
									</table>
									<table align="center" width="90%">
										<tr>
											<td colspan="7" align="center"><strong>SURAT TUGAS</strong></td>
										</tr>
										<tr>
											<td colspan="7" align="center">No. 
												<?php
												if($spt_final)
												{
													?>
													<span><?=$surat_tugas->nomor?></span>
													<input type="hidden" name="nomor" value="<?=$surat_tugas->nomor?>">
													<?php
												}
												else
												{
													?>
													<input type="text" size="25" name="nomor" value="<?=$surat_tugas->nomor?>" required>
													<?php
												}
												?>
											</td>
										</tr>
										<tr>
											<td colspan="7" align="center">&nbsp;</td>
										</tr>
										<?php
										if(trim($header->menimbang) != "")
										{
											?>
											<tr>
												<td width="5%">&nbsp;</td>
												<td valign="top" width="10%">Menimbang</td>
												<td align="center" valign="top" width="2%">:</td>
												<td colspan="4"><?=$header->menimbang?></td>
											</tr>
											<tr>
												<td colspan="7" align="center">&nbsp;</td>
											</tr>
											<?php
										}
										?>
										<tr>
											<td width="5%">&nbsp;</td>
											<td valign="top" width="10%">Dasar</td>
											<td align="center" valign="top" width="2%">:</td>
											<td colspan="4"><?=$header->dasar?></td>
										</tr>
										<tr>
											<td colspan="7" align="center">&nbsp;</td>
										</tr>
										<tr>
											<td colspan="7" align="center"><strong>Memberi Tugas</strong></td>
										</tr>
										<tr>
											<td colspan="7" align="center">&nbsp;</td>
										</tr>
										<?php
										$i=0;
										$cek_count = $auditor->jumlah_auditor;
										if($cek_count<=2)
										{
											$count_rowspan = $cek_count*4;
											foreach ($auditor_result as $row_auditor) 
											{
												$i++;
												$this->db->select("COUNT(*)", false);
												$this->db->from("z_audit_internal_auditor a");
												$this->db->join("z_audit_internal b","a.internal_id = b.id");
												$this->db->join("z_audit_internal_surat_tugas c","a.internal_id = c.internal_id");
												$this->db->where("a.start_date BETWEEN '$row_auditor->start_date' AND '$row_auditor->end_date'");
												$this->db->where("a.deleted", 0);
												$this->db->where("b.status !=", 1);
												$cek_double_date_auditor = $this->db->get()->row();

												if($cek_double_date_auditor) 
												{
													$warna = "red"; 
												}
												else
												{
													$warna = "";
												} 
												?>
												<tr>
													<?php 
													if($i=='1')
													{
														?>
														<td rowspan="<?=$count_rowspan?>">&nbsp;</td>
														<td valign="top" rowspan="<?=$count_rowspan?>">Kepada</td>
														<td align="center" valign="top" rowspan="<?=$count_rowspan?>">:</td>
														<?php 
													}
													?>
													<td width="2%" valign="top" rowspan="4"><?=$i?>. </td>
													<td valign="top" width="20%">Nama</td>
													<td valign="top" width="2%">:</td>
													<td width="31%"><?=$row_auditor->gelar_depan?> <?=$row_auditor->auditor_name?> <?=$row_auditor->gelar_belakang?></td>
												</tr>
												<tr>
													<td valign="top" bgcolor="<?=$warna?>">NIP</td>
													<td valign="top">:</td>
													<td valign="top">
														<?php
														$cek_nip = strlen($row_auditor->auditor_nip);
														if($cek_nip==18)
														{
															echo $row_auditor->auditor_nip;
														}
														else
														{
															echo "-";
														}
														?>
													</td>
												</tr>
												<tr>
													<td valign="top" bgcolor="<?=$warna?>">Pangkat Gol. Ruang</td>
													<td valign="top">:</td>
													<td valign="top"><?=$row_auditor->pangkat." - ".$row_auditor->golongan?></td>
												</tr>
												<tr>
													<td valign="top" bgcolor="<?=$warna?>">Peran</td>
													<td valign="top">:</td>
													<td valign="top">
														<?php
														if (preg_match("/Tanpa Peran/i", $row_auditor->posisi_name)) 
														{
															echo "-";
														}
														else
														{
															echo $row_auditor->posisi_name;
														}
														?>
													</td>
												</tr>
												<?php
											}
										}
										else
										{
											?>
											<tr>
												<td>&nbsp;</td>
												<td>Kepada</td>
												<td align="center">:</td>
												<td colspan="3">(Daftar Terlampir)</td>
											</tr>
											<?php
										}
										?>
										<tr>
											<td colspan="7" align="center">&nbsp;</td>
										</tr>
										<tr>
											<td>&nbsp;</td>
											<td valign="top">Untuk</td>
											<td align="center" valign="top">:</td>
											<td colspan="4" valign="top"><?=$header->tugas?></td>
										</tr>
										<tr>
											<td colspan="7" align="center">&nbsp;</td>
										</tr>
										<tr>
											<td>&nbsp;</td>
											<td valign="top" colspan="6">Demikian Surat Tugas ini dibuat untuk dilaksanakan dengan seksama dan penuh tanggung jawab.</td>
										</tr>
									</table>
									<br>
									<table align="center" width="90%">
										<tr>
											<td width="60%">&nbsp;</td>
											<td>
												Jakarta, 
												<?php
												if($spt_final)
												{
													echo tanggal($surat_tugas->tanggal)."<br>";
													$jabatan = $surat_tugas->auditor_jabatan_ttd;
													echo $jabatan."<br><br><br><br><br>";
													echo $surat_tugas->auditor_gelar_depan_ttd." ".$surat_tugas->auditor_nama_ttd." ".$surat_tugas->auditor_gelar_belakang_ttd."<br>";
													echo "NIP ".$surat_tugas->auditor_nip_ttd."<br>";
													echo "<input type='hidden' name='ttd_id' value='".$surat_tugas->auditor_id_ttd.";".$surat_tugas->auditor_jabatan_ttd."'>";
													echo "<input type='hidden' name='tanggal_spt' value='".$surat_tugas->tanggal."'>";
												}
												else
												{
													?>
													<input type="text" size="10" name="tanggal_spt" id="tanggal_spt" value="<?=$tanggal_spt?>">
													<?=form_dropdown('auditor_id_ttd',$list_auditor_ttd,set_value('auditor_id_ttd',isset($default['auditor_id_ttd']) ? $default['auditor_id_ttd'] : $surat_tugas->auditor_id_ttd.'|'.$surat_tugas->auditor_jabatan_ttd),'', "id='auditor_id_ttd' class='form-control' style='width: 100%;font-size: 14px;' required")?>
													<?php
												}
												?>
											</td>
										</tr>
										<tr>
											<td colspan="2">
												Tembusan :<br>
												<?php					
												if($surat_tugas->tembusan=="")
												{
													$tembusan = "Inspektur Jenderal;Arsip";
												}
												else
												{
													$tembusan = $surat_tugas->tembusan;
												}

												if($spt_final)
												{
													$cek_tem = explode(";", $tembusan );
													$cek_count_lam = count($cek_tem);
													$notem = 0;
													for($x=0;$x<$cek_count_lam;$x++){
														$notem++;
														echo $notem.". ".trim($cek_tem[$x])."<br>";
													}
													echo "<input type='hidden' name='tembusan' value='".$tembusan."'>";
												}
												else
												{
													?>
													<input type="text" class="cmb_risk" name="tembusan" size="50" value="<?=$tembusan?>"><br>
													<b style="color: red;">*</b>gunakan titik koma (;) sebagai pemisah
													<?php
												}
												?>
											</td>
										</tr>
									</table>
								</td>
							</tr>
						</table>

						<?php
						if($cek_count>2)
						{
							?>
							<table align="center" width="100%" class="lha">
								<tr>
									<td>
										<table style="width: 90%; padding: 0; margin:0 auto;font-family: arial; font-size: x-small;" border="0" cellspacing="0" cellpadding="0">
											<tbody>
												<tr>
													<td>
														<div style="margin-left: 57%;"> 
															<p>Lampiran Surat Tugas<br />
																No. <?=$surat_tugas->nomor?><br />
																Tanggal : <?=tanggal($surat_tugas->tanggal)?>
															</p>
														</div>
													</td>
												</tr>
											</tbody>
										</table>
										<br />
										<table style="width: 98%; margin:0 auto;font-family: arial; font-size: x-small;" border="1" cellspacing="0" cellpadding="0">
											<tbody>
												<tr>
													<th style="padding: 2px;">No</th>
													<th style="padding: 2px;">Nama</th>
													<th style="padding: 2px;">Nip</th>
													<th style="padding: 2px;">Pangkat Gol.</th>
													<th style="padding: 2px;">Peran</th>
												</tr>
												<?php
												$no=0;
												foreach ($auditor_result as $row_auditor) 
												{
													$no++;
													?>
													<tr>

														<td style="padding: 2px;"><?=$no?>.</td>
														<td style="padding: 2px;"><?=$row_auditor->gelar_depan?> <?=$row_auditor->auditor_name?> <?=$row_auditor->gelar_belakang?></td>
														<td style="padding: 2px;"><?=$row_auditor->auditor_nip?></td>
														<td style="padding: 2px;"><?=$row_auditor->pangkat." - ".$row_auditor->golongan?></td>
														<td style="padding: 2px;">
															<?php
															if (preg_match("/Tanpa Peran/i", $row_auditor->posisi_name)) 
															{
																echo "-";
															}
															else
															{
																echo $row_auditor->posisi_name;
															}
															?>
														</td>
													</tr>
													<?php
												}
												?>
											</tbody>
										</table>
										<br />
										<table style="width: 90%; padding: 0; margin:0 auto;font-family: arial; font-size: x-small;" border="0" cellspacing="0" cellpadding="0">
											<tbody>
												<tr>
													<td>
														<div style="margin-left: 60%;">
															<p style="margin: 0px;">Jakarta, <?=tanggal($surat_tugas->tanggal)?></p>
															<?php
															$jabatan = $surat_tugas->auditor_jabatan_ttd;
															echo $jabatan."<br><br><br>";
															echo $surat_tugas->auditor_gelar_depan_ttd." ".$surat_tugas->auditor_nama_ttd." ".$surat_tugas->auditor_gelar_belakang_ttd."<br>";
															echo "NIP ".$surat_tugas->auditor_nip_ttd."<br>";
															?>
														</div>
													</td>
												</tr>

											</tbody>
										</table>
									</td>
								</tr>
							</table>
							<?php
						}

						// RDK
						if($header->sub_tipe_id=='12')
						{
							?>
							<table border='1' class="table_risk" cellspacing='0' cellpadding="0">
								<tr>
									<td align="center" colspan="10"><h1>Rencana Operasional - Rapat di Luar Jam Kantor<br><?=$header->tugas?></h1></td>
								</tr>
								<tr>
									<th>No</th>
									<th>Kegiatan/Alokasi</th>
									<th>Susunan Tim</th>
									<th>Dari Tanggal</th>
									<th>s/d Tanggal</th>
									<th>Hari</th>
									<th>Gol</th>
									<th>Uang Harian/Lembur</th>
									<th>Uang Snack</th>
									<th>Total Biaya</th>
								</tr>
								<?php
								$no = 0;
								$total_uang = 0;
								foreach ($result_ro as $row_rdk) 
								{
									$no++;
									$ftanggal_awal  = $row_rdk->assign_auditor_start_date;
									$ftanggal_akhir = $row_rdk->assign_auditor_end_date;

									$awal           	= new DateTime($ftanggal_awal);
									$akhir          	= new DateTime($ftanggal_akhir);
									$interval       	= $awal->diff($akhir);
									$day  		    	= $interval->days + 1;
									$kode_sbu_harian 	= strtolower('uh_'.$row_rdk->auditor_golongan_biaya);
									$kode_sbu_snack  	= strtolower('snack');
									$kode_sbu_penunjang = strtolower('penunjang');

									$this->db->select("total", false);
									$this->db->from("z_audit_internal_auditor_detail");
									$this->db->where("internal_auditor_id", $row_rdk->assign_auditor_id);
									$this->db->where("kode_sbu", $kode_sbu_harian);
									$uang_harian = $this->db->get()->row();

									$this->db->select("total", false);
									$this->db->from("z_audit_internal_auditor_detail");
									$this->db->where("internal_auditor_id", $row_rdk->assign_auditor_id);
									$this->db->where("kode_sbu", $kode_sbu_snack);
									$uang_snack = $this->db->get()->row();

									$this->db->select("total", false);
									$this->db->from("z_audit_internal_auditor_detail");
									$this->db->where("internal_auditor_id", $row_rdk->assign_auditor_id);
									$this->db->where("kode_sbu", $kode_sbu_penunjang);
									$uang_penunjang = $this->db->get()->row();

									$uang_penunjang_harian = ($uang_penunjang->total * 1) + ($uang_harian->total * 1);
									$total = $uang_penunjang_harian + ($uang_snack->total * 1);
									?>
									<tr>
										<td align="center"><?=$no?></td>
										<td align="center">RDK</td>
										<td><?=$row_rdk->auditor_gelar_depan.' '.$row_rdk->auditor_name.' '.$row_rdk->auditor_gelar_belakang?></td>
										<td align="center"><?=tanggal($ftanggal_awal)?></td>
										<td align="center"><?=tanggal($ftanggal_akhir)?></td>
										<td align="center"><?=$day?></td>
										<td align="center"><?=$row_rdk->auditor_golongan_biaya?></td>
										<td align="right"><?=rupiah($uang_penunjang_harian)?></td>
										<td align="right"><?=rupiah($uang_snack->total)?></td>
										<td align="right"><?=rupiah($total)?></td>
									</tr>
									<?php
									$total_uang = $total_uang+$total;
								}
								?>
								<tr>
									<td colspan="9" align="right">Total</td>
									<td align="right"><?=rupiah($total_uang)?></td>
								</tr>
							</table>
							<?php
						}
						//perjadin
						else
						{ 
							?>
							<table border='1' class="table_risk" cellspacing='0' cellpadding="0">
								<tr>
									<td align="center" colspan="15"><h1>Rencana Operasional - Perjalanan Dinas<br><?=$header->tugas?></h1></td>
								</tr>
								<tr>
									<th>No</th>
									<th>Kegiatan/Alokasi</th>
									<th>Susunan Tim</th>
									<th>Dari Tanggal</th>
									<th>s/d Tanggal</th>
									<th>Hari</th>
									<th>Gol</th>
									<th>Uang Harian</th>
									<th>Uang Hotel</th>
									<th>Total Akomodasi</th>
									<th>Plan/Darat</th>
									<th>Taxi Bandara</th>
									<th>Taxi Lokasi</th>
									<th>Total Transport</th>
									<th>Total Biaya</th>
								</tr>
								<?php
								$no = 0;
								$total_uang = 0;
								foreach ($result_ro as $row_perjadin) 
								{
									$no++;
									$ftanggal_awal  = $row_perjadin->assign_auditor_start_date;
									$ftanggal_akhir = $row_perjadin->assign_auditor_end_date;

									$awal           	  = new DateTime($ftanggal_awal);
									$akhir          	  = new DateTime($ftanggal_akhir);
									$interval       	  = $awal->diff($akhir);
									$day  		    	  = $interval->days + 1;
									$kode_sbu_harian 	  = strtolower('uh_'.$row_perjadin->auditor_golongan_biaya);
									$kode_sbu_penunjang   = strtolower('penunjang');
									$kode_sbu_hotel       = strtolower('htl_'.$row_perjadin->auditor_golongan_biaya);
									$kode_sbu_pesawat_eko = strtolower('pswt_eko');
									$kode_sbu_pesawat_bis = strtolower('pswt_bis');
									$kode_sbu_trans_lokal = strtolower('trans_lkl');
									$kode_sbu_trans_bdr   = strtolower('trans_bdr');
									$kode_sbu_transport   = strtolower('transport');
									$kode_sbu_taxi   	  = strtolower('taxi');
									$kode_sbu_snack   	  = strtolower('snack');

									$this->db->select("total", false);
									$this->db->from("z_audit_internal_auditor_detail");
									$this->db->where("internal_auditor_id", $row_perjadin->assign_auditor_id);
									$this->db->where("kode_sbu", $kode_sbu_harian);
									$uang_harian = $this->db->get()->row();

									$this->db->select("total", false);
									$this->db->from("z_audit_internal_auditor_detail");
									$this->db->where("internal_auditor_id", $row_perjadin->assign_auditor_id);
									$this->db->where("kode_sbu", $kode_sbu_penunjang);
									$uang_penunjang = $this->db->get()->row();

									$uang_penunjang_harian = ($uang_penunjang->total * 1) + ($uang_harian->total * 1);

									$this->db->select("total", false);
									$this->db->from("z_audit_internal_auditor_detail");
									$this->db->where("internal_auditor_id", $row_perjadin->assign_auditor_id);
									$this->db->where("kode_sbu", $kode_sbu_hotel);
									$uang_hotel = $this->db->get()->row();

									$this->db->select("total", false);
									$this->db->from("z_audit_internal_auditor_detail");
									$this->db->where("internal_auditor_id", $row_perjadin->assign_auditor_id);
									$this->db->where("kode_sbu", $kode_sbu_pesawat_eko);
									$uang_pswt_eko = $this->db->get()->row();

									$this->db->select("total", false);
									$this->db->from("z_audit_internal_auditor_detail");
									$this->db->where("internal_auditor_id", $row_perjadin->assign_auditor_id);
									$this->db->where("kode_sbu", $kode_sbu_pesawat_bis);
									$uang_pswt_bis = $this->db->get()->row();

									$this->db->select("total", false);
									$this->db->from("z_audit_internal_auditor_detail");
									$this->db->where("internal_auditor_id", $row_perjadin->assign_auditor_id);
									$this->db->where("kode_sbu", $kode_sbu_trans_lokal);
									$uang_trans_lokal = $this->db->get()->row();

									$this->db->select("total", false);
									$this->db->from("z_audit_internal_auditor_detail");
									$this->db->where("internal_auditor_id", $row_perjadin->assign_auditor_id);
									$this->db->where("kode_sbu", $kode_sbu_trans_bdr);
									$uang_taxi_bndr = $this->db->get()->row();

									$this->db->select("total", false);
									$this->db->from("z_audit_internal_auditor_detail");
									$this->db->where("internal_auditor_id", $row_perjadin->assign_auditor_id);
									$this->db->where("kode_sbu", $kode_sbu_transport);
									$uang_transport = $this->db->get()->row();

									$this->db->select("total", false);
									$this->db->from("z_audit_internal_auditor_detail");
									$this->db->where("internal_auditor_id", $row_perjadin->assign_auditor_id);
									$this->db->where("kode_sbu", $kode_sbu_taxi);
									$uang_taxi = $this->db->get()->row();

									$uang_pesawat = ($uang_pswt_eko->total * 1) + ($uang_pswt_bis->total * 1);

									$this->db->select("total", false);
									$this->db->from("z_audit_internal_auditor_detail");
									$this->db->where("internal_auditor_id", $row_perjadin->assign_auditor_id);
									$this->db->where("kode_sbu", $kode_sbu_snack);
									$uang_snack = $this->db->get()->row();

									$total_akomodasi = ($uang_hotel->total * 1) +$uang_penunjang_harian;
									$transport_plan_darat = ($uang_pesawat->total * 1) + ($uang_trans_lokal->total * 1) + ($uang_transport->total * 1);
									$total_transport = ($uang_taxi_bndr->total * 1) + ($uang_taxi->total * 1) + $transport_plan_darat;
									$total = $total_akomodasi + $total_transport;
									?>
									<tr>
										<td align="center"><?=$no?></td>
										<td>
											<?=$row_perjadin->auditee_name?><br>
											<!-- <?=$row_perjadin->tujuan_kode?> - <?=$row_perjadin->propinsi_name?> -->
										</td>
										<td><?=$row_perjadin->auditor_gelar_depan.' '.$row_perjadin->auditor_name.' '.$row_perjadin->auditor_gelar_belakang?></td>
										<td align="center"><?=tanggal($ftanggal_awal)?></td>
										<td align="center"><?=tanggal($ftanggal_akhir)?></td>
										<td align="center"><?=$day?></td>
										<td align="center"><?=$row_perjadin->auditor_golongan_biaya?></td>
										<td align="right"><?=rupiah($uang_penunjang_harian)?></td>
										<td align="right"><?=rupiah($uang_hotel->total)?></td>
										<td align="right"><?=rupiah($total_akomodasi)?></td>
										<td align="right"><?=rupiah($transport_plan_darat)?></td>
										<td align="right"><?=rupiah($uang_taxi_bndr->total)?></td>
										<td align="right"><?=rupiah($uang_taxi->total)?></td>
										<td align="right"><?=rupiah($total_transport)?></td>
										<td align="right"><?=rupiah($total)?></td>
									</tr>
									<?php
									$total_uang = $total_uang + $total;
								}
								?>
								<tr>
									<td colspan="14" align="right">Total</td>
									<td align="right"><?=rupiah($total_uang)?></td>
								</tr>
							</table>
							<?php
						}
						?>
						<br>
						<div style="margin-left: 70%;font-family: arial;">
							<?php
							if($spt_final)
							{
								?>
								<p style="margin: 0px;font-size: x-small;">Jakarta, <?=tanggal($surat_tugas->tanggal_ro)?></p>
								<p style="font-size: x-small;"><?=$surat_tugas->auditor_jabatan_ttd_ro?></p>
								<br/>
								<br/>
								<p style="margin: 0px;font-size: x-small;"><?=$surat_tugas->auditor_gelar_depan_ttd_ro." ".$surat_tugas->auditor_nama_ttd_ro." ".$surat_tugas->auditor_gelar_belakang_ttd?></p>
								<p style="margin: 0px;font-size: x-small;">NIP <?=$surat_tugas->auditor_nip_ttd_ro?></p>
								<input type='hidden' name='ttd_ro_id' value='<?=$surat_tugas->auditor_id_ttd_ro.";".$surat_tugas->auditor_jabatan_ttd_ro?>'>
								<input type='hidden' name='tanggal_ro' value='<?=$surat_tugas->tanggal_ro?>'>
								<?php
							}
							else
							{
								?>
								<p style="font-size: 14px;line-height: 24px;color: #555;margin: 0px;">Jakarta, <input type="text" size="10" name="tanggal_ro" id="tanggal_ro" value="<?=$tanggal_ro?>"style="font-size: 12px;line-height: 24px;color: #555;"></p>
								<?=form_dropdown('auditor_id_ttd_ro',$list_auditor_ttd,set_value('auditor_id_ttd_ro',isset($default['auditor_id_ttd_ro']) ? $default['auditor_id_ttd_ro'] : $surat_tugas->auditor_id_ttd_ro.'|'.$surat_tugas->auditor_jabatan_ttd_ro),'', "id='auditor_id_ttd' class='form-control' style='width: 100%;font-size: 14px;' required")?>
								<?php
							}
							?>
						</div>

						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<div class="col-lg-12 col-sm-12">
								<div class="card direct-chat direct-chat-primary">
									<div class="card-header">
										<h3 class="card-title"><i class="fa fa-comment-alt"></i> List Komentar</h3>
										<div class="card-tools">
											<span data-toggle="tooltip" title="3 New Messages" class="badge badge-primary"><?=$komentar->jumlah_komentar?></span>
											<button type="button" class="btn btn-tool" data-card-widget="collapse">
												<i class="fas fa-minus"></i>
											</button>
										</div>
									</div>
									<div class="card-body">
										<div class="direct-chat-messages" style="max-height: 250px;height: auto;">
											<?php
											if ($komentar_result) 
											{
												foreach ($komentar_result as $row) 
												{
													if ($row->created_by == $this->auth->user_id()) 
													{
														$position  = 'right';
														$position2 = 'right';
														$position3 = 'left';
													}
													else
													{
														$position  = '';
														$position2 = 'left';
														$position3 = 'right';
													}

													$exOn  = explode(" ", $row->created_on);
													$exJam = explode(":", $exOn[1]);

													if ($exJam[0] <= 12) 
													{
														$time_format = 'AM';
													}
													else
													{
														$time_format = 'PM';
													}

													if ($row->foto != '') 
													{
														$foto = $row->foto;
													}
													else
													{
														$foto = base_url().'/assets/simwas-assets/dist/img/user2-160x160.jpg';
													}

													if ($row->nama != '') 
													{
														$sender_name = $row->nama;
													}
													else
													{
														$sender_name = $row->display_name;
													}
													?>
													<div class="direct-chat-msg <?=$position?>">
														<div class="direct-chat-infos clearfix">
															<span class="direct-chat-name float-<?=$position2?>"><?=$sender_name?></span>
															<span class="direct-chat-timestamp float-<?=$position3?>"><?=tanggal($row->created_on)?> <?=$exJam[0]?> : <?=$exJam[1]?> <?=$time_format?></span>
														</div>
														<img class="direct-chat-img" src="<?=$foto?>" alt="message user image">
														<div class="direct-chat-text">
															<?=$row->message?>
														</div>
													</div>
													<?php
												}
											}
											else
											{
												?>
												<center>
													<h6 style="background-image: -webkit-linear-gradient(top,#ffbbbb,#ff4545);padding: 10px;font-weight: 800;color: white;border-radius: 5px;"><i class="fa fa-info-circle"></i> Data komentar tidak tersedia :(</h6>
												</center>
												<?php
											}
											?>
										</div>
									</div>
								</div>
							</div>
						</div>
						<?php
						if ($surat_tugas->status != 2) 
						{
							?>
							<hr style="border-top: 1px dashed #c1c1c1">
							<div class="form-group row">
								<div class="col-sm-2">
									<label>Isi Komentar</label>
								</div>
								<div class="col-sm-6">
									<textarea type="text" class="form-control" id="komentar" name="komentar" placeholder="Komentar" rows="2"></textarea>
								</div>
							</div>
							<?php
						}
						?>
						<input type="hidden" class="form-control" name="internal_id" value="<?=$internal_id?>">
						<input type="hidden" class="form-control" name="id" value="<?=$surat_tugas->id?>">
						<?php
						if ($surat_tugas->status == 0 || $surat_tugas->status == 3 || $surat_tugas->status == 4) 
						{
							?>
							<hr style="border-top: 1px dashed #c1c1c1">
							<div class="form-group row">
								<div class="col-sm-3">
									<button type="button" id="back" class="btn btn-default" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-arrow-left"></i> Kembali</button>
								</div>
								<div class="col-sm-3">
									<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-block bg-gradient-navy" name="simpan" value="submit" style="width: 100%;">Simpan <i class="fa fa-check"></i></button>
								</div>
								<div class="col-sm-3">
									<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-block bg-gradient-navy" name="simpan_ajukan" value="submit" style="width: 100%;">Simpan dan Ajukan <i class="fa fa-arrow-right"></i></button>
								</div>
								<div class="col-sm-3">
									<button type="button" id="cetak_ro" class="btn btn-secondary" style="width: 100%;border-color: #f48027;font-weight: 800;color: #ffffff;background-image: -webkit-linear-gradient(top,#ffc822,#f47b28);">Cetak RO <i class="fa fa-print"></i></button>
								</div>
							</div>
							<?php
						}
						else if ($surat_tugas->status == 1) 
						{
							?>
							<hr style="border-top: 1px dashed #c1c1c1">
							<div class="form-group row">
								<div class="col-sm-3">
									<button type="button" id="back" class="btn btn-default" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-arrow-left"></i> Kembali</button>
								</div>
								<div class="col-sm-3">
									<button type="submit" onclick="return confirm('Apakah anda yakin surat tugas akan di tolak?')" class="btn btn-danger" name="tolak" value="submit" style="width: 100%;">Tolak Pengajuan <i class="fa fa-times"></i></button>
								</div>
								<div class="col-sm-3">
									<button type="submit" onclick="return confirm('Apakah anda yakin surat tugas akan di setujui?')" class="btn btn-success" name="setujui" value="submit" style="width: 100%;">Setujui <i class="fa fa-check"></i></button>
								</div>
								<div class="col-sm-3">
									<button type="button" id="cetak_ro" class="btn btn-secondary" style="width: 100%;border-color: #f48027;font-weight: 800;color: #ffffff;background-image: -webkit-linear-gradient(top,#ffc822,#f47b28);">Cetak RO <i class="fa fa-print"></i></button>
								</div>
							</div>
							<?php
						}
						else if($surat_tugas->status == 2)
						{
							?>
							<hr style="border-top: 1px dashed #c1c1c1">
							<div class="form-group row">
								<div class="col-sm-3">
									<button type="button" id="back" class="btn btn-default" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-arrow-left"></i> Kembali</button>
								</div>
								<?php
								if ($surat_tugas->lock == 1) 
								{
									?>
									<div class="col-sm-3">
										<button type="submit" onclick="return confirm('Apakah anda yakin surat tugas akan di unlock?')" class="btn btn-danger" name="unlock" value="submit" style="width: 100%;background-image: -webkit-linear-gradient(top,#35dcae,#02959c);border-color: #0fa7a0;color: white;font-weight: 800;">Unlock SPT <i class="fa fa-lock"></i></button>
									</div>
									<?php
								}
								?>
								<?php if($cek_count<50)
								{
									?>
									<div class="col-sm-3">
										<button type="button" id="cetak_spt" class="btn btn-secondary" style="width: 100%;border-color: #f48027;font-weight: 800;color: #ffffff;background-image: -webkit-linear-gradient(top,#ffc822,#f47b28);">Cetak SPT <i class="fa fa-print"></i></button>
									</div>
									<?php
								}
								else
								{
									?>
									<div class="col-sm-3">
										<button type="button" id="cetak_spt" class="btn btn-secondary" style="width: 100%;border-color: #f48027;font-weight: 800;color: #ffffff;background-image: -webkit-linear-gradient(top,#ffc822,#f47b28);">Cetak SPT <i class="fa fa-print"></i></button>
									</div>
									<div class="col-sm-3">
										<button type="button" id="cetak_lampiran_spt" class="btn btn-secondary" style="width: 100%;border-color: #f48027;font-weight: 800;color: #ffffff;background-image: -webkit-linear-gradient(top,#ffc822,#f47b28);">Cetak Lampiran SPT <i class="fa fa-print"></i></button>
									</div>
									<?php
								}
								?>
								<div class="col-sm-3">
									<button type="button" id="cetak_ro" class="btn btn-secondary" style="width: 100%;border-color: #f48027;font-weight: 800;color: #ffffff;background-image: -webkit-linear-gradient(top,#ffc822,#f47b28);">Cetak RO <i class="fa fa-print"></i></button>
								</div>
							</div>
							<?php
						}
						else
						{
							?>
							<hr style="border-top: 1px dashed #c1c1c1">
							<div class="form-group row">
								<div class="col-sm-6">
									<button type="button" id="back" class="btn btn-default" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-arrow-left"></i> Kembali</button>
								</div>
								<div class="col-sm-6">
									<button type="button" id="cetak_ro" class="btn btn-secondary" style="width: 100%;border-color: #f48027;font-weight: 800;color: #ffffff;background-image: -webkit-linear-gradient(top,#ffc822,#f47b28);">Cetak RO <i class="fa fa-print"></i></button>
								</div>
							</div>
							<?php
						}
						?>
					</div>
					<?php echo form_close()?>
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		$('.select2').select2();	

		$("#tanggal_ro").datepicker({
			dateFormat: 'yy-mm-dd',
			nextText: "",
			prevText: "",
			changeYear: true,
			changeMonth: true,
		});

		$("#tanggal_spt").datepicker({
			dateFormat: 'yy-mm-dd',
			nextText: "",
			prevText: "",
			changeYear: true,
			changeMonth: true,
		});

		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/manajemen/non_pelaksanaan");
		});	
	});
</script>