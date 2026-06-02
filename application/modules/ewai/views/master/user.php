<style>
	.dnone {
		display:none;
	}
</style>
<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-header pb-0">
				<div class="row">
					<div class="col-sm-10">
						<h3 class="card-title fs16"><i class="fa fa-gear"></i> <?=$toolbar_title?></h3>
					</div>
					<div class="col-sm-2">
						<button type="button" class="btn btn-primary action-manage p-2 float-end" title="Tambah Data User"><i class="fa fa-plus me-1"></i> Tambah Baru</button>
					</div>
				</div>
			</div>
			<!-- /.card-header -->
			<div class="card-body">
				<div id="load-table"></div>
			</div>
		</div>
	</div>
</div>
<div id="activator"></div>
<script type="text/javascript">
	function loadTable() {
		$.ajax({
			type: 'GET',
			url: '<?php echo site_url();?>ewai/master/user_table',
			dataType: 'html',
			success: function(html) {
				$('#load-table').html(html);
			}
		})
	}
	function deleteForm(id) {
		if (confirm('Anda yakin ingin menghapus data ini?')) {
			$.ajax({
				type: 'POST',
				url: '<?php echo site_url();?>ewai/master/user_delete/'+id,
				dataType: 'json',
				data: {
					id: id
				},
				success: function(dt) {
					showToast(dt.msg, dt.status);
					loadTable()
				}
			});
		}
	}

	function manageUser(id) {
		$.ajax({
			url: '<?php echo site_url();?>ewai/master/user_add/'+btoa(id),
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

	$(document).ready(function () {
		loadTable()
		$('body').on('click', '.action-manage', function(e) {
			e.preventDefault();
			var id = $(this).attr('id') || '';
			manageUser(id);
		});

		$('body').on('click', '.action-delete', function(e) {
			e.preventDefault();
			var id = $(this).attr('id');
			console.log(id);
			deleteForm(id);
		})
	});
</script>
