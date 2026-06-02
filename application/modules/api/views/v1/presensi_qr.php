<div class="modal fade" id="modal-qr">
	<div class="modal-dialog modal-md">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fs18 fw200 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
			</div>
			<div class="modal-body ffRoboto fs14 p-2">
                <div class="card shadow-none border m-0">
                    <div class="card-body text-center">
                        <div id="qrcode" style="width:100%;"></div>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="divider-with-dots">
                                    <span class="dot"></span>
                                    <span class="dot"></span>
                                    <span class="dot"></span>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <h5 class="fs16 ffSystemUi text-primary fw600 mb-3">"<?=$detail->judul?>"</h5>
                            </div>
                            <div class="col-sm-12">
                                <table class="table table-bordered">
                                    <tr class="bg-light">
                                        <td align="center" width="50%">Uraian</td>
                                        <td align="center" width="50%">Rincian</td>
                                    </tr>
                                    <tr>
                                        <td align="left">Tanggal Mulai Kegiatan</td>
                                        <td align="left"><?=tanggal7($detail->tanggal_awal)?></td>
                                    </tr>
                                    <tr>
                                        <td align="left">Tanggal Berakhir Kegiatan</td>
                                        <td align="left"><?=tanggal7($detail->tanggal_akhir)?></td>
                                    </tr>
                                    <tr>
                                        <td align="left">Tempat</td>
                                        <td align="left"><?=$detail->lokasi_detail?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
    $(document).ready(function(){
        $("#modal-qr").modal("show");

        const qrCode = new QRCodeStyling({
            width: 300,
            height: 300,
            data: "<?=site_url()?>api/v1/daftar_hadir/<?=base64_encode($daftar_hadir_id)?>",
            image: "<?=base_url()?>uploads/logo-kementrans.png",
            qrOptions: {
                errorCorrection: 'H',
                typeNumber: 10
            },
            dotsOptions: {
                color: "#118eea",
                type: "square"
            },
            backgroundOptions: {
                color: "#ffffff"
            },
            imageOptions: {
                crossOrigin: "anonymous",
                width: 30,          
                hideBackgroundDots: true,
                imageSize: 0.15   
            }
        });

        qrCode.append(document.getElementById("qrcode"));
    });
</script>
