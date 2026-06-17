<div class="row">
    <!-- Filter Tahun -->
    <div class="col-md-12 mb-3">
        <div class="card">
            <div class="card-body">
                <label class="fw-bold mb-2">Filter Tahun Pelaksanaan</label>
                <select id="tahun_saya" class="form-control select2" style="width: 250px;">
                    <option value="ALL">Pilih Semua Tahun</option>
                    <option value="<?=date('Y')?>"><?=date('Y')?></option>
                    <option value="<?=date('Y', strtotime('-1 year'))?>"><?=date('Y', strtotime('-1 year'))?></option>
                    <option value="<?=date('Y', strtotime('-2 year'))?>"><?=date('Y', strtotime('-2 year'))?></option>
                    <option value="<?=date('Y', strtotime('-3 year'))?>"><?=date('Y', strtotime('-3 year'))?></option>
                </select>
            </div>
        </div>
    </div>

    <!-- Area Chart -->
    <div class="col-md-8 offset-md-2">
        <h5 class="mb-3"><i class="mdi mdi-account-circle text-primary"></i> Statistik Komposisi Diklat: <b><?=$pegawai->nama?></b> (<?=$pegawai->nip?>)</h5>
        <div id="chart-area-saya">
            <!-- Loading & Chart Pie akan muncul di sini via AJAX -->
            <div class="text-center mt-5"><div class="spinner-border text-primary" role="status"></div><br>Memuat Data...</div>
        </div>
    </div>
</div>

<script type="text/javascript">
    function loadStatistikSaya() {
        var tahun = $('#tahun_saya').val();
        var nip = '<?=$pegawai->nip?>'; // NIP dikirim otomatis dari controller

        $.ajax({
            type: 'POST',
            url: '<?=site_url("ewai/bangkom/statistik_diklat_saya_kategori")?>',
            data: { tahun: tahun, nip: nip },
            success: function(response) {
                $('#chart-area-saya').html(response);
            }
        });
    }

    $(document).ready(function() {
        // Load data pertama kali saat halaman dibuka
        loadStatistikSaya();

        // Load ulang data setiap kali tahun diubah
        $('#tahun_saya').change(function() {
            loadStatistikSaya();
        });
    });
</script>