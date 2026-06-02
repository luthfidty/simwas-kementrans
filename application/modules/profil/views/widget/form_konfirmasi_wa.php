<div class="modal fade" id="form_modal_wa">
	<div class="modal-dialog modal-md">
		<div class="modal-content">
            <?php echo form_open($this->uri->uri_string(), 'id="form-nomor-wa" class="form-horizontal form-validation" '); ?>
			<div class="modal-header">
				<h5 class="modal-title text-success"><b><i class="fa fa-whatsapp mr-2"></i><?=$toolbar_title?></b></h5>
			</div>
			<div class="modal-body fs14 ffRoboto">
				<center>
					<img src="<?php echo base_url(); ?>uploads/content-reset-wa.png" alt="User Image" class="w-100">
				</center>
				<br>
				<h4 class="fs14 text-center fw800"><i class="fa fa-info-circle text-danger mr-2"></i><i>Pastikan nomor yang anda masukan benar. Tanpa spasi dan tanda atau huruf lainnya. Hanya di isi nomor saja dengan diawali angka "0"</i></h4>
				<hr class="hr-dash">
				<div class="form-group row ffRoboto fs14 mb-0">
					<label class="col-sm-4 col-form-label">Nomor WhatsApp Anda</label>
					<div class="col-sm-8">
						<input type="number" class="form-control fs14" name="whatsapp" value="<?=$nomor_whatsapp?>" placeholder="Masukan nomor WhatsApp anda" autocomplete="off">
					</div>
				</div>
				<hr class="hr-dash">
				<div class="form-group row ffRoboto fs14 mb-0">
					<div class="col-sm-12 d-inline-flex">
						<input type="checkbox" name="terms" value="1" class="form-control mr-2" id="terms" style="width: 15px;cursor: pointer;margin-top: -7px;"> <b class="ffSystemUi">Dengan ini saya menyetujui untuk dapat menerima notifikasi melalui pesan WhatsApp.</b>
					</div>
				</div>
			</div>
			<div class="modal-footer ffRoboto justify-content-between">
				<input type="hidden" name="pegawai_id" value="<?=$alert_nomor_wa->id?>">
				<input type="hidden" name="pegawai_nama" value="<?=$alert_nomor_wa->nama?>">
				<input type="hidden" name="pegawai_internal" value="<?=$alert_nomor_wa->internal?>">
				<input type="hidden" name="whatsapp_send" id="whatsapp_send" value="0">
				<div class="row w-100">
					<div class="col-sm-6 pl-0">
						<button type="submit" name="batal" value="batal" class="btn btn-danger btn-sm btn-block batal-whatsapp-send form-nomor-wa-save" onclick="return confirm('Apakah anda yakin tidak menyetujui untuk menerima notifikasi melalui pesan WhatsApp?')">Tidak Perlu <img class="d-none form-nomor-wa-loading" src="<?php echo base_url(); ?>loading.gif"></button>
					</div>
					<div class="col-sm-6 pr-0">
						<button type="submit" name="setuju" value="setuju" class="btn btn-success btn-sm btn-block setuju-whatsapp-send form-nomor-wa-save" onclick="return confirm('Apakah anda yakin nomor yang dimasukan sudah benar?')">Kirim Notifikasi WhatsApp <img class="d-none form-nomor-wa-loading" src="<?php echo base_url(); ?>loading.gif"></button>
					</div>
				</div>
			</div>
			<?php echo form_close(); ?>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
        // $("#form_modal_wa").modal({
		// 	show:true,
		// 	backdrop:'static'
		// });

        $(".batal-whatsapp-send").on("click", function(e) {
            $("#whatsapp_send").val(0);
            $('input[name="whatsapp"]').prop('required', false);
            $('input[name="terms"]').prop('required', false);
        });

        $(".setuju-whatsapp-send").on("click", function(e) {
            $("#whatsapp_send").val(1);
            $('input[name="whatsapp"]').prop('required', true);
            $('input[name="terms"]').prop('required', true);
        });

        $("#form-nomor-wa").on("submit", function(e) {
            var form     = $('#form-nomor-wa')[0];
            var data     = new FormData(form);
            var send_url = '<?php echo site_url(); ?>profil/profil/save_nomor_wa';
            $.ajax({
                type: "POST",
                dataType: 'json',
                enctype: 'multipart/form-data',
                url: send_url,
                data: data,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function() {
                    $('.form-nomor-wa-loading').show(); 
                    $('.form-nomor-wa-save').attr('disabled','disabled');
                },
                success: function (data) {
                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'bottom-end',
                        showConfirmButton: false,
                        timer: 3000
                    });

                    Toast.fire({
                        icon: data.status,
                        title: data.msg
                    });

                    if (data.status == 'success') 
                    {
                        setTimeout(function() {
                            location.reload();

                            $('.form-nomor-wa-loading').hide(); 
                            $('.form-nomor-wa-save').prop('disabled', false);;
                        }, 200);
                    }
                    else
                    {
                        setTimeout(function(){ 
                            $('.form-nomor-wa-loading').hide(); 
                            $('.form-nomor-wa-save').prop('disabled', false);;
                        }, 200);
                    }
                }
            });
            e.preventDefault();
        });
	});
</script>