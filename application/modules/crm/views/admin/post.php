<style>
	.img-circle-sm {
		width: 30px;height: 30px;border-radius: 10px;
		object-fit: cover;
	}
</style>
<section class="content ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<div class="card shadow-none border">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fas fa-globe"></i> <?=$toolbar_title?></h3>
                        <div class="card-tools">
                            <a href="<?=site_url()?>crm/admin/post_manage" class="btn btn-success btn-sm" title="Tambah Postingan"><i class="fa fa-plus"></i> Tambah Baru</a>
                        </div>
					</div>
					<div class="card-body p-0">
						<div class="card card-primary card-outline card-outline-tabs fs14 ffRoboto shadow-none mb-0">
							<div class="card-header p-0 border-bottom-0">
								<ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
									<li class="nav-item">
										<a class="nav-link active" id="custom-berita-tab" data-toggle="pill" href="#custom-berita" role="tab" aria-controls="custom-berita" aria-selected="true">BERITA</a>
									</li>
									<li class="nav-item">
										<a class="nav-link" id="custom-pengumuman-tab" data-toggle="pill" href="#custom-pengumuman" role="tab" aria-controls="custom-pengumuman" aria-selected="false">PENGUMUMAN</a>
									</li>
									<li class="nav-item">
										<a class="nav-link" id="custom-perubahan-tab" data-toggle="pill" href="#custom-perubahan" role="tab" aria-controls="custom-perubahan" aria-selected="false">LOG PERUBAHAN</a>
									</li>
								</ul>
							</div>
							<div class="card-body">
								<div class="tab-content" id="custom-tabs-four-tabContent">
									<div class="tab-pane fade show active" id="custom-berita" role="tabpanel" aria-labelledby="custom-berita-tab">
										<table id="datatable-berita" class="table table-bordered table-sm fs14">
											<thead>
												<tr>
													<th align="center" width="1%">No</th>
													<th>Thumbnail</th>
													<th>Judul</th>
													<th>Author</th>
													<th>Tanggal Publish</th>
													<th>Tanggal Expired</th>
													<th>Views</th>
													<th>Pop Up</th>
													<th>Status</th>
													<th>Aksi</th>
												</tr>
											</thead>
											<tbody>
												<?php
												$no = 1;
												foreach ($result_berita as $row)
												{
													$thumbnail = $this->crm_posts_model->get_list_posts_file($row->id, 1);
													$views     = $this->crm_posts_model->get_list_posts_view($row->id);
													?>
													<tr>
														<td align="center"><?=$no++?>.</td>
														<td width="1%" align="center">
															<?php
															if ($thumbnail) {
																?>
																<img src="<?php echo base_url(); ?>uploads/lampiran/posts/<?=$thumbnail[0]->file_pendukung?>" style="width:200px;">
																<?php
															} else {
																?>
																<img src="<?php echo base_url(); ?>uploads/no-image.jpg" style="width:150px;">
																<?php
															}
															?>
														</td>
														<td width="30%">
															<?=$row->title?>
														</td>
														<td><?=$row->author_name?></td>
														<td><?=$row->published_at?></td>
														<td align="center"><?php if ($row->expired_at == null) { echo '-'; } else { echo $row->expired_at;} ?></td>
														<td align="center" width="1%"><b class="open-views cpointer" id="<?=$row->id?>"><?=COUNT($views)?></b></td>
														<td align="center">
															<?php if ($row->popup == 0) {
																echo '<span class="badge badge-secondary fs12">TIDAK</span>';
															} else {
																echo '<span class="badge badge-success fs12">YA</span>';
															} 
															?>
														</td>
														<td align="center">
															<?php if ($row->status == 0) {
																echo '<span class="badge badge-secondary fs12">DRAFT</span>';
															} else {
																echo '<span class="badge badge-success fs12">PUBLISHED</span>';
															} 
															?>
														</td>
														<td align="center" width="10%">
															<div class="btn-group">
																<button type="button" class="btn btn-default btn-sm"><i class="ion-android-settings"></i> Action</button>
																<button type="button" class="btn btn-default dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
																	<span class="sr-only">Toggle Dropdown</span>
																	<div class="dropdown-menu" role="menu">
																		<a class="dropdown-item hr-dash fs14 fw200 action-thumbnail" id="<?=$row->id?>" title="Set Thumbnail"><i class="fa fa-image mr-2"></i>Set Thumbnail</a>
																		<a class="dropdown-item hr-dash fs14 fw200 action-manage" id="<?=$row->id?>" title="Manage Konten"><i class="fa fa-pencil mr-2"></i> Manage Konten</a>
																		<a class="dropdown-item hr-dash fs14 fw200 action-preview" id="<?=$row->id?>" title="Preview Konten"><i class="fa fa-search mr-2"></i> Preview Konten</a>
																		<a class="dropdown-item hr-dash fs14 fw200 action-delete" id="<?=$row->id?>" title="Hapus Konten"><i class="fa fa-trash text-danger mr-2"></i> Hapus Konten</a>
																	</div>
																</button>
															</div>
														</td>
													</tr>
													<?php
												}
												?>
											</tbody>
										</table>
									</div>
									<div class="tab-pane fade" id="custom-pengumuman" role="tabpanel" aria-labelledby="custom-pengumuman-tab">
										<table id="datatable-pengumuman" class="table table-bordered table-sm fs14">
											<thead>
												<tr>
													<th align="center" width="1%">No</th>
													<th>Thumbnail</th>
													<th>Judul</th>
													<th>Author</th>
													<th>Tanggal Publish</th>
													<th>Tanggal Expired</th>
													<th>Views</th>
													<th>Pop Up</th>
													<th>Status</th>
													<th>Aksi</th>
												</tr>
											</thead>
											<tbody>
												<?php
												$no = 1;
												foreach ($result_pengumuman as $row)
												{
													$thumbnail = $this->crm_posts_model->get_list_posts_file($row->id, 1);
													$views     = $this->crm_posts_model->get_list_posts_view($row->id);
													?>
													<tr>
														<td align="center"><?=$no++?>.</td>
														<td width="1%" align="center">
															<?php
															if ($thumbnail) {
																?>
																<img src="<?php echo base_url(); ?>uploads/lampiran/posts/<?=$thumbnail[0]->file_pendukung?>" style="width:200px;">
																<?php
															} else {
																?>
																<img src="<?php echo base_url(); ?>uploads/no-image.jpg" style="width:150px;">
																<?php
															}
															?>
														</td>
														<td width="30%">
															<?=$row->title?>
														</td>
														<td><?=$row->author_name?></td>
														<td><?=$row->published_at?></td>
														<td align="center"><?php if ($row->expired_at == null) { echo '-'; } else { echo $row->expired_at;} ?></td>
														<td align="center" width="1%"><b class="open-views cpointer" id="<?=$row->id?>"><?=COUNT($views)?></b></td>
														<td align="center">
															<?php if ($row->popup == 0) {
																echo '<span class="badge badge-secondary fs12">TIDAK</span>';
															} else {
																echo '<span class="badge badge-success fs12">YA</span>';
															} 
															?>
														</td>
														<td align="center">
															<?php if ($row->status == 0) {
																echo '<span class="badge badge-secondary fs12">DRAFT</span>';
															} else {
																echo '<span class="badge badge-success fs12">PUBLISHED</span>';
															} 
															?>
														</td>
														<td align="center" width="10%">
															<div class="btn-group">
																<button type="button" class="btn btn-default btn-sm"><i class="ion-android-settings"></i> Action</button>
																<button type="button" class="btn btn-default dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
																	<span class="sr-only">Toggle Dropdown</span>
																	<div class="dropdown-menu" role="menu">
																		<a class="dropdown-item hr-dash fs14 fw200 action-thumbnail" id="<?=$row->id?>" title="Set Thumbnail"><i class="fa fa-image mr-2"></i>Set Thumbnail</a>
																		<a class="dropdown-item hr-dash fs14 fw200 action-manage" id="<?=$row->id?>" title="Manage Konten"><i class="fa fa-pencil mr-2"></i> Manage Konten</a>
																		<a class="dropdown-item hr-dash fs14 fw200 action-preview" id="<?=$row->id?>" title="Preview Konten"><i class="fa fa-search mr-2"></i> Preview Konten</a>
																		<a class="dropdown-item hr-dash fs14 fw200 action-delete" id="<?=$row->id?>" title="Hapus Konten"><i class="fa fa-trash text-danger mr-2"></i> Hapus Konten</a>
																	</div>
																</button>
															</div>
														</td>
													</tr>
													<?php
												}
												?>
											</tbody>
										</table>
									</div>
									<div class="tab-pane fade" id="custom-perubahan" role="tabpanel" aria-labelledby="custom-perubahan-tab">
										<table id="datatable-perubahan" class="table table-bordered table-sm fs14">
											<thead>
												<tr>
													<th align="center" width="1%">No</th>
													<th>Judul</th>
													<th>Author</th>
													<th>Tanggal Publish</th>
													<th>Views</th>
													<th>Pop Up</th>
													<th>Status</th>
													<th>Aksi</th>
												</tr>
											</thead>
											<tbody>
												<?php
												$no = 1;
												foreach ($result_perubahan as $row)
												{
													$views = $this->crm_posts_model->get_list_posts_view($row->id);
													?>
													<tr>
														<td align="center"><?=$no++?>.</td>
														<td width="30%">
															<?=$row->title?>
														</td>
														<td><?=$row->author_name?></td>
														<td><?=$row->published_at?></td>
														<td align="center" width="1%"><b class="open-views cpointer" id="<?=$row->id?>"><?=COUNT($views)?></b></td>
														<td align="center">
															<?php if ($row->popup == 0) {
																echo '<span class="badge badge-secondary fs12">TIDAK</span>';
															} else {
																echo '<span class="badge badge-success fs12">YA</span>';
															} 
															?>
														</td>
														<td align="center">
															<?php if ($row->status == 0) {
																echo '<span class="badge badge-secondary fs12">DRAFT</span>';
															} else {
																echo '<span class="badge badge-success fs12">PUBLISHED</span>';
															} 
															?>
														</td>
														<td align="center" width="10%">
															<div class="btn-group">
																<button type="button" class="btn btn-default btn-sm"><i class="ion-android-settings"></i> Action</button>
																<button type="button" class="btn btn-default dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
																	<span class="sr-only">Toggle Dropdown</span>
																	<div class="dropdown-menu" role="menu">
																		<a class="dropdown-item hr-dash fs14 fw200 action-manage" id="<?=$row->id?>" title="Manage Konten"><i class="fa fa-pencil mr-2"></i> Manage Konten</a>
																		<a class="dropdown-item hr-dash fs14 fw200 action-preview" id="<?=$row->id?>" title="Preview Konten"><i class="fa fa-search mr-2"></i> Preview Konten</a>
																		<a class="dropdown-item hr-dash fs14 fw200 action-delete" id="<?=$row->id?>" title="Hapus Konten"><i class="fa fa-trash text-danger mr-2"></i> Hapus Konten</a>
																	</div>
																</button>
															</div>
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
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		$("#datatable-berita").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"pageLength": 50,
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
				'colvis',
				],
		});

		$("#datatable-pengumuman").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"pageLength": 50,
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
				'colvis',
				],
		});

		$("#datatable-perubahan").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"pageLength": 50,
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
				'colvis',
				],
		});

        $('.action-manage').bind('click', function(e) {
			e.preventDefault();
			var id = $(this).attr('id');
            window.location.href = "<?=site_url()?>crm/admin/post_manage/"+btoa(id);
		});

        $('.action-delete').bind('click', function(e) {
			e.preventDefault();
			var id = $(this).attr('id');
            var setuju = confirm('Apakah anda yakin konten ini akan dihapus?');
			if (setuju == true) {
                window.location.href = "<?=site_url()?>crm/admin/post_delete/"+btoa(id);
            }
		});

        $('.action-preview').bind('click', function(e) {
			e.preventDefault();
			var id = $(this).attr('id');
			$.ajax({
				url: '<?php echo site_url();?>crm/admin/post_preview/'+btoa(id),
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

		$('.open-views').bind('click', function(e) {
			e.preventDefault();
			var id = $(this).attr('id');
			$.ajax({
				url: '<?php echo site_url();?>crm/admin/post_view/'+btoa(id),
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

        $('.action-thumbnail').bind('click', function(e) {
			e.preventDefault();
			var id = $(this).attr('id');
			$.ajax({
				url: '<?php echo site_url();?>crm/admin/post_thumbnail/'+btoa(id),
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
