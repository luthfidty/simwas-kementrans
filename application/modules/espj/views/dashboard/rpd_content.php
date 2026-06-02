<?php
// RPD Content View
if ($bulan == '01') {
    $rpd_bb = $rpd_barang->b01; 
    $rpd_bm = $rpd_modal->b01;
    $rpd_bp = $rpd_pegawai->b01;
} else if ($bulan == '02') {
    $rpd_bb = $rpd_barang->b02; 
    $rpd_bm = $rpd_modal->b02;
    $rpd_bp = $rpd_pegawai->b02;
} else if ($bulan == '03') {
    $rpd_bb = $rpd_barang->b03; 
    $rpd_bm = $rpd_modal->b03;
    $rpd_bp = $rpd_pegawai->b03;
} else if ($bulan == '04') {
    $rpd_bb = $rpd_barang->b04; 
    $rpd_bm = $rpd_modal->b04;
    $rpd_bp = $rpd_pegawai->b04;
} else if ($bulan == '05') {
    $rpd_bb = $rpd_barang->b05; 
    $rpd_bm = $rpd_modal->b05;
    $rpd_bp = $rpd_pegawai->b05;
} else if ($bulan == '06') {
    $rpd_bb = $rpd_barang->b06; 
    $rpd_bm = $rpd_modal->b06;
    $rpd_bp = $rpd_pegawai->b06;
} else if ($bulan == '07') {
    $rpd_bb = $rpd_barang->b07; 
    $rpd_bm = $rpd_modal->b07;
    $rpd_bp = $rpd_pegawai->b07;
} else if ($bulan == '08') {
    $rpd_bb = $rpd_barang->b08; 
    $rpd_bm = $rpd_modal->b08;
    $rpd_bp = $rpd_pegawai->b08;
} else if ($bulan == '09') {
    $rpd_bb = $rpd_barang->b09; 
    $rpd_bm = $rpd_modal->b09;
    $rpd_bp = $rpd_pegawai->b09;
} else if ($bulan == '10') {
    $rpd_bb = $rpd_barang->b10; 
    $rpd_bm = $rpd_modal->b10;
    $rpd_bp = $rpd_pegawai->b10;
} else if ($bulan == '11') {
    $rpd_bb = $rpd_barang->b11; 
    $rpd_bm = $rpd_modal->b11;
    $rpd_bp = $rpd_pegawai->b11;
} else if ($bulan == '12') {
    $rpd_bb = $rpd_barang->b12; 
    $rpd_bm = $rpd_modal->b12;
    $rpd_bp = $rpd_pegawai->b12;
} else {
    $rpd_bb = 0;
    $rpd_bm = 0;
    $rpd_bp = 0;
}

$jumlah_rpd = $rpd_bb + $rpd_bm + $rpd_bp;

$bulanNamaMap = [
    '01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni',
    '07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'
];
$judulBulan = isset($bulanNamaMap[$bulan]) ? $bulanNamaMap[$bulan] : $bulan;
// Hitung deviasi per kategori (dibuat positif agar selalu terlihat di chart)
$bb_deviasi = abs(($rpd_bb*1) - ($bb_sp2d_total*1) - ($bb_spby_total*1) - ($bb_outstanding_total*1));
$bm_deviasi = abs(($rpd_bm*1) - ($bm_sp2d_total*1) - ($bm_spby_total*1) - ($bm_outstanding_total*1));
$bp_deviasi = abs(($rpd_bp*1) - ($bp_sp2d_total*1) - ($bp_spby_total*1) - ($bp_outstanding_total*1));
?>
<div id="rpdChart" style="height:360px; margin-bottom:12px;"></div>

<table class="table table-sm table-bordered mb-0">
    <thead>
        <tr>
            <th class="text-center">Indikator</th>
            <th class="text-center" width="15%">Belanja Barang</th>
            <th class="text-center" width="15%">Belanja Modal</th>
            <th class="text-center" width="15%">Belanja Pegawai</th>
            <th class="text-center" width="15%">Jumlah</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><i class="fa fa-square mr-1" style="color:#2c3362"></i>Nilai RPD</td>
            <td align="right"><?=rupiah2($rpd_bb)?></td>
            <td align="right"><?=rupiah2($rpd_bm)?></td>
            <td align="right"><?=rupiah2($rpd_bp)?></td>
            <td align="right"><?=rupiah2($jumlah_rpd)?></td>
        </tr>
        <tr>
            <td><i class="fa fa-square mr-1" style="color:#62985c"></i>Jumlah Realisasi SP2D</td>
            <td align="right"><?= rupiah2($bb_sp2d_total) ?></td>
            <td align="right"><?= rupiah2($bm_sp2d_total) ?></td>
            <td align="right"><?= rupiah2($bp_sp2d_total) ?></td>
            <td align="right"><?= rupiah2($bb_sp2d_total + $bm_sp2d_total + $bp_sp2d_total) ?></td>
        </tr>
        <tr>
            <td><i class="fa fa-square mr-1" style="color:#7bb767"></i>Jumlah Realisasi SPBy</td>
            <td align="right"><?= rupiah2($bb_spby_total) ?></td>
            <td align="right"><?= rupiah2($bm_spby_total) ?></td>
            <td align="right"><?= rupiah2($bp_spby_total) ?></td>
            <td align="right"><?= rupiah2($bb_spby_total + $bm_spby_total + $bp_spby_total) ?></td>
        </tr>
        <tr>
            <td><i class="fa fa-square mr-1" style="color:#ffbf0f"></i>Jumlah Outstanding</td>
            <td align="right"><?= rupiah2($bb_outstanding_total) ?></td>
            <td align="right"><?= rupiah2($bm_outstanding_total) ?></td>
            <td align="right"><?= rupiah2($bp_outstanding_total) ?></td>
            <td align="right"><?= rupiah2($bb_outstanding_total + $bm_outstanding_total + $bp_outstanding_total) ?></td>
        </tr>
        <?php
        $bb_deviasi_total = $rpd_bb - $bb_sp2d_total - $bb_spby_total - $bb_outstanding_total;
        $bm_deviasi_total = $rpd_bm - $bm_sp2d_total - $bm_spby_total - $bm_outstanding_total;
        $bp_deviasi_total = $rpd_bp - $bp_sp2d_total - $bp_spby_total - $bp_outstanding_total;
        $deviasi_total    = $bb_deviasi_total + $bm_deviasi_total + $bp_deviasi_total;
        ?>
        <tr>
            <td><i class="fa fa-square mr-1" style="color:#f27b22"></i>Nilai Deviasi</td>
            <td align="right"><?= rupiah2($bb_deviasi_total) ?></td>
            <td align="right"><?= rupiah2($bm_deviasi_total) ?></td>
            <td align="right"><?= rupiah2($bp_deviasi_total) ?></td>
            <td align="right"><?= rupiah2($deviasi_total) ?></td>
        </tr>
    </tbody>
</table>
<script>
(function(){
  var categories = ['Belanja Barang','Belanja Modal','Belanja Pegawai'];
  var dataSp2d = [<?= (float)$bb_sp2d_total ?>, <?= (float)$bm_sp2d_total ?>, <?= (float)$bp_sp2d_total ?>];
  var dataSpby = [<?= (float)$bb_spby_total ?>, <?= (float)$bm_spby_total ?>, <?= (float)$bp_spby_total ?>];
  var dataOutstanding = [<?= (float)$bb_outstanding_total ?>, <?= (float)$bm_outstanding_total ?>, <?= (float)$bp_outstanding_total ?>];
  var dataDeviasi = [<?= (float)$bb_deviasi ?>, <?= (float)$bm_deviasi ?>, <?= (float)$bp_deviasi ?>];
  var dataRpd = [<?= (float)$rpd_bb ?>, <?= (float)$rpd_bm ?>, <?= (float)$rpd_bp ?>];
  function formatRp(n){ try{ n = Math.round(n); }catch(e){} return 'Rp'+(n||0).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.'); }
  function render(){
    if(!document.getElementById('rpdChart')) return;
    if(window.rpdChart){ try{ window.rpdChart.destroy(); }catch(e){} }
    // Pastikan urutan seri: SP2D, SPBy, Outstanding, Deviasi (teratas), lalu garis RPD
    window.rpdChart = Highcharts.chart('rpdChart', {
      chart: { type: 'column' },
      title: { text: 'Dasboard Monitoring Rencana Penarikan Dana <?= $judulBulan ?>' },
      xAxis: { categories: categories },
      yAxis: { min: 0, title: { text: null }, labels: { formatter: function(){ return formatRp(this.value); } } },
      legend: { layout: 'vertical', align: 'right', verticalAlign: 'middle' },
      tooltip: { shared: true, formatter: function(){ var s = '<b>'+ this.x +'</b><br/>'; this.points.forEach(function(p){ s += '<span style="color:'+p.color+'">●</span> '+ p.series.name +': <b>'+ formatRp(p.y) +'</b><br/>'; }); return s; } },
      plotOptions: {
        column: { stacking: 'normal', dataLabels: { enabled: true, formatter: function(){ return this.y>0 ? formatRp(this.y) : null; }, style:{ textOutline: 'none', fontSize:'10px' } } }
      },
      series: [
          { name: 'Nilai Deviasi Lebih', data: dataDeviasi, color: '#f27b22' },
          { name: 'Jumlah Outstanding', data: dataOutstanding, color: '#ffbf0f' },
          { name: 'Jumlah Realisasi SPBy', data: dataSpby, color: '#7bb767' },
        { name: 'Jumlah Realisasi SP2D', data: dataSp2d, color: '#62985c' },
        { name: 'Nilai RPD', type: 'line', data: dataRpd, color: '#2c3362', marker: { enabled: false }, enableMouseTracking: false }
      ]
    });
  }
  if(typeof Highcharts === 'undefined'){
    var s = document.createElement('script'); s.src='https://code.highcharts.com/highcharts.js'; s.onload = render; document.head.appendChild(s);
  } else { render(); }
})();
</script>