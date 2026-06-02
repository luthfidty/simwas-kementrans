<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-md">
		<div class="modal-content fs14">
			<?php echo form_open($this->uri->uri_string(), 'id="form-tags" class="form-horizontal form-validation"'); ?>
			<div class="modal-header ffRoboto">
				<h5 class="modal-title fs16"><i class="fa fa-angle-double-right mr-2"></i><?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body pt-2 ffRoboto">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group row mb-1">
                            <label class="col-sm-12 col-form-label">Tags</label>
                            <div class="col-sm-12">
                                <input id="tagsInput" class="tagify--custom-dropdown w-100" name="tags" value="<?=htmlspecialchars($detail->tags, ENT_QUOTES);?>" placeholder="Tambah tag..." />
                            </div>
                        </div>
                    </div>
                </div>
			</div>
			<div class="modal-footer justify-content-between ffSystemUi">
                <input type="hidden" value="<?=$tiket_id?>" name="tiket_id"/>
                <div class="row w-100">
                    <div class="col-sm-6 col-6 pl-0">
                        <button type="button" class="btn btn-default btn-md rounded-pill btn-block fw600 fs14" data-dismiss="modal"><i class="fa fa-times"></i> Tutup</button>
                    </div>
                    <div class="col-sm-6 col-6 pr-0">
                        <button onclick="return confirm('Apakah anda yakin data sudah benar?')" type="submit" class="btn btn-success btn-md rounded-pill btn-block fw600 fs14 form-tags-save" name="submit" value="submit"><img class="dnone form-tags-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan</button>
                    </div>
                </div>
			</div>
            <?php echo form_close(); ?>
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

        // Initialize Tagify
		var input = document.querySelector('#tagsInput');

        var tagify = new Tagify(input, {
            whitelist: <?php if (isset($list_tags)) { echo $list_tags; } else { echo '[]'; } ?>,
            maxTags: 10,
            dropdown: {
                maxItems: 20,           // <- mixumum allowed rendered suggestions
                classname: 'tags-look', // <- custom classname for this dropdown, so it could be targeted
                enabled: 0,             // <- show suggestions on focus
                closeOnSelect: false    // <- do not hide the suggestions dropdown once an item has been selected
            }
        });

        $("#form-tags").on("submit", function(e) {
			var form     = $('#form-tags')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>pasti/transaksi/tiket_tags_save';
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
					$('.form-tags-loading').show(); 
					$('.form-tags-save').attr('disabled','disabled');
				},
				success: function (dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});

					if (dt.status == 'success') {
                        $('#form_modal').modal('hide');
                        loadDataTags();
					} else {
						setTimeout(function(){ 
							$('.form-tags-loading').hide(); 
							$('.form-tags-save').prop('disabled', false);;
						}, 200);
					}
				}
			});
			e.preventDefault();
		});
	});
</script>