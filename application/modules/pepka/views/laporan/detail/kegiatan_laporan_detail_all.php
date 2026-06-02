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
</style>

<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?> - <b><?=$unit_kerja->nama?></b></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body ffRoboto fs14">
				<div style="margin: 10px;">
					<div class="form-group row mb-0">
						<div class="col-lg-12 col-sm-12">
							<table class="table table-striped table-sm" id="datatablex" style="font-size: 14px;">
								<thead>
									<tr class="tb-header-bg">
										<th>No</th>
										<th>Satuan Kerja</th>
										<th>Tim Kerja</th>
										<th>Tugas</th>
										<th>File Laporan</th>
										<th>Waktu Pelaksanaan</th>
										<th>Surat Tugas</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$no = 1;
									foreach ($result as $row) 
									{
										if ($action == 'PROGRESS') 
										{
											if (strtotime($row->end_date) >= strtotime(date('Y-m-d'))) 
											{
												?>
												<tr>
													<td width="1%" align="center"><?=$no++?>.</td>
													<td width="10%"><?=$row->unit_kerja?></td>
													<td width="10%"><?=$row->tim_kerja?></td>
													<td width="35%"><?php if($row->judul != '') { echo $row->judul; } else { echo $row->tugas; } ?></td>
													<td>
														<span style="font-weight: 400;color: orange;"><i class="ion-clipboard mr-1"></i> Laporan Dalam Proses</span>
													</td>
													<td width="15%">
														<?php
														if ($row->start_date == $row->end_date) 
														{
															?>
															<?=tanggal($row->start_date)?>
															<?php
														}
														else
														{
															?>
															<?=tanggal($row->start_date)?> s/d <?=tanggal($row->end_date)?>
															<?php
														}
														?>
													</td>
													<td align="center">
														<?php
														if ($row->nomor_surat_tugas == '') 
														{
															?>
															<b style="color:red;cursor:pointer;">Surat Tugas Belum Tersedia</b>
															<?php
														}
														else
														{
															?>
															<b style="color:green;cursor:pointer;" id="modal-st-<?=$row->id?>-<?=$row->auditor_id?>"><?=$row->nomor_surat_tugas?></b>
															<?php
														}
														?>
													</td>
												</tr>
												<?php
											}
										}
										else if ($action == 'PENDING') 
										{
											if (strtotime($row->end_date) < strtotime(date('Y-m-d'))) 
											{
												?>
												<tr>
													<td width="1%" align="center"><?=$no++?>.</td>
													<td width="10%"><?=$row->unit_kerja?></td>
													<td width="10%"><?=$row->tim_kerja?></td>
													<td width="35%"><?php if($row->judul != '') { echo $row->judul; } else { echo $row->tugas; } ?></td>
													<td>
														<span style="font-weight: 400;color: red;"><i class="ion-clipboard mr-1"></i> Laporan Belum Tersedia</span>
													</td>
													<td width="15%">
														<?php
														if ($row->start_date == $row->end_date) 
														{
															?>
															<?=tanggal($row->start_date)?>
															<?php
														}
														else
														{
															?>
															<?=tanggal($row->start_date)?> s/d <?=tanggal($row->end_date)?>
															<?php
														}
														?>
													</td>
													<td align="center">
														<?php
														if ($row->nomor_surat_tugas == '') 
														{
															?>
															<b style="color:red;cursor:pointer;">Surat Tugas Belum Tersedia</b>
															<?php
														}
														else
														{
															?>
															<b style="color:green;cursor:pointer;" id="modal-st-<?=$row->id?>-<?=$row->auditor_id?>"><?=$row->nomor_surat_tugas?></b>
															<?php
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
												<td width="1%" align="center"><?=$no++?>.</td>
												<td width="10%"><?=$row->unit_kerja?></td>
												<td width="10%"><?=$row->tim_kerja?></td>
												<td width="35%"><?php if($row->judul != '') { echo $row->judul; } else { echo $row->tugas; } ?></td>
												<td>
													<?php
													$this->db->select("COUNT(*) as jumlah");
													$this->db->from("z_audit_internal_lampiran");
													$this->db->where("internal_id",$row->id);
													$this->db->where("kategori","LAPORAN PENUGASAN");
													$this->db->where("deleted",0);
													$this->db->group_by("internal_id");
													$dokumen_laporan = $this->db->get()->row();
													if ($dokumen_laporan) 
													{
														if ($dokumen_laporan->jumlah > 0) 
														{
															echo "<span style='font-weight: 200;font-style: italic;color: blue;'><i class='ion-clipboard mr-1'></i> ".$dokumen_laporan->jumlah." Dokumen Laporan</span>";
														}
														else
														{
															echo "<span style='font-weight: 400;color: red;'><i class='ion-clipboard mr-1'></i> Laporan Belum Tersedia</span>";
														}
													}
													else
													{
														echo "<span style='font-weight: 400;color: red;'><i class='ion-clipboard mr-1'></i> Laporan Belum Tersedia</span>";
													}
													?>
												</td>
												<td width="15%">
													<?php
													if ($row->start_date == $row->end_date) 
													{
														?>
														<?=tanggal($row->start_date)?>
														<?php
													}
													else
													{
														?>
														<?=tanggal($row->start_date)?> s/d <?=tanggal($row->end_date)?>
														<?php
													}
													?>
												</td>
												<td align="center">
													<?php
													if ($row->nomor_surat_tugas == '') 
													{
														?>
														<b style="color:red;cursor:pointer;">Surat Tugas Belum Tersedia</b>
														<?php
													}
													else
													{
														?>
														<b style="color:green;cursor:pointer;" id="modal-st-<?=$row->id?>-<?=$row->auditor_id?>"><?=$row->nomor_surat_tugas?></b>
														<?php
													}
													?>
												</td>
											</tr>
											<?php
										}
									}
									?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer ffRoboto fs14 justify-content-between">
				<button type="button" class="btn btn-sm btn-default btn-block" data-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#form_modal').modal('show');	

		oTable = $("#datatablex").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
				'colvis',
				'copyHtml5',
			// 'csvHtml5',
			// 'excelHtml5',
			// 'pdfHtml5',
			// 'print'
				],
		});
	});
</script>