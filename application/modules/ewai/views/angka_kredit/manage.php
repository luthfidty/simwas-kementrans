<style type="text/css">
.select2-container--default .select2-selection--multiple .select2-selection__choice {
    background-color: #43a047;
    border: 1px solid #1b5e20;
}
.select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
    color: #fff;
}
.select2-container--default .select2-results__option[aria-selected=true] {
		background-color: #5897fb;
    color: white;
}
.select2-results__option[aria-selected] {
    border-top: 0.5px solid #ccc;
}
p {
    margin-bottom: 0rem;
}
table.fixedHeader-floating.no-footer {
    font-family: 'Roboto';
}
.dnone {
	display: none;
}
.morecontent span {
    display: none;
}
.morelink {
    display: block;
}
.cpointer {
	cursor: pointer;
}
.fixedElement {
    position:sticky;
    top:80px;
}
</style>
<section class="content ffRoboto fs14">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-3">
        <div class="fixedElement">
          <div class="card">
            <div class="card-header px-3">
              <h3 class="card-title fs16"><i class="fas fa-coins text-danger"></i> Angka Kredit Saya</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body p-3">
              <div class="row">
                <div class="col-sm-12">
                  <table class="table table-bordered table-sm fs14 mb-0">
                    <tbody>
                      <tr>
                        <td width="30%">Nama</td>
                        <td width="1%">:</td>
                        <td><?=$users->gelar_depan?> <?=$users->auditor_nama?> <?=$users->gelar_belakang?></td>
                      </tr>
                      <tr>
                        <td>NIP</td>
                        <td width="1%">:</td>
                        <td><?=$users->nip?></td>
                      </tr>
                      <tr>
                        <td>Pangkat/Golongan</td>
                        <td width="1%">:</td>
                        <td><?=$users->pangkat?> - <?=$users->golongan?></td>
                      </tr>
                      <tr>
                        <td>Jabatan Auditor</td>
                        <td width="1%">:</td>
                        <td><?=$users->jabatan_nama?></td>
                      </tr>
                      <tr>
                        <td colspan="3" align="center">
                          <h1 class="text-danger mb-0 fw800">0.000</h1>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>

          <div class="card">
            <div class="card-header px-3">
              <h3 class="card-title fs16"><i class="fa fa-filter text-info"></i> Filter</h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body p-3">
              <div class="row">
                <div class="col-sm-12">
                  <div class="form-group">
                    <div class="row">
                      <div class="col-sm-12">
                        <label>Periode Penugasan</label>
                      </div>
                      <div class="col-sm-6">
                        <div class="input-group date" id="tanggal_awal" data-target-input="nearest">
                          <input type="text" name="tanggal_awal" value="<?=$tanggal_awal?>" class="form-control form-control-sm datetimepicker-input tanggal_awal" data-target="#tanggal_awal"/>
                          <div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
                          </div>
                        </div>
                      </div>
                      <div class="col-sm-6">
                        <div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
                          <input type="text" name="tanggal_akhir" value="<?=$tanggal_akhir?>" class="form-control form-control-sm datetimepicker-input tanggal_akhir" data-target="#tanggal_akhir"/>
                          <div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
                            <div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-sm-12">
                  <div class="form-group">
                    <label>Tipe Penugasan</label>
                    <?=form_dropdown('tipe_id',$list_tipe,set_value('tipe_id',isset($default['tipe_id']) ? $default['tipe_id'] : $tipe_id),'', "id='tipe_id' class='form-control form-control-sm select2 tipe_id' style='width: 100%;'")?>
                  </div>
                </div>
                <div class="col-sm-12">
                  <div class="form-group">
                    <label>Sub Tipe Penugasan</label>
                    <?=form_dropdown('sub_tipe_id',$list_sub_tipe,set_value('sub_tipe_id',isset($default['sub_tipe_id']) ? $default['sub_tipe_id'] : $sub_tipe_id),'', "id='sub_tipe_id' class='form-control form-control-sm select2 sub_tipe_id' style='width: 100%;'")?>
                  </div>
                </div>
                <div class="col-sm-12">
                  <button class="btn btn-secondary btn-sm fw800 fcwhite" type="button" value="cari" name="cari" id="cari" style="width: 100%;border-color: #0194f3;background: #0194f3;"><i class="fa fa-search"></i> Cari Kegiatan</button>
                </div>
              </div>
            </div>
          </div>
        </div>
			</div>

      <div class="col-sm-9">
        <div class="card">
					<div class="card-header px-3">
						<h3 class="card-title fs16"><i class="fa fa-list text-info"></i> Daftar Penugasan</h3>
					</div>
					<!-- /.card-header -->
					<div class="card-body p-3">
            <div class="row">
							<div class="col-sm-12" id="list">
								<!-- Ajax List -->
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<div class="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
    list('<?=$auditor_id?>','<?=$tanggal_awal?>','<?=$tanggal_akhir?>','<?=$tipe_id?>','<?=$sub_tipe_id?>');

    $('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});

    $('#tipe_id').on('change', function() {
			var tipe_id = $(this).val();
			var html = '<option value="ALL">Pilih Semua</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/audit/manajemen/get_sub_tipe')?>",
				dataType: "json",
				data: {tipe_id: tipe_id},
				success: function(json){
					$.each(json, function(i, value) {
						html +='<option value="'+value.id+'">'+value.nama+'</option>';
					});
					$('#sub_tipe_id').html(html);
				},
			});
		});

    $('body').on('click', '#cari', function() {
      var tanggal_awal  = $('.tanggal_awal').val();
      var tanggal_akhir = $('.tanggal_akhir').val();
      var tipe_id       = $('#tipe_id').val();
      var sub_tipe_id   = $('#sub_tipe_id').val();
      list('<?=$auditor_id?>', tanggal_awal, tanggal_akhir, tipe_id, sub_tipe_id);
		});

    $('body').on('click', '.add', function() {
      var internal_id = $(this).attr('id');
      add(internal_id, '<?=$auditor_id?>', 'ALL');
		});
  });

  function list(auditor_id, tanggal_awal, tanggal_akhir, tipe_id, sub_tipe_id) {
		$.ajax({
			url: '<?php echo site_url();?>ewai/angka_kredit/manage_list/'+btoa(auditor_id)+'/'+btoa(tanggal_awal)+'/'+btoa(tanggal_akhir)+'/'+btoa(tipe_id)+'/'+btoa(sub_tipe_id),
			dataType: 'html',
			success: function (data) {
				$('#list').html(data);
			}
		});
	}

  function add(internal_id, auditor_id, unsur_sub_butir_id) {
    $.ajax({
			url: '<?php echo site_url();?>ewai/angka_kredit/manage_add/'+btoa(internal_id)+'/'+btoa(auditor_id)+'/'+btoa(unsur_sub_butir_id),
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
        $.unblockUI();
        $('.activator').html(data);
			}
		});
  }
</script>
