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
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header bg-navy">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="form-group row">
					<div class="col-lg-12 col-sm-12">
						<div class="form-group row">
							<div class="col-sm-12">
								<table class="table table-sm table-bordered">
									<tr>
										<td rowspan="4" width="20%">
											<center>
												<?php
												if ($auditor->foto != '') 
												{
													$url_foto = $auditor->foto;
												}
												else
												{
													$url_foto = base_url()."/assets/simwas-assets/dist/img/user2-160x160.jpg";
												}
												?>
												<img src="<?=$url_foto?>" class="img-circle" alt="User Image" style="width: 100px;height: 100px;">
											</center>
										</td>
									</tr>
									<tr>
										<th width="15%">NIP</th>
										<td width="1%">:</td>
										<td><?=$auditor->nip?></td>
									</tr>
									<tr>
										<th width="15%">Nama</th>
										<td width="1%">:</td>
										<td><?=$auditor->nama?></td>
									</tr>
									<tr>
										<th width="15%">Jabatan</th>
										<td width="1%">:</td>
										<td><?=$auditor->jabatan?></td>
									</tr>
								</table>
							</div>
							<div class="col-sm-12">
								<div class="alert alert-warning alert-dismissible">
									<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
									<h5><i class="icon fas fa-info"></i> Info!</h5>
									Pelaksana atas nama <b><?=$auditor->nama?></b> telah melaksanakan penugasan lain di tanggal yang sama. Silahkan periksa kembali apakah benar yang bersangkutan sedang melaksanakan penugasan di tanggal yang dipilih. Terimakasih.
								</div>
							</div>
							<div class="col-sm-12">
								<center style="background: #001f3f;padding: 5px;color: white;border-radius: 10px;"><h5 style="margin: 0px;font-weight: 700;">Pelaksanaan Penugasan</h5></center>
							</div>
							<div class="col-sm-12" style="max-height: 350px;overflow: auto;">
								<br>
								<table class="table table-sm table-bordered">
									<thead>
										<tr>
											<th>No</th>
											<th>Tugas</th>
											<th>Pelaksana Penugasan</th>
										</tr>
									</thead>
									<tbody>
										<?php
										$no_tugas = 1;
										foreach ($results as $rows) 
										{
											$this->db->select("a.*, b.nama as proposed, c.nama as approved");
											$this->db->from("z_audit_internal_surat_tugas a");
											$this->db->join("z_manajemen_auditor b","a.propose_by = b.users_id","LEFT");
											$this->db->join("z_manajemen_auditor c","a.approve_by = c.users_id","LEFT");
											$this->db->where("a.internal_id",$rows->id);
											$surat_tugas = $this->db->get()->row();
											?>
											<tr>
												<td width="1%" align="center"><?=$no_tugas++?>.</td>
												<td width="50%">
													<b>ST : </b> 
													<?php
													if ($surat_tugas) 
													{
														if ($surat_tugas->status == 1) 
														{
															echo "<b style='color:green;cursor:pointer;' id='modal-st-".$row->id."'>".$surat_tugas->nomor."</b>";
														}
														else if ($surat_tugas->status == 3) 
														{
															echo 'Telah Dikembalikan';
														}
														else if ($surat_tugas->status == 4) 
														{
															echo $surat_tugas->nomor.'<br><b style="color:red;"><i class="fa fa-unlock"></i> (Unlocked)</b>';
														}
														else
														{
															echo "<b style='color:green;cursor:pointer;' id='modal-st-".$row->id."'>".$surat_tugas->nomor."</b>";
														}
													}
													else
													{
														echo "<span class='badge badge-default'>Penomoran ST Belum dibuat</span>";
													}
													?>
													<br>
													<?=$rows->tugas?>
												</td>
												<td>
													<span class="badge badge-secondary" style="font-weight: 500;font-size: small;"><i class="fas fa-tags"></i> <?=$rows->tipe_pengawasan?></span>
													<br>
													<i class="ion-clipboard"></i> <?=$rows->sub_tipe_pengawasan?>
													<br>
													<i class="ion-radio-waves" style="color: green;"></i> <?=$rows->pelaksana?>
													<br>
													<?php
													if ($rows->start_date == $rows->end_date) 
													{
														?>
														<i class="ion-android-calendar"></i> <?=tanggal($rows->start_date)?>
														<?php
													}
													else
													{
														?>
														<i class="ion-android-calendar"></i> <?=tanggal($rows->start_date)?> s/d <?=tanggal($rows->end_date)?>
														<?php
													}
													?>
													<br>
													<i class="ion-android-pin" style="color: orange"></i> <?=$rows->provinsi.', '.$rows->lokasi?>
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
				<button type="button" class="btn btn-default" data-dismiss="modal" style="width: 100%">Close</button>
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