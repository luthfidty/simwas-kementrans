
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/css/fileinput.css" media="all" rel="stylesheet" type="text/css"/>
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.css" media="all" rel="stylesheet" type="text/css"/>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/piexif.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/sortable.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/fileinput.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/fr.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/es.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/fas/theme.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.js" type="text/javascript"></script>
<style type="text/css">
    .buttons-collection {
        font-size: 14px;
    }
    .buttons-copy {
        font-size: 14px;
    }
	.cpointer {
		cursor: pointer;
	}
	.products-list>.item {
		padding: 0;
		padding-top: 0.50rem;
		padding-bottom: 0.50rem;
		border-bottom:1px #ccc dashed;
		border-radius:0;
		background: whitesmoke;
	}
	.products-list .product-img {
		float: left;
	}
	.products-list .product-title {
		color: #007bff;
		font-weight: 200;
		overflow-wrap: anywhere;
		font-family: sans-serif;
	}
	.products-list .product-info {
		margin-left: 100px;
	}
	.item-attachment-label {
		padding: 0;
		line-height: 50px;
		width: 90px;
		height: 50px;
		text-align: -webkit-center;
		font-weight: 800;
		font-size: 14px;
		color: #5e6c84;
		background: rgba(9,30,66,.04);
		margin-right: 10px;
		margin-left: 10px;
		font-family: sans-serif;
	}
	.ul-attachment {
		max-height : 300px;
		overflow:auto;
		margin-bottom: 10px;
		border-radius: 5px;
	}
    .fixedElement {
        position:sticky;
        top:80px;
    }
</style>
<?php
if ($this->auth->role_id() == 1) {
	$akses_manage = true;
} else {
    if ($akses_ppk)
    {
        if ($header->status == 0 || $header->status == 2 || $header->status == 4 || $header->status == 7)
        {
            $akses_manage = true;
        }
        else
        {
            $akses_manage = false;
        }
    }
    else if ($akses_bendahara)
    {
        if ($header->status == 0 || $header->status == 4 || $header->status == 5)
        {
            $akses_manage = true;
        }
        else
        {
            $akses_manage = false;
        }
    }
    else
    {
        if ($header->status == 0 || $header->status == 4)
        {
            $akses_manage = true;
        }
        else
        {
            $akses_manage = false;
        }
    }
}
?>
<section class="content ffRoboto fw200">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-9">
				<div class="fixedElement">
                    <div class="card shadow-none border">
                        <div class="card-body fs14 pb-0" style="overflow: auto;">
                            <div class="row">
                                <div class="col-sm-12 mb-3">
                                    <table class="table table-sm table-bordered" id="datatable" width="100%">
                                        <thead>
                                            <tr class="ffSystemUi fw600">
                                                <td align="center" colspan="12" class="fw800">DAFTAR PENERIMA HONOR SATUAN TUGAS</td>
                                            </tr>
                                            <tr class="ffSystemUi fw600">
                                                <td class="align-middle" align="center" width="1%">NO</td>
                                                <td class="align-middle" align="center" width="20%">NAMA</td>
                                                <td class="align-middle" align="center" width="15%">NIP</td>
                                                <td class="align-middle" align="center" width="15%">NWPW</td>
                                                <td class="align-middle" align="center" width="1%">GOL</td>
                                                <td class="align-middle" align="center" width="1%">TARIF PPH PS 21</td>
                                                <td class="align-middle" align="center">JABATAN</td>
                                                <td class="align-middle" align="center" width="1%">JUMLAH BULAN</td>
                                                <td class="align-middle" align="center" width="8%">HONOR PERBULAN</td>
                                                <td class="align-middle" align="center" width="8%">JUMLAH KOTOR</td>
                                                <td class="align-middle" align="center" width="8%">JUMLAH PPH PS 21</td>
                                                <td class="align-middle" align="center" width="8%">JUMLAH BERSIH</td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no      = 1;
                                            $thonor  = 0;
                                            $tkotor  = 0;
                                            $tpph21  = 0;
                                            $tbersih = 0;
                                            foreach ($detail as $row) {
                                                $thonor  += $row->tarif_honor;
                                                $tkotor  += $row->total_kotor;
                                                $tpph21  += $row->total_pph21;
                                                $tbersih += $row->total_bersih;
                                                ?>
                                                <tr>
                                                    <td align="center"><?=$no++?>.</td>
                                                    <td><?=$row->pegawai_nama?></td>
                                                    <td><?=$row->pegawai_nip?></td>
                                                    <td><?=$row->pegawai_npwp?></td>
                                                    <td align="center"><?=$row->pegawai_golongan?></td>
                                                    <td align="center"><?=$row->tarif_pph21 * 1?>%</td>
                                                    <td><?=$row->sk_jabatan_nama?></td>
                                                    <td align="center"><?=$header->periode_bulan?></td>
                                                    <td align="right"><?=rupiah2($row->tarif_honor)?></td>
                                                    <td align="right"><?=rupiah2($row->total_kotor)?></td>
                                                    <td align="right"><?=rupiah2($row->total_pph21)?></td>
                                                    <td align="right"><?=rupiah2($row->total_bersih)?></td>
                                                </tr>
                                                <?php
                                            }
                                            ?>
                                        </tbody>
                                        <tfoot>
                                            <tr class="ffSystemUi fw600">
                                                <td align="center" colspan="8">TOTAL</td>
                                                <td align="right"><?=rupiah2($thonor)?></td>
                                                <td align="right"><?=rupiah2($tkotor)?></td>
                                                <td align="right"><?=rupiah2($tpph21)?></td>
                                                <td align="right"><?=rupiah2($tbersih)?></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
				</div>
			</div>
			<div class="col-sm-3">
				<div class="fixedElement">
                    <div class="card shadow-none border-0 mb-2">
                        <div class="card-body fs14 p-0" style="overflow: auto;">
                            <table class="table table-sm table-bordered">
                                <tr>
                                    <td colspan="3" align="center" class="ffSystemUi fw600">INFORMASI SK</td>
                                </tr>
                                <tr>
                                    <td width="30%">Nomor SK</td>
                                    <td width="1%">:</td>
                                    <td><?=$header->nomor?></td>
                                </tr>
                                <tr>
                                    <td width="30%">Jenis SK</td>
                                    <td width="1%">:</td>
                                    <td><?=$header->jenis_sk?></td>
                                </tr>
                                <tr>
                                    <td>Uraian</td>
                                    <td>:</td>
                                    <td><?=$header->uraian?></td>
                                </tr>
                                <tr>
                                    <td>Tanggal SK</td>
                                    <td>:</td>
                                    <td><?=tanggal2($header->tanggal)?></td>
                                </tr>
                                <tr>
                                    <td>Tahun SK</td>
                                    <td>:</td>
                                    <td><?=$header->periode_tahun?></td>
                                </tr>
                                <tr>
                                    <td>Periode SK</td>
                                    <td>:</td>
                                    <td><?=date('M', strtotime($header->periode_awal))?> s.d. <?=date('M', strtotime($header->periode_akhir))?> (<?=$header->periode_bulan?> Bulan)</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12">
                            <span class="fw800 fs14"><i class="fas fa-dollar fcgreen mr-1 fs12"></i> Total Biaya</span>
                            <div class="card p-2 mb-2" style="border: 1px dashed grey;box-shadow: none;display: flow-root;">
                                <span class="fcgrey fs14 float-left">Jumlah Kotor</span> <span class="fcgreen fw600 fs14 float-right"><?=rupiah2($tkotor)?></span>
                                <br>
                                <span class="fcgrey fs14 float-left">Jumlah PPh21</span> <span class="fcgreen fw600 fs14 float-right"><?=rupiah2($tpph21)?></span>
                            </div>
                            <div class="card p-2 mb-2" style="border: 1px dashed green;background: aliceblue;box-shadow: none;">
                                <span class="fcgreen" style="font-size: 24px;font-weight: 800;font-family: 'Source Sans Pro';">Rp. <b class="float-right"><?=rupiah2($tbersih)?></b></span>
                            </div>
                        </div>

                        <div class="col-sm-12">
                            <span class="fw800 fs14"><i class="fa fa-file-alt fcgreen mr-1 fs12"></i> Lampiran SK</span>
                            <?php
                            if ($header->file_pendukung != '') {
                                ?>
                                <ul class="products-list ul-attachment">
                                    <li class="item item-attachment fs14">
                                        <div class="product-img item-attachment-label"><?=strtoupper(strtolower('PDF'))?></div>
                                        <div class="product-info item-attachment-info" id="product-info">
                                            <a href="<?=base_url().'uploads/lampiran/espj/'.$header->file_pendukung?>" target="_blank" class="product-title"><?=$header->file_pendukung?></a> <?php if ($akses_manage) { ?><a href="<?=site_url().'espj/admin/master_sk_delete_lampiran/'.base64_encode($header->id)?>" class="ml-1" onclick="return confirm('Apakah anda yakin akan menghapus bukti lampiran ini?');" title="Hapus Bukti Lampiran"><i class="fa fa-trash fcred"></i></a><?php } ?>
                                        </div>
                                    </li>
                                </ul>
                                <?php
                            } else {
                                ?>
                                <h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2 border mb-2 mt-1"><i class="fa fa-warning mr-2"></i>Belum ada lampiran SK</h6>
                                <?php
                            }
                            ?>
                            <?php
                            if ($akses_manage) {
                                ?>
                                <div class="row">
                                    <div class="col-sm-12">
                                        <button type="button" class="btn btn-block btn-default btn-sm mb-2 action-lampiran"><i class="fa fa-upload"></i><br>Unggah Surat Keputusan</button>
                                    </div>
                                </div>
                                <?php
                            }
                            ?>
                        </div>

                        <div class="col-sm-12">
                            <div class="row">
                                <div class="col-sm-6">
                                    <button class="btn btn-sm btn-default btn-block mt-2 mb-2 fw800 action-ubah" type="button">Ubah SK</button>
                                </div>
                                <div class="col-sm-6">
                                    <button class="btn btn-sm btn-danger btn-block mt-2 mb-2 fw800 action-hapus" type="button">Hapus SK</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
        $("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": false,
			"paging": false,
			"aaSorting": [],
			"ordering": false,
			"info": true,
			"buttons": [
				'colvis',
				'copyHtml5',
				],
		});

        $('.action-ubah').on('click', function() {
			var url = '<?php echo site_url();?>espj/admin/master_sk_add/<?=base64_encode($header->id)?>';
			window.open(url, "_self");
		});

        $('.action-hapus').on('click', function() {
            var setuju = confirm('Apakah anda yakin akan menghapus SK ini?');
            if (setuju == true) {
                var url = '<?php echo site_url();?>espj/admin/master_sk_delete/<?=base64_encode($header->id)?>';
			    window.open(url, "_self");
            }
		});

        $('.action-lampiran').on('click', function() {
			$.ajax({
				url: '<?php echo site_url();?>espj/admin/master_sk_lampiran/<?=base64_encode($header->id)?>',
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
		});
	});
</script>
