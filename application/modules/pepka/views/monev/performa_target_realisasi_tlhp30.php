<script type="text/javascript">
    $(document).ready(function () {
        var root = am5.Root.new("chartdiv");

root.setThemes([
    am5themes_Animated.new(root)
]);

var data = [
    <?php
    if ($data) {
        for ($i=0; $i < COUNT($data); $i++) { 
            if ($tipe == 'skor') {
                $skor = $data[$i]['skor'];
            } else {
                $skor = $data[$i]['realisasi'];
            }
            ?>
            { year: "<?=$data[$i]['unit_kerja']?>", target: <?=$data[$i]['target']?>, realisasi: <?=$data[$i]['realisasi']?>, skor: <?=$skor?>, targetColor: "#4a5568", realisasiColor: "<?=$data[$i]['color_realisasi']?>" },
            <?php
        }
    }
    ?>
];

var chart = root.container.children.push(am5xy.XYChart.new(root, {
    panX: false,
    panY: false,
    wheelX: "panX",
    wheelY: "zoomX",
    paddingLeft: 0,
    layout: root.verticalLayout
}));

var yAxis = chart.yAxes.push(am5xy.CategoryAxis.new(root, {
    categoryField: "year",
    renderer: am5xy.AxisRendererY.new(root, {
        inversed: true,
        cellStartLocation: 0.1,
        cellEndLocation: 0.9,
        minorGridEnabled: true
    })
}));

yAxis.data.setAll(data);

var xAxis = chart.xAxes.push(am5xy.ValueAxis.new(root, {
    renderer: am5xy.AxisRendererX.new(root, {
        strokeOpacity: 0.1,
        minGridDistance: 50
    }),
    min: 0
}));

function createSeries(field, name, colorField) {
    var series = chart.series.push(am5xy.ColumnSeries.new(root, {
        name: name,
        xAxis: xAxis,
        yAxis: yAxis,
        valueXField: field,
        categoryYField: "year",
        sequencedInterpolation: true,
        tooltip: am5.Tooltip.new(root, {
            pointerOrientation: "horizontal",
            labelText: "Target: {target}\nRealisasi: {realisasi}\nSkor: {skor}"
        })
    }));

    series.columns.template.setAll({
        height: am5.p100,
        strokeOpacity: 0,
        cornerRadiusBR: 10,
        cornerRadiusTR: 10
    });

    series.columns.template.adapters.add("fill", function (fill, target) {
        var dataItem = target.dataItem;
        if (dataItem) {
            return am5.color(dataItem.dataContext[colorField]);
        }
        return fill;
    });

    series.data.setAll(data);
    series.appear();

    return series;
}

// Create series for Realisasi and Target
createSeries("skor", "Realisasi", "realisasiColor"); 

var cursor = chart.set("cursor", am5xy.XYCursor.new(root, {
    behavior: "zoomY"
}));
cursor.lineY.set("forceHidden", true);
cursor.lineX.set("forceHidden", true);

chart.appear(1000, 100);
    });
</script>

<div id="chartdiv" style="min-height:500px;"></div>
