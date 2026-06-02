<div class="modal fade" id="form_modal">
	<div class="modal-dialog">
		<div class="modal-content ffRoboto">
			<div class="modal-header modal-header-fix">
				<h5 class="modal-title fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body fs14" style="margin-top: 55px;">
				<table class="table table-bordered table-sm" id="datatable">
					<thead>
						<tr class="tb-header-bg">
							<td class="align-middle" align="center">No</td>
							<td class="align-middle" align="center">Satuan Kerja</td>
							<td class="align-middle" align="center">Tim Kerja</td>
							<td class="align-middle" align="center">Tipe Penugasan</td>
							<td class="align-middle" align="center">Sub Tipe Penugasan</td>
							<td class="align-middle" align="center">Rincian Tahapan</td>
							<td class="align-middle" align="center">Rencana Mulai Penugasan</td>
							<td class="align-middle" align="center">Tanggal Penugasan</td>
							<td class="align-middle" align="center">Judul Penugasan</td>
							<td class="align-middle" align="center">File Laporan</td>
							<td class="align-middle" align="center" width="1%">Aksi</td>
						</tr>
					</thead>
					<tbody>
						<?php
						$no = 1;
						foreach ($result as $row) 
						{
							$this->db->select("*");
							$this->db->from("z_audit_internal_lampiran");
							$this->db->where("internal_id",$row->id);
							$this->db->where("kategori","LAPORAN PENUGASAN");
							$this->db->where("deleted",0);
							$this->db->group_by("internal_id");
							$dokumen_laporan = $this->db->get()->result();
							if ($dokumen_laporan) {
								$laporan = "<span class='text-success fw800' style='font-family: system-ui;'><i class='ion-clipboard mr-1'></i> ".COUNT($dokumen_laporan)." Dokumen Laporan</span>";
							} else {
								if (strtotime($row->end_date) >= strtotime(date('Y-m-d'))) {
									$laporan = "<span class='text-warning fw800' style='font-family: system-ui;'><i class='ion-clipboard mr-1'></i> Laporan Dalam Proses</span>";
								} else {
									$laporan = "<span class='text-danger fw800' style='font-family: system-ui;'><i class='ion-clipboard mr-1'></i> Laporan Belum Tersedia</span>";
								}
							}
							?>
							<tr>
								<td align="center"><?=$no++?>.</td>
								<td><?=$row->satuan_kerja?></td>
								<td><?=$row->tim_kerja?></td>
								<td><?=$row->tipe_penugasan?></td>
								<td><?=$row->sub_tipe_penugasan?></td>
								<td><?=$row->rincian_tahapan?></td>
								<td><?php if ($row->start_date_plan == $row->end_date_plan) { echo tanggal2($row->start_date_plan); } else { echo tanggal2($row->start_date_plan).' - '.tanggal2($row->end_date_plan); } ?></td>
								<td><?php if ($row->start_date == $row->end_date) { echo tanggal2($row->start_date); } else { echo tanggal2($row->start_date).' - '.tanggal2($row->end_date); } ?></td>
								<td><?=$row->judul?></td>
								<td align="center"><?=$laporan?></td>
								<td align="center">
									<a href="<?=site_url()?>audit/manajemen/surat_tugas/?internal_id=<?=$row->id?>" class="btn btn-sm btn-warning" target="_blank"><i class="fa fa-search"></i></a>
								</td>
							</tr>
							<?php
						}
						?>
					</tbody>
				</table>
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

		$("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": false,
			"ordering": false,
			"paging": false,
			"buttons": [
				'colvis',
				// 'copyHtml5',
				// 'csvHtml5',
				// 'excelHtml5',
				// 'pdfHtml5',
				// 'print'
					],
		});
	});
</script>