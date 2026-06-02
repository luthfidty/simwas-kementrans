<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/css/fileinput.css" media="all" rel="stylesheet" type="text/css"/>
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.css" media="all" rel="stylesheet" type="text/css"/>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/piexif.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/sortable.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/fileinput.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/fr.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/es.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/fas/theme.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.js" type="text/javascript"></script>
<style type="text/css">
	.dt-buttons {
		width: 100%;
		margin-bottom: 10px;
	}
	.dt-buttons.btn-group{
		width: auto !important;
		float: left;
		margin-right: 2%;
	}
	.dataTables_filter {
		float: left;
		margin-top: 4px;
		margin-right: 2%;
		text-align: left;
	}
	.dataTables_info {
		float: right;
	}
	.dataTables_length{
		float: right;
		margin-top: 4px;
		margin-left: 2%;
	}
	.dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
		color: #fff;
		text-decoration: none;
		background-color: #dc3a4a;
		outline: 0;
	}
	.dropdown-menu>li>a {
		display: block;
		padding: 3px 20px;
		clear: both;
		font-weight: 400;
		line-height: 1.42857143;
		color: #333;
		white-space: nowrap;
	}
	.nav-tabs.flex-column .nav-item.show .nav-link, .nav-tabs.flex-column .nav-link.active {
		border-color: #dee2e6 transparent #dee2e6 #dee2e6;
		color: #ffffff;
		font-weight: 800;
		background: #001225;
	}
	.nav-tabs.flex-column .nav-link {
		border-bottom-left-radius: .25rem;
		border-top-right-radius: 0;
		margin-right: -1px;
		color: grey;
	}

	.img-circle-sm {
		border-radius: 50%;
		width: 32px;
		height: 32px;
		margin: 3px;
	}
	.users-list>li {
		float: left;
		padding: 10px;
		text-align: center;
		width: 10%;
	}
	dl, ol, ul {
		padding: 0px 0px 0px 15px;
		margin-top: 0;
		margin-bottom: 0rem;
	}
	p {
		margin-top: 0;
		margin-bottom: 0rem;
	}

	.timeline {
		width: 100%;
		max-width: 800px;
		background: #fff;
		padding: 25px 50px;
		margin: 0px;
		position: relative;
	}
	.timeline:before {
		content: "";
		position: absolute;
		top: 0px;
		left: calc(33% + 15px);
		bottom: 0px;
		width: 4px;
		background: #ddd;
	}
	.timeline:after {
		content: "";
		display: table;
		clear: both;
	}

	.entry {
		clear: both;
		text-align: left;
		position: relative;
	}
	.entry .title {
		margin-bottom: 0.5em;
		float: left;
		width: 33%;
		padding-right: 30px;
		text-align: right;
		position: relative;
	}
	.entry .title:before {
		content: "";
		position: absolute;
		width: 8px;
		height: 8px;
		border: 4px solid salmon;
		background-color: #fff;
		border-radius: 100%;
		top: 15%;
		right: -8px;
		z-index: 99;
	}
	.entry .title h3 {
		margin: 0;
		font-size: 100%;
	}
	.entry .title p {
		margin: 0;
		font-size: 100%;
	}
	.entry .body {
		margin: 0 0 2em;
		float: right;
		width: 66%;
		padding-left: 30px;
	}
	.entry .body p {
		line-height: 1.4em;
	}
	.entry .body p:first-child {
		margin-top: 0;
		font-weight: 400;
	}
	.entry .body ul {
		color: #aaa;
		padding-left: 0;
		list-style-type: none;
	}
	.entry .body ul li:before {
		content: "–";
		margin-right: 0.5em;
	}
</style>
<?php
function custom_echo($x, $length)
{
	if(strlen($x)<=$length)
	{
		echo $x;
	}
	else
	{
		$y=substr($x,0,$length) . '...';
		echo $y;
	}
}
?>
<div id="floatmenu" class="label label-inverse">  
	<button type="button" class="btn btn-block bg-gradient-navy action-tindak-lanjut" title="Tambah Tindak Lanjut Rekomendasi" ><i class="fa fa-plus"></i></button>
</div>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-lg-4 col-md-12 col-sm-12">
				<div class="row">
					<div class="col-sm-12 mb-2">
						<button type="button" id="back" class="btn btn-default" style="width: 100%;background: white;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
					</div>
					<div class="col-sm-12">
						<div class="card">
							<div class="card-header">
								<h3 class="card-title"><i class="ion-clipboard"></i> Status Final</h3>
							</div>
							<div class="card-body" style="padding: 10px;">
								<div class="row">
									<div class="col-lg-12 col-md-12 col-sm-12">
										<?php
										if ($header->status_tl == 1) 
										{
											$status_final = 'Sesuai';
											$background_final = 'green';
											$color_final = 'white';
										}
										else if ($header->status_tl == 2) 
										{
											$status_final = 'Belum Sesuai';
											$background_final = 'orange';
											$color_final = 'black';
										}
										else if ($header->status_tl == 3) 
										{
											$status_final = 'Belum Di Tindaklanjuti';
											$background_final = 'gray';
											$color_final = 'black';
										}
										else if ($header->status_tl == 4) 
										{
											$status_final = 'Tidak Dapat Di Tindaklanjuti';
											$background_final = 'red';
											$color_final = 'white';
										}
										else
										{
											$status_final = 'Belum Di Tindaklanjuti';
											$background_final = 'gray';
											$color_final = 'black';
										}
										?>
										<table align="center" class="table table-bordered table-sm">
											<tr style="font-size: x-large;background: <?=$background_final?>;color: <?=$color_final?>;font-weight: 800;">
												<td align="center"><?=$status_final?></td>
											</tr>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-sm-12">
						<div class="card">
							<div class="card-header">
								<h3 class="card-title"><i class="ion-clipboard"></i> Detail LHP</h3>
							</div>
							<div class="card-body" style="padding: 10px;">
								<div class="row">
									<div class="col-lg-12 col-md-12 col-sm-12">
										<table align="center" class="table table-bordered table-sm">
											<tr style="font-size: 14px;background: #dee2e6;font-weight: 800;">
												<td colspan="3" align="center">LHP</td>
											</tr>
											<tr style="font-size: 14px;">
												<td valign="top" width="10%">Nomor LHP</td>
												<td align="center" valign="top" width="2%">:</td>
												<td colspan="4"><?=$header->nomor_lhp?></td>
											</tr>
											<tr style="font-size: 14px;">
												<td valign="top" width="10%">Tahun Audit</td>
												<td align="center" valign="top" width="2%">:</td>
												<td colspan="4"><?=$header->tahun_audit?></td>
											</tr>
											<tr style="font-size: 14px;">
												<td valign="top">Judul LHP</td>
												<td align="center" valign="top">:</td>
												<td colspan="4" valign="top"><?=$header->judul_lhp?></td>
											</tr>
											<tr style="font-size: 14px;">
												<td valign="top">Satuan Kerja</td>
												<td align="center" valign="top">:</td>
												<td colspan="4" valign="top">
													<?=$header->satker?>
												</td>
											</tr>
											<tr style="font-size: 14px;background: #dee2e6;font-weight: 800;">
												<td colspan="3" align="center">Temuan</td>
											</tr>
											<tr style="font-size: 14px;">
												<td valign="top" width="10%">Judul Temuan</td>
												<td align="center" valign="top" width="2%">:</td>
												<td colspan="4"><?=$header->judul_temuan?></td>
											</tr>
											<tr style="font-size: 14px;">
												<td valign="top" width="10%">Nilai Temuan</td>
												<td align="center" valign="top" width="2%">:</td>
												<td colspan="4"><b style="color: red;"><?=rupiah($header->nilai_temuan)?></b></td>
											</tr>
											<tr style="font-size: 14px;background: #dee2e6;font-weight: 800;">
												<td colspan="3" align="center">Rekomendasi</td>
											</tr>
											<tr style="font-size: 14px;">
												<td valign="top" width="10%">Judul Rekomendasi</td>
												<td align="center" valign="top" width="2%">:</td>
												<td colspan="4"><?=$header->rekomendasi_deskripsi?></td>
											</tr>
											<tr style="font-size: 14px;">
												<td valign="top" width="10%">Nilai Rekomendasi</td>
												<td align="center" valign="top" width="2%">:</td>
												<td colspan="4"><b style="color: red;"><?=rupiah($header->nilai)?></b></td>
											</tr>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>
					<?php
					if (($header->nilai * 1) > 0 && $result_closing) 
					{
						$nilai_rekomendasi = $header->nilai * 1;
						$j_sesuai 		   = $result_closing->jumlah_sesuai * 1;
						$j_belum_sesuai    = $result_closing->jumlah_belum_sesuai * 1;
						$j_belum_tl 	   = $result_closing->jumlah_belum_tl * 1;
						$j_tidak_dapat_tl  = $result_closing->jumlah_tidak_dapat_tl * 1;

						$j_pengurangan     = $j_sesuai + $j_tidak_dapat_tl;

						if ($header->status_tl == 1) 
						{
							$status_recent = 'Sesuai';
							$background_recent = 'green';
							$color_recent = 'white';
						}
						else if ($header->status_tl == 2) 
						{
							$status_recent = 'Belum Sesuai';
							$background_recent = 'orange';
							$color_recent = 'black';
						}
						else if ($header->status_tl == 3) 
						{
							$status_recent = 'Belum Di Tindaklanjuti';
							$background_recent = 'gray';
							$color_recent = 'white';
						}
						else if ($header->status_tl == 4) 
						{
							$status_recent = 'Tidak Dapat Di Tindaklanjuti';
							$background_recent = 'red';
							$color_recent = 'white';
						}
						else
						{
							$status_recent = 'Belum Di Tindaklanjuti';
							$background_recent = 'gray';
							$color_recent = 'white';
						}
						?>
						<div class="col-sm-12">
							<div class="card">
								<div class="card-header">
									<h3 class="card-title"><i class="ion-clipboard"></i> Saldo Tindak Lanjut</h3>
								</div>
								<div class="card-body" style="padding: 10px;">
									<div class="row">
										<div class="col-lg-12 col-md-12 col-sm-12">
											<table align="center" class="table table-bordered table-sm">
												<tr style="font-size: 14px;background: #dee2e6;font-weight: 800;">
													<td colspan="3" align="center"><b style="color: red;font-size: xx-large;">Rp. <?=rupiah($header->nilai - $j_pengurangan)?></b></td>
												</tr>
												<?php
												$total_nilai_tl = 0;
												$no_tl_closing = 1;
												foreach ($result as $row_closing) 
												{
													if ($row_closing->closing == 1) 
													{
														$total_nilai_tl += $row_closing->sesuai + $row_closing->tidak_dapat_tl;
														if ($row_closing->status_tl == 1) 
														{
															$status_closing = 'Sesuai';
															$background_closing = 'green';
															$color_closing = 'white';
														}
														else if ($row_closing->status_tl == 2) 
														{
															$status_closing = 'Belum Sesuai';
															$background_closing = 'orange';
															$color_closing = 'black';
														}
														else if ($row_closing->status_tl == 3) 
														{
															$status_closing = 'Belum Di Tindaklanjuti';
															$background_closing = 'gray';
															$color_closing = 'black';
														}
														else if ($row_closing->status_tl == 4) 
														{
															$status_closing = 'Tidak Dapat Di Tindaklanjuti';
															$background_closing = 'red';
															$color_closing = 'white';
														}
														?>
														<tr style="font-size: 14px;">
															<td valign="top" width="1%" align="center"><?=$no_tl_closing++?>.</td>
															<td valign="top" width="30%"><?=tanggal($row_closing->tanggal)?></td>
															<!-- <td valign="top" align="center" width="auto"><span class="badge" style="background: <?=$background_closing?>;color: <?=$color_closing?>;"><?=$status_closing?></span></td> -->
															<td align="right" valign="top" style="color: green;font-style: italic;">Rp. <?=rupiah($row_closing->sesuai + $row_closing->tidak_dapat_tl)?></td>
														</tr>
														<?php
													}
												}
												?>
												<tr style="font-size: 14px;font-weight: 800;">
													<td valign="top" colspan="2" align="center">Total Nilai TL</td>
													<td align="right" valign="top">Rp. <?=rupiah($total_nilai_tl)?></td>
												</tr>
											</table>
										</div>
									</div>
								</div>
							</div>
						</div>

						<div class="col-sm-12">
							<div class="card">
								<div class="card-header">
									<h3 class="card-title"><i class="ion-clipboard"></i> Penetapan Status Tindak Lanjut Saat Ini</h3>
								</div>
								<div class="card-body" style="padding: 10px;">
									<div class="row">
										<div class="col-lg-12 col-md-12 col-sm-12">
											<table align="center" class="table table-bordered table-sm" style="font-size: 14px;">
												<tr>
													<td>Penetapan Status</td>
													<td width="1%">:</td>
													<td><span class="badge" style="background: <?=$background_recent?>;color: <?=$color_recent?>;"><?=$status_recent?></span></td>
												</tr>
												<tr>
													<td>Nilai Sesuai</td>
													<td width="1%">:</td>
													<td><?=rupiah($header->sesuai)?></td>
												</tr>
												<tr>
													<td>Nilai Belum Sesuai</td>
													<td width="1%">:</td>
													<td><?=rupiah($header->belum_sesuai)?></td>
												</tr>
												<tr>
													<td>Nilai Belum TL</td>
													<td width="1%">:</td>
													<td><?=rupiah($header->belum_tl)?></td>
												</tr>
												<tr>
													<td>Nilai Tidak Dapat TL</td>
													<td width="1%">:</td>
													<td><?=rupiah($header->tidak_dapat_tl)?></td>
												</tr>
											</table>
										</div>
									</div>
								</div>
							</div>
						</div>
						<?php
					}
					?>
				</div>
			</div>
			<div class="col-lg-8 col-md-12 col-sm-12">
				<div class="row">
					<div class="col-sm-12">
						<div class="card card-navy card-outline card-outline-tabs">
							<div class="card-header p-0 border-bottom-0">
								<ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
									<li class="pt-2 px-3" style="padding-top: 0.8rem!important;"><h3 class="card-title"><i class="ion-android-done-all" style="color: green;"></i> Daftar TL :</h3></li>
									<?php
									if ($result) 
									{
										$no_tl = 1;
										foreach ($result as $row_tl) 
										{
											if ($tabs) 
											{
												if ($tabs == $row_tl->id) 
												{
													$active = 'active';
													$selected = 'true';
													$tab = 'tab-pane text-left fade show active';
												}
												else
												{
													$active = '';
													$selected = 'false';
													$tab = 'tab-pane fade';
												}
											}
											else
											{
												if ($no_tl == 1) 
												{
													$active = 'active';
													$selected = 'true';
													$tab = 'tab-pane text-left fade show active';
												}
												else
												{
													$active = '';
													$selected = 'false';
													$tab = 'tab-pane fade';
												}
											}
											?>
											<li class="nav-item">
												<a class="nav-link <?=$active?>" id="tl-<?=$row_tl->id?>-tab" data-toggle="pill" href="#tl-<?=$row_tl->id?>" role="tab" aria-controls="tl-<?=$row_tl->id?>" aria-selected="<?=$selected?>"><b>TL <?=$no_tl++?></b></a>
											</li>
											<?php
										}
									}
									?>
								</ul>
							</div>
							<div class="card-body" style="padding: 10px;overflow: auto;">
								<div class="tab-content" id="custom-tabs-four-tabContent">
									<?php
									if ($result) 
									{
										$no_tl = 1;
										foreach ($result as $row_tl) 
										{
											if ($tabs) 
											{
												if ($tabs == $row_tl->id) 
												{
													$active = 'active';
													$selected = 'true';
													$tab = 'tab-pane text-left fade show active';
												}
												else
												{
													$active = '';
													$selected = 'false';
													$tab = 'tab-pane fade';
												}
											}
											else
											{
												if ($no_tl == 1) 
												{
													$active = 'active';
													$selected = 'true';
													$tab = 'tab-pane text-left fade show active';
												}
												else
												{
													$active = '';
													$selected = 'false';
													$tab = 'tab-pane fade';
												}
											}

											if($row_tl->status == 1){
												$status = "Telah Diajukan";
												$background = "orange";
												$color      = "black";
											}else if($row_tl->status == 2){
												$status = "Telah Diajukan Ke Satker";
												$background = "orange";
												$color      = "black";
											}else if($row_tl->status == 3){
												$status = "Telah Diclosing & Disetujui";
												$background = "#28a745";
												$color      = "white";
											}else if($row_tl->status == 4){
												if ($row_tl->closing == 0) 
												{
													$status = "Telah Dikembalikan & Tidak Disetujui Satker";
													$background = "red";
													$color      = "white";
												}
												else
												{
													$status = "Telah Diclosing & Disetujui";
													$background = "#28a745";
													$color      = "white";
												}
											}else if($row_tl->status == 5){
												$status = "Telah Diajukan Ke Inspektorat";
												$background = "orange";
												$color      = "black";
											}else if($row_tl->status == 6){
												$status = "Pengajuan Revisi Oleh Satker";
												$background = "red";
												$color      = "white";
											}else{
												$status = "Belum Diajukan";
												$background = "#dee2e6";
												$color      = "black";
											}

											$this->db->select("*", false);
											$this->db->from("z_audit_internal_tlhp_tindaklanjut_detail");
											$this->db->where("internal_tlhp_tindaklanjut_id", $row_tl->id);
											$this->db->where("inspektorat_id", 1);
											$this->db->where("revisi", 1);
											$this->db->where("deleted", 0);
											$sekretaris_rev = $this->db->get()->row();

											$this->db->select("*", false);
											$this->db->from("z_audit_internal_tlhp_tindaklanjut_detail");
											$this->db->where("internal_tlhp_tindaklanjut_id", $row_tl->id);
											$this->db->where("inspektorat_id", $pemeriksa->inspektorat_id);
											$this->db->where("revisi", 1);
											$this->db->where("deleted", 0);
											$inspektorat_rev = $this->db->get()->row();

											$this->db->select("*", false);
											$this->db->from("z_audit_internal_tlhp_tindaklanjut_detail");
											$this->db->where("internal_tlhp_tindaklanjut_id", $row_tl->id);
											$this->db->where("inspektorat_id", 1);
											$this->db->where("revisi", 0);
											$this->db->where("deleted", 0);
											$sekretaris = $this->db->get()->row();

											$this->db->select("*", false);
											$this->db->from("z_audit_internal_tlhp_tindaklanjut_detail");
											$this->db->where("internal_tlhp_tindaklanjut_id", $row_tl->id);
											$this->db->where("inspektorat_id", $pemeriksa->inspektorat_id);
											$this->db->where("revisi", 0);
											$this->db->where("deleted", 0);
											$inspektorat = $this->db->get()->row();

											$no_tl++;
											?>
											<div class="<?=$tab?>" id="tl-<?=$row_tl->id?>" role="tabpanel" aria-labelledby="tl-<?=$row_tl->id?>-tab">
												<table align="center" class="table table-bordered table-sm">
													<tr style="font-size: 14px;background: #dee2e6;font-weight: 800;">
														<td colspan="3" align="center">Tindak Lanjut Hasil Pengawasan</td>
													</tr>
													<tr style="font-size: 14px;">
														<td valign="top" width="15%">Tanggal TL</td>
														<td align="center" valign="top" width="2%">:</td>
														<td colspan="4"><?=tanggal($row_tl->tanggal)?></td>
													</tr>
													<tr style="font-size: 14px;">
														<td valign="top" width="15%">Uraian TL</td>
														<td align="center" valign="top" width="2%">:</td>
														<td colspan="4"><?=$row_tl->deskripsi?></td>
													</tr>
													<tr style="font-size: 14px;">
														<td valign="top" width="15%">Tanggal Renaksi</td>
														<td align="center" valign="top" width="2%">:</td>
														<td colspan="4"><?=tanggal($row_tl->tanggal)?></td>
													</tr>
													<tr style="font-size: 14px;">
														<td valign="top" width="15%">Uraian Renaksi</td>
														<td align="center" valign="top" width="2%">:</td>
														<td colspan="4"><?=$row_tl->rencana_aksi?></td>
													</tr>
													<tr style="font-size: 14px;">
														<td valign="top" width="15%">Nilai TL</td>
														<td align="center" valign="top" width="2%">:</td>
														<td colspan="4"><b><i style="color: green;"><?=$row_tl->currency?></i> <?=rupiah($row_tl->nilai)?></b></td>
													</tr>
													<tr style="font-size: 14px;">
														<td valign="top" width="15%">Created By</td>
														<td align="center" valign="top" width="2%">:</td>
														<td colspan="4"><?=$row_tl->created_nama?></td>
													</tr>
													<tr style="font-size: 14px;">
														<td valign="top" width="15%">Status</td>
														<td align="center" valign="top" width="2%">:</td>
														<td colspan="4"><span class="badge" style="background: <?=$background?>;color: <?=$color?>"><?=$status?></span></td>
													</tr>
												</table>
												<div class="row">
													<div class="col-12">
														<center>
															<h6><i class="ion ion-clipboard mr-1"></i> Daftar Lampiran</h6>
															<hr style="border-top: 1px dashed #c1c1c1" class="mt-0 mb-2">
														</center>
													</div>

													<div class="col-12 mb-2">
														<table class="table table-bordered table-sm">
															<thead>
																<tr style="background: #00679e;color: white;">
																	<th width="1%">No</th>
																	<th>Nama File</th>
																	<th>Waktu Upload</th>
																	<th>Keterangan</th>
																	<th>Aksi</th>
																</tr>
															</thead>
															<tbody>
																<?php
																$this->db->select("a.*, b.display_name as nama", false);
																$this->db->from("z_audit_internal_lampiran a");
																$this->db->join("users b","a.created_by = b.id","LEFT");
																$this->db->where("a.deleted", 0);
																$this->db->where("a.kode", $row_tl->id);
																$this->db->where("a.kategori", "LAMPIRAN TINDAKLANJUT");
																$this->db->order_by("a.created_on","DESC");
																$lampiran = $this->db->get()->result();
																if ($lampiran) 
																{
																	$no_lampiran = 1;
																	foreach ($lampiran as $row_lampiran) 
																	{
																		?>
																		<tr style="font-size: 11pt;">
																			<td align="center"><?=$no_lampiran++?></td>
																			<td title="<?=$row_lampiran->file_pendukung?>"><a href="<?=base_url().'uploads/lampiran/'.$row_lampiran->file_pendukung?>" target="_blank"><?=custom_echo($row_lampiran->file_pendukung, 50)?></a></td>
																			<td><i class="fa fa-calendar" style="color: darkgray;"></i> <?=tanggal($row_lampiran->created_on)?> <i class="fa fa-clock" style="color: darkgray;"></i> <?=date('h:i', strtotime($row_lampiran->created_on))?></td>
																			<td><?=$row_lampiran->keterangan?></td>
																			<td width="5%" align="center">
																				<?php
																				if ($row_tl->status == 0) 
																				{
																					?>
																					<button type="button" id="hapus-lampiran-<?=$row_lampiran->id?>" class="btn btn-tool" title="Hapus Lampiran"><i class="fa fa-trash" style="color: red;"></i></button>
																					<?php
																				}
																				?>
																			</td>
																		</tr>
																		<script type="text/javascript">
																			$(document).ready(function () {
																				$('#hapus-lampiran-<?=$row_lampiran->id?>').bind('click', function(e) {
																					var setuju = confirm('Apakah anda yakin data sudah benar?');
																					if(setuju==true)
																					{
																						e.preventDefault();
																						window.location.replace("<?php echo site_url();?>tlhp/internal/tindaklanjut_lampiran_delete/<?=base64_encode($id)?>/<?=base64_encode($row_tl->id)?>/<?=base64_encode($row_lampiran->id)?>");
																					}
																				});
																			});
																		</script>
																		<?php
																	}
																}
																else
																{
																	?>
																	<tr>
																		<td colspan="5" align="center" style="color: grey;font-size: 11pt;">Lampiran tidak tersedia</td>
																	</tr>
																	<?php
																}
																?>
															</tbody>
														</table>
													</div>
													<?php
													if ($row_tl->status == 0) 
													{
														?>
														<div class="col-12 mb-3" id="add-lampiran-<?=$row_tl->id?>">
															<button type="button" class="btn btn-default" style="width: 100%;">Klik disini untuk menambahkan lampiran <i class="fa fa-upload"></i></button>
														</div>

														<div class="col-12 mb-2" id="space-lampiran-<?=$row_tl->id?>" style="display: none;">
															<?php echo form_open_multipart(site_url()."tlhp/internal/tindaklanjut_upload", 'class="form-horizontal form-validation" '); ?>
															<div class="row">
																<div class="col-lg-12">
																	<div class="file-loading">
																		<input name="files[]" required data-show-upload="false" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
																	</div>
																</div>
																<div class="col-lg-12">
																	<hr style="border-top: 1px dashed #c1c1c1;margin-bottom: 0px;">
																	<div class="form-group row">
																		<label class="col-sm-12 col-form-label">Keterangan Lampiran</label>
																		<div class="col-sm-12">
																			<textarea type="text" class="form-control" name="keterangan" id="keterangan" placeholder="Keterangan Lampiran"></textarea> 
																		</div>
																	</div>
																	<input type="hidden" name="rekomendasi_satker_id" value="<?=$id?>">
																	<input type="hidden" name="tindaklanjut_id" value="<?=$row_tl->id?>">
																	<input type="hidden" name="internal_id" value="<?=$internal_id?>">
																	<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-primary" name="upload" value="upload" style="width: 100%;">Upload Lampiran <i class="fa fa-upload"></i></button>
																</div>
															</div>
															<?php echo form_close()?>
														</div>
														<?php
													}
													?>
													<?php
													if ($row_tl->status != 0) 
													{
														?>
														<div class="col-sm-12 mb-2">
															<div class="row">
																<div class="col-sm-6 mb-2">
																	<?php
																	if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12 || $this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 6 || $this->session->userdata('role_id') == 36) 
																	{
																		?>
																		<center>
																			<h6><i class="fas fa-building mr-1" style="color: green;"></i> Penetapan Status Sekretaris Inspektorat</h6>
																			<hr style="border-top: 1px dashed #c1c1c1;margin-bottom: 10px !important;" class="mt-0 mb-0">
																		</center>
																		<?php
																	}
																	else
																	{
																		if ($row_tl->status == 1 && $row_tl->closing == 0 || $row_tl->status == 4 && $row_tl->closing == 0) 
																		{
																			?>
																			<a class="btn btn-app" id="penetapan_status_ses_<?=$row_tl->id?>" style="width: 100%;margin: 0px;    background: #000e1c;color: white;font-size: smaller;">
																				<i class="fas fa-building"></i> Penetapan Status Sekretaris Inspektorat
																			</a>
																			<?php
																		}
																		else
																		{
																			?>
																			<center>
																				<h6><i class="fas fa-building mr-1" style="color: green;"></i> Penetapan Status Sekretaris Inspektorat</h6>
																				<hr style="border-top: 1px dashed #c1c1c1;margin-bottom: 10px !important;" class="mt-0 mb-0">
																			</center>
																			<?php
																		}
																	}
																	?>

																	<?php
																	if ($row_tl->status == 4) 
																	{
																		if ($sekretaris_rev) 
																		{
																			if ($sekretaris_rev->status == 1) 
																			{
																				$status_ses = 'Sesuai';
																			}
																			else if ($sekretaris_rev->status == 2) 
																			{
																				$status_ses = 'Belum Sesuai';
																			}
																			else if ($sekretaris_rev->status == 3) 
																			{
																				$status_ses = 'Belum Di Tindaklanjuti';
																			}
																			else if ($sekretaris_rev->status == 4) 
																			{
																				$status_ses = 'Tidak Dapat Di Tindaklanjuti';
																			}
																			?>
																			<table class="table table-bordered table-sm" style="font-size: 14px;color: #b7b7b7;">
																				<tr style="background: aliceblue;">
																					<td colspan="3" align="center"><b>Semula :</b></td>
																				</tr>
																				<tr>
																					<td>Penetapan Status</td>
																					<td width="1%">:</td>
																					<td style="text-decoration: line-through;"><span class="badge"><?=$status_ses?></span></td>
																				</tr>
																				<tr>
																					<td>Tanggal Penetapan Status</td>
																					<td width="1%">:</td>
																					<td style="text-decoration: line-through;"><?=tanggal($sekretaris_rev->tanggal)?></td>
																				</tr>
																				<tr>
																					<td>Nilai Sesuai</td>
																					<td width="1%">:</td>
																					<td style="font-weight: 800;text-decoration: line-through;"><?=rupiah($sekretaris_rev->sesuai)?></td>
																				</tr>
																				<tr>
																					<td>Nilai Belum Sesuai</td>
																					<td width="1%">:</td>
																					<td style="font-weight: 800;text-decoration: line-through;"><?=rupiah($sekretaris_rev->belum_sesuai)?></td>
																				</tr>
																				<tr>
																					<td>Nilai Belum TL</td>
																					<td width="1%">:</td>
																					<td style="font-weight: 800;text-decoration: line-through;"><?=rupiah($sekretaris_rev->belum_tl)?></td>
																				</tr>
																				<tr>
																					<td>Nilai Tidak Dapat TL</td>
																					<td width="1%">:</td>
																					<td style="font-weight: 800;text-decoration: line-through;"><?=rupiah($sekretaris_rev->tidak_dapat_tl)?></td>
																				</tr>
																			</table>
																			<?php
																		}
																		else
																		{
																			?>
																			<table class="table table-bordered table-sm" style="font-size: 14px;color: #b7b7b7;">
																				<tr style="background: aliceblue;">
																					<td colspan="3" align="center"><b>Semula :</b></td>
																				</tr>
																				<tr>
																					<td align="center">
																						<div class="alert alert-warning alert-dismissible" style="background: antiquewhite;margin-top: 10px;">
																							<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
																							<p style="font-size: 14px;"><i class="icon fas fa-info"></i> Tidak ada penetapan status dari Sekretaris Inspektorat</p>
																						</div>
																					</td>
																				</tr>
																			</table>
																			<?php
																		}

																		if ($sekretaris) 
																		{
																			if ($sekretaris->status == 1) 
																			{
																				$status_ses = 'Sesuai';
																				$background_ses = 'green';
																				$color_ses = 'white';
																			}
																			else if ($sekretaris->status == 2) 
																			{
																				$status_ses = 'Belum Sesuai';
																				$background_ses = 'orange';
																				$color_ses = 'black';
																			}
																			else if ($sekretaris->status == 3) 
																			{
																				$status_ses = 'Belum Di Tindaklanjuti';
																				$background_ses = 'gray';
																				$color_ses = 'black';
																			}
																			else if ($sekretaris->status == 4) 
																			{
																				$status_ses = 'Tidak Dapat Di Tindaklanjuti';
																				$background_ses = 'red';
																				$color_ses = 'white';
																			}
																			?>
																			<table class="table table-bordered table-sm" style="font-size: 14px;">
																				<tr style="background: aliceblue;">
																					<td colspan="3" align="center"><b>Menjadi :</b></td>
																				</tr>
																				<tr>
																					<td>Penetapan Status</td>
																					<td width="1%">:</td>
																					<td><span class="badge" style="background: <?=$background_ses?>;color: <?=$color_ses?>;"><?=$status_ses?></span></td>
																				</tr>
																				<tr>
																					<td>Tanggal Penetapan Status</td>
																					<td width="1%">:</td>
																					<td><?=tanggal($sekretaris->tanggal)?></td>
																				</tr>
																				<tr>
																					<td>Nilai Sesuai</td>
																					<td width="1%">:</td>
																					<td style="color: green;font-weight: 800;"><?=rupiah($sekretaris->sesuai)?></td>
																				</tr>
																				<tr>
																					<td>Nilai Belum Sesuai</td>
																					<td width="1%">:</td>
																					<td style="color: orange;font-weight: 800;"><?=rupiah($sekretaris->belum_sesuai)?></td>
																				</tr>
																				<tr>
																					<td>Nilai Belum TL</td>
																					<td width="1%">:</td>
																					<td style="color: gray;font-weight: 800;"><?=rupiah($sekretaris->belum_tl)?></td>
																				</tr>
																				<tr>
																					<td>Nilai Tidak Dapat TL</td>
																					<td width="1%">:</td>
																					<td style="color: red;font-weight: 800;"><?=rupiah($sekretaris->tidak_dapat_tl)?></td>
																				</tr>
																			</table>
																			<?php
																		}
																		else
																		{
																			?>
																			<table class="table table-bordered table-sm" style="font-size: 14px;">
																				<tr style="background: aliceblue;">
																					<td colspan="3" align="center"><b>Menjadi :</b></td>
																				</tr>
																				<tr>
																					<td align="center">
																						<div class="alert alert-warning alert-dismissible" style="background: antiquewhite;margin-top: 10px;">
																							<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
																							<p style="font-size: 14px;"><i class="icon fas fa-info"></i> Tidak ada penetapan status dari Sekretaris Inspektorat</p>
																						</div>
																					</td>
																				</tr>
																			</table>
																			<?php
																		}
																	}
																	else
																	{
																		if ($sekretaris) 
																		{
																			if ($sekretaris->status == 1) 
																			{
																				$status_ses = 'Sesuai';
																				$background_ses = 'green';
																				$color_ses = 'white';
																			}
																			else if ($sekretaris->status == 2) 
																			{
																				$status_ses = 'Belum Sesuai';
																				$background_ses = 'orange';
																				$color_ses = 'black';
																			}
																			else if ($sekretaris->status == 3) 
																			{
																				$status_ses = 'Belum Di Tindaklanjuti';
																				$background_ses = 'gray';
																				$color_ses = 'black';
																			}
																			else if ($sekretaris->status == 4) 
																			{
																				$status_ses = 'Tidak Dapat Di Tindaklanjuti';
																				$background_ses = 'red';
																				$color_ses = 'white';
																			}
																			?>
																			<table class="table table-bordered table-sm" style="font-size: 14px;">
																				<tr>
																					<td>Penetapan Status</td>
																					<td width="1%">:</td>
																					<td><span class="badge" style="background: <?=$background_ses?>;color: <?=$color_ses?>;"><?=$status_ses?></span></td>
																				</tr>
																				<tr>
																					<td>Tanggal Penetapan Status</td>
																					<td width="1%">:</td>
																					<td><?=tanggal($sekretaris->tanggal)?></td>
																				</tr>
																				<tr>
																					<td>Nilai Sesuai</td>
																					<td width="1%">:</td>
																					<td style="color: green;font-weight: 800;"><?=rupiah($sekretaris->sesuai)?></td>
																				</tr>
																				<tr>
																					<td>Nilai Belum Sesuai</td>
																					<td width="1%">:</td>
																					<td style="color: orange;font-weight: 800;"><?=rupiah($sekretaris->belum_sesuai)?></td>
																				</tr>
																				<tr>
																					<td>Nilai Belum TL</td>
																					<td width="1%">:</td>
																					<td style="color: gray;font-weight: 800;"><?=rupiah($sekretaris->belum_tl)?></td>
																				</tr>
																				<tr>
																					<td>Nilai Tidak Dapat TL</td>
																					<td width="1%">:</td>
																					<td style="color: red;font-weight: 800;"><?=rupiah($sekretaris->tidak_dapat_tl)?></td>
																				</tr>
																			</table>
																			<?php
																		}
																		else
																		{
																			?>
																			<div class="alert alert-warning alert-dismissible" style="background: antiquewhite;margin-top: 10px;">
																				<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
																				<p style="font-size: 14px;"><i class="icon fas fa-info"></i> Tidak ada penetapan status dari Sekretaris Inspektorat</p>
																			</div>
																			<?php
																		}
																	}
																	?>
																</div>
																<div class="col-sm-6 mb-2">
																	<?php
																	if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12 || $this->session->userdata('role_id') == 36) 
																	{
																		?>
																		<center>
																			<h6><i class="fas fa-university mr-1" style="color: green;"></i> Penetapan Status Inspektorat</h6>
																			<hr style="border-top: 1px dashed #c1c1c1;margin-bottom: 10px !important;" class="mt-0 mb-0">
																		</center>
																		<?php
																	}
																	else
																	{
																		if ($row_tl->status == 1 && $row_tl->closing == 0 || $row_tl->status == 4 && $row_tl->closing == 0 || $row_tl->status == 5 && $row_tl->closing == 0) 
																		{
																			?>
																			<a class="btn btn-app" id="penetapan_status_ir_<?=$row_tl->id?>" style="width: 100%;margin: 0px;    background: #000e1c;color: white;font-size: smaller;">
																				<i class="fa fa-university mr-1"></i> Penetapan Status <?=$header->unit?>
																			</a>
																			<?php
																		}
																		else
																		{
																			?>
																			<center>
																				<h6><i class="fas fa-university mr-1" style="color: green;"></i> Penetapan Status Inspektorat</h6>
																				<hr style="border-top: 1px dashed #c1c1c1;margin-bottom: 10px !important;" class="mt-0 mb-0">
																			</center>
																			<?php
																		}
																	}
																	?>

																	<?php
																	if ($row_tl->status == 4) 
																	{
																		if ($inspektorat_rev) 
																		{
																			if ($inspektorat_rev->status == 1) 
																			{
																				$status_ir = 'Sesuai';
																			}
																			else if ($inspektorat_rev->status == 2) 
																			{
																				$status_ir = 'Belum Sesuai';
																			}
																			else if ($inspektorat_rev->status == 3) 
																			{
																				$status_ir = 'Belum Di Tindaklanjuti';
																			}
																			else if ($inspektorat_rev->status == 4) 
																			{
																				$status_ir = 'Tidak Dapat Di Tindaklanjuti';
																			}
																			?>
																			<table class="table table-bordered table-sm" style="font-size: 14px;color: #b7b7b7;">
																				<tr style="background: aliceblue;">
																					<td colspan="3" align="center"><b>Semula :</b></td>
																				</tr>
																				<tr>
																					<td>Penetapan Status</td>
																					<td width="1%">:</td>
																					<td style="text-decoration: line-through;"><span class="badge"><?=$status_ir?></span></td>
																				</tr>
																				<tr>
																					<td>Tanggal Penetapan Status</td>
																					<td width="1%">:</td>
																					<td style="text-decoration: line-through;"><?=tanggal($inspektorat_rev->tanggal)?></td>
																				</tr>
																				<tr>
																					<td>Nilai Sesuai</td>
																					<td width="1%">:</td>
																					<td style="font-weight: 800;text-decoration: line-through;"><?=rupiah($inspektorat_rev->sesuai)?></td>
																				</tr>
																				<tr>
																					<td>Nilai Belum Sesuai</td>
																					<td width="1%">:</td>
																					<td style="font-weight: 800;text-decoration: line-through;"><?=rupiah($inspektorat_rev->belum_sesuai)?></td>
																				</tr>
																				<tr>
																					<td>Nilai Belum TL</td>
																					<td width="1%">:</td>
																					<td style="font-weight: 800;text-decoration: line-through;"><?=rupiah($inspektorat_rev->belum_tl)?></td>
																				</tr>
																				<tr>
																					<td>Nilai Tidak Dapat TL</td>
																					<td width="1%">:</td>
																					<td style="font-weight: 800;text-decoration: line-through;"><?=rupiah($inspektorat_rev->tidak_dapat_tl)?></td>
																				</tr>
																			</table>
																			<?php
																		}
																		else
																		{
																			?>
																			<table class="table table-bordered table-sm" style="font-size: 14px;color: #b7b7b7;">
																				<tr style="background: aliceblue;">
																					<td colspan="3" align="center"><b>Semula :</b></td>
																				</tr>
																				<tr>
																					<td align="center">
																						<div class="alert alert-warning alert-dismissible" style="background: antiquewhite;margin-top: 10px;">
																							<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
																							<p style="font-size: 14px;"><i class="icon fas fa-info"></i> Tidak ada penetapan status dari Inspektorat</p>
																						</div>
																					</td>
																				</tr>
																			</table>
																			<?php
																		}

																		if ($inspektorat) 
																		{
																			if ($inspektorat->status == 1) 
																			{
																				$status_ir = 'Sesuai';
																				$background_ir = 'green';
																				$color_ir = 'white';
																			}
																			else if ($inspektorat->status == 2) 
																			{
																				$status_ir = 'Belum Sesuai';
																				$background_ir = 'orange';
																				$color_ir = 'black';
																			}
																			else if ($inspektorat->status == 3) 
																			{
																				$status_ir = 'Belum Di Tindaklanjuti';
																				$background_ir = 'gray';
																				$color_ir = 'black';
																			}
																			else if ($inspektorat->status == 4) 
																			{
																				$status_ir = 'Tidak Dapat Di Tindaklanjuti';
																				$background_ir = 'red';
																				$color_ir = 'white';
																			}
																			?>
																			<table class="table table-bordered table-sm" style="font-size: 14px;">
																				<tr style="background: aliceblue;">
																					<td colspan="3" align="center"><b>Menjadi :</b></td>
																				</tr>
																				<tr>
																					<td>Penetapan Status</td>
																					<td width="1%">:</td>
																					<td><span class="badge" style="background: <?=$background_ir?>;color: <?=$color_ir?>;"><?=$status_ir?></span></td>
																				</tr>
																				<tr>
																					<td>Tanggal Penetapan Status</td>
																					<td width="1%">:</td>
																					<td><?=tanggal($inspektorat->tanggal)?></td>
																				</tr>
																				<tr>
																					<td>Nilai Sesuai</td>
																					<td width="1%">:</td>
																					<td style="color: green;font-weight: 800;"><?=rupiah($inspektorat->sesuai)?></td>
																				</tr>
																				<tr>
																					<td>Nilai Belum Sesuai</td>
																					<td width="1%">:</td>
																					<td style="color: orange;font-weight: 800;"><?=rupiah($inspektorat->belum_sesuai)?></td>
																				</tr>
																				<tr>
																					<td>Nilai Belum TL</td>
																					<td width="1%">:</td>
																					<td style="color: gray;font-weight: 800;"><?=rupiah($inspektorat->belum_tl)?></td>
																				</tr>
																				<tr>
																					<td>Nilai Tidak Dapat TL</td>
																					<td width="1%">:</td>
																					<td style="color: red;font-weight: 800;"><?=rupiah($inspektorat->tidak_dapat_tl)?></td>
																				</tr>
																			</table>
																			<?php
																		}
																		else
																		{
																			?>
																			<table class="table table-bordered table-sm" style="font-size: 14px;">
																				<tr style="background: aliceblue;">
																					<td colspan="3" align="center"><b>Menjadi :</b></td>
																				</tr>
																				<tr>
																					<td align="center">
																						<div class="alert alert-warning alert-dismissible" style="background: antiquewhite;margin-top: 10px;">
																							<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
																							<p style="font-size: 14px;"><i class="icon fas fa-info"></i> Tidak ada penetapan status dari Inspektorat</p>
																						</div>
																					</td>
																				</tr>
																			</table>
																			<?php
																		}
																	}
																	else
																	{
																		if ($inspektorat) 
																		{
																			if ($inspektorat->status == 1) 
																			{
																				$status_ir = 'Sesuai';
																				$background_ir = 'green';
																				$color_ir = 'white';
																			}
																			else if ($inspektorat->status == 2) 
																			{
																				$status_ir = 'Belum Sesuai';
																				$background_ir = 'orange';
																				$color_ir = 'black';
																			}
																			else if ($inspektorat->status == 3) 
																			{
																				$status_ir = 'Belum Di Tindaklanjuti';
																				$background_ir = 'gray';
																				$color_ir = 'black';
																			}
																			else if ($inspektorat->status == 4) 
																			{
																				$status_ir = 'Tidak Dapat Di Tindaklanjuti';
																				$background_ir = 'red';
																				$color_ir = 'white';
																			}
																			?>
																			<table class="table table-bordered table-sm" style="font-size: 14px;">
																				<tr>
																					<td>Penetapan Status</td>
																					<td width="1%">:</td>
																					<td><span class="badge" style="background: <?=$background_ir?>;color: <?=$color_ir?>;"><?=$status_ir?></span></td>
																				</tr>
																				<tr>
																					<td>Tanggal Penetapan Status</td>
																					<td width="1%">:</td>
																					<td><?=tanggal($inspektorat->tanggal)?></td>
																				</tr>
																				<tr>
																					<td>Nilai Sesuai</td>
																					<td width="1%">:</td>
																					<td style="color: green;font-weight: 800;"><?=rupiah($inspektorat->sesuai)?></td>
																				</tr>
																				<tr>
																					<td>Nilai Belum Sesuai</td>
																					<td width="1%">:</td>
																					<td style="color: orange;font-weight: 800;"><?=rupiah($inspektorat->belum_sesuai)?></td>
																				</tr>
																				<tr>
																					<td>Nilai Belum TL</td>
																					<td width="1%">:</td>
																					<td style="color: gray;font-weight: 800;"><?=rupiah($inspektorat->belum_tl)?></td>
																				</tr>
																				<tr>
																					<td>Nilai Tidak Dapat TL</td>
																					<td width="1%">:</td>
																					<td style="color: red;font-weight: 800;"><?=rupiah($inspektorat->tidak_dapat_tl)?></td>
																				</tr>
																			</table>
																			<?php
																		}
																		else
																		{
																			?>
																			<div class="alert alert-warning alert-dismissible" style="background: antiquewhite;margin-top: 10px;">
																				<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
																				<p style="font-size: 14px;"><i class="icon fas fa-info"></i> Tidak ada penetapan status dari Inspektorat</p>
																			</div>
																			<?php
																		}
																	}
																	?>
																</div>
															</div>
														</div>
														<?php
													}
													?>
													<div class="col-sm-12 mb-2">
														<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form_tl_'.$row_tl->id.'" '); ?>
														<div class="col-sm-12 mb-2" style="padding: 0;">
															<input type="hidden" name="tindaklanjut_id" value="<?=$row_tl->id?>">
															<?php
															if ($row_tl->status == 0) 
															{
																if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12 || $this->session->userdata('role_id') == 36) 
																{
																	if ($row_tl->pengembalian == 1) 
																	{
																		?>
																		<br>
																		<div class="alert alert-info alert-dismissible" style="background: #c0ffec;text-align-last: center;margin: 0px;margin-top: -35px;">
																			<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
																			<p style="font-size: 14px;color: #004773;"><i class="fas fa-info-circle"></i> Tindak Lanjut berhasil dikembalikan oleh <b><?=$row_tl->pengembalian_name?></b> tanggal <b><?=tanggal($row_tl->pengembalian_on)?></b> pukul <b><?=date('H:i',strtotime($row_tl->pengembalian_on))?></b></p>
																			<p style="font-size: 14px;color: #004773;">
																				<b>Status : </b>Data TL Dikembalikan Oleh Inspektorat Jenderal KEMENTRANS
																			</p>
																			<?php
																			if ($row_tl->pengembalian_keterangan != '') 
																			{
																				echo "<p style='font-size: 14px;color: #004773;'><b>Keterangan : </b>".$row_tl->pengembalian_keterangan."</p>";
																			}
																			?>
																		</div>
																		<?php
																	}
																	?>
																	<div class="row">
																		<div class="col-sm-12 mb-2">
																			<hr style="border-top: 1px dashed #c1c1c1;">
																			<div class="form-group row">
																				<label class="col-sm-3 col-form-label">Keterangan Pengajuan</label>
																				<div class="col-sm-9">
																					<textarea name="propose_keterangan" class="form-control" placeholder="Keterangan Pengajuan"></textarea>
																				</div>
																			</div>
																		</div>
																		<div class="col-sm-4 mb-2">
																			<button type="button" id="hapus_tl_<?=$row_tl->id?>" class="btn btn-danger" style="width: 100%;"><i class="fa fa-times mr-1"></i> Hapus Tindak Lanjut</button>
																		</div>
																		<div class="col-sm-4 mb-2">
																			<button type="button" id="ubah_tl_<?=$row_tl->id?>" class="btn btn-warning" style="width: 100%;"><i class="fa fa-pencil mr-1"></i> Ubah Tindak Lanjut</button>
																		</div>
																		<div class="col-sm-4 mb-2">
																			<button type="button" id="ajukan_tl_<?=$row_tl->id?>" class="btn btn-success" style="width: 100%;"><i class="ion-android-arrow-forward mr-1"></i> Ajukan Tindak Lanjut</button>
																		</div>
																	</div>
																	<?php
																}
															}
															else if ($row_tl->status == 1)
															{
																?>
																<br>
																<div class="alert alert-info alert-dismissible" style="background: #c0ffec;text-align-last: center;margin: 0px;margin-top: -35px;">
																	<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
																	<p style="font-size: 14px;color: #004773;"><i class="fas fa-info-circle"></i> Telah berhasil diajukan oleh <b><?=$row_tl->propose_name?></b> tanggal <b><?=tanggal($row_tl->propose_on)?></b> pukul <b><?=date('H:i',strtotime($row_tl->propose_on))?></b></p>
																	<p style="font-size: 14px;color: #004773;">
																		<b>Status : </b>Sedang Menunggu Validasi Inspektorat Jenderal
																	</p>
																	<?php
																	if ($row_tl->propose_keterangan != '') 
																	{
																		echo "<p style='font-size: 14px;color: #004773;'><b>Keterangan : </b>".$row_tl->propose_keterangan."</p>";
																	}
																	?>
																</div>
																<?php
															}
															else if ($row_tl->status == 2)
															{
																?>
																<br>
																<div class="alert alert-info alert-dismissible" style="background: #c0ffec;text-align-last: center;margin: 0px;margin-top: -35px;">
																	<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
																	<p style="font-size: 14px;color: #004773;"><i class="fas fa-info-circle"></i> Telah berhasil diajukan oleh <b><?=$row_tl->pengajuan_name?></b> tanggal <b><?=tanggal($row_tl->pengajuan_on)?></b> pukul <b><?=date('H:i',strtotime($row_tl->pengajuan_on))?></b></p>
																	<p style="font-size: 14px;color: #004773;">
																		<b>Status : </b>Sedang Menunggu Konfirmasi Satker
																	</p>
																	<?php
																	if ($row_tl->pengajuan_keterangan != '') 
																	{
																		echo "<p style='font-size: 14px;color: #004773;'><b>Keterangan : </b>".$row_tl->pengajuan_keterangan."</p>";
																	}
																	?>
																</div>
																<?php
															}
															else if ($row_tl->status == 3)
															{
																?>
																<br>
																<div class="alert alert-info alert-dismissible" style="background: #c0ffec;text-align-last: center;margin: 0px;margin-top: -35px;">
																	<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
																	<p style="font-size: 14px;color: #004773;"><i class="fas fa-info-circle"></i> Telah di Closing oleh <b><?=$row_tl->closing_name?></b> tanggal <b><?=tanggal($row_tl->closing_on)?></b> pukul <b><?=date('H:i',strtotime($row_tl->closing_on))?></b></p>
																	<p style="font-size: 14px;color: #004773;">
																		<b>Status : </b>Sudah Di Closing
																	</p>
																	<?php
																	if ($row_tl->closing_keterangan != '') 
																	{
																		echo "<p style='font-size: 14px;color: #004773;'><b>Keterangan : </b>".$row_tl->closing_keterangan."</p>";
																	}
																	?>
																</div>
																<?php
															}
															else if ($row_tl->status == 4)
															{
																if ($row_tl->closing == 0) 
																{
																	?>
																	<br>
																	<div class="alert alert-info alert-dismissible" style="background: #c0ffec;text-align-last: center;margin: 0px;margin-top: -35px;">
																		<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
																		<p style="font-size: 14px;color: #004773;"><i class="fas fa-info-circle"></i> Telah dikembalikan oleh <b><?=$row_tl->penolakan_name?></b> tanggal <b><?=tanggal($row_tl->penolakan_on)?></b> pukul <b><?=date('H:i',strtotime($row_tl->penolakan_on))?></b></p>
																		<p style="font-size: 14px;color: #004773;">
																			<b>Status : </b>Satker Tidak Menyetujui
																		</p>
																		<?php
																		if ($row_tl->penolakan_keterangan != '') 
																		{
																			echo "<p style='font-size: 14px;color: #004773;'><b>Keterangan : </b>".$row_tl->penolakan_keterangan."</p>";
																		}
																		?>
																	</div>
																	<?php
																}
																else
																{
																	?>
																	<br>
																	<div class="alert alert-info alert-dismissible" style="background: #c0ffec;text-align-last: center;margin: 0px;margin-top: -35px;">
																		<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
																		<p style="font-size: 14px;color: #004773;"><i class="fas fa-info-circle"></i> Telah di Closing oleh <b><?=$row_tl->closing_name?></b> tanggal <b><?=tanggal($row_tl->closing_on)?></b> pukul <b><?=date('H:i',strtotime($row_tl->closing_on))?></b></p>
																		<p style="font-size: 14px;color: #004773;">
																			<b>Status : </b>Sudah Di Closing
																		</p>
																		<?php
																		if ($row_tl->closing_keterangan != '') 
																		{
																			echo "<p style='font-size: 14px;color: #004773;'><b>Keterangan : </b>".$row_tl->closing_keterangan."</p>";
																		}
																		?>
																	</div>
																	<?php
																}
															}
															else if ($row_tl->status == 5)
															{
																?>
																<br>
																<div class="alert alert-info alert-dismissible" style="background: #c0ffec;text-align-last: center;margin: 0px;margin-top: -35px;">
																	<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
																	<p style="font-size: 14px;color: #004773;"><i class="fas fa-info-circle"></i> Telah berhasil diajukan ke <?=$header->unit?> oleh <b><?=$row_tl->pengajuan_ses_name?></b> tanggal <b><?=tanggal($row_tl->pengajuan_ses_on)?></b> pukul <b><?=date('H:i',strtotime($row_tl->pengajuan_ses_on))?></b></p>
																	<p style="font-size: 14px;color: #004773;">
																		<b>Status : </b>Sedang Menunggu Validasi <?=$header->unit?>
																	</p>
																	<?php
																	if ($row_tl->pengajuan_ses_keterangan != '') 
																	{
																		echo "<p style='font-size: 14px;color: #004773;'><b>Keterangan : </b>".$row_tl->pengajuan_ses_keterangan."</p>";
																	}
																	?>
																</div>
																<?php
															}
															else if ($row_tl->status == 6)
															{
																?>
																<br>
																<div class="alert alert-info alert-dismissible" style="background: #c0ffec;text-align-last: center;margin: 0px;margin-top: -35px;">
																	<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
																	<p style="font-size: 14px;color: #004773;"><i class="fas fa-info-circle"></i> Mengajukan revisi data Tindak Lanjut oleh <b><?=$row_tl->pengajuan_revisi_name?></b> tanggal <b><?=tanggal($row_tl->pengajuan_revisi_on)?></b> pukul <b><?=date('H:i',strtotime($row_tl->pengajuan_revisi_on))?></b></p>
																	<p style="font-size: 14px;color: #004773;">
																		<b>Status : </b>Sedang Menunggu Persetujuan Revisi dari Inspektorat Jenderal KEMENTRANS
																	</p>
																	<?php
																	if ($row_tl->pengajuan_revisi_keterangan != '') 
																	{
																		echo "<p style='font-size: 14px;color: #004773;'><b>Keterangan : </b>".$row_tl->pengajuan_revisi_keterangan."</p>";
																	}
																	?>
																</div>
																<?php
															}
															?>

															<?php
															if ($row_tl->status == 1 && $sekretaris) 
															{
																if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12 || $this->session->userdata('role_id') == 36) 
																{
																}
																else
																{
																	if ($this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 6) 
																	{
																		//nothing
																	}
																	else
																	{
																		?>
																		<div class="row">
																			<div class="col-sm-12 mb-2">
																				<hr style="border-top: 1px dashed #c1c1c1;">
																				<div class="form-group row">
																					<label class="col-sm-3 col-form-label">Keterangan Pengajuan</label>
																					<div class="col-sm-9">
																						<textarea name="pengajuan_keterangan" class="form-control" placeholder="Keterangan Pengajuan"></textarea>
																					</div>
																				</div>
																			</div>
																			<div class="col-sm-6 mb-2">
																				<button type="button" id="ajukan_tl_satker_<?=$row_tl->id?>" class="btn btn-warning" style="width: 100%;"><i class="fa fa-arrow-right mr-1"></i> Ajukan Tindak Lanjut Ke Satker</button>
																			</div>
																			<div class="col-sm-6 mb-2">
																				<button type="button" id="ajukan_tl_ses_<?=$row_tl->id?>" class="btn btn-warning" style="width: 100%;"><i class="fa fa-arrow-right mr-1"></i> Ajukan Tindak Lanjut Ke <?=$header->unit?></button>
																			</div>
																		</div>
																		<?php
																	}
																}
															}
															else if ($row_tl->status == 5 && $inspektorat) 
															{
																if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12 || $this->session->userdata('role_id') == 36) 
																{

																}
																else
																{
																	?>
																	<div class="row">
																		<div class="col-sm-12 mb-2">
																			<hr style="border-top: 1px dashed #c1c1c1;">
																			<div class="form-group row">
																				<label class="col-sm-3 col-form-label">Keterangan Pengajuan</label>
																				<div class="col-sm-9">
																					<textarea name="pengajuan_keterangan" class="form-control" placeholder="Keterangan Pengajuan"></textarea>
																				</div>
																			</div>
																		</div>
																		<div class="col-sm-12 mb-2">
																			<button type="button" id="ajukan_tl_satker_<?=$row_tl->id?>" class="btn btn-warning" style="width: 100%;"><i class="fa fa-arrow-right mr-1"></i> Ajukan Tindak Lanjut Ke Satker</button>
																		</div>
																	</div>
																	<?php
																}
															}
															else if ($row_tl->status == 2) 
															{
																if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12 || $this->session->userdata('role_id') == 36) 
																{
																	?>
																	<div class="row">
																		<div class="col-sm-12 mb-2">
																			<hr style="border-top: 1px dashed #c1c1c1;">
																			<!-- <div class="form-group row">
																				<label class="col-sm-3 col-form-label">Keterangan</label>
																				<div class="col-sm-9">
																					<textarea name="keterangan" class="form-control" placeholder="Keterangan"></textarea>
																				</div>
																			</div> -->
																		</div>
																		<div class="col-sm-4 mb-2">
																			<button type="button" id="cetak_tl_satker_<?=$row_tl->id?>" class="btn btn-warning" style="width: 100%;"><i class="fa fa-print mr-1"></i> Cetak Tindak Lanjut</button>
																		</div>
																		<div class="col-sm-4 mb-2">
																			<button type="button" id="closing_tl_satker_<?=$row_tl->id?>" class="btn btn-success" style="width: 100%;"><i class="fa fa-check mr-1"></i> Setuju & Closing Tindak Lanjut</button>
																		</div>
																		<div class="col-sm-4 mb-2">
																			<button type="button" id="penolakan_tl_satker_<?=$row_tl->id?>" class="btn btn-danger" style="width: 100%;"><i class="fa fa-times mr-1"></i> Tidak Setuju & Kembalikan</button>
																		</div>
																	</div>
																	<?php
																}
															}
															
															if ($row_tl->closing == 0 && $sekretaris || $row_tl->closing == 0 && $inspektorat) 
															{
																if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12 || $this->session->userdata('role_id') == 36) 
																{
																	//nothing
																}
																else
																{
																	if ($row_tl->status == 4) 
																	{
																		?>
																		<div class="row">
																			<div class="col-sm-12 mb-2 mt-3">
																				<button type="button" id="closing_tl_<?=$row_tl->id?>" class="btn btn-success" style="width: 100%;"><i class="fa fa-check mr-1"></i> Closing Tindak Lanjut</button>
																			</div>
																		</div>
																		<?php
																	}
																}
															}

															if ($row_tl->status == 1 && $row_tl->pengajuan_revisi == 0) 
															{
																if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12 || $this->session->userdata('role_id') == 36) 
																{
																	if ($sekretaris || $inspektorat) 
																	{
																		//nothing
																	}
																	else
																	{
																		?>
																		<div class="row">
																			<div class="col-sm-12 mb-2">
																				<hr style="border-top: 1px dashed #c1c1c1;">
																				<div class="form-group row">
																					<label class="col-sm-3 col-form-label">Keterangan Pengajuan</label>
																					<div class="col-sm-9">
																						<textarea name="pengajuan_keterangan" class="form-control" placeholder="Keterangan Pengajuan Revisi"></textarea>
																					</div>
																				</div>
																			</div>
																			<div class="col-sm-12 mb-2">
																				<button type="button" id="ajukan_revisi_tl_satker_<?=$row_tl->id?>" class="btn btn-danger" style="width: 100%;"><i class="fa fa-arrow-right mr-1"></i> Ajukan Revisi Tindak Lanjut</button>
																			</div>
																		</div>
																		<?php
																	}
																}
															}
															else if ($row_tl->status == 6 && $row_tl->pengajuan_revisi == 1) 
															{
																if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12 || $this->session->userdata('role_id') == 36) 
																{
																	//nothing
																}
																else
																{
																	?>
																	<div class="row">
																		<div class="col-sm-12 mb-2">
																			<hr style="border-top: 1px dashed #c1c1c1;">
																			<div class="form-group row">
																				<label class="col-sm-3 col-form-label">Keterangan Persetujuan Revisi</label>
																				<div class="col-sm-9">
																					<textarea name="pengajuan_keterangan" class="form-control" placeholder="Keterangan Persetujuan Revisi"></textarea>
																				</div>
																			</div>
																		</div>
																		<div class="col-sm-12 mb-2">
																			<button type="button" id="pengembalian_tl_satker_<?=$row_tl->id?>" class="btn btn-warning" style="width: 100%;"><i class="fa fa-arrow-right mr-1"></i> Setuju Atas Permohonan Revisi Satker</button>
																		</div>
																	</div>
																	<?php
																}
															}
															?>
														</div>

														<div class="col-sm-12 mb-2" style="padding: 0;">
															<center>
																<hr style="border-top: 1px dashed #c1c1c1;margin-bottom: 10px !important;" class="mt-0 mb-0">
																<h6><i class="fas fa-tasks mr-1" style="color: green;"></i> Histori Pengajuan TL</h6>
																<hr style="border-top: 1px dashed #c1c1c1;margin-bottom: 10px !important;" class="mt-0 mb-0">
															</center>
															<div class="container" style="max-height: 200px;overflow: auto;font-size: 14px;">
																<div class="timeline">
																	<div class="entry">
																		<div class="title">
																			<h3 style="color: orange;"><i class="fa fa-clock mr-1"></i><?=tanggal($row_tl->tanggal)?></h3>
																			<p style="color: green;"><i class="ion-android-people mr-1"></i><?=$row_tl->created_nama?>, (KEMENTRANS)</p>
																		</div>
																		<div class="body">
																			<p>Menginputkan data tindak lanjut terkait uraian diatas.</p>
																		</div>
																	</div>
																	<?php
																	if ($row_tl->pengajuan_revisi == 1) 
																	{
																		?>
																		<div class="entry">
																			<div class="title">
																				<h3 style="color: orange;"><i class="fa fa-clock mr-1"></i><?=tanggal($row_tl->pengajuan_revisi_on)?></h3>
																				<p style="color: green;"><i class="ion-android-people mr-1"></i><?=$row_tl->pengajuan_revisi_name?>, (SATKER)</p>
																			</div>
																			<div class="body">
																				<p>Mengajukan revisi perubahan data tindak lanjut ke Inspektorat Jenderal KEMENTRANS</p>
																				<ul>
																					<li><?=$row_tl->pengajuan_revisi_keterangan?></li>
																				</ul>
																			</div>
																		</div>
																		<?php
																	}
																	?>
																	<?php
																	if ($row_tl->pengembalian == 1) 
																	{
																		?>
																		<div class="entry">
																			<div class="title">
																				<h3 style="color: orange;"><i class="fa fa-clock mr-1"></i><?=tanggal($row_tl->pengembalian_on)?></h3>
																				<p style="color: green;"><i class="ion-android-people mr-1"></i><?=$row_tl->pengembalian_name?>, (KEMENTRANS)</p>
																			</div>
																			<div class="body">
																				<p>Data tindak lanjut telah dikembalikan ke Satuan Kerja terkait untuk di revisi</p>
																				<ul>
																					<li><?=$row_tl->pengembalian_keterangan?></li>
																				</ul>
																			</div>
																		</div>
																		<?php
																	}
																	?>
																	<?php
																	if ($row_tl->propose == 1) 
																	{
																		?>
																		<div class="entry">
																			<div class="title">
																				<h3 style="color: orange;"><i class="fa fa-clock mr-1"></i><?=tanggal($row_tl->propose_on)?></h3>
																				<p style="color: green;"><i class="ion-android-people mr-1"></i><?=$row_tl->propose_name?>, (SATKER)</p>
																			</div>
																			<div class="body">
																				<p>Mengajukan data tindak lanjut ke Inspektorat Jenderal KEMENTRANS</p>
																				<ul>
																					<li><?=$row_tl->propose_keterangan?></li>
																				</ul>
																			</div>
																		</div>
																		<?php
																	}
																	?>
																	<?php
																	if ($row_tl->pengajuan_ses == 1) 
																	{
																		?>
																		<div class="entry">
																			<div class="title">
																				<h3 style="color: orange;"><i class="fa fa-clock mr-1"></i><?=tanggal($row_tl->pengajuan_ses_on)?></h3>
																				<p style="color: green;"><i class="ion-android-people mr-1"></i><?=$row_tl->pengajuan_ses_name?>, (KEMENTRANS)</p>
																			</div>
																			<div class="body">
																				<p>Mengajukan data tindak lanjut ke <?=$header->unit?> KEMENTRANS</p>
																				<ul>
																					<li><?=$row_tl->pengajuan_ses_keterangan?></li>
																				</ul>
																			</div>
																		</div>
																		<?php
																	}
																	?>
																	<?php
																	if ($row_tl->pengajuan == 1) 
																	{
																		?>
																		<div class="entry">
																			<div class="title">
																				<h3 style="color: orange;"><i class="fa fa-clock mr-1"></i><?=tanggal($row_tl->pengajuan_on)?></h3>
																				<p style="color: green;"><i class="ion-android-people mr-1"></i><?=$row_tl->pengajuan_name?>, (KEMENTRANS)</p>
																			</div>
																			<div class="body">
																				<p>Telah ditetapkan status tindak lanjut dan diajukan kepada Satuan Kerja Terkait</p>
																				<ul>
																					<li><?=$row_tl->pengajuan_keterangan?></li>
																				</ul>
																			</div>
																		</div>
																		<?php
																	}
																	?>
																	<?php
																	if ($row_tl->penolakan == 1) 
																	{
																		?>
																		<div class="entry">
																			<div class="title">
																				<h3 style="color: orange;"><i class="fa fa-clock mr-1"></i><?=tanggal($row_tl->penolakan_on)?></h3>
																				<p style="color: green;"><i class="ion-android-people mr-1"></i><?=$row_tl->penolakan_name?>, (SATKER)</p>
																			</div>
																			<div class="body">
																				<p>Satker tidak setuju dengan status yang sudah ditetapkan, data tindak lanjut telah dikembalikan.</p>
																				<ul>
																					<li><?=$row_tl->penolakan_keterangan?></li>
																				</ul>
																			</div>
																		</div>
																		<?php
																	}
																	?>
																	<?php
																	if ($row_tl->closing == 1) 
																	{
																		if ($row_tl->penolakan == 0) 
																		{
																			?>
																			<div class="entry">
																				<div class="title">
																					<h3 style="color: orange;"><i class="fa fa-clock mr-1"></i><?=tanggal($row_tl->closing_on)?></h3>
																					<p style="color: green;"><i class="ion-android-people mr-1"></i><?=$row_tl->closing_name?>, (SATKER)</p>
																				</div>
																				<div class="body">
																					<p>Satker telah menyetujui penetapan status yang sudah di tetapkan oleh KEMENTRANS, data tindak lanjut telah di closing.</p>
																					<ul>
																						<li><?=$row_tl->closing_keterangan?></li>
																					</ul>
																				</div>
																			</div>
																			<?php
																		}
																		else
																		{
																			?>
																			<div class="entry">
																				<div class="title">
																					<h3 style="color: orange;"><i class="fa fa-clock mr-1"></i><?=tanggal($row_tl->closing_on)?></h3>
																					<p style="color: green;"><i class="ion-android-people mr-1"></i><?=$row_tl->closing_name?>, (KEMENTRANS)</p>
																				</div>
																				<div class="body">
																					<p>KEMENTRANS telah menetapkan status tindak lanjut yang sudah dikembalikan oleh SATKER, data tindak lanjut telah di closing.</p>
																					<ul>
																						<li><?=$row_tl->closing_keterangan?></li>
																					</ul>
																				</div>
																			</div>
																			<?php
																		}
																	}
																	?>
																</div>
															</div>
														</div>
														<?php
														if ($inspektorat) 
														{
															$sesuai 		= $inspektorat->sesuai * 1;
															$belum_sesuai 	= $inspektorat->belum_sesuai * 1;
															$belum_tl 		= $inspektorat->belum_tl * 1;
															$tidak_dapat_tl = $inspektorat->tidak_dapat_tl * 1;
															$status_tl 		= $inspektorat->status;
														}
														else if ($sekretaris) 
														{
															$sesuai 		= $sekretaris->sesuai * 1;
															$belum_sesuai 	= $sekretaris->belum_sesuai * 1;
															$belum_tl 		= $sekretaris->belum_tl * 1;
															$tidak_dapat_tl = $sekretaris->tidak_dapat_tl * 1;
															$status_tl 		= $sekretaris->status;
														}
														else
														{
															$sesuai 		= 0;
															$belum_sesuai 	= 0;
															$belum_tl 		= 0;
															$tidak_dapat_tl = 0;
															$status_tl 		= 0;
														}
														?>
														<input type="hidden" name="rekomendasi_satker_id" value="<?=$id?>">
														<input type="hidden" name="status" value="<?=$status_tl?>">
														<input type="hidden" name="sesuai" value="<?=$sesuai?>">
														<input type="hidden" name="belum_sesuai" value="<?=$belum_sesuai?>">
														<input type="hidden" name="belum_tl" value="<?=$belum_tl?>">
														<input type="hidden" name="tidak_dapat_tl" value="<?=$tidak_dapat_tl?>">
														<?php echo form_close()?>
													</div>
												</div>
											</div>
											<script type="text/javascript">
												$(document).ready(function () {
													const Toast = Swal.mixin({
														toast: true,
														position: 'bottom-end',
														showConfirmButton: false,
														timer: 3000
													});

													$('#add-lampiran-<?=$row_tl->id?>').bind('click', function(e) {
														e.preventDefault();
														$('#add-lampiran-<?=$row_tl->id?>').hide();
														$('#space-lampiran-<?=$row_tl->id?>').slideDown();
													});


													$('#ajukan_tl_<?=$row_tl->id?>').bind('click', function(e) {
														var setuju = confirm('Apakah anda yakin data sudah benar?');
														if(setuju==true)
														{
															e.preventDefault();
															$.ajax({
																type: 'post',
																url: '<?php echo site_url('/tlhp/internal/tindaklanjut_ajukan/') ?>',
																data: $('#form_tl_<?=$row_tl->id?>').serialize(),
																dataType: 'json',
																beforeSend: function() {
																	$.blockUI({ css: { 
																		border: 'none', 
																		backgroundColor: '#000', 
																		'-webkit-border-radius': '10px', 
																		'-moz-border-radius': '10px', 
																		opacity: .5, 
																		color: '#fff'
																	} }); 
																},
																success: function (dt) {
																	$.unblockUI();
																	Toast.fire({
																		icon: dt.status,
																		title: dt.msg
																	});
																	if (dt.status == 'success') 
																	{
																		location.reload();
																	}
																}
															});
														}
													});

													$('#ajukan_tl_ses_<?=$row_tl->id?>').bind('click', function(e) {
														var setuju = confirm('Apakah anda yakin data sudah benar?');
														if(setuju==true)
														{
															e.preventDefault();
															$.ajax({
																type: 'post',
																url: '<?php echo site_url('/tlhp/internal/tindaklanjut_ajukan_ses/') ?>',
																data: $('#form_tl_<?=$row_tl->id?>').serialize(),
																dataType: 'json',
																beforeSend: function() {
																	$.blockUI({ css: { 
																		border: 'none', 
																		backgroundColor: '#000', 
																		'-webkit-border-radius': '10px', 
																		'-moz-border-radius': '10px', 
																		opacity: .5, 
																		color: '#fff'
																	} }); 
																},
																success: function (dt) {
																	$.unblockUI();
																	Toast.fire({
																		icon: dt.status,
																		title: dt.msg
																	});
																	if (dt.status == 'success') 
																	{
																		location.reload();
																	}
																}
															});
														}
													});

													$('#ajukan_revisi_tl_satker_<?=$row_tl->id?>').bind('click', function(e) {
														var setuju = confirm('Apakah anda yakin data sudah benar?');
														if(setuju==true)
														{
															e.preventDefault();
															$.ajax({
																type: 'post',
																url: '<?php echo site_url('/tlhp/internal/tindaklanjut_ajukan_revisi/') ?>',
																data: $('#form_tl_<?=$row_tl->id?>').serialize(),
																dataType: 'json',
																beforeSend: function() {
																	$.blockUI({ css: { 
																		border: 'none', 
																		backgroundColor: '#000', 
																		'-webkit-border-radius': '10px', 
																		'-moz-border-radius': '10px', 
																		opacity: .5, 
																		color: '#fff'
																	} }); 
																},
																success: function (dt) {
																	$.unblockUI();
																	Toast.fire({
																		icon: dt.status,
																		title: dt.msg
																	});
																	if (dt.status == 'success') 
																	{
																		location.reload();
																	}
																}
															});
														}
													});

													$('#pengembalian_tl_satker_<?=$row_tl->id?>').bind('click', function(e) {
														var setuju = confirm('Apakah anda yakin data sudah benar?');
														if(setuju==true)
														{
															e.preventDefault();
															$.ajax({
																type: 'post',
																url: '<?php echo site_url('/tlhp/internal/tindaklanjut_pengembalian_revisi/') ?>',
																data: $('#form_tl_<?=$row_tl->id?>').serialize(),
																dataType: 'json',
																beforeSend: function() {
																	$.blockUI({ css: { 
																		border: 'none', 
																		backgroundColor: '#000', 
																		'-webkit-border-radius': '10px', 
																		'-moz-border-radius': '10px', 
																		opacity: .5, 
																		color: '#fff'
																	} }); 
																},
																success: function (dt) {
																	$.unblockUI();
																	Toast.fire({
																		icon: dt.status,
																		title: dt.msg
																	});
																	if (dt.status == 'success') 
																	{
																		location.reload();
																	}
																}
															});
														}
													});

													$('#ajukan_tl_satker_<?=$row_tl->id?>').bind('click', function(e) {
														var setuju = confirm('Apakah anda yakin data sudah benar?');
														if(setuju==true)
														{
															e.preventDefault();
															$.ajax({
																type: 'post',
																url: '<?php echo site_url('/tlhp/internal/tindaklanjut_ajukan_satker/') ?>',
																data: $('#form_tl_<?=$row_tl->id?>').serialize(),
																dataType: 'json',
																beforeSend: function() {
																	$.blockUI({ css: { 
																		border: 'none', 
																		backgroundColor: '#000', 
																		'-webkit-border-radius': '10px', 
																		'-moz-border-radius': '10px', 
																		opacity: .5, 
																		color: '#fff'
																	} }); 
																},
																success: function (dt) {
																	$.unblockUI();
																	Toast.fire({
																		icon: dt.status,
																		title: dt.msg
																	});
																	if (dt.status == 'success') 
																	{
																		location.reload();
																	}
																}
															});
														}
													});

													$('#cetak_tl_satker_<?=$row_tl->id?>').bind('click', function(e) {
														e.preventDefault();
														window.open("<?php echo site_url();?>tlhp/internal/tindaklanjut_cetak_satker/<?=base64_encode($internal_id)?>/<?=base64_encode($id)?>/<?=base64_encode($row_tl->id)?>","_blank");
													});

													$('#closing_tl_satker_<?=$row_tl->id?>').bind('click', function(e) {
														var setuju = confirm('Apakah anda yakin data sudah benar?');
														if(setuju==true)
														{
															e.preventDefault();
															$.ajax({
																type: 'post',
																url: '<?php echo site_url('/tlhp/internal/tindaklanjut_closing_satker/') ?>',
																data: $('#form_tl_<?=$row_tl->id?>').serialize(),
																dataType: 'json',
																beforeSend: function() {
																	$.blockUI({ css: { 
																		border: 'none', 
																		backgroundColor: '#000', 
																		'-webkit-border-radius': '10px', 
																		'-moz-border-radius': '10px', 
																		opacity: .5, 
																		color: '#fff'
																	} }); 
																},
																success: function (dt) {
																	$.unblockUI();
																	Toast.fire({
																		icon: dt.status,
																		title: dt.msg
																	});
																	if (dt.status == 'success') 
																	{
																		location.reload();
																	}
																}
															});
														}
													});

													$('#penolakan_tl_satker_<?=$row_tl->id?>').bind('click', function(e) {
														$.ajax({
															url: '<?php echo site_url();?>tlhp/internal/tindaklanjut_penolakan_satker/<?=base64_encode($internal_id)?>/<?=base64_encode($id)?>/<?=base64_encode($row_tl->id)?>',
															dataType: 'html',
															beforeSend: function() {
																$.blockUI({ css: { 
																	border: 'none', 
																	backgroundColor: '#000', 
																	'-webkit-border-radius': '10px', 
																	'-moz-border-radius': '10px', 
																	opacity: .5, 
																	color: '#fff'
																} }); 
															},
															success: function (data) {
																setTimeout(function(){ 
																	$.unblockUI();
																	$('#activator').html(data);
																}, 500);
															}
														});
													});

													$('#hapus_tl_<?=$row_tl->id?>').bind('click', function(e) {
														var setuju = confirm('Apakah anda yakin data sudah benar?');
														if(setuju==true)
														{
															e.preventDefault();
															$.ajax({
																type: 'post',
																url: '<?php echo site_url('/tlhp/internal/tindaklanjut_delete/') ?>',
																data: $('#form_tl_<?=$row_tl->id?>').serialize(),
																dataType: 'json',
																beforeSend: function() {
																	$.blockUI({ css: { 
																		border: 'none', 
																		backgroundColor: '#000', 
																		'-webkit-border-radius': '10px', 
																		'-moz-border-radius': '10px', 
																		opacity: .5, 
																		color: '#fff'
																	} }); 
																},
																success: function (dt) {
																	$.unblockUI();
																	Toast.fire({
																		icon: dt.status,
																		title: dt.msg
																	});
																	if (dt.status == 'success') 
																	{
																		link = "<?=site_url()?>tlhp/internal/tindaklanjut/<?=base64_encode($id)?>";
																		window.location.replace(link);
																	}
																}
															});
														}
													});

													$('#upload-lampiran-<?=$row_tl->id?>').bind('click', function(e) {
														e.preventDefault();
														$.ajax({
															url: '<?php echo site_url();?>tlhp/internal/tindaklanjut_upload/<?=base64_encode($internal_id)?>/<?=base64_encode($id)?>/<?=base64_encode($row_tl->id)?>',
															dataType: 'html',
															beforeSend: function() {
																$.blockUI({ css: { 
																	border: 'none', 
																	backgroundColor: '#000', 
																	'-webkit-border-radius': '10px', 
																	'-moz-border-radius': '10px', 
																	opacity: .5, 
																	color: '#fff'
																} }); 
															},
															success: function (data) {
																setTimeout(function(){ 
																	$.unblockUI();
																	$('#activator').html(data);
																}, 500);
															}
														});
													});

													$('#ubah_tl_<?=$row_tl->id?>').bind('click', function(e) {
														e.preventDefault();
														$.ajax({
															url: '<?php echo site_url();?>tlhp/internal/tindaklanjut_add/<?=base64_encode($id)?>/<?=base64_encode($row_tl->id)?>',
															dataType: 'html',
															beforeSend: function() {
																$.blockUI({ css: { 
																	border: 'none', 
																	backgroundColor: '#000', 
																	'-webkit-border-radius': '10px', 
																	'-moz-border-radius': '10px', 
																	opacity: .5, 
																	color: '#fff'
																} }); 
															},
															success: function (result) {
																setTimeout(function(){ 
																	$.unblockUI();
																	$('#activator').html(result);
																}, 500);
															}
														});
													});	

													$('#penetapan_status_ses_<?=$row_tl->id?>').bind('click', function(e) {
														e.preventDefault();
														$.ajax({
															url: '<?php echo site_url();?>tlhp/internal/penetapan_status_tindaklanjut/<?=base64_encode('ses')?>/<?=base64_encode($id)?>/<?=base64_encode($row_tl->id)?>/<?=base64_encode($sekretaris->id)?>',
															dataType: 'html',
															beforeSend: function() {
																$.blockUI({ css: { 
																	border: 'none', 
																	backgroundColor: '#000', 
																	'-webkit-border-radius': '10px', 
																	'-moz-border-radius': '10px', 
																	opacity: .5, 
																	color: '#fff'
																} }); 
															},
															success: function (result) {
																setTimeout(function(){ 
																	$.unblockUI();
																	$('#activator').html(result);
																}, 500);
															}
														});
													});	

													$('#penetapan_status_ir_<?=$row_tl->id?>').bind('click', function(e) {
														e.preventDefault();
														<?php
														if ($row_tl->status == 4 || $row_tl->status == 5) 
														{
															?>
															$.ajax({
																url: '<?php echo site_url();?>tlhp/internal/penetapan_status_tindaklanjut/<?=base64_encode('ir')?>/<?=base64_encode($id)?>/<?=base64_encode($row_tl->id)?>/<?=base64_encode($inspektorat->id)?>',
																dataType: 'html',
																beforeSend: function() {
																	$.blockUI({ css: { 
																		border: 'none', 
																		backgroundColor: '#000', 
																		'-webkit-border-radius': '10px', 
																		'-moz-border-radius': '10px', 
																		opacity: .5, 
																		color: '#fff'
																	} }); 
																},
																success: function (result) {
																	setTimeout(function(){ 
																		$.unblockUI();
																		$('#activator').html(result);
																	}, 500);
																}
															});
															<?php
														}
														else
														{
															?>
															Toast.fire({
																icon: 'error',
																title: 'Tindak lanjut belum diajukan ke Inspektorat, Silahkan ajukan terlebih dahulu untuk penetapan status.'
															});
															<?php
														}
														?>
													});	

													$('#closing_tl_<?=$row_tl->id?>').bind('click', function(e) {
														e.preventDefault();
														$.ajax({
															url: '<?php echo site_url();?>tlhp/internal/tindaklanjut_closing/<?=base64_encode($id)?>/<?=base64_encode($row_tl->id)?>',
															dataType: 'html',
															beforeSend: function() {
																$.blockUI({ css: { 
																	border: 'none', 
																	backgroundColor: '#000', 
																	'-webkit-border-radius': '10px', 
																	'-moz-border-radius': '10px', 
																	opacity: .5, 
																	color: '#fff'
																} }); 
															},
															success: function (result) {
																setTimeout(function(){ 
																	$.unblockUI();
																	$('#activator').html(result);
																}, 500);
															}
														});
													});	
												});
											</script>
											<?php
										}
									}
									else
									{
										?>
										<div class="alert alert-warning alert-dismissible" style="background: antiquewhite;">
											<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
											<p style="font-size: 14px;"><i class="icon fas fa-info"></i> Data Tindak Lanjut Belum Tersedia</p>
										</div>
										<?php
									}
									?>
								</div>
							</div>
						</div>
					</div>

					<div class="col-sm-12">
						<div class="card direct-chat direct-chat-secondary">
							<div class="card-header">
								<h3 class="card-title"><i class="ion-android-chat" style="color: green;"></i> List Komentar</h3>
								<div class="card-tools">
									<span data-toggle="tooltip" title="3 New Messages" class="badge badge-primary"><?=$komentar->jumlah_komentar?></span>
									<button type="button" class="btn btn-tool" data-card-widget="collapse">
										<i class="fas fa-minus"></i>
									</button>
								</div>
							</div>
							<div class="card-body" style="padding: 10px;">
								<div class="row">
									<div class="col-lg-12 col-md-12 col-sm-12">
										<div class="form-group row">
											<div class="col-lg-12 col-sm-12">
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
										<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form_komentar" '); ?>
										<hr style="border-top: 1px dashed #c1c1c1">
										<div class="form-group row">
											<div class="col-sm-2">
												<label>Isi Komentar</label>
											</div>
											<div class="col-sm-8">
												<input type="hidden" name="rekomendasi_satker_id" value="<?=$id?>">
												<input type="hidden" name="internal_id" value="<?=$internal_id?>">
												<textarea type="text" class="form-control" id="komentar" name="komentar" placeholder="Komentar" rows="2"></textarea>
											</div>
											<div class="col-sm-2">
												<button id="save-komentar" type="button" class="btn btn-default btn-sm" title="Kirim Komentar" style="width: 100%;">Kirim Komentar <i class="ion-android-send"></i></button>
											</div>
										</div>
										<?php echo form_close()?>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('.select2').select2();	

		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>tlhp/internal/pemantauan");
		});

		$('.action-tindak-lanjut').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url();?>tlhp/internal/tindaklanjut_add/<?=base64_encode($id)?>',
				dataType: 'html',
				beforeSend: function() {
					$.blockUI({ css: { 
						border: 'none', 
						backgroundColor: '#000', 
						'-webkit-border-radius': '10px', 
						'-moz-border-radius': '10px', 
						opacity: .5, 
						color: '#fff'
					} }); 
				},
				success: function (result) {
					setTimeout(function(){ 
						$.unblockUI();
						$('#activator').html(result);
					}, 500);
				}
			});
		});	

		$('#save-komentar').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				type: 'post',
				url: '<?php echo site_url('/tlhp/internal/save_komentar_add/') ?>',
				data: $('#form_komentar').serialize(),
				dataType: 'json',
				beforeSend: function() {
					$.blockUI({ css: { 
						border: 'none', 
						backgroundColor: '#000', 
						'-webkit-border-radius': '10px', 
						'-moz-border-radius': '10px', 
						opacity: .5, 
						color: '#fff'
					} }); 
				},
				success: function (dt) {
					$.unblockUI();
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});
					$('#komentar').val('');
					$('#komentar').focus();
					if (dt.status == 'success') 
					{
						location.reload();
					}
				}
			});
		});
	});
</script>