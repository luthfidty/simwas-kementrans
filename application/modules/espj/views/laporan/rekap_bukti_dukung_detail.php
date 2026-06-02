<?php
function tanggal_indo($tanggal, $cetak_hari = false){
	$hari = array ( 1 =>    'Senin',
		'Selasa',
		'Rabu',
		'Kamis',
		'Jumat',
		'Sabtu',
		'Minggu'
	);

	$bulan = array (1 =>   'Januari',
		'Februari',
		'Maret',
		'April',
		'Mei',
		'Juni',
		'Juli',
		'Agustus',
		'September',
		'Oktober',
		'November',
		'Desember'
	);
	$split    = explode('-', $tanggal);
	$tgl_indo = $split[2] . ' ' . $bulan[ (int)$split[1] ] . ' ' . $split[0];

	if ($cetak_hari) {
		$num = date('N', strtotime($tanggal));
		return $hari[$num] . ', ' . $tgl_indo;
	}
	return $tgl_indo;
}
?>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fs16 ffRoboto width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
			</div>
			<div class="modal-body pb-0 fs14 ffRoboto" style="overflow: auto;">
				<?php
				if ($kategori == 'SURAT PENUGASAN') {
					if ($result->file_pendukung == '' || $result->file_pendukung == '0')
					{
						?>
						<h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2">Tidak ada lampiran</h6>
						<?php
					}
					else
					{
						?>
						<ul class="products-list mb-3 ul-attachment">
							<li class="item item-attachment">
								<div class="product-img item-attachment-label"><i class="fa fa-file-text-o"></i></div>
								<div class="product-info item-attachment-info" id="product-info">
									<a href="<?=base_url().'uploads/lampiran/'.$result->file_pendukung?>" target="_blank" class="product-title"><?=$result->file_pendukung?></a> <?php if (trim($result->keterangan) != '') { echo '<span>('.$result->keterangan.')</span>'; } ?>
									<br>
									<span class="item-attachment-time">
										Added <?=date('M d', strtotime($result->modified_on))?> at <?=date('H:i A', strtotime($result->modified_on))?>
									</span>
								</div>
							</li>
						</ul>
						<?php
					}
				} else if ($kategori == 'VISUM') {
					if ($result) {
						echo '<ul class="products-list mb-3 ul-attachment">';
						foreach ($result as $row) {
							?>
							<li class="item item-attachment">
								<div class="product-img item-attachment-label"><i class="fa fa-file-text-o"></i></div>
								<div class="product-info item-attachment-info" id="product-info">
									<a href="<?=base_url().'uploads/lampiran/espj/'.$row->file_pendukung?>" target="_blank" class="product-title"><?=$row->file_pendukung?></a> <?php if (trim($row->keterangan) != '') { echo '<span>('.$row->keterangan.')</span>'; } ?>
									<br>
									<span class="item-attachment-time">
										Added <?=date('M d', strtotime($row->created_on))?> at <?=date('H:i A', strtotime($row->created_on))?>
									</span>
								</div>
							</li>
							<?php
						}
						echo '</ul>';
					} else {
						?>
						<h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2">Tidak ada lampiran</h6>
						<?php
					}
				} else if ($kategori == 'SUSUNAN ACARA') {
					if ($result) {
						foreach ($result as $row_room) {
							$this->db->select("*", false);
							$this->db->from("z_audit_internal_schedule_detail");
							$this->db->where("internal_id", $internal_id);
							$this->db->where("internal_schedule_room_id", $row_room->id);
							$this->db->where("deleted", 0);
							$this->db->order_by("tanggal");
							$this->db->order_by("waktu");
							$schedule = $this->db->get()->result();

							$this->db->select("*", false);
							$this->db->from("z_audit_internal_schedule_detail");
							$this->db->where("internal_id", $internal_id);
							$this->db->where("internal_schedule_room_id", $row_room->id);
							$this->db->where("deleted", 0);
							$this->db->group_by("tanggal");
							$schedule2 = $this->db->get()->result();
							if ($schedule)
							{
								?>
								<?php
								if ($row_room->nama != '')
								{
									?>
									<center>Jadwal Acara <?=$row_room->nama?></center>
									<?php
								}
								else
								{
									?>
									<center>Jadwal Acara</center>
									<?php
								}
								?>
								<center><?=$row_room->pembahasan?></center>
								<br />
								<table border="1" cellspacing="0" cellpadding="0">
									<tbody>
										<tr>
											<td align="center" style="padding: 2px;">No</td>
											<td align="center" style="padding: 2px;">Waktu</td>
											<td align="center" style="padding: 2px;">Acara</td>
											<td align="center" style="padding: 2px;">Pembicara</td>
										</tr>
										<?php
										$no=0;
										$schedule_date = '';
										foreach ($schedule as $row_schedule)
										{
											$no++;
											if (COUNT($schedule2) > 1)
											{
												if ($schedule_date != $row_schedule->tanggal)
												{
													?>
													<tr>
														<td style="padding: 2px;" align="center" colspan="4"><?=tanggal_indo(date('Y-m-d', strtotime($row_schedule->tanggal)), true);?></td>
													</tr>
													<?php
												}
											}
											?>
											<tr>
												<td style="padding: 2px;" align="center"><?=$no?></td>
												<td style="padding: 2px;" align="center" width="20%"><?=$row_schedule->waktu?></td>
												<td style="padding: 2px;" align="center" width="40%"><?=$row_schedule->acara?></td>
												<td style="padding: 2px;" align="center" width="35%">
													<?php
													if ($row_schedule->pembicara != '')
													{
														echo $row_schedule->pembicara;
													}
													else
													{
														echo "Peserta";
													}
													?>
												</td>
											</tr>
											<?php
											$schedule_date = $row_schedule->tanggal;
										}
										?>
									</tbody>
								</table>
								<br />
								<?php
							}
						}
					} else {
						?>
						<h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2">Tidak ada susunan acara</h6>
						<?php
					}
				} else {
					if ($result) {
						echo '<ul class="products-list mb-3 ul-attachment">';
						foreach ($result as $row) {
							?>
							<li class="item item-attachment">
								<div class="product-img item-attachment-label"><i class="fa fa-file-text-o"></i></div>
								<div class="product-info item-attachment-info" id="product-info">
									<a href="<?=base_url().'uploads/lampiran/'.$row->file_pendukung?>" target="_blank" class="product-title"><?=$row->file_pendukung?></a> <?php if (trim($row->keterangan) != '') { echo '<span>('.$row->keterangan.')</span>'; } ?>
									<br>
									<span class="item-attachment-time">
										Added <?=date('M d', strtotime($row->created_on))?> at <?=date('H:i A', strtotime($row->created_on))?>
									</span>
								</div>
							</li>
							<?php
						}
						echo '</ul>';
					} else {
						?>
						<h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2">Tidak ada lampiran</h6>
						<?php
					}
				}
				?>
			</div>
			<div class="modal-footer p-2 justify-content-between">
				<div class="col-lg-12">
					<button type="button" class="btn btn-sm btn-default btn-block" data-dismiss="modal">&#10005; Close</button>
				</div>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
	$(document).ready(function(){
		$("#form_modal").modal({
			show:true
		});
	});
</script>
