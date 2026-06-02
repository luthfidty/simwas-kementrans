<?php
function custom_echo($x, $length)
{
	if (strlen($x) <= $length) {
		echo $x;
	} else {
		$y = substr($x, 0, $length) . '...';
		echo $y;
	}
}
?>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content fs14 ffRoboto">
			<div class="modal-header bg-success">
				<h5 class="modal-title fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
			<div class="modal-body">
				<div class="row">
					<div class="col-lg-12 col-sm-12">
            <center>
              <h5 class="fs16" style="background: #dee2e6;font-weight: 800;padding: 10px;"><i class="ion ion-clipboard mr-1"></i> Rincian Tindak Lanjut</h5>
            </center>
            <table class="table table-sm mb-0">
              <tr>
                <td colspan="3">
                  <b>Tindak Lanjut (<?=tanggal($detail->tanggal)?>) : </b>
                  <?=$detail->deskripsi?>
                  <?php
                  if (trim($detail->rencana_aksi) != '')
                  {
                    ?>
                    <br>
                    <b>Rencana Aksi (<?=tanggal($detail->tanggal_rencana_aksi)?>) : </b>
                    <?=$detail->rencana_aksi?>
                    <?php
                  }
                  ?>
                  <br>
                  <b>Nilai Tindak Lanjut : </b>
                  <br>
                  <b class="fcgreen"><?=rupiah($detail->nilai)?></b>
                </td>
              </tr>
              <tr>
                <th width="25%">Tanggal Pengajuan Ulang</th>
                <td width="1%">:</td>
                <td>
                  <div class="row">
                    <div class="col-lg-4">
                      <div class="input-group date" id="tanggal_pengajuan" data-target-input="nearest">
                        <input type="text" name="tanggal_pengajuan" value="<?=$detail->tanggal?>" class="form-control form-control-sm datetimepicker-input" data-target="#tanggal_pengajuan" required/>
                        <div class="input-group-append" data-target="#tanggal_pengajuan" data-toggle="datetimepicker">
                          <div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
                        </div>
                      </div>
                    </div>
                  </div>
                </td>
              </tr>
              <tr>
                <th width="25%">Catatan</th>
                <td width="1%">:</td>
                <td>
                  <textarea type="text" rows="6" class="form-control form-control-sm" name="catatan" id="catatan" placeholder="Catatan"></textarea>
                </td>
              </tr>
            </table>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="id" value="<?=$id?>">
				<input type="hidden" name="rekomendasi_satker_id" value="<?=$header->rekomendasi_satker_id?>">
				<div class="col-sm-12 row">
					<div class="col-sm-6">
						<button type="button" class="btn btn-sm btn-block btn-default" data-dismiss="modal">Close <i class="fa fa-times"></i></button>
					</div>
					<div class="col-sm-6">
						<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-sm btn-block btn-success" name="submit" value="submit">Tetapkan Pengajuan Ulang <i class="fa fa-check-circle"></i></button>
					</div>
				</div>
			</div>
			<?php echo form_close()?>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#form_modal').modal('show');

    $('#tanggal_pengajuan').datetimepicker({
      format: 'Y-MM-DD'
    });
	});
</script>
