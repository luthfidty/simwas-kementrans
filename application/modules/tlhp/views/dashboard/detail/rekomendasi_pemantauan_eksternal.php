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
<div class="modal fade" id="form_modal">
	<div class="modal-dialog fs14 ffRoboto modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-info">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="form-group row">
					<div class="col-lg-12 col-sm-12" style="overflow: auto;">
						<table id="datatable-pemantauan" class="table table-bordered table-striped table-sm" style="font-size: 14px;">
							<thead>
								<tr class="tb-header-bg">
									<td align="center" width="1%">No</td>
									<td>Tahun</td>
									<td>Satuan Kerja</td>
									<td>Judul Temuan</td>
									<td>Rekomendasi Satker</td>
									<td>Nilai Rekomendasi</td>
									<td>Status Rekomendasi Oleh ITJEN</td>
									<td>Status Rekomendasi Oleh BPK</td>
									<td>Jumlah Tindak Lanjut</td>
								</tr>
							</thead>
							<tbody>
								<?php
								$no = 1;
								$t_nilai_rekomendasi = 0;
								foreach ($result as $row)
								{
									$this->db->select("COUNT(id) as jumlah_tindak_lanjut", false);
									$this->db->from("z_audit_eksternal_tindak_lanjut");
									$this->db->where("rekomendasi_satker_id", $row->id);
									$this->db->where("deleted", 0);
									$tindaklanjut = $this->db->get()->row();

									$t_nilai_rekomendasi += $row->nilai * 1;
									if($row->status == 1){
										$status = "On Progress";
										$background = "#efb300";
									}else if($row->status == 2){
										$status = "Belum Sesuai";
										$background = "#dc3545";
									}else if($row->status == 3){
										$status = "Tidak Dapat Ditindak Lanjuti";
										$background = "#17a2b8";
									}else if($row->status == 4){
										$status = "Sudah Sesuai";
										$background = "#28a745";
									}else{
										$status = "Belum Ditindaklanjuti";
										$background = "#808080";
									}

									if($row->status_bpk == 1){
										$status_bpk = "On Progress";
										$background_bpk = "#efb300";
									}else if($row->status_bpk == 2){
										$status_bpk = "Belum Sesuai";
										$background_bpk = "#dc3545";
									}else if($row->status_bpk == 3){
										$status_bpk = "Tidak Dapat Ditindak Lanjuti";
										$background_bpk = "#17a2b8";
									}else if($row->status_bpk == 4){
										$status_bpk = "Sudah Sesuai";
										$background_bpk = "#28a745";
									}else{
										$status_bpk = "Belum Ditindaklanjuti";
										$background_bpk = "#808080";
									}
									?>
									<tr>
										<td align="center"><?=$no++?>.</td>
										<td>
											<?=$row->tahun_audit?>
											<br>
											<br>
											<?=$row->judul_lhp?>
										</td>
										<td>
											<b><?=$row->eselon?></b>
											<br>
											<br>
											<?=$row->satker?>
										</td>
										<td><?=$row->nomor_lhp?> <?=$row->nomor_laporan?> <?=$row->judul_temuan?></td>
										<td><?=$row->rekomendasi_deskripsi?></td>
										<td align="right"><?=rupiah($row->nilai)?></td>
										<td align="center" style="background: <?=$background?>;color: white;font-weight: 800;">
											<?=$status?>
										</td>
										<td align="center" style="background: <?=$background_bpk?>;color: white;font-weight: 800;">
											<?=$status_bpk?>
										</td>
										<td align="center">
											<b><?=rupiah($tindaklanjut->jumlah_tindak_lanjut)?></b>
											<br><a class="btn bg-gradient-warning btn-xs action-detail-tindaklanjut-<?=$row->id?>" title="View Tindak Lanjut Satker"><i class="fa fa-search"></i></a>
										</td>
									</tr>
									<script type="text/javascript">
										$(document).ready(function () {
											$('.action-detail-tindaklanjut-<?=$row->id?>').bind('click', function(e) {
												e.preventDefault();
												window.open("<?php echo site_url();?>tlhp/eksternal/tindaklanjut/<?=base64_encode($row->id)?>", "_blank").focus();
											});
										});
									</script>
									<?php
								}
								?>
							</tbody>
							<tfoot>
								<tr style="font-weight: 800;background-image: -webkit-linear-gradient(top,#ffffff,#e0e0e0);">
									<td colspan="5" align="center">Total Nilai Rekomendasi</td>
									<td align="right"><?=rupiah($t_nilai_rekomendasi)?></td>
									<td colspan="3">&nbsp;</td>
								</tr>
							</tfoot>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#form_modal').modal('show');

		oTable = $("#datatable-pemantauan").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": false,
			"pageLength" : 100,
			"buttons": [
			'colvis',
			],
		});
	});
</script>
