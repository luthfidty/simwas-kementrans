<style>
	.img-circle-sm {
		width: 30px;
		height: 30px;
		border-radius: 10px;
		object-fit: cover;
	}

	.card-body.p-0 .table tbody>tr>td:first-of-type, .card-body.p-0 .table tbody>tr>th:first-of-type, .card-body.p-0 .table thead>tr>td:first-of-type, .card-body.p-0 .table thead>tr>th:first-of-type {
		padding-left: 0.3rem;
	}

	.card-body.p-0 .table tbody>tr>td:last-of-type, .card-body.p-0 .table tbody>tr>th:last-of-type, .card-body.p-0 .table thead>tr>td:last-of-type, .card-body.p-0 .table thead>tr>th:last-of-type {
		padding-right: 0.3rem;
	}

	.dnone {
		display: none;
	}
</style>
<div class="row">
	<div class="col-12">
		<div class="card">
			<div id="sort-content"></div>
			<div id="pegawai-content">
				<div class="card-header pb-0">
					<div class="row">
						<div class="col-sm-10">
							<h3 class="card-title fs16"><i class="fa fa-gear"></i> <?=$toolbar_title?></h3>
						</div>
						<div class="col-sm-2">
							<button type="button" class="btn btn-primary add-pegawai p-2 float-end" title="Tambah Data Pegawai"><i class="fa fa-plus me-1"></i> Tambah Baru</button>
						</div>
					</div>
				</div>
				<!-- /.card-header -->
				<div class="nav-align-top nav-tabs-shadow">
					<ul class="nav nav-tabs" role="tablist">
						<li class="nav-item">
						<button
							type="button"
							class="nav-link active"
							role="tab"
							data-bs-toggle="tab"
							data-bs-target="#list-internal"
							aria-controls="list-internal"
							aria-selected="true">
							Internal
						</button>
						</li>
						<li class="nav-item">
						<button
							type="button"
							class="nav-link"
							role="tab"
							data-bs-toggle="tab"
							data-bs-target="#list-eksternal"
							aria-controls="list-eksternal"
							aria-selected="false">
							Eksternal
						</button>
						</li>
					</ul>
					<div class="tab-content shadow-none border">
						<div class="tab-pane fade show active" id="list-internal" role="tabpanel">
							<div class="row d-flex justify-content-end">
								<div class="col-md-6 ms-auto">		
									<div class="row">
										<div class="col-sm-10">
											<button type="button" class="btn btn-primary border border-1 p-2 urutkan-pegawai" title="Mengurutkan Data Pegawai" data-internal="1">
												<i class="mdi mdi-sort me-2"></i> Urutkan Pegawai
											</button>
										</div>
									</div>
								</div>	
								<div class="col-md-6 ms-auto">		
									<div class="row">
										<div class="col-sm-9">
											<?=form_dropdown('satker_id_internal',$list_satker_internal,set_value('satker_id', ''),'', "id='satker_id_internal' class='form-control form-control-sm select2' style='width:100%;'")?>
										</div>
										<div class="col-sm-3">
											<?=form_dropdown('active_internal',$list_active,set_value('active', ''),'', "id='active_internal' class='form-control form-control-sm select2' style='width:100%;'")?>
										</div>
									</div>
								</div>
							</div>
							<div class="table-responsive">
								<div id="space-internal"></div>
							</div>
						</div>
						<div class="tab-pane fade" id="list-eksternal" role="tabpanel">
							<div class="row d-flex justify-content-end">	
								<div class="col-md-6 ms-auto">		
									<div class="row">
										<div class="col-sm-9">
											<?=form_dropdown('satker_id_eksternal',$list_satker_eksternal,set_value('satker_id', ''),'', "id='satker_id_eksternal' class='form-control form-control-sm select2' style='width:100%;'")?>
										</div>
										<div class="col-sm-3">
											<?=form_dropdown('active_eksternal',$list_active,set_value('active', ''),'', "id='active_eksternal' class='form-control form-control-sm select2' style='width:100%;'")?>
										</div>
									</div>
								</div>
							</div>
							<div class="table-responsive">
								<div id="space-eksternal"></div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<div id="activator"></div>
<script type="text/javascript">
	function loadContent(internal, satker_id, active) {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>ewai/master/pegawai_list',
			dataType: 'html',
			data: {
				satker_id: satker_id, 
				internal: internal,
				active: active,
			},
			success: function(html) {
				if (internal == '1') {
					$('#space-internal').html(html);
				} else {
					$('#space-eksternal').html(html);
				}
			}
		});
	}

	function managePegawai(id) {
		$.ajax({
			url: '<?php echo site_url();?>ewai/master/pegawai_add/'+btoa(id),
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

	function activeChecked(id) {
		var exId     = id.split('-');
		var checkBox = document.getElementById(id);
		if (checkBox.checked == true){
			setActive(exId[1], 1);
		} else {
			setActive(exId[1], 0);
		}
	}

	function setActive(id, active) {
		var satker_id_internal = $('#satker_id_internal').val();
		var active_internal    = $('#active_internal').val();
		var satker_id_eksternal = $('#satker_id_eksternal').val();
		var active_eksternal    = $('#active_eksternal').val();

		// var Toast = Swal.mixin({
		// 	toast: true,
		// 	position: 'bottom-end',
		// 	showConfirmButton: false,
		// 	timer: 3000
		// });

		$.ajax({
			url: '<?php echo site_url(); ?>ewai/master/pegawai_active/'+btoa(id)+'/'+btoa(active),
			dataType: 'json',
			success: function (dt) {
				if (dt.status == 'success') 
				{
					showToast(dt.msg, dt.status);

                    loadContent(1, satker_id_internal, active_internal);
					loadContent(0, satker_id_eksternal, active_eksternal);
				}
			}
		});
	}

	function deletePegawai(id) {
		var satker_id_internal 	= $('#satker_id_internal').val();
		var active_internal    	= $('#active_internal').val();
		var satker_id_eksternal = $('#satker_id_eksternal').val();
		var active_eksternal    = $('#active_eksternal').val();

		// var Toast = Swal.mixin({
		// 	toast: true,
		// 	position: 'bottom-end',
		// 	showConfirmButton: false,
		// 	timer: 3000
		// });

		var setuju = confirm('Apakah anda yakin akan menghapus pegawai ini?');
		if(setuju==true) {
			$.ajax({
				type: 'POST',
				url: '<?php echo site_url('ewai/master/pegawai_delete') ?>',
				data: {id: id},
				dataType: 'json',
				success: function (dt) {
					showToast(dt.msg, dt.status);

					if (dt.status == 'success') {
						loadContent(1, satker_id_internal, active_internal);
						loadContent(0, satker_id_eksternal, active_eksternal);
					}
				}
			});
		}
	}

	function loadFormUrutDataPegawai(internal) {
		$.ajax({
			url: '<?php echo site_url();?>ewai/master/pegawai_sort',
			dataType: 'html',
			data: {
				internal: internal
			},
			success: function(dt) {
				$('#sort-content').html(dt);
			}
		});
	}

	$(document).ready(function () {
		loadContent(1, 'ALL', 1);
		loadContent(0, 'ALL', 1);


		$('body').on('click', '.add-pegawai', function(e) {
			managePegawai();
			e.preventDefault();
		});

		$('body').on('click', '.delete-pegawai', function(e) {
			var id = $(this).attr('id');
			deletePegawai(id);
			e.preventDefault();
		});

		$('body').on('click', '.edit-pegawai', function(e) {
			var id = $(this).attr('id');
			managePegawai(id);
			e.preventDefault();
		});

		$('body').on('click', '.detail-pegawai', function(e) {
			var id = $(this).attr('id');
			window.open('<?=site_url()?>profil/dashboard/?id='+id, '_blank');
		});

		$('body').on('change', '#satker_id_internal', function(e) {
			var satker_id_internal = $('#satker_id_internal').val();
			var active_internal    = $('#active_internal').val();
			var satker_id_eksternal = $('#satker_id_eksternal').val();
			var active_eksternal    = $('#active_eksternal').val();
			loadContent(1, satker_id_internal, active_internal);
			loadContent(0, satker_id_eksternal, active_eksternal);
			e.preventDefault();
		});
		
		$('body').on('change', '#active_internal', function(e) {
			var satker_id_internal = $('#satker_id_internal').val();
			var active_internal    = $('#active_internal').val();
			var satker_id_eksternal = $('#satker_id_eksternal').val();
			var active_eksternal    = $('#active_eksternal').val();
			loadContent(1, satker_id_internal, active_internal);
			loadContent(0, satker_id_eksternal, active_eksternal);
			e.preventDefault();
		});

		$('body').on('change', '#satker_id_eksternal', function(e) {
			var satker_id_internal = $('#satker_id_internal').val();
			var active_internal    = $('#active_internal').val();
			var satker_id_eksternal = $('#satker_id_eksternal').val();
			var active_eksternal    = $('#active_eksternal').val();
			loadContent(1, satker_id_internal, active_internal);
			loadContent(0, satker_id_eksternal, active_eksternal);
			e.preventDefault();
		});

		$('body').on('change', '#active_eksternal', function(e) {
			var satker_id_internal = $('#satker_id_internal').val();
			var active_internal    = $('#active_internal').val();
			var satker_id_eksternal = $('#satker_id_eksternal').val();
			var active_eksternal    = $('#active_eksternal').val();
			loadContent(1, satker_id_internal, active_internal);
			loadContent(0, satker_id_eksternal, active_eksternal);
			e.preventDefault();
		});

		$('.urutkan-pegawai').on('click', function() {
			var internal = $(this).data('internal');
			loadFormUrutDataPegawai(internal);
			$('#pegawai-content').hide();
		});
	});
</script>