<style type="text/css">
.select2-container--default .select2-selection--multiple .select2-selection__choice {
    background-color: #43a047;
    border: 1px solid #1b5e20;
}
.select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
    color: #fff;
}
.select2-container--default .select2-results__option[aria-selected=true] {
		background-color: #5897fb;
    color: white;
}
.select2-results__option[aria-selected] {
    border-top: 0.5px solid #ccc;
}
p {
    margin-bottom: 0rem;
}
table.fixedHeader-floating.no-footer {
    font-family: 'Roboto';
}
.dnone {
	display: none;
}
.morecontent span {
    display: none;
}
.morelink {
    display: block;
}
.cpointer {
	cursor: pointer;
}
</style>
<section class="content ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
        <div class="card card-primary card-outline card-tabs fs14">
          <div class="card-header p-0 pt-1 border-bottom-0">
            <ul class="nav nav-tabs" id="custom-tabs-three-tab" role="tablist">
              <li class="nav-item">
              <a class="nav-link active" id="unsur-tab" data-toggle="pill" href="#unsur" role="tab" aria-controls="unsur" aria-selected="true">Unsur</a>
              </li>
              <li class="nav-item">
              <a class="nav-link" id="unsur-sub-tab" data-toggle="pill" href="#unsur-sub" role="tab" aria-controls="unsur-sub" aria-selected="false">Sub Unsur</a>
              </li>
              <li class="nav-item">
              <a class="nav-link" id="unsur-sub-butir-tab" data-toggle="pill" href="#unsur-sub-butir" role="tab" aria-controls="unsur-sub-butir" aria-selected="false">Butir Kegiatan</a>
              </li>
              <li class="nav-item">
              <a class="nav-link" id="satuan-output-tab" data-toggle="pill" href="#satuan-output" role="tab" aria-controls="satuan-output" aria-selected="false">Satuan Output</a>
              </li>
            </ul>
          </div>
          <div class="card-body">
            <div class="tab-content" id="custom-tabs-three-tabContent">
              <div class="tab-pane fade show active" id="unsur" role="tabpanel" aria-labelledby="unsur-tab">
                <button type="button" class="btn btn-success btn-sm unsur-add float-right ml-4" title="Tambah Parameter Unsur"><i class="fa fa-plus"></i> Tambah Baru</button>
                <div id="unsur-list"></div>
              </div>
              <div class="tab-pane fade" id="unsur-sub" role="tabpanel" aria-labelledby="unsur-sub-tab">
                <button type="button" class="btn btn-success btn-sm unsur-sub-add float-right ml-4" title="Tambah Parameter Sub Unsur"><i class="fa fa-plus"></i> Tambah Baru</button>
                <div id="unsur-sub-list"></div>
              </div>
              <div class="tab-pane fade" id="unsur-sub-butir" role="tabpanel" aria-labelledby="unsur-sub-butir-tab">
								<div class="float-right" id="space-filter">
									<div class="row">
										<?=form_dropdown('jabatan_id',$list_jabatan,set_value('jabatan_id',isset($default['jabatan_id']) ? $default['jabatan_id'] : 'ALL'),'', "id='filter_jabatan_id' class='form-control form-control-sm ml-4' style='width:auto;'")?>
										<button type="button" class="btn btn-primary btn-sm unsur-sub-butir-mapping ml-2" title="Mapping Butir Kegiatan"><i class="fa fa-exchange"></i> Mapping</button>
										<button type="button" class="btn btn-default btn-sm unsur-sub-butir-refresh ml-2" title="Muat Ulang"><i class="fa fa-refresh"></i> Muat Ulang</button>
										<button type="button" class="btn btn-success btn-sm unsur-sub-butir-add mx-2" title="Tambah Parameter Butir Kegiatan"><i class="fa fa-plus"></i> Tambah Baru</button>
									</div>
								</div>
								<div class="row float-right dnone" id="space-mapping">
									<div class="row">
										<?=form_dropdown('jabatan_id',$list_jabatan,set_value('jabatan_id',isset($default['jabatan_id']) ? $default['jabatan_id'] : 'ALL'),'', "id='filter_mapping_jabatan_id' class='form-control form-control-sm ml-4' style='width:auto;'")?>
										<button type="button" class="btn btn-default btn-sm unsur-sub-butir-mapping-back ml-2" title="Kembali"><i class="fa fa-arrow-circle-left"></i> Kembali</button>
										<button type="button" class="btn btn-default btn-sm unsur-sub-butir-mapping-refresh mx-2" title="Muat Ulang"><i class="fa fa-refresh"></i> Muat Ulang</button>
									</div>
								</div>
                <div id="unsur-sub-butir-list" style="overflow:auto;width:100%;"></div>
              </div>
              <div class="tab-pane fade" id="satuan-output" role="tabpanel" aria-labelledby="satuan-output-tab">
                <button type="button" class="btn btn-success btn-sm satuan-output-add float-right ml-4" title="Tambah Parameter Satuan Output"><i class="fa fa-plus"></i> Tambah Baru</button>
                <div id="satuan-output-list"></div>
              </div>
            </div>
          </div>
        </div>
			</div>
		</div>
	</div>
</section>
<div class="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
    unsur_list();
    unsur_sub_list();
		unsur_sub_butir_list('ALL');
    satuan_output_list();

		$('.select2').select2();

		// Unsur
		$('body').on('click', '.unsur-add', function() {
			unsur_add();
		});

		$('body').on('click', '.unsur-edit', function() {
			var id = $(this).attr("id");
			unsur_add(id);
		});

		$('body').on('click', '.unsur-delete', function() {
			var id = $(this).attr("id");
			unsur_delete(id);
		});

		// Sub Unsur
		$('body').on('click', '.unsur-sub-add', function() {
			unsur_sub_add();
		});

		$('body').on('click', '.unsur-sub-edit', function() {
			var id = $(this).attr("id");
			unsur_sub_add(id);
		});

		$('body').on('click', '.unsur-sub-delete', function() {
			var id = $(this).attr("id");
			unsur_sub_delete(id);
		});

		// Butir Kegiatan
		$('body').on('click', '.unsur-sub-butir-add', function() {
			unsur_sub_butir_add();
		});

		$('body').on('click', '.unsur-sub-butir-edit', function() {
			var id = $(this).attr("id");
			unsur_sub_butir_add(id);
		});

		$('body').on('click', '.unsur-sub-butir-delete', function() {
			var id = $(this).attr("id");
			unsur_sub_butir_delete(id);
		});

		$('body').on('click', '.unsur-sub-butir-refresh', function() {
			var jabatan_id = $('#filter_jabatan_id').val();
			unsur_sub_butir_list(jabatan_id);
		});

		$('body').on('change', '#filter_jabatan_id', function() {
			var jabatan_id = $(this).val();
			unsur_sub_butir_list(jabatan_id);
		});

		$('body').on('change', '#filter_mapping_jabatan_id', function() {
			var jabatan_id = $(this).val();
			unsur_sub_butir_mapping(jabatan_id);
		});

		$('body').on('click', '.unsur-sub-butir-mapping', function() {
			unsur_sub_butir_mapping('ALL');
		});

		$('body').on('click', '.unsur-sub-butir-mapping-refresh', function() {
			unsur_sub_butir_mapping('ALL');
		});

		$('body').on('click', '.unsur-sub-butir-mapping-back', function() {
			unsur_sub_butir_list('ALL');
		});

		$('body').on('click', '.unsur-sub-butir-mapping-save', function() {
			var unsur_id 					 = $(this).attr("id").split("-")[0];
			var unsur_sub_id 			 = $(this).attr("id").split("-")[1];
			var unsur_sub_butir_id = $(this).attr("id").split("-")[2];
			var jabatan_id 				 = $(this).attr("id").split("-")[3];
			if (this.checked) {
		    var status = 1;
		  } else {
				var status = 0;
		  }

			unsur_sub_butir_mapping_save(unsur_id, unsur_sub_id, unsur_sub_butir_id, jabatan_id, status);

			if (jabatan_id == 0) {
				if (status == 1) {
					$('.check-all-'+unsur_sub_butir_id).not(this).prop('checked', this.checked);
				} else {
					$('.check-all-'+unsur_sub_butir_id).not(this).prop('checked', '');
				}
			}
		});

		// Satuan Output
		$('body').on('click', '.satuan-output-add', function() {
			satuan_output_add();
		});

		$('body').on('click', '.satuan-output-edit', function() {
			var id = $(this).attr("id");
			satuan_output_add(id);
		});

		$('body').on('click', '.satuan-output-delete', function() {
			var id = $(this).attr("id");
			satuan_output_delete(id);
		});
	});

	function unsur_add(id) {
		$.ajax({
			url: '<?php echo site_url();?>ewai/parameter/angka_kredit_unsur_add/'+btoa(id),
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
					$('.activator').html(data);
				}, 500);
			}
		});
	}

	function unsur_delete(id)
	{
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		var setuju = confirm('Apakah anda yakin parameter ini akan dihapus?');
		if(setuju==true)
		{
			$.ajax({
				url: '<?php echo site_url(); ?>ewai/parameter/angka_kredit_unsur_delete/'+btoa(id),
				dataType: 'json',
				success: function (dt) {
					if (dt.status == 'success')
					{
						unsur_list();
					}
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});
				}
			});
		}
	}

	function unsur_list() {
		$.ajax({
			url: '<?php echo site_url();?>ewai/parameter/angka_kredit_unsur_list',
			dataType: 'html',
			success: function (data) {
				$('#unsur-list').html(data);
			}
		});
	}

	function unsur_sub_add(id) {
		$.ajax({
			url: '<?php echo site_url();?>ewai/parameter/angka_kredit_unsur_sub_add/'+btoa(id),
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
					$('.activator').html(data);
				}, 500);
			}
		});
	}

	function unsur_sub_delete(id)
	{
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		var setuju = confirm('Apakah anda yakin parameter ini akan dihapus?');
		if(setuju==true)
		{
			$.ajax({
				url: '<?php echo site_url(); ?>ewai/parameter/angka_kredit_unsur_sub_delete/'+btoa(id),
				dataType: 'json',
				success: function (dt) {
					if (dt.status == 'success')
					{
						unsur_sub_list();
					}
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});
				}
			});
		}
	}

	function unsur_sub_list() {
		$.ajax({
			url: '<?php echo site_url();?>ewai/parameter/angka_kredit_unsur_sub_list',
			dataType: 'html',
			success: function (data) {
				$('#unsur-sub-list').html(data);
			}
		});
	}

	function unsur_sub_butir_add(id) {
		$.ajax({
			url: '<?php echo site_url();?>ewai/parameter/angka_kredit_unsur_sub_butir_add/'+btoa(id),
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
					$('.activator').html(data);
				}, 500);
			}
		});
	}

	function unsur_sub_butir_mapping(jabatan_id) {
		$.ajax({
			url: '<?php echo site_url();?>ewai/parameter/angka_kredit_unsur_sub_butir_mapping/'+btoa(jabatan_id),
			dataType: 'html',
			success: function (data) {
				$('#unsur-sub-butir-list').html(data);
				$('#space-filter').hide();
				$('#space-mapping').show();
			}
		});
	}

	function unsur_sub_butir_mapping_save(unsur_id, unsur_sub_id, unsur_sub_butir_id, jabatan_id, status)
	{
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$.ajax({
			type: "POST",
			url: "<?php echo site_url('/ewai/parameter/angka_kredit_unsur_sub_butir_mapping_save') ?>",
			dataType: "json",
			data: {
				unsur_id: unsur_id,
				unsur_sub_id: unsur_sub_id,
				unsur_sub_butir_id: unsur_sub_butir_id,
				jabatan_id: jabatan_id,
				status: status,
			},
			success: function(dt) {
				unsur_sub_butir_mapping('ALL');
				Toast.fire({
					icon: dt.status,
					title: dt.msg
				});
			}
		});
	}

	function unsur_sub_butir_delete(id)
	{
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		var setuju = confirm('Apakah anda yakin parameter ini akan dihapus?');
		if(setuju==true)
		{
			$.ajax({
				url: '<?php echo site_url(); ?>ewai/parameter/angka_kredit_unsur_sub_butir_delete/'+btoa(id),
				dataType: 'json',
				success: function (dt) {
					if (dt.status == 'success')
					{
						unsur_sub_butir_list('ALL');
					}
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});
				}
			});
		}
	}

	function unsur_sub_butir_list(jabatan_id) {
		$.ajax({
			url: '<?php echo site_url();?>ewai/parameter/angka_kredit_unsur_sub_butir_list/'+btoa(jabatan_id),
			dataType: 'html',
			success: function (data) {
				$('#unsur-sub-butir-list').html(data);
				$('#space-filter').show();
				$('#space-mapping').hide();
			}
		});
	}

	function satuan_output_add(id) {
		$.ajax({
			url: '<?php echo site_url();?>ewai/parameter/angka_kredit_satuan_output_add/'+btoa(id),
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
					$('.activator').html(data);
				}, 500);
			}
		});
	}

	function satuan_output_delete(id)
	{
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		var setuju = confirm('Apakah anda yakin parameter ini akan dihapus?');
		if(setuju==true)
		{
			$.ajax({
				url: '<?php echo site_url(); ?>ewai/parameter/angka_kredit_satuan_output_delete/'+btoa(id),
				dataType: 'json',
				success: function (dt) {
					if (dt.status == 'success')
					{
						satuan_output_list();
					}
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});
				}
			});
		}
	}

	function satuan_output_list() {
		$.ajax({
			url: '<?php echo site_url();?>ewai/parameter/angka_kredit_satuan_output_list',
			dataType: 'html',
			success: function (data) {
				$('#satuan-output-list').html(data);
			}
		});
	}
</script>
