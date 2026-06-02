<style type="text/css">
.close-item {
	width: 18px;
	height: 18px;
	cursor: pointer;
	margin-top: 4px;
}
</style>
<div class="card-header" style="padding: 10px 20px 10px 10px;color: #001f3f;">
	<h3 class="card-title fw200"><?=$toolbar_title?></h3>
	<div class="card-tools">
		<span class="close_sidebar" title="Close" style="cursor: pointer;">&#x2715;</span>
	</div>
</div>
<div class="card-body" style="padding: 0px 7px;">
	<div class="row">
		<?php
		if ($result) 
		{
			?>
			<div class="col-sm-12 mb-5">
				<table id="dt-temuan" class="table table-bordered table-sm fs14">
					<thead>
						<tr style="background: aliceblue;">
							<th width="1%" class="middle-align">No</th>
							<th class="middle-align">Judul Temuan</th>
							<th class="middle-align">Nilai Temuan</th>
							<th class="middle-align">Unit Kerja</th>
							<!-- <th>Status Temuan</th> -->
							<th class="middle-align">Jumlah Rekomendasi</th>
							<th class="middle-align">Nilai Rekomendasi</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$no                   = 1;
						$t_nilai_temuan       = 0;
						$t_nilai_rekomendasi  = 0;
						$t_jumlah_rekomendasi = 0;

						$judul_lhp = '';
						foreach ($result as $row) 
						{
							$this->db->select("a.*, b.kode as satker", false);
							$this->db->from("z_audit_eksternal_satker a");
							$this->db->join("z_manajemen_auditee b","a.satker_id = b.id","LEFT");
							$this->db->where("a.temuan_id", $row->id);
							$this->db->where("a.deleted", 0);
							$this->db->order_by("b.kode");
							$satker = $this->db->get()->result();

							$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi, SUM(a.nilai) as nilai_rekomendasi", false);
							$this->db->from("z_audit_eksternal_satker_rekomendasi a");
							$this->db->join("z_audit_eksternal b", "a.eksternal_id = b.id AND b.deleted = 0");
							$this->db->join("z_audit_eksternal_temuan c", "a.eksternal_temuan_id = c.id AND c.deleted = 0");
							$this->db->join("z_audit_eksternal_rekomendasi d", "a.rekomendasi_id = d.id AND d.deleted = 0");
							$this->db->where("a.deleted", 0);
							$this->db->where("c.eksternal_id", $row->eksternal_id);
							$this->db->where("c.id", $row->id);
							$rekomendasi = $this->db->get()->row();

							$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi", false);
							$this->db->from("z_audit_eksternal_rekomendasi a");
							$this->db->join("z_audit_eksternal b", "a.eksternal_id = b.id AND b.deleted = 0");
							$this->db->join("z_audit_eksternal_temuan c", "a.eksternal_temuan_id = c.id AND c.deleted = 0");
							$this->db->where("a.deleted", 0);
							$this->db->where("c.eksternal_id", $row->eksternal_id);
							$this->db->where("c.id", $row->id);
							$rekomendasi_kementerian = $this->db->get()->row();

							if ($tingkat == 1) 
							{
								$jumlah_rekomendasi = $rekomendasi_kementerian->jumlah_rekomendasi * 1;
							}
							else
							{
								$jumlah_rekomendasi = $rekomendasi->jumlah_rekomendasi * 1;
							}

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

							$t_nilai_temuan       += $row->nilai * 1;
							$t_nilai_rekomendasi  += $rekomendasi->nilai_rekomendasi * 1;
							$t_jumlah_rekomendasi += $jumlah_rekomendasi;
							?>
							<?php
							if ($judul_lhp != $row->judul_lhp) 
							{
								?>
								<tr style="background: aliceblue;">
									<td colspan="6"><b class="fcred"><i class="fa fa-dot-circle-o mr-1"></i> <?=$row->judul_lhp?></b></td>
									<td style="display: none;">&nbsp;</td>
									<td style="display: none;">&nbsp;</td>
									<td style="display: none;">&nbsp;</td>
									<td style="display: none;">&nbsp;</td>
									<td style="display: none;">&nbsp;</td>
								</tr>
								<?php
							}
							?>
							<tr>
								<td align="center"><?=$no++?>.</td>
								<td>
									<?=$row->judul?>
								</td>
								<td align="right"><?=rupiah($row->nilai)?></td>
								<td width="10%" class="ffRoboto">
									<?php
									if ($satker) 
									{
										foreach ($satker as $row_satker) 
										{
											?>
											<?=$row_satker->satker?><br>
											<?php
										}
									}
									else
									{
										echo "-";
									}
									?>
								</td>
								<!-- <td align="center" style="background: <?=$background?>;color: white;font-weight: 800;">
									<?=$status?>
								</td> -->
								<td align="center">
									<b><?=rupiah($jumlah_rekomendasi)?></b> 
								</td>
								<td align="right">
									<?=rupiah($rekomendasi->nilai_rekomendasi)?>
								</td>
							</tr>
							<?php
							$judul_lhp = $row->judul_lhp;
						}
						?>
					</tbody>
					<tfoot style="background: aliceblue;color: #0d8131;">
						<tr class="fw800">
							<td align="center" colspan="2">Total</td>
							<td align="right"><?=rupiah($t_nilai_temuan)?></td>
							<td>&nbsp;</td>
							<td align="center"><?=rupiah($t_jumlah_rekomendasi)?></td>
							<td align="right"><?=rupiah($t_nilai_rekomendasi)?></td>
						</tr>
					</tfoot>
				</table>
			</div>
			<?php
		}
		else
		{
			?>
			<div class="col-sm-12">
				<h6 class="ffRoboto fs14" style="margin: 5px;">No data items available</h6>
			</div>
			<?php
		}
		?>
	</div>
</div>
<script type="text/javascript">

	document.onkeydown = function(evt) {
		evt = evt || window.event;
		if (evt.keyCode == 27) {
			$(".sidebar_tlhp").toggleClass('is-shift-sidebar-tlhp');
		}
	};
	
	$(document).ready(function(){
		$('.close_sidebar').bind('click', function(e) {
			e.preventDefault();
			$(".sidebar_tlhp").toggleClass('is-shift-sidebar-tlhp');
		});

		$("#dt-temuan").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": false,
			"paging":   false,
			"ordering":   false,
			"info": false,
			"scrollY": 450,
			"scrollX": true,
			"buttons": [
			'colvis',
			],
		});
	});
</script>