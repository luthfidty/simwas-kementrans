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
	.dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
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
	.table>tbody>tr.active>td, .table>tbody>tr.active>th, .table>tbody>tr>td.active, .table>tbody>tr>th.active, .table>tfoot>tr.active>td, .table>tfoot>tr.active>th, .table>tfoot>tr>td.active, .table>tfoot>tr>th.active, .table>thead>tr.active>td, .table>thead>tr.active>th, .table>thead>tr>td.active, .table>thead>tr>th.active {
		background-color: #00152c;
		color: white;
	}
	.select2-selection--single {
		height: 100% !important;
	}
	.select2-selection__rendered{
		word-wrap: break-word !important;
		text-overflow: inherit !important;
		white-space: normal !important;
	}
	.hiddenRow {
		padding: 0 0px !important;
		background-color: white;
		font-size: 14px;
		border: none !important;
	}
	.dnone {
		display: none;
	}
	.modal-fullscreen {
		width: 100vw;
		height: 100%;
		max-width: none;
		margin: 0;
	}
	dl,
	ol,
	ul {
		padding: 0px 0px 0px 15px;
		margin-top: 0;
		margin-bottom: 0rem;
	}

	p {
		margin-top: 0;
		margin-bottom: 0rem;
	}
</style>

<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h5 class="card-title fs18"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
						<div class="card-tools">
							<button type="button" class="btn btn-sm btn-default back"><b>Kembali</b></button>
							<button type="submit" class="btn btn-sm btn-success" name="submit" value="submit"><b>Simpan</b> <i class="fa fa-check"></i></button>
						</div>
					</div>
					<div class="card-body ffRoboto">
						<div class="form-group mb-0 row">
							<div class="col-sm-12">
								<table class="table table-striped table-sm fs14">
									<tr>
										<th width="15%">Tahun</th>
										<td width="1%">:</td>
										<td><?=$detail->tahun_audit?></td>
									</tr>
									<tr>
										<th width="15%">No LHP</th>
										<td width="1%">:</td>
										<td><?=$detail->nomor_lhp?></td>
									</tr>
									<tr>
										<th width="15%">Judul LHP</th>
										<td width="1%">:</td>
										<td><?=$detail->judul_lhp?></td>
									</tr>
									<tr>
										<th width="15%">Judul Temuan</th>
										<td width="1%">:</td>
										<td><?=$detail->judul_temuan?></td>
									</tr>
									<tr>
										<th width="15%">Nilai Temuan</th>
										<td width="1%">:</td>
										<td><?=rupiah2($detail->nilai_temuan)?></td>
									</tr>
									<tr>
										<th width="15%">Rekomendasi</th>
										<td width="1%">:</td>
										<td><?=$detail->judul_rekomendasi?></td>
									</tr>
									<tr>
										<th width="15%">Nilai Rekomendasi</th>
										<td width="1%">:</td>
										<td><?=rupiah2($detail->nilai_rekomendasi)?></td>
									</tr>
								</table>
							</div>
							<div class="col-sm-12">
								<h6 class="header-bluesky">Pejabat Terkait <span class="float-right action-add-terkait"><b><i class="fa fa-plus"></i></b> Add</span></h6>
							</div>
							<div class="col-sm-12 mt-2">
								<div id="form-terkait">
									<table class="table table-sm table-bordered fs14" width="100%">
										<tr>
											<td align="center" width="4%">No</td>
											<td align="center" width="15%">Posisi</td>
											<td align="center" width="20%">Nama</td>
											<td align="center" width="30%">Jabatan</td>
											<td align="center">Surat Keputusan</td>
											<td width="3%">Aksi</td>
										</tr>
										<?php
										$no = 1;
										foreach ($detail_terkait as $row) {
											?>
											<tr>
												<td align="center" width="4%" class="countrow-terkait"><?=$no++?></td>
												<td><?= str_replace(array("\r", "\n"), '', form_dropdown('kategori[]', $list_terkait, $row->kategori, '', "class='form-control form-control-sm' style='width:100%;' required")) ?></td>
												<td><input type="hidden" name="id[]" value="<?=$row->id?>"/><input type="hidden" name="eksternal_kksa_id[]" value="<?=$row->eksternal_kksa_id?>"/><input type="hidden" name="keterangan[]" value="<?=$row->keterangan?>"/><input type="hidden" name="nama[]" value="<?=$row->nama?>" id="terkait-nama-<?=$row->id?>" class="form-control form-control-sm" placeholder="Nama pejabat terkait..."/><?= str_replace(array("\r", "\n"), '', form_dropdown('pegawai_id[]', $list_pegawai, $row->pegawai_id, '', "class='form-control form-control-sm select2 select-pegawai' id='terkait-".$row->id."' style='width:100%;' required")) ?></td>
												<td><input name="jabatan[]" value="<?=$row->jabatan?>" class="form-control form-control-sm" id="terkait-jabatan-<?=$row->id?>" placeholder="Jabatan..."/></td>
												<td><?= str_replace(array("\r", "\n"), '', form_dropdown('sk_id[]', $list_sk, $row->sk_id, '', "class='form-control form-control-sm select2' style='width:100%;' required")) ?></td>
												<td><a class="btn btn-sm btn-danger action-delete-terkait" href="#"><i class="fa fa-times"></i></a></td>
											</tr>
											<?php
										}
										?>
									</table>
								</div>
							</div>

							<div class="col-sm-12">
								<h6 class="header-bluesky">Penanggung Jawab Rekomendasi <span class="float-right action-add-pj"><b><i class="fa fa-plus"></i></b> Add</span></h6>
							</div>
							<div class="col-sm-12 mt-2">
								<div id="form-pj">
									<table class="table table-sm table-bordered fs14" width="100%">
										<tr>
											<td align="center" width="4%">No</td>
											<td align="center" width="20%">Nama</td>
											<td align="center">Jabatan</td>
											<td align="center" width="15%">Periode Awal</td>
											<td align="center" width="15%">Periode Akhir</td>
											<td width="3%">Aksi</td>
										</tr>
										<?php
										$no = 1;
										foreach ($detail_pj as $row) {
											?>
											<tr>
												<td align="center" width="4%" class="countrow-pj"><?=$no++?></td>
												<td><input type="hidden" name="id[]" value="<?=$row->id?>"/><input type="hidden" name="kategori[]" value="<?=$row->kategori?>"/><input type="hidden" name="eksternal_kksa_id[]" value="<?=$row->eksternal_kksa_id?>"/><input type="hidden" name="keterangan[]" value="<?=$row->keterangan?>"/><input type="hidden" name="nama[]" value="<?=$row->nama?>" id="pj-nama-<?=$row->id?>" class="form-control form-control-sm" placeholder="Nama penanggung jawab..."/><input type="hidden" name="sk_id[]" value="<?=$row->sk_id?>"/><?= str_replace(array("\r", "\n"), '', form_dropdown('pegawai_id[]', $list_pegawai, $row->pegawai_id, '', "class='form-control form-control-sm select2 select-pegawai' id='pj-".$row->id."' style='width:100%;' required")) ?></td>
												<td><input name="jabatan[]" value="<?=$row->jabatan?>" class="form-control form-control-sm" id="pj-jabatan-<?=$row->id?>" placeholder="Jabatan..."/></td>
												<td>
													<div class="input-group date" id="pj-awal-<?=$row->id?>" data-target-input="nearest">
														<input type="text" name="tanggal_awal[]" value="<?=$row->tanggal_awal?>" class="form-control form-control-sm datetimepicker-input" placeholder="Tanggal awal..." data-target="#pj-awal-<?=$row->id?>"/>
														<div class="input-group-append" data-target="#pj-awal-<?=$row->id?>" data-toggle="datetimepicker">
															<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
														</div>
													</div>
												</td>
												<td>
													<div class="input-group date" id="pj-akhir-<?=$row->id?>" data-target-input="nearest">
														<input type="text" name="tanggal_akhir[]" value="<?=$row->tanggal_akhir?>" class="form-control form-control-sm datetimepicker-input" placeholder="Tanggal akhir..." data-target="#pj-akhir-<?=$row->id?>"/>
														<div class="input-group-append" data-target="#pj-akhir-<?=$row->id?>" data-toggle="datetimepicker">
															<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
														</div>
													</div>
												</td>
												<td><a class="btn btn-sm btn-danger action-delete-pj" href="#"><i class="fa fa-times"></i></a></td>
											</tr>
											<script type="text/javascript">
												$(document).ready(function(){
													$('#pj-awal-<?=$row->id?>').datetimepicker({
														format: 'Y-MM-DD'
													});
													$('#pj-akhir-<?=$row->id?>').datetimepicker({
														format: 'Y-MM-DD'
													});
												});
											</script>
											<?php
										}
										?>
									</table>
								</div>
							</div>
						</div>

						<div class="form-group mb-0 row">
							<div class="col-sm-12">
								<h6 class="header-bluesky">Kondisi <span class="float-right action-add-kondisi"><b><i class="fa fa-plus"></i></b> Add</span></h6>
							</div>
							<div class="col-sm-12 mt-2">
								<div id="form-kondisi">
									<table class="table table-sm table-bordered fs14" width="100%">
										<tr>
											<td align="center" width="4%">No</td>
											<td align="center" width="30%">Kondisi</td>
											<td align="center" width="20%">Nama</td>
											<td align="center">Jabatan</td>
											<td align="center" width="25%">Keterangan</td>
											<td width="3%">Aksi</td>
										</tr>
										<?php
										$no = 1;
										foreach ($detail_kondisi as $row) {
											?>
											<tr>
												<td align="center" width="4%" class="countrow-kondisi"><?=$no++?></td>
												<td><?= str_replace(array("\r", "\n"), '', form_dropdown('eksternal_kksa_id[]', $list_kondisi, $row->eksternal_kksa_id, '', "class='form-control form-control-sm select2 select-keterangan' id='".$row->id."' style='width:100%;' required")) ?></td>
												<td><input type="hidden" name="id[]" value="<?=$row->id?>"/><input type="hidden" name="kategori[]" value="<?=$row->kategori?>"/><input type="hidden" name="tanggal_awal[]" value="<?=$row->tanggal_awal?>"/><input type="hidden" name="tanggal_akhir[]" value="<?=$row->tanggal_akhir?>"/><input type="hidden" name="nama[]" value="<?=$row->nama?>" class="form-control form-control-sm" id="kondisi-nama-<?=$row->id?>" placeholder="Nama penanggung jawab..."/><input type="hidden" name="sk_id[]" value="<?=$row->sk_id?>"/><?= str_replace(array("\r", "\n"), '', form_dropdown('pegawai_id[]', $list_pegawai, $row->pegawai_id, '', "class='form-control form-control-sm select2 select-pegawai' id='kondisi-".$row->id."' style='width:100%;' required")) ?></td>
												<td><input name="jabatan[]" value="<?=$row->jabatan?>" class="form-control form-control-sm" id="kondisi-jabatan-<?=$row->id?>" placeholder="Jabatan..."/></td>
												<td><textarea rows="5" id="keterangan-<?=$row->id?>" name="keterangan[]" class="form-control form-control-sm" placeholder="Keterangan..."><?=$row->keterangan?></textarea></td>
												<td><a class="btn btn-sm btn-danger action-delete-kondisi" href="#"><i class="fa fa-times"></i></a></td>
											</tr>
											<?php
										}
										?>
									</table>
								</div>
							</div>
						</div>

						<div class="form-group mb-0 row">
							<div class="col-sm-12">
								<h6 class="header-bluesky">Kriteria <span class="float-right action-add-kriteria"><b><i class="fa fa-plus"></i></b> Add</span></h6>
							</div>
							<div class="col-sm-12 mt-2">
								<div id="form-kriteria">
									<table class="table table-sm table-bordered fs14" width="100%">
										<tr>
											<td align="center" width="4%">No</td>
											<td align="center" width="30%">Kriteria</td>
											<td align="center" width="20%">Nama</td>
											<td align="center">Jabatan</td>
											<td align="center" width="25%">Keterangan</td>
											<td width="3%">Aksi</td>
										</tr>
										<?php
										$no = 1;
										foreach ($detail_kriteria as $row) {
											?>
											<tr>
												<td align="center" width="4%" class="countrow-kriteria"><?=$no++?></td>
												<td><?= str_replace(array("\r", "\n"), '', form_dropdown('eksternal_kksa_id[]', $list_kriteria, $row->eksternal_kksa_id, '', "class='form-control form-control-sm select2 select-keterangan' id='".$row->id."' style='width:100%;' required")) ?></td>
												<td><input type="hidden" name="id[]" value="<?=$row->id?>"/><input type="hidden" name="kategori[]" value="<?=$row->kategori?>"/><input type="hidden" name="tanggal_awal[]" value="<?=$row->tanggal_awal?>"/><input type="hidden" name="tanggal_akhir[]" value="<?=$row->tanggal_akhir?>"/><input type="hidden" name="nama[]" value="<?=$row->nama?>" class="form-control form-control-sm" id="kriteria-nama-<?=$row->id?>" placeholder="Nama penanggung jawab..."/><input type="hidden" name="sk_id[]" value="<?=$row->sk_id?>"/><?= str_replace(array("\r", "\n"), '', form_dropdown('pegawai_id[]', $list_pegawai, $row->pegawai_id, '', "class='form-control form-control-sm select2 select-pegawai' id='kriteria-".$row->id."' style='width:100%;' required")) ?></td>
												<td><input name="jabatan[]" value="<?=$row->jabatan?>" class="form-control form-control-sm" id="kriteria-jabatan-<?=$row->id?>" placeholder="Jabatan..."/></td>
												<td><textarea rows="5" id="keterangan-<?=$row->id?>" name="keterangan[]" class="form-control form-control-sm" placeholder="Keterangan..."><?=$row->keterangan?></textarea></td>
												<td><a class="btn btn-sm btn-danger action-delete-kriteria" href="#"><i class="fa fa-times"></i></a></td>
											</tr>
											<?php
										}
										?>
									</table>
								</div>
							</div>
						</div>

						<div class="form-group mb-0 row">
							<div class="col-sm-12">
								<h6 class="header-bluesky">Sebab <span class="float-right action-add-sebab"><b><i class="fa fa-plus"></i></b> Add</span></h6>
							</div>
							<div class="col-sm-12 mt-2">
								<div id="form-sebab">
									<table class="table table-sm table-bordered fs14" width="100%">
										<tr>
											<td align="center" width="4%">No</td>
											<td align="center" width="30%">Sebab</td>
											<td align="center" width="20%">Nama</td>
											<td align="center">Jabatan</td>
											<td align="center" width="25%">Keterangan</td>
											<td width="3%">Aksi</td>
										</tr>
										<?php
										$no = 1;
										foreach ($detail_sebab as $row) {
											?>
											<tr>
												<td align="center" width="4%" class="countrow-sebab"><?=$no++?></td>
												<td><?= str_replace(array("\r", "\n"), '', form_dropdown('eksternal_kksa_id[]', $list_sebab, $row->eksternal_kksa_id, '', "class='form-control form-control-sm select2 select-keterangan' id='".$row->id."' style='width:100%;' required")) ?></td>
												<td><input type="hidden" name="id[]" value="<?=$row->id?>"/><input type="hidden" name="kategori[]" value="<?=$row->kategori?>"/><input type="hidden" name="tanggal_awal[]" value="<?=$row->tanggal_awal?>"/><input type="hidden" name="tanggal_akhir[]" value="<?=$row->tanggal_akhir?>"/><input type="hidden" name="nama[]" value="<?=$row->nama?>" class="form-control form-control-sm" id="sebab-nama-<?=$row->id?>" placeholder="Nama penanggung jawab..."/><input type="hidden" name="sk_id[]" value="<?=$row->sk_id?>"/><?= str_replace(array("\r", "\n"), '', form_dropdown('pegawai_id[]', $list_pegawai, $row->pegawai_id, '', "class='form-control form-control-sm select2 select-pegawai' id='sebab-".$row->id."' style='width:100%;' required")) ?></td>
												<td><input name="jabatan[]" value="<?=$row->jabatan?>" class="form-control form-control-sm" id="sebab-jabatan-<?=$row->id?>" placeholder="Jabatan..."/></td>
												<td><textarea rows="5" id="keterangan-<?=$row->id?>" name="keterangan[]" class="form-control form-control-sm" placeholder="Keterangan..."><?=$row->keterangan?></textarea></td>
												<td><a class="btn btn-sm btn-danger action-delete-sebab" href="#"><i class="fa fa-times"></i></a></td>
											</tr>
											<?php
										}
										?>
									</table>
								</div>
							</div>
						</div>

						<div class="form-group mb-0 row">
							<div class="col-sm-12">
								<h6 class="header-bluesky">Akibat <span class="float-right action-add-akibat"><b><i class="fa fa-plus"></i></b> Add</span></h6>
							</div>
							<div class="col-sm-12 mt-2">
								<div id="form-akibat">
									<table class="table table-sm table-bordered fs14 mb-0" width="100%">
										<tr>
											<td align="center" width="4%">No</td>
											<td align="center" width="30%">Akibat</td>
											<td align="center" width="20%">Nama</td>
											<td align="center">Jabatan</td>
											<td align="center" width="25%">Keterangan</td>
											<td width="3%">Aksi</td>
										</tr>
										<?php
										$no = 1;
										foreach ($detail_akibat as $row) {
											?>
											<tr>
												<td align="center" width="4%" class="countrow-akibat"><?=$no++?></td>
												<td><?= str_replace(array("\r", "\n"), '', form_dropdown('eksternal_kksa_id[]', $list_akibat, $row->eksternal_kksa_id, '', "class='form-control form-control-sm select2 select-keterangan' id='".$row->id."' style='width:100%;' required")) ?></td>
												<td><input type="hidden" name="id[]" value="<?=$row->id?>"/><input type="hidden" name="kategori[]" value="<?=$row->kategori?>"/><input type="hidden" name="tanggal_awal[]" value="<?=$row->tanggal_awal?>"/><input type="hidden" name="tanggal_akhir[]" value="<?=$row->tanggal_akhir?>"/><input type="hidden" name="nama[]" value="<?=$row->nama?>" class="form-control form-control-sm" id="akibat-nama-<?=$row->id?>" placeholder="Nama penanggung jawab..."/><input type="hidden" name="sk_id[]" value="<?=$row->sk_id?>"/><?= str_replace(array("\r", "\n"), '', form_dropdown('pegawai_id[]', $list_pegawai, $row->pegawai_id, '', "class='form-control form-control-sm select2 select-pegawai' id='akibat-".$row->id."' style='width:100%;' required")) ?></td>
												<td><input name="jabatan[]" value="<?=$row->jabatan?>" class="form-control form-control-sm" id="akibat-jabatan-<?=$row->id?>" placeholder="Jabatan..."/></td>
												<td><textarea rows="5" id="keterangan-<?=$row->id?>" name="keterangan[]" class="form-control form-control-sm" placeholder="Keterangan..."><?=$row->keterangan?></textarea></td>
												<td><a class="btn btn-sm btn-danger action-delete-akibat" href="#"><i class="fa fa-times"></i></a></td>
											</tr>
											<?php
										}
										?>
									</table>
								</div>
							</div>
						</div>
					</div>
					<div class="modal-footer justify-content-between">
						<input type="hidden" name="rekomendasi_satker_id" value="<?=$rekomendasi_satker_id?>">
						<button type="button" class="btn btn-sm btn-default back"><b>Kembali</b></button>
						<button type="submit" class="btn btn-sm btn-success" name="submit" value="submit"><b>Simpan</b> <i class="fa fa-check"></i></button>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php echo form_close()?>
<script type="text/javascript">
	function getPegawai(pegawai_id, kategori, id) {
		$.ajax({
			type: "POST",
			url : "<?php echo site_url('/tlhp/dashboard/get_rekam_jejak_pegawai')?>",
			dataType: "json",
			data: {pegawai_id: pegawai_id},
			success: function(data) {
				if (data.status == 'success') {
					$('#'+kategori+'-nama-'+id).val(data.result.nama);
					$('#'+kategori+'-jabatan-'+id).val(data.result.jabatan);
				} else {
					$('#'+kategori+'-nama-'+id).val('');
					$('#'+kategori+'-jabatan-'+id).val('');
				}
			}
		});
	}
	
	$(document).ready(function(){
		$('.select2').select2();

		$('.action-add-terkait').bind('click', function(e) {
			e.preventDefault();
			var bcountTerkait = Math.floor(Math.random()*500)+1;
			$('#form-terkait table').append("<tr><td align='center' width='4%' class='countrow-terkait'>#</td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('kategori[]', $list_terkait, '', '', "class='form-control form-control-sm' style='width:100%;' required")) ?></td></td><td><input type='hidden' name='id[]' value=''/><input type='hidden' name='eksternal_kksa_id[]' value='0'/><input type='hidden' name='keterangan[]' value=''/><input type='hidden' name='nama[]' class='form-control form-control-sm' id='terkait-nama-"+bcountTerkait+"' placeholder='Nama penanggung jawab...'/><?= str_replace(array("\r", "\n"), '', form_dropdown('pegawai_id[]', $list_pegawai, '', '', "class='form-control form-control-sm select-terkait-pegawai' style='width:100%;' required")) ?></td><td><input name='jabatan[]' class='form-control form-control-sm' id='terkait-jabatan-"+bcountTerkait+"' placeholder='Jabatan...'/></td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('sk_id[]', $list_sk, '', '', "class='form-control form-control-sm select-terkait-sk' style='width:100%;' required")) ?></td><td><a class='btn btn-sm btn-danger action-delete-terkait' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$("#form-terkait table tr:last").find(".select-terkait-sk").attr("id", "select-terkait-sk-" + bcountTerkait);
			$("#form-terkait table tr:last").find(".select-terkait-pegawai").attr("id", "select-terkait-pegawai-" + bcountTerkait);
			$("#select-terkait-sk-" + bcountTerkait).select2();
			$("#select-terkait-pegawai-" + bcountTerkait).select2();
			$("#select-terkait-pegawai-" + bcountTerkait).on('change', function() {
				var pegawai_id = $(this).val();
				getPegawai(pegawai_id, 'terkait', bcountTerkait);
			});
			nomorTerkait();
		});	

		$('.action-add-pj').bind('click', function(e) {
			e.preventDefault();
			var bcountPJ = Math.floor(Math.random()*500)+1;
			$('#form-pj table').append("<tr><td align='center' width='4%' class='countrow-pj'>#</td><td><input type='hidden' name='id[]' value=''/><input type='hidden' name='kategori[]' value='PJ'/><input type='hidden' name='eksternal_kksa_id[]' value='0'/><input type='hidden' name='keterangan[]' value=''/><input type='hidden' name='nama[]' class='form-control form-control-sm' id='pj-nama-"+bcountPJ+"' placeholder='Nama penanggung jawab...'/><input type='hidden' name='sk_id[]' value='0'/><?= str_replace(array("\r", "\n"), '', form_dropdown('pegawai_id[]', $list_pegawai, '', '', "class='form-control form-control-sm select-pj-pegawai' style='width:100%;' required")) ?></td><td><input name='jabatan[]' class='form-control form-control-sm' id='pj-jabatan-"+bcountPJ+"' placeholder='Jabatan...'/></td><td><div class='input-group date' id='pj-awal-"+bcountPJ+"' data-target-input='nearest'><input type='text' name='tanggal_awal[]' value='' class='form-control form-control-sm datetimepicker-input' placeholder='Tanggal awal...' data-target='#pj-awal-"+bcountPJ+"'/><div class='input-group-append' data-target='#pj-awal-"+bcountPJ+"' data-toggle='datetimepicker'><div class='input-group-text'><i class='far fa-calendar-alt'></i></div></div></div></td><td><div class='input-group date' id='pj-akhir-"+bcountPJ+"' data-target-input='nearest'><input type='text' name='tanggal_akhir[]' value='' class='form-control form-control-sm datetimepicker-input' placeholder='Tanggal akhir...' data-target='#pj-akhir-"+bcountPJ+"'/><div class='input-group-append' data-target='#pj-akhir-"+bcountPJ+"' data-toggle='datetimepicker'><div class='input-group-text'><i class='far fa-calendar-alt'></i></div></div></div></td><td><a class='btn btn-sm btn-danger action-delete-pj' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$("#form-pj table tr:last").find(".select-pj-pegawai").attr("id", "select-pj-pegawai-" + bcountPJ);
			$("#select-pj-pegawai-" + bcountPJ).select2();
			$("#select-pj-pegawai-" + bcountPJ).on('change', function() {
				var pegawai_id = $(this).val();
				getPegawai(pegawai_id, 'pj', bcountPJ);
			});
			$('#pj-awal-'+bcountPJ).datetimepicker({
				format: 'Y-MM-DD'
			});
			$('#pj-akhir-'+bcountPJ).datetimepicker({
				format: 'Y-MM-DD'
			});
			nomorPJ();
		});	

		$('.action-add-kondisi').bind('click', function(e) {
			e.preventDefault();
			var bcountKondisi = Math.floor(Math.random()*500)+1;
			$('#form-kondisi table').append("<tr><td align='center' width='4%' class='countrow-kondisi'>#</td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('eksternal_kksa_id[]', $list_kondisi, '', '', "class='form-control form-control-sm select-kondisi' style='width:100%;' required")) ?></td><td><input type='hidden' name='id[]' value=''/><input type='hidden' name='kategori[]' value='KONDISI'/><input type='hidden' name='tanggal_awal[]' value=''/><input type='hidden' name='tanggal_akhir[]' value=''/><input type='hidden' name='nama[]' class='form-control form-control-sm' id='kondisi-nama-"+bcountKondisi+"' placeholder='Nama penanggung jawab...'/><input type='hidden' name='sk_id[]' value='0'/><?= str_replace(array("\r", "\n"), '', form_dropdown('pegawai_id[]', $list_pegawai, '', '', "class='form-control form-control-sm select-kondisi-pegawai' style='width:100%;' required")) ?></td><td><input name='jabatan[]' class='form-control form-control-sm' id='kondisi-jabatan-"+bcountKondisi+"' placeholder='Jabatan...'/></td><td><textarea rows='5' id='keterangan-"+bcountKondisi+"' name='keterangan[]' class='form-control form-control-sm' placeholder='Keterangan...'></textarea></td><td><a class='btn btn-sm btn-danger action-delete-kondisi' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$("#form-kondisi table tr:last").find(".select-kondisi").attr("id", "select-kondisi-" + bcountKondisi);
			$("#select-kondisi-" + bcountKondisi).select2();
			nomorKondisi();

			$("#select-kondisi-" + bcountKondisi).on('change', function() {
				var value = $("option:selected", this).text();
				$('#keterangan-'+bcountKondisi).val(value);
			});

			$("#form-kondisi table tr:last").find(".select-kondisi-pegawai").attr("id", "select-kondisi-pegawai-" + bcountKondisi);
			$("#select-kondisi-pegawai-" + bcountKondisi).select2();
			$("#select-kondisi-pegawai-" + bcountKondisi).on('change', function() {
				var pegawai_id = $(this).val();
				getPegawai(pegawai_id, 'kondisi', bcountKondisi);
			});
		});	

		$('.action-add-kriteria').bind('click', function(e) {
			e.preventDefault();
			var bcountKriteria = Math.floor(Math.random()*500)+1;
			$('#form-kriteria table').append("<tr><td align='center' width='4%' class='countrow-kriteria'>#</td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('eksternal_kksa_id[]', $list_kriteria, '', '', "class='form-control form-control-sm select-kriteria' style='width:100%;' required")) ?></td><td><input type='hidden' name='id[]' value=''/><input type='hidden' name='kategori[]' value='KRITERIA'/><input type='hidden' name='tanggal_awal[]' value=''/><input type='hidden' name='tanggal_akhir[]' value=''/><input type='hidden' name='nama[]' class='form-control form-control-sm' id='kriteria-nama-"+bcountKriteria+"' placeholder='Nama penanggung jawab...'/><input type='hidden' name='sk_id[]' value='0'/><?= str_replace(array("\r", "\n"), '', form_dropdown('pegawai_id[]', $list_pegawai, '', '', "class='form-control form-control-sm select-kriteria-pegawai' style='width:100%;' required")) ?></td><td><input name='jabatan[]' class='form-control form-control-sm' id='kriteria-jabatan-"+bcountKriteria+"' placeholder='Jabatan...'/></td><td><textarea rows='5' id='keterangan-"+bcountKriteria+"' name='keterangan[]' class='form-control form-control-sm' placeholder='Keterangan...'></textarea></td><td><a class='btn btn-sm btn-danger action-delete-kriteria' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$("#form-kriteria table tr:last").find(".select-kriteria").attr("id", "select-kriteria-" + bcountKriteria);
			$("#select-kriteria-" + bcountKriteria).select2();
			nomorKriteria();

			$("#select-kriteria-" + bcountKriteria).on('change', function() {
				var value = $("option:selected", this).text();
				$('#keterangan-'+bcountKriteria).val(value);
			});

			$("#form-kriteria table tr:last").find(".select-kriteria-pegawai").attr("id", "select-kriteria-pegawai-" + bcountKriteria);
			$("#select-kriteria-pegawai-" + bcountKriteria).select2();
			$("#select-kriteria-pegawai-" + bcountKriteria).on('change', function() {
				var pegawai_id = $(this).val();
				getPegawai(pegawai_id, 'kriteria', bcountKriteria);
			});
		});	

		$('.action-add-sebab').bind('click', function(e) {
			e.preventDefault();
			var bcountSebab = Math.floor(Math.random()*500)+1;
			$('#form-sebab table').append("<tr><td align='center' width='4%' class='countrow-sebab'>#</td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('eksternal_kksa_id[]', $list_sebab, '', '', "class='form-control form-control-sm select-sebab' style='width:100%;' required")) ?></td><td><input type='hidden' name='id[]' value=''/><input type='hidden' name='kategori[]' value='SEBAB'/><input type='hidden' name='tanggal_awal[]' value=''/><input type='hidden' name='tanggal_akhir[]' value=''/><input type='hidden' name='nama[]' class='form-control form-control-sm' id='sebab-nama-"+bcountSebab+"' placeholder='Nama penanggung jawab...'/><input type='hidden' name='sk_id[]' value='0'/><?= str_replace(array("\r", "\n"), '', form_dropdown('pegawai_id[]', $list_pegawai, '', '', "class='form-control form-control-sm select-sebab-pegawai' style='width:100%;' required")) ?></td><td><input name='jabatan[]' class='form-control form-control-sm' id='sebab-jabatan-"+bcountSebab+"' placeholder='Jabatan...'/></td><td><textarea rows='5' id='keterangan-"+bcountSebab+"' name='keterangan[]' class='form-control form-control-sm' placeholder='Keterangan...'></textarea></td><td><a class='btn btn-sm btn-danger action-delete-sebab' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$("#form-sebab table tr:last").find(".select-sebab").attr("id", "select-sebab-" + bcountSebab);
			$("#select-sebab-" + bcountSebab).select2();
			nomorSebab();

			$("#select-sebab-" + bcountSebab).on('change', function() {
				var value = $("option:selected", this).text();
				$('#keterangan-'+bcountSebab).val(value);
			});

			$("#form-sebab table tr:last").find(".select-sebab-pegawai").attr("id", "select-sebab-pegawai-" + bcountSebab);
			$("#select-sebab-pegawai-" + bcountSebab).select2();
			$("#select-sebab-pegawai-" + bcountSebab).on('change', function() {
				var pegawai_id = $(this).val();
				getPegawai(pegawai_id, 'sebab', bcountSebab);
			});
		});	

		$('.action-add-akibat').bind('click', function(e) {
			e.preventDefault();
			var bcountAkibat = Math.floor(Math.random()*500)+1;
			$('#form-akibat table').append("<tr><td align='center' width='4%' class='countrow-akibat'>#</td><td><?= str_replace(array("\r", "\n"), '', form_dropdown('eksternal_kksa_id[]', $list_akibat, '', '', "class='form-control form-control-sm select-akibat' style='width:100%;' required")) ?></td><td><input type='hidden' name='id[]' value=''/><input type='hidden' name='kategori[]' value='AKIBAT'/><input type='hidden' name='tanggal_awal[]' value=''/><input type='hidden' name='tanggal_akhir[]' value=''/><input type='hidden' name='nama[]' class='form-control form-control-sm' id='akibat-nama-"+bcountAkibat+"' placeholder='Nama penanggung jawab...'/><input type='hidden' name='sk_id[]' value='0'/><?= str_replace(array("\r", "\n"), '', form_dropdown('pegawai_id[]', $list_pegawai, '', '', "class='form-control form-control-sm select-akibat-pegawai' style='width:100%;' required")) ?></td><td><input name='jabatan[]' class='form-control form-control-sm' id='akibat-jabatan-"+bcountAkibat+"' placeholder='Jabatan...'/></td><td><textarea rows='5' id='keterangan-"+bcountAkibat+"' name='keterangan[]' class='form-control form-control-sm' placeholder='Keterangan...'></textarea></td><td><a class='btn btn-sm btn-danger action-delete-akibat' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$("#form-akibat table tr:last").find(".select-akibat").attr("id", "select-akibat-" + bcountAkibat);
			$("#select-akibat-" + bcountAkibat).select2();
			nomorAkibat();

			$("#select-akibat-" + bcountAkibat).on('change', function() {
				var value = $("option:selected", this).text();
				$('#keterangan-'+bcountAkibat).val(value);
			});

			$("#form-akibat table tr:last").find(".select-akibat-pegawai").attr("id", "select-akibat-pegawai-" + bcountAkibat);
			$("#select-akibat-pegawai-" + bcountAkibat).select2();
			$("#select-akibat-pegawai-" + bcountAkibat).on('change', function() {
				var pegawai_id = $(this).val();
				getPegawai(pegawai_id, 'akibat', bcountAkibat);
			});
		});	

		$("#form-terkait").delegate("a.action-delete-terkait", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-terkait table tr').length>1){
				trdel.closest("tr").remove();
				nomorTerkait();
			}
		});	

		$("#form-pj").delegate("a.action-delete-pj", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-pj table tr').length>1){
				trdel.closest("tr").remove();
				nomorPJ();
			}
		});	

		$("#form-kondisi").delegate("a.action-delete-kondisi", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-kondisi table tr').length>1){
				trdel.closest("tr").remove();
				nomorKondisi();
			}
		});	

		$("#form-kriteria").delegate("a.action-delete-kriteria", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-kriteria table tr').length>1){
				trdel.closest("tr").remove();
				nomorKriteria();
			}
		});	

		$("#form-sebab").delegate("a.action-delete-sebab", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-sebab table tr').length>1){
				trdel.closest("tr").remove();
				nomorSebab();
			}
		});	

		$("#form-akibat").delegate("a.action-delete-akibat", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-akibat table tr').length>1){
				trdel.closest("tr").remove();
				nomorAkibat();
			}
		});	

		$('.select-keterangan').on('change', function() {
			var id = $(this).attr('id');
			var value = $("option:selected", this).text();
			$('#keterangan-'+id).val(value);
		});

		$('.select-pegawai').on('change', function() {
			var id 		   = $(this).attr('id').split('-')[1];
			var kategori   = $(this).attr('id').split('-')[0];
			var pegawai_id = $(this).val();
			getPegawai(pegawai_id, kategori, id);
		});

		function nomorTerkait(){
			$('#form-terkait table tr td.countrow-terkait').each(function(index) {
				var rowIndex = $(this).parent().index('#form-terkait table tr');
				$(this).html(rowIndex);
			});
		}

		function nomorPJ(){
			$('#form-pj table tr td.countrow-pj').each(function(index) {
				var rowIndex = $(this).parent().index('#form-pj table tr');
				$(this).html(rowIndex);
			});
		}

		function nomorKondisi(){
			$('#form-kondisi table tr td.countrow-kondisi').each(function(index) {
				var rowIndex = $(this).parent().index('#form-kondisi table tr');
				$(this).html(rowIndex);
			});
		}

		function nomorKriteria(){
			$('#form-kriteria table tr td.countrow-kriteria').each(function(index) {
				var rowIndex = $(this).parent().index('#form-kriteria table tr');
				$(this).html(rowIndex);
			});
		}

		function nomorSebab(){
			$('#form-sebab table tr td.countrow-sebab').each(function(index) {
				var rowIndex = $(this).parent().index('#form-sebab table tr');
				$(this).html(rowIndex);
			});
		}

		function nomorAkibat(){
			$('#form-akibat table tr td.countrow-akibat').each(function(index) {
				var rowIndex = $(this).parent().index('#form-akibat table tr');
				$(this).html(rowIndex);
			});
		}

		$('.back').bind('click', function(e) {
			e.preventDefault();
			window.location.href = "<?php echo site_url();?>tlhp/eksternal/rekomendasi_satker/<?=base64_encode($eksternal_id)?>/<?=base64_encode($temuan_id)?>/<?=base64_encode($rekomendasi_id)?>";
		});
	});
</script>