<div class="row">
    <?php
    if ($result->tags != null) {
        $tags = json_decode($result->tags, true);
        if (is_array($tags)) {
            ?>
            <div class="col-sm-12 px-2 pt-2 pb-0">
            <?php
            foreach ($tags as $tag) {
                if (isset($tag['value'])) {
                    ?>
                    <span class="badge badge-default border fs14 px-2 mb-1 rounded-lg">#<?=$tag['value']?></span>
                    <?php
                }
            }
            ?>
            </div>
            <?php
        }
    } else {
        ?>
        <div class="col-sm-12 px-2 pt-2 pb-0">
            <h6 class="fw800 fcwhite bg-light rounded fs14 p-2 mb-0 text-center"><i class="fa fa-info-circle"></i> Tag belum ditetapkan</h6>
        </div>
        <?php
    }
    ?>
</div>
<script type="text/javascript">
	$(document).ready(function(){
        
	});
</script>