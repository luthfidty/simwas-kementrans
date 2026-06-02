<table class="table table-bordered table-sm fs14" id="tbListButir">
  <thead class="fw800">
    <tr>
      <td align="center" colspan="7" style="background: aliceblue;">Butir Kegiatan : <?=$result->jabatan_nama?> - <?=$result->posisi_name?></td>
    </tr>
    <tr>
      <td align="center">Unsur</td>
      <td align="center">Sub Unsur</td>
      <td align="center">Butir Kegiatan</td>
      <td align="center">Satuan</td>
      <td align="center">Angka Kredit</td>
      <td align="center">Dilaksanakan Oleh</td>
      <td align="center">Aksi</td>
    </tr>
  </thead>
  <tbody>
    <?php
    if (!$butir_kegiatan)
    {
      ?>
      <tr>
        <td align="center" colspan="7">Butir kegiatan tidak tersedia</td>
      </tr>
      <?php
    }
    else
    {
      $no = 1;
      $unsur_id = '';
      $unsur_sub_id = '';
      $header_butir = '';
      foreach ($butir_kegiatan as $row)
      {
        $get_jenjang     = $this->parameter_ak_unsur_sub_butir_mapping_model->get_detail($row->id, $jabatan_id);
        $get_all_jenjang = $this->parameter_ak_unsur_sub_butir_mapping_model->get_detail($row->id, '0');

        if ($row->header != '')
        {
          if ($header_butir != $row->header)
          {
            ?>
            <tr>
              <td width="15%"><?php if ($unsur_id != $row->unsur_id) { echo $row->unsur_nama; } else { echo ""; } ?></td>
              <td width="20%"><?php if ($unsur_sub_id != $row->unsur_sub_id) { echo $row->unsur_sub_nama; } else { echo ""; } ?></td>
              <td width="25%"><?=$row->header?></td>
              <td></td>
              <td></td>
              <td></td>
              <td align="center" width="5%"></td>
            </tr>
            <?php
            $unsur_id = $row->unsur_id;
            $unsur_sub_id = $row->unsur_sub_id;
          }
        }
        ?>
        <tr>
          <td width="15%"><?php if ($unsur_id != $row->unsur_id) { echo $row->unsur_nama; } else { echo ""; } ?></td>
          <td width="20%"><?php if ($unsur_sub_id != $row->unsur_sub_id) { echo $row->unsur_sub_nama; } else { echo ""; } ?></td>
          <td width="25%"><div class="more"><?=$row->keterangan?></div></td>
          <td><?=$row->satuan_output?></td>
          <td><?=$row->angka_kredit * 1?></td>
          <td>
            <?php
            if ($get_jenjang)
            {
              if ($get_all_jenjang && $jabatan_id == 'ALL')
              {
                echo 'Semua Jenjang';
              }
              else
              {
                foreach ($get_jenjang as $q => $row_jenjang)
                {
                  if ($row_jenjang->jabatan_id == 0)
                  {
                    if ($q + 1 == COUNT($get_jenjang))
                    {
                      echo 'Semua Jenjang';
                    }
                    else
                    {
                      echo 'Semua Jenjang, ';
                    }
                  }
                  else
                  {
                    if ($q + 1 == COUNT($get_jenjang))
                    {
                      echo $row_jenjang->jabatan_nama;
                    }
                    else
                    {
                      echo $row_jenjang->jabatan_nama.', ';
                    }
                  }
                }
              }
            }
            else
            {
              echo "-";
            }
            ?>
          </td>
          <td align="center" width="5%">
            <?php
            if ($action == 'ADD')
            {
              ?>
              <button type="button" class="btn btn-sm btn-block btn-info add-butir" title="Pilih Butir Kegiatan" id="<?=$row->id?>">Pilih</button>
              <?php
            }
            else if ($action == 'CHOOSE')
            {
              ?>
              <button type="button" class="btn btn-sm btn-block btn-info choose-butir" title="Pilih Butir Kegiatan" id="<?=$row->id?>">Pilih</button>
              <?php
            }
            else if ($action == 'CHANGE')
            {
              ?>
              <button type="button" class="btn btn-sm btn-block btn-danger change-butir" title="Ubah Butir Kegiatan" id="<?=$row->id?>">Ubah</button>
              <?php
            }
            ?>
          </td>
        </tr>
        <?php
        $unsur_id = $row->unsur_id;
        $unsur_sub_id = $row->unsur_sub_id;
        $header_butir = $row->header;
      }
    }
    ?>
  </tbody>
</table>
<script type="text/javascript">
  $(document).ready(function () {
    $('.add-butir').on('click', function() {
      var unsur_sub_butir_id = $(this).attr('id');
      list_butir('<?=$internal_id?>','<?=$auditor_id?>', unsur_sub_butir_id, 'CHANGE');
      form_ak('<?=$internal_id?>','<?=$auditor_id?>', unsur_sub_butir_id);
		});

    $('.change-butir').on('click', function() {
      var unsur_sub_butir_id = $(this).attr('id');
      list_butir('<?=$internal_id?>','<?=$auditor_id?>', 'ALL', 'CHOOSE');
      // Reset Perhitungan AK
		});

    $('.choose-butir').on('click', function() {
      var unsur_sub_butir_id = $(this).attr('id');
      change_butir(unsur_sub_butir_id);
      list_butir('<?=$internal_id?>','<?=$auditor_id?>', unsur_sub_butir_id, 'CHANGE');

      setTimeout(function(){
        $('#form_modal').animate({
          scrollTop: $('#tbListButir').offset().top
        }, 500);
      }, 500);
		});

    // Configure/customize these variables.
    var showChar = 100;  // How many characters are shown by default
    var ellipsestext = "";
    var moretext = "Tampil Lebih Banyak";
    var lesstext = "Tampil Lebih Sedikit";

    $('.more').each(function() {
        var content = $(this).html();
        if(content.length > showChar) {
            var c = content.substr(0, showChar);
            var h = content.substr(showChar, content.length - showChar);
            var html = c + '<span class="moreellipses">' + ellipsestext+ '&nbsp;</span><span class="morecontent"><span class="isicontent">' + h + '</span><a href="" class="morelink">' + moretext + '</a></span>';
            $(this).html(html);
        }
    });

    $(".morelink").click(function(){
        if($(this).hasClass("less")) {
            $(this).removeClass("less");
            $(this).html(moretext);
        } else {
            $(this).addClass("less");
            $(this).html(lesstext);
        }
        $(this).parent().prev().toggle();
        $(this).parent().find('.isicontent').toggle();
        return false;
    });
  });
</script>
