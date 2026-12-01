<?php
$quote_meta = get_post_meta( get_the_ID(), 'qodef_post_format_quote_text', true );
$quote_text = ! empty( $quote_meta ) ? $quote_meta : get_the_title();
$quote_image = get_post_meta( get_the_ID(), 'qodef_post_format_quote_image', true );

if ( ! empty( $quote_text ) ) {
    $quote_author     = get_post_meta( get_the_ID(), 'qodef_post_format_quote_author', true );
    $quote_author_role     = get_post_meta( get_the_ID(), 'qodef_post_format_quote_author_role', true );
    $title_tag        = isset( $title_tag ) && ! empty( $title_tag ) ? $title_tag : 'h4';
    $author_title_tag = isset( $author_title_tag ) && ! empty( $author_title_tag ) ? $author_title_tag : 'span';
    ?>
    <div class="qodef-inner-wrapper">
    <div class="qodef-e-background">
        <?php
        if ( ! empty( $quote_image ) ) {
            echo wp_kses_post( wp_get_attachment_image( $quote_image, 'full' ) );
        } elseif ( has_post_thumbnail() ) {
            the_post_thumbnail( 'full' );
        }
        ?>
    </div>
    <div class="qodef-e-quote">
    <span class="qodef-svg-holder">
        <svg xmlns="http://www.w3.org/2000/svg" width="19.0059" height="14.5737" viewBox="0 0 19.0059 14.5737"><defs><style>.quote-mark{fill:#fff;}</style></defs><path class="quote-mark" d="M0,14.5737V10.7383A12.26,12.26,0,0,1,.6289,7.0205a15.66,15.66,0,0,1,1.832-3.814A13.63,13.63,0,0,1,5.3691,0L8.0967,2.2158a27.8828,27.8828,0,0,0-2.333,3.9951,10.1925,10.1925,0,0,0-.99,4.4424v3.92Zm10.9092,0V10.7383a12.26,12.26,0,0,1,.6289-3.7178,15.66,15.66,0,0,1,1.832-3.814A13.6094,13.6094,0,0,1,16.2783,0l2.7275,2.2158a27.8828,27.8828,0,0,0-2.333,3.9951,10.1933,10.1933,0,0,0-.9912,4.4424v3.92Z"/></svg>
    </span>
    <<?php echo esc_attr( $title_tag ); ?> class="qodef-e-quote-text"><?php echo esc_html( $quote_text ); ?></<?php echo esc_attr( $title_tag ); ?>>
    <div class="qodef-e-quote-author-holder">
        <?php if ( ! empty( $quote_author ) ) { ?>
            <<?php echo esc_attr( $author_title_tag ); ?> class="qodef-e-quote-author"><?php echo esc_html( $quote_author ); ?></<?php echo esc_attr( $author_title_tag ); ?>>
        <?php } ?>
        <?php if ( ! empty( $quote_author_role ) ) { ?>
            <<?php echo esc_attr( $author_title_tag ); ?> class="qodef-e-quote-author-role"><?php echo esc_html( $quote_author_role ); ?></<?php echo esc_attr( $author_title_tag ); ?>>
        <?php } ?>
    </div>
    <?php if ( ! is_single() ) { ?>
        <a itemprop="url" class="qodef-e-quote-url" href="<?php the_permalink(); ?>"></a>
    <?php } ?>
    </div>
    </div>
<?php } ?>
