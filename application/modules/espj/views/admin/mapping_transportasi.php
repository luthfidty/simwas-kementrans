<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
<section class="content ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-3">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-filter"></i> Filter</h3>
					</div>
					<div class="card-body">
						<div class="form-group row mb-2">
							<label class="col-sm-12 fs14">Tahun</label>
							<div class="col-sm-12">
								<?= str_replace(array("\r", "\n"), '', form_dropdown('tahun', $list_tahun, $tahun, '', "id='tahun' class='form-control form-control-sm select2' style='width:100%;'")) ?>
							</div>
						</div>
						<div class="form-group row mb-2">
							<label class="col-sm-12 fs14">Provinsi Asal</label>
							<div class="col-sm-12">
								<?= str_replace(array("\r", "\n"), '', form_dropdown('provinsi_id_asal', $list_provinsi_asal, $provinsi_id_asal, '', "id='provinsi_id_asal' class='form-control form-control-sm select2' style='width:100%;'")) ?>
							</div>
						</div>
						<div class="form-group row mb-2">
							<label class="col-sm-12 fs14">Kabupaten / Kota Asal</label>
							<div class="col-sm-12">
								<?= str_replace(array("\r", "\n"), '', form_dropdown('kabkota_id_asal', $list_kabkota_asal, $kabkota_id_asal, '', "id='kabkota_id_asal' class='form-control form-control-sm select2' style='width:100%;'")) ?>
							</div>
						</div>
						<div class="form-group row mb-2">
							<label class="col-sm-12 fs14">Provinsi Tujuan</label>
							<div class="col-sm-12">
								<?= str_replace(array("\r", "\n"), '', form_dropdown('provinsi_id', $list_provinsi, $provinsi_id, '', "id='provinsi_id' class='form-control form-control-sm select2' style='width:100%;'")) ?>
							</div>
						</div>
						<div class="form-group row mb-2">
							<label class="col-sm-12 fs14">Kabupaten / Kota Tujuan</label>
							<div class="col-sm-12">
								<?= str_replace(array("\r", "\n"), '', form_dropdown('kabkota_id', $list_kabkota, $kabkota_id, '', "id='kabkota_id' class='form-control form-control-sm select2' style='width:100%;'")) ?>
							</div>
						</div>
					</div>
					<div class="card-footer">
						<button type="submit" class="btn btn-primary btn-sm" name="cari" value="cari" style="width:100%;">Search</button>
					</div>
				</div>
			</div>
			<div class="col-sm-9">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-gear"></i> <?=$toolbar_title?></h3>
						<div class="card-tools">
							<?php
							if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15) 
							{
								?>
								<button type="button" class="btn btn-success btn-sm action-tambah" title="Tambah Mapping Biaya Transportasi"><i class="fa fa-plus"></i> Tambah Baru</button>
								<?php
							}
							?>
						</div>
					</div>
					<div class="card-body p-0">
						<div class="card card-primary card-outline card-outline-tabs shadow-none">
							<div class="card-header p-0 border-bottom-0">
								<ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
									<li class="nav-item">
										<a class="nav-link active" id="custom-tabs-jabodetabek-tab" data-toggle="pill" href="#custom-tabs-jabodetabek" role="tab" aria-controls="custom-tabs-jabodetabek" aria-selected="true">Jabodetabek</a>
									</li>
									<li class="nav-item">
										<a class="nav-link" id="custom-tabs-pesawat-tab" data-toggle="pill" href="#custom-tabs-pesawat" role="tab" aria-controls="custom-tabs-pesawat" aria-selected="false">Pesawat</a>
									</li>
									<li class="nav-item">
										<a class="nav-link" id="custom-tabs-taxi-tab" data-toggle="pill" href="#custom-tabs-taxi" role="tab" aria-controls="custom-tabs-taxi" aria-selected="false">Taxi</a>
									</li>
									<li class="nav-item">
										<a class="nav-link" id="custom-tabs-sewa-tab" data-toggle="pill" href="#custom-tabs-sewa" role="tab" aria-controls="custom-tabs-sewa" aria-selected="false">Sewa</a>
									</li>
								</ul>
							</div>
							<div class="card-body">
								<div class="tab-content" id="custom-tabs-four-tabContent">
									<div class="tab-pane fade show active" id="custom-tabs-jabodetabek" role="tabpanel" aria-labelledby="custom-tabs-jabodetabek-tab">
										<table id="datatable" class="table table-bordered table-sm fs14">
											<thead>
												<tr>
													<th class="align-middle text-center" align="center" width="1%" rowspan="2">No</th>
													<th class="align-middle text-center" rowspan="2">Tahun</th>
													<th class="align-middle text-center" colspan="2">Tujuan</th>
													<th class="align-middle text-center" rowspan="2">Keterangan</th>
													<th class="align-middle text-center" rowspan="2">Nominal</th>
													<?php
													if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28) 
													{
														?>
														<th class="align-middle text-center" rowspan="2">Aksi</th>
														<?php
													}
													?>
												</tr>
												<tr>
													<th>Provinsi</th>
													<th>Kabupaten/Kota</th>
												</tr>
											</thead>
											<tbody>
												<?php
												$no = 1;
												foreach ($result_jabodetabek as $row) 
												{
													?>
													<tr>
														<td align="center"><?=$no++?>.</td>
														<td><?=$row->tahun?></td>
														<td><?=$row->provinsi?></td>
														<td><?=$row->kabkota?></td>
														<td><?=$row->keterangan?></td>
														<td align="right"><?=rupiah($row->nominal)?></td>
														<?php
														if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28) 
														{
															?>
															<td align="center" width="8%">
																<button type="button" class="btn btn-warning btn-xs action-ubah-<?=$row->id?>" title="Ubah Mapping Biaya Transportasi"><i class="fa fa-pencil"></i></button>
																<a onclick="return confirm('Apakah anda yakin data tersebut akan dihapus?')" href="<?php echo site_url();?>espj/admin/mapping_transportasi_delete/<?=base64_encode($row->id)?>" class="btn bg-gradient-danger btn-xs" title="Hapus Data Biaya Paket Meeting"><i class="fa fa-trash"></i></a>
															</td>
															<?php
														}
														?>
													</tr>
													<script type="text/javascript">
														$(document).ready(function () {
															$('.action-ubah-<?=$row->id?>').bind('click', function(e) {
																e.preventDefault();
																mapping_transportasi_add('<?=$row->id?>');
															});	
														});
													</script>
													<?php
												}
												?>
											</tbody>
										</table>
									</div>
									<div class="tab-pane fade" id="custom-tabs-pesawat" role="tabpanel" aria-labelledby="custom-tabs-pesawat-tab">
										<table id="datatable2" class="table table-bordered table-sm fs14">
											<thead>
												<tr>
													<th class="align-middle text-center" align="center" width="1%" rowspan="2">No</th>
													<th class="align-middle text-center" rowspan="2">Tahun</th>
													<th class="align-middle text-center" rowspan="2">Kelas</th>
													<th class="align-middle text-center" colspan="2">Asal</th>
													<th class="align-middle text-center" colspan="2">Tujuan</th>
													<th class="align-middle text-center" rowspan="2">Keterangan</th>
													<th class="align-middle text-center" rowspan="2">Nominal</th>
													<?php
													if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28) 
													{
														?>
														<th class="align-middle text-center" rowspan="2">Aksi</th>
														<?php
													}
													?>
												</tr>
												<tr>
													<th>Provinsi</th>
													<th>Kabupaten/Kota</th>
													<th>Provinsi</th>
													<th>Kabupaten/Kota</th>
												</tr>
											</thead>
											<tbody>
												<?php
												$no = 1;
												foreach ($result_pesawat as $row) 
												{
													if ($row->kabkota_id_asal == 'ALL') 
													{
														$kabkota_asal = '<span class="fcgreen">Semua Kabupaten/Kota di provinsi '.$row->provinsi_asal.'</span>';
													}
													else
													{
														$kabkota_asal = $row->kabkota_asal;
													}

													if ($row->kabkota_id == 'ALL') 
													{
														$kabkota = '<span class="fcgreen">Semua Kabupaten/Kota di provinsi '.$row->provinsi.'</span>';
													}
													else
													{
														$kabkota = $row->kabkota;
													}
													?>
													<tr>
														<td align="center"><?=$no++?>.</td>
														<td><?=$row->tahun?></td>
														<td><?=$row->kelas?></td>
														<td><?=$row->provinsi_asal?></td>
														<td><?=$kabkota_asal?></td>
														<td><?=$row->provinsi?></td>
														<td><?=$kabkota?></td>
														<td><?=$row->keterangan?></td>
														<td align="right"><?=rupiah($row->nominal)?></td>
														<?php
														if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28) 
														{
															?>
															<td align="center" width="8%">
																<button type="button" class="btn btn-warning btn-xs action-ubah-<?=$row->id?>" title="Ubah Mapping Biaya Transportasi"><i class="fa fa-pencil"></i></button>
																<a onclick="return confirm('Apakah anda yakin data tersebut akan dihapus?')" href="<?php echo site_url();?>espj/admin/mapping_transportasi_delete/<?=base64_encode($row->id)?>" class="btn bg-gradient-danger btn-xs" title="Hapus Data Biaya Paket Meeting"><i class="fa fa-trash"></i></a>
															</td>
															<?php
														}
														?>
													</tr>
													<script type="text/javascript">
														$(document).ready(function () {
															$('.action-ubah-<?=$row->id?>').bind('click', function(e) {
																e.preventDefault();
																mapping_transportasi_add('<?=$row->id?>');
															});	
														});
													</script>
													<?php
												}
												?>
											</tbody>
										</table>
									</div>
									<div class="tab-pane fade" id="custom-tabs-taxi" role="tabpanel" aria-labelledby="custom-tabs-taxi-tab">
										<table id="datatable3" class="table table-bordered table-sm fs14">
											<thead>
												<tr>
													<th class="align-middle text-center" align="center" width="1%" rowspan="2">No</th>
													<th class="align-middle text-center" rowspan="2">Tahun</th>
													<th class="align-middle text-center" colspan="2">Tujuan</th>
													<th class="align-middle text-center" rowspan="2">Keterangan</th>
													<th class="align-middle text-center" rowspan="2">Nominal</th>
													<?php
													if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28) 
													{
														?>
														<th class="align-middle text-center" rowspan="2">Aksi</th>
														<?php
													}
													?>
												</tr>
												<tr>
													<th>Provinsi</th>
													<th>Kabupaten/Kota</th>
												</tr>
											</thead>
											<tbody>
												<?php
												$no = 1;
												foreach ($result_taxi as $row) 
												{
													if ($row->kabkota_id_asal == 'ALL') 
													{
														$kabkota_asal = '<span class="fcgreen">Semua Kabupaten/Kota di provinsi '.$row->provinsi_asal.'</span>';
													}
													else
													{
														$kabkota_asal = $row->kabkota_asal;
													}

													if ($row->kabkota_id == 'ALL') 
													{
														$kabkota = '<span class="fcgreen">Semua Kabupaten/Kota di provinsi '.$row->provinsi.'</span>';
													}
													else
													{
														$kabkota = $row->kabkota;
													}
													?>
													<tr>
														<td align="center"><?=$no++?>.</td>
														<td><?=$row->tahun?></td>
														<td><?=$row->provinsi?></td>
														<td><?=$kabkota?></td>
														<td><?=$row->keterangan?></td>
														<td align="right"><?=rupiah($row->nominal)?></td>
														<?php
														if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28) 
														{
															?>
															<td align="center" width="8%">
																<button type="button" class="btn btn-warning btn-xs action-ubah-<?=$row->id?>" title="Ubah Mapping Biaya Transportasi"><i class="fa fa-pencil"></i></button>
																<a onclick="return confirm('Apakah anda yakin data tersebut akan dihapus?')" href="<?php echo site_url();?>espj/admin/mapping_transportasi_delete/<?=base64_encode($row->id)?>" class="btn bg-gradient-danger btn-xs" title="Hapus Data Biaya Paket Meeting"><i class="fa fa-trash"></i></a>
															</td>
															<?php
														}
														?>
													</tr>
													<script type="text/javascript">
														$(document).ready(function () {
															$('.action-ubah-<?=$row->id?>').bind('click', function(e) {
																e.preventDefault();
																mapping_transportasi_add('<?=$row->id?>');
															});	
														});
													</script>
													<?php
												}
												?>
											</tbody>
										</table>
									</div>
									<div class="tab-pane fade" id="custom-tabs-sewa" role="tabpanel" aria-labelledby="custom-tabs-sewa-tab">
										<table id="datatable4" class="table table-bordered table-sm fs14">
											<thead>
												<tr>
													<th class="align-middle text-center" align="center" width="1%" rowspan="2">No</th>
													<th class="align-middle text-center" rowspan="2">Tahun</th>
													<th class="align-middle text-center" colspan="2">Tujuan</th>
													<th class="align-middle text-center" rowspan="2">Keterangan</th>
													<th class="align-middle text-center" rowspan="2">Nominal</th>
													<?php
													if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28) 
													{
														?>
														<th class="align-middle text-center" rowspan="2">Aksi</th>
														<?php
													}
													?>
												</tr>
												<tr>
													<th>Provinsi</th>
													<th>Kabupaten/Kota</th>
												</tr>
											</thead>
											<tbody>
												<?php
												$no = 1;
												foreach ($result_sewa as $row) 
												{
													if ($row->kabkota_id_asal == 'ALL') 
													{
														$kabkota_asal = '<span class="fcgreen">Semua Kabupaten/Kota di provinsi '.$row->provinsi_asal.'</span>';
													}
													else
													{
														$kabkota_asal = $row->kabkota_asal;
													}

													if ($row->kabkota_id == 'ALL') 
													{
														$kabkota = '<span class="fcgreen">Semua Kabupaten/Kota di provinsi '.$row->provinsi.'</span>';
													}
													else
													{
														$kabkota = $row->kabkota;
													}
													?>
													<tr>
														<td align="center"><?=$no++?>.</td>
														<td><?=$row->tahun?></td>
														<td><?=$row->provinsi?></td>
														<td><?=$kabkota?></td>
														<td><?=$row->keterangan?></td>
														<td align="right"><?=rupiah($row->nominal)?></td>
														<?php
														if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28) 
														{
															?>
															<td align="center" width="8%">
																<button type="button" class="btn btn-warning btn-xs action-ubah-<?=$row->id?>" title="Ubah Mapping Biaya Transportasi"><i class="fa fa-pencil"></i></button>
																<a onclick="return confirm('Apakah anda yakin data tersebut akan dihapus?')" href="<?php echo site_url();?>espj/admin/mapping_transportasi_delete/<?=base64_encode($row->id)?>" class="btn bg-gradient-danger btn-xs" title="Hapus Data Biaya Paket Meeting"><i class="fa fa-trash"></i></a>
															</td>
															<?php
														}
														?>
													</tr>
													<script type="text/javascript">
														$(document).ready(function () {
															$('.action-ubah-<?=$row->id?>').bind('click', function(e) {
																e.preventDefault();
																mapping_transportasi_add('<?=$row->id?>');
															});	
														});
													</script>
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
				</div>
			</div>
		</div>
	</div>
</section>
<?php echo form_close()?>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		$("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
				'colvis',
				'copyHtml5',
				'csvHtml5',
				'excelHtml5',
				'print'
				],
		});

		$("#datatable2").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
				'colvis',
				'copyHtml5',
				'csvHtml5',
				'excelHtml5',
				'print'
				],
		});

		$("#datatable3").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
				'colvis',
				'copyHtml5',
				'csvHtml5',
				'excelHtml5',
				'print'
				],
		});

		$("#datatable4").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
				'colvis',
				'copyHtml5',
				'csvHtml5',
				'excelHtml5',
				'print'
				],
		});

		$('.select2').select2();

		$('#provinsi_id_asal').on('change', function() {
			var provinsi_id = $(this).val();
			var html = '<option value="ALL">Pilih Semua</option>';
			$.ajax({
				type: "POST",
				url: "<?php echo site_url('/audit/manajemen/get_kabkota') ?>",
				dataType: "json",
				data: {
					tujuan_provinsi_id: provinsi_id
				},
				success: function(json) {
					$.each(json, function(i, value) {
						html += '<option value="' + value.id + '">' + value.nama + '</option>';
					});
					$("#kabkota_id_asal").html(html);
				},
			});
		});

		$('#provinsi_id').on('change', function() {
			var provinsi_id = $(this).val();
			var html = '<option value="ALL">Pilih Semua</option>';
			$.ajax({
				type: "POST",
				url: "<?php echo site_url('/audit/manajemen/get_kabkota') ?>",
				dataType: "json",
				data: {
					tujuan_provinsi_id: provinsi_id
				},
				success: function(json) {
					$.each(json, function(i, value) {
						html += '<option value="' + value.id + '">' + value.nama + '</option>';
					});
					$("#kabkota_id").html(html);
				},
			});
		});

		$('.action-tambah').bind('click', function(e) {
			e.preventDefault();
			mapping_transportasi_add();
		});
	});

	function mapping_transportasi_add(id) {
		$.ajax({
			url: '<?php echo site_url();?>espj/admin/mapping_transportasi_add/'+btoa(id),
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
	}
</script>