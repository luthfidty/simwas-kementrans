<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-header pb-0">
				<div class="row">
					<div class="col-sm-10">
						<h3 class="card-title fs16"><i class="fa fa-gear"></i> <?=$toolbar_title?></h3>
					</div>
					<div class="col-sm-2">
						<button type="button" class="btn btn-primary action-tambah float-end" title="Tambah Data Peserta Luar"><i class="fa fa-plus me-2"></i> Tambah Baru</button>
					</div>
				</div>
			</div>
			<!-- /.card-header -->
			<div class="card-body" style="overflow: auto;">
				<div id="load-table"></div>
			</div>
		</div>
	</div>
</div>
<div id="activator"></div>
<script type="text/javascript">
	function peserta_luar_table() {
		$.ajax({
			url: '<?php echo site_url();?>ewai/master/peserta_luar_table',
			dataType: 'html',
			success: function (data) {
				$('#load-table').html(data);
			}
		})
	}

    function peserta_luar_add(id) {
		$.ajax({
			url: '<?php echo site_url();?>ewai/master/peserta_luar_add/'+btoa(id),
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

	function peserta_luar_delete(id) {
		if(confirm('Apakah anda yakin data tersebut akan dihapus?')) {
			$.ajax({
				url: '<?php echo site_url();?>ewai/master/peserta_luar_delete/'+btoa(id),
				dataType: 'json',
				success: function (data) {
					showToast(data.msg, data.status);
					peserta_luar_table();
				}
			});
		}
	}

	$(document).ready(function () {
		peserta_luar_table();
        $('.action-tambah').bind('click', function(e) {
			e.preventDefault();
			peserta_luar_add();
		});

        // $('.action-ubah').bind('click', function(e) {
		// 	e.preventDefault();
        //     var id = $(this).attr("id");
		// 	peserta_luar_add(id);
		// });

		$('body').on('click', '.action-ubah', function(e) {
			e.preventDefault();
			var id = $(this).attr("id");
			peserta_luar_add(id);
		})

		$('body').on('click', '.action-delete', function(e) {
			e.preventDefault();
			var id = $(this).attr("id");
			peserta_luar_delete(id);
		})
	});
</script>
