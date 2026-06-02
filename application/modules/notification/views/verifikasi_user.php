<?php 
// --- TAMBAHAN KODINGAN PHP (AWAL) ---
// 1. Ambil data user yang sedang login
$user_login = $this->auth->user();

// 2. Cek apakah status verifikasinya di database masih 0 (Belum diverifikasi)
if ($user_login && $user_login->verifikasi == 0) : 
?>

<div class="modal fade" id="form_modal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
            <div class="modal-body">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Username</label>
                    <div class="col-sm-5">
                        <input type="text" class="form-control" name="username" value="<?=$detail->username?>" readonly>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Satuan Kerja</label>
                    <div class="col-sm-9">
                        <?=form_dropdown('auditee_id',$list_auditee,set_value('auditee_id',isset($default['auditee_id']) ? $default['auditee_id'] : $detail->auditee_id),'', "id='auditee_id' class='form-control select2' style='width: 100%;' required")?>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Nama Pegawai</label>
                    <div class="col-sm-9">
                        <?=form_dropdown('auditor_id',$list_auditor,set_value('auditor_id',isset($default['auditor_id']) ? $default['auditor_id'] : $detail->auditor_id),'', "id='auditor_id' class='form-control select2' style='width: 100%;' required")?>
                    </div>
                </div>
                <div class="form-group row" id="form_pegawai" style="display: none;">
                    <div class="col-sm-12">
                        <hr style="border-top: 1px dashed #c1c1c1">
                        <table class="table table-striped">
                            <tr>
                                <td colspan="3">
                                    <center>
                                        <img src="" id="foto" class="img-circle" alt="User Image" style="width: 100px;height: 100px;">
                                    </center>
                                </td>
                            </tr>
                            <tr>
                                <th width="15%">NIP</th>
                                <td width="1%">:</td>
                                <td><span id="nip"></span></td>
                            </tr>
                            <tr>
                                <th width="15%">Display Name</th>
                                <td width="1%">:</td>
                                <td><input type="text" class="form-control" name="nama_user" value="" id="nama_user"></td>
                            </tr>
                            <tr>
                                <th width="15%">Golongan/Pangkat</th>
                                <td width="1%">:</td>
                                <td><span id="golongan_pangkat"></span></td>
                            </tr>
                            <tr>
                                <th width="15%">Jabatan</th>
                                <td width="1%">:</td>
                                <td><span id="jabatan"></span></td>
                            </tr>
                            <tr>
                                <th width="15%">Email</th>
                                <td width="1%">:</td>
                                <td><span id="email"></span></td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <input type="hidden" name="user_id" value="<?=$user_id?>">
                <input type="hidden" name="email_user" value="" id="email_user_hidden">
                <input type="hidden" name="login_destination" value="<?=$detail->login_destination?>">
                <div class="col-lg-12">
                    <div class="form-group row">
                        <button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-success" name="submit" value="submit" style="width: 100%;">Simpan Verifikasi <i class="fa fa-check"></i></button>
                    </div>
                </div>
            </div>
            <?php echo form_close()?>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function(){
        $('#form_modal').modal('show'); 
        $('.select2').select2();    

        $('#auditor_id').on('change', function() {
            var auditor_id = $(this).val();
            $.ajax({
                type: "POST",
                url : "<?php echo site_url('/notification/notification/get_auditor')?>",
                dataType: "json",
                data: {auditor_id: auditor_id},
                success: function(json){
                    if (json) 
                    {
                        $('#form_pegawai').slideDown();
                        if (json.foto != '') 
                        {
                            var url_foto = json.foto;
                        }
                        else
                        {
                            var url_foto = '<?=base_url()."/assets/simwas-assets/dist/img/user2-160x160.jpg"?>';
                        }

                        $('#foto').attr('src', url_foto);
                        $('#nip').html(json.nip);
                        $('#golongan_pangkat').html(json.golongan+' / '+json.pangkat);
                        $('#jabatan').html(json.jabatan);
                        $('#email').html(json.email);
                        $('#nama_user').val(json.gelar_depan+' '+json.nama+' '+json.gelar_belakang);
                        $('#email_user_hidden').val(json.email);
                    }       
                },
            });
        });
    });
</script>

<?php endif; ?>