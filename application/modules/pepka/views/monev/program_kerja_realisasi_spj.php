<div class="modal fade" id="form_modal_realisasi">
	<div class="modal-dialog">
		<div class="modal-content ffRoboto">
			<div class="modal-header">
				<h5 class="modal-title fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?> <b style="color: #ffc107;"><?=$unit_kerja->nama?></b></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body fs14">
                <div class="form-group row mb-0">
                    <div class="col-lg-12 col-sm-12">
                        <table class="table table-striped table-sm mb-0">
                            <thead>
                                <tr class="tb-header-bg">
                                    <td align="center">Perjadin Pegawai</td>
                                    <td align="center">Honor Narasumber</td>
                                    <td align="center">Non Perjadin</td>
                                    <td align="center">Paket Meeting</td>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td width="25%" align="right"><?=rupiah2($spj_peserta->jumlah_realisasi)?></td>
                                    <td width="25%" align="right"><?=rupiah2($spj_narsum->jumlah_realisasi)?></td>
                                    <td width="25%" align="right"><?=rupiah2($non_perjadin->jumlah_realisasi)?></td>
                                    <td width="25%" align="right"><?=rupiah2($paket_meeting->jumlah_realisasi)?></td>
                                </tr>
                            </tbody>
                        </table>
                        <table class="table table-striped table-sm fw800 fs16 ffSystemUi mb-0">
                            <tfooter>
                                <tr>
                                    <td colspan="4" align="center">Total</td>
                                </tr>
                                <tr>
                                    <td class="text-success" colspan="4" align="center"><?=rupiah2($spj_peserta->jumlah_realisasi + $spj_narsum->jumlah_realisasi + $non_perjadin->jumlah_realisasi + $paket_meeting->jumlah_realisasi)?></td>
                                </tr>
                            </tfooter>
                        </table>
                    </div>
                </div>
			</div>
			<div class="modal-footer justify-content-between fs14">
				<button type="button" class="btn btn-sm btn-default" data-dismiss="modal" style="width: 100%">Close</button>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#form_modal_realisasi').modal('show');	
	});
</script>