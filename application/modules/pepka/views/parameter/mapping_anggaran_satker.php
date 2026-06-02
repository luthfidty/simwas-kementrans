<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
<section class="content ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<div class="card border shadow-none">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-filter"></i> Filter</h3>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-sm-3">
								<div class="form-group row mb-0">
									<label class="col-sm-12 fs14">Tahun</label>
									<div class="col-sm-12">
										<?= str_replace(array("\r", "\n"), '', form_dropdown('tahun', $list_tahun, $tahun, '', "id='tahun' class='form-control form-control-sm select2' style='width:100%;'")) ?>
									</div>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group row mb-0">
									<label class="col-sm-12 fs14">Satuan Kerja</label>
									<div class="col-sm-12">
										<?= str_replace(array("\r", "\n"), '', form_dropdown('pelaksana_id', $list_pelaksana, $pelaksana_id, '', "id='pelaksana_id' class='form-control form-control-sm select2' style='width:100%;'")) ?>
									</div>
								</div>
							</div>
							<div class="col-sm-1">
								<div class="form-group row mb-0">
									<label class="col-sm-12 fs14">&nbsp;</label>
									<div class="col-sm-12">
										<button type="submit" class="btn btn-default btn-sm btn-block" name="cari" value="cari">Cari</button>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-sm-12">
				<div class="card border shadow-none">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-file-o"></i> <?=$toolbar_title?></h3>
						<div class="card-tools">
							<?php
							if ($this->auth->role_id() == 1 || $this->auth->role_id() == 3) {
								?>
								<button type="button" class="btn btn-success btn-sm action-tambah" title="Tambah Mapping Anggaran Satker"><i class="fa fa-plus"></i> Tambah Baru</button>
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
									<th>Satuan Kerja</th>
									<th>Kode Program</th>
									<th>Kode Kegiatan</th>
									<th>Kode KRO</th>
									<th>Kode RO</th>
									<?php
									if ($this->auth->role_id() == 1 || $this->auth->role_id() == 3) {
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
								foreach ($result as $row) {
									?>
									<tr>
										<td align="center"><?=$no++?>.</td>
										<td><?=$row->tahun?></td>
										<td><?=$row->satuan_kerja?></td>
										<td><?=$row->kode_program?></td>
										<td><?=$row->kode_kegiatan?></td>
										<td><?=$row->kode_output?></td>
										<td><?=$row->kode_suboutput?></td>
										<?php
										if ($this->auth->role_id() == 1 || $this->auth->role_id() == 3) {
											?>
											<td align="center" width="2%">
												<button type="button" class="btn btn-warning btn-xs action-ubah" id="<?=$row->id?>" title="Ubah Mapping Anggaran Satker"><i class="fa fa-pencil"></i></button>
												<a onclick="return confirm('Apakah anda yakin data tersebut akan dihapus?')" href="<?php echo site_url();?>pepka/parameter/mapping_anggaran_satker_delete/<?=base64_encode($row->id)?>" class="btn bg-gradient-danger btn-xs" title="Hapus Data Mapping Anggaran Satker"><i class="fa fa-trash"></i></a>
											</td>
											<?php
										}
										?>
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
			"pageLength": 50,
			"buttons": [
				'colvis',
				'copyHtml5',
				'csvHtml5',
				'excelHtml5',
				'print'
				],
		});

		$('.select2').select2();

		$('.action-tambah').bind('click', function(e) {
			e.preventDefault();
			mapping_anggaran_satker_add();
		});

		$('.action-ubah').bind('click', function(e) {
			e.preventDefault();
			var id = $(this).attr('id');
			mapping_anggaran_satker_add(id);
		});	
	});

	function mapping_anggaran_satker_add(id) {
		$.ajax({
			url: '<?php echo site_url();?>pepka/parameter/mapping_anggaran_satker_add/'+btoa(id),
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