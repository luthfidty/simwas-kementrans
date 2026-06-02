<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-md">
		<div class="modal-content fs14">
            <?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-auth"'); ?>
			<div class="modal-header ffRoboto">
				<h4 class="modal-title fs16"><i class="fa fa-angle-double-right mr-2"></i><?=$toolbar_title?></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body pt-2 ffRoboto">
				<div class="row">
					<div class="col-sm-12">
                        <h5 class="fs16 ffRoboto">
                            Masukan kode akses
                        </h5>
                        <h5 class="fs14 ffRoboto">
                            Kode akses yang tertera pada pesan pengajuan tiket pertama</b>
                        </h5>
                        <div class="otp-container mt-3">
                            <input type="text" class="otp-input" pattern="\d" maxlength="1">
                            <input type="text" class="otp-input" pattern="\d" maxlength="1" disabled>
                            <input type="text" class="otp-input" pattern="\d" maxlength="1" disabled>
                            <input type="text" class="otp-input" pattern="\d" maxlength="1" disabled>
                            <input type="text" class="otp-input" pattern="\d" maxlength="1" disabled>
                            <input type="text" class="otp-input" pattern="\d" maxlength="1" disabled>
                        </div>
                        <div class="ffRoboto">
                            <input type="hidden" id="accessCode" name="code" placeholder="Masukan kode akses" readonly>
                            <input type="hidden" name="id" value="<?=$id?>" />
                            <button type="submit" class="btn btn-sm fs14 btn-block fw800 rounded-pill btn-success form-auth-save mt-3" name="verifikasi" value="verifikasi"><img class="dnone form-auth-loading" src="<?php echo base_url(); ?>loading.gif"> Akses Lampiran</button>
                        </div>
					</div>
				</div>
			</div>
		    <?php echo form_close()?>
		</div>
	</div>
</div>
<script type="text/javascript">
	$(document).ready(function(){
		$("#form_modal").modal({
			show:true
		});

        const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

        $("#form-auth").on("submit", function(e) {
            var form = $('#form-auth')[0];
            var data = new FormData(form);
            $.ajax({
                type: "POST",
                dataType: 'json',
                enctype: 'multipart/form-data',
                url: '<?php echo site_url();?>api/pasti/tiket_lampiran_akses',
                data: data,
                processData: false,
                contentType: false,
                cache: false,
                beforeSend: function() {
                    $('.form-auth-loading').show(); 
                    $('.form-auth-save').attr('disabled','disabled');
                },
                success: function (dt) {
                    Toast.fire({
                        icon: dt.status,
                        title: dt.msg
                    });

                    if (dt.status == 'success') {
                        setTimeout(function() {
                            $('.form-auth-loading').hide(); 
                            $('.form-auth-save').prop('disabled', false);
                            $('#form_modal').modal('hide');
                            window.open('<?=site_url()?>uploads/lampiran/pasti/'+dt.data['file_pendukung'], '_blank');
                        }, 500);
                    } else {
                        setTimeout(function(){ 
                            $('.form-auth-loading').hide(); 
                            $('.form-auth-save').prop('disabled', false);
                        }, 500);
                    }
                }
            });
            e.preventDefault();
        });
	});
</script>
<script type="text/javascript">
    var otpInputs = document.querySelectorAll(".otp-input");

    function setupOtpInputListeners(inputs) {
        inputs.forEach(function (input, index) {
            input.addEventListener("paste", function (ev) {
                var clip = ev.clipboardData.getData("text").trim();
                if (!/^\d{6}$/.test(clip)) {
                    ev.preventDefault();
                    return;
                }

                var characters = clip.split("");
                inputs.forEach(function (otpInput, i) {
                    otpInput.value = characters[i] || "";
                });

                enableNextBox(inputs[0], 0);
                inputs[5].removeAttribute("disabled");
                inputs[5].focus();
                updateOTPValue(inputs);
            });

            input.addEventListener("input", function () {
                var currentIndex = Array.from(inputs).indexOf(this);
                var inputValue = this.value.trim();

                if (!/^\d$/.test(inputValue)) {
                    this.value = "";
                    return;
                }

                if (inputValue && currentIndex < 5) {
                    inputs[currentIndex + 1].removeAttribute("disabled");
                    inputs[currentIndex + 1].focus();
                }

                if (currentIndex === 4 && inputValue) {
                    inputs[5].removeAttribute("disabled");
                    inputs[5].focus();
                }

                updateOTPValue(inputs);
            });

            input.addEventListener("keydown", function (ev) {
                var currentIndex = Array.from(inputs).indexOf(this);

                if (!this.value && ev.key === "Backspace" && currentIndex > 0) {
                    inputs[currentIndex - 1].focus();
                }
            });
        });
    }

    function updateOTPValue(inputs) {
        var otpValue = "";
        inputs.forEach(function (input) {
            otpValue += input.value;
        });

        if (inputs === otpInputs) {
            document.getElementById("accessCode").value = otpValue;
        }
    }

    function enableNextBox(currentInput, index) {
        var inputs = document.querySelectorAll(".otp-input");

        if (currentInput.value.trim() !== "" && index < inputs.length - 1) {
            inputs[index + 1].removeAttribute("disabled");
            inputs[index + 1].focus();
        }

        if (index === inputs.length - 1 && currentInput.value.trim() !== "") {
            document.getElementById("submitOtp").removeAttribute("disabled");
        }
    }

    // Setup listeners for OTP inputs
    setupOtpInputListeners(otpInputs);

    // Initial focus on first OTP input field
    otpInputs[0].focus();
</script>