<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Formulir Riwayat Diklat/Kompetensi</h3>
            </div>
            
            <form action="<?=site_url('ewai/bangkom/save_diklat')?>" method="post">
                <div class="card-body">
                    
                    <div class="form-group">
                        <label>Nama Pegawai (NIP)</label>
                        <!-- Tambahkan class 'select2' agar dropdown bisa diketik/dicari -->
                        <select name="nip" class="form-control select2" required>
                            <option value="">-- Ketik / Pilih Nama Pegawai --</option>
                            <?php foreach ($list_pegawai as $pegawai): ?>
                                <option value="<?= $pegawai->nip ?>">
                                    <?= $pegawai->nama ?> (<?= $pegawai->nip ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Kategori Diklat</label>
                        <select name="kategori" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="FUNGSIONAL">Diklat Fungsional</option>
                            <option value="STRUKTURAL">Diklat Struktural</option>
                            <option value="TEKNIS">Diklat Teknis</option>
                            <option value="KURSUS">Kursus</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Jumlah Jam Pelajaran (JP)</label>
                        <input type="number" name="jumlah_jam" class="form-control" placeholder="Misal: 20" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Mulai</label>
                                <input type="date" name="tgl_mulai" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tanggal Selesai</label>
                                <input type="date" name="tgl_selesai" class="form-control" required>
                            </div>
                        </div>
                    </div>

                </div>
                
                <div class="card-footer text-right">
                    <a href="<?=site_url('ewai/bangkom/statistik_diklat')?>" class="btn btn-default">Batal</a>
                    <button type="submit" class="btn btn-primary" style="background:#8c52ff; border-color:#8c52ff;">Simpan Data</button>
                </div>
            </form>

        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        // Mengaktifkan fitur pencarian pada dropdown pegawai
        $('.select2').select2({
            placeholder: "-- Ketik / Pilih Nama Pegawai --",
            allowClear: true,
            width: '100%'
        });
    });
</script>