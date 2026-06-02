<style type="text/css">
	.orgchart { background: white; }

	#chart-container {
		position: relative;
		height: 550px;
		border: 1px solid #aaa;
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
</style>
<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-header pb-0">
				<h3 class="card-title fs16"><i class="fa fa-gear"></i> <?=$toolbar_title?></h3>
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
						data-bs-target="#custom-list-tab"
						aria-controls="custom-list-tab"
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
						data-bs-target="#custom-nonactive"
						aria-controls="custom-nonactive"
						aria-selected="false">
						Chart
					</button>
					</li>
				</ul>
				<div class="tab-content shadow-none border">
					<div class="tab-pane fade show active" id="custom-list-tab" role="tabpanel">
						<div class="row d-flex justify-content-end">    
							<div class="col-md-6 ms-auto d-flex justify-content-end">        
								<div class="row">
									<button type="button" class="btn btn-primary add-struktur" title="Tambah Data Struktur Organisasi"><i class="fa fa-plus me-2"></i> Tambah Baru</button>
								</div>
							</div>
						</div>
						<table id="datatable" class="table table-bordered table-striped table-sm">
							<thead>
								<tr>
									<td align="center" width="1%">No</td>
									<td>Level Struktur</td>
									<td>Tim</td>
									<td>Tugas</td>
									<td>Nama Pegawai</td>
									<td>Parent</td>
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
										<td><?=$row->level_struktur?></td>
										<td><?=$row->tim?></td>
										<td><?= !empty($row->tugas) ? $row->tugas : '-' ?></td>
										<td><?=$row->nama_pegawai?></td>
										<td><?=$row->id_parent_level_struktur .' - '.$row->parent_nama_pegawai.' - '.$row->tim?></td>
										<td width="5%" align="center">
											<div class="btn-group" role="group" aria-label="Basic checkbox toggle button group">
												<button type="button" class="btn btn-warning btn-sm edit-struktur" id="<?=$row->id?>" title="Ubah Data Struktur Organisasi"><i class="fa fa-pencil"></i></button>
												<a onclick="return confirm('Apakah anda yakin data tersebut akan dihapus?')" href="<?php echo site_url();?>ewai/master/struktur_organisasi_delete/<?=base64_encode($row->id)?>" class="btn btn-danger btn-sm" title="Hapus Data Struktur Organisasi"><i class="fa fa-trash"></i></a>
											</div>
										</td>
									</tr>	
								<?php
								}
								?>
							</tbody>
						</table>
					</div>
					<div class="tab-pane fade" id="custom-nonactive" role="tabpanel">
						<div id="chart-container"></div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<div id="activator"></div>
<script type="text/javascript">
	function loadChart() {
		$.ajax({
			type: 'POST',
			url: '<?php echo site_url();?>ewai/master/struktur_organisasi_chart',
			dataType: 'html',
			data: {},
			success: function(html) {
				$('#chart-container').html(html);
			}
		});
	}

    function manageStruktur(id) {
		$.ajax({
			url: '<?php echo site_url();?>ewai/master/struktur_organisasi_add/'+btoa(id),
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

		$('.action-tambah').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>ewai/master/struktur_organisasi_add");
		});

        $('body').on('click', '.add-struktur', function(e) {
			manageStruktur();
			e.preventDefault();
		});

		$('body').on('click', '.edit-struktur', function(e) {
			var id = $(this).attr('id');
			manageStruktur(id);
			e.preventDefault();
		});
		
		var resultCount = <?php echo Template::get('result_count'); ?>; 
    
		if (resultCount > 0) {
			loadChart(); 
		}
	});
</script>
