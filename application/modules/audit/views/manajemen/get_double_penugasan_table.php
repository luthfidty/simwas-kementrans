<style type="text/css">
	.fcdarkblue {
		color: darkblue;
	}
	.box-border {
		position: initial !important;
		border: 1px solid #cccccc;
		box-shadow: none;
		margin-bottom: 15px;
		border-radius: 6px !important;
	}
	/*.box-border:hover {
		background: #3949ab;
	}
	.deskripsi-tugas:hover {
		color: white;
	}*/
	.deskripsi-tugas {
		color: grey;
	}
	.sidebar_penugasan_body::-webkit-scrollbar {
		display: none;
	}
	.ribbon {
		background: #3949ab;
		color: white;
		font-weight: 800;
		font-size: 12px;
		padding: 3px 10px;
		border-radius: 6px 0px 0px 0px;
		margin-left: -8px;
		display: inherit;
	}
	.ribbon-second {
		color: white;
		font-weight: 800;
		font-size: 12px;
		padding: 3px 10px;
		border-radius: 0px 0px 0px 0px;
		margin-left: -4px;
		display: inherit;
	}
	.ribbon-third {
		color: #28a745;
		background: #ececec;
		font-size: 12px;
		padding: 3px 10px;
		border-radius: 0px 0px 10px 0px;
		margin-left: -5px;
		display: inherit;
	}
	.ribbon-right {
		float: right;
		color: #3949ab;
		padding: 3px 10px;
		border-radius: 0px 0px 0px 10px;
		margin-right: -13px;
		display: inherit;
		font-size: 12px;
		background: aliceblue;
	}
	.ribbon-bottom {
		width: fit-content;
		padding: 3px 10px;
		background: #fff3e4;
		margin-bottom: 8px;
	}
	.width-available {
		width: -webkit-fill-available;
	}
	.card-header-title {
		position: absolute;
		bottom: 8px;
	}
	.sidebar_penugasan_body {
		width: 30%;
		height: 100%;
		float: right;
		border-left: 1px solid #ccc;
		background: white;
		overflow: auto;
	}
	.fcorange {
		color: #f96d01;
	}
	p {
		margin-top: 0;
		margin-bottom: 0;
	}
	dl, ol, ul {
		padding-left: 1rem;
		margin-top: 0;
		margin-bottom: 0.5rem;
	}
</style>
<div class="row pb-2">
	<?php
	if ($result)
	{
		foreach ($result as $row)
		{
			$this->db->select("COUNT(*) as jumlah");
			$this->db->from("z_audit_internal_auditor");
			$this->db->where("internal_id",$row->id);
			$this->db->where("deleted",0);
			$this->db->group_by("internal_id");
			$auditor = $this->db->get()->row();

			$this->db->select("a.*");
			$this->db->from("z_audit_internal_auditor_detail a");
			$this->db->join("z_audit_internal_auditor b","a.internal_auditor_id = b.id AND b.deleted = 0");
			$this->db->where("a.internal_id",$row->id);
			$this->db->where("b.auditor_id",$auditor_id);
			$this->db->where("a.deleted",0);
			$this->db->group_by("a.tanggal");
			$this->db->order_by("a.tanggal");
			$result_tanggal = $this->db->get()->result();

			if ($row->tipe_pengawasan == 'Audit') { $bg_tipe = '#001F3F'; } else if ($row->tipe_pengawasan == 'Reviu') { $bg_tipe = '#605ca8'; } else if ($row->tipe_pengawasan == 'Evaluasi') { $bg_tipe = '#0073b7'; } else if ($row->tipe_pengawasan == 'Pemantauan/Monitoring') { $bg_tipe = '#F012BE'; } else if ($row->tipe_pengawasan == 'Non Audit') { $bg_tipe = '#00a65a'; } else if ($row->tipe_pengawasan == 'Pengawasan Lainnya') { $bg_tipe = '#FF851B'; } else { $bg_tipe = '#777'; }

			if ($row->start_date == $row->end_date)
			{
				$tanggal_pelaksanaan = tanggal($row->start_date);
			}
			else
			{
				$tanggal_pelaksanaan = tanggal($row->start_date).' s.d '.tanggal($row->end_date);
			}

			$this->db->select("a.*, b.nama as provinsi_nama, c.nama as kota_nama, d.nama as negara_nama");
			$this->db->from("z_audit_internal_lokasi a");
			$this->db->join("z_parameter_satker_provinsi b","a.provinsi_id = b.id","LEFT");
			$this->db->join("z_parameter_satker_kabkota c","a.kabkota_id = c.id","LEFT");
			$this->db->join("z_parameter_satker_negara d","a.negara_id = d.id","LEFT");
			$this->db->where("a.internal_id",$row->id);
			$this->db->where("a.deleted",0);
			$lokasi = $this->db->get()->result();
			?>
			<div class="col-lg-12">
				<div class="card width-available box-border ffRoboto mx-2 mt-2 mb-0">
					<div class="card-header pd0" id="heading-kegiatan-<?=$row->id?>">
						<div class="row m-0">
							<div class="col-12">
								<button class="btn btn-link deskripsi-tugas width-available pd0 fs14" id="<?=$row->id?>" type="button" style="text-align: left;">
									<span class="ribbon"><i class="ion-radio-waves mr-1"></i> <?=$row->pelaksana?></span>
									<span class="ribbon-second" style="background: <?=$bg_tipe?>;"><i class="fas fa-tags fs10 mr-1"></i> <?=$row->tipe_pengawasan?></span>
									<span class="ribbon-third"><?=$row->nomor_st?></span>
									<div class="row mt-2 fw200">
										<div class="col-sm-12 mb-2">
											<span class="fcgrey"><?php if ($row->judul != '') { echo $row->judul; } else { echo $row->tugas; }?></span>
										</div>
									</div>
								</button>
								<div class="row">
									<div class="col-sm-11 fs12">
										<div class="ribbon-bottom">
											<span><i class="ion-social-usd fcred"></i> <b class="fcdarkblue"><?php if ($row->jenis_anggaran == 1) { echo "Anggaran Itjen"; } else if ($row->jenis_anggaran == 2) { echo "Anggaran Non Itjen"; } else { echo "Tanpa Anggaran"; } ?></b></span>
											<span class="ml-1 mr-1"> | </span>
											<span><i class="ion-android-calendar fcred"></i> <b class="fcdarkblue"><?=$tanggal_pelaksanaan?></b></span>
											<span class="ml-1 mr-1"> | </span>
											<?php
											if ($lokasi)
											{
												echo '<span>';
												echo '<i class="ion-android-pin fcred"></i>';
												foreach ($lokasi as $row_lokasi)
												{
													if ($row->jenis_perjadin == 1)
													{
														?>
														<b class="fcdarkblue"><?=$row_lokasi->negara_nama?><?php if (COUNT($lokasi) > 1) { echo " - "; } else { echo ""; } ?></b>
														<?php
													}
													else
													{
														?>
														<b class="fcdarkblue"><?=$row_lokasi->provinsi_nama?><?php if ($row_lokasi->kota_nama != '') { echo ", ".$row_lokasi->kota_nama; } ?><?php if (COUNT($lokasi) > 1) { echo " - "; } else { echo ""; } ?></b>
														<?php
													}
													?>
													<?php
												}
												echo '</span>';
												echo '<span class="ml-1 mr-1"> | </span>';
											}
											else
											{
												if ($row->provinsi != '')
												{
													echo '<span>';
													echo '<i class="ion-android-pin fcred"></i>';
													echo '<b class="fcdarkblue">'.$row->provinsi.', '.$row->lokasi.'</b>';
													echo '</span>';
													echo '<span class="ml-1 mr-1"> | </span>';
												}
											}
											?>
											<span><i class="ion-clipboard fcred"></i> <b class="fcdarkblue"><?=$row->sub_tipe_pengawasan?></b></span>
											<span class="ml-1 mr-1"> | </span>
											<span><i class="ion-android-people fcred"></i> <b class="fcdarkblue"><?=rupiah($auditor->jumlah)?> Orang</b></span>
										</div>
									</div>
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
		<h5 class="fs14 p-2 m-0 fcred" style="background:antiquewhite;text-align: center;"><i class="fa fa-info-circle"></i> Data Penugasan Tidak Tersedia</h5>
		<?php
	}
	?>
</div>