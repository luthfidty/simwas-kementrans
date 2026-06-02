<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-md">
		<div class="modal-content">
			<?php echo form_open($this->uri->uri_string(), 'id="form-kp" class="form-horizontal form-validation"'); ?>
			<div class="modal-header">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body pt-2">
                <div class="form-group mb-0 row">
                    <label class="col-sm-12 col-form-label">Pegawai</label>
					<div class="col-sm-12">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('pegawai_nip', $list_pegawai, $detail->pegawai_nip, '', "id='pegawai_nip' class='form-control select2' style='width:100%;'")) ?>
					</div>
				</div>
                <div class="form-group mb-0 row">
                    <label class="col-sm-12 col-form-label">Pangkat Dituju</label>
					<div class="col-sm-12">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('jenjang_id', $list_pangkat, $detail->jenjang_id, '', "id='jenjang_id' class='form-control' style='width:100%;' required")) ?>
					</div>
				</div>
				<div class="form-group mb-0 row">
                    <label class="col-sm-6 col-form-label">TMT Pangkat Terakhir</label>
                    <label class="col-sm-6 col-form-label">TMT Pangkat Selanjutnya</label>
					<div class="col-sm-6">
						<input type="text" class="form-control w-100" name="tmt_awal" value="<?=$detail->tmt_awal?>" id="tmt_awal" />
					</div>
                    <div class="col-sm-6">
						<input type="text" class="form-control w-100" name="tmt_akhir" value="<?=$detail->tmt_akhir?>" id="tmt_akhir" />
					</div>
				</div>
                <div class="form-group mb-0 row">
                    <label class="col-sm-12 col-form-label">Keterangan</label>
					<div class="col-sm-12">
                        <textarea name="keterangan" class="form-control" placeholder="Keterangan"><?=$detail->keterangan?></textarea>
					</div>
				</div>
			</div>
			<div class="modal-footer">
                <input type="hidden" value="<?=$id?>" name="id"/>
				<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
				<button onclick="return confirm('Apakah anda yakin data sudah benar?')" type="submit" class="btn btn-primary waves-effect waves-light form-kp-save" name="submit" value="submit"><img class="dnone form-kp-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan</button>
			</div>
            <?php echo form_close(); ?>
		</div>
	</div>
</div>

<script type="text/javascript">
	var tmt_awal = document.querySelector("#tmt_awal");
	var tmt_akhir = document.querySelector("#tmt_akhir");
	$(document).ready(function(){
		$("#form_modal").modal('show');

		$('.select2').select2({
			dropdownParent: $('#form_modal') 
		});

        // $('#tmt_awal').datetimepicker({
		// 	format: 'Y-MM-DD'
		// });

        // $('#tmt_akhir').datetimepicker({
		// 	format: 'Y-MM-DD'
		// });

		tmt_awal.flatpickr({
			monthSelectorType: "static",
			static: true
		});
		tmt_akhir.flatpickr({
			monthSelectorType: "static",
			static: true
		});

        $('#tmt_awal').on("change.datetimepicker", function (e) {
            var tmtAwal = $('#tmt_awal input').val();
            if (tmtAwal) {
                var tmtAkhir = moment(tmtAwal, "YYYY-MM-DD").add(4, 'years').format("YYYY-MM-DD"); 
                $('#tmt_akhir input').val(tmtAkhir);
            }
        });

        // const Toast = Swal.mixin({
		// 	toast: true,
		// 	position: 'bottom-end',
		// 	showConfirmButton: false,
		// 	timer: 3000
		// });

        $("#form-kp").on("submit", function(e) {
			var form     = $('#form-kp')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>ewai/manajemen/kp_reguler_save';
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
					$('.form-kp-loading').show(); 
					$('.form-kp-save').attr('disabled','disabled');
				},
				success: function (dt) {
					if (dt.status == 'success') {
                        $('#form_modal').modal('hide');
						$('.form-kp-loading').hide(); 
                        loadDataKP();
						showToast(dt.msg, dt.status);
					} else {
						setTimeout(function(){ 
							$('.form-kp-loading').hide(); 
							$('.form-kp-save').prop('disabled', false);;
						}, 200);
					}
				}
			});
			e.preventDefault();
		});
	});
</script>