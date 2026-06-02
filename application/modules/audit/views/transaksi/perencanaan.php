<?php
$list_tahun = array(
	'ALL' => 'Pilih Semua',
	date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
	date('Y') => date('Y'),
	date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
);
?>
<script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-filter"></i> Filter <?=$toolbar_title?></h3>
					</div>
					<div class="card-body">
						<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
						<div class="row">
							<div class="col-sm-6">
								<div class="form-group">
									<label>Tahun</label>
									<?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($default['tahun']) ? $default['tahun'] : $tahun),'', "id='tahun' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-6">
								<label>&nbsp;</label>
								<button class="btn btn-secondary" type="submit" value="cari" name="cari" style="width: 100%;border-color: #b9b9b9;font-weight: 800;color: #5f5f5f;background-image: -webkit-linear-gradient(top,#ffffff,#e0e0e0);">Cari <i class="fa fa-search"></i></button>
							</div>
						</div>
						<?php echo form_close()?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-building"></i> <?=$row->nama?></h3>
							<!-- <div class="card-tools">
								<button class="btn btn-success btn-sm" type="button" id="add-<?=$row->id?>" style="width: 100%;"><i class="fa fa-plus"></i> <?=$label?></button>
							</div> -->
						</div>
						<div class="card-body">
							<div class="row">
								<?php
								foreach ($unit_kerja as $row) 
								{
									if ($row->id == 1) 
									{
										$label = 'Tambah PKPP';
									}
									else
									{
										$label = 'Tambah PKPT';
									}

									$this->db->select("COUNT(id) as jumlah", false);
									$this->db->from("z_audit_internal_plan");
									$this->db->where("deleted", 0);
									$this->db->where("pelaksana_id", $row->id);
									$this->db->where("tahun", $tahun);
									$this->db->where("tipe_id !=", 0);
									$perencanaan = $this->db->get()->row();

									$this->db->select("COUNT(id) as jumlah", false);
									$this->db->from("z_audit_internal_plan");
									$this->db->where("deleted", 0);
									$this->db->where("pelaksana_id", $row->id);
									$this->db->where("tahun", $tahun);
									$this->db->where("tipe_id !=", 0);
									$this->db->where("revisi", 0);
									$this->db->where("status IN('0','1')");
									$perencanaan_pending = $this->db->get()->row();

									$this->db->select("COUNT(id) as jumlah", false);
									$this->db->from("z_audit_internal_plan");
									$this->db->where("deleted", 0);
									$this->db->where("pelaksana_id", $row->id);
									$this->db->where("tahun", $tahun);
									$this->db->where("tipe_id !=", 0);
									$this->db->where("revisi", 0);
									$this->db->where("status",2);
									$perencanaan_terima = $this->db->get()->row();

									$this->db->select("COUNT(id) as jumlah", false);
									$this->db->from("z_audit_internal_plan");
									$this->db->where("deleted", 0);
									$this->db->where("pelaksana_id", $row->id);
									$this->db->where("tahun", $tahun);
									$this->db->where("tipe_id !=", 0);
									$this->db->where("revisi", 0);
									$this->db->where("status",3);
									$perencanaan_tolak = $this->db->get()->row();

									$this->db->select("COUNT(id) as jumlah", false);
									$this->db->from("z_audit_internal_plan");
									$this->db->where("deleted", 0);
									$this->db->where("pelaksana_id", $row->id);
									$this->db->where("tahun", $tahun);
									$this->db->where("tipe_id !=", 0);
									$this->db->where("revisi", 1);
									$perencanaan_revisi = $this->db->get()->row();

									$this->db->select("COUNT(id) as jumlah", false);
									$this->db->from("z_audit_internal_plan");
									$this->db->where("deleted", 0);
									$this->db->where("pelaksana_id", $row->id);
									$this->db->where("tahun", $tahun);
									$this->db->where("tipe_id !=", 0);
									$this->db->where("revisi", 0);
									$this->db->where("status", 2);
									$this->db->where("realisasi", 1);
									$perencanaan_realisasi = $this->db->get()->row();

									$persentase_pending   = ($perencanaan_pending->jumlah / $perencanaan->jumlah) * 100;
									$persentase_terima    = ($perencanaan_terima->jumlah / $perencanaan->jumlah) * 100;
									$persentase_tolak     = ($perencanaan_tolak->jumlah / $perencanaan->jumlah) * 100;
									$persentase_revisi    = ($perencanaan_revisi->jumlah / $perencanaan->jumlah) * 100;
									$persentase_realisasi = ($perencanaan_realisasi->jumlah / $perencanaan->jumlah) * 100;
									?>
									<div class="col-6">
										<div id="chart-<?=$row->id?>" style="height: 350px; width: 100%;"></div>
										<table class="table table-striped table-bordered table-sm fs14">
											<tr>
												<td width="50%"><b>Usulan Perencanaan</b></td>
												<td width="1%">:</td>
												<td align="center">
													<?=rupiah($perencanaan->jumlah)?>
												</td>
												<td align="center">
													<a class="btn bg-gradient-warning btn-xs action-plan-<?=$row->id?>" title="View Usulan"><i class="fa fa-search"></i></a>
												</td>
											</tr>
											<tr>
												<td width="50%"><b>Pending</b></td>
												<td width="1%">:</td>
												<td align="center">
													<?=rupiah($perencanaan_pending->jumlah)?>
												</td>
												<td align="center">
													<a class="btn bg-gradient-warning btn-xs action-pending-<?=$row->id?>" title="View Pending"><i class="fa fa-search"></i></a>
												</td>
											</tr>
											<tr>
												<td width="50%"><b>Disetujui</b></td>
												<td width="1%">:</td>
												<td align="center">
													<?=rupiah($perencanaan_terima->jumlah)?>
												</td>
												<td align="center">
													<a class="btn bg-gradient-warning btn-xs action-terima-<?=$row->id?>" title="View Disetujui"><i class="fa fa-search"></i></a>
												</td>
											</tr>
											<tr>
												<td width="50%"><b>Ditolak</b></td>
												<td width="1%">:</td>
												<td align="center">
													<?=rupiah($perencanaan_tolak->jumlah)?>
												</td>
												<td align="center">
													<a class="btn bg-gradient-warning btn-xs action-tolak-<?=$row->id?>" title="View Ditolak"><i class="fa fa-search"></i></a>
												</td>
											</tr>
											<tr>
												<td width="50%"><b>Revisi</b></td>
												<td width="1%">:</td>
												<td align="center">
													<?=rupiah($perencanaan_revisi->jumlah)?>
												</td>
												<td align="center">
													<a class="btn bg-gradient-warning btn-xs action-revisi-<?=$row->id?>" title="View Revisi"><i class="fa fa-search"></i></a>
												</td>
											</tr>
											<tr>
												<td width="50%"><b>Realisasi</b></td>
												<td width="1%">:</td>
												<td align="center">
													<?=rupiah($perencanaan_realisasi->jumlah)?>
												</td>
												<td align="center">
													<a class="btn bg-gradient-warning btn-xs action-realisasi-<?=$row->id?>" title="View Realisasi"><i class="fa fa-search"></i></a>
												</td>
											</tr>
										</table>
									</div>
									<script type="text/javascript">
										$(document).ready(function () {
											$('#add-<?=$row->id?>').bind('click', function(e) {
												e.preventDefault();
												window.location.replace("<?php echo site_url();?>audit/transaksi/perencanaan_add/<?=base64_encode($row->id)?>/<?=base64_encode($tahun)?>");
											});	
											$('.action-plan-<?=$row->id?>').bind('click', function(e) {
												e.preventDefault();
												window.location.replace("<?php echo site_url();?>audit/transaksi/perencanaan_detail/<?=base64_encode($row->id)?>/<?=base64_encode($tahun)?>");
											});	
											$('.action-pending-<?=$row->id?>').bind('click', function(e) {
												e.preventDefault();
												window.location.replace("<?php echo site_url();?>audit/transaksi/perencanaan_detail/<?=base64_encode($row->id)?>/<?=base64_encode($tahun)?>/<?=base64_encode('pending')?>");
											});	
											$('.action-terima-<?=$row->id?>').bind('click', function(e) {
												e.preventDefault();
												window.location.replace("<?php echo site_url();?>audit/transaksi/perencanaan_detail/<?=base64_encode($row->id)?>/<?=base64_encode($tahun)?>/<?=base64_encode('terima')?>");
											});	
											$('.action-tolak-<?=$row->id?>').bind('click', function(e) {
												e.preventDefault();
												window.location.replace("<?php echo site_url();?>audit/transaksi/perencanaan_detail/<?=base64_encode($row->id)?>/<?=base64_encode($tahun)?>/<?=base64_encode('tolak')?>");
											});	
											$('.action-revisi-<?=$row->id?>').bind('click', function(e) {
												e.preventDefault();
												window.location.replace("<?php echo site_url();?>audit/transaksi/perencanaan_detail/<?=base64_encode($row->id)?>/<?=base64_encode($tahun)?>/<?=base64_encode('revisi')?>");
											});	
											$('.action-realisasi-<?=$row->id?>').bind('click', function(e) {
												e.preventDefault();
												window.location.replace("<?php echo site_url();?>audit/transaksi/perencanaan_detail/<?=base64_encode($row->id)?>/<?=base64_encode($tahun)?>/<?=base64_encode('realisasi')?>");
											});	

											var chart = new CanvasJS.Chart("chart-<?=$row->id?>", {
												exportEnabled: true,
												animationEnabled: true,
												title:{
													text: "<?=$row->nama?>"
												},
												legend:{
													cursor: "pointer",
													itemclick: explodePie
												},
												data: [{
													type: "doughnut",
													showInLegend: true,
													toolTipContent: "{name}: <strong>{y}%</strong>",
													indexLabel: "{name} - {y}%",
													dataPoints: [
													{ y: <?=$persentase_pending?>, name: "Persentase Pending", exploded: true },
													{ y: <?=$persentase_terima?>, name: "Persentase Disetujui", exploded: true },
													{ y: <?=$persentase_tolak?>, name: "Persentase Ditolak", exploded: true },
													{ y: <?=$persentase_revisi?>, name: "Persentase Revisi", exploded: true },
													{ y: <?=$persentase_realisasi?>, name: "Persentase Realisasi", exploded: true }
													]
												}]
											});
											chart.render();

											function explodePie (e) {
												if(typeof (e.dataSeries.dataPoints[e.dataPointIndex].exploded) === "undefined" || !e.dataSeries.dataPoints[e.dataPointIndex].exploded) {
													e.dataSeries.dataPoints[e.dataPointIndex].exploded = true;
												} else {
													e.dataSeries.dataPoints[e.dataPointIndex].exploded = false;
												}
												e.chart.render();

											}
										});
									</script>
									<?php
								}
								?>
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
			$('.select2').select2();	
		});
	</script>