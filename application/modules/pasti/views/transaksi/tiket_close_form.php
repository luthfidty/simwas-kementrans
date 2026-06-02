<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/css/fileinput.css" media="all" rel="stylesheet" type="text/css"/>
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.css" media="all" rel="stylesheet" type="text/css"/>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/piexif.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/sortable.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/fileinput.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/fr.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/es.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/fas/theme.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.js" type="text/javascript"></script>
<?php
if ($detail->eksternal == 1) {
    $foto_user = base_url().'/assets/simwas-assets/dist/img/user_blank.png';
} else {
    if ($pemohon->foto == '0' || $pemohon->foto == '') {
        $foto_user = base_url().'/assets/simwas-assets/dist/img/user_blank.png';
    } else {
        $foto_user = $pemohon->foto;
    }
}
?>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content fs14">
			<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation"'); ?>
			<div class="modal-header ffRoboto">
				<h4 class="modal-title fs16"><i class="fa fa-angle-double-right mr-2"></i><?=$toolbar_title?> <b class="ffSystemUi"><?=$detail->kode_tiket?></b></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body pt-2 ffRoboto">
				<div class="row">
                    <div class="col-sm-6 mt-2">
                        <div class="card shadow-none border">
                            <div class="card-header">
                                <h3 class="card-title fs16"><i class="fa fa-ticket mr-2"></i>Informasi Tiket</h3>
                                <div class="card-tools mr-0">
                                    <span class="px-2 rounded-pill ffSystemUi fs14 fw600 badge <?php if ($detail->prioritas_nama == 'Tinggi') { echo 'badge-danger'; } else if ($detail->prioritas_nama == 'Sedang') { echo 'badge-warning'; } else if ($detail->prioritas_nama == 'Rendah') { echo 'badge-success'; } ?>"><i class="fa fa-info-circle mr-1"></i>Prioritas <?=$detail->prioritas_nama?></span>
                                </div>
                            </div>
                            <div class="card-body py-2">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <table class="table table-sm mb-0">
                                            <tr>
                                                <td class="border-0" width="35%">Kode Tiket</td>
                                                <td class="border-0" width="1%">:</td>
                                                <td class="border-0"><?=$detail->kode_tiket?></td>
                                            </tr>
                                            <tr>
                                                <td class="border-0" width="35%">Nama Layanan</td>
                                                <td class="border-0" width="1%">:</td>
                                                <td class="border-0">Layanan <?=$detail->layanan_nama?></td>
                                            </tr>
                                            <tr>
                                                <td class="border-0" width="35%">Kategori Layanan</td>
                                                <td class="border-0" width="1%">:</td>
                                                <td class="border-0"><?=$detail->kategori_nama?></td>
                                            </tr>
                                            <tr>
                                                <td class="border-0" width="35%">Sub Kategori Layanan</td>
                                                <td class="border-0" width="1%">:</td>
                                                <td class="border-0"><?=$detail->kategori_sub_nama?></td>
                                            </tr>
                                            <tr>
                                                <td class="border-0" width="35%">Tanggal Pengajuan</td>
                                                <td class="border-0" width="1%">:</td>
                                                <td class="border-0"><?=tanggal7($detail->tanggal_pengajuan)?> - <?=date('H:i A', strtotime($detail->tanggal_pengajuan))?></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 mt-2">
                        <div class="card shadow-none border card-primary card-outline card-outline-tabs">
                            <div class="card-header">
                                <h3 class="card-title fs16"><i class="fas fa-user mr-2"></i>Informasi Pemohon</h3>
                            </div>
                            <div class="card-body py-2">
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="d-flex">
                                            <img class="profile-user-img" src="<?=$foto_user?>" alt="User profile picture">
                                            <div class="w-available ml-3">
                                                <h5 class="text-left ffSystemUi fw600"><?=$detail->pengaju_nama?></h5>
                                                <ul class="list-group list-group-unbordered ffRoboto fs14 mb-0">
                                                    <li class="list-group-item py-1 border-0">
                                                        <a class=""><?=$detail->pengaju_satker?></a>
                                                    </li>
                                                    <?php
                                                    if ($detail->eksternal == '0' && $pemohon->tim_kerja != '') {
                                                        ?>
                                                        <li class="list-group-item py-1 border-0">
                                                            <a class=""><?=$pemohon->tim_kerja?></a>
                                                        </li>
                                                        <?php
                                                    }
                                                    ?>
                                                    <li class="list-group-item py-1 border-0">
                                                        <a class=""><?=$detail->pengaju_telp?></a>
                                                    </li>
                                                    <?php
                                                    if ($detail->eksternal == '0' && $pemohon) {
                                                        ?>
                                                        <li class="list-group-item py-1 border-0">
                                                            <a class=""><span class="badge badge-primary bg-primary2 fs14" style="max-width:200px;white-space: nowrap;overflow: hidden;text-overflow: ellipsis;"><?=$pemohon->jabatan?></span></a>
                                                        </li>
                                                        <?php
                                                    }
                                                    ?>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <h5 class="ffSystemUi fw600 fs16 mb-2"><i class="fa fa-info-circle mr-2"></i><?=$detail->judul?></h5>
                        <div class="card p-3 shadow-none bg-light mb-3" style="border: 1px dashed grey;">
                            <div class="ffRoboto fs14"><?=$detail->deskripsi?></div>
                        </div>
                        <?php
                        if ($lampiran) {
                            ?>
                            <h5 class="ffSystemUi fw600 fs16 mb-1 mt-3"><i class="fa fa-link mr-2"></i>Bukti Dukung</h5>
                            <div class="card p-0 mb-3 shadow-none border-0">
                                <div class="row">
                                    <?php
                                    foreach ($lampiran as $row_lampiran) {
                                        ?>
                                        <div class="col-sm-4 mt-2">
                                            <ul class="products-list ul-attachment border rounded p-2">
                                                <li class="item item-attachment mb-0 p-0">
                                                    <div class="product-img item-attachment-label"><?=strtoupper(strtolower($row_lampiran->file_tipe))?></div>
                                                    <div class="product-info item-attachment-info" id="product-info">
                                                        <a href="<?=base_url()?>uploads/lampiran/pasti/<?=$row_lampiran->file_pendukung?>" target="_blank" class="ffSystemUi product-title fw600"><?=$row_lampiran->file_pendukung?></a><br>
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                        <?php
                                    }
                                    ?>
                                </div>
                            </div>
                            <?php
                        }
                        ?>
                    </div>
					<div class="col-sm-12">
                        <h5 class="ffSystemUi fw600 fs16 mb-2"><i class="fa fa-check-circle mr-2"></i>Jawaban Penyelesaian</h5>
						<div class="form-group mb-0">
							<textarea class="form-control form-control-sm textarea" name="deskripsi_selesai" rows="5" placeholder="Isi penyelesaian..."><?=$detail->deskripsi_selesai?></textarea>
						</div>
                        <hr class="hr-dash mb-0">
                        <div class="form-group row mb-1">
                            <label class="col-sm-12 col-form-label">Bukti Pendukung Penyelesaian</label>
                            <div class="col-sm-12">
                                <div class="file-loading">
                                    <input name="files[]" data-show-upload="false" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
                                </div>
                            </div>
                        </div>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between ffRoboto">
				<input type="hidden" name="tiket_id" value="<?=$tiket_id?>">
				<button onclick="return confirm('Apakah anda yakin tiket akan diproses selesai?');" class="btn btn-md btn-success btn-block rounded-pill mb-1 fs14 fw800" type="submit" value="close" name="close">Proses Selesai <i class="fa fa-check"></i></button>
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

        tinymce.init({
			selector: '.textarea',
			plugins: 'print preview paste importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount imagetools textpattern noneditable help charmap quickbars emoticons',
			menubar: 'file edit view insert format tools table help',
			toolbar: 'undo redo | bold italic underline strikethrough | fontselect fontsizeselect formatselect | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview save print | insertfile image media template link anchor codesample | ltr rtl',
			height: 300,
			toolbar_mode: 'sliding',
			setup: function (editor) {
				editor.on('change', function () {
					editor.save();
				});
			}
		});
	});
</script>