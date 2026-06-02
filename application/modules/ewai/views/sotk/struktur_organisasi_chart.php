<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/orgchart/jquery.orgchart.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/orgchart/jquery.mockjax.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/orgchart/html2canvas.min.js"></script>
<script type="text/javascript" src="<?php echo base_url(); ?>assets/js/orgchart/jspdf.umd.min.js"></script>
<script>
    $(function() {
        var datasource = <?php echo json_encode($tree[0]); ?>

        var nodeTemplate = function(data) {
            var fotoSrc = data.foto ? `${data.foto}` : '<?php echo base_url('assets/simwas-assets/dist/img/user_blank.png')?>';

            return `
                <div class="avatar-container">
                <img class="avatar" src="${fotoSrc}" crossorigin="anonymous" />
                </div>
                <div class="title text-center">${data.nama}</div>
                <div class="content">${data.tugas}</div>
            `;
        };

        var oc = $('#chart-container').orgchart({
            'data' : datasource,
            'nodeTemplate': nodeTemplate,
            'visibleLevel': 3,
            'verticalLevel': 5,
            'pan': false, 
            'zoom': false, 
            'nodeContent': 'title',
            'exportButton': true,
            'exportFilename': 'ExportStrukturOrganisasi',
            'nodeID': 'id',
            'createNode': function($node, data) {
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