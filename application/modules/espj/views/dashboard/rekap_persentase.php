<div class="row">
  <div class="container">
    <div id="slick-slider" class="card-deck">
      <div>
        <div class="col-sm-12">
          <div id="chart-persentase" style="height: 280px; width: 100%;"></div>
        </div>
        <div class="col-sm-12">
          <table class="table table-bordered table-sm fs14 mb-0">
            <tr class="fw800" style="background: aliceblue;">
              <td align="center">Satuan Kerja</td>
              <td align="center">Nilai</td>
              <td align="center">Persentase</td>
            </tr>
            <?php
            for ($i=0; $i < COUNT($content); $i++)
            {
              $persentase = round(($content[$i]['total_biaya'] / $content[0]['all_biaya']) * 100);
              ?>
              <tr>
                <td><?=$content[$i]['nama']?></td>
                <td align="right"><?=rupiah2($content[$i]['total_biaya'])?></td>
                <td align="center"><?=rupiah2($persentase)?>%</td>
              </tr>
              <?php
            }
            ?>
            <tr class="fw800" style="background: aliceblue;">
              <td align="center">Total</td>
              <td align="right"><?=rupiah2($content[0]['all_biaya'])?></td>
              <td align="right"></td>
            </tr>
          </table>
        </div>
      </div>
      <div>
        <div class="col-sm-12">
          <div id="chart-persentase2" style="height: 280px; width: 100%;"></div>
        </div>
        <div class="col-sm-12">
          <table class="table table-bordered table-sm fs14 mb-0">
            <tr class="fw800" style="background: aliceblue;">
              <td align="center">Jenis Biaya</td>
              <td align="center">Nilai</td>
              <td align="center">Persentase</td>
            </tr>
            <tr>
              <td>Belanja Pegawai</td>
              <td align="right"><?=rupiah2($content2['jumlah_belanja_pegawai'])?></td>
              <td align="center"><?=rupiah2($content2['persen_belanja_pegawai'])?>%</td>
            </tr>
            <tr>
              <td>Belanja Barang</td>
              <td align="right"><?=rupiah2($content2['jumlah_belanja_barang'])?></td>
              <td align="center"><?=rupiah2($content2['persen_belanja_barang'])?>%</td>
            </tr>
            <tr>
              <td>Belanja Modal</td>
              <td align="right"><?=rupiah2($content2['jumlah_belanja_modal'])?></td>
              <td align="center"><?=rupiah2($content2['persen_belanja_modal'])?>%</td>
            </tr>
            <tr class="fw800" style="background: aliceblue;">
              <td align="center">Total</td>
              <td align="right"><?=rupiah2($content2['total_belanja'])?></td>
              <td align="right"></td>
            </tr>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">
	$(document).ready(function () {
    $('#slick-slider').slick({
			dots: true,
			slidesToShow: 1,
			slidesToScroll: 1,
			autoplay: true,
			autoplaySpeed: 3000,
		});

    var chart = new CanvasJS.Chart("chart-persentase", {
    	exportEnabled: false,
    	animationEnabled: true,
    	theme: "light2",
      title:{
        text: "<?=$tahun?>",
        verticalAlign: "center",
        dockInsidePlotArea: true,
        fontColor: "#ff6384",
        fontSize: 36,
        fontFamily: "arial"
      },
    	legend:{
    		cursor: "pointer",
    		itemclick: explodePie
    	},
    	data: [{
    		type: "doughnut",
    		showInLegend: true,
    		toolTipContent: "{name}: <strong>{y}%</strong>",
    		indexLabel: "{name} - {y}%",
    		dataPoints: [
          <?php
          for ($i=0; $i < COUNT($content); $i++)
          {
            $persentase = round(($content[$i]['total_biaya'] / $content[0]['all_biaya']) * 100);
            ?>
            { y: <?=rupiah2($persentase)?>, name: "<?=$content[$i]['nama']?>", exploded: true },
            <?php
          }
          ?>
    		]
    	}]
    });
    chart.render();

    var chart2 = new CanvasJS.Chart("chart-persentase2", {
    	exportEnabled: false,
    	animationEnabled: true,
    	theme: "light2",
      title:{
        text: "<?=$tahun?>",
        verticalAlign: "top",
        dockInsidePlotArea: true,
        fontColor: "#ff6384",
        fontSize: 36,
        fontFamily: "arial"
      },
    	legend:{
    		cursor: "pointer",
    		itemclick: explodePie
    	},
    	data: [{
    		type: "pie",
    		showInLegend: true,
    		toolTipContent: "{name}: <strong>{y}%</strong>",
    		indexLabel: "{name} - {y}%",
    		dataPoints: [
          { y: <?=rupiah2($content2['persen_belanja_pegawai'])?>, name: "Belanja Pegawai", exploded: true },
          { y: <?=rupiah2($content2['persen_belanja_barang'])?>, name: "Belanja Barang", exploded: true },
          { y: <?=rupiah2($content2['persen_belanja_modal'])?>, name: "Belanja Modal", exploded: true },
    		]
    	}]
    });
    chart2.render();
  });

  function explodePie (e) {
  	if(typeof (e.dataSeries.dataPoints[e.dataPointIndex].exploded) === "undefined" || !e.dataSeries.dataPoints[e.dataPointIndex].exploded) {
  		e.dataSeries.dataPoints[e.dataPointIndex].exploded = true;
  	} else {
  		e.dataSeries.dataPoints[e.dataPointIndex].exploded = false;
  	}
  	e.chart.render();

  }
</script>
