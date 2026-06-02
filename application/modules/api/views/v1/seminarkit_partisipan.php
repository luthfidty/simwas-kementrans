<div class="modal fade" id="modal-partisipan">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fs18 fw200 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
			</div>
			<div class="modal-body ffRoboto fs14 p-2">
                <div class="card shadow-none border m-0">
                    <div class="card-body text-center">
                        <img src="<?php echo base_url(); ?>uploads/logo-kementrans.png" class="brand-image mt-3">
                        <br>
                        <div class="row">
                            <div class="col-sm-4 align-self-center">
                                <hr class="hr-dash my-2">
                            </div>
                            <div class="col-sm-4">
                                <h3 class="fw800 ffSystemUi mb-0 colorPrimary">SIMWAS</h3>
                            </div>
                            <div class="col-sm-4 align-self-center">
                                <hr class="hr-dash my-2">
                            </div>
                            <div class="col-sm-12">
                                <h5 class="fs16 ffSystemUi fw400 mb-0 mt-3">Partisipan yang telah mengisi Tanda Terima Seminar Kit</h5>
                            </div>
                            <div class="col-sm-12">
                                <div class="divider-with-dots">
                                    <span class="dot"></span>
                                    <span class="dot"></span>
                                    <span class="dot"></span>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="table-responsive">
                                    <table class="table table-sm table-striped table-bordered fs14 ffRoboto mb-0">
                                        <thead>
                                            <tr>
                                                <td class="align-middle" align="center">No</td>
                                                <td class="align-middle" align="center">Nama</td>
                                                <td class="align-middle" align="center">Seminar Kit</td>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no = 1;
                                            foreach ($result_peserta as $row) {
                                                ?>
                                                <tr>
                                                    <td align="center" width="1%"><?=$no++?></td>
                                                    <td align="left">
                                                        <span class="ffSystemUi fw400"><?=$row->nama?></span><br>
                                                        <?php if ($row->jabatan != '') { echo $row->jabatan; } else { echo '-'; } ?><br>
                                                        <?php if ($row->organisasi != '') { echo $row->organisasi; } else { echo '-'; } ?><br>
                                                        <?php if ($row->peran == 1) { echo '<span class="badge badge-primary fs14">Internal</span>'; } else if ($row->peran == 3) { echo '<span class="badge badge-primary fs14">Narasumber</span>'; } else { echo '<span class="badge badge-primary fs14">Eksternal</span>'; } ?>
                                                    </td>
                                                    <td width="15%" class="align-middle"><i class="fa fa-check-circle text-success" style="font-size: 20px;"></i></td>
                                                </tr>
                                                <?php
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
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
		$("#modal-partisipan").modal({
			show:true
		});
	});
</script>
