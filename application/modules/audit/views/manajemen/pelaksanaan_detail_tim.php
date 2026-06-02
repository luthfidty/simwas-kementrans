<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-navy">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="form-group row" style="margin: 0px">
					<div class="col-lg-12">
						<?php
						if ($room) 
						{
							foreach ($room as $row_room) 
							{
								$this->db->select("a.*, b.posisi_name, c.nip as auditor_nip, c.nama as auditor_name, c.gelar_depan, c.gelar_belakang, c.pangkat, c.golongan, c.jabatan, d.start_date as start_date_auditor, d.end_date as end_date_auditor", false);
								$this->db->from("z_audit_internal_auditor a");
								$this->db->join("z_parameter_pengawasan_posisi b","a.posisi_id = b.id","LEFT");
								$this->db->join("z_manajemen_auditor c","a.auditor_id = c.id","LEFT");
								$this->db->join("z_audit_internal d","a.internal_id = d.id","LEFT");
								$this->db->where("a.internal_id", $internal_id);
								$this->db->where("a.internal_schedule_room_id", $row_room->id);
								$this->db->where("a.deleted", 0);
								$this->db->order_by("a.kategori","DESC");
								$this->db->order_by("a.id");
								$auditor_room = $this->db->get()->result();
								if ($auditor_room) 
								{
									?>
									<center>Daftar Peserta <?=$row_room->nama?></center>
									<center><?=$row_room->pembahasan?></center>
									<br />
									<table class="table table-striped table-bordered" id="datatables_<?=$row_room->id?>">
										<thead>
											<tr>
												<td align="center" style="padding: 2px;font-weight: 800;">No</td>
												<td align="center" style="padding: 2px;font-weight: 800;">Nama</td>
												<td align="center" style="padding: 2px;font-weight: 800;">NIP</td>
												<td align="center" style="padding: 2px;font-weight: 800;">Jabatan</td>
											</tr>
										</thead>
										<tbody>
											<?php
											$no=0;
											foreach ($auditor_room as $row_auditor) 
											{
												$no++;
												?>
												<tr>
													<td style="padding: 2px;" align="center"><?=$no?></td>
													<?php
													if ($row_auditor->kategori == 'EKSTERNAL') 
													{
														?>
														<td style="padding: 2px;"><?=$row_auditor->eksternal_nama?></td>
														<td style="padding: 2px;">-</td>
														<td style="padding: 2px;" align="center"><?=$row_auditor->eksternal_jabatan?> (<?=$row_auditor->eksternal_instansi?>)</td>
														<?php
													}
													else
													{
														?>
														<td style="padding: 2px;"><?=$row_auditor->auditor_name?></td>
														<td style="padding: 2px;"><?=$row_auditor->auditor_nip?></td>
														<td style="padding: 2px;" align="center"><?=$row_auditor->jabatan?></td>
														<?php
													}
													?>
												</tr>
												<?php
											}
											?>
										</tbody>
									</table>
									<br />
									<script type="text/javascript">
										$(document).ready(function(){
											oTable = $("#datatables_<?=$row_room->id?>").dataTable({
												"dom": '<"dt-buttons"Bfli>rtp',
												"responsive": true,
												"autoWidth": false,
												"fixedHeader": true,
												"buttons": [
												'colvis',
												'copyHtml5',
												'csvHtml5',
												'excelHtml5',
												'print'
												],
											});
										});
									</script>
									<?php
								}
							}
						}
						?>

						<?php
						if($auditor_result)
						{
							?>
							<br>
							<table class="table table-striped table-bordered" id="datatables1">
								<thead>
									<tr>
										<td align="center" style="padding: 2px;font-weight: 800;">No</td>
										<td align="center" style="padding: 2px;font-weight: 800;">Nama</td>
										<td align="center" style="padding: 2px;font-weight: 800;">NIP</td>
										<td align="center" style="padding: 2px;font-weight: 800;">Jabatan</td>
									</tr>
								</thead>
								<tbody>
									<?php
									$no=0;
									foreach ($auditor_result as $row_auditor) 
									{
										$no++;
										?>
										<tr>
											<td style="padding: 2px;" align="center"><?=$no?></td>
											<?php
											if ($row_auditor->kategori == 'EKSTERNAL') 
											{
												?>
												<td style="padding: 2px;"><?=$row_auditor->eksternal_nama?></td>
												<td style="padding: 2px;">-</td>
												<td style="padding: 2px;" align="center"><?=$row_auditor->eksternal_jabatan?> (<?=$row_auditor->eksternal_instansi?>)</td>
												<?php
											}
											else
											{
												?>
												<td style="padding: 2px;"><?=$row_auditor->auditor_name?></td>
												<td style="padding: 2px;"><?=$row_auditor->auditor_nip?></td>
												<td style="padding: 2px;" align="center"><?=$row_auditor->jabatan?></td>
												<?php
											}
											?>
										</tr>
										<?php
									}
									?>
								</tbody>
							</table>
							<?php
						}
						?>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<div class="col-lg-12">
					<div class="form-group row">
						<div class="col-lg-12">
							<button type="button" class="btn btn-default" data-dismiss="modal" style="width: 100%;">Close</button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$("#form_modal").modal({
			show:true,
		});

		oTable = $("#datatables").dataTable({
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

		oTable = $("#datatables1").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"iDisplayLength": 100,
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
	});
</script>