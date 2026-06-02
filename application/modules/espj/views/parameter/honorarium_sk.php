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
					</div>
					<div class="card-footer">
						<button type="submit" class="btn btn-primary btn-sm btn-block" name="cari" value="cari">Search</button>
					</div>
				</div>
			</div>
			<div class="col-sm-9">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-gear"></i> <?=$toolbar_title?></h3>
						<div class="card-tools">
							<button type="button" class="btn btn-success btn-sm action-manage" id="" title="Tambah Data Master Honorarium SK"><i class="fa fa-plus"></i> Tambah Baru</button>
						</div>
					</div>
					<div class="card-body">
						<table id="datatable" class="table table-bordered table-sm fs14">
							<thead>
								<tr>
									<th align="center" width="1%">No</th>
									<th>Tahun</th>
									<th>Jabatan</th>
									<th>Tarif</th>
									<th>Aksi</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$no = 1;
								foreach ($result as $row) 
								{
									?>
									<tr>
										<td align="center"><?=$no++?>.</td>
										<td><?=$row->tahun?></td>
										<td width="60%"><?=$row->sk_jabatan_nama?></td>
										<td align="right"><?=rupiah($row->tarif)?></td>
										<td align="center" width="2%">
											<button type="button" class="btn btn-warning btn-xs action-manage" id="<?=$row->id?>" title="Ubah Data Master Honorarium SK"><i class="fa fa-pencil"></i></button>
											<a onclick="return confirm('Apakah anda yakin data tersebut akan dihapus?')" href="<?php echo site_url();?>espj/parameter/honorarium_sk_delete/<?=base64_encode($row->id)?>" class="btn bg-gradient-danger btn-xs" title="Hapus Data Data Master Honorarium SK"><i class="fa fa-trash"></i></a>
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

		$('.action-manage').bind('click', function(e) {
			e.preventDefault();
            var id = $(this).attr('id');
			honorarium_sk_add(id);
		});
	});

	function honorarium_sk_add(id) {
		$.ajax({
			url: '<?php echo site_url();?>espj/parameter/honorarium_sk_add/'+btoa(id),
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