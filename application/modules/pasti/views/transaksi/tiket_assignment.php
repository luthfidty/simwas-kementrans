<div class="row">
    <div class="col-sm-12">
        <?php
        if ($result_approval || $result_assign) {
            ?>
            <?php
            foreach ($result_approval as $row_approval) {
                if ($row_approval->assign_to_foto == '0' || $row_approval->assign_to_foto == '') {
                    $foto_approval = base_url().'/assets/simwas-assets/dist/img/user_blank.png';
                } else {
                    $foto_approval = $row_approval->assign_to_foto;
                }
                ?>
                <div class="card shadow-none border-0 bg-light mb-1">
                    <div class="card-body p-2 dashed">
                        <ul class="products-list product-list-in-card p-0">
                            <li class="item p-0">
                                <div class="product-img">
                                    <img src="<?=$foto_approval?>" class="img-circle-sm" style="width: 40px;height: 40px;">
                                </div>
                                <div class="product-info" style="margin-left: 50px;">
                                    <a class="product-title ffSystemUi" style="font-weight: 600;"><?=$row_approval->assign_to_name?>
                                        <span class="badge badge-default px-2 py-1 border float-right fs14 fw400 mt-1">Business Owner</span>
                                        <?php
                                        if ($detail->status == 2 || $detail->status == 5 || $detail->status == 7 || $detail->status == 8) {
                                            if ($akses_admin || $akses_supervisor || $akses_agen) {
                                                ?>
                                                <span class="badge badge-default px-2 py-1 border float-right fs14 fw400 mt-1 mr-1 cpointer edit-assignment" data-id="<?=$row_approval->id?>" title="Edit Assignment">Ubah</span>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </a>
                                    <span class="product-description"><?=$row_approval->assign_to_jabatan?></span>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <?php
            }
            ?>
            <?php
            foreach ($result_assign as $row_assign) {
                if ($row_assign->assign_to_foto == '0' || $row_assign->assign_to_foto == '') {
                    $foto_assign = base_url().'/assets/simwas-assets/dist/img/user_blank.png';
                } else {
                    $foto_assign = $row_assign->assign_to_foto;
                }
                ?>
                <div class="card shadow-none border-0 bg-light mb-1">
                    <div class="card-body p-2 dashed">
                        <ul class="products-list product-list-in-card p-0">
                            <li class="item p-0">
                                <div class="product-img">
                                    <img src="<?=$foto_assign?>" class="img-circle-sm" style="width: 40px;height: 40px;">
                                </div>
                                <div class="product-info" style="margin-left: 50px;">
                                    <a class="product-title ffSystemUi" style="font-weight: 600;"><?=$row_assign->assign_to_name?>
                                        <span class="badge badge-default px-2 py-1 border float-right fs14 fw400 mt-1">Assigned</span>
                                        <?php
                                        if ($detail->status == 2 || $detail->status == 5 || $detail->status == 7 || $detail->status == 8) {
                                            if ($akses_admin || $akses_supervisor || $akses_agen) {
                                                ?>
                                                <span class="badge badge-default px-2 py-1 border float-right fs14 fw400 mt-1 mr-1 cpointer edit-assignment" data-id="<?=$row_assign->id?>" title="Edit Assignment">Ubah</span>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </a>
                                    <span class="product-description"><?=$row_assign->assign_to_jabatan?></span>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <?php
            }
            ?>
            <?php
        } else {
            ?>
            <h6 class="fw800 fcwhite bg-light rounded fs14 p-2 mb-0 text-center"><i class="fa fa-info-circle"></i> Assignment belum ditetapkan</h6>
            <?php
        }
        ?>
    </div>
</div>

<?php
if ($detail->status == 2 || $detail->status == 5 || $detail->status == 7 || $detail->status == 8) {
    if ($akses_admin || $akses_supervisor || $akses_agen) {
        if (!$akses_assignment) {
            ?>
            <div class="text-center">
                <button type="button" class="btn btn-danger btn-md rounded-pill mt-2 fs14 self-assignment"><i class="fa fa-check-square-o"></i> Assign To Me</button>
            </div>
            <?php
        }
    }
}
?>
<script type="text/javascript">
    function saveSelfAssignment() {
        var setuju = confirm('Apakah anda yakin tiket ini akan di assign?');
        if (setuju == true) {
            const Toast = Swal.mixin({
                toast: true,
                position: 'bottom-end',
                showConfirmButton: false,
                timer: 3000
            });
            $.ajax({
                type: 'POST',
                url: '<?php echo site_url(); ?>pasti/transaksi/tiket_assignment_self',
                data: {
                    tiket_id: '<?=$tiket_id?>',
                    kategori: 'ASSIGN',
                    assign_from: '<?=$pegawai->id?>',
                    assign_to: '<?=$pegawai->id?>',
                },
                dataType: 'json',
                success: function(dt) {
                    Toast.fire({
                        icon: dt.status,
                        title: dt.msg
                    });

                    if (dt.status == 'success') {
                        loadDataAssignment();
                    }
                }
            });
        }
    }
    
    $(document).ready(function () {
        $('.self-assignment').on('click', function() {
            saveSelfAssignment();
        });
    });
</script>