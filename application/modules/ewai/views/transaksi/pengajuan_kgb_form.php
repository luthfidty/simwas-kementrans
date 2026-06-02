<div class="col-sm-12 p-3 pb-0" style="text-align-last: center;">
  <button type="button" class="btn btn-sm btn-default back" style="width:20%;"><i class="ion-android-arrow-back mr-1"></i>Kembali</button>
  <?php
  if ($detail)
  {
    ?>
    <button type="button" class="btn btn-sm btn-info preview" id="<?=$detail->id?>" style="width:20%;"><i class="fa fa-eye mr-1"></i>Preview <img id="loading-kgb-preview" class="dnone" src="<?php echo base_url(); ?>loading.gif"></button>
    <?php
    if ($detail->status == 0)
    {
      ?>
      <button type="button" class="btn btn-sm btn-warning ajukan" id="<?=$detail->id?>" style="width:20%;"><i class="fa fa-mail-forward mr-1"></i>Ajukan</button>
      <button type="button" class="btn btn-sm btn-success save" id="submit" style="width:20%;"><i class="fa fa-check-circle mr-1"></i>Simpan <img id="loading-kgb-form" class="dnone" src="<?php echo base_url(); ?>loading.gif"></button>
      <?php
    }
    else if ($detail->status == 1)
    {
      ?>
      <button type="button" class="btn btn-sm btn-danger kembalikan" id="<?=$detail->id?>" style="width:20%;"><i class="fa fa-times mr-1"></i>Kembalikan</button>
      <button type="button" class="btn btn-sm btn-success verifikasi" id="<?=$detail->id?>" style="width:20%;"><i class="fa fa-pencil mr-1"></i>Verifikasi</button>
      <?php
    }
    else if ($detail->status == 2)
    {
      ?>
      <button type="button" class="btn btn-sm btn-danger kembalikan" id="<?=$detail->id?>" style="width:19%;"><i class="fa fa-times mr-1"></i>Kembalikan</button>
      <button type="button" class="btn btn-sm btn-warning ajukan-ppabp" id="<?=$detail->id?>" style="width:19%;"><i class="fa fa-mail-forward mr-1"></i>Ajukan Ke PPABP</button>
      <button type="button" class="btn btn-sm btn-success save" id="submit" style="width:19%;"><i class="fa fa-check-circle mr-1"></i>Simpan <img id="loading-kgb-form" class="dnone" src="<?php echo base_url(); ?>loading.gif"></button>
      <?php
    }
    else if ($detail->status == 3)
    {
      ?>
      <button type="button" class="btn btn-sm btn-warning ajukan" id="<?=$detail->id?>" style="width:20%;"><i class="fa fa-mail-forward mr-1"></i>Ajukan</button>
      <button type="button" class="btn btn-sm btn-success save" id="submit" style="width:20%;"><i class="fa fa-check-circle mr-1"></i>Simpan <img id="loading-kgb-form" class="dnone" src="<?php echo base_url(); ?>loading.gif"></button>
      <?php
    }
    else if ($detail->status == 4)
    {
      ?>
      <button type="button" class="btn btn-sm btn-success proses-ppabp" id="<?=$detail->id?>" style="width:20%;"><i class="fa fa-check-circle mr-1"></i>Proses PPABP</button>
      <?php
    }
    ?>
    <?php
  }
  else
  {
    ?>
    <button type="button" class="btn btn-sm btn-success save" id="submit" style="width:20%;"><i class="fa fa-check-circle mr-1"></i>Simpan <img id="loading-kgb-form" class="dnone" src="<?php echo base_url(); ?>loading.gif"></button>
    <?php
  }
  ?>
</div>

<?php
if ($histori)
{
  ?>
  <div class="col-sm-12" style="text-align: -webkit-center;">
    <table class="table table-sm table-bordered fs14" style="width:80%;">
      <tr class="fw800 cpointer" style="background: beige;">
        <td align="center" colspan="10" data-toggle="collapse" data-target="#tr-histori" aria-expanded="false" aria-controls="tr-histori" class="accordion-toggle"><i class="fa fa-info-circle mr-2"></i>Histori KGB a.n <?=$header->nama?> - <?=$header->nip?><i class="fcorange fa fa-caret-down ml-2"></i></td>
      </tr>
      <tr>
        <td class="hiddenRow p-0" colspan="10">
          <div class="accordian-body collapse" id="tr-histori">
            <table class="table table-sm table-bordered mb-0">
              <tr>
                <td align="center" width="1%">No</td>
                <td>Satuan Kerja</td>
                <td>Jabatan</td>
                <td>Gol/Pangkat</td>
                <td>Nomor SK</td>
                <td>Tanggal SK</td>
                <td>Gaji Terakhir</td>
                <td>Gaji Terkini</td>
                <td>TMT</td>
                <td>Masa Kerja</td>
              </tr>
              <?php
              $no = 1;
              foreach ($histori as $row_histori)
              {
                ?>
                <tr>
                  <td align="center"><?=$no++?>.</td>
                  <td><?=$row_histori->satker_nama?></td>
                  <td><?=$row_histori->jabatan?></td>
                  <td><?=$row_histori->pangkat_golongan?></td>
                  <td><b class="fcorange cpointer preview" title="Lihat Draft SK" id="<?=$row_histori->id?>" style="overflow-wrap: anywhere;"><?=$row_histori->nomor?></b></td>
                  <td><?=tanggal2($row_histori->tanggal)?></td>
                  <td align="right"><?=rupiah2($row_histori->gapok_terakhir)?></td>
                  <td align="right"><?=rupiah2($row_histori->gapok_baru)?></td>
                  <td><?=tanggal2($row_histori->tmt_baru)?></td>
                  <td><?=$row_histori->masa_kerja_baru?></td>
                </tr>
                <?php
              }
              ?>
            </table>
          </div>
        </td>
      </tr>
    </table>
  </div>
  <?php
}
?>

<?php
if ($detail)
{
  ?>
  <div class="col-sm-12 pt-0" style="text-align: -webkit-center;">
    <div id="space-lampiran"></div>
  </div>
  <?php
}
?>

<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-kgb"'); ?>
<input type="hidden" name="id" value="<?=$detail->id?>"/>
<input type="hidden" name="tipe" value="<?php if ($detail) { echo $detail->tipe; } else { echo $tipe_pengajuan; }?>"/>
<input type="hidden" name="pegawai_id" value="<?php if ($detail) { echo $detail->pegawai_id; } else { echo $pegawai_id; }?>"/>
<input type="hidden" name="satker_id" value="<?php if ($detail) { echo $detail->satker_id; } else { echo $header->inspektorat_id; }?>"/>
<input type="hidden" name="kop_surat" value="<?=$kop_surat?>"/>
<input type="hidden" name="perpres_kgb" value="<?php if($detail) { echo $detail->perpres_kgb; } else { echo 'PP No.15 Tahun 2019'; }?>"/>
<input type="hidden" name="perpres_kgb_tanggal" value="<?php if($detail) { echo $detail->perpres_kgb_tanggal; } else { echo '2019-03-13'; }?>"/>
<table align="center" width="100%" class="lha fs12 mt-0">
  <tr>
    <td style="display: initial;">
      <table align="center" width="100%">
        <tr>
          <td align="center">
            <img src="<?php echo base_url(); ?>uploads/kop_surat/<?=$kop_surat?>" style="width: 90%;">
          </td>
        </tr>
      </table>
      <table align="center" width="85%" class="fs11pt">
        <tr>
          <td align="right">
            <span>Jakarta,
              <?php
              if ($detail->status == 1 || $detail->status == 4 || $detail->status == 5)
              {
                ?>
                <?=tanggal2($detail->tanggal)?>
                <?php
              }
              else
              {
                ?>
                <input type="text" class="tanggal_sk" name="tanggal_sk" placeholder="Tanggal SK" value="<?=$detail->tanggal?>"/>
                <?php
              }
              ?>
            </span>
          </td>
        </tr>
      </table>
      <br>
      <table align="center" width="85%" class="fs11pt">
        <tr>
          <td class="tvalign">Nomor</td>
          <td class="tvalign" align="center" width="8%">:</td>
          <td class="tvalign">
            <?php if ($detail->status == 1 || $detail->status == 4 || $detail->status == 5) { echo $detail->nomor; } else { ?><input type="text" name="nomor" placeholder="Nomor SK" value="<?=$detail->nomor?>"/><?php } ?>
          </td>
          <td class="tvalign" width="15%">&nbsp;</td>
          <td class="tvalign" width="36%"><b>KEPADA YTH.</b></td>
        </tr>
        <tr>
          <td class="tvalign">Perihal</td>
          <td class="tvalign" align="center">:</td>
          <td class="tvalign">
            KENAIKAN GAJI BERKALA<br>
            An. <?php if ($detail) { echo $detail->nama; } else { echo $header->nama; } ?>
          </td>
          <td class="tvalign">&nbsp;</td>
          <td class="tvalign">
            <b>Sdr. Kepala Kantor Pelayanan</b><br>
            <b>Perbendaharaan Negara Jakarta I</b><br>
            <b>di —</b><br>
            <b>JAKARTA</b>
          </td>
        </tr>
      </table>
      <br>
      <table align="center" width="85%" class="fs11pt">
        <tr>
          <td class="tvalign" width="10%">&nbsp;</td>
          <td class="tvalign" colspan="4">Bersama ini diberitahukan bahwa berhubung dengan telah dipenuhinya masa kerja dan syarat-syarat lainnya kepada :<br><br></td>
        </tr>
        <tr>
          <td class="tvalign">&nbsp;</td>
          <td class="tvalign">1.</td>
          <td class="tvalign" width="35%">Nama</td>
          <td class="tvalign" align="center" width="5%">:</td>
          <td class="tvalign">
            <?php if ($detail->status == 1 || $detail->status == 4 || $detail->status == 5) { echo $detail->nama; } else { ?><input type="text" name="nama" placeholder="Nama" value="<?php if($detail) { echo $detail->nama; } else { echo $header->nama; }?>"/><?php } ?>
          </td>
        </tr>
        <tr>
          <td class="tvalign">&nbsp;</td>
          <td class="tvalign">2.</td>
          <td class="tvalign">NIP</td>
          <td class="tvalign" align="center">:</td>
          <td class="tvalign">
            <?php if ($detail->status == 1 || $detail->status == 4 || $detail->status == 5) { echo $detail->nip; } else { ?><input type="text" name="nip" placeholder="NIP" value="<?php if($detail) { echo $detail->nip; } else { echo $header->nip; }?>"/><?php } ?>
          </td>
        </tr>
        <tr>
          <td class="tvalign">&nbsp;</td>
          <td class="tvalign">3.</td>
          <td class="tvalign">Pangkat / Jabatan</td>
          <td class="tvalign" align="center">:</td>
          <td class="tvalign">
            <?php if ($detail->status == 1 || $detail->status == 4 || $detail->status == 5) { echo $detail->pangkat_golongan; } else { ?>
              <input type="text" name="pangkat_golongan" placeholder="Pangkat - Golongan" value="<?php if($detail) { echo $detail->pangkat_golongan; } else { if ($histori) { echo $histori[0]->pangkat_golongan; } else { echo $header->pangkat.' - '.$header->golongan; } }?>" style="width: 35%;"/> / <input type="text" name="jabatan" placeholder="Jabatan" value="<?php if($detail) { echo $detail->jabatan; } else { echo $header->jabatan; }?>"/>
            <?php } ?>
          </td>
        </tr>
        <tr>
          <td class="tvalign">&nbsp;</td>
          <td class="tvalign">4.</td>
          <td class="tvalign">Kantor / Tempat</td>
          <td class="tvalign" align="center">:</td>
          <td class="tvalign">Inspektorat Jenderal Kem. Transmigrasi</td>
        </tr>
        <tr>
          <td class="tvalign">&nbsp;</td>
          <td class="tvalign">5.</td>
          <td class="tvalign">Gaji Pokok Lama</td>
          <td class="tvalign" align="center">:</td>
          <td class="tvalign">
            <?php if ($detail->status == 1 || $detail->status == 4 || $detail->status == 5) { echo 'Rp '.rupiah2($detail->gapok_terakhir * 1).',-'; } else { ?>
                <input type="text" alt="integer" name="gapok_terakhir" placeholder="Gaji pokok lama" value="<?php if ($detail) { echo $detail->gapok_terakhir * 1; } else { if ($histori) { echo $histori[0]->gapok_baru * 1; } else { echo 0; } } ?>"/>
            <?php } ?>
          </td>
        </tr>
        <tr>
          <td class="tvalign">&nbsp;</td>
          <td class="tvalign">&nbsp;</td>
          <td class="tvalign" colspan="3">Berdasarkan SK terakhir yang ditetapkan :</td>
        </tr>
        <tr>
          <td class="tvalign">&nbsp;</td>
          <td class="tvalign">&nbsp;</td>
          <td class="tvalign">a. Oleh Pejabat</td>
          <td class="tvalign" align="center">:</td>
          <td class="tvalign">
            <?php if ($detail->status == 1 || $detail->status == 4 || $detail->status == 5) { echo $detail->jabatan_penetapan_terakhir; } else { ?>
                <input type="text" name="jabatan_penetapan_terakhir" placeholder="Jabatan pejabat penetapan" value="<?php if ($detail) { echo $detail->jabatan_penetapan_terakhir; } else { echo $histori[0]->nama_penetapan; }?>"/>
            <?php } ?>
          </td>
        </tr>
        <tr>
          <td class="tvalign">&nbsp;</td>
          <td class="tvalign">&nbsp;</td>
          <td class="tvalign">b. Tanggal Nomor</td>
          <td class="tvalign" align="center">:</td>
          <td class="tvalign">
            <?php if ($detail->status == 1 || $detail->status == 4 || $detail->status == 5) { echo $detail->tanggal_sk_terakhir.'<br>'.$detail->nomor_sk_terakhir; } else { ?>
                <input type="text" class="tanggal_sk_terakhir" name="tanggal_sk_terakhir" placeholder="Tanggal SK terakhir" value="<?php if ($detail) { echo $detail->tanggal_sk_terakhir; } else { echo $histori[0]->tanggal; }?>" style="margin-bottom:2px;"/>
                <input type="text" name="nomor_sk_terakhir" placeholder="Nomor SK terakhir" value="<?php if ($detail) { echo $detail->nomor_sk_terakhir; } else { echo $histori[0]->nomor; } ?>"/>
            <?php } ?>
          </td>
        </tr>
        <tr>
          <td class="tvalign">&nbsp;</td>
          <td class="tvalign">&nbsp;</td>
          <td class="tvalign">c. Tanggal Mulai berlaku Gaji tsb.</td>
          <td class="tvalign" align="center">:</td>
          <td class="tvalign">
            <?php if ($detail->status == 1 || $detail->status == 4 || $detail->status == 5) { echo tanggal2($detail->tmt_terakhir); } else { ?>
                <input type="text" class="tmt_terakhir" name="tmt_terakhir" placeholder="TMT terakhir" value="<?php if ($detail) { echo $detail->tmt_terakhir; } else { echo $histori[0]->tmt_baru; } ?>"/>
            <?php } ?>
          </td>
        </tr>
        <tr>
          <td class="tvalign">&nbsp;</td>
          <td class="tvalign">&nbsp;</td>
          <td class="tvalign">d. Masa Kerja Gol pada Gaji tsb.</td>
          <td class="tvalign" align="center">:</td>
          <td class="tvalign">
            <?php if ($detail->status == 1 || $detail->status == 4 || $detail->status == 5) { echo $detail->masa_kerja_terakhir; } else { ?>
                <input type="text" name="masa_kerja_terakhir" placeholder="Masa kerja terakhir" value="<?php if ($detail) { echo $detail->masa_kerja_terakhir; } else { echo $histori[0]->masa_kerja_baru; } ?>"/>
            <?php } ?>
          </td>
        </tr>
        <tr>
          <td class="tvalign">&nbsp;</td>
          <td class="tvalign">&nbsp;</td>
          <td class="tvalign" colspan="3">Sehubungan dengan hal tersebut diatas, maka kepada pegawai yang bersangkutan mohon dapat kiranya diberikan Kenaikan Gaji Berkala dan dapat dibayarkan penghasilannya sesuai ketentuan mengenai gaji pokok yang baru PP No.15 Tahun 2019 tanggal 13 Maret 2019, sebagai berikut :</td>
        </tr>
        <tr>
          <td class="tvalign">&nbsp;</td>
          <td class="tvalign">6.</td>
          <td class="tvalign">Gaji Pokok Baru</td>
          <td class="tvalign" align="center">:</td>
          <td class="tvalign">
            <?php if ($detail->status == 1 || $detail->status == 4 || $detail->status == 5) { echo 'Rp '.rupiah2($detail->gapok_baru * 1).',-'; } else { ?>
                <input type="text" alt="integer" name="gapok_baru" placeholder="Gaji pokok baru" value="<?=$detail->gapok_baru * 1?>"/>
            <?php } ?>
          </td>
        </tr>
        <tr>
          <td class="tvalign">&nbsp;</td>
          <td class="tvalign">7.</td>
          <td class="tvalign">Berdasarkan Masa Kerja</td>
          <td class="tvalign" align="center">:</td>
          <td class="tvalign">
            <?php if ($detail->status == 1 || $detail->status == 4 || $detail->status == 5) { echo $detail->masa_kerja_baru; } else { ?>
                <input type="text" name="masa_kerja_baru" placeholder="Masa kerja" value="<?=$detail->masa_kerja_baru?>"/>
            <?php } ?>
          </td>
        </tr>
        <tr>
          <td class="tvalign">&nbsp;</td>
          <td class="tvalign">8.</td>
          <td class="tvalign">Dalam Golongan</td>
          <td class="tvalign" align="center">:</td>
          <td class="tvalign">
            <?php if ($detail->status == 1 || $detail->status == 4 || $detail->status == 5) { echo $detail->golongan; } else { ?>
                <?=form_dropdown('golongan',$list_golongan,set_value('golongan',isset($default['golongan']) ? $default['golongan'] : $detail->golongan),'', "id='golongan' class=''")?>
            <?php } ?>
          </td>
        </tr>
        <tr>
          <td class="tvalign">&nbsp;</td>
          <td class="tvalign">9.</td>
          <td class="tvalign">Mulai Tanggal</td>
          <td class="tvalign" align="center">:</td>
          <td class="tvalign">
            <?php if ($detail->status == 1 || $detail->status == 4 || $detail->status == 5) { echo tanggal2($detail->tmt_baru); } else { ?>
                <input type="text" class="tmt_baru" name="tmt_baru" placeholder="TMT baru" value="<?=$detail->tmt_baru?>"/>
            <?php } ?>
          </td>
        </tr>
        <tr>
          <td class="tvalign">&nbsp;</td>
          <td class="tvalign" colspan="4"><br>Demikian kami sampaikan, atas perhatian dan kerjasama yang baik diucapkan terimakasih.<br><br></td>
        </tr>
      </table>

      <table align="center" width="85%" class="fs11pt">
        <tr>
          <td class="tvalign" width="60%">&nbsp;</td>
          <td class="tvalign fw600" align="center" width="40%">
            INSPEKTORAT JENDERAL<br>
            <?php if ($detail->status == 1 || $detail->status == 4 || $detail->status == 5) { echo $detail->jabatan_penetapan.',<br><br><br><br>'.$detail->nama_penetapan; } else { ?>
                <input type="text" name="jabatan_penetapan" placeholder="Jabatan pejabat penetapan" value="<?=$detail->jabatan_penetapan?>"/><br><br><br><br>
                <input type="text" name="nama_penetapan" placeholder="Nama pejabat penetapan" value="<?=$detail->nama_penetapan?>"/>
            <?php } ?>
          </td>
        </tr>
      </table>

      <?php if ($detail->status == 1 || $detail->status == 4 || $detail->status == 5) { ?>
        <?php
        $list_tembusan = json_decode($detail->tembusan);
        if ($list_tembusan)
        {
          ?>
          <div id="space-tembusan">
            <table align="center" width="85%" class="fs11pt" id="space-tembusan">
              <tr>
                <td colspan="2"><u>Tembusan</u></td>
              </tr>
              <?php
              $no_tembusan = 1;
              foreach ($list_tembusan as $key => $value)
              {
                ?>
                <tr>
                  <td width="5%" align="center"><?=$no_tembusan++?>.</td>
                  <td><?=$value?></td>
                </tr>
                <?php
              }
              ?>
            </table>
          </div>
          <?php
        }
        ?>
      <?php } else { ?>
        <div id="space-tembusan">
          <table align="center" width="85%" class="fs11pt" id="space-tembusan">
            <tr>
              <td width="50%"><a class="btn btn-xs btn-default action-add" title="Tambah Tembusan"><i class="fa fa-plus"></i></a> <u>Tembusan</u></td>
              <td>&nbsp;</td>
            </tr>
            <?php
            $list_tembusan = json_decode($detail->tembusan);
            if ($list_tembusan)
            {
              foreach ($list_tembusan as $key => $value)
              {
                ?>
                <tr>
                  <td width="50%"><input type="text" class="binput" name="tembusan[]" value="<?=$value?>" style="width:100%;"></td>
                  <td><a class="btn btn-xs btn-danger action-delete" title="Hapus Tembusan" href="#"><i class="fa fa-times"></i></a></td>
                </tr>
                <?php
              }
            }
            ?>
          </table>
        </div>
      <?php } ?>

    </td>
  </tr>
</table>

<?php echo form_close()?>
<script type="text/javascript">
  function loadListLampiran(kgb_id, pegawai_id)
  {
    $.ajax({
      url: '<?php echo site_url(); ?>ewai/transaksi/pengajuan_kgb_lampiran_list/'+btoa(kgb_id)+'/'+btoa(pegawai_id),
      dataType: 'html',
      beforeSend: function() {
        loadListPlaceholder('space-lampiran');
      },
      success: function (result) {
        setTimeout(function(){
          $('#space-lampiran').html(result);
        }, 500);
      }
    });
  }

	$(document).ready(function () {
    const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

    <?php
    if ($detail)
    {
      ?>
      loadListLampiran('<?=$detail->id?>', '<?=$pegawai_id?>');
      <?php
    }
    ?>

    $('input[type="text"]').setMask();

    $('.tanggal_sk').datepicker({
			format: 'yyyy-mm-dd',
			autoclose: true
		});

    $('.tanggal_sk_terakhir').datepicker({
			format: 'yyyy-mm-dd',
			autoclose: true
		});

    $('.tmt_terakhir').datepicker({
			format: 'yyyy-mm-dd',
			autoclose: true
		});

    $('.tmt_baru').datepicker({
			format: 'yyyy-mm-dd',
			autoclose: true
		});

    $('.action-add').on('click', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random()*500)+1;
			$('#space-tembusan table').append("<tr><td width='50%'><input type='text' class='binput' name='tembusan[]' value='' style='width:100%;'></td><td><a class='btn btn-xs btn-danger action-delete' title='Hapus Tembusan' href='#'><i class='fa fa-times'></i></a></td></tr>");
    });

    $("#space-tembusan").delegate("a.action-delete", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#space-tembusan table tr').length>1){
				if ( trdel.find('.binput').val()) {
					var setuju = confirm('Anda Yakin Menghapus Data?');
					if(setuju==true)
					{
						trdel.closest("tr").remove();
					}
				}
				else
				{
					trdel.closest("tr").remove();
				}
			}
		});

    $('#submit').bind('click', function(e) {
			e.preventDefault();
			var setuju = confirm('Apakah anda yakin data sudah benar?');
			if(setuju==true)
			{
				var form = $('#form-kgb')[0];
				var data = new FormData(form);
				$.ajax({
					type: "POST",
					dataType: 'json',
					enctype: 'multipart/form-data',
					url: "<?php echo site_url('/ewai/transaksi/save_kgb/') ?>",
					data: data,
					processData: false,
					contentType: false,
					cache: false,
					beforeSend: function() {
						document.getElementById("submit").disabled = true;
            $("#loading-kgb-form").show();
					},
					success: function (dt) {
						document.getElementById("submit").disabled = false;
            $("#loading-kgb-form").hide();
            manage_formulir_kgb(dt.pegawai_id, dt.tipe, dt.kgb_id);
						Toast.fire({
							icon: dt.status,
							title: dt.msg
						});
					}
				});
			}
		});
  });
</script>
