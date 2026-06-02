<style type="text/css">
.dt-buttons {
	width: 100%;
	margin-bottom: 10px;
}

.dt-buttons.btn-group {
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

.dataTables_length {
	float: right;
	margin-top: 4px;
	margin-left: 2%;
}

.dropdown-menu>.active>a,
.dropdown-menu>.active>a:focus,
.dropdown-menu>.active>a:hover {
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

.select2-container--default .select2-selection--multiple .select2-selection__choice {
	background-color: #3F51B5;
}

.middle-align {
	vertical-align: middle !important;
}

.top-align {
	vertical-align: top !important;
}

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
<?php
function custom_echo($x, $length)
{
	if (strlen($x) <= $length) {
		echo $x;
	} else {
		$y = substr($x, 0, $length) . '...';
		echo $y;
	}
}
?>

<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
<section class="content ffRoboto fs14">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card shadow-none border">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-filter"></i> Filter <?= $toolbar_title ?></h3>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-sm-2">
								<div class="form-group mb-0">
									<label>LHP</label>
									<?= form_dropdown('eksternal_id', $list_lhp, set_value('eksternal_id', isset($default['eksternal_id']) ? $default['eksternal_id'] : $eksternal_id), '', "id='eksternal_id' class='form-control form-control-sm select2' required style='width: 100%;'") ?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group mb-0">
									<label>Eselon I</label>
									<?= form_dropdown('eselon_id[]', $list_eselon, set_value('eselon_id', isset($default['eselon_id']) ? $default['eselon_id'] : $eselon_id), '', "id='eselon_id' class='form-control select2' multiple='multiple' data-placeholder='Pilih Semua' style='width: 100%;'") ?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group mb-0">
									<label>Pernyataan</label>
									<?= form_dropdown('pernyataan[]', $list_pernyataan, set_value('pernyataan', isset($default['pernyataan']) ? $default['pernyataan'] : $pernyataan), '', "id='pernyataan' class='form-control select2' multiple='multiple' data-placeholder='Pilih Semua' style='width: 100%;'") ?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group mb-0">
									<label>Telaah / Catatan BPK</label>
									<?= form_dropdown('catatan_bpk', $list_catatan_bpk, set_value('catatan_bpk', isset($default['catatan_bpk']) ? $default['catatan_bpk'] : $catatan_bpk), '', "id='catatan_bpk' class='form-control form-control-sm select2' required style='width: 100%;'") ?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label class="mb-1">
										<input type="checkbox" class="form-control form-control-sm cb-tanggal-tanggapan" style="width: 17px;height: 17px;cursor: pointer;display: -webkit-inline-box;" <?php if ($tanggal_tanggapan != 'ALL') { echo "checked"; } ?>>
										Periode Tanggapan
									</label>
									<div class="input-group date" id="tanggal_awal" data-target-input="nearest">
										<input type="text" name="tanggal_awal" value="<?=$tanggal_awal?>" class="form-control form-control-sm tanggal_tanggapan datetimepicker-input" data-target="#tanggal_awal" <?php if ($tanggal_tanggapan == 'ALL') { echo "readonly='readonly'"; } ?>/>
										<div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label class="mb-1">&nbsp;</label>
									<div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
										<input type="text" name="tanggal_akhir" value="<?=$tanggal_akhir?>" class="form-control form-control-sm tanggal_tanggapan datetimepicker-input" data-target="#tanggal_akhir" <?php if ($tanggal_tanggapan == 'ALL') { echo "readonly='readonly'"; } ?>/>
										<div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-12">
								<!-- <label>&nbsp;</label> -->
								<input type="hidden" name="tanggal_tanggapan" value="<?=$tanggal_tanggapan?>" id="tanggal_tanggapan">
								<button class="btn btn-sm btn-block btn-default" type="submit" value="cari" name="cari">Cari <i class="fa fa-search"></i></button>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<?php
if ($this->input->post("cari")) 
{
	?>
    <section class="content ffRoboto fs14">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12">
				    <div class="card shadow-none border">
						<div class="card-header">
							<h3 class="card-title fs16"><i class="fa fa-list-alt"></i> <?= $toolbar_title ?></h3>
							<div class="card-tools">
								<div class="btn-group">
									<!-- <button type="submit" name="cetak" value="cetak" class="btn btn-sm btn-default" style="width: 100%;">Export Excel <i class="ion-ios-printer-outline"></i></button> -->
								</div>
							</div>
						</div>
						<div class="card-body" style="overflow: auto;">
                            <table class="fw600 ffSystemUi">
                                <tr>
                                    <td class="top-align" width="20%">Judul Penugasan Tim BPK</td>
                                    <td class="top-align" align="center" width="1%">:</td>
                                    <td class="top-align"><?=$result[0]->judul_lhp?></td>
                                </tr>
                                <tr>
                                    <td class="top-align" width="20%">Dasar Penugasan</td>
                                    <td class="top-align" align="center" width="1%">:</td>
                                    <td class="top-align"><?=$result[0]->dasar_penugasan?></td>
                                </tr>
                                <tr>
                                    <td class="top-align" width="20%">Tahun Pemeriksaan</td>
                                    <td class="top-align" align="center" width="1%">:</td>
                                    <td class="top-align"><?=$result[0]->tahun_pemeriksaan?></td>
                                </tr>
                                <tr>
                                    <td class="top-align" width="20%">Instansi Pemeriksa</td>
                                    <td class="top-align" align="center" width="1%">:</td>
                                    <td class="top-align"><?=$result[0]->instansi_pemeriksaan?></td>
                                </tr>
                            </table>
							<table id="datatable" class="table table-bordered table-sm" style="width: 100%;">
								<thead class="fw400 ffSystemUi bg-gradient-light">
									<tr>
										<td rowspan="2" align="center" class="middle-align" width="1%">No</td>
										<td align="center" colspan="4">Konsep Temuan Hasil Pemeriksaan BPK RI</td>
										<td align="center" colspan="2">Tanggapan Satuan Kerja</td>
									</tr>
									<tr>
										<td align="center" width="10%">Judul Temuan</td>
										<td align="center" width="1%">Unit Kerja</td>
										<td align="center" width="25%">Detail Temuan</td>
										<td align="center" width="5%">Nilai Temuan</td>
										<td align="center" width="25%">Narasi Tanggapan</td>
										<td align="center" width="5%">Nilai</td>
									</tr>
								</thead>
								<tbody>
									<?php
									$no        = 1;
									$id_temuan = '';

									if(count($pernyataan) > 0) {
										$where_pernyataan = '(';
										for($i=0; $i<count($pernyataan); $i++) {
											if($i == count($pernyataan)-1) {
												$where_pernyataan .= "a.pernyataan = $pernyataan[$i] ";
											} else {
												$where_pernyataan .= "a.pernyataan = $pernyataan[$i] OR ";
											}
										}
										$where_pernyataan .= ')';
									}

									foreach ($result as $row) 
									{
                                        $this->db->select("sum(a.nilai) as nilai_tanggapan");
                                        $this->db->from("z_audit_eksternal_konsep_temuan_tanggapan a");
                                        $this->db->where("a.eksternal_konsep_temuan_id", $row->id_temuan);
                                        $this->db->where("a.eselon_id", $row->eselon_id);
										if ($catatan_bpk != 'ALL') {
											if ($catatan_bpk == 1) {
												$this->db->where("a.catatan_bpk !=", null);
											} else {
												$this->db->where("a.catatan_bpk", null);
											}
										}
										if (count($pernyataan) > 0) {
											$this->db->where($where_pernyataan);
										}
										if ($tanggal_tanggapan != 'ALL') {
											$this->db->where("a.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
										}
                                        $this->db->where("deleted", 0);
                                        $tanggapan_summary = $this->db->get()->row();

                                        $this->db->select("a.*, b.nama as satuan_kerja");
                                        $this->db->from("z_audit_eksternal_konsep_temuan_tanggapan a");
                                        $this->db->join("z_manajemen_auditee b", "a.satker_id = b.id", "LEFT");
                                        $this->db->where("a.eksternal_konsep_temuan_id", $row->id_temuan);
                                        $this->db->where("a.eselon_id", $row->eselon_id);
										if ($catatan_bpk != 'ALL') {
											if ($catatan_bpk == 1) {
												$this->db->where("a.catatan_bpk !=", null);
											} else {
												$this->db->where("a.catatan_bpk", null);
											}
										}
										if (count($pernyataan) > 0) {
											$this->db->where($where_pernyataan);
										}
										if ($tanggal_tanggapan != 'ALL') {
											$this->db->where("a.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
										}
                                        $this->db->where("a.deleted", 0);
                                        $this->db->order_by("a.satker_id");
                                        $tanggapan_result = $this->db->get()->result();

										if ($tanggapan_result) {
											?>
											<tr>
												<td align="center"><?php if ($id_temuan != $row->id_temuan) { echo $no++; } ?></td>
												<td>
													TP.<?=$row->nomor_temuan?><br>
													<?=$row->judul_temuan?>
												</td>
												<td align="center"><?=$row->unit_kerja?></td>
												<td>
													<b class="ffSystemUi">Kondisi</b><br>
													<?=$row->kondisi?>
													<b class="ffSystemUi">Sebab</b><br>
													<?=$row->sebab?>
													<b class="ffSystemUi">Akibat</b><br>
													<?=$row->akibat?>
												</td>
												<td align="right"><?=rupiah2($row->nilai_temuan)?></td>
												<td>
													<?php
													$no_tanggapan = 1;
													foreach ($tanggapan_result as $row_tanggapan) {
														$this->db->select("*", false);
														$this->db->from("z_audit_eksternal_konsep_lampiran");
														$this->db->where("kategori", "KONSEP TANGGAPAN");
														$this->db->where("kode", $row_tanggapan->id);
														$this->db->where("deleted", 0);
														$tanggapan_lampiran = $this->db->get()->result();
														?>
														<b class="ffSystemUi"><a href="<?php echo site_url();?>tlhp/eksternal/tanggapan_konsep_detail/<?=base64_encode($row_tanggapan->eksternal_konsep_id)?>/<?=base64_encode($row_tanggapan->eksternal_konsep_temuan_id)?>/<?=base64_encode($row_tanggapan->id)?>" target="_blank"><u class="fcblack"><?=$no_tanggapan++?>. <?=$row_tanggapan->satuan_kerja?></u></a></b><br>
														<b class="ffSystemUi">Uraian Tanggapan :</b><br>
														<?=$row_tanggapan->tanggapan?>
														<b class="ffSystemUi">Tanggal Tanggapan :</b> <?=tanggal2($row_tanggapan->tanggal)?><br>
														<b class="ffSystemUi">Nilai Tanggapan :</b> <?=rupiah2($row_tanggapan->nilai)?><br>
														<b class="ffSystemUi">Penanggungjawab :</b> <?=$row_tanggapan->penanggung_jawab?><br>
														<b class="ffSystemUi">Pernyataan :</b> 
														<?php 
														if ($row_tanggapan->pernyataan == 1) {
															echo '<span class="badge badge-success fs14">Sepakat <i class="ml-1 fa fa-thumbs-o-up"></i></span>';
														} else if ($row_tanggapan->pernyataan == 2) {
															echo '<span class="badge badge-warning fs14">Tidak Sepenuhnya Sepakat <i class="ml-1 fa fa-hand-stop-o"></i></span>';
														} else if ($row_tanggapan->pernyataan == 3) {
															echo '<span class="badge badge-danger fs14">Tidak Sepakat <i class="ml-1 fa fa-thumbs-o-down"></i></span>';
														} else {
															echo "<i>Belum Ada Pernyataan</i>";
														}
														?>
														<br>
														<b class="ffSystemUi">Lampiran Tanggapan :</b> 
														<?php
														if ($tanggapan_lampiran) {
															echo '<ul>';
															foreach ($tanggapan_lampiran as $row_lampiran)
															{
																?>
																<li><a href="<?= base_url() . 'uploads/lampiran/tlhp/' . $row_lampiran->file_pendukung ?>" target="_blank" title="<?= $row_lampiran->file_pendukung ?>"><?=$row_lampiran->file_pendukung?></a></li>
																<?php
															}
															echo '</ul>';
														} else {
															echo "<i>Belum Ada Lampiran</i><br>";
														}
														?>
														<b class="ffSystemUi">Telaah / Catatan BPK :</b> 
														<?php 
														if (trim($row_tanggapan->catatan_bpk) != '') { 
															?>
															<div class="alert alert-default alert-dismissible mb-0 bg-gray-light">
																<?= $row_tanggapan->catatan_bpk ?>
															</div>
															<?php
														} else { echo '-'; } ?>
														<br>
														<?php
													}
													?>
												</td>
												<td align="right"><?=rupiah2($tanggapan_summary->nilai_tanggapan)?></td>
											</tr>
											<?php
									    $id_temuan = $row->id_temuan;
										}
									}
									?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php
}
?>
<?php echo form_close() ?>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function() {
		$('.select2').select2();

		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});
		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});

		$("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"paging": false,
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": false,
			"aaSorting": [],
			"buttons": [
			'colvis',
			'copyHtml5',
			// 'csvHtml5',
			// 'excelHtml5',
			// 'print'
			],
		});

		$('body').on('change', '.cb-tanggal-tanggapan', function() {
			if (this.checked) {
				$("#tanggal_tanggapan").val("");
				$(".tanggal_tanggapan").removeAttr("readonly");
			} else {
				$("#tanggal_tanggapan").val("ALL");
				$(".tanggal_tanggapan").attr("readonly", "readonly");
			}
		});
	});
</script>