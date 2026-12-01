<?php
$taxonomy_badge_meta = get_term_meta( $author_id, 'qodef_product_author_badge', true );

if ( ! empty( $taxonomy_badge_meta ) && 'trending' === $taxonomy_badge_meta ) { ?>
    <span class="qodef-badge qodef--trending"></span>
<?php } ?>