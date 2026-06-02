
<style type="text/css">
	.fcorange {
		color: #f96d01;
	}
	.bgorange {
		background: #f96d01;
	}
	.fcprimary {
		color: #0194f3;
	}
	.bgprimary {
		background: #0194f3;
	}
	.fcdarkblue {
		color: darkblue;
	}
	.fcdarkred {
		color: #a60009 !important;
	}
	.box-border {
		position: initial !important;
		border: 1px solid #cccccc;
		box-shadow: rgb(3 18 26 / 20%) 0px 1px 2px;
		margin-bottom: 15px;
		border-radius: 6px !important;
	}
	.space-content::-webkit-scrollbar {
		display: none;
	}
	.width-available {
		width: -webkit-fill-available;
	}
	.card-header-title {
		position: absolute;
		bottom: 8px;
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
  .dnone {
    display: none;
  }
  .card-body.p-0 .table tbody>tr>td:first-of-type, .card-body.p-0 .table tbody>tr>th:first-of-type, .card-body.p-0 .table thead>tr>td:first-of-type, .card-body.p-0 .table thead>tr>th:first-of-type {
    padding: .3rem;
  }
  .card-body.p-0 .table tbody>tr>td:last-of-type, .card-body.p-0 .table tbody>tr>th:last-of-type, .card-body.p-0 .table thead>tr>td:last-of-type, .card-body.p-0 .table thead>tr>th:last-of-type {
    padding: .3rem;
  }
  .lha {
		font-family: Arial, Helvetica, sans-serif;
		width: 21cm;
		min-height: 29.7cm;
		padding: 1cm;
		margin: 1cm auto;
		border: 1px #dadada solid;
		background: white;
		font-size: 12pt;
		line-height: 24px;
		color: #000;
		text-align: justify;
		box-shadow: 0 0 20px rgb(0 0 0 / 20%);
	}
  .fs11pt {
    font-size: 11pt;
  }
  .lh5 {
    line-height: 5px;
  }
  .tvalign {
    vertical-align: top;
  }
  .datepicker-dropdown {
		margin-top: 58px;
	}
	.cpointer {
		cursor: pointer;
	}
</style>
<section class="content ffRoboto">
	<div class="container-fluid">
		<div class="row">
      <div class="col-sm-3">
        <div class="card">
          <div class="card-header">
						<h3 class="card-title fs16">
              <h3 class="card-title fs14"><i class="fa fa-filter fcprimary"></i> Filter :</h3>
            </h3>
          </div>
          <div class="card-body fs14 p-3">
						<div class="row">
							<div class="col-sm-12">
								<div class="form-group">
									<label>Satuan Kerja</label>
                  <?=form_dropdown('satker_id',$list_satker,set_value('satker_id',isset($default['satker_id']) ? $default['satker_id'] : $satker_id),'', "id='satker_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
              <div class="col-sm-12">
								<div class="form-group">
									<label>Tipe Pengajuan</label>
                  <?=form_dropdown('tipe_pengajuan',$list_tipe_pengajuan,set_value('tipe_pengajuan',isset($default['tipe_pengajuan']) ? $default['tipe_pengajuan'] : $tipe_pengajuan),'', "id='tipe_pengajuan' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
              <div class="col-sm-12">
								<div class="form-group">
									<label>Status Usulan</label>
                  <?=form_dropdown('status_usulan',$list_status_usulan,set_value('status_usulan',isset($default['status_usulan']) ? $default['status_usulan'] : $status_usulan),'', "id='status_usulan' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
              <div class="col-sm-12">
								<button class="btn btn-secondary btn-sm fw800 fcwhite" type="button" value="cari" name="cari" id="cari" style="width: 100%;border-color: #0194f3;background: #0194f3;"><i class="fa fa-search"></i> Cari</button>
							</div>
            </div>
          </div>
        </div>
      </div>
			<div class="col-sm-9">
        <div class="card">
          <div class="card-header">
						<h3 class="card-title fs16">
              <img id="loading-content" class="dnone" src="<?php echo base_url(); ?>loading.gif"> <span id="title-content">Silahkan pilih pegawai dibawah ini untuk diajukan KGB</span>
            </h3>
					</div>
          <div class="card-body p-0">
            <div id="space-content"></div>
          </div>
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		loadListContent('<?=$satker_id?>','<?=$tipe_pengajuan?>','<?=$status_usulan?>');

    $('body').on('click', '.open-form-kgb', function() {
      var pegawai_nama   = $(this).attr("id").split(":")[0];
      var pegawai_id     = $(this).attr("id").split(":")[1];
			var tipe_pengajuan = $("#tipe_pengajuan").val();
      var kgb_id         = $(this).attr("id").split(":")[2];
			manage_formulir_kgb(pegawai_id, tipe_pengajuan, kgb_id);
      $('#title-content').html('Formulir KGB A.n. '+pegawai_nama);
		});

    $('body').on('click', '.upload-lampiran', function() {
      var kode       = $(this).attr("id").split(":")[0];
      var pegawai_id = $(this).attr("id").split(":")[1];
      var kategori   = $(this).attr("id").split(":")[2];
      manage_lampiran_kgb(kode, pegawai_id, kategori);
    });

    $('body').on('click', '.preview', function() {
      var kgb_id = $(this).attr("id");
      var url = "<?php echo site_url();?>ewai/transaksi/pengajuan_kgb_preview/"+btoa(kgb_id);
			window.open(url, "_blank");
    });

    $('body').on('click', '.ajukan', function() {
      var setuju = confirm('Apakah anda yakin data KGB ini akan diajukan?');
      if(setuju==true)
      {
        var kgb_id = $(this).attr("id");
        manage_status_kgb(kgb_id, 1);
      }
		});

    $('body').on('click', '.verifikasi', function() {
      var setuju = confirm('Apakah anda yakin data KGB ini akan diverifikasi?');
      if(setuju==true)
      {
        var kgb_id = $(this).attr("id");
        manage_status_kgb(kgb_id, 2);
      }
		});

    $('body').on('click', '.ajukan-ppabp', function() {
      var setuju = confirm('Apakah anda yakin data KGB ini akan diajukan ke PPABP?');
      if(setuju==true)
      {
        var kgb_id = $(this).attr("id");
        manage_status_kgb(kgb_id, 4);
      }
		});

    $('body').on('click', '.proses-ppabp', function() {
      var setuju = confirm('Apakah anda yakin data KGB ini akan diproses?');
      if(setuju==true)
      {
        var kgb_id = $(this).attr("id");
        manage_status_kgb(kgb_id, 5);
      }
		});

    $('body').on('click', '.kembalikan', function(e) {
			e.preventDefault();
			var kgb_id = $(this).attr("id");
			var status = 3;
			$.ajax({
				url: '<?php echo site_url(); ?>ewai/transaksi/pengajuan_kgb_reject/'+btoa(kgb_id)+'/'+btoa(status),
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
					$('#activator').html(data);
				}
			});
		});

    $('body').on('click', '.back', function() {
      var satker_id      = $("#satker_id").val();
      var tipe_pengajuan = $("#tipe_pengajuan").val();
			var status_usulan  = $("#status_usulan").val();
			loadListContent(satker_id, tipe_pengajuan, status_usulan);
      $('#title-content').html('Silahkan pilih pegawai dibawah ini untuk diajukan KGB');
		});

		$('#cari').on('click', function() {
			var satker_id      = $("#satker_id").val();
      var tipe_pengajuan = $("#tipe_pengajuan").val();
			var status_usulan  = $("#status_usulan").val();
			loadListContent(satker_id, tipe_pengajuan, status_usulan);
      $('#title-content').html('Silahkan pilih pegawai dibawah ini untuk diajukan KGB');
		});
	});

  function loadListContent(satker_id, tipe_pengajuan, status_usulan)
	{
		$.ajax({
			url: '<?php echo site_url(); ?>ewai/transaksi/pengajuan_kgb_list/'+btoa(satker_id)+'/'+btoa(tipe_pengajuan)+'/'+btoa(status_usulan),
			dataType: 'html',
      beforeSend: function() {
				$("#loading-content").show();
				loadListPlaceholder('space-content');
			},
			success: function (result) {
				setTimeout(function(){
					$('#space-content').html(result);
					$("#loading-content").hide();
				}, 1000);
			}
		});
	}

  function manage_formulir_kgb(pegawai_id, tipe_pengajuan, kgb_id)
  {
    $.ajax({
			url: '<?php echo site_url(); ?>ewai/transaksi/pengajuan_kgb_form/'+btoa(pegawai_id)+'/'+btoa(tipe_pengajuan)+'/'+btoa(kgb_id),
			dataType: 'html',
      beforeSend: function() {
				$("#loading-content").show();
				loadContentPlaceholder('space-content');
			},
			success: function (result) {
				setTimeout(function(){
					$('#space-content').html(result);
					$("#loading-content").hide();
				}, 1000);
			}
		});
  }

  function manage_status_kgb(kgb_id, status)
  {
    const Toast = Swal.mixin({
      toast: true,
      position: 'bottom-end',
      showConfirmButton: false,
      timer: 3000
    });
    $.ajax({
      url: '<?php echo site_url(); ?>ewai/transaksi/save_kgb_status',
      type: "POST",
      dataType: 'json',
      data: {
        kgb_id: kgb_id,
        status: status,
      },
      success: function (dt) {
        Toast.fire({
          icon: dt.status,
          title: dt.msg
        });
        if (dt.status == 'success')
        {
          manage_formulir_kgb(dt.pegawai_id, dt.tipe, dt.kgb_id);
        }
      }
    });
  }

  function manage_lampiran_kgb(kode, pegawai_id, kategori)
  {
    $.ajax({
      url: '<?php echo site_url(); ?>ewai/transaksi/pengajuan_kgb_form_lampiran/'+btoa(kode)+'/'+btoa(pegawai_id)+'/'+btoa(kategori),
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
        $('#activator').html(data);
      }
    });
  }

  function loadListPlaceholder(id_content)
	{
    var loading = '';
		loading += '<div class="col-sm-12 p-0">';
		loading += '<div class="ph-item border-none m-0 p-0 pt-3">';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big mt-0"></div>';
		loading += '</div>';
		loading += '</div>';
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

  function loadContentPlaceholder(id_content)
  {
    var loading = '';
    loading += '<div class="ph-item m-0" style="padding: 50px 70px;">';
    loading += '<div class="ph-col-2">';
    loading += '<div class="ph-picture"></div>';
    loading += '</div>';
    loading += '<div>';
    loading += '<div class="ph-row">';
    loading += '<div class="ph-col-2 empty"></div>';
    loading += '<div class="ph-col-10 big"></div>';
    loading += '<div class="ph-col-8 big empty"></div>';
    loading += '<div class="ph-col-4 big"></div>';
    loading += '<div class="ph-col-6 big empty"></div>';
    loading += '<div class="ph-col-6 big"></div>';
    loading += '<div class="ph-col-6 empty"></div>';
    loading += '<div class="ph-col-6"></div>';
    loading += '<div class="ph-col-4 empty"></div>';
    loading += '<div class="ph-col-8"></div>';
    loading += '<div class="ph-col-4 empty"></div>';
    loading += '<div class="ph-col-8"></div>';
    loading += '</div>';
    loading += '</div>';
    loading += '<div class="ph-col-12">';
    loading += '<div class="ph-row">';
    loading += '<div class="ph-col-12"></div>';
    loading += '</div>';
    loading += '</div>';
    loading += '<div class="ph-col-12">';
    loading += '<div class="ph-row">';
    loading += '<div class="ph-col-12 big empty"></div>';
    loading += '<div class="ph-col-4 big empty"></div>';
    loading += '<div class="ph-col-4 big"></div>';
    loading += '<div class="ph-col-4 big empty"></div>';
    loading += '<div class="ph-col-4 empty"></div>';
    loading += '<div class="ph-col-4"></div>';
    loading += '<div class="ph-col-4 empty"></div>';
    loading += '</div>';
    loading += '</div>';
    loading += '<div class="ph-col-2">';
    loading += '<div class="ph-row">';
    loading += '<div class="ph-col-12"></div>';
    loading += '</div>';
    loading += '</div>';
    loading += '<div class="ph-col-10">';
    loading += '<div class="ph-row">';
    loading += '<div class="ph-col-12"></div>';
    loading += '</div>';
    loading += '</div>';
    loading += '<div class="ph-col-2">';
    loading += '<div class="ph-row">';
    loading += '<div class="ph-col-12"></div>';
    loading += '</div>';
    loading += '</div>';
    loading += '<div class="ph-col-10">';
    loading += '<div class="ph-picture"></div>';
    loading += '</div>';
    loading += '<div class="ph-col-12">';
    loading += '<div class="ph-row">';
    loading += '<div class="ph-col-4 big empty"></div>';
    loading += '<div class="ph-col-4 big"></div>';
    loading += '<div class="ph-col-4 big empty"></div>';
    loading += '</div>';
    loading += '</div>';
    loading += '<div class="ph-col-2">';
    loading += '<div class="ph-row">';
    loading += '<div class="ph-col-12"></div>';
    loading += '</div>';
    loading += '</div>';
    loading += '<div class="ph-col-10">';
    loading += '<div class="ph-row">';
    loading += '<div class="ph-col-12"></div>';
    loading += '</div>';
    loading += '</div>';
    loading += '<div class="ph-col-2">';
    loading += '<div class="ph-row">';
    loading += '<div class="ph-col-12"></div>';
    loading += '</div>';
    loading += '</div>';
    loading += '<div class="ph-col-10">';
    loading += '<div class="ph-picture"></div>';
    loading += '<div class="ph-picture m-0"></div>';
    loading += '</div>';
    loading += '<div class="ph-col-12">';
    loading += '<div class="ph-row">';
    loading += '<div class="ph-col-12 big"></div>';
    loading += '</div>';
    loading += '</div>';
    loading += '<div class="ph-col-12">';
    loading += '<div class="ph-row">';
    loading += '<div class="ph-col-12 big empty"></div>';
    loading += '<div class="ph-col-12 big empty"></div>';
    loading += '<div class="ph-col-8 empty"></div>';
    loading += '<div class="ph-col-2"></div>';
    loading += '<div class="ph-col-2 empty"></div>';
    loading += '<div class="ph-col-8 empty"></div>';
    loading += '<div class="ph-col-4"></div>';
    loading += '</div>';
    loading += '</div>';
    loading += '<div class="ph-col-8">';
    loading += '<div class="ph-row">';
    loading += '<div class="ph-col-12 big empty"></div>';
    loading += '</div>';
    loading += '</div>';
    loading += '<div class="ph-col-2">';
    loading += '<div class="ph-picture"></div>';
    loading += '</div>';
    loading += '<div class="ph-col-2">';
    loading += '<div class="ph-row">';
    loading += '<div class="ph-col-12 big empty"></div>';
    loading += '</div>';
    loading += '</div>';
    loading += '<div class="ph-col-12">';
    loading += '<div class="ph-row">';
    loading += '<div class="ph-col-8 empty"></div>';
    loading += '<div class="ph-col-2"></div>';
    loading += '<div class="ph-col-2 empty"></div>';
    loading += '<div class="ph-col-12 big empty"></div>';
    loading += '<div class="ph-col-2"></div>';
    loading += '<div class="ph-col-10 empty"></div>';
    loading += '<div class="ph-col-4"></div>';
    loading += '<div class="ph-col-8 empty"></div>';
    loading += '</div>';
    loading += '</div>';
    loading += '</div>';

    $("#"+id_content+"").html(loading);
  }
</script>
