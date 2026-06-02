<table class="table table-striped table-sm" id="datatable-pkpt" style="font-size: 14px;">
	<thead>
		<tr class="tb-header-bg">
			<th>No</th>
			<th>Bidang</th>
			<th>Indikator PK</th>
			<th>Risiko Kejadian</th>
			<th>Rincian Output</th>
			<th>Detail RO</th>
			<th>Sub Detail RO</th>
			<th>Rincian Tahapan</th>
			<th>Anggaran</th>
			<th>Status</th>
			<th>Aksi</th>
		</tr>
	</thead>
	<tbody>
		<?php
		$no = 1;
		$t_anggaran = 0;
		foreach ($result_pkpt as $row) 
		{
			$t_anggaran += $row->anggaran_nominal * 1;

			$this->db->select("*", false);
			$this->db->from("z_audit_internal_plan");
			$this->db->where("deleted", 0);
			$this->db->where("revisi", 1);
			$this->db->where("kode", $row->kode);
			$revisi = $this->db->get()->result();
			?>
			<tr>
				<td width="1%" align="center"><?=$no++?>.</td>
				<td><?=$row->bidang?></td>
				<td><?=$row->indikator_pk?></td>
				<td><?=$row->risiko_kejadian?></td>
				<td><?=$row->rincian_output?></td>
				<td><?=$row->detail_ro?></td>
				<td><?=$row->sub_detail_ro?></td>
				<td><?=$row->rincian_tahapan?></td>
				<td align="right"><?=rupiah($row->anggaran_nominal)?></td>
				<td align="center">
					<?php
					if ($row->status == 2 && $row->realisasi == 1) 
					{
						echo "<span class='badge badge-primary'>Telah Terealisasi</span>";
					}
					else
					{
						if ($row->status == 0) 
						{
							echo "<span class='badge badge-secondary'>Belum Diajukan</span>";
						}
						else if ($row->status == 1) 
						{
							echo "<span class='badge badge-warning'>Sedang Diajukan</span>";
						}
						else if ($row->status == 2) 
						{
							echo "<span class='badge badge-success'>Telah Disetujui</span>";
						}
						else if ($row->status == 3) 
						{
							echo "<span class='badge badge-success'>Telah Ditolak</span>";
						}
					}
					?>
					<?php
					if ($revisi) 
					{
						?>
						<br>
						<br>
						<b style="color: red;font-style: italic;"><i class="ion-refresh"></i> <?=COUNT($revisi)?> × Revisi</b>
						<?php
					}
					?>
				</td>
				<td align="center" width="8%">
					<?php
					if ($row->status == 0 || $row->status == 3) 
					{
						?>
						<button type="button" class="btn btn-sm bg-gradient-navy action-ubah-<?=$row->id?>" title="Ubah Usulan"><i class="fa fa-pencil-alt"></i></button>
						<?php
					}
					else
					{
						?>
						<a href="<?php echo site_url();?>audit/transaksi/perencanaan_add/<?=base64_encode($row->pelaksana_id)?>/<?=base64_encode($row->tahun)?>/<?=base64_encode($row->kategori)?>/<?=base64_encode($row->id)?>" target="_blank" class="btn btn-sm bg-gradient-navy" title="Ubah Usulan"><i class="fas fa-pencil-alt"></i></a>
						<?php
					}
					?>
					<button type="button" class="btn btn-sm btn-warning action-detail-<?=$row->id?>" title="Detail Usulan"><i class="ion-android-search"></i></button>
					<button type="button" class="btn btn-sm btn-danger action-hapus-<?=$row->id?>" title="Hapus Usulan"><i class="ion-ios-trash"></i></button>
					<?php
					if ($this->auth->role_id() == 1 || $this->auth->role_id() == 3) 
					{
						?>
						<!-- <button type="button" class="btn btn-sm btn-danger action-hapus-<?=$row->id?>" title="Hapus Usulan"><i class="ion-ios-trash"></i></button> -->
						<?php
					}
					?>
				</td>
			</tr>
			<script type="text/javascript">
				$(document).ready(function () {
					$('.action-ubah-<?=$row->id?>').bind('click', function(e) {
						e.preventDefault();
						window.location.replace("<?php echo site_url();?>audit/transaksi/perencanaan_add/<?=base64_encode($row->pelaksana_id)?>/<?=base64_encode($row->tahun)?>/<?=base64_encode($row->kategori)?>/<?=base64_encode($row->id)?>");
					});	
					$('.action-detail-<?=$row->id?>').bind('click', function(e) {
						$.ajax({
							url: '<?php echo site_url();?>audit/approval/perencanaan_detail_usulan/<?=base64_encode($row->kode)?>',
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
					$('.action-hapus-<?=$row->id?>').bind('click', function(e) {
						var setuju = confirm('Apakah anda yakin akan menghapus usulan ini?');
						if(setuju==true)
						{
							window.location.replace("<?php echo site_url();?>audit/transaksi/perencanaan_delete/<?=base64_encode($row->pelaksana_id)?>/<?=base64_encode($row->tahun)?>/<?=base64_encode($row->id)?>");
						}
					});	
				});
			</script>
			<?php
		}
		?>
	</tbody>
	<tfoot>
		<tr class="tb-header-bg">
			<td colspan="8" align="center">Total Rencana Anggaran</td>
			<td align="right"><?=rupiah($t_anggaran)?></td>
			<td colspan="2">&nbsp;</td>
		</tr>
	</tfoot>
</table>