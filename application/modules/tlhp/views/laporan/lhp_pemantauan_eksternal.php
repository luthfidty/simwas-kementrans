<style>
  .tb-header-bg-navy {
    background: #323d90;
    color: white;
    font-weight: 800;
  }
  .tb-lhp-bg-navy {
    background: #717bc6;
    color: white;
    font-weight: 800;
  }
  .tvalign {
    vertical-align: middle !important;
  }
  .hiddenRow {
    padding: 0 0px !important;
    background-color: white;
    font-size: 14px;
    border: none !important;
  }
  .dnone {
    display: none;
  }
  .cpointer {
    cursor: pointer;
  }
  .cpointer:hover {
    background: aliceblue;
  }
  tr[aria-expanded="true"]{
    background-color: #d0d0d0 !important;
    color: black;
    font-weight: 800;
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
</style>
<?php
$list_status_by = array(
	'ITJEN' => 'ITJEN',
	'BPK'   => 'BPK',
);
$list_tahun = array(
	'ALL' => 'Pilih Semua',
	date('Y',strtotime('-20 years')) => date('Y',strtotime('-20 years')),
	date('Y',strtotime('-19 years')) => date('Y',strtotime('-19 years')),
	date('Y',strtotime('-18 years')) => date('Y',strtotime('-18 years')),
	date('Y',strtotime('-17 years')) => date('Y',strtotime('-17 years')),
	date('Y',strtotime('-16 years')) => date('Y',strtotime('-16 years')),
	date('Y',strtotime('-15 years')) => date('Y',strtotime('-15 years')),
	date('Y',strtotime('-14 years')) => date('Y',strtotime('-14 years')),
	date('Y',strtotime('-13 years')) => date('Y',strtotime('-13 years')),
	date('Y',strtotime('-12 years')) => date('Y',strtotime('-12 years')),
	date('Y',strtotime('-11 years')) => date('Y',strtotime('-11 years')),
	date('Y',strtotime('-10 years')) => date('Y',strtotime('-10 years')),
	date('Y',strtotime('-9 years')) => date('Y',strtotime('-9 years')),
	date('Y',strtotime('-8 years')) => date('Y',strtotime('-8 years')),
	date('Y',strtotime('-7 years')) => date('Y',strtotime('-7 years')),
	date('Y',strtotime('-6 years')) => date('Y',strtotime('-6 years')),
	date('Y',strtotime('-5 years')) => date('Y',strtotime('-5 years')),
	date('Y',strtotime('-4 years')) => date('Y',strtotime('-4 years')),
	date('Y',strtotime('-3 years')) => date('Y',strtotime('-3 years')),
	date('Y',strtotime('-2 years')) => date('Y',strtotime('-2 years')),
	date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
	date('Y') => date('Y'),
	date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
);

function mapping_status($status)
{
  if ($status == 0 || $status == 1) {
  	$result['status'] = 'Belum Di Tindakanjuti';
  	$result['background'] = 'gray';
  	$result['color'] = 'white';
  } else if ($status == 2) {
  	$result['status'] = 'Belum Sesuai';
  	$result['background'] = 'orange';
  	$result['color'] = 'black';
  } else if ($status == 3) {
  	$result['status'] = 'Tidak Dapat Di Tindaklanjuti';
  	$result['background'] = 'red';
  	$result['color'] = 'white';
  } else if ($status == 4) {
  	$result['status'] = 'Sesuai';
  	$result['background'] = 'green';
  	$result['color'] = 'white';
  } else {
  	$result['status'] = 'Belum Di Tindakanjuti';
  	$result['background'] = 'gray';
  	$result['color'] = 'white';
  }
  return $result;
}
?>

<section class="content">
	<div class="container-fluid fs14 ffRoboto">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-filter"></i> Filter <?=$toolbar_title?></h3>
					</div>
					<div class="card-body">
						<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
						<div class="row">
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tahun Audit</label>
									<?=form_dropdown('tahun_audit',$list_tahun,set_value('tahun_audit',isset($default['tahun_audit']) ? $default['tahun_audit'] : $tahun_audit),'', "id='tahun_audit' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                <label>Judul LHP</label>
                                <?=form_dropdown('eksternal_id',$list_lhp,set_value('eksternal_id',isset($default['eksternal_id']) ? $default['eksternal_id'] : $eksternal_id),'', "id='eksternal_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                <label>Mitra Kerja</label>
                                <?=form_dropdown('inspektorat_id',$list_inspektorat,set_value('inspektorat_id',isset($default['inspektorat_id']) ? $default['inspektorat_id'] : $inspektorat_id),'', "id='inspektorat_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                <label>Unit Kerja</label>
                                <?=form_dropdown('eselon_id',$list_eselon,set_value('eselon_id',isset($default['eselon_id']) ? $default['eselon_id'] : $eselon_id),'', "id='eselon_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                <label>Satuan Kerja</label>
                                <?=form_dropdown('satker_id',$list_satker,set_value('satker_id',isset($default['satker_id']) ? $default['satker_id'] : $satker_id),'', "id='satker_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                <label>Status Menurut</label>
                                <?=form_dropdown('status_by',$list_status_by,set_value('status_by',isset($default['status_by']) ? $default['status_by'] : $status_by),'', "id='status_by' class='form-control form-control-sm select2' style='width: 100%;'")?>
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                <label>Informasi Data Tindak Lanjut</label>
                                <?=form_dropdown('status_tl2',$list_status_tl2,set_value('status_tl2',isset($default['status_tl2']) ? $default['status_tl2'] : $status_tl2),'', "id='status_tl2' class='form-control form-control-sm select2' style='width: 100%;'")?>
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                <label>Status Tindak Lanjut</label>
                                <?=form_dropdown('status_tl',$list_status_tl,set_value('status_tl',isset($default['status_tl']) ? $default['status_tl'] : $status_tl),'', "id='status_tl' class='form-control form-control-sm select2' style='width: 100%;'")?>
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                <label>Status Rekomendasi ITJEN</label>
                                <?=form_dropdown('status',$list_status,set_value('status',isset($default['status']) ? $default['status'] : $status),'', "id='status' class='form-control form-control-sm select2' style='width: 100%;'")?>
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                <label>Status Rekomendasi BPK</label>
                                <?=form_dropdown('status_bpk',$list_status,set_value('status_bpk',isset($default['status_bpk']) ? $default['status_bpk'] : $status_bpk),'', "id='status_bpk' class='form-control form-control-sm select2' style='width: 100%;'")?>
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                <label>
                                    <input type="checkbox" class="form-control form-control-sm cb-tanggal-tl" style="width: 17px;height: 17px;cursor: pointer;display: -webkit-inline-box;" <?php if ($tanggal_tindaklanjut != 'ALL') { echo "checked"; } ?>>
                                    Tanggal Tindak Lanjut
                                </label>
                                <div class="input-group date" id="tanggal_awal" data-target-input="nearest">
                                    <input type="text" name="tanggal_awal" value="<?=$tanggal_awal?>" class="form-control form-control-sm tanggal_tindaklanjut datetimepicker-input" data-target="#tanggal_awal" <?php if ($tanggal_tindaklanjut == 'ALL') { echo "readonly='readonly'"; } ?>/>
                                    <div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
                                    </div>
                                </div>
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                <label>&nbsp;</label>
                                <div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
                                    <input type="text" name="tanggal_akhir" value="<?=$tanggal_akhir?>" class="form-control form-control-sm tanggal_tindaklanjut datetimepicker-input" data-target="#tanggal_akhir" <?php if ($tanggal_tindaklanjut == 'ALL') { echo "readonly='readonly'"; } ?>/>
                                    <div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
                                    <div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
                                    </div>
                                </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <!-- <label>&nbsp;</label> -->
                                <input type="hidden" name="tanggal_tindaklanjut" value="<?=$tanggal_tindaklanjut?>" id="tanggal_tindaklanjut">
                                <button class="btn btn-sm btn-default" type="submit" value="cari" name="cari" style="width: 100%;">Cari <i class="fa fa-search"></i></button>
                            </div>
                        </div>
                        <?php echo form_close()?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="content">
	<div class="container-fluid fs14 ffRoboto">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-list-alt"></i> <?=$toolbar_title?></h3>
					</div>
					<!-- /.card-header -->
					<div class="card-body" style="overflow: auto;">
						<table id="datatable" class="table table-bordered table-sm fs14 ffRoboto m-0">
							<thead>
								<tr class="tb-header-bg-navy">
                                    <td align="center" rowspan="2" class="tvalign" width="1%"></td>
                                    <td align="center" rowspan="2" class="tvalign" width="42%">LHP, Temuan, Rekomendasi dan Tindak Lanjut Temuan</td>
                                    <td align="center" rowspan="2" class="tvalign" width="10%">Status Rekomendasi</td>
                                    <td align="center" rowspan="2" class="tvalign" width="8%">Nilai Rekomendasi</td>
                                    <td colspan="4" align="center" class="tvalign">Nilai Penetapan <?=$status_by?></td>
                                </tr>
                                <tr class="tb-header-bg-navy">
                                    <td align="center" class="tvalign" width="8%">Sesuai</td>
                                    <td align="center" class="tvalign" width="8%">Belum Sesuai / Dalam Proses</td>
                                    <td align="center" class="tvalign" width="8%">Belum Ditindaklanjuti</td>
                                    <td align="center" class="tvalign" width="8%">Tidak Dapat Ditindaklanjuti</td>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $tnilai        = 0;
                                $tsesuai       = 0;
                                $tbelum_sesuai = 0;
                                $tbelum_tl     = 0;
                                $ttdtl         = 0;
                                foreach ($result as $row_lhp) {
                                    $temuan_list = $this->audit_eksternal_pemantauan_model->get_eksternal_temuan($tahun_audit, $row_lhp->id, $inspektorat_id, $eselon_id, $satker_id, $status_by, $status_tl, $status_tl2, $status, $status_bpk, $tanggal_tindaklanjut, $tanggal_awal, $tanggal_akhir);
                                    if ($temuan_list) {
                                        ?>
                                        <tr class="tb-lhp-bg-navy">
                                            <td colspan="8"><?=$row_lhp->judul?></td>
                                            <td class="dnone"></td>
                                            <td class="dnone"></td>
                                            <td class="dnone"></td>
                                            <td class="dnone"></td>
                                            <td class="dnone"></td>
                                            <td class="dnone"></td>
                                            <td class="dnone"></td>
                                        </tr>
                                        <?php
                                        $no_temuan = 1;
                                        foreach ($temuan_list as $row_temuan) {
                                            ?>
                                            <tr class="fw800 cpointer" data-toggle="collapse" data-target="#tr-temuan-<?=$row_temuan->id?>" aria-expanded="false" aria-controls="tr-temuan-<?=$row_temuan->id?>" class="accordion-toggle">
                                                <td align="center" width="2%"><?=$no_temuan++?>.</td>
                                                <td colspan="7"><?=$row_temuan->judul?></td>
                                                <td class="dnone"></td>
                                                <td class="dnone"></td>
                                                <td class="dnone"></td>
                                                <td class="dnone"></td>
                                                <td class="dnone"></td>
                                                <td class="dnone"></td>
                                            </tr>
                                            <tr>
                                                <td colspan="8" class="hiddenRow">
                                                    <div class="accordian-body collapse" id="tr-temuan-<?=$row_temuan->id?>" data-parent="#datatable">
                                                        <?php
                                                        $rekomendasi_list = $this->audit_eksternal_pemantauan_model->get_eksternal_rekomendasi($tahun_audit, $row_lhp->id, $row_temuan->id, $inspektorat_id, $eselon_id, $satker_id, $status_by, $status_tl, $status_tl2, $status, $status_bpk, $tanggal_tindaklanjut, $tanggal_awal, $tanggal_akhir);
                                                        if ($rekomendasi_list) {
                                                            $no_rekomendasi = a;
                                                            ?>
                                                            <table id="datatable-temuan-<?=$row_temuan->id?>" class="table table-bordered table-sm fs14 ffRoboto m-0">
                                                                <?php
                                                                foreach ($rekomendasi_list as $row_rekomendasi) {
                                                                    if ($status_by == 'BPK') {
                                                                        $rekomendasi_sesuai         = $row_rekomendasi->sesuai_bpk;
                                                                        $rekomendasi_belum_sesuai   = $row_rekomendasi->belum_sesuai_bpk;
                                                                        $rekomendasi_belum_tl       = $row_rekomendasi->belum_tl_bpk;
                                                                        $rekomendasi_tidak_dapat_tl = $row_rekomendasi->tidak_dapat_tl_bpk;

                                                                        $rekomendasi_status         = $row_rekomendasi->status_bpk;
                                                                    } else {
                                                                        $rekomendasi_sesuai         = $row_rekomendasi->sesuai_itjen;
                                                                        $rekomendasi_belum_sesuai   = $row_rekomendasi->belum_sesuai_itjen;
                                                                        $rekomendasi_belum_tl       = $row_rekomendasi->belum_tl_itjen;
                                                                        $rekomendasi_tidak_dapat_tl = $row_rekomendasi->tidak_dapat_tl_itjen;

                                                                        $rekomendasi_status         = $row_rekomendasi->status_itjen;
                                                                    }
                                                                    ?>
                                                                    <tr class="cpointer" data-toggle="collapse" data-target="#tr-rekomendasi-<?=$row_rekomendasi->id?>" aria-expanded="false" aria-controls="tr-rekomendasi-<?=$row_rekomendasi->id?>" class="accordion-toggle">
                                                                        <td align="center" width="2%">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                                                                        <td align="center" width="2%"><?=$no_rekomendasi++?>.</td>
                                                                        <td width="40%"><?=$row_rekomendasi->deskripsi?></td>
                                                                        <td align="left" width="10%" class="fw800"><?=mapping_status($rekomendasi_status)['status']?></td>
                                                                        <td align="left" width="8%" class="fw800"><?=rupiah($row_rekomendasi->nilai_rekomendasi)?></td>
                                                                        <td align="left" width="8%"><?=rupiah($rekomendasi_sesuai)?></td>
                                                                        <td align="left" width="8%"><?=rupiah($rekomendasi_belum_sesuai)?></td>
                                                                        <td align="left" width="8%"><?=rupiah($rekomendasi_belum_tl)?></td>
                                                                        <td align="left" width="8%"><?=rupiah($rekomendasi_tidak_dapat_tl)?></td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td colspan="9" class="hiddenRow">
                                                                            <div class="accordian-body collapse" id="tr-rekomendasi-<?=$row_rekomendasi->id?>" data-parent="#datatable-temuan-<?=$row_temuan->id?>">
                                                                                <?php
                                                                                $eselon_list = $this->audit_eksternal_pemantauan_model->get_eksternal_eselon($tahun_audit, $row_lhp->id, $row_temuan->id, $row_rekomendasi->id, $inspektorat_id, $eselon_id, $satker_id, $status_by, $status_tl, $status_tl2, $status, $status_bpk, $tanggal_tindaklanjut, $tanggal_awal, $tanggal_akhir);
                                                                                if ($eselon_list) {
                                                                                    ?>
                                                                                    <table id="datatable-rekomendasi-<?=$row_temuan->id?>-<?=$row_rekomendasi->id?>" class="table table-bordered table-sm fs14 ffRoboto m-0">
                                                                                        <?php
                                                                                        foreach ($eselon_list as $row_eselon) {
                                                                                            if ($status_by == 'BPK') {
                                                                                                $eselon_rekomendasi_sesuai         = $row_eselon->sesuai_bpk;
                                                                                                $eselon_rekomendasi_belum_sesuai   = $row_eselon->belum_sesuai_bpk;
                                                                                                $eselon_rekomendasi_belum_tl       = $row_eselon->belum_tl_bpk;
                                                                                                $eselon_rekomendasi_tidak_dapat_tl = $row_eselon->tidak_dapat_tl_bpk;

                                                                                                $eselon_rekomendasi_status         = $row_eselon->status_bpk;
                                                                                            } else {
                                                                                                $eselon_rekomendasi_sesuai         = $row_eselon->sesuai_itjen;
                                                                                                $eselon_rekomendasi_belum_sesuai   = $row_eselon->belum_sesuai_itjen;
                                                                                                $eselon_rekomendasi_belum_tl       = $row_eselon->belum_tl_itjen;
                                                                                                $eselon_rekomendasi_tidak_dapat_tl = $row_eselon->tidak_dapat_tl_itjen;

                                                                                                $eselon_rekomendasi_status         = $row_eselon->status_itjen;
                                                                                            }

                                                                                            $tnilai        += $row_eselon->nilai_rekomendasi;
                                                                                            $tsesuai       += $eselon_rekomendasi_sesuai;
                                                                                            $tbelum_sesuai += $eselon_rekomendasi_belum_sesuai;
                                                                                            $tbelum_tl     += $eselon_rekomendasi_belum_tl;
                                                                                            $ttdtl         += $eselon_rekomendasi_tidak_dapat_tl;
                                                                                            ?>
                                                                                            <tr class="cpointer" data-toggle="collapse" data-target="#tr-eselon-<?=$row_eselon->id?>-<?=$row_temuan->id?>-<?=$row_rekomendasi->id?>" aria-expanded="false" aria-controls="tr-eselon-<?=$row_eselon->id?>-<?=$row_temuan->id?>-<?=$row_rekomendasi->id?>" class="accordion-toggle">
                                                                                                <td align="center" width="2%">&nbsp;&nbsp;</td>
                                                                                                <td align="center" width="2%">&nbsp;&nbsp;</td>
                                                                                                <td width="40%" class="fw800"><?=$row_eselon->kode?> - <?=$row_eselon->nama?></td>
                                                                                                <td align="right" width="10%" class="fw800"><?=mapping_status($eselon_rekomendasi_status)['status']?></td>
                                                                                                <td align="right" width="8%" class="fw800"><?=rupiah($row_eselon->nilai_rekomendasi)?></td>
                                                                                                <td align="right" width="8%"><?=rupiah($eselon_rekomendasi_sesuai)?></td>
                                                                                                <td align="right" width="8%"><?=rupiah($eselon_rekomendasi_belum_sesuai)?></td>
                                                                                                <td align="right" width="8%"><?=rupiah($eselon_rekomendasi_belum_tl)?></td>
                                                                                                <td align="right" width="8%"><?=rupiah($eselon_rekomendasi_tidak_dapat_tl)?></td>
                                                                                            </tr>
                                                                                            <tr>
                                                                                                <td colspan="9" class="hiddenRow">
                                                                                                    <div class="accordian-body collapse" id="tr-eselon-<?=$row_eselon->id?>-<?=$row_temuan->id?>-<?=$row_rekomendasi->id?>" data-parent="#datatable-rekomendasi-<?=$row_temuan->id?>-<?=$row_rekomendasi->id?>">
                                                                                                        <?php
                                                                                                        $tindaklanjut_list = $this->audit_eksternal_pemantauan_model->get_eksternal_tindaklanjut($tahun_audit, $row_lhp->id, $row_temuan->id, $row_rekomendasi->id, $row_eselon->id, $satker_id, $status_by, $status_tl, $status_tl2, $tanggal_tindaklanjut, $tanggal_awal, $tanggal_akhir);
                                                                                                        if ($tindaklanjut_list) {
                                                                                                            $satker_tl_id = '';
                                                                                                            ?>
                                                                                                            <table class="table table-bordered table-sm fs14 ffRoboto m-0">
                                                                                                                <?php
                                                                                                                foreach ($tindaklanjut_list as $row_tl) {
                                                                                                                    if ($row_tl->satker_id != $satker_tl_id) {
                                                                                                                        ?>
                                                                                                                        <tr class="cpointer">
                                                                                                                            <td align="center" width="2%">&nbsp;&nbsp;</td>
                                                                                                                            <td align="center" width="2%">&nbsp;&nbsp;</td>
                                                                                                                            <td align="center" width="2%">&nbsp;&nbsp;</td>
                                                                                                                            <td colspan="6"><?=$row_tl->satker_nama?></td>
                                                                                                                        </tr>
                                                                                                                        <?php
                                                                                                                    }
                                                                                                                    ?>
                                                                                                                    <tr class="cpointer open-detail" id="<?=$row_tl->rekomendasi_satker_id?>:<?=$row_tl->id?>">
                                                                                                                        <td align="center" width="2%">&nbsp;&nbsp;</td>
                                                                                                                        <td align="center" width="2%">&nbsp;&nbsp;</td>
                                                                                                                        <td align="center" width="2%">&nbsp;&nbsp;</td>
                                                                                                                        <td align="center" width="2%">&nbsp;&nbsp;</td>
                                                                                                                        <td colspan="5">
                                                                                                                        <b><u><i><?=tanggal($row_tl->tanggal)?> - <?=$row_tl->status_label?></i></u></b><br>
                                                                                                                        <?php if (trim($row_tl->deskripsi) == '') { echo $row_tl->deskripsi_usulan; } else { echo $row_tl->deskripsi; }?>
                                                                                                                        </td>
                                                                                                                    </tr>
                                                                                                                    <?php
                                                                                                                    $satker_tl_id = $row_tl->satker_id;
                                                                                                                }
                                                                                                                ?>
                                                                                                            </table>
                                                                                                        <?php
                                                                                                        } else {
                                                                                                            echo "Tindak lanjut tidak tersedia";
                                                                                                        }
                                                                                                        ?>
                                                                                                    </div>
                                                                                                </td>
                                                                                                <td class="dnone"></td>
                                                                                                <td class="dnone"></td>
                                                                                                <td class="dnone"></td>
                                                                                                <td class="dnone"></td>
                                                                                                <td class="dnone"></td>
                                                                                                <td class="dnone"></td>
                                                                                                <td class="dnone"></td>
                                                                                                <td class="dnone"></td>
                                                                                            </tr>
                                                                                            <?php
                                                                                        }
                                                                                        ?>
                                                                                    </table>
                                                                                <?php
                                                                                } else {
                                                                                    echo "Satker tidak tersedia";
                                                                                }
                                                                                ?>
                                                                            </div>
                                                                        </td>
                                                                        <td class="dnone"></td>
                                                                        <td class="dnone"></td>
                                                                        <td class="dnone"></td>
                                                                        <td class="dnone"></td>
                                                                        <td class="dnone"></td>
                                                                        <td class="dnone"></td>
                                                                        <td class="dnone"></td>
                                                                        <td class="dnone"></td>
                                                                    </tr>
                                                                    <?php
                                                                }
                                                                ?>
                                                            </table>
                                                            <?php
                                                        } else {
                                                            echo "Rekomendasi tidak tersedia";
                                                        }
                                                        ?>
                                                    </div>
                                                </td>
                                                <td class="dnone"></td>
                                                <td class="dnone"></td>
                                                <td class="dnone"></td>
                                                <td class="dnone"></td>
                                                <td class="dnone"></td>
                                                <td class="dnone"></td>
                                                <td class="dnone"></td>
                                            </tr>
                                            <?php
                                        }
                                    }
                                }
                                ?>
                            </tbody>
                            <tfoot>
                                <tr class="tb-header-bg-navy">
                                <td align="center" class="tvalign" width="53%" colspan="3">Total</td>
                                <td align="right" class="tvalign" width="8%"><?=rupiah($tnilai)?></td>
                                <td align="right" class="tvalign" width="8%"><?=rupiah($tsesuai)?></td>
                                <td align="right" class="tvalign" width="8%"><?=rupiah($tbelum_sesuai)?></td>
                                <td align="right" class="tvalign" width="8%"><?=rupiah($tbelum_tl)?></td>
                                <td align="right" class="tvalign" width="8%"><?=rupiah($ttdtl)?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	var oTable;
	$(document).ready(function () {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('.select2').select2();

		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});

		oTable = $("#datatable").dataTable({
			// "dom": '<"dt-buttons"Bfli>rtp',
      "ordering": false,
      "responsive": false,
      "autoWidth": false,
      "fixedHeader": true,
      "paging":   false,
      "searching":   false,
      "info":   false,
      // "buttons": [
      //  'colvis',
			// // 'copyHtml5',
			// // 'csvHtml5',
			// // 'excelHtml5',
			// // 'pdfHtml5',
			// // 'print'
      //  ],
    });

    $('.open-detail').dblclick(function(){
      var id = $(this).attr('id').split(':');
      window.open('<?=site_url()?>tlhp/eksternal/tindaklanjut/'+btoa(id[0])+'/?tabs='+id[1], '_blank');
    })

    $('#eselon_id').on('change', function() {
      var esselon_id = $(this).val();
      var html = '<option value="ALL">Pilih Semua</option>';
      $.ajax({
        type: "POST",
        url : "<?php echo site_url('/tlhp/eksternal/get_satker')?>",
        dataType: "json",
        data: {esselon_id: esselon_id},
        success: function(json){
          $.each(json, function(i, value) {
            html +='<option value="'+value.id+'">'+value.nama+'</option>';
          });
          $('#satker_id').html(html);
        },
      });
    });

    $('body').on('change', '.cb-tanggal-tl', function() {
      if (this.checked) {
        $("#tanggal_tindaklanjut").val("");
        $(".tanggal_tindaklanjut").removeAttr("readonly");
      } else {
        $("#tanggal_tindaklanjut").val("ALL");
        $(".tanggal_tindaklanjut").attr("readonly", "readonly");
      }
    });

    // var esselon_id = $('#eselon_id').val();
    // if (esselon_id != '')
    // {
    //   var html = '<option value="ALL">Pilih Semua</option>';
    //   $.ajax({
    //     type: "POST",
    //     url : "<?php echo site_url('/tlhp/eksternal/get_satker')?>",
    //     dataType: "json",
    //     data: {esselon_id: esselon_id},
    //     success: function(json){
    //       $.each(json, function(i, value) {
    //         html +='<option value="'+value.id+'">'+value.nama+'</option>';
    //       });
    //       $('#satker_id').html(html);
    //     },
    //   });
    // }
  });
</script>
