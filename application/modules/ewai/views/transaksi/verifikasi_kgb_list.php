<div class="p-3">
  <div class="row" style="place-content:center;">
    <div class="col-sm-2">
      <div class="small-box bg-success">
				<div class="inner">
					<h3><?=COUNT($jml_verifikasi2)?></h3>
					<p style="margin: 0px;">Total Diverifikasi</p>
				</div>
				<div class="icon">
					<i class="ion ion-stats-bars"></i>
				</div>
			</div>
    </div>
    <div class="col-sm-2">
      <div class="small-box bg-secondary">
				<div class="inner">
					<h3><?=COUNT($jml_verifikasi1)?></h3>
					<p style="margin: 0px;">Belum Diverifikasi</p>
				</div>
				<div class="icon">
					<i class="ion ion-stats-bars"></i>
				</div>
			</div>
    </div>
    <div class="col-sm-12">
      <table id="datatable" class="table table-bordered table-sm fs14">
        <thead>
          <tr>
            <td align="center">No</td>
            <td>NIP</td>
            <td>Nama Pegawai</td>
            <td>Jabatan</td>
            <td>Gol/Pangkat</td>
            <td>TMT KGB Terakhir</td>
            <td>Masa Kerja</td>
            <td>Status</td>
            <td align="center">Aksi</td>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          foreach ($result as $row)
          {
            if ($row->status == 1)
            {
              $label = '<span class="badge badge-secondary">Belum Di Verifikasi</span>';
            }
            else
            {
              $label = '<span class="badge badge-success">Sudah Di Verifikasi</span>';
            }
            ?>
            <tr>
              <td align="center" width="1%"><?=$no++?>.</td>
              <td><?=$row->nip?></td>
              <td width="20%"><?=$row->nama?></td>
              <td><?=$row->jabatan?></td>
              <td><?=$row->pangkat_golongan?></td>
              <td><?=tanggal2($row->tmt_terakhir)?></td>
              <td><?=$row->masa_kerja_terakhir?></td>
              <td align="center"><?=$label?></td>
              <td width="10%" align="center">
                <button type="button" class="btn btn-xs btn-default detail" title="Lihat Rincian KGB" id="<?=$row->nama?>:<?=$row->pegawai_id?>:<?=$row->tipe?>:<?=$row->id?>"><i class="fa fa-search"></i></button>
                <button type="button" class="btn btn-xs btn-info preview" title="Preview KGB" id="<?=$row->id?>"><i class="fa fa-eye"></i></button>
                <?php
                if ($row->status == 1)
                {
                  ?>
                  <button type="button" class="btn btn-xs btn-danger kembalikan" title="Kembalikan KGB" id="<?=$row->id?>"><i class="fa fa-times"></i></button>
                  <button type="button" class="btn btn-xs btn-success verifikasi" title="Verifikasi KGB" id="<?=$row->id?>"><i class="fa fa-check"></i></button>
                  <?php
                }
                else
                {
                  ?>
                  <button type="button" class="btn btn-xs btn-danger kembalikan" title="Kembalikan KGB" id="<?=$row->id?>"><i class="fa fa-times"></i></button>
                  <button type="button" class="btn btn-xs btn-warning ajukan-ppabp" title="Ajukan KGB ke PPABP" id="<?=$row->id?>"><i class="fa fa-mail-forward"></i></button>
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
  </div>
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
