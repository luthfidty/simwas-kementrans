<?php
$list_tahun = array(
	'' => 'Pilih Semua',
	date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
	date('Y') => date('Y'),
	date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
);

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
	<button type="button" class="btn btn-block bg-gradient-navy action-tambah" data-toggle="modal" data-target="#modal-filter" title="Filter" ><i class="fa fa-filter"></i></button>
</div>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-lg-5">
				<hr style="border-top: 1px dashed #c1c1c1">
			</div>
			<div class="col-lg-2">
				<center>
					<h5><b>Temuan</b></h5>
				</center>
			</div>
			<div class="col-lg-5">
				<hr style="border-top: 1px dashed #c1c1c1">
			</div>
			<div class="col-lg-7">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-tasks"></i> Persentase Nilai Temuan Terhadap Judul Temuan</h3>
						<div class="card-tools">
							<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
							</button>
							<button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i>
							</button>
						</div>
					</div>
					<div class="card-body">
						<table class="table table-bordered">
							<?php
							$total_nilai_temuan = 0;
							foreach ($temuan_all as $row)
							{
								$total_nilai_temuan += $row->nilai_temuan * 1;

								$this->db->select("COUNT(id) as jumlah_rekomendasi", false);
								$this->db->from("z_audit_eksternal_rekomendasi");
								$this->db->where("eksternal_id", $row->eksternal_id);
								$this->db->where("eksternal_temuan_id", $row->id);
								$this->db->where("deleted", 0);
								$rekomendasi_all = $this->db->get()->row();

								$this->db->select("COUNT(id) as jumlah_rekomendasi", false);
								$this->db->from("z_audit_eksternal_rekomendasi");
								$this->db->where("eksternal_id", $row->eksternal_id);
								$this->db->where("eksternal_temuan_id", $row->id);
								$this->db->where("deleted", 0);
								$this->db->where("status", 1);
								$rekomendasi_all_done = $this->db->get()->row();
								$persentase_temuan = ($rekomendasi_all_done->jumlah_rekomendasi / $rekomendasi_all->jumlah_rekomendasi) * 100;
								?>
								<tr>
									<td title="<?=$row->judul?>">
										<i class="ion ion-clipboard mr-1"></i> <?=custom_echo($row->judul, 55)?>
										<div class="progress" style="background: #d8d8d8;">
											<div class="progress-bar progress-bar-success progress-bar-striped active" role="progressbar" aria-valuenow="<?=round($persentase_temuan)?>" aria-valuemin="0" aria-valuemax="100" style="width:<?=round($persentase_temuan)?>%">
												<b><?=round($persentase_temuan)?>%</b>
											</div>
										</div>
									</td>
									<td width="1%">:</td>
									<td align="right"><?=rupiah($row->nilai_temuan)?></td>
									<td width="5%"><a class="btn bg-gradient-warning btn-xs" title="Rincian Data"><i class="fa fa-search"></i></a></td>
								</tr>
								<?php
							}
							?>
							<!-- <tr>
								<td align="center">Total</td>
								<td width="1%">:</td>
								<td align="right"><?=rupiah($total_nilai_temuan)?></td>
								<td>&nbsp;</td>
							</tr> -->
						</table>
					</div>
					<div class="card-footer">
						<center>
							<a href="#">Lihat Semua <i class="fa fa-eye"></i></a>
						</center>
					</div>
				</div>
			</div>
			<div class="col-lg-5">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-chart-bar"></i> Persentase Nilai Temuan Per Eselon I</h3>
						<div class="card-tools">
							<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
							</button>
							<button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i>
							</button>
						</div>
					</div>
					<div class="card-body">
						<div id="chart3" style="height: 225px; width: 100%;"></div>
					</div>
					<div class="card-footer">
						<div class="row">
							<?php
							foreach ($temuan_all_eselon as $row)
							{
								?>
								<div class="col-sm-4 col-6">
									<div class="description-block border-right">
										<h5 class="description-header" style="color: green;">Rp. <?=rupiah($row->nilai_temuan)?></h5>
										<span class="description-text"><?=$row->eselon?></span>
									</div>
								</div>
								<?php
							}
							?>
						</div>
					</div>
				</div>
			</div>
			<div class="col-lg-5">
				<hr style="border-top: 1px dashed #c1c1c1">
			</div>
			<div class="col-lg-2">
				<center>
					<h5><b>Rekomendasi</b></h5>
				</center>
			</div>
			<div class="col-lg-5">
				<hr style="border-top: 1px dashed #c1c1c1">
			</div>
			<div class="col-lg-7">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-chart-bar"></i> Persentase Nilai Rekomendasi Vs Nilai TL Per Eselon I</h3>
						<div class="card-tools">
							<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
							</button>
							<button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i>
							</button>
						</div>
					</div>
					<div class="card-body">
						<div id="chart1" style="height: 300px; width: 100%;"></div>
					</div>
				</div>
			</div>
			<div class="col-lg-5">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-chart-pie"></i> Persentase Nilai Rekomendasi Terhadap Status TL</h3>
						<div class="card-tools">
							<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
							</button>
							<button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i>
							</button>
						</div>
					</div>
					<div class="card-body">
						<div id="chart2" style="height: 300px; width: 100%;"></div>
					</div>
				</div>
			</div>
			<div class="col-lg-4">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-project-diagram"></i> Pencapaian Per Satuan Obrik</h3>
						<div class="card-tools">
							<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
							</button>
							<button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i>
							</button>
						</div>
					</div>
					<div class="card-body">
						<?php
						foreach ($rekomendasi_satker as $row)
						{
							$this->db->select("COUNT(*) as jumlah_rekomendasi", false);
							$this->db->from("z_audit_eksternal_satker_rekomendasi a");
							$this->db->join("z_audit_eksternal b","a.eksternal_id = b.id","LEFT");
							$this->db->where("a.deleted", 0);
							$this->db->where("a.status", 4);
							$this->db->where("a.satker_id", $row->satker_id);
							if ($tahun != '')
							{
								$this->db->where("b.tahun_audit", $tahun);
							}
							$this->db->group_by("a.satker_id");
							$rekomendasi_satker_done = $this->db->get()->row();

							$rekomendasi_satker_persentase = ($rekomendasi_satker_done->jumlah_rekomendasi / $row->jumlah_rekomendasi) * 100;

							?>
							<div class="progress-group">
								<?=$row->satker?>
								<span class="float-right"><b><?=rupiah($rekomendasi_satker_done->jumlah_rekomendasi)?></b>/<?=rupiah($row->jumlah_rekomendasi)?></span>
								<div class="progress progress-sm">
									<div class="progress-bar bg-primary progress-bar-striped" style="width: <?=rupiah($rekomendasi_satker_persentase)?>%"></div>
								</div>
							</div>
							<?php
						}
						?>
					</div>
					<div class="card-footer">
						<center>
							<a href="#">Lihat Semua <i class="fa fa-eye"></i></a>
						</center>
					</div>
				</div>
			</div>
			<div class="col-lg-4">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-list-ul"></i> Pencapaian Per Eselon I</h3>
						<div class="card-tools">
							<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
							</button>
							<button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i>
							</button>
						</div>
					</div>
					<div class="card-body">
						<?php
						foreach ($rekomendasi_eselon as $row)
						{
							$this->db->select("COUNT(*) as jumlah_rekomendasi", false);
							$this->db->from("z_audit_eksternal_satker_rekomendasi a");
							$this->db->join("z_audit_eksternal b","a.eksternal_id = b.id","LEFT");
							$this->db->where("a.deleted", 0);
							$this->db->where("a.status", 4);
							$this->db->where("a.esselon_id", $row->esselon_id);
							if ($tahun != '')
							{
								$this->db->where("b.tahun_audit", $tahun);
							}
							$this->db->group_by("a.esselon_id");
							$rekomendasi_eselon_done = $this->db->get()->row();

							$rekomendasi_eselon_persentase = ($rekomendasi_eselon_done->jumlah_rekomendasi / $row->jumlah_rekomendasi) * 100;

							?>
							<div class="progress-group">
								<?=$row->eselon?>
								<span class="float-right"><b><?=rupiah($rekomendasi_eselon_done->jumlah_rekomendasi)?></b>/<?=rupiah($row->jumlah_rekomendasi)?></span>
								<div class="progress progress-sm">
									<div class="progress-bar bg-primary progress-bar-striped" style="width: <?=rupiah($rekomendasi_eselon_persentase)?>%"></div>
								</div>
							</div>
							<?php
						}
						?>
					</div>
					<div class="card-footer">
						<center>
							<a href="#">Lihat Semua <i class="fa fa-eye"></i></a>
						</center>
					</div>
				</div>
			</div>
			<div class="col-lg-4">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-clipboard-list"></i> Persentase Status Tindak Lanjut</h3>
						<div class="card-tools">
							<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
							</button>
							<button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i>
							</button>
						</div>
					</div>
					<div class="card-body">
						<table class="table table-striped table-bordered">
							<tr>
								<td><i class="fa fa-link" style="color: green;"></i> Belum Ditindaklanjuti</td>
								<td width="1%">:</td>
								<td align="right"><?=rupiah($rekomendasi_belum_tl->jumlah)?></td>
								<td><a class="btn bg-gradient-warning btn-xs" title="Rincian Data"><i class="fa fa-search"></i></a></td>
							</tr>
							<tr>
								<td><i class="fa fa-link" style="color: green;"></i> On Progress</td>
								<td width="1%">:</td>
								<td align="right"><?=rupiah($rekomendasi_progress->jumlah)?></td>
								<td><a class="btn bg-gradient-warning btn-xs" title="Rincian Data"><i class="fa fa-search"></i></a></td>
							</tr>
							<tr>
								<td><i class="fa fa-link" style="color: green;"></i> Belum Sesuai</td>
								<td width="1%">:</td>
								<td align="right"><?=rupiah($rekomendasi_belum_sesuai->jumlah)?></td>
								<td><a class="btn bg-gradient-warning btn-xs" title="Rincian Data"><i class="fa fa-search"></i></a></td>
							</tr>
							<tr>
								<td><i class="fa fa-link" style="color: green;"></i> Tidak Dapat Ditindaklanjuti</td>
								<td width="1%">:</td>
								<td align="right"><?=rupiah($rekomendasi_tidak_tl->jumlah)?></td>
								<td><a class="btn bg-gradient-warning btn-xs" title="Rincian Data"><i class="fa fa-search"></i></a></td>
							</tr>
							<tr>
								<td><i class="fa fa-link" style="color: green;"></i> Sudah Sesuai</td>
								<td width="1%">:</td>
								<td align="right"><?=rupiah($rekomendasi_sesuai->jumlah)?></td>
								<td><a class="btn bg-gradient-warning btn-xs" title="Rincian Data"><i class="fa fa-search"></i></a></td>
							</tr>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
<script>
	$(document).ready(function () {
		var chart1 = new CanvasJS.Chart("chart1", {
			animationEnabled: true,

			axisY: {
				title: "Jumlah",
				includeZero: true
			},
			axisX: {
				title: "Eselon I",
				includeZero: true
			},
			legend: {
				cursor:"pointer",
				itemclick : toggleDataSeries
			},
			toolTip: {
				shared: true,
			},
			data: [{
				type: "bar",
				showInLegend: true,
				name: "Nilai Rekomendasi",
				color: "gold",
				dataPoints: [
				<?php
				foreach ($rekomendasi_eselon_nilai as $row)
				{
					?>
					{ y: <?=$row->nilai_rekomendasi * 1?>, label: "<?=$row->eselon_kode?>" },
					<?php
				}
				?>
				]
			},
			{
				type: "bar",
				showInLegend: true,
				name: "Nilai Tindak Lanjut",
				color: "silver",
				dataPoints: [
				<?php
				foreach ($rekomendasi_eselon_nilai as $row)
				{
					$this->db->select("SUM(a.nilai) as nilai_rekomendasi", false);
					$this->db->from("z_audit_eksternal_tindak_lanjut a");
					$this->db->join("z_audit_eksternal_satker_rekomendasi b","a.rekomendasi_satker_id = b.id");
					$this->db->join("z_audit_eksternal c","a.eksternal_id = c.id","LEFT");
					$this->db->where("a.deleted", 0);
					$this->db->where("b.deleted", 0);
					$this->db->where("b.esselon_id", $row->esselon_id);
					if ($tahun != '')
					{
						$this->db->where("c.tahun_audit", $tahun);
					}
					$this->db->group_by("b.esselon_id");
					$tl_eselon_nilai = $this->db->get()->row();
					?>
					{ y: <?=$tl_eselon_nilai->nilai_rekomendasi * 1?>, label: "<?=$row->eselon_kode?>" },
					<?php
				}
				?>
				]
			}]
		});
		chart1.render();

		function toolTipFormatter(e) {
			var str = "";
			var str3;
			var str2 ;
			for (var i = 0; i < e.entries.length; i++){
				var str1 = "<span style= \"color:"+e.entries[i].dataSeries.color + "\">" + e.entries[i].dataSeries.name + "</span>: <strong>"+  e.entries[i].dataPoint.y + "</strong> <br/>" ;
				str = str.concat(str1);
			}
			str2 = "<strong>" + e.entries[0].dataPoint.label + "</strong> <br/>";
			return (str2.concat(str));
		}

		function toggleDataSeries(e) {
			if (typeof (e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
				e.dataSeries.visible = false;
			}
			else {
				e.dataSeries.visible = true;
			}
			chart1.render();
		}

		var chart2 = new CanvasJS.Chart("chart2", {
			// exportEnabled: true,
			animationEnabled: true,
			legend:{
				cursor: "pointer",
				itemclick: explodePie
			},
			data: [{
				type: "pie",
				showInLegend: true,
				toolTipContent: "{name}: <strong>{y}%</strong>",
				indexLabel: "{name} - {y}%",
				dataPoints: [
				<?php
				$this->db->select("SUM(a.nilai) as nilai_rekomendasi", false);
				$this->db->from("z_audit_eksternal_satker_rekomendasi a");
				$this->db->join("z_audit_eksternal b","a.eksternal_id = b.id","LEFT");
				$this->db->where("a.deleted", 0);
				if ($tahun != '')
				{
					$this->db->where("b.tahun_audit", $tahun);
				}
				$total_nilai_rekomendasi = $this->db->get()->row();

				foreach ($rekomendasi_nilai_pie as $rows)
				{
					if ($rows->status == 0)
					{
						$status_rekomendasi = 'Belum TL';
					}
					else if ($rows->status == 1)
					{
						$status_rekomendasi = 'On Progress';
					}
					else if ($rows->status == 2)
					{
						$status_rekomendasi = 'Belum Sesuai';
					}
					else if ($rows->status == 3)
					{
						$status_rekomendasi = 'Tidak Dapat TL';
					}
					else if ($rows->status == 4)
					{
						$status_rekomendasi = 'Sudah Sesuai';
					}

					$rekomendasi_pie_persentase = ($rows->nilai_rekomendasi / $total_nilai_rekomendasi->nilai_rekomendasi) * 100;


					?>
					{ y: <?=round($rekomendasi_pie_persentase * 1, 2)?>, name: "<?=$status_rekomendasi?>", exploded: true },
					<?php
				}
				?>
				]
			}]
		});
		chart2.render();

		function explodePie (e) {
			if(typeof (e.dataSeries.dataPoints[e.dataPointIndex].exploded) === "undefined" || !e.dataSeries.dataPoints[e.dataPointIndex].exploded) {
				e.dataSeries.dataPoints[e.dataPointIndex].exploded = true;
			} else {
				e.dataSeries.dataPoints[e.dataPointIndex].exploded = false;
			}
			e.chart2.render();

		}

		var chart3 = new CanvasJS.Chart("chart3", {
			animationEnabled: true,
			theme: "light2",
			axisY: {
				title: "Nilai Temuan"
			},
			data: [{
				type: "column",
				showInLegend: true,
				legendMarkerColor: "grey",
				legendText: "Eselon I",
				dataPoints: [
				<?php
				foreach ($temuan_all_eselon as $row)
				{
					?>
					{ y: <?=$row->nilai_temuan * 1?>, label: "<?=$row->eselon?>" },
					<?php
				}
				?>
				]
			}]
		});
		chart3.render();
	});
</script>
<div class="modal fade" id="modal-filter">
	<div class="modal-dialog">
		<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
		<div class="modal-content bg-default">
			<div class="modal-header">
				<h4 class="modal-title">Filter Dashboard</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label>Tahun</label>
							<?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($default['tahun']) ? $default['tahun'] : $tahun),'', "id='tahun' class='form-control select2' style='width: 100%;'")?>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
				<button type="submit" value="cari" name="cari" id="cari" class="btn btn-danger">Cari <i class="fa fa-search"></i></button>
			</div>
		</div>
		<?php echo form_close()?>
	</div>
</div>
