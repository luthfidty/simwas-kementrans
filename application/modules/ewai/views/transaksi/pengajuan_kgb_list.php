<div class="p-3">
  <table id="datatable" class="table table-bordered table-sm fs14">
    <thead>
      <tr>
        <td align="center">No</td>
        <td>NIP</td>
        <td>Nama Pegawai</td>
        <td>Satuan Kerja</td>
        <td>Jabatan</td>
        <td>Gol/Pangkat</td>
        <td>Jml KGB</td>
        <td align="center">Aksi</td>
      </tr>
    </thead>
    <tbody>
      <?php
      $no = 1;
      foreach ($result as $row)
      {
        $jumlah_kgb = $this->wai_kgb_model->get_list_kgb_pegawai($row->id);
        ?>
        <tr>
          <td align="center" width="1%"><?=$no++?>.</td>
          <td><?=$row->nip?></td>
          <td width="20%"><?=$row->nama?></td>
          <td><?=$row->satker_nama?></td>
          <td><?=$row->jabatan?></td>
          <td><?=$row->pangkat?> - <?=$row->golongan?></td>
          <td align="center" class="fw800">
            <?=COUNT($jumlah_kgb)?>
          </td>
          <td width="5%" align="center">
            <?php
            if ($row->kgb_id != null)
            {
              if ($row->tipe_pengajuan == 1)
              {
                ?>
                <button type="button" class="btn btn-xs btn-primary open-form-kgb" title="Usulkan KGB" id="<?=$row->nama?>:<?=$row->id?>">Usulkan</button>
                <?php
              }
              else
              {
                ?>
                <button type="button" class="btn btn-xs btn-default open-form-kgb" title="Lihat Rincian KGB" id="<?=$row->nama?>:<?=$row->id?>:<?=$row->kgb_id?>">Lihat KGB</button>
                <?php
              }
            }
            else
            {
              ?>
              <button type="button" class="btn btn-xs btn-primary open-form-kgb" title="Usulkan KGB" id="<?=$row->nama?>:<?=$row->id?>">Usulkan</button>
              <?php
            }
            ?>
          </td>
        </tr>
        <?php
      }
      ?>
    </tbody>
  </table>
</div>
<script type="text/javascript">
	$(document).ready(function () {
		$("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"pageLength": 10,
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
			// 'colvis',
			// 'copyHtml5',
			// 'csvHtml5',
			// 'excelHtml5',
			// 'print'
			],
		});
	});
</script>
