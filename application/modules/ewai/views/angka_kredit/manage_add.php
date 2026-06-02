<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content ffRoboto fs14">
			<div class="modal-header">
				<h4 class="modal-title fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
      <?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-unsur"'); ?>
			<div class="modal-body">
				<div class="row">
          <div class="col-sm-6">
            <table class="table table-bordered table-sm fs14">
              <thead class="fw800">
                <tr>
                  <td align="center" colspan="3" style="background: aliceblue;">Penugasan Nomor <?=$result->nomor_st?></td>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td width="15%">Judul</td>
                  <td width="1%">:</td>
                  <td><?=$result->judul?></td>
                </tr>
                <tr>
                  <td>Periode</td>
                  <td width="1%">:</td>
                  <td><?=tanggal2($result->start_date)?> s.d. <?=tanggal2($result->end_date)?></td>
                </tr>
                <tr>
                  <td>Tipe</td>
                  <td width="1%">:</td>
                  <td><?=$result->tipe_nama?></td>
                </tr>
                <tr>
                  <td>Sub Tipe</td>
                  <td width="1%">:</td>
                  <td><?=$result->sub_tipe_nama?></td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="col-sm-6">
            <table class="table table-bordered table-sm fs14">
              <thead class="fw800">
                <tr>
                  <td align="center" colspan="3" style="background: aliceblue;">Keterangan Perorangan</td>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td width="30%">Nama</td>
                  <td width="1%">:</td>
                  <td><?=$result->gelar_depan?> <?=$result->auditor_nama?> <?=$result->gelar_belakang?></td>
                </tr>
                <tr>
                  <td>NIP</td>
                  <td width="1%">:</td>
                  <td><?=$result->nip?></td>
                </tr>
                <!-- <tr>
                  <td>Tempat Tanggal Lahir</td>
                  <td width="1%">:</td>
                  <td><?=$result->tempat_lahir?>, <?=$result->tgl_lahir?></td>
                </tr> -->
                <tr>
                  <td>Pangkat/Golongan</td>
                  <td width="1%">:</td>
                  <td><?=$result->pangkat?> / <?=$result->golongan?></td>
                </tr>
                <tr>
                  <td>Jabatan Auditor</td>
                  <td width="1%">:</td>
                  <td><?=$result->jabatan_nama?></td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="col-sm-12" id="list-butir">
            <!-- Ajax List Butir -->
          </div>
          <div class="col-sm-12" id="form-ak">
            <!-- Ajax Form Angka Kredit -->
          </div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<button type="button" class="btn btn-sm btn-default" data-dismiss="modal">Close</button>
				<button type="button" class="btn btn-sm btn-primary unsur-save" name="submit" value="submit" id="submit">Save changes</button>
			</div>
			<?php echo form_close()?>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
    const Toast = Swal.mixin({
      toast: true,
      position: 'bottom-end',
      showConfirmButton: false,
      timer: 3000
    });

    $("#form_modal").modal({
      show:true,
      backdrop:'static'
    });

    list_butir('<?=$internal_id?>','<?=$auditor_id?>','<?=$unsur_sub_butir_id?>','ADD');
	});

  function list_butir(internal_id, auditor_id, unsur_sub_butir_id, action) {
    $.ajax({
      url: '<?php echo site_url();?>ewai/angka_kredit/manage_list_butir/'+btoa(internal_id)+'/'+btoa(auditor_id)+'/'+btoa(unsur_sub_butir_id)+'/'+btoa(action),
      dataType: 'html',
      success: function (data) {
        $('#list-butir').html(data);
      }
    });
  }

  function change_butir(unsur_sub_butir_id) {
    $.ajax({
      url: '<?php echo site_url();?>ewai/angka_kredit/manage_change_butir/'+btoa(unsur_sub_butir_id),
      dataType: 'json',
      success: function (dt) {
        $('#unsur_id').val(dt.unsur_id);
        $('#unsur_sub_id').val(dt.unsur_sub_id);
        $('#unsur_sub_butir_id').val(dt.unsur_sub_butir_id);
        $('#satuan_angka_kredit').val(dt.satuan_angka_kredit);
      }
    });
  }

  function form_ak(internal_id, auditor_id, unsur_sub_butir_id) {
    $.ajax({
      url: '<?php echo site_url();?>ewai/angka_kredit/manage_form/'+btoa(internal_id)+'/'+btoa(auditor_id)+'/'+btoa(unsur_sub_butir_id),
      dataType: 'html',
      success: function (data) {
        $('#form-ak').html(data);
      }
    });
  }
</script>
