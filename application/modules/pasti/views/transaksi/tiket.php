<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/css/fileinput.css" media="all" rel="stylesheet" type="text/css"/>
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.css" media="all" rel="stylesheet" type="text/css"/>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/piexif.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/sortable.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/fileinput.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/fr.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/es.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/fas/theme.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.js" type="text/javascript"></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<link href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>
<style>
    .img-circle-sm {
		width: 30px;
		height: 30px;
		border-radius: 10px;
		object-fit: cover;
	}
    .profile-user-img {
        border: none;
        border-radius: 15px;
        margin-left:0px;
        width: 115px;
        height:154px;
        object-fit:cover;
    }
    .direct-chat-img {
        object-fit: cover;
    }
    .direct-chat-success .right>.direct-chat-text {
        background: #e2fdca;
        border-color: #6fa242;
        color: #000000;
        width: fit-content;
        justify-self: right;
    }
    .direct-chat-text {
        background: #f7f7f7;
        width: fit-content;
    }
    .w-available {
        width:-webkit-fill-available;
    }
    p {
		margin-top: 0;
		margin-bottom: 0;
	}
	dl, ol, ul {
		padding-left: 1rem;
		margin-top: 0;
		margin-bottom: 0.5rem;
	}
    .card {
        border-radius: .75rem;
    }
    .item-attachment-label {
		padding: 0;
		line-height: 70px;
		width: 115px;
		height: 70px;
		text-align: -webkit-center;
		font-weight: 800;
		font-size: 20px;
		color: #5e6c84;
		background: rgba(9, 30, 66, .04);
		margin-right: 15px;
		font-family: sans-serif;
        border-radius: .75rem;
	}
    .products-list {
        border-radius: .75rem !important;
    }
    .products-list .product-info {
        margin-left: 130px;
    }
    .products-list .product-title {
        font-weight: 400;
    }
    .products-list>.item {
        background: transparent;
    }
    .timeline {
		width: 100%;
		max-width: 800px;
		background: #fff;
		padding: 0px;
		margin: 0px;
		position: relative;
	}

	.timeline:before {
		content: "";
		position: absolute;
		top: 0px;
		left: calc(33% + 15px);
		bottom: 0px;
		width: 4px;
		background: #ddd;
	}

	.timeline:after {
		content: "";
		display: table;
		clear: both;
	}

	.entry {
		clear: both;
		text-align: left;
		position: relative;
	}

	.entry .title {
		margin-bottom: 0.5em;
		float: left;
		width: 33%;
		padding-right: 0px;
		text-align: right;
		position: relative;
	}

	.entry .title:before {
		content: "";
		position: absolute;
		width: 8px;
		height: 8px;
		border: 4px solid salmon;
		background-color: #fff;
		border-radius: 100%;
		top: 15%;
		right: -24px;
		z-index: 99;
	}

	.entry .title h3 {
		margin: 0;
		font-size: 100%;
	}

	.entry .title p {
		margin: 0;
		font-size: 100%;
	}

	.entry .body {
		margin: 0 0 1em;
		float: right;
		width: 66%;
		padding-left: 30px;
	}

	.entry .body p {
		line-height: 1.4em;
	}

	.entry .body p:first-child {
		margin-top: 0;
		font-weight: 400;
	}

	.entry .body ul {
		color: #aaa;
		padding-left: 0;
		list-style-type: none;
	}

	.entry .body ul li:before {
		content: "–";
		margin-right: 0.5em;
	}
    .cpointer {
        cursor:pointer;
    }
    .dashed {
        border: 1px dashed #ccc;
        border-radius: 10px
    }

    /* Rating */
    .rating {
    display: flex;
    width: 100%;
    justify-content: center;
    overflow: hidden;
    flex-direction: row-reverse;
    height: 150px;
    position: relative;
    }

    .rating-0 {
    filter: grayscale(100%);
    }

    .rating > input {
    display: none;
    }

    .rating > label {
    cursor: pointer;
    width: 40px;
    height: 40px;
    margin-top: auto;
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' width='126.729' height='126.73'%3e%3cpath fill='%23e3e3e3' d='M121.215 44.212l-34.899-3.3c-2.2-.2-4.101-1.6-5-3.7l-12.5-30.3c-2-5-9.101-5-11.101 0l-12.4 30.3c-.8 2.1-2.8 3.5-5 3.7l-34.9 3.3c-5.2.5-7.3 7-3.4 10.5l26.3 23.1c1.7 1.5 2.4 3.7 1.9 5.9l-7.9 32.399c-1.2 5.101 4.3 9.3 8.9 6.601l29.1-17.101c1.9-1.1 4.2-1.1 6.1 0l29.101 17.101c4.6 2.699 10.1-1.4 8.899-6.601l-7.8-32.399c-.5-2.2.2-4.4 1.9-5.9l26.3-23.1c3.8-3.5 1.6-10-3.6-10.5z'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: center;
    background-size: 76%;
    transition: 0.3s;
    }

    .rating > input:checked ~ label,
    .rating > input:checked ~ label ~ label {
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' width='126.729' height='126.73'%3e%3cpath fill='%23fcd93a' d='M121.215 44.212l-34.899-3.3c-2.2-.2-4.101-1.6-5-3.7l-12.5-30.3c-2-5-9.101-5-11.101 0l-12.4 30.3c-.8 2.1-2.8 3.5-5 3.7l-34.9 3.3c-5.2.5-7.3 7-3.4 10.5l26.3 23.1c1.7 1.5 2.4 3.7 1.9 5.9l-7.9 32.399c-1.2 5.101 4.3 9.3 8.9 6.601l29.1-17.101c1.9-1.1 4.2-1.1 6.1 0l29.101 17.101c4.6 2.699 10.1-1.4 8.899-6.601l-7.8-32.399c-.5-2.2.2-4.4 1.9-5.9l26.3-23.1c3.8-3.5 1.6-10-3.6-10.5z'/%3e%3c/svg%3e");
    }

    .rating > input:not(:checked) ~ label:hover,
    .rating > input:not(:checked) ~ label:hover ~ label {
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' width='126.729' height='126.73'%3e%3cpath fill='%23d8b11e' d='M121.215 44.212l-34.899-3.3c-2.2-.2-4.101-1.6-5-3.7l-12.5-30.3c-2-5-9.101-5-11.101 0l-12.4 30.3c-.8 2.1-2.8 3.5-5 3.7l-34.9 3.3c-5.2.5-7.3 7-3.4 10.5l26.3 23.1c1.7 1.5 2.4 3.7 1.9 5.9l-7.9 32.399c-1.2 5.101 4.3 9.3 8.9 6.601l29.1-17.101c1.9-1.1 4.2-1.1 6.1 0l29.101 17.101c4.6 2.699 10.1-1.4 8.899-6.601l-7.8-32.399c-.5-2.2.2-4.4 1.9-5.9l26.3-23.1c3.8-3.5 1.6-10-3.6-10.5z'/%3e%3c/svg%3e");
    }

    .emoji-wrapper {
    width: 100%;
    text-align: center;
    height: 100px;
    overflow: hidden;
    position: absolute;
    top: 0;
    left: 0;
    }

    .emoji-wrapper:before,
    .emoji-wrapper:after {
    content: "";
    height: 15px;
    width: 100%;
    position: absolute;
    left: 0;
    z-index: 1;
    }

    .emoji-wrapper:before {
    top: 0;
    background: linear-gradient(to bottom, white 0%, white 35%, rgba(255, 255, 255, 0) 100%);
    }

    .emoji-wrapper:after {
    bottom: 0;
    background: linear-gradient(to top, white 0%, white 35%, rgba(255, 255, 255, 0) 100%);
    }

    .emoji {
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: 0.3s;
    }

    .emoji > svg {
    margin: 15px 0;
    width: 70px;
    height: 70px;
    flex-shrink: 0;
    }

    #rating-1:checked ~ .emoji-wrapper > .emoji {
    transform: translateY(-100px);
    }

    #rating-2:checked ~ .emoji-wrapper > .emoji {
    transform: translateY(-200px);
    }

    #rating-3:checked ~ .emoji-wrapper > .emoji {
    transform: translateY(-300px);
    }

    #rating-4:checked ~ .emoji-wrapper > .emoji {
    transform: translateY(-400px);
    }

    #rating-5:checked ~ .emoji-wrapper > .emoji {
    transform: translateY(-500px);
    }

    .feedback {
        max-width: 360px;
        background-color: #fff;
        width: 100%;
        padding: 30px;
        border-radius: 8px;
        display: flex;
        flex-direction: column;
        flex-wrap: wrap;
        align-items: center;
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05);
    }

    .tags-look .tagify__dropdown__item{
        display: inline-block;
        vertical-align: middle;
        border-radius: 3px;
        padding: .3em .5em;
        border: 1px solid #CCC;
        background: #F3F3F3;
        margin: .2em;
        font-size: 14px;
        color: black;
        transition: 0s;
        font-family: 'Roboto';
    }

    .tags-look .tagify__dropdown__item--active{
        border-color: black;
    }

    .tags-look .tagify__dropdown__item:hover{
        background: lightyellow;
        border-color: gold;
    }

    .tags-look .tagify__dropdown__item--hidden {
        max-width: 0;
        max-height: initial;
        padding: .3em 0;
        margin: .2em 0;
        white-space: nowrap;
        text-indent: -20px;
        border: 0;
    }
</style>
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
<section class="content fs14 ffRoboto">
	<div class="container-fluid">
        <div class="row">
            <div class="col-sm-8">
                <div class="row">
                    <div class="col-sm-6">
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
                    <div class="col-sm-6">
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
                </div>

                <div class="card p-3 mb-3 shadow-none border">
                    <div class="row">
                        <div class="col-sm-12">
                            <h5 class="ffSystemUi fw600 fs16 mb-3"><i class="fa fa-info-circle mr-2"></i><?=$detail->judul?></h5>
                            <div class="card p-3 mb-0 shadow-none bg-light" style="border: 1px dashed grey;min-height: 150px;">
                                <div class="ffRoboto fs14"><?=$detail->deskripsi?></div>
                            </div>
                            <?php
                            if ($lampiran) {
                                ?>
                                <h5 class="ffSystemUi fw600 fs16 mb-1 mt-3"><i class="fa fa-link mr-2"></i>Bukti Dukung</h5>
                                <div class="card p-0 mb-0 shadow-none border-0">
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
                    </div>
                </div>

                <?php
                if (trim($detail->deskripsi_pending) != '') {
                    ?>
                    <div class="card p-3 mb-3 shadow-none border" style="background:#fefbea;">
                        <div class="row">
                            <div class="col-sm-12">
                                <h5 class="ffSystemUi fw600 fs16 mb-3 text-warning"><i class="fa fa-clock mr-2"></i>Alasan Pending</h5>
                                <div class="card p-3 mb-0 shadow-none bg-light" style="border: 1px dashed grey;">
                                    <div class="ffRoboto fs14"><?=$detail->deskripsi_pending?></div>
                                </div>
                                <?php
                                if ($lampiran_pending) {
                                    ?>
                                    <h5 class="ffSystemUi fw600 fs16 mb-1 mt-3 text-warning"><i class="fa fa-link mr-2"></i>Bukti Dukung</h5>
                                    <div class="card p-0 mb-0 shadow-none border-0" style="background:#fefbea;">
                                        <div class="row">
                                            <?php
                                            foreach ($lampiran_pending as $row_lampiran_pending) {
                                                ?>
                                                <div class="col-sm-4 mt-2">
                                                    <ul class="products-list ul-attachment border bg-white rounded p-2">
                                                        <li class="item item-attachment mb-0 p-0">
                                                            <div class="product-img item-attachment-label"><?=strtoupper(strtolower($row_lampiran_pending->file_tipe))?></div>
                                                            <div class="product-info item-attachment-info" id="product-info">
                                                                <a href="<?=base_url()?>uploads/lampiran/pasti/<?=$row_lampiran_pending->file_pendukung?>" target="_blank" class="ffSystemUi product-title fw600"><?=$row_lampiran_pending->file_pendukung?></a><br>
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
                        </div>
                    </div>
                    <?php
                }
                ?>

                <?php
                if (trim($detail->deskripsi_selesai) != '') {
                    ?>
                    <div class="card p-3 mb-3 shadow-none border" style="background:#effff0;">
                        <div class="row">
                            <div class="col-sm-12">
                                <h5 class="ffSystemUi fw600 fs16 mb-3 text-success"><i class="fa fa-check-circle mr-2"></i>Jawaban Penyelesaian</h5>
                                <div class="card p-3 mb-0 shadow-none bg-light" style="border: 1px dashed grey">
                                    <div class="ffRoboto fs14"><?=$detail->deskripsi_selesai?></div>
                                </div>
                                <?php
                                if ($lampiran_selesai) {
                                    ?>
                                    <h5 class="ffSystemUi fw600 fs16 mb-1 mt-3 text-success"><i class="fa fa-link mr-2"></i>Bukti Dukung Penyelesaian</h5>
                                    <div class="card p-0 mb-0 shadow-none border-0" style="background:#effff0;">
                                        <div class="row">
                                            <?php
                                            foreach ($lampiran_selesai as $row_lampiran_selesai) {
                                                ?>
                                                <div class="col-sm-4 mt-2">
                                                    <ul class="products-list ul-attachment border bg-white rounded p-2">
                                                        <li class="item item-attachment mb-0 p-0">
                                                            <div class="product-img item-attachment-label"><?=strtoupper(strtolower($row_lampiran_selesai->file_tipe))?></div>
                                                            <div class="product-info item-attachment-info" id="product-info">
                                                                <a href="<?=base_url()?>uploads/lampiran/pasti/<?=$row_lampiran_selesai->file_pendukung?>" target="_blank" class="ffSystemUi product-title fw600"><?=$row_lampiran_selesai->file_pendukung?></a><br>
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
                        </div>
                    </div>
                    <?php
                }
                ?>

                <div class="card p-3 mb-3 shadow-none border">
                    <div class="row">
                        <div class="col-sm-12">
                            <h5 class="ffSystemUi fw600 fs16 mb-3"><i class="fa fa-comment-o mr-2"></i>Komentar</h5>
                            <div class="card p-2 mb-0 shadow-none" style="border: 1px dashed grey;">
                                <div class="form-group row mb-0">
                                    <div class="col-sm-12 p-0">
                                        <div class="direct-chat-messages direct-chat-success p-3" id="space-list-komentar" style="height: auto;max-height:400px;"></div>
                                    </div>
                                </div>
                            </div>
			                <?php echo form_open($this->uri->uri_string(), 'id="form-komentar" class="form-horizontal form-validation"'); ?>
                            <div class="form-group row m-0 mt-3">
                                <div class="col-sm-10 mb-3 pl-0">
                                    <div class="file-loading">
                                        <input name="files[]" data-show-upload="false" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
                                    </div>
                                </div>
                                <div class="col-sm-2 mb-3 pr-0">
                                    <input type="hidden" value="<?=$tiket_id?>" name="tiket_id"/>
                                    <button type="submit" class="btn btn-default btn-md btn-block fs14 form-komentar-save" title="Kirim Komentar"><img class="dnone form-komentar-loading" src="<?php echo base_url(); ?>loading.gif"> Kirim<i class="fa fa-paper-plane ml-2"></i></button>
                                </div>
                                <div class="col-sm-12 p-0">
                                    <textarea type="text" class="form-control form-control-sm isi-komentar textarea" name="pesan" placeholder="Isi komentar anda..." rows="3"></textarea>
                                </div>
                            </div>
                            <?php echo form_close(); ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="card p-2 mb-3 shadow-none" style="border: 1px dashed grey;">
                    <?php
                    if ($detail->status == 1) {
                        $status_color = 'warning';
                        $status_icon  = 'fa fa-info-circle';
                    } else if ($detail->status == 2) {
                        $status_color = 'success';
                        $status_icon  = 'fa fa-random';
                    } else if ($detail->status == 3) {
                        $status_color = 'danger';
                        $status_icon  = 'fa fa-times-circle';
                    } else if ($detail->status == 4) {
                        $status_color = 'warning';
                        $status_icon  = 'fa fa-hourglass-2';
                    } else if ($detail->status == 5) {
                        $status_color = 'success';
                        $status_icon  = 'fa fa-check-circle';
                    } else if ($detail->status == 6) {
                        $status_color = 'danger';
                        $status_icon  = 'fa fa-times-circle';
                    } else if ($detail->status == 7) {
                        $status_color = 'primary';
                        $status_icon  = 'fa fa-clock';
                    } else if ($detail->status == 8) {
                        $status_color = 'warning';
                        $status_icon  = 'fa fa-clock';
                    } else if ($detail->status == 9) {
                        $status_color = 'warning';
                        $status_icon  = 'fa fa-hourglass-2';
                    } else if ($detail->status == 10) {
                        $status_color = 'success';
                        $status_icon  = 'fa fa-check-circle';
                    }
                    ?>
                    <span class="fw800 ffSystemUi text-center text-<?=$status_color?>" style="font-size: 20px;"><i class="<?=$status_icon?> mr-2"></i><?=$detail->status_nama?></span>
                </div>
                <?php
                if ($detail->status == 10 && $rating) {
                    ?>
                    <div class="card shadow-none text-white" style="background:hotpink;">
                        <div class="card-body px-3 py-2">
                            <h3 class="card-title fs16 mt-2"><i class="fa fa-angle-double-right mr-2"></i>Tingkat Kepuasan Tiket</h3>
                            <div class="card-tools m-0 text-right">
                                <span class="ffSystemUi fw800" style="font-size: 24px;"><?php if ($rating->rating == 5) { echo 'Excelent <i class="fa fa-angle-double-right"></i> '; } else if ($rating->rating == 4) { echo 'Good <i class="fa fa-angle-double-right"></i> '; } else if ($rating->rating == 3) { echo 'Average <i class="fa fa-angle-double-right"></i> '; } else if ($rating->rating == 2) { echo 'Fair <i class="fa fa-angle-double-right"></i> '; } else if ($rating->rating == 1) { echo 'Poor <i class="fa fa-angle-double-right"></i> '; }  ?><?=$rating->rating * 1?></span><i class="fas fa-star fa-2x text-yellow ml-1"></i>
                            </div>
                            <?php
                            if (trim($rating->feedback) != '') {
                                ?>
                                <div class="card p-2 my-2 shadow-none" style="border: 1px dashed grey;background:#fff4f9;">
                                    <div class="card-text fs14 ffSystemUi" style="color:hotpink;"><i class="fa fa-quote-left mr-2"></i><b>Feedback</b> : <?=$rating->feedback?></div>
                                </div>
                                <?php
                            }
                            ?>
                        </div>
                    </div>
                    <?php
                }
                ?>
		        <?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
                <input type="hidden" name="tiket_id" value="<?=$tiket_id?>">
                <?php
                if ($detail->status == 1 && $akses_admin || $detail->status == 1 && $akses_supervisor || $detail->status == 1 && $akses_agen) {
                    ?>
                    <div class="row mb-3">
                        <div class="col-sm-6 col-6">
                            <button type="submit" onclick="return confirm('Apakah anda yakin tiket pengajuan akan diterima?')" class="btn btn-primary btn-md btn-block rounded-pill fs14" name="terima" value="submit">Terima <i class="fa fa-check"></i></button>
                        </div>
                        <div class="col-sm-6 col-6">
                            <button type="button" class="btn btn-danger btn-md btn-block rounded-pill fs14" data-toggle="modal" data-target="#modal-tolak-verifikator">Kembalikan <i class="fa fa-times"></i></button>
                        </div>
                    </div>
                    <?php
                } else if ($detail->status == 2 && $akses_admin || $detail->status == 2 && $akses_supervisor || $detail->status == 2 && $akses_agen) {
                    if ($detail->approval == 1) {
                        ?>
                        <div class="row mb-3">
                            <div class="col-sm-6 col-6">
                                <button type="button" class="btn btn-default btn-md btn-block rounded-pill fs14 edit-tiket">Klasifikasi Tiket <i class="fa fa-pencil"></i></button>
                            </div>
                            <div class="col-sm-6 col-6">
                                <button type="submit" onclick="return confirm('Apakah anda yakin tiket akan diajukan ke business owner?')" class="btn btn-warning btn-md btn-block rounded-pill fs14" name="ajukan" value="submit">Ajukan Ke Business Owner <i class="fa fa-angle-double-right"></i></button>
                            </div>
                        </div>
                        <?php
                    } else {
                        ?>
                        <div class="row mb-3">
                            <div class="col-sm-6 col-6">
                                <button type="button" class="btn btn-default btn-md btn-block rounded-pill fs14 edit-tiket">Klasifikasi Tiket <i class="fa fa-pencil"></i></button>
                            </div>
                            <div class="col-sm-6 col-6">
                                <button type="submit" onclick="return confirm('Apakah anda yakin tiket akan diproses untuk dikerjakan?')" class="btn btn-success btn-md btn-block rounded-pill fs14" name="proses_pengerjaan" value="submit">Proses Pengerjaan <i class="fa fa-check"></i></button>
                            </div>
                        </div>
                        <?php
                    }
                } else if ($detail->status == 4 && $akses_approval) {
                    ?>
                    <div class="row mb-3">
                        <div class="col-sm-12">
                            <div class="card p-2 mb-3 shadow-none" style="border: 1px dashed grey;">
                                <span class="fw800 ffSystemUi text-center" style="font-size: 20px;"><i class="fa fa-signal text-blue mr-2"></i>Prioritas</span>
                                <?=form_dropdown('prioritas_id',$list_prioritas,set_value('prioritas_id',isset($default['prioritas_id']) ? $default['prioritas_id'] : $detail->prioritas_id),'', "id='prioritas_id' class='form-control form-control-sm select2' style='width: 100%;' required")?>
                            </div>
                        </div>
                        <div class="col-sm-12 col-12">
                            <button type="submit" onclick="return confirm('Apakah anda yakin tiket pengajuan akan diterima?')" class="btn btn-success btn-md btn-block rounded-pill fs14 mb-3" name="setujui" value="submit">Setujui <i class="fa fa-check"></i></button>
                        </div>
                        <div class="col-sm-6 col-6">
                            <button type="button" class="btn btn-warning btn-md btn-block rounded-pill fs14 manage-hold">Hold <i class="fa fa-clock-o"></i></button>
                            <!-- <button type="button" class="btn btn-warning btn-md btn-block rounded-pill fs14" data-toggle="modal" data-target="#modal-pending-bo">Hold <i class="fa fa-clock"></i></button> -->
                        </div>
                        <div class="col-sm-6 col-6">
                            <button type="button" class="btn btn-danger btn-md btn-block rounded-pill fs14" data-toggle="modal" data-target="#modal-tolak-bo">Tolak <i class="fa fa-times"></i></button>
                        </div>
                    </div>
                    <?php
                } else if ($detail->status == 5) {
                    ?>
                    <div class="row mb-3">
                        <div class="col-sm-6 col-6">
                            <button type="button" class="btn btn-warning btn-md btn-block rounded-pill fs14 manage-hold">Pengerjaan Ditunda <i class="fa fa-clock-o"></i></button>
                        </div>
                        <div class="col-sm-6 col-6">
                            <button type="submit" onclick="return confirm('Apakah anda yakin tiket akan diproses untuk dikerjakan?')" class="btn btn-success btn-md btn-block rounded-pill fs14" name="proses_pengerjaan" value="submit">Proses Pengerjaan <i class="fa fa-check"></i></button>
                        </div>
                    </div>
                    <?php
                } else if ($detail->status == 7 && $akses_admin || $detail->status == 7 && $akses_supervisor || $detail->status == 7 && $akses_agen) {
                    if ($detail->approval == 1) {
                        ?>
                        <div class="row mb-3">
                            <div class="col-sm-6 col-6">
                                <!-- <button type="submit" onclick="return confirm('Apakah anda yakin tiket akan diproses untuk direviu Business Owner?')" class="btn btn-warning btn-md btn-block rounded-pill fs14" name="reviu" value="submit">Reviu Business Owner <i class="fa fa-angle-double-right"></i></button> -->
                                <button type="button" class="btn btn-warning btn-md btn-block rounded-pill fs14 manage-reviu">Reviu Business Owner <i class="fa fa-angle-double-right"></i></button>
                            </div>
                            <div class="col-sm-6 col-6">
                                <button type="button" class="btn btn-success btn-md btn-block rounded-pill fs14 manage-close">Proses Selesai <i class="fa fa-check"></i></button>
                            </div>
                        </div>
                        <?php
                    } else {
                        ?>
                        <div class="row mb-3">
                            <div class="col-sm-6 col-6">
                                <button type="button" class="btn btn-warning btn-md btn-block rounded-pill fs14 manage-hold">Pengerjaan Ditunda <i class="fa fa-clock-o"></i></button>
                            </div>
                            <div class="col-sm-6 col-6">
                                <button type="button" class="btn btn-success btn-md btn-block rounded-pill fs14 manage-close">Proses Selesai <i class="fa fa-check"></i></button>
                            </div>
                        </div>
                        <?php
                    }
                } else if ($detail->status == 8 && $akses_admin || $detail->status == 8 && $akses_supervisor || $detail->status == 8 && $akses_agen) {
                    if ($detail->approval == 1) {
                        ?>
                        <div class="row mb-3">
                            <div class="col-sm-6 col-6">
                                <button type="submit" onclick="return confirm('Apakah anda yakin tiket akan diajukan ke business owner?')" class="btn btn-warning btn-md btn-block rounded-pill fs14" name="ajukan" value="submit">Ajukan Ke Business Owner <i class="fa fa-angle-double-right"></i></button>
                            </div>
                            <div class="col-sm-6 col-6">
                                <button type="submit" onclick="return confirm('Apakah anda yakin tiket akan diproses untuk dikerjakan?')" class="btn btn-success btn-md btn-block rounded-pill fs14" name="proses_pengerjaan" value="submit">Proses Pengerjaan <i class="fa fa-check"></i></button>
                            </div>
                        </div>
                        <?php
                    } else {
                        ?>
                        <div class="row mb-3">
                            <div class="col-sm-12 col-12">
                                <button type="submit" onclick="return confirm('Apakah anda yakin tiket akan diproses untuk dikerjakan?')" class="btn btn-success btn-md btn-block rounded-pill fs14" name="proses_pengerjaan" value="submit">Proses Pengerjaan <i class="fa fa-check"></i></button>
                            </div>
                        </div>
                        <?php
                    }
                    ?>
                    <?php
                } else if ($detail->status == 9 && $akses_admin || $detail->status == 9 && $akses_supervisor || $detail->status == 9 && $akses_agen) {
                    ?>
                    <div class="row mb-3">
                        <div class="col-sm-12">
                            <button type="submit" onclick="return confirm('Apakah anda yakin tiket akan diproses selesai?')" class="btn btn-success btn-md btn-block rounded-pill fs14" name="selesai" value="submit">Proses Selesai <i class="fa fa-check"></i></button>
                        </div>
                    </div>
                    <?php
                }
                ?>
                <?php echo form_close(); ?>
                <div class="card shadow-none border card-primary card-outline card-outline-tabs">
                    <div class="card-header">
						<h3 class="card-title fs16"><i class="fas fa-users mr-2"></i>Assigment</h3>
                        <?php
                        if ($detail->status == 2 || $detail->status == 5 || $detail->status == 7 || $detail->status == 8) {
                            if ($akses_admin || $akses_supervisor || $akses_agen) {
                                ?>
                                <div class="card-tools m-0">
                                    <span class="add-assignment cpointer fs16" title="Manage Assigntment"><i class="fa fa-plus text-success"></i></span>
                                </div>
                                <?php
                            }
                        }
                        ?>
                    </div>
                    <div class="card-body p-2">
                        <div id="space-list-assignment"></div>
                    </div>
                </div>
                <div class="card shadow-none border">
                    <div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-tags mr-2"></i>Tags</h3>
                        <?php
                        if ($akses_admin || $akses_supervisor || $akses_agen) {
                            ?>
                            <div class="card-tools m-0">
                                <button type="button" class="manage-tags btn btn-xs btn-default cpointer rounded-pill px-2 fs14" title="Manage Tags">Manage</button>
                            </div>
                            <?php
                        }
                        ?>
                    </div>
                    <div class="card-body px-2 pt-0 pb-2">
                        <div id="space-list-tags"></div>
                    </div>
                </div>
                <div class="card shadow-none border">
                    <div class="card-header">
						<h3 class="card-title fs16"><i class="fas fa-stopwatch mr-2"></i>Service Level Agreement</h3>
                    </div>
                    <div class="card-body p-2">
                        <table class="table table-sm mb-0">
                            <tr>
                                <td class="border-0" width="33%">Waktu Respon</td>
                                <td class="border-0" align="center" width="1%">:</td>
                                <td class="border-0"><?php if ($sla->response_time == null) { echo '-'; } else { echo formatTime($sla->response_time); }?></td>
                            </tr>
                            <tr>
                                <td class="border-0" width="33%">Waktu Pengerjaan</td>
                                <td class="border-0" align="center" width="1%">:</td>
                                <td class="border-0"><?php if ($sla->completion_time == null) { echo '-'; } else { echo formatTime($sla->completion_time); }?></td>
                            </tr>
                            <tr>
                                <td class="border-0" width="33%">Waktu Total</td>
                                <td class="border-0" align="center" width="1%">:</td>
                                <td class="border-0"><?php if ($sla->total_time == null) { echo '-'; } else { echo formatTime($sla->total_time); }?></td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="card shadow-none border card-primary card-outline card-outline-tabs">
                    <div class="card-header">
						<h3 class="card-title fs16"><i class="fas fa-clock-o mr-2"></i>Informasi Histori Pengajuan</h3>
                    </div>
                    <div class="card-body p-0">
                        <div id="space-list-log" style="height: auto;max-height:400px;overflow-y:auto;overflow-x:hidden;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="modal-tolak-verifikator">
	<div class="modal-dialog">
		<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
		<div class="modal-content bg-default ffRoboto">
			<div class="modal-header">
				<h4 class="modal-title fs16">Alasan</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group mb-0">
							<textarea class="form-control form-control-sm" name="catatan" rows="3" placeholder="Alasan penolakan..." required></textarea>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="tiket_id" value="<?=$tiket_id?>">
				<button onclick="return confirm('Apakah anda yakin akan mengembalikan tiket pengajuan ini?');" class="btn btn-md btn-danger btn-block rounded-pill mb-1 fs14 fw800" type="submit" value="tolak" name="kembalikan">Kembalikan <i class="fa fa-times"></i></button>
			</div>
		</div>
		<?php echo form_close()?>
	</div>
</div>

<div class="modal fade" id="modal-tolak-bo">
	<div class="modal-dialog">
		<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
		<div class="modal-content bg-default ffRoboto">
			<div class="modal-header">
				<h4 class="modal-title fs16">Alasan</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group mb-0">
							<textarea class="form-control form-control-sm" name="catatan" rows="3" placeholder="Kosongkan jika tidak ada alasan penolakan..."></textarea>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="tiket_id" value="<?=$tiket_id?>">
				<button onclick="return confirm('Apakah anda yakin akan menolak tiket pengajuan ini?');" class="btn btn-md btn-danger btn-block rounded-pill mb-1 fs14 fw800" type="submit" value="tolak" name="tolak">Tolak <i class="fa fa-times"></i></button>
			</div>
		</div>
		<?php echo form_close()?>
	</div>
</div>

<div class="modal fade" id="modal-pending-bo">
	<div class="modal-dialog">
		<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
		<div class="modal-content bg-default ffRoboto">
			<div class="modal-header">
				<h4 class="modal-title fs16">Alasan</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group mb-0">
							<textarea class="form-control form-control-sm" name="catatan" rows="3" placeholder="Kosongkan jika tidak ada alasan penundaan..."></textarea>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="tiket_id" value="<?=$tiket_id?>">
				<button onclick="return confirm('Apakah anda yakin akan menolak tiket pengajuan ini?');" class="btn btn-md btn-warning btn-block rounded-pill mb-1 fs14 fw800" type="submit" value="pending" name="pending">Hold <i class="fa fa-clock"></i></button>
			</div>
		</div>
		<?php echo form_close()?>
	</div>
</div>

<div id="activator"></div>
<script type="text/javascript">
    function loadTablePlaceholder(id_content)
	{
		var loading = '';
		loading += '<div class="col-sm-12 p-0">';
		loading += '<div class="ph-item border-none m-0 p-0">';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';

		$("#"+id_content+"").html(loading);
	}

    function loadDataTags() {
        $.ajax({
            type: 'GET',
            url: '<?php echo site_url();?>pasti/transaksi/tiket_tags/<?=base64_encode($tiket_id)?>',
            dataType: 'html',
            beforeSend: function() {
				loadTablePlaceholder('space-list-tags');
			},
			success: function (data) {
				$('#space-list-tags').html(data);
			}
        });
    }

    function loadDataKomentar() {
        $.ajax({
            type: 'GET',
            url: '<?php echo site_url();?>pasti/transaksi/tiket_komentar/<?=base64_encode($tiket_id)?>',
            dataType: 'html',
			success: function (data) {
				$('#space-list-komentar').html(data);
                setTimeout(function(){ 
                    var objDiv = document.getElementById("space-list-komentar");
                    objDiv.scrollTo({
                        top: objDiv.scrollHeight,
                        behavior: "smooth"
                    });
                }, 200);
			}
        });
    }

    function loadDataLog() {
        $.ajax({
            type: 'GET',
            url: '<?php echo site_url();?>pasti/transaksi/tiket_log/<?=base64_encode($tiket_id)?>',
            dataType: 'html',
            beforeSend: function() {
				loadTablePlaceholder('space-list-log');
			},
			success: function (data) {
				$('#space-list-log').html(data);
			}
        });
    }

    function loadDataAssignment() {
        $.ajax({
            type: 'GET',
            url: '<?php echo site_url();?>pasti/transaksi/tiket_assignment/<?=base64_encode($tiket_id)?>',
            dataType: 'html',
            beforeSend: function() {
				loadTablePlaceholder('space-list-assignment');
			},
			success: function (data) {
				$('#space-list-assignment').html(data);
			}
        });
    }

    function loadFormAssignment(id) {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>pasti/transaksi/tiket_assignment_form',
			data: {
                tiket_id: '<?=$tiket_id?>',
                id: id,
            },
            dataType: 'html',
            beforeSend: function() {
                $.blockUI({ css: { 
                    border: 'none', 
                    backgroundColor: '#000', 
                    '-webkit-border-radius': '10px', 
                    '-moz-border-radius': '10px', 
                    opacity: .5, 
                    color: '#fff'
                } }); 
            },
            success: function (data) {
                setTimeout(function(){ 
                    $.unblockUI();
                    $('#activator').html(data);
                }, 500);
            }
        });
    }

    function loadFormHold() {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>pasti/transaksi/tiket_hold_form',
			data: {
                tiket_id: '<?=$tiket_id?>'
            },
            dataType: 'html',
            beforeSend: function() {
                $.blockUI({ css: { 
                    border: 'none', 
                    backgroundColor: '#000', 
                    '-webkit-border-radius': '10px', 
                    '-moz-border-radius': '10px', 
                    opacity: .5, 
                    color: '#fff'
                } }); 
            },
            success: function (data) {
                setTimeout(function(){ 
                    $.unblockUI();
                    $('#activator').html(data);
                }, 500);
            }
        });
    }

    function loadFormClose() {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>pasti/transaksi/tiket_close_form',
			data: {
                tiket_id: '<?=$tiket_id?>'
            },
            dataType: 'html',
            beforeSend: function() {
                $.blockUI({ css: { 
                    border: 'none', 
                    backgroundColor: '#000', 
                    '-webkit-border-radius': '10px', 
                    '-moz-border-radius': '10px', 
                    opacity: .5, 
                    color: '#fff'
                } }); 
            },
            success: function (data) {
                setTimeout(function(){ 
                    $.unblockUI();
                    $('#activator').html(data);
                }, 500);
            }
        });
    }

    function loadFormReviu() {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>pasti/transaksi/tiket_reviu_form',
			data: {
                tiket_id: '<?=$tiket_id?>'
            },
            dataType: 'html',
            beforeSend: function() {
                $.blockUI({ css: { 
                    border: 'none', 
                    backgroundColor: '#000', 
                    '-webkit-border-radius': '10px', 
                    '-moz-border-radius': '10px', 
                    opacity: .5, 
                    color: '#fff'
                } }); 
            },
            success: function (data) {
                setTimeout(function(){ 
                    $.unblockUI();
                    $('#activator').html(data);
                }, 500);
            }
        });
    }

    function loadFormRating() {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>pasti/transaksi/tiket_rating_form',
			data: {
                tiket_id: '<?=$tiket_id?>',
                pengaju_id: '<?=$pegawai->id?>'
            },
            dataType: 'html',
            beforeSend: function() {
                $.blockUI({ css: { 
                    border: 'none', 
                    backgroundColor: '#000', 
                    '-webkit-border-radius': '10px', 
                    '-moz-border-radius': '10px', 
                    opacity: .5, 
                    color: '#fff'
                } }); 
            },
            success: function (data) {
                setTimeout(function(){ 
                    $.unblockUI();
                    $('#activator').html(data);
                }, 500);
            }
        });
    }

    function loadFormTiket() {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>pasti/transaksi/tiket_klasifikasi_form',
			data: {
                tiket_id: '<?=$tiket_id?>',
            },
            dataType: 'html',
            beforeSend: function() {
                $.blockUI({ css: { 
                    border: 'none', 
                    backgroundColor: '#000', 
                    '-webkit-border-radius': '10px', 
                    '-moz-border-radius': '10px', 
                    opacity: .5, 
                    color: '#fff'
                } }); 
            },
            success: function (data) {
                setTimeout(function(){ 
                    $.unblockUI();
                    $('#activator').html(data);
                }, 500);
            }
        });
    }

    function loadFormTags() {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>pasti/transaksi/tiket_tags_form',
            data: {
                tiket_id: '<?=$tiket_id?>',
            },
            dataType: 'html',
            beforeSend: function() {
                $.blockUI({ css: {
                    border: 'none',
                    backgroundColor: '#000',
                    '-webkit-border-radius': '10px',
                    '-moz-border-radius': '10px',
                    opacity: .5,
                    color: '#fff'
                } });
            },
            success: function (data) {
                setTimeout(function () {
                    $.unblockUI();
                    $('#activator').html(data);
                }, 500);
            }
        });
    }

    $(".file").fileinput({
        showPreview: false,
        previewFileType: "image",
        browseClass: "btn btn-default",
        browseLabel: "Browse...",
    });

    $(document).ready(function () {
        const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

        $('.select2').select2();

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

        loadDataTags();
        loadDataAssignment();
        loadDataKomentar();
        loadDataLog();

        // Tiket
        $('body').on('click', '.edit-tiket', function() {
            loadFormTiket();
        });

        // Assignment
        $('body').on('click', '.add-assignment', function() {
            loadFormAssignment(null);
        });

        $('body').on('click', '.edit-assignment', function() {
            var id = $(this).attr('data-id');
            loadFormAssignment(id);
        });

        // On Hold
        $('body').on('click', '.manage-hold', function() {
            loadFormHold();
        });

        // Selesai
        $('body').on('click', '.manage-close', function() {
            loadFormClose();
        });

        // Reviu Business Owner
        $('body').on('click', '.manage-reviu', function() {
            loadFormReviu();
        });

        // Manage Tags
        $('body').on('click', '.manage-tags', function() {
            loadFormTags();
        });

        // Save Komentar
        $("#form-komentar").on("submit", function(e) {
			e.preventDefault();
            var komentar = tinymce.activeEditor ? tinymce.activeEditor.getContent() : '';
            if (komentar.trim() === '') {
                alert('Komentar tidak boleh kosong');
                return;
            }

            var form     = $('#form-komentar')[0];
            var data     = new FormData(form);
            var send_url = '<?php echo site_url(); ?>pasti/transaksi/tiket_komentar_save';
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
                    $('.form-komentar-loading').show(); 
                    $('.form-komentar-save').attr('disabled','disabled');
                },
                success: function (dt) {
                    Toast.fire({
                        icon: dt.status,
                        title: dt.msg
                    });

                    if (dt.status == 'success') {
                        loadDataKomentar();
                        // Kosongkan TinyMCE
                        if (tinymce.activeEditor) {
                            tinymce.activeEditor.setContent('');
                        }

                        $(".file").fileinput("clear");
                        $("input[name='files[]']").val('');
                    }

                    setTimeout(function(){ 
                        $('.form-komentar-loading').hide(); 
                        $('.form-komentar-save').prop('disabled', false);
                    }, 200);
                }
            });
		});

        // Cek Rating
        <?php
        if (!$rating) {
            if ($detail->eksternal == '0') {
                if ($detail->status == 10 && $detail->pengaju_id == $pegawai->id) {
                    ?>
                    loadFormRating();
                    <?php
                }
            }
        }
        ?>
    });
</script>
