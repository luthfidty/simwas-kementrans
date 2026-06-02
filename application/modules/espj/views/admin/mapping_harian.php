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
							<label class="col-sm-12 fs14">Provinsi</label>
							<div class="col-sm-12">
								<?= str_replace(array("\r", "\n"), '', form_dropdown('provinsi_id', $list_provinsi, $provinsi_id, '', "id='provinsi_id' class='form-control form-control-sm select2' style='width:100%;'")) ?>
							</div>
						</div>
						<div class="form-group row mb-2">
							<label class="col-sm-12 fs14">Kabupaten / Kota</label>
							<div class="col-sm-12">
								<?= str_replace(array("\r", "\n"), '', form_dropdown('kabkota_id', $list_kabkota, $kabkota_id, '', "id='kabkota_id' class='form-control form-control-sm select2' style='width:100%;'")) ?>
							</div>
						</div>
						<div class="form-group row mb-2">
							<label class="col-sm-12 fs14">Jenis SPJ</label>
							<div class="col-sm-12">
								<?= str_replace(array("\r", "\n"), '', form_dropdown('spj_jenis_id', $list_jenis_spj, $spj_jenis_id, '', "id='spj_jenis_id' class='form-control form-control-sm select2' style='width:100%;'")) ?>
							</div>
						</div>
						<div class="form-group row mb-2">
							<label class="col-sm-12 fs14">Kategori SPJ</label>
							<div class="col-sm-12">
								<?= str_replace(array("\r", "\n"), '', form_dropdown('spj_kategori_id', $list_kategori_spj, $spj_kategori_id, '', "id='spj_kategori_id' class='form-control form-control-sm select2' style='width:100%;'")) ?>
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
								<button type="button" class="btn btn-success btn-sm action-tambah" title="Tambah Mapping Uang Harian"><i class="fa fa-plus"></i> Tambah Baru</button>
								<?php
							}
							?>
						</div>
					</div>
					<div class="card-body">
						<table id="datatable" class="table table-bordered table-sm fs14">
							<thead>
								<tr>
									<th align="center" width="1%">No</th>
									<th>Tahun</th>
									<th>Provinsi</th>
									<th>Kabupaten/Kota</th>
									<th>Jenis SPJ</th>
									<th>Kategori SPJ</th>
									<th>Nominal</th>
									<?php
									if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28) 
									{
										?>
										<th>Aksi</th>
										<?php
									}
									?>
								</tr>
							</thead>
							<tbody>
								<?php
								$no = 1;
								foreach ($result as $row) 
								{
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
										<td><?=ucwords(strtolower($row->jenis_spj))?></td>
										<td><?=ucwords(strtolower($row->kategori_spj))?></td>
										<td align="right"><?=rupiah($row->nominal)?></td>
										<?php
										if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15 || $this->auth->role_id() == 27 || $this->auth->role_id() == 28) 
										{
											?>
											<td align="center" width="2%">
												<button type="button" class="btn btn-warning btn-xs action-ubah-<?=$row->id?>" title="Ubah Mapping Uang Harian"><i class="fa fa-pencil"></i></button>
												<a onclick="return confirm('Apakah anda yakin data tersebut akan dihapus?')" href="<?php echo site_url();?>espj/admin/mapping_harian_delete/<?=base64_encode($row->id)?>" class="btn bg-gradient-danger btn-xs" title="Hapus Data Mapping Uang Harian"><i class="fa fa-trash"></i></a>
											</td>
											<?php
										}
										?>
									</tr>
									<script type="text/javascript">
										$(document).ready(function () {
											$('.action-ubah-<?=$row->id?>').bind('click', function(e) {
												e.preventDefault();
												mapping_harian_add('<?=$row->id?>');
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
</section>
<?php echo form_close()?>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		$("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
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

		$('#spj_jenis_id').on('change', function() {
			var spj_jenis_id = $(this).val();
			var html = '<option value="ALL">Pilih Semua</option>';
			$.ajax({
				type: "POST",
				url: "<?php echo site_url('/espj/admin/get_kategori_spj') ?>",
				dataType: "json",
				data: {
					spj_jenis_id: spj_jenis_id
				},
				success: function(json) {
					$.each(json, function(i, value) {
						html += '<option value="' + value.id + '">' + value.nama + '</option>';
					});
					$("#spj_kategori_id").html(html);
				},
			});
		});

		$('.action-tambah').bind('click', function(e) {
			e.preventDefault();
			mapping_harian_add();
		});
	});

	function mapping_harian_add(id) {
		$.ajax({
			url: '<?php echo site_url();?>espj/admin/mapping_harian_add/'+btoa(id),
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