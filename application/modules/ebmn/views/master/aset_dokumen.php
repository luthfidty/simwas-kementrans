<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/css/fileinput.css" media="all" rel="stylesheet" type="text/css"/>
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.css" media="all" rel="stylesheet" type="text/css"/>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/piexif.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/sortable.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/fileinput.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/fr.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/es.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/fas/theme.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.js" type="text/javascript"></script>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-lg ffRoboto fs14">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h6>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open_multipart($this->uri->uri_string(), 'id="form-dokumen" class="form-horizontal form-validation" '); ?>
			<div class="modal-body">
                <div class="row">
                    <!-- <?php
                    if ($detail_gambar) {
                        ?>
                        <div class="col-sm-12 text-center">
							<img class="pic-1 w-75" src="<?php echo base_url().'uploads/lampiran/ebmn/master/'.$detail_gambar[0]->file_pendukung?>">
                        </div>
                        <?php
                    }
                    ?> -->
                    <div class="col-sm-6">
                        <table class="table table-sm table-bordered mb-0">
                            <tr style="background: antiquewhite;">
                                <td colspan="3" align="center"><strong>Data Aset</strong></td>
                            </tr>
                            <tr>
                                <td width="28%">Kode NUP</td>
                                <td width="1%">:</td>
                                <td><?=$detail->nup?></td>
                            </tr>
                            <tr>
                                <td>Nama Barang</td>
                                <td width="1%">:</td>
                                <td><?=$detail->nama_barang?></td>
                            </tr>
                            <tr>
                                <td>Merk</td>
                                <td width="1%">:</td>
                                <td><?=$detail->merk?></td>
                            </tr>
                            <tr>
                                <td>Tipe</td>
                                <td width="1%">:</td>
                                <td><?=$detail->type?></td>
                            </tr>
                            <tr>
                                <td>Kelompok</td>
                                <td width="1%">:</td>
                                <td><?=$detail->kelompok?></td>
                            </tr>
                            <tr>
                                <td>Sub Kelompok</td>
                                <td width="1%">:</td>
                                <td><?=$detail->sub_kelompok?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-sm-6">
                        <table class="table table-sm table-bordered mb-0">
                            <tr style="background: antiquewhite;">
                                <td colspan="3" align="center"><strong>Data Dokumen</strong></td>
                            </tr>
                            <tr>
                                <td width="25%">No. Rangka</td>
                                <td width="1%">:</td>
                                <td><?=$detail->no_rangka?></td>
                            </tr>
                            <tr>
                                <td>No. Mesin</td>
                                <td width="1%">:</td>
                                <td><?=$detail->no_mesin?></td>
                            </tr>
                            <tr>
                                <td>No. BPKB</td>
                                <td width="1%">:</td>
                                <td><?=$detail->no_bpkb?></td>
                            </tr>
                            <tr>
                                <td>No. STNK</td>
                                <td width="1%">:</td>
                                <td><?=$detail->no_stnk?></td>
                            </tr>
                            <tr>
                                <td>No. Polisi</td>
                                <td width="1%">:</td>
                                <td><?=$detail->no_polisi?></td>
                            </tr>
                            <tr>
                                <td>No. SPK</td>
                                <td width="1%">:</td>
                                <td><?=$detail->no_spk?><?php if ($detail->tanggal_spk != '') echo ' / '.tanggal2($detail->tanggal_spk)?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-sm-12">
                        <div id="space-dokumen"></div>
                    </div>
                </div>
                <div class="card card-body mb-0 shadow-none border mt-3">
                    <div class="form-group row mb-0">
                        <label class="col-sm-12 col-form-label">File Pendukung</label>
                        <div class="col-sm-12">
                            <div class="file-loading">
                                <input name="files[]" data-show-upload="false" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <label class="col-sm-12 col-form-label">Keterangan</label>
                        <div class="col-sm-12">
                            <textarea name="keterangan" class="form-control form-control-sm" rows="3" placeholder="Keterangan"></textarea>
                        </div>
                    </div>
                </div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="bmn_aset_kategori" value="<?=$kategori?>">
				<input type="hidden" name="bmn_aset_id" value="<?=$id?>">
				<button type="button" class="btn btn-sm btn-default" data-dismiss="modal">Close</button>
				<button type="submit" onclick="return confirm('Apakah anda yakin dokumen sudah benar?');" class="btn btn-sm btn-success fotm-dokumen-save" name="submit" value="submit"><img class="dnone fotm-dokumen-loading" src="<?php echo base_url(); ?>loading.gif"> Upload</button>
			</div>
			<?php echo form_close()?>
		</div>
	</div>
</div>

<script type="text/javascript">
    $(".file").fileinput({
        showPreview: false,
        previewFileType: "image",
        browseClass: "btn btn-default",
        browseLabel: "Browse...",
    });
    
    function loadDokumen() {
        $.ajax({
            type: "POST",
            url: "<?php echo base_url('ebmn/master/aset_dokumen_list') ?>",
            data: {
                kategori: '<?=$kategori?>',
                id: '<?=$id?>',
            },
            success: function (data) {
                $('#space-dokumen').html(data);
            }
        });
    }

	$(document).ready(function(){
        const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('#form_modal').modal('show');

        loadDokumen();

        $("#form-dokumen").on("submit", function(e) {
			var form     = $('#form-dokumen')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>ebmn/master/aset_dokumen_save';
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
					$('.form-dokumen-loading').show(); 
					$('.form-dokumen-save').attr('disabled','disabled');
				},
				success: function (dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});

					if (dt.status == 'success') 
					{
						setTimeout(function() {
							loadDokumen();
							$('.form-dokumen-loading').hide(); 
							$('.form-dokumen-save').prop('disabled', false);
                            $('input[name="keterangan"]').val('');
                            $('input[name="files[]"]').fileinput('clear');
						}, 200);
					}
					else
					{
						setTimeout(function(){ 
							$('.form-dokumen-loading').hide(); 
							$('.form-dokumen-save').prop('disabled', false);
						}, 200);
					}
				}
			});
			e.preventDefault();
		});
	});
</script>
