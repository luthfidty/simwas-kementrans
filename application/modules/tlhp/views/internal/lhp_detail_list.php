<div class="card">
  <div class="card-header py-2" style="background: #e7e7e7;">
    <h3 class="card-title fw800 fs14" style="display: contents;">
      <?php
      if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 2 || $this->session->userdata('role_id') == 23 || $this->session->userdata('role_id') == 24) {
      ?>
        <button type="button" class="btn btn-xs btn-primary px-2 add-satker" title="Tambah Data Satker"><i class="fa fa-plus"></i></button> Profil Satuan Kerja Penanggung Jawab <img id="loading-satker" class="dnone" src="<?php echo base_url(); ?>loading.gif"> <span class="float-right"><i class="fa fa-info-circle fcred"></i> <i class="fw200" style="color: #ff5722;">Silahkan lengkapi data satuan kerja dibawah</i></span>
      <?php
      }
      ?>
    </h3>
  </div>
  <div class="card-body pb-0" style="max-height:380px;overflow:auto;">
    <div class="row" id="space-satker">
      <!-- Ajax Content Satker -->
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header py-2" style="background: #e7e7e7;">
    <h3 class="card-title fw800 fs14" style="display: contents;">
      <?php
      if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 2 || $this->session->userdata('role_id') == 23 || $this->session->userdata('role_id') == 24) {
      ?>
        <button type="button" class="btn btn-xs btn-primary px-2 add-temuan" title="Tambah Data Temuan"><i class="fa fa-plus"></i></button> Daftar Temuan <img id="loading-temuan" class="dnone" src="<?php echo base_url(); ?>loading.gif">
      <?php
      }
      ?>
    </h3>
    <div class="card-tools">
      <button type="button" class="btn btn-xs btn-primary fs14 fw800 default-temuan px-2" title="Buka Semua Temuan">Semua Temuan (<?= rupiah($jumlah_temuan) ?>)</button><button type="button" class="btn btn-xs btn-primary fs14 fw800 refresh-temuan ml-2 mr-2 px-2" title="Muat Ulang Temuan"><i class="fa fa-refresh"></i></button>
    </div>
  </div>
  <div class="card-body py-2" style="overflow:auto;">
    <div id="space-temuan">
      <!-- Ajax Content Temuan -->
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header py-2" style="background: #e7e7e7;">
    <h3 class="card-title fw800 fs14" style="display: contents;">
      <?php
      if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 2 || $this->session->userdata('role_id') == 23 || $this->session->userdata('role_id') == 24) {
      ?>
        <button type="button" class="btn btn-xs btn-primary px-2 add-rekomendasi" title="Tambah Data Rekomendasi"><i class="fa fa-plus"></i></button> Daftar Rekomendasi <img id="loading-rekomendasi" class="dnone" src="<?php echo base_url(); ?>loading.gif">
      <?php
      }
      ?>
    </h3>
    <div class="card-tools">
      <button type="button" class="btn btn-xs btn-primary fs14 fw800 default-rekomendasi px-2" title="Buka Semua Rekomendasi">Semua Rekomendasi (<?= rupiah($jumlah_rekomendasi) ?>)</button><button type="button" class="btn btn-xs btn-primary fs14 fw800 ml-2 mr-2 refresh-rekomendasi px-2" title="Muat Ulang Rekomendasi"><i class="fa fa-refresh"></i></button>
    </div>
  </div>
  <div class="card-body py-2" style="overflow:auto;">
    <div id="space-rekomendasi">
      <!-- Ajax Content Rekomendasi -->
    </div>
  </div>
</div>