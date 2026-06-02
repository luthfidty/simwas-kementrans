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
</style>

<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-check"></i> <?=$toolbar_title?> <?php if($header->verifikasi_database_tl == 1) { echo "(<b style='color:green;'>Verified</b> <i class='ion-android-done-all mr-1'></i>)"; } else { echo "(<b style='color:red;'>Unverified</b> <i class='fa fa-times'></i>)"; } ?></h3>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-lg-12 col-md-12 col-sm-12">
								<table align="center" class="table table-bordered table-striped table-sm">
									<tr style="background: #00112336;">
										<td colspan="8" align="center">
											<strong>Profil LHP</strong>
											<br>
											<span><?=$header->lhp_nomor?></span>
										</td>
									</tr>
									<tr style="font-size: 14px;">
										<td align="center" valign="top" width="1%"><i class="ion-flag"></i></td>
										<td valign="top" width="10%">Tahun Audit</td>
										<td align="center" valign="top" width="2%">:</td>
										<td colspan="4"><?=$header->tahun?></td>
									</tr>
									<tr style="font-size: 14px;">
										<td align="center" valign="top" width="1%"><i class="ion-arrow-swap"></i></td>
										<td valign="top">Judul LHP</td>
										<td align="center" valign="top">:</td>
										<td colspan="4" valign="top"><?=$header->lhp_judul?></td>
									</tr>
									<tr style="font-size: 14px;">
										<td align="center" valign="top" width="1%"><i class="ion-android-calendar"></i></td>
										<td valign="top">Tanggal LHP</td>
										<td align="center" valign="top">:</td>
										<td colspan="4" valign="top"><?=tanggal($header->lhp_tanggal)?></td>
									</tr>
									<tr style="font-size: 14px;">
										<td align="center" valign="top" width="1%"><i class="fa fa-building"></i></td>
										<td valign="top">Satuan Kerja</td>
										<td align="center" valign="top">:</td>
										<td colspan="4" valign="top">
											<?php
											$no_satker = 1;
											foreach ($satuan_kerja as $row_satker) 
											{
												?>
												<?=$no_satker++?>. <?=$row_satker->satuan_kerja?><br>
												<?php
											}
											?>
										</td>
									</tr>
								</table>
								<hr style="border-top: 1px dashed #c1c1c1">
							</div>
							<div class="col-lg-12 col-md-12 col-sm-12">
								<div class="card card-navy card-outline card-outline-tabs">
									<div class="card-header p-0 border-bottom-0">
										<ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
											<li class="pt-2 px-3" style="padding-top: 0.8rem!important;"><h3 class="card-title"><i class="ion-android-done-all" style="color: green;"></i> Verifikasi :</h3></li>
											<li class="nav-item">
												<a class="nav-link active" id="checklist-database-tl-tab" data-toggle="pill" href="#checklist-database-tl" role="tab" aria-controls="checklist-database-tl" aria-selected="true"><b>Checklist Database TL</b></a>
											</li>
											<?php
											if ($header->verifikasi_database_tl == 0) 
											{
												?>
												<li class="nav-item">
													<a class="nav-link" id="form-database-tl-tab" data-toggle="pill" href="#form-database-tl" role="tab" aria-controls="form-database-tl" aria-selected="false"><b>Form Database TL</b></a>
												</li>
												<?php
											}
											?>
										</ul>
									</div>
									<div class="card-body" style="padding: 10px;">
										<div class="tab-content" id="custom-tabs-four-tabContent">
											<div class="tab-pane fade active show" id="checklist-database-tl" role="tabpanel" aria-labelledby="checklist-database-tl-tab">
												<div class="row">
													<?php
													foreach ($satuan_kerja as $row_satker) 
													{
														$this->db->select("COUNT(d.satker_id) as jumlah_temuan, SUM(d.nilai) as nilai_temuan");
														$this->db->from("z_audit_internal a");
														$this->db->join("z_audit_internal_kksar b","a.id = b.internal_id");
														$this->db->join("z_audit_internal_kksar_temuan c","b.id = c.internal_kksar_id");
														$this->db->join("z_audit_internal_kksar_satker d","c.id = d.internal_kksar_temuan_id");
														$this->db->where("a.id",$internal_id);
														$this->db->where("d.satker_id",$row_satker->satker_id);
														$this->db->where("a.deleted",0);
														$this->db->where("b.deleted",0);
														$this->db->where("c.deleted",0);
														$this->db->where("d.deleted",0);
														$this->db->where("b.tipe","INPUT");
														$this->db->where("b.kategori",3);
														$this->db->where("b.status",11);
														$this->db->where("c.database_tl",1);
														$temuan = $this->db->get()->row();

														$this->db->select("c.id as id_temuan, c.judul_temuan, c.nomor_temuan, d.*, e.nama as satuan_kerja");
														$this->db->from("z_audit_internal a");
														$this->db->join("z_audit_internal_kksar b","a.id = b.internal_id");
														$this->db->join("z_audit_internal_kksar_temuan c","b.id = c.internal_kksar_id");
														$this->db->join("z_audit_internal_kksar_satker d","c.id = d.internal_kksar_temuan_id");
														$this->db->join("z_manajemen_auditee e","d.satker_id = e.id","LEFT");
														$this->db->where("a.id",$internal_id);
														$this->db->where("d.satker_id",$row_satker->satker_id);
														$this->db->where("a.deleted",0);
														$this->db->where("b.deleted",0);
														$this->db->where("c.deleted",0);
														$this->db->where("d.deleted",0);
														$this->db->where("b.tipe","INPUT");
														$this->db->where("b.kategori",3);
														$this->db->where("b.status",11);
														$this->db->where("c.database_tl",1);
														$this->db->group_by("d.internal_kksar_temuan_id");
														$result_temuan = $this->db->get()->result();
														?>
														<div class="col-lg-12 col-12">
															<div class="small-box bg-info">
																<div class="inner">
																	<h5 style="font-weight: 800;"><i class="fa fa-building"></i> <?=$row_satker->satuan_kerja?></h5>
																	<h6>Jumlah Temuan : <?=rupiah($temuan->jumlah_temuan)?></h6>
																	<h6>Nilai Temuan : Rp. <?=rupiah($temuan->nilai_temuan)?></h6>
																</div>
																<div class="icon">
																	<i class="ion ion-stats-bars"></i>
																</div>
															</div>
															<table class="table table-bordered table-sm">
																<thead>
																	<tr class="tb-header-bg">
																		<th style="text-align-last: center;vertical-align: middle;">No</th>
																		<th style="text-align-last: center;vertical-align: middle;">Judul Temuan</th>
																		<th style="text-align-last: center;vertical-align: middle;">Nilai</th>
																	</tr>
																</thead>
																<tbody>
																	<?php
																	$no_temuan = 1;
																	$t_temuan = 0;
																	foreach ($result_temuan as $row_temuan) 
																	{
																		$this->db->select("d.*");
																		$this->db->from("z_audit_internal a");
																		$this->db->join("z_audit_internal_kksar b","a.id = b.internal_id");
																		$this->db->join("z_audit_internal_kksar_temuan c","b.id = c.internal_kksar_id");
																		$this->db->join("z_audit_internal_kksar_rekomendasi d","c.id = d.internal_kksar_temuan_id");
																		$this->db->where("a.id",$internal_id);
																		$this->db->where("d.satker_id",$row_satker->satker_id);
																		$this->db->where("d.internal_kksar_temuan_id",$row_temuan->id_temuan);
																		$this->db->where("a.deleted",0);
																		$this->db->where("b.deleted",0);
																		$this->db->where("c.deleted",0);
																		$this->db->where("d.deleted",0);
																		$this->db->where("b.tipe","INPUT");
																		$this->db->where("b.kategori",3);
																		$this->db->where("b.status",11);
																		$this->db->where("c.database_tl",1);
																		$result_rekomendasi = $this->db->get()->result();
																		$t_temuan += $row_temuan->nilai;
																		?>
																		<tr style="background: aliceblue;">
																			<td align="center" width="1%"><?=$no_temuan++?>.</td>
																			<td><?=$row_temuan->judul_temuan?></td>
																			<td align="right" width="20%"><?=rupiah($row_temuan->nilai)?></td>
																		</tr>
																		<?php
																		if ($result_rekomendasi) 
																		{
																			?>
																			<tr>
																				<td colspan="3"><i>Rekomendasi :</i></td>
																			</tr>
																			<?php
																			$t_rekomendasi = 0;
																			foreach ($result_rekomendasi as $row_rekomendasi) 
																			{
																				$t_rekomendasi += $row_rekomendasi->nilai_rekomendasi;
																				?>
																				<tr>
																					<td align="center" width="1%">
																						<?php
																						if ($header->verifikasi_database_tl == 0) 
																						{
																							?>
																							<input type="checkbox" name="" value="1" class="checkbox" id="rek-<?=$row_rekomendasi->id?>" style="width: 20px;height: 20px;">
																							<?php
																						}
																						?>
																					</td>
																					<td><?=$row_rekomendasi->rekomendasi?></td>
																					<td align="right"><?=rupiah($row_rekomendasi->nilai_rekomendasi)?></td>
																				</tr>
																				<input type="hidden" id="satker_id_<?=$row_rekomendasi->id?>" value="<?=$row_satker->satker_id?>" >
																				<input type="hidden" id="satker_nama_<?=$row_rekomendasi->id?>" value="<?=$row_satker->satuan_kerja?>" >
																				<input type="hidden" id="id_temuan_<?=$row_rekomendasi->id?>" value="<?=$row_temuan->id_temuan?>" >
																				<input type="hidden" id="nomor_temuan_<?=$row_rekomendasi->id?>" value="<?=$row_temuan->nomor_temuan?>" >
																				<input type="hidden" id="rincian_temuan_<?=$row_rekomendasi->id?>" value="<?=$row_temuan->judul_temuan?>" >
																				<input type="hidden" id="nilai_temuan_<?=$row_rekomendasi->id?>" value="<?=$row_temuan->nilai * 1?>" >
																				<input type="hidden" id="nomor_rekomendasi_<?=$row_rekomendasi->id?>" value="<?=$row_rekomendasi->nomor_rekomendasi?>" >
																				<input type="hidden" id="rincian_rekomendasi_<?=$row_rekomendasi->id?>" value="<?=$row_rekomendasi->rekomendasi?>" >
																				<input type="hidden" id="nilai_rekomendasi_<?=$row_rekomendasi->id?>" value="<?=$row_rekomendasi->nilai_rekomendasi * 1?>" >
																				<?php
																				if (($t_rekomendasi * 1) != ($row_temuan->nilai * 1)) 
																				{
																					?>
																					<tr>
																						<td align="center" colspan="3"> <i style="color: red;"><i class="fa fa-info-circle"></i> Nilai temuan tidak sama dengan total nilai rekomendasi.</i></td>
																					</tr>
																					<?php
																				}
																			}
																		}
																		?>

																		<?php
																	}
																	?>
																</tbody>
																<tfoot>
																	<tr class="tb-header-bg">
																		<td colspan="2" align="center">Total Nilai</td>
																		<td align="right"><?=rupiah($t_temuan)?></td>
																	</tr>
																</tfoot>
															</table>
														</div>
														<?php
													}
													?>
												</div>
											</div>
											<div class="tab-pane fade" id="form-database-tl" role="tabpanel" aria-labelledby="form-database-tl-tab">
												<div class="row">
													<div class="col-sm-12">
														<hr style="border-top: 1px dashed #c1c1c1">
														<h5 style="text-align-last: center;background: #28a745;font-weight: 800;color: white;padding: 5px;"><i class="fa fa-database"></i> Form Database TL</h5>
														<hr style="border-top: 1px dashed #c1c1c1">
													</div>
													<div class="col-sm-12">
														<div  id="form-data-tl">
															<table class="table table-bordered table-sm" width="100%">
																<tr class="tb-header-bg">
																	<td align="center" width="1%">#</td>
																	<td>Obrik</td>
																	<td>Rincian Temuan</td>
																	<td width="15%">Nilai Temuan</td>
																	<td>Rincian Rekomendasi</td>
																	<td width="15%">Nilai Rekomendasi</td>
																</tr>
																<tr class="clonetarget">
																</tr>
															</table>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group row">
							<?php
							if ($header->verifikasi_database_tl == 0) 
							{
								?>
								<div class="col-sm-6">
									<br>
									<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
								</div>
								<div class="col-sm-6">
									<br>
									<input type="hidden" name="internal_id" value="<?=$internal_id?>">
									<input type="hidden" name="nomor" value="<?=$header->lhp_nomor?>">
									<input type="hidden" name="judul" value="<?=$header->lhp_judul?>">
									<input type="hidden" name="tanggal" value="<?=$header->lhp_tanggal?>">
									<input type="hidden" name="tahun_anggaran" value="<?=$header->tahun?>">
									<input type="hidden" name="tahun_audit" value="<?=$header->tahun?>">
									<button type="submit" name="simpan" value="simpan" onclick="return confirm('Apakah anda yakin data sudah benar?');" class="btn btn-success" style="width: 100%;"><i class="ion-android-done-all mr-1"></i> Verifikasi</button>
								</div>
								<?php
							}
							else
							{
								?>
								<div class="col-sm-12">
									<br>
									<button type="button" id="back" class="btn btn-default" style="width: 100%;"><i class="ion-android-arrow-back mr-1"></i> Kembali</button>
								</div>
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
<?php echo form_close()?>
<div id="activator"></div>
<script type="text/javascript">
	var oTable;
	$(document).ready(function () {
		const Toast = Swal.mixin({
			toast: true,
			position: 'top-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('.select2').select2();	

		function toRp(angka){
			var rev     = parseInt(angka, 10).toString().split('').reverse().join('');
			var rev2    = '';
			for(var i = 0; i < rev.length; i++){
				rev2  += rev[i];
				if((i + 1) % 3 === 0 && i !== (rev.length - 1)){
					rev2 += '.';
				}
			}
			return rev2.split('').reverse().join('');
		}

		$('.checkbox').bind('click', function(){
			var currentId 			= $(this).attr('id');
			var res       			= currentId.substr(4, currentId.length);
			var satker_id 			= $("#satker_id_"+res).val();
			var satker_nama 		= $("#satker_nama_"+res).val();
			var id_temuan 			= $("#id_temuan_"+res).val();
			var nomor_temuan 		= $("#nomor_temuan_"+res).val();
			var rincian_temuan 		= $("#rincian_temuan_"+res).val();
			var nilai_temuan 		= $("#nilai_temuan_"+res).val();
			var nomor_rekomendasi   = $("#nomor_rekomendasi_"+res).val();
			var rincian_rekomendasi = $("#rincian_rekomendasi_"+res).val();
			var nilai_rekomendasi 	= $("#nilai_rekomendasi_"+res).val();
			if(this.checked==true)
			{
				$('#form-data-tl table').append(
					'<tr id="'+res+'">'+
					'<td class="countrow">#</td>'+
					'<td><span>'+satker_nama+'</span><input type="hidden" value="'+satker_id+'" name="satker_id[]" /><input type="hidden" class="form-control" value="'+satker_nama+'" readonly /></td>'+
					'<td><span>'+rincian_temuan+'</span><input type="hidden" value="'+id_temuan+'" name="temuan_id[]" /><input type="hidden" class="form-control" name="temuan_nomor[]" value="'+nomor_temuan+'" readonly/><input type="hidden" class="form-control" name="temuan_deskripsi[]" value="'+rincian_temuan+'" readonly/></td>'+
					'<td><input type="text" class="form-control" name="temuan_nilai[]" value="'+toRp(nilai_temuan)+'" style="text-align-last: end;" readonly /></td>'+
					'<td><span>'+rincian_rekomendasi+'</span><input type="hidden" class="form-control" name="rekomendasi_nomor[]" value="'+nomor_rekomendasi+'" readonly/><input type="hidden" class="form-control" name="rekomendasi_deskripsi[]" value="'+rincian_rekomendasi+'" readonly/></td>'+
					'<td><input type="text" class="form-control" name="rekomendasi_nilai[]" value="'+toRp(nilai_rekomendasi)+'" style="text-align-last: end;" readonly /></td>'+
					'</tr>'
					);
				nomorCounter();
			}
			else
			{
				$('#'+res).remove();
				nomorCounter();
			}
		});

		function nomorCounter(){
			$('#form-data-tl table tr td.countrow').each(function(index) {
				var rowIndex = $(this).parent().index('#form-data-tl table tr');
				$(this).html(rowIndex-1);
			});
		}

		nomorCounter();

		oTable = $("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
			'colvis',
			'copyHtml5',
			'csvHtml5',
			'excelHtml5',
			// 'pdfHtml5',
			'print'
			],
		});

		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>tlhp/internal/verifikasi_database_tl");
		});
	});
</script>