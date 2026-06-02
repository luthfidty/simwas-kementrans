<script src="https://cdnjs.cloudflare.com/ajax/libs/viewerjs/1.11.7/viewer.min.js"></script>
<style type="text/css">
	.orgchart { background: white; }

	#chart-container {
		position: relative;
		margin: 0.5rem;
		overflow: auto;
		text-align: center;
    }
	.orgchart .node .office {
	  font-size:14px;
    }
    .orgchart .node .title {
      height: unset;
      text-align: left;
      line-height: 40px;
      width: auto;
	  padding: 0 5px;
	  width:250px;
	  font-size:14px;
	  font-weight:800;
	  font-family: 'system-ui';
    }
    .orgchart .node .content {
      text-align: left;
      padding: 0 5px;
      width: auto;
	  font-size:14px;
    }
    .orgchart .node .content .symbol {
      color: #aaa;
      margin-right: 20px;
    }
    .oci-leader::before, .oci-leader::after {
      background-color: rgba(217, 83, 79, 0.8);
    }
    .orgchart .node .avatar {
      width: 40px;
      height: 40px;
      border-radius: 30px;
      float: left;
      margin: 5px;
	  object-fit: cover;
    }
	#chart-wrapper {
		width: 100%;
		height: 600px;
		overflow: auto;
	}
	.avatar-container {
		display: flex;
		justify-content: center;
		background: #dfdfdf;
		border-radius: 10px 10px 0px 0px;
	}
	.avatar {
		width: 40px;
		height: 40px;
		border-radius: 50%;
		object-fit: cover;
		margin: 10px 0px 0px 0px !important;
	}
	.title {
		text-align: center;
		white-space: normal;
		word-break: break-word;
		font-weight: bold;
	}

	.orgchart .node .title {
		border-radius: 0;
		line-height: 30px;
		background: #dfdfdf;
		color: black;
	}
	.orgchart .node .title .parentNodeSymbol {
		display: none;
	}

	.orgchart .node .content {
		border-color: #dfdfdf !important;
		height: auto;
		padding: 5px;
		width: 250px;
		display: -webkit-box;
		-webkit-box-orient: vertical;
		-webkit-line-clamp: 2; /* Ganti ke 3 untuk 3 baris */
		overflow: hidden;
		text-overflow: ellipsis;
		white-space: normal;
	}

	.orgchart .hierarchy::before {
		border-top: 2px solid #808080 !important;
	}

	.orgchart > ul > li > ul li > .node:not(.outsider)::before {
		background-color: #808080 !important;
	}

	.orgchart .hierarchy:not(.couple) > .node:has(+ .nodes)::after {
		background-color: #808080 !important;
	}

	.orgchart .nodes.vertical .hierarchy::before, .orgchart .nodes.vertical .hierarchy::after {
		border-color: #808080 !important;
	}

	.wrap img {
		max-width: 100%;
		height: auto;
		display: block;
	}
</style>
<div class="row">
	<div class="col-12">
		<!-- <div class="nav-align-top nav-tabs-shadow">
			<ul class="nav nav-tabs" role="tablist">
				<li class="nav-item">
				<button
					type="button"
					class="nav-link active"
					role="tab"
					data-bs-toggle="tab"
					data-bs-target="#navs-top-list"
					aria-controls="navs-top-list"
					aria-selected="true">
					List
				</button>
				</li>
				<li class="nav-item">
				<button
					type="button"
					class="nav-link"
					role="tab"
					data-bs-toggle="tab"
					data-bs-target="#navs-top-chart"
					aria-controls="navs-top-chart"
					aria-selected="false">
					Chart
				</button>
				</li>
			</ul>
			<div class="tab-content shadow-none border">
				<div class="tab-pane fade show active" id="navs-top-list" role="tabpanel">
					<button type="button" class="btn btn-primary add-struktur" title="Tambah Data Struktur Organisasi">
						<i class="fa fa-plus me-2"></i> Tambah Baru
					</button>
					<div class="table-responsive">
						<div id="load-table"></div>
					</div>
				</div>
				<div class="tab-pane fade" id="navs-top-chart" role="tabpanel">
					<div id="chart-wrapper">
						<div id="chart-container"></div>
					</div>
				</div>
			</div>
		</div> -->
		<div id="load-content"></div>
	</div>
</div>
<div id="activator"></div>
<script type="text/javascript">
	function loadListStruktur(id = null) {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>ewai/sotk/struktur_organisasi_list',
			dataType: 'html',
			data: {
				id : id
			},
			success: function(html) {
				$('#load-content').html(html);
			}
		});
	}

	function manageStruktur(id) {
		var url = '<?php echo site_url();?>ewai/sotk/struktur_organisasi_manage';
		if (id && id !== '0') {
			url = url + '/' + btoa(id);
		}
		$.ajax({
			url: url,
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
				$.unblockUI();
				$('#activator').html(data);
			}
		});
	}

	function deleteStruktur(id) {
		if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
			$.ajax({
				type: 'POST',
				url: '<?php echo site_url();?>ewai/sotk/struktur_organisasi_delete2',
				data: {
					id: id
				},
				dataType: 'json',
				success: function (data) {
					showToast(data.msg, data.status);
					loadListStruktur();
				}
			});
		}
	}

	// function loadChart() {
	// 	$.ajax({
	// 		type: 'POST',
	// 		url: '<?php echo site_url();?>ewai/sotk/struktur_organisasi_chart',
	// 		dataType: 'html',
	// 		data: {},
	// 		success: function(html) {
	// 			$('#chart-container').html(html);
	// 		}
	// 	});
	// }
	
	// function loadTable() {
	// 	$.ajax({
	// 		type: 'POST',
	// 		url: '<?php echo site_url();?>ewai/sotk/struktur_organisasi_table',
	// 		dataType: 'html',
	// 		data: {},
	// 		success: function(html) {
	// 			$('#load-table').html(html);
	// 		}
	// 	});
	// }

    // function manageStruktur(id) {
	// 	$.ajax({
	// 		url: '<?php echo site_url();?>ewai/sotk/struktur_organisasi_add/'+btoa(id),
	// 		dataType: 'html',
	// 		beforeSend: function() {
	// 			$.blockUI({ css: {
	// 				border: 'none',
	// 				backgroundColor: '#000',
	// 				'-webkit-border-radius': '10px',
	// 				'-moz-border-radius': '10px',
	// 				opacity: .5,
	// 				color: '#fff'
	// 			} });
	// 		},
	// 		success: function (data) {
	// 			$.unblockUI();
	// 			$('#activator').html(data);
	// 		}
	// 	});
	// }
    
	// function deleteStruktur(id) {
	// 	if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
	// 		$.ajax({
	// 			url: '<?php echo site_url();?>ewai/sotk/struktur_organisasi_delete/' + btoa(id),
	// 			dataType: 'json',
	// 			success: function (data) {
	// 				showToast(data.msg, data.status);
	// 				loadTable();
	// 				loadChart();
	// 			}
	// 		});
	// 	}
	// }

	$(document).ready(function () {
		loadListStruktur();
        $("#datatable").dataTable({
            "dom": '<"dt-buttons"Bfli>rtp',
            "pageLength": 25,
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
		
		$('body').on('click', '.manage-sotk', function(e) {
			var id = $(this).attr('id');
			if (id) {
				manageStruktur(id);
			} else {
				manageStruktur('0');
			}
			e.preventDefault();
		});

		$('body').on('click', '.delete-sotk', function(e) {
			var id = $(this).attr('id');
			deleteStruktur(id);
			e.preventDefault();
		});

        // $('body').on('click', '.add-struktur', function(e) {
		// 	manageStruktur();
		// 	e.preventDefault();
		// });

		// $('body').on('click', '.edit-struktur', function(e) {
		// 	var id = $(this).attr('id');
		// 	manageStruktur(id);
		// 	e.preventDefault();
		// });
		
		// $('body').on('click', '.delete-struktur', function(e) {
		// 	var id = $(this).attr('id');
		// 	deleteStruktur(id);
		// 	e.preventDefault();
		// });
		
		// var resultCount = <?php echo Template::get('result_count'); ?>; 
    
		// if (resultCount > 0) {
		// 	loadChart(); 
		// }
	});
</script>
