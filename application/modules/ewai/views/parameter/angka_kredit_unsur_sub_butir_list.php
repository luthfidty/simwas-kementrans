<table id="dt-unsur-sub-butir" class="table table-bordered table-sm fs14 mt-3">
  <thead>
    <tr>
      <th>Unsur</th>
      <th>Sub Unsur</th>
      <th>Butir Kegiatan</th>
      <th>Satuan</th>
      <th>Angka Kredit</th>
      <th>Dilaksanakan Oleh</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $no = 1;
    $unsur_id = '';
    $unsur_sub_id = '';
    $header_butir = '';
    foreach ($result as $row)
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
          <button type="button" class="btn btn-warning btn-xs unsur-sub-butir-edit" id="<?=$row->id?>" title="Ubah Parameter Butir Kegiatan"><i class="fa fa-pencil"></i></button>
          <button type="button" class="btn btn-danger btn-xs unsur-sub-butir-delete" id="<?=$row->id?>" title="Hapus Parameter Butir Kegiatan"><i class="fa fa-trash"></i></button>
        </td>
      </tr>
      <?php
      $unsur_id = $row->unsur_id;
      $unsur_sub_id = $row->unsur_sub_id;
      $header_butir = $row->header;
    }
    ?>
  </tbody>
</table>
<script type="text/javascript">
	$(document).ready(function () {
		// $("#dt-unsur-sub-butir").dataTable({
		// 	"dom": '<"dt-buttons"Bfli>rtp',
		// 	"responsive": true,
		// 	"autoWidth": false,
		// 	"fixedHeader": false,
    //   "iDisplayLength": 100,
    //   "ordering": false,
		// 	"buttons": [
		// 	// 'colvis',
		// 	'copyHtml5',
		// 	'csvHtml5',
		// 	'excelHtml5',
		// 	// 'print'
		// 	],
		// });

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
