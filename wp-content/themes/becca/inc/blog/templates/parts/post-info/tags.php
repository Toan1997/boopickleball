<?php
$tags = get_the_tags();
?>
<div class="qodef-tags-holder">
    <?php
    if ( $tags ) {
        the_tags( '', '' ); ?>
    <?php } ?>
</div>

