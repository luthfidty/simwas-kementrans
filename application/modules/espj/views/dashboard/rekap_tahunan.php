<?php
function mapping_bulan($angka)
{
  if ($angka == 0)
  {
    $data['id']   = '01';
    $data['name'] = 'Januari';
  }
  else if ($angka == 1)
  {
    $data['id']   = '02';
    $data['name'] = 'Februari';
  }
  else if ($angka == 2)
  {
    $data['id']   = '03';
    $data['name'] = 'Maret';
  }
  else if ($angka == 3)
  {
    $data['id']   = '04';
    $data['name'] = 'April';
  }
  else if ($angka == 4)
  {
    $data['id']   = '05';
    $data['name'] = 'Mei';
  }
  else if ($angka == 5)
  {
    $data['id']   = '06';
    $data['name'] = 'Juni';
  }
  else if ($angka == 6)
  {
    $data['id']   = '07';
    $data['name'] = 'Juli';
  }
  else if ($angka == 7)
  {
    $data['id']   = '08';
    $data['name'] = 'Agustus';
  }
  else if ($angka == 8)
  {
    $data['id']   = '09';
    $data['name'] = 'September';
  }
  else if ($angka == 9)
  {
    $data['id']   = '10';
    $data['name'] = 'Oktober';
  }
  else if ($angka == 10)
  {
    $data['id']   = '11';
    $data['name'] = 'November';
  }
  else
  {
    $data['id']   = '12';
    $data['name'] = 'Desember';
  }

  return $data;
}
?>
<div class="row">
  <div class="col-sm-12">
    <div class="row">
      <div class="col-sm-12">
        <div id="chart-bulanan" style="height: 250px; width: 100%;"></div>
      </div>
      <div class="col-sm-6">
        <table class="table table-bordered table-sm fs14">
          <tr class="fw800" style="background: aliceblue;">
            <td colspan="3" align="center">Semester I</td>
          </tr>
          <?php
          $gtotal_biaya1 = 0;
          for ($i=0; $i < 6; $i++)
          {
            $gtotal_biaya1 += $content[$i]['total_biaya'];
            ?>
            <tr>
              <td><?=$content[$i]['nama_bulan']?></td>
              <td width="1%">:</td>
              <td align="right"><?=rupiah2($content[$i]['total_biaya'])?></td>
            </tr>
            <?php
          }
          ?>
          <tr class="fw800">
            <td>Total</td>
            <td width="1%">:</td>
            <td align="right"><?=rupiah2($gtotal_biaya1)?></td>
          </tr>
        </table>
      </div>
      <div class="col-sm-6">
        <table class="table table-bordered table-sm fs14">
          <tr class="fw800" style="background: aliceblue;">
            <td colspan="3" align="center">Semester II</td>
          </tr>
          <?php
          $gtotal_biaya2 = 0;
          for ($i=6; $i < 12; $i++)
          {
            $gtotal_biaya2 += $content[$i]['total_biaya'];
            ?>
            <tr>
              <td><?=$content[$i]['nama_bulan']?></td>
              <td width="1%">:</td>
              <td align="right"><?=rupiah2($content[$i]['total_biaya'])?></td>
            </tr>
            <?php
          }
          ?>
          <tr class="fw800">
            <td>Total</td>
            <td width="1%">:</td>
            <td align="right"><?=rupiah2($gtotal_biaya2)?></td>
          </tr>
        </table>
      </div>
      <div class="col-sm-12">
        <table class="table table-bordered table-sm fs14 mb-0">
          <tr class="fw800" style="background: aliceblue;">
            <td colspan="3" align="center"><?=rupiah2($gtotal_biaya1 + $gtotal_biaya2)?></td>
          </tr>
        </table>
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">
	$(document).ready(function () {
    var chart = new CanvasJS.Chart("chart-bulanan", {
    	animationEnabled: true,
    	theme: "light2",
    	title: {
    		text: "",
        fontSize: 16,
    	},
    	axisX: {
    		valueFormatString: "MMM",
        crosshair: {
    			enabled: true,
    			snapToDataPoint: true
    		}
    	},
      axisY: {
        crosshair: {
    			enabled: true,
    			snapToDataPoint: true
    		}
    	},
    	toolTip: {
    		shared: true
    	},
    	legend: {
    		cursor: "pointer"
    	},
    	data: [
    	{
    		type: "column",
        color: "#303f9f",
    		name: "Total Biaya",
    		showInLegend: true,
    		xValueFormatString: "MMMM YYYY",
    		yValueFormatString: "#,##0",
    		dataPoints: [
          <?php
          for ($i=0; $i < COUNT($content); $i++)
          {
            ?>
            { x: new Date(<?=$content[$i]['tahun']?>, <?=$content[$i]['index']?>), y: <?=$content[$i]['total_biaya']?> },
            <?php
          }
          ?>
    		]
    	}]
    });
    chart.render();
  });
</script>
