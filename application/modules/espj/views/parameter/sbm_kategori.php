<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
<section class="content ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-6">
				<div class="card shadow-none border">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-gear"></i> <?=$toolbar_title?></h3>
						<div class="card-tools">
							<button type="button" class="btn btn-success btn-sm action-tambah" title="Tambah Data Master Komponen SBM"><i class="fa fa-plus"></i> Tambah Baru</button>
						</div>
					</div>
					<div class="card-body">
						<table id="datatable" class="table table-bordered table-sm fs14">
							<thead>
								<tr>
									<th align="center" width="1%">No</th>
									<th>Nama</th>
									<th>Plan</th>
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
										<td width="60%"><?=$row->nama?></td>
										<td width="5%" align="center"><?php if ($row->plan == 1) { echo '<i class="fa fa-check-square text-success"></i>'; } else { echo '-'; } ?></td>
										<td align="center" width="2%">
											<button type="button" class="btn btn-warning btn-xs action-ubah" id="<?=$row->id?>" title="Ubah Data Master Komponen SBM"><i class="fa fa-pencil"></i></button>
											<a onclick="return confirm('Apakah anda yakin data tersebut akan dihapus?')" href="<?php echo site_url();?>espj/parameter/sbm_kategori_delete/<?=base64_encode($row->id)?>" class="btn bg-gradient-danger btn-xs" title="Hapus Data Data Master Komponen SBM"><i class="fa fa-trash"></i></a>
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

            <div class="col-sm-6">
				<div class="card shadow-none border">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-gear"></i> <?=$toolbar_title?> Rinci</h3>
						<div class="card-tools">
							<button type="button" class="btn btn-success btn-sm action-tambah-detail" title="Tambah Data Master Komponen SBM Rinci"><i class="fa fa-plus"></i> Tambah Baru</button>
						</div>
					</div>
					<div class="card-body">
						<table id="datatable2" class="table table-bordered table-sm fs14">
							<thead>
								<tr>
									<th align="center" width="1%">No</th>
									<th>Komponen SBM</th>
									<th>Nama</th>
									<th>Aksi</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$no = 1;
								foreach ($result_detail as $row) 
								{
									?>
									<tr>
										<td align="center"><?=$no++?>.</td>
										<td width="30%"><?=$row->sbm_kategori_nama?></td>
										<td><?=$row->nama?></td>
										<td align="center" width="2%">
											<button type="button" class="btn btn-warning btn-xs action-ubah-detail" id="<?=$row->id?>" title="Ubah Data Master Komponen SBM Rinci"><i class="fa fa-pencil"></i></button>
											<a onclick="return confirm('Apakah anda yakin data tersebut akan dihapus?')" href="<?php echo site_url();?>espj/parameter/sbm_kategori_detail_delete/<?=base64_encode($row->id)?>" class="btn bg-gradient-danger btn-xs" title="Hapus Data Data Master Komponen SBM Rinci"><i class="fa fa-trash"></i></a>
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

        $("#datatable2").dataTable({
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

		$('.action-tambah').bind('click', function(e) {
			e.preventDefault();
			sbm_kategori_add();
		});

        $('.action-tambah-detail').bind('click', function(e) {
			e.preventDefault();
			sbm_kategori_detail_add();
		});

        $('.action-ubah').bind('click', function(e) {
            e.preventDefault();
            var id = $(this).attr('id');
            sbm_kategori_add(id);
        });	

        $('.action-ubah-detail').bind('click', function(e) {
            e.preventDefault();
            var id = $(this).attr('id');
            sbm_kategori_detail_add(id);
        });	
	});

	function sbm_kategori_add(id) {
		$.ajax({
			url: '<?php echo site_url();?>espj/parameter/sbm_kategori_add/'+btoa(id),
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

    function sbm_kategori_detail_add(id) {
		$.ajax({
			url: '<?php echo site_url();?>espj/parameter/sbm_kategori_detail_add/'+btoa(id),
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