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
	dl, ol, ul {
		padding: 0px 0px 0px 15px;
		margin-top: 0;
		margin-bottom: 0rem;
	}
	p {
		margin-top: 0;
		margin-bottom: 0rem !important;
	}
	.tr-hv:hover{
		background:#c9e8f7;
		position:relative;
	}
</style>
<?php
$list_bulan = array(
	'' => 'Pilih Bulan', 
	'01' => 'Januari', 
	'02' => 'Februari', 
	'03' => 'Maret', 
	'04' => 'April', 
	'05' => 'Mei', 
	'06' => 'Juni', 
	'07' => 'Juli', 
	'08' => 'Agustus', 
	'09' => 'September', 
	'10' => 'Oktober', 
	'11' => 'November', 
	'12' => 'Desember', 
);

$list_tahun = array(
	'' => 'Pilih Tahun',
	date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
	date('Y') => date('Y'),
	date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
);
?>
<section class="content fs14 ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card border shadow-none">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-filter"></i> Filter Kegiatan</h3>
					</div>
					<div class="card-body">
						<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
						<div class="row">
							<div class="col-sm-3">
								<div class="form-group">
									<label>Bulan</label>
									<?=form_dropdown('bulan',$list_bulan,set_value('bulan',isset($default['bulan']) ? $default['bulan'] : $bulan),'', "id='bulan' class='form-control form-control-sm select2' style='width: 100%;' required")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Tahun</label>
									<?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($default['tahun']) ? $default['tahun'] : $tahun),'', "id='tahun' class='form-control form-control-sm select2' style='width: 100%;' required")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Satuan Kerja</label>
									<?=form_dropdown('unit_kerja',$list_unit_kerja,set_value('unit_kerja',isset($default['unit_kerja']) ? $default['unit_kerja'] : $unit_kerja),'', "id='unit_kerja' class='form-control form-control-sm select2' style='width: 100%;' required")?>
								</div>
							</div>
							<div class="col-sm-3">
								<label>&nbsp;</label>
								<button class="btn btn-sm btn-block btn-default" type="submit" value="cari" name="cari">Cari <i class="fa fa-search"></i></button>
							</div>
						</div>
						<?php echo form_close()?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php
if ($result) 
{
	$jumlah_hari_1bulan = date('t',mktime(0,0,0,$bulan,1,$tahun));
	$kolom         = $jumlah_hari_1bulan;
	$bg_libur      = 'red';
	$bg_double     = '#212529';
	$bg_open       = '#cccbcb';
	$bg_audit 	   = '#001F3F';
	$bg_reviu      = '#605ca8';
	$bg_evaluasi   = '#0073b7';
	$bg_pemantauan = '#F012BE';
	$bg_nonaudit   = '#00a65a';
	$bg_lainnya    = '#FF851B';
	if ($bulan == '01'){$bulan_nama = 'JANUARI';} elseif ($bulan == '02'){$bulan_nama = 'FEBRUARI';} elseif ($bulan == '03'){$bulan_nama = 'MARET';} elseif ($bulan == '04'){$bulan_nama = 'APRIL';} elseif ($bulan == '05'){$bulan_nama = 'MEI';} elseif ($bulan == '06'){$bulan_nama = 'JUNI';} elseif ($bulan == '07'){$bulan_nama = 'JULI';} elseif ($bulan == '08'){$bulan_nama = 'AGUSTUS';} elseif ($bulan == '09'){$bulan_nama = 'SEPTEMBER';} elseif ($bulan == '10'){$bulan_nama = 'OKTOBER';} elseif ($bulan == '11'){$bulan_nama = 'NOVEMBER';} elseif ($bulan == '12'){$bulan_nama = 'DESEMBER';}
	?>
	<section class="content fs14 ffRoboto">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12">
					<div class="card border shadow-none">
						<div class="card-header">
							<h3 class="card-title fs16"><i class="fa fa-angle-double-right"></i> Daftar <?=$toolbar_title?></h3>
						</div>
						<div class="card-body" style="overflow: auto;">
							<div class="row">
								<div class="col-sm-12">
									<table class="mb-3">
										<tr>
											<td width="100px"align="center" style="font-weight: 800;">Keterangan :</td>
											<td width="80px" style="background:red; color:white;font-size: 14px;min-width: 120px;" align="center">HARI LIBUR</td>
											<td width="100px" style="background:<?=$bg_double?>; color:white;font-size: 14px;min-width: 120px;" align="center">DOUBLE PENUGASAN</td>
											<td width="80px" style="background:<?=$bg_audit?>; color:white;font-size: 14px;min-width: 120px;" align="center">AUDIT</td>
											<td width="80px" style="background:<?=$bg_reviu?>; color:white;font-size: 14px;min-width: 120px;" align="center">REVIU</td>
											<td width="80px" style="background:<?=$bg_evaluasi?>; color:white;font-size: 14px;min-width: 120px;" align="center">EVALUASI</td>
											<td width="80px" style="background:<?=$bg_pemantauan?>; color:white;font-size: 14px;min-width: 120px;" align="center">PEMANTAUAN / MONITORING</td>
											<td width="80px" style="background:<?=$bg_nonaudit?>; color:white;font-size: 14px;min-width: 120px;" align="center">NON AUDIT</td>
											<td width="80px" style="background:<?=$bg_lainnya?>; color:white;font-size: 14px;min-width: 120px;" align="center">PENGAWASAN LAINNYA</td>
										</tr>
									</table> 
								</div>
								<div class="col-sm-12">
									<table class="table table-bordered table-sm" id="report" style="width: 130%;border: 1px solid #111;color: #444444;font-size: 14px;">
										<thead>
											<tr>
												<td align="center" colspan="<?=$kolom + 3?>" style="background-image: -webkit-linear-gradient(top,#727171,#111);color: white;"><b>JADWAL KEGIATAN PEGAWAI <?=strtoupper($unit->nama)?> BULAN <?=$bulan_nama?> <?=$tahun?></b></td>
											</tr>
											<tr>
												<td width="1%" rowspan="2" style="vertical-align: middle;"><b>No</b></td>
												<td align="center" width="15%" rowspan="2" style="vertical-align: middle;"><b>Nama</b></td>
												<td align="center" width="20%" rowspan="2" style="vertical-align: middle;"><b>Jabatan</b></td>
												<td align="center" colspan="<?=$kolom?>" style="vertical-align: middle;"><b>Tanggal</b></td>
											</tr>
											<tr>
												<?php for ($i=1; $i<=$jumlah_hari_1bulan; $i++) 
												{ 
													$tanggal = $tahun.'-'.$bulan.'-'.$i;
													$hari = date('D', strtotime($tanggal));
													if ($hari == 'Sat' || $hari == 'Sun') 
													{
														$bg_day = $bg_libur;
														$cl_day = 'white';
													}
													else
													{
														$bg_day = '';
														$cl_day = '';
													}
													?>
													<td align="center" style="background: <?=$bg_day?>;color: <?=$cl_day?>"><?=$hari?></td>
													<?php
												}
												?>
											</tr>
										</thead>
										<tbody>
											<?php
											$no=1;
											$total_order=0;
											$jumlah_hari_1bulan = date('t',mktime(0,0,0,$bulan,1,$tahun));
											foreach ($result as $row) 
											{
												?>
												<tr class="tr-hv">
													<td align="center"><?=$no?>.</td>
													<td><?=$row['nama']?></td>
													<td><?=$row['jabatan']?></td>
													<?php for ($i=1; $i<=$jumlah_hari_1bulan; $i++) 
													{ 
														if ($i < 10) 
														{
															$i = '0'.$i;
														}
														else
														{
															$i = $i;
														}

														$tanggal    = $tahun.'-'.$bulan.'-'.$i;
														$hari = date('D', strtotime($tanggal));

														$this->db->select("a.*");
														$this->db->from("z_audit_internal a");
														$this->db->join("z_audit_internal_auditor b","a.id = b.internal_id","LEFT");
														$this->db->join("z_audit_internal_surat_tugas c","a.id = c.internal_id","LEFT");
														$this->db->where("b.auditor_id",$row["id"]);
														$this->db->where("'$tanggal' BETWEEN a.start_date AND a.end_date");
														$this->db->where("a.deleted",0);
														$this->db->where("b.deleted",0);
														$this->db->where("c.status",2);
														$this->db->group_by("a.id");
														$jadwal_penugasan = $this->db->get()->result_array();
														$status  = $jadwal_penugasan[0]['tipe_id'];
														$status2 = $jadwal_penugasan[1]['tipe_id'];
														$status3 = $jadwal_penugasan[2]['tipe_id'];
														$status4 = $jadwal_penugasan[3]['tipe_id'];
														$status5 = $jadwal_penugasan[4]['tipe_id'];
														$status6 = $jadwal_penugasan[5]['tipe_id'];
														$title   = strip_tags($jadwal_penugasan[0]['tugas']);
														$title2  = strip_tags($jadwal_penugasan[1]['tugas']);
														$title3  = strip_tags($jadwal_penugasan[2]['tugas']);
														$title4  = strip_tags($jadwal_penugasan[3]['tugas']);
														$title5  = strip_tags($jadwal_penugasan[4]['tugas']);
														$title6  = strip_tags($jadwal_penugasan[5]['tugas']);

														if ($jadwal_penugasan) 
														{
															if ($status == 1) 
															{
																$background = $bg_audit;
																$color = '';
															}
															elseif ($status == 2)
															{
																$background = $bg_reviu;
																$color = '';
															}
															elseif ($status == 3)
															{
																$background = $bg_evaluasi;
																$color = '';
															}
															elseif ($status == 4)
															{
																$background = $bg_pemantauan;
																$color = '';
															}
															elseif ($status == 5)
															{
																$background = $bg_nonaudit;
																$color = '';
															}
															elseif ($status == 6)
															{
																$background = $bg_lainnya;
																$color = '';
															}
															else
															{
																$background = $bg_lainnya;
																$color = '';
															}
															
															if ($status6) 
															{
																$background = $bg_double;
																$color = '';
																$title_tabel = $title.' '.$title2.' '.$title3.' '.$title4.' '.$title5.' '.$title6;
																$modal = 'class="announce" id="'.$jadwal_penugasan[0]["id"].':'.$jadwal_penugasan[1]["id"].':'.$jadwal_penugasan[2]["id"].':'.$jadwal_penugasan[3]["id"].':'.$jadwal_penugasan[4]["id"].':'.$jadwal_penugasan[5]["id"].'"';
															}
															else if ($status5) 
															{
																$background = $bg_double;
																$color = '';
																$title_tabel = $title.' '.$title2.' '.$title3.' '.$title4.' '.$title5;
																$modal = 'class="announce" id="'.$jadwal_penugasan[0]["id"].':'.$jadwal_penugasan[1]["id"].':'.$jadwal_penugasan[2]["id"].':'.$jadwal_penugasan[3]["id"].':'.$jadwal_penugasan[4]["id"].'"';
															}
															else if ($status4) 
															{
																$background = $bg_double;
																$color = '';
																$title_tabel = $title.' '.$title2.' '.$title3.' '.$title4;
																$modal = 'class="announce" id="'.$jadwal_penugasan[0]["id"].':'.$jadwal_penugasan[1]["id"].':'.$jadwal_penugasan[2]["id"].':'.$jadwal_penugasan[3]["id"].'"';
															}
															else if ($status3) 
															{
																$background = $bg_double;
																$color = '';
																$title_tabel = $title.' '.$title2.' '.$title3;
																$modal = 'class="announce" id="'.$jadwal_penugasan[0]["id"].':'.$jadwal_penugasan[1]["id"].':'.$jadwal_penugasan[2]["id"].'"';
															}
															else if ($status2) 
															{
																$background = $bg_double;
																$color = '';
																$title_tabel = $title.' '.$title2;
																$modal = 'class="announce" id="'.$jadwal_penugasan[0]["id"].':'.$jadwal_penugasan[1]["id"].'"';
															}
															else
															{
																$title_tabel = $title;
																$modal = 'class="announce" id="'.$jadwal_penugasan[0]["id"].'"';
															}

														}
														else
														{
															if ($hari == 'Sat' || $hari == 'Sun') 
															{
																$background = $bg_libur;
																$color = $bg_libur;
															}
															else
															{
																$background = $bg_open;
																$color = '';
															}

															$title_tabel = '-';
															$modal = '';
														}
														?>
														<td width="22px" style="color:#ffffff;background:<?=$background?>;color:<?=$color?>;cursor:pointer;font-weight:800;" align="center" title="<?=$title_tabel?>">
															<a <?=$modal?>><?=$i?></a>
														</td>
														<?php
													}	
													?>
												</tr>
												<?php
												$no++;
											}
											?>
										</tbody>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php
}
?>

<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		$('.select2').select2();	
		
		oTable = $("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"iDisplayLength": 50,
			"buttons": [
			'colvis',
			'copyHtml5',
			],
		});

		$('.announce').bind('click', function(e) {
			e.preventDefault();
			var internal_id = $(this).attr('id');
			$.ajax({
				url: '<?php echo site_url();?>audit/manajemen/surat_tugas_calendar/'+btoa(internal_id),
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
	});
</script>