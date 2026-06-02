<div class="row">
    <div class="col-sm-12">
        <h5 class="fw800 text-center text-white rounded" style="background: #0058b4;padding: 8px;font-family: sans-serif;"><?=$toolbar_title?></h5>
    </div>
    <div class="col-sm-12">
        <table class="table table-sm table-bordered ffRoboto mb-0" id="dataTablesLayanan">
            <thead class="ffSystemUi fw600">
                <tr>
                    <td align="center" class="align-middle" width="1%">No</td>
                    <td align="center" class="align-middle" width="20%">Nama Layanan</td>
                    <td align="center" class="align-middle">Deskripsi Layanan</td>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($result as $row) {
                    $user = $this->pasti_layanan_agen_model->get_list($row->id);
                    ?>
                    <tr>
                        <td class="align-middle" align="center"><?=$no++?>.</td>
                        <td class="align-middle"><?=$row->nama?></td>
                        <td class="align-middle"><?=$row->deskripsi?></td>
                    </tr>
                    <tr>
                        <td colspan="2"></td>
                        <td class="p-0">
                            <table class="table table-sm table-bordered ffRoboto mb-0">
                                <thead class="ffSystemUi fw600">
                                    <tr>
                                        <td align="center" class="align-middle" colspan="6">User Management</td>
                                        <td align="center" class="align-middle">
                                            <button type="button" class="btn btn-success btn-sm btn-block ffRoboto add-user" data-id="<?=$row->id?>" title="Tambah User">Tambah</button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="align-middle" align="center" width="1%">No</td>
                                        <td class="align-middle" align="center" colspan="2">Nama User</td>
                                        <td class="align-middle" align="center">No Telp</td>
                                        <td class="align-middle" align="center">Email</td>
                                        <td class="align-middle" align="center">Role</td>
                                        <td class="align-middle" align="center" width="1%"></td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (!$user) {
                                        ?>
                                        <tr>
                                            <td align="center" class="align-middle" colspan="7"><i class="fa fa-info-circle"></i> Tidak ada user</td>
                                        </tr>
                                        <?php
                                    } else {
                                        $no_user = 1;
                                        foreach ($user as $row_user) {
                                            if ($row_user->role == 1) {
                                                $role = "Admin";
                                            } elseif ($row_user->role == 2) {
                                                $role = "Supervisor";
                                            } else {
                                                $role = "Agent";
                                            }

                                            if ($row_user->foto == '0' || $row_user->foto == '') {
                                                $foto_user = base_url().'/assets/simwas-assets/dist/img/user_blank.png';
                                            } else {
                                                $foto_user = $row_user->foto;
                                            }
                                            ?>
                                            <tr>
                                                <td class="align-middle" align="center"><?=$no_user++?>.</td>
                                                <td class="align-middle" width="1%"><img src="<?=$foto_user?>" class="img-circle-sm"></td>
                                                <td class="align-middle"><?=$row_user->nama_pegawai?></td>
                                                <td class="align-middle">
                                                    <?php
                                                    if ($row_user->whatsapp > 0) {
                                                        echo $row_user->whatsapp;
                                                    } else if ($row_user->mobile > 0) {
                                                        echo $row_user->mobile;
                                                    } else if ($row_user->telp > 0) {
                                                        echo $row_user->telp;
                                                    } else {
                                                        echo "-";
                                                    }
                                                    ?>    
                                                </td>
                                                <td class="align-middle"><?=$row_user->email?></td>
                                                <td class="align-middle"><?=$role?></td>
                                                <td class="align-middle" align="center">
                                                    <div class="btn-group">
                                                        <button type="button" class="btn btn-default btn-sm">Action</button>
                                                        <button type="button" class="btn btn-default btn-sm dropdown-toggle dropdown-icon" data-toggle="dropdown" aria-expanded="false"></button>
                                                            <span class="sr-only">Toggle Dropdown</span>
                                                        </button>
                                                        <div class="dropdown-menu" role="menu" style="">
                                                            <a class="dropdown-item fs14 edit-user" data-id="<?=$row->id?>:<?=$row_user->id?>" href="#"><i class="fa fa-pencil mr-2 text-warning"></i>Ubah User</a>
                                                            <div class="dropdown-divider m-0"></div>
                                                            <a class="dropdown-item fs14 delete-user" data-id="<?=$row_user->id?>" href="#"><i class="fa fa-trash mr-2 text-danger"></i>Hapus User</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </td>
                        <td class="dnone"></td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script type="text/javascript">
	$(document).ready(function () {
		$("#dataTablesLayanan").dataTable({
            "dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": false,
			"paging":   false,
			"ordering": false,
			"searching": true,
			"info": true,
            "buttons": [
                'colvis',
                'copyHtml5',
                // 'csvHtml5',
                // 'excelHtml5',
                // 'pdfHtml5',
                // 'print'
			],
		});
	});
</script>