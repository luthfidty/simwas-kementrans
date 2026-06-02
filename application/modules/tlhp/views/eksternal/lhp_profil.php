<style type="text/css">
dl, ol, ul {
	padding: 0px 0px 0px 15px;
	margin-top: 0;
	margin-bottom: 0rem;
}
p {
	margin-top: 0;
	margin-bottom: 0rem !important;
}
</style>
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
					<ul class="nav nav-tabs" id="custom-content-below-tab" role="tablist">
						<li class="nav-item">
							<a class="nav-link active" id="custom-content-below-profil-tab" data-toggle="pill" href="#custom-content-below-profil" role="tab" aria-controls="custom-content-below-profil" aria-selected="true">Profil LHP</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" id="custom-content-below-rinci-tab" data-toggle="pill" href="#custom-content-below-rinci" role="tab" aria-controls="custom-content-below-rinci" aria-selected="false">Temuan & Rekomendasi</a>
						</li>
					</ul>
					<div class="tab-content" id="custom-content-below-tabContent">
						<div class="tab-pane fade show active" id="custom-content-below-profil" role="tabpanel" aria-labelledby="custom-content-below-profil-tab">
							<table class="table table-bordered table-sm fs14 ffRoboto">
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
						<div class="tab-pane fade" id="custom-content-below-rinci" role="tabpanel" aria-labelledby="custom-content-below-rinci-tab">
							<div style="overflow:auto;">
								<table class="table table-bordered table-sm fs14 ffRoboto" id="datatable-rinci" style="width:200%">
									<thead>
										<tr class="fw800" style="background: aliceblue;">
											<td align="center">No</td>
											<td align="center">Judul Temuan</td>
											<td align="center">Kondisi</td>
											<td align="center">Kriteria</td>
											<td align="center">Sebab</td>
											<td align="center">Akibat</td>
											<td align="center">Rekomendasi</td>
											<td align="center">Unit Kerja</td>
										</tr>
									</thead>
									<tbody>
										<?php
										$no = 1;
										foreach ($result as $row) 
										{
											$this->db->select("a.*, b.kode as satker", false);
											$this->db->from("z_audit_eksternal_satker a");
											$this->db->join("z_manajemen_auditee b","a.satker_id = b.id","LEFT");
											$this->db->where("a.temuan_id", $row->id);
											$this->db->where("a.deleted", 0);
											$this->db->order_by("b.kode");
											$satker = $this->db->get()->result();

											$this->db->select("a.*", false);
											$this->db->from("z_audit_eksternal_rekomendasi a");
											$this->db->join("z_audit_eksternal_satker_rekomendasi b", "a.id = b.rekomendasi_id", "LEFT");
											$this->db->join("z_audit_eksternal_temuan c", "a.eksternal_temuan_id = c.id", "LEFT");
											$this->db->where("a.eksternal_temuan_id", $row->id);
											$this->db->where("a.deleted", 0);
											$this->db->where("c.deleted", 0);
											$this->db->group_by("a.id");
											$rekomendasi = $this->db->get()->result();
											?>
											<tr>
												<td width="1%" align="center"><?=$no++?>.</td>
												<td><?=$row->judul?></td>
												<td width="20%"><?=$row->kondisi?></td>
												<td width="20%"><?=$row->kriteria?></td>
												<td width="20%"><?=$row->sebab?></td>
												<td width="20%"><?=$row->akibat?></td>
												<td width="20%">
													<?php
													if ($rekomendasi) 
													{
														foreach ($rekomendasi as $row_rekomendasi) 
														{
															?>
															<?=$row_rekomendasi->deskripsi?><br>
															<?php
														}
													}
													else
													{
														echo "-";
													}
													?>
												</td>
												<td>
													<?php
													if ($satker) 
													{
														$no_satker = 1;
														foreach ($satker as $row_satker) 
														{
															?>
															<?=$no_satker++?>. <?=$row_satker->satker?><br>
															<?php
														}
													}
													else
													{
														echo "-";
													}
													?>
												</td>
											</tr>
											<?php
										}
										?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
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
		});

		$("#datatable-rinci").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": false,
			"paging":   false,
			"ordering":   false,
			"info": false,
			"buttons": [
			'colvis',
			'copyHtml5',
			'csvHtml5',
			'excelHtml5',
			],
		});
	});
</script>