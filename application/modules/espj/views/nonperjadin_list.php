<div class="kegiatan-content">
  <?php
  if ($result)
  {
    foreach ($result as $row)
    {
      $tanggal_pelaksanaan = tanggal($row->created_on);

      if ($row->status == '0')
      {
        $status_spj       = '<i class="fa fa-info-circle"></i> Belum Diajukan';
        $status_spj_cl = '#6c757d';
      }
      else if ($row->status == '1')
      {
        $status_spj       = '<i class="fa fa-clock-o"></i> Menunggu Persetujuan PPK';
        $status_spj_cl = 'orange';
      }
      else if ($row->status == '2')
      {
        $status_spj       = '<i class="fa fa-check-circle"></i> Diterima PPK';
        $status_spj_cl = '#3c8dbc';
      }
      else if ($row->status == '3')
      {
        $status_spj       = '<i class="fa fa-star"></i> Menunggu Persetujuan Bendahara';
        $status_spj_cl = '#28a745';
      }
      else if ($row->status == '4')
      {
        $status_spj       = '<i class="fa fa-times-circle"></i> Dikembalikan PPK';
        $status_spj_cl = '#dc3545';
      }
      else if ($row->status == '5')
      {
        $status_spj       = '<i class="fa fa-clock-o"></i> Proses Pembayaran';
        $status_spj_cl = '#ffc107';
      }
      else if ($row->status == '6')
      {
        $status_spj       = '<i class="fa fa-thumbs-up"></i> Telah Dibayar';
        $status_spj_cl = '#28a745';
      }
      else if ($row->status == '7')
      {
        $status_spj       = '<i class="fa fa-ban"></i> Dikembalikan Bendahara';
        $status_spj_cl = '#dc3545';
      }
      else
      {
        $status_spj       = '<i class="fa fa-info-circle"></i> Belum Diajukan';
        $status_spj_cl = '#6c757d';
      }

      if ($row->status == '0')
      {
        $ttd     = true;
        $ttd_ket = '';
      }
      else
      {
        $ttd     = false;
        $ttd_ket = '';
      }
      ?>
      <div class="card width-available box-border ffRoboto m-2">
        <div class="card-header pd0">
          <div class="row m-0">
            <div class="col-12">
              <button class="btn btn-link width-available pd0 fs14" type="button" style="text-align: left;">
								<span class="ribbon bg-purple"><i class="ion-radio-waves mr-1"></i> <?=$row->pelaksana?></span>
                <?php
                if ($row->nomor_st != '')
                {
                  ?>
                  <span class="ribbon-third"><?=$row->nomor_st?></span>
                  <?php
                }
                ?>
                <span class="ribbon-right" style="border-radius: 0px 5px 0px 10px;margin-right: -7px;background: #e9dcff;"><i class="ion-android-calendar mr-1"></i> <?=$tanggal_pelaksanaan?></span>
								<div class="row mt-2 mb-2" style="display: block;">
									<div class="col-sm-12">
										<span class="fcgrey fw400"><?=$row->uraian?></span>
									</div>
								</div>
							</button>
              <div class="row">
                <div class="col-sm-12 fs12">
                  <div class="ribbon-bottom" style="display: inline-flex;background: white;border: 1px dashed #ccc;color: <?=$status_spj_cl?>;">
                    <span class="fw800">
                      <?=$status_spj?>
                    </span>
                  </div>
                  <?php
                  if ($row->id != null)
                  {
                    ?>
                    <span style="padding:5px;cursor: pointer;border-radius: 5px;" class="open-detail-<?=$row->id?> bgorange ml-2" title="Rincian SPJ"><i class="fa fa-angle-double-right fcwhite"></i> <b class="fcwhite">Rincian SPJ</b></span>
                    <?php
                  }
                  ?>
                  <?php
                  if ($row->status == '0' || $row->status == '4')
                  {
                    ?>
                    <span style="padding:5px;cursor: pointer;border-radius: 5px;" class="open-bukti-<?=$row->id?> bgorange ml-2" title="Upload Bukti"><i class="fa fa-cloud-upload fcwhite"></i> <b class="fcwhite">Upload Bukti</b></span>
                    <?php
                  }
                  ?>
                  <?php
                  if ($ttd == true)
                  {
                    ?>
                    <span style="padding:5px;cursor: pointer;border-radius: 5px;" class="alert-box open-ttd-<?=$row->id?> ml-2" title="Tanda Tangan Disini"><i class="fas fa-signature fcwhite"></i> <b class="fcwhite">Butuh Tanda Tangan</b></span>
                    <?php
                  }
                  else
                  {
                    echo $ttd_ket;
                  }
                  ?>
                </div>
                <div class="col-sm-12 fs12">
                  <div class="ribbon-bottom" style="display: inline-flex;background: #e9dcff;color:#3949ab;">
                    <?=$row->jenis_belanja_akun?> - <?=$row->jenis_belanja?>
                  </div>
                  <div class="ribbon-bottom" style="display: inline-flex;background: #e9dcff;color:#3949ab;">
                    <?=$row->jenis_belanja_sub_akun?> - <?=$row->jenis_belanja_sub?>
                  </div>
                  <div class="ribbon-bottom" style="display: inline-flex;background: #e9dcff;color:#3949ab;">
                    <?=$row->jenis_belanja_sub_detail?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <script type="text/javascript">
        $('.open-detail-<?=$row->id?>').on('click', function() {
          var url = '<?=site_url()?>espj/transaksi/pengajuan_nonperjadin_review/<?=base64_encode($row->id)?>';
          window.open(url, "_blank");
        });
        $('.open-bukti-<?=$row->id?>').on('click', function() {
          var url = '<?=site_url()?>espj/transaksi/pengajuan_nonperjadin_review/<?=base64_encode($row->id)?>/?actions=bukti';
          window.open(url, "_blank");
        });
        // TANDA TANGAN DIGITAL
        $('.open-ttd-<?=$row->id?>').on('click', function() {
          var url = '<?=site_url()?>espj/transaksi/pengajuan_nonperjadin_review/<?=base64_encode($row->id)?>/?actions=ttd';
          // var url = '<?=site_url()?>api/espj/spj_nonperjadin_ttd/<?=base64_encode($row->id)?>';
          window.open(url, "_self");
        });
      </script>
      <?php
    }
  }
  else
  {
    ?>
    <h5 class="fs14 p-2 m-0 fcred" style="background:antiquewhite;text-align: center;"><i class="fa fa-info-circle"></i> Data Pengajuan Tidak Tersedia</h5>
    <?php
  }
  ?>
</div>
<script type="text/javascript">
  // function search
  var qsRegex;
  var buttonFilter;

  var $grid = $('.kegiatan-content').isotope({
    itemSelector: '.box-border',
    layoutMode: 'fitRows',
    filter: function() {
      var $this = $(this);
      var searchResult = qsRegex ? $this.text().match( qsRegex ) : true;
      var buttonResult = buttonFilter ? $this.is( buttonFilter ) : true;
      return searchResult && buttonResult;
    }
  });

  var $search = $('#search').keyup( debounce( function() {
    qsRegex = new RegExp( $search.val(), 'gi' );
    $grid.isotope();
  }) );

  function debounce( fn, threshold ) {
    var timeout;
    return function debounced() {
      if ( timeout ) {
        clearTimeout( timeout );
      }
      function delayed() {
        fn();
        timeout = null;
      }
      setTimeout( delayed, threshold || 100 );
    };
  }
</script>
