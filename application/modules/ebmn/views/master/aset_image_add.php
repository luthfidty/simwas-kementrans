<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/css/fileinput.css" media="all" rel="stylesheet" type="text/css"/>
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.css" media="all" rel="stylesheet" type="text/css"/>

<div class="modal fade" id="form_modal">
    <div class="modal-dialog modal-lg ffRoboto fs14">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h6>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <?php 
            // 1. Ambil ID dari URL agar tidak hilang saat submit
            $kategori_decoded = base64_decode($this->uri->segment(4));
            $id_decoded       = base64_decode($this->uri->segment(5));

            // 2. Gunakan URL spesifik untuk form_open agar ID tetap menempel di URL saat di-POST
            echo form_open_multipart('ebmn/master/aset_image_add/'.$this->uri->segment(4).'/'.$this->uri->segment(5), 'class="form-horizontal form-validation"'); 
            ?>
            
            <div class="modal-body">
                <div class="form-group row">
                    <label class="col-sm-12">Foto</label>
                    <div class="col-sm-12">
                        <div class="file-loading">
                            <input name="files[]" data-show-upload="false" class="file" type="file" accept="image/png, image/gif, image/jpeg, image/jpg" multiple data-min-file-count="0" data-theme="fas">
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="modal-footer justify-content-between">
                <input type="hidden" name="bmn_aset_kategori" value="<?= $kategori_decoded ?>">
                <input type="hidden" name="bmn_aset_id" value="<?= $id_decoded ?>">
                
                <button type="button" class="btn btn-sm btn-default" data-dismiss="modal">Close</button>
                <button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-sm btn-success" name="submit" value="submit">Upload Foto</button>
            </div>
            <?php echo form_close()?>
        </div>
    </div>
</div>

<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/piexif.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/sortable.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/fileinput.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/fas/theme.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.js" type="text/javascript"></script>

<script type="text/javascript">
    $(document).ready(function(){
        $('#form_modal').modal('show');
        // Inisialisasi plugin fileinput
        $(".file").fileinput({
            theme: 'fas',
            showUpload: false,
            allowedFileExtensions: ['jpg', 'png', 'gif', 'jpeg']
        });
    });
</script>