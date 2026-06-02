<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-md">
		<div class="modal-content fs14">
			<?php echo form_open_multipart($this->uri->uri_string(), 'id="form-connecting-board" class="form-horizontal form-validation"'); ?>
			<div class="modal-header ffRoboto">
				<h4 class="modal-title fs16"><i class="fa fa-angle-double-right mr-2"></i><?=$toolbar_title?> <b class="ffSystemUi"><?=$detail->kode_tiket?></b></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body pt-2 ffRoboto" style="max-height: 600px;overflow: auto;">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group row mb-1">
                            <label class="col-sm-12 col-form-label">Silahkan pilih board</label>
                            <div class="col-sm-12">
                                <?= form_dropdown('board_id', $list_board, set_value('board_id', isset($default['board_id']) ? $default['board_id'] : ''), '', "id='board_id' class='form-control form-control-sm select2' style='width: 100%;'") ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div id="card-content-checklist"></div>
                        <div id="card-content-checklist-tasks"></div>
                    </div>
			    </div>
			</div>
			<div class="modal-footer justify-content-between ffRoboto footer-conecting dnone">
				<input type="hidden" name="pasti_reference" value="<?=$pasti_reference?>">
				<button onclick="return confirm('Apakah anda yakin tasks akan dimapping dengan tiket ini?');" class="btn btn-md btn-success btn-block rounded-pill mb-1 fs14 fw800 form-connecting-board-save" type="submit" value="submit" name="submit"><img class="dnone form-connecting-board-loading" src="<?php echo base_url(); ?>loading.gif"> Mapping Tasks <i class="fa fa-check"></i></button>
			</div>
		    <?php echo form_close()?>
		</div>
	</div>
</div>
<script type="text/javascript">
    function selectRadio(row) {
        var radio = row.querySelector('input[type="radio"]');
        if (radio) {
            radio.checked = true;
            var value = radio.value; // ambil value "12:80:52"
            var [board_id, board_card_id, board_card_checklist_id] = value.split(':');
            
            $.ajax({
                type: "POST",
                url: '<?php echo site_url(); ?>pasti/transaksi/tiket_board_connecting_tasks',
                data: {
                    board_id : board_id,
                    board_card_id : board_card_id,
                    board_card_checklist_id : board_card_checklist_id,
                    pasti_reference : '<?=$pasti_reference?>',
                },
                dataType: 'html',
                success: function(html) {
                    $('#card-content-checklist').hide();
                    $('#card-content-checklist-tasks').show();
                    $('.footer-conecting').show();

                    $('#card-content-checklist-tasks').html(html);
                }
            });
        }
    }

    function selectCheckbox(row) {
        var checkbox = row.querySelector('input[type="checkbox"]');
        if (checkbox) {
            checkbox.checked = !checkbox.checked; // toggle
        }
    }

    function backToChecklist() {
        $('#card-content-checklist').show();
        $('#card-content-checklist-tasks').hide();
        $('.footer-conecting').hide();
    }

	$(document).ready(function(){
        const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$("#form_modal").modal({
			show:true
		});

        $('.select2').select2({
			dropdownParent: $('#form_modal') 
		});

        $('#board_id').change(function(){
            var board_id = $(this).val();
            $.ajax({
                type: "POST",
                url: '<?php echo site_url(); ?>pasti/transaksi/tiket_board_connecting_card',
                data: {
                    board_id : board_id,
                    board_card_id : '<?=$board_card_id?>',
                    checklist_id : '<?=$checklist_id?>',
                    type : 'ALL',
                },
                dataType: 'html',
                success: function(html) {
                    $('#card-content-checklist').show();
                    $('#card-content-checklist-tasks').hide();
                    $('.footer-conecting').hide();

                    $('#card-content-checklist').html(html);
                }
            });
        });

        $("#form-connecting-board").on("submit", function(e) {
			var form     = $('#form-connecting-board')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>pasti/transaksi/tiket_board_connecting_save';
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
					$('.form-connecting-board-loading').show(); 
					$('.form-connecting-board-save').attr('disabled','disabled');
				},
				success: function (dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});

					if (dt.status == 'success') 
					{
						setTimeout(function() {
                            $('#form_modal').modal('hide');
							loadDataBoard();
							$('.form-connecting-board-loading').hide(); 
							$('.form-connecting-board-save').prop('disabled', false);
						}, 200);
					}
					else
					{
						setTimeout(function(){ 
							$('.form-connecting-board-loading').hide(); 
							$('.form-connecting-board-save').prop('disabled', false);
						}, 200);
					}
				}
			});
			e.preventDefault();
		});
	});
</script>