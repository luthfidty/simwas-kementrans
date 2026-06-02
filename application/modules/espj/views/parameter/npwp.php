<section class="content ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-gear"></i> <?=$toolbar_title?></h3>
						<div class="card-tools">
							<button type="button" class="btn btn-success btn-sm action-manage" title="Tambah Data"><i class="fa fa-plus"></i> Tambah Baru</button>
						</div>
					</div>
					<div class="card-body">
						<table id="datatable" class="table table-bordered table-sm fs14">
							<thead>
								<tr>
									<th align="center" width="1%">No</th>
									<th>Nama Pegawai</th>
									<th>Nomor NPWP</th>
									<th>Aksi</th>
								</tr>
							</thead>
							<tbody>
								<?php $no=1; foreach ($result as $row) { ?>
								<tr>
									<td align="center"><?=$no++?>.</td>
									<td><?=$row->pegawai_nama ?? '-'?></td>
									<td><?=$row->npwp_no ?? '-'?></td>
									<td align="center" width="12%">
										<button type="button" class="btn btn-default btn-xs action-edit" id="<?=$row->id?>" title="Ubah"><i class="fa fa-pencil"></i></button>
										<a onclick="return confirm('Apakah anda yakin data tersebut akan dihapus?')" href="<?php echo site_url();?>espj/parameter/npwp_delete/<?=base64_encode($row->id)?>" class="btn bg-gradient-danger btn-xs" title="Hapus Data NPWP"><i class="fa fa-trash"></i></a>
									</td>
								</tr>
								<?php } ?>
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
$(document).ready(function () {
	$("#datatable").dataTable({
		"dom": '<"dt-buttons"Bfli>rtp',
		"pageLength": 25,
		"responsive": true,
		"autoWidth": false,
		"fixedHeader": true,
		"buttons": ['colvis','copyHtml5','csvHtml5','excelHtml5','print'],
	});
	$('.select2').select2();
	$('body').on('click', '.action-manage', function() {
		$.ajax({
			url: '<?php echo site_url(); ?>espj/parameter/npwp_add/'+btoa(''),
			dataType: 'html',
			beforeSend: function() {
				$.blockUI({ css: { border: 'none', backgroundColor: '#000', '-webkit-border-radius': '10px', '-moz-border-radius': '10px', opacity: .5, color: '#fff' } });
			},
			success: function (data) {
				setTimeout(function(){ $.unblockUI(); $('#activator').html(data); }, 500);
			}
		});
	});
	$('body').on('click', '.action-edit', function() {
		var id = $(this).attr('id');
		$.ajax({
			url: '<?php echo site_url(); ?>espj/parameter/npwp_add/'+btoa(id),
			dataType: 'html',
			beforeSend: function() {
				$.blockUI({ css: { border: 'none', backgroundColor: '#000', '-webkit-border-radius': '10px', '-moz-border-radius': '10px', opacity: .5, color: '#fff' } });
			},
			success: function (data) {
				setTimeout(function(){ $.unblockUI(); $('#activator').html(data); }, 500);
			}
		});
	});
	$('body').on('click', '.action-delete', function() {
		var id = $(this).attr('id');
		Swal.fire({
			title: 'Hapus data ini?',
			icon: 'warning',
			showCancelButton: true,
			confirmButtonText: 'Ya, hapus',
			cancelButtonText: 'Batal'
		}).then((result) => {
			if (result.isConfirmed) {
				$.ajax({
					url: '<?php echo site_url(); ?>espj/parameter/npwp_delete/'+btoa(id),
					dataType: 'json',
					beforeSend: function() { $.blockUI({ css: { border: 'none', backgroundColor: '#000', '-webkit-border-radius': '10px', '-moz-border-radius': '10px', opacity: .5, color: '#fff' } }); },
					success: function (data) {
						setTimeout(function(){ $.unblockUI(); location.reload(); }, 500);
					}
				});
			}
		});
	});
});
</script>
