<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-info">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="col-lg-12">
					<table class="table table-striped table-sm">
						<tr>
							<th width="20%">No LHP</th>
							<td width="1%">:</td>
							<td><?=$detail->nomor?></td>
						</tr>
						<tr>
							<th>Judul LHP</th>
							<td>:</td>
							<td><?=$detail->judul?></td>
						</tr>
						<tr>
							<th>Tahun Anggaran</th>
							<td>:</td>
							<td>
								<?php
								if ($detail->tahun_anggaran_awal != $detail->tahun_anggaran_akhir) 
								{
									echo $detail->tahun_anggaran_awal.' s/d '.$detail->tahun_anggaran_akhir;
								}
								else
								{
									echo $detail->tahun_anggaran_awal;
								}
								?>
							</td>
						</tr>
						<tr>
							<th>Tahun Audit</th>
							<td>:</td>
							<td><?=$detail->tahun_audit?></td>
						</tr>
						<?php
						if (trim($detail->instansi_penerbit != '')) 
						{
							?>
							<tr>
								<th>Instansi Penerbit</th>
								<td>:</td>
								<td><?=$detail->instansi_penerbit?></td>
							</tr>
							<?php
						}
						?>
						<?php
						if (trim($detail->jenis_pemeriksaan_nama != '')) 
						{
							?>
							<tr>
								<th>Jenis Pemeriksaan</th>
								<td>:</td>
								<td><?=$detail->jenis_pemeriksaan_nama?></td>
							</tr>
							<?php
						}
						?>
						<?php
						if (trim($detail->dasar_pemeriksaan != '')) 
						{
							?>
							<tr>
								<th>Dasar Pemeriksaan</th>
								<td>:</td>
								<td><?=$detail->dasar_pemeriksaan?></td>
							</tr>
							<?php
						}
						?>
						<?php
						if (trim($detail->tujuan_pemeriksaan != '')) 
						{
							?>
							<tr>
								<th>Tujuan Pemeriksaan</th>
								<td>:</td>
								<td><?=$detail->tujuan_pemeriksaan?></td>
							</tr>
							<?php
						}
						?>
						<?php
						if (trim($detail->ruang_lingkup != '')) 
						{
							?>
							<tr>
								<th>Ruang Lingkup</th>
								<td>:</td>
								<td><?=$detail->ruang_lingkup?></td>
							</tr>
							<?php
						}
						?>
						<?php
						if (trim($detail->lampiran_pelaksana != '0')) 
						{
							?>
							<tr>
								<th>Tim Pelaksana Penugasan</th>
								<td>:</td>
								<td><a href="<?=base_url().'uploads/lampiran/tlhp/'.$detail->lampiran_pelaksana?>" target="_blank"><?=$detail->lampiran_pelaksana?></a></td>
							</tr>
							<?php
						}
						?>
						<?php
						if (trim($detail->lampiran != '0')) 
						{
							?>
							<tr>
								<th>File LHP</th>
								<td>:</td>
								<td><a href="<?=base_url().'uploads/lampiran/tlhp/'.$detail->lampiran?>" target="_blank"><?=$detail->lampiran?></a></td>
							</tr>
							<?php
						}
						?>
					</table>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<div class="col-lg-12">
					<button type="button" class="btn btn-default" data-dismiss="modal" style="width: 100%;">Close <i class="fa fa-times"></i></button>
				</div>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$("#form_modal").modal({
			show:true,
			backdrop:'static'
		});
	});
</script>