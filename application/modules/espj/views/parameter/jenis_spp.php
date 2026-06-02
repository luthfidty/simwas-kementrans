<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
<section class="content ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-gear"></i> <?=$toolbar_title?></h3>
						<div class="card-tools">
							<button type="button" class="btn btn-success btn-sm action-tambah" title="Tambah Jenis SPP"><i class="fa fa-plus"></i> Tambah Baru</button>
						</div>
					</div>
					<div class="card-body">
						<table id="datatable" class="table table-bordered table-sm table-hover fs14">
							<thead>
								<tr>
									<td>Nama</td>
									<td width="5%">Aksi</td>
								</tr>
							</thead>
							<tbody>
								<?php
								$no = 1;
								foreach ($result as $row) {
                                    $this->db->select("*", false);
                                    $this->db->from("z_parameter_spp_sub");
                                    $this->db->where("spp_id", $row->id);
                                    $this->db->where("deleted", 0);
                                    $this->db->order_by("kode");
                                    $result_sub = $this->db->get()->result();
									?>
									<tr>
										<td><b class="fcgreen"><?=$row->kode?> - <?=$row->nama?></b> <button type="button" class="btn btn-success btn-xs action-tambah-sub" id="<?=$row->id?>" title="Tambah Sub Jenis SPP"><i class="fa fa-plus"></i></button></td>
										<td align="center">
											<button type="button" class="btn btn-warning btn-xs action-ubah" id="<?=$row->id?>" title="Ubah Jenis SPP"><i class="fa fa-pencil"></i></button>
											<a onclick="return confirm('Apakah anda yakin data tersebut akan dihapus?')" href="<?php echo site_url();?>espj/parameter/jenis_spp_delete/<?=base64_encode($row->id)?>" class="btn bg-gradient-danger btn-xs" title="Hapus Data Jenis SPP"><i class="fa fa-trash"></i></a>
										</td>
									</tr>
                                    <?php
                                    foreach ($result_sub as $row_sub) {
                                        $this->db->select("*", false);
                                        $this->db->from("z_parameter_spp_sub_detail");
                                        $this->db->where("spp_id", $row->id);
                                        $this->db->where("spp_sub_id", $row_sub->id);
                                        $this->db->where("deleted", 0);
                                        $this->db->order_by("kode");
                                        $result_detail = $this->db->get()->result();
                                        ?>
                                        <tr>
                                            <td><span class="mr-4">&nbsp;</span><b class="fcblue"><?=$row_sub->kode?> - <?=$row_sub->nama?></b> <button type="button" class="btn btn-primary btn-xs action-tambah-sub-detail" id="<?=$row_sub->id?>" title="Tambah Detail Sub Jenis SPP"><i class="fa fa-plus"></i></button></td>
                                            <td align="center">
                                                <button type="button" class="btn btn-warning btn-xs action-ubah-sub" id="<?=$row->id?>:<?=$row_sub->id?>" title="Ubah Sub Jenis SPP"><i class="fa fa-pencil"></i></button>
                                                <a onclick="return confirm('Apakah anda yakin data tersebut akan dihapus?')" href="<?php echo site_url();?>espj/parameter/jenis_spp_sub_delete/<?=base64_encode($row_sub->id)?>" class="btn bg-gradient-danger btn-xs" title="Hapus Data Sub Jenis SPP"><i class="fa fa-trash"></i></a>
                                            </td>
  									    </tr>
                                        <?php
                                        foreach ($result_detail as $row_detail) {
                                            ?>
                                            <tr>
                                                <td><span class="mr-4">&nbsp;</span><span class="mr-4">&nbsp;</span><?=$row_detail->kode?> - <?=$row_detail->nama?></td>
                                                <td align="center">
                                                    <button type="button" class="btn btn-warning btn-xs action-ubah-sub-detail" id="<?=$row_sub->id?>:<?=$row_detail->id?>" title="Ubah Detail Sub Jenis SPP"><i class="fa fa-pencil"></i></button>
                                                    <a onclick="return confirm('Apakah anda yakin data tersebut akan dihapus?')" href="<?php echo site_url();?>espj/parameter/jenis_spp_sub_detail_delete/<?=base64_encode($row_detail->id)?>" class="btn bg-gradient-danger btn-xs" title="Hapus Data Detail Sub Jenis SPP"><i class="fa fa-trash"></i></a>
                                                </td>
                                            </tr>
                                        <?php
                                        }
                                    }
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
<?php echo form_close()?>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		$("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
            "ordering": false,
            "pageLength": 100,
			"buttons": [
			'colvis',
			'copyHtml5',
			'csvHtml5',
			'excelHtml5',
			'print'
			],
		});

		$('.select2').select2();

		$('.action-tambah').bind('click', function(e) {
			e.preventDefault();
			jenis_spp_add();
		});

        $('.action-tambah-sub').bind('click', function(e) {
			e.preventDefault();
            var spp_id = $(this).attr("id");
			jenis_spp_sub_add(spp_id, null);
		});

        $('.action-tambah-sub-detail').bind('click', function(e) {
			e.preventDefault();
            var spp_sub_id = $(this).attr("id");
			jenis_spp_sub_detail_add(spp_sub_id, null);
		});

        $('.action-ubah').bind('click', function(e) {
            e.preventDefault();
            var id = $(this).attr("id");
            jenis_spp_add(id);
        });

        $('.action-ubah-sub').bind('click', function(e) {
            e.preventDefault();
            var spp_id = $(this).attr("id").split(":")[0];
            var id     = $(this).attr("id").split(":")[1];
            jenis_spp_sub_add(spp_id, id);
        });

        $('.action-ubah-sub-detail').bind('click', function(e) {
            e.preventDefault();
            var spp_sub_id = $(this).attr("id").split(":")[0];
            var id         = $(this).attr("id").split(":")[1];
            jenis_spp_sub_detail_add(spp_sub_id, id);
        });
	});

	function jenis_spp_add(id) {
		$.ajax({
			url: '<?php echo site_url();?>espj/parameter/jenis_spp_add/'+btoa(id),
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

    function jenis_spp_sub_add(spp_id, id) {
		$.ajax({
			url: '<?php echo site_url();?>espj/parameter/jenis_spp_sub_add/'+btoa(spp_id)+'/'+btoa(id),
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

    function jenis_spp_sub_detail_add(spp_sub_id, id) {
		$.ajax({
			url: '<?php echo site_url();?>espj/parameter/jenis_spp_sub_detail_add/'+btoa(spp_sub_id)+'/'+btoa(id),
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
</script>
