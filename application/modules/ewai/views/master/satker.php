<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-header">
				<h3 class="card-title fs16"><i class="fa fa-gear"></i> <?=$toolbar_title?></h3>
				<div class="row">
					<div class="col-sm-8">
						<?=form_dropdown('eselon_id',$list_unit_kerja,set_value('eselon_id', 'ALL'),'', "id='eselon_id' class='form-control form-control-sm select2' style='width:100%;'")?>
					</div>
					<div class="col-sm-4">
						<button type="button" class="btn btn-primary action-manage" title="Tambah Data Pengajuan Akun"><i class="fa fa-plus me-2"></i> Tambah Baru</button>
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
						data-bs-target="#custom-active"
						aria-controls="custom-active"
						aria-selected="true">
						Active
					</button>
					</li>
					<li class="nav-item">
					<button
						type="button"
						class="nav-link"
						role="tab"
						data-bs-toggle="tab"
						data-bs-target="#custom-nonactive"
						aria-controls="custom-nonactive"
						aria-selected="false">
						Non Active
					</button>
					</li>
				</ul>
				<div class="tab-content shadow-none border">
					<div class="tab-pane fade show active" id="custom-active" role="tabpanel">
						<div id="space-active"></div>
					</div>
					<div class="tab-pane fade" id="custom-nonactive" role="tabpanel">
						<div id="space-nonactive"></div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<div id="activator"></div>
<script type="text/javascript">
	function loadContent(active) {
		var eselon_id = $('#eselon_id').val();
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>ewai/master/satker_list',
			dataType: 'html',
			data: {
				eselon_id: eselon_id, 
				active: active,
			},
			success: function(html) {
				if (active == '1') {
					$('#space-active').html(html);
				} else {
					$('#space-nonactive').html(html);
				}
			}
		});
	}

	function loadForm(id) {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>ewai/master/satker_manage',
			dataType: 'html',
			data: {
				id: id
			},
			success: function(dt) {
				$('#activator').html(dt);
			}
		});
	}

	function deleteForm(id) {
		if (confirm('Anda yakin ingin menghapus data ini?')) {
			$.ajax({
				type: 'POST',
				url: '<?php echo site_url();?>ewai/master/satker_delete/'+btoa(id),
				dataType: 'json',
				data: {
					id: id
				},
				success: function(dt) {
					showToast(dt.msg, dt.status);
					loadContent('1');
					loadContent('0');
				}
			});
		}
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
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url(); ?>ewai/master/satker_active',
			dataType: 'json',
			data: {
				id: id,
				active: active
			},
			success: function (data) {
				if (data.status == 'success') {
					showToast(data.msg, data.status);

                    loadContent('1');
					loadContent('0');
				}
			}
		});
	}
	$(document).ready(function () {
		loadContent('1');
		loadContent('0');

		$('#eselon_id').on('change', function(e) {
			loadContent('1');
			loadContent('0');
		});

		$('body').on('click', '.action-manage', function(e) {
			e.preventDefault();
			var id = $(this).attr('id');
			loadForm(id);
		})
		
		$('body').on('click', '.action-delete', function(e) {
			e.preventDefault();
			var id = $(this).attr('id');
			deleteForm(id);
		})
	});
</script>
