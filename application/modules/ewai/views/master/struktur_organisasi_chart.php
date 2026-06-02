<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/orgchart/jquery.orgchart.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/orgchart/jquery.mockjax.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/orgchart/html2canvas.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/orgchart/jspdf.umd.min.js"></script>
<script>
    $(function() {
        var datasource = <?php echo json_encode($tree[0]); ?>

        var nodeTemplate = function(data) {
            return `
                <span class="office">${data.tim}</span>
                <div class="title">${data.nama}</div>
                <div class="content">${data.tugas}</div>
            `;
        };

        var oc = $('#chart-container').orgchart({
            'data' : datasource,
            'nodeTemplate': nodeTemplate,
            'visibleLevel': 2,
            'verticalLevel': 5,
            'pan': true,
            'zoom': true,
            'nodeContent': 'title',
            'exportButton': true,
            'exportFilename': 'ExportStrukturOrganisasi',
            'nodeID': 'id',
            'createNode': function($node, data) {
                var fotoSrc = data.foto ? `${data.foto}` : '<?php echo base_url('assets/simwas-assets/dist/img/user_blank.png')?>';
                $node.find('.title').append(`<img class="avatar" src="${fotoSrc}" crossorigin="anonymous" />`);
                $node.find('.content').prepend($node.find('.symbol'));
            }
        });

        $(window).resize(function() {
            var width = $(window).width();
            if(width > 576) {
                oc.init({'verticalLevel': undefined});
            } else {
                oc.init({'verticalLevel': 2});
            }
        });

     });
</script>