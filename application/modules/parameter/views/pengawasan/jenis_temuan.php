<div id="floatmenu" class="label label-inverse">  
	<button type="button" class="btn btn-block bg-gradient-navy action-tambah" title="Tambah Data Jenis Temuan" data-toggle="modal" data-target="#modal-default"><i class="fa fa-plus"></i></button>
</div>

<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-list-alt"></i> <?=$toolbar_title?></h3>
					</div>
					<!-- /.card-header -->
					<div class="card-body">
						<table id="datatable" class="table table-bordered table-striped">
							<thead>
								<tr class="tb-header-bg">
									<td align="center" width="1%">No</td>
									<td>Kelompok Temuan</td>
									<td>Sub Kelompok Temuan</td>
									<td>Kode Jenis Temuan</td>
									<td>Jenis Temuan</td>
                                    <td align="center">Kategori</td>
                                    <td align="center">Aksi</td>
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
										<td><?=$row->kelompok_temuan?></td>
										<td><?=$row->kelompok_sub_temuan?></td>
										<td><?=$row->kode?></td>
										<td><?=$row->nama?></td>
                                        <td align="center">
                                            <span class="badge <?= ($row->kategori == 'INTERNAL') ? 'badge-info' : 'badge-primary' ?>"><?=$row->kategori?></span>
                                        </td>
                                        <td width="15%" align="center">
											<a class="btn bg-gradient-warning action-ubah-<?=$row->id?> btn-xs" title="Ubah Data Jenis Temuan"><i class="fa fa-edit"></i> Ubah</a>
											<a onclick="return confirm('Apakah anda yakin data tersebut akan dihapus?')" href="<?php echo site_url();?>parameter/pengawasan/jenis_temuan_delete/<?=$row->id?>" class="btn bg-gradient-danger btn-xs" title="Hapus Data Jenis Temuan"><i class="fa fa-times"></i> Hapus</a>
										</td>
									</tr>
									<script type="text/javascript">
										$(document).ready(function () {
											$('.action-ubah-<?=$row->id?>').bind('click', function(e) {
												$.ajax({
													url: '<?php echo site_url();?>parameter/pengawasan/jenis_temuan_edit/'+<?=$row->id?>,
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
<div id="activator"></div>
<script type="text/javascript">
	var oTable;
	$(document).ready(function () {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('.swalDefaultSuccess').click(function() {
			Toast.fire({
				icon: 'success',
				title: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
			})
		});

		oTable = $("#datatable").dataTable({
			"responsive": true,
			"autoWidth": false,
		});

		$('.action-tambah').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url();?>parameter/pengawasan/jenis_temuan_add',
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
		});	
	});
</script>