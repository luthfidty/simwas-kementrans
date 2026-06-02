<div class="row">
			<div class="col-12">
				<div class="card shadow-none border">
                    <div class="card-header pb-0">
                        <div class="row">
                            <div class="col-sm-10">
                                <h3 class="card-title fs16"><i class="fa fa-gear"></i> <?=$toolbar_title?></h3>
                            </div>
                            <div class="col-sm-2">
                                <button type="button" class="btn btn-primary action-tambah float-end" title="Tambah Data Pengajuan Akun"><i class="fa fa-plus me-2"></i> Tambah Baru</button>
                            </div>
                        </div>
                    </div>
					<!-- /.card-header -->
					<div class="card-body">
                        <div class="table-responsive">
                            <table id="datatable" class="table table-bordered table-striped table-sm">
                            <thead>
                                <tr>
                                    <td align="center" width="1%">No</td>
                                    <td>NIP</td>
                                    <td>Nama</td>
                                    <td>Satuan Kerja</td>
                                    <td>No. Telp</td>
                                    <td>Email</td></td>
                                    <td>Role</td></td>
                                    <td>Pelaksana Pelayanan</td>
                                    <td>Status Akun</td>
                                    <td>Status Email</td>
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
                                        <td><?=$row->nip?></td>
                                        <td><?=$row->nama?></td>
                                        <td><?=$row->satker_name?></td>
                                        <td><?=$row->no_telp?></td>
                                        <td><?=$row->email?></td>
                                        <td><?=$row->role_name?></td>
                                        <td><?php if ($row->pelaksana != '') { echo $row->pelaksana; } else { echo '-'; } ?></td>
                                        <td width="5%" align="center">
                                            <?php
                                            if ($row->status_akun == 1) {
                                                echo '<span class="badge bg-label-success">Done</span>';
                                            } else {
                                                echo '<span class="badge bg-label-warning">Waiting</span>';
                                            }
                                            ?>
                                        </td>
                                        <td width="5%" align="center">
                                            <?php
                                            if ($row->status_email == 1) {
                                                echo '<span class="badge bg-label-success">Done</span>';
                                            } else {
                                                echo '<span class="badge bg-label-warning">Waiting</span>';
                                            }
                                            ?>
                                        </td>
                                        <td width="5%" align="center">
                                            <div class="btn-group" role="group" aria-label="Basic example">
                                                <?php
                                                if ($row->status_akun == 0) {
                                                    ?>
                                                    <a onclick="return confirm('Apakah anda yakin akan membuat akun berikut?');" href="<?php echo site_url();?>ewai/master/pengajuan_akun_generate/<?=base64_encode($row->id)?>" class="btn btn-success btn-sm" title="Buat Akun"><i class="mdi mdi-account text-white"></i></a>
                                                    <a href="<?php echo site_url();?>ewai/master/pengajuan_akun_add/<?=base64_encode($row->id)?>" class="btn btn-default btn-sm" title="Ubah"><i class="fa fa-pencil"></i></a>
                                                    <?php
                                                } else {
                                                    ?>
                                                    <a onclick="return confirm('Apakah anda yakin akan mengirimkan melalui email akun berikut?');" href="<?php echo site_url();?>ewai/master/pengajuan_akun_email/<?=base64_encode($row->id)?>" class="btn btn-default btn-sm" title="Kirim Email"><i class="fa fa-envelope"></i></a>
                                                    <?php
                                                }
                                                ?>
                                                <button type="button" class="btn btn-default btn-sm open-detail" id="<?=$row->id?>" title="Rincian Pengajuan"><i class="fa fa-search"></i></button>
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
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
        $("#datatable").dataTable({
            "dom": '<"dt-buttons"Bfli>rtp',
            "aLengthMenu": [
                [25, 50, 100, 200, -1],
                [25, 50, 100, 200, "All"]
            ],
            "iDisplayLength": -1,
			"responsive": false,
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
			window.location.replace("<?php echo site_url();?>ewai/master/pengajuan_akun_add");
		});

        $(document).on('click', '.open-detail', function() {
            var id = $(this).attr('id');
            $.ajax({
                url: '<?php echo site_url();?>ewai/master/pengajuan_akun_detail/'+btoa(id),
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
                success: function (html) {
                    setTimeout(function(){
                        $.unblockUI();
                        $('#activator').html(html);
                    }, 500);
                }
            });
        });
	});
</script>
