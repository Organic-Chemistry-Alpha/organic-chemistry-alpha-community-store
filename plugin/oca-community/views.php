<?php
namespace CommunityStore\Oca;
defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', static function () {
    if ( ! is_singular() || ! has_shortcode( (string) get_post_field( 'post_content', get_queried_object_id() ), PREFIX ) ) {
        return;
    }
    wp_enqueue_style( PREFIX, plugins_url( 'store.css', __FILE__ ), array(), '1.0.0' );
    wp_enqueue_script( PREFIX, plugins_url( 'store.js', __FILE__ ), array(), '1.0.0', true );
} );

add_shortcode( PREFIX, static function ( $atts ) {
    $key = shortcode_atts( array( 'view' => 'home' ), $atts )['view'];
    if ( ! in_array( $key, SECTIONS, true ) || ! function_exists( 'wc_get_products' ) ) {
        return '';
    }
    $copy = copy_for( language() );
    ob_start();
    ?>
    <section class="cs-store cs-<?php echo esc_attr( EDITION ); ?>">
        <nav class="cs-nav" aria-label="<?php echo esc_attr( $copy['navigation'] ); ?>">
        <?php foreach ( SECTIONS as $item ) : if ( ! page_link( $item ) ) { continue; } ?>
          <a <?php if ( $key === $item ) { echo 'aria-current="page"'; } ?> href="<?php echo esc_url( page_link( $item ) ); ?>"><?php echo esc_html( $copy['pages'][ $item ] ); ?></a>
        <?php endforeach; ?>
        </nav>
        <header class="cs-hero"><h2><?php echo esc_html( 'home' === $key ? get_bloginfo( 'name' ) : $copy['headings'][ $key ] ); ?></h2>
        <p><?php echo esc_html( $copy['intro'][ $key ] ); ?></p>
        <?php if ( 'home' === $key ) : ?><a class="cs-cta" href="<?php echo esc_url( page_link( 'catalogue' ) ); ?>"><?php echo esc_html( $copy['browse'] ); ?> &rarr;</a><?php endif; ?></header>
        <?php if ( in_array( $key, array( 'home', 'catalogue' ), true ) ) : ?>
            <?php $products = wc_get_products( array( 'status' => 'publish', 'visibility' => 'catalog', 'orderby' => 'date', 'order' => 'DESC', 'limit' => 'home' === $key ? 3 : 24 ) ); ?>
            <form class="cs-search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
              <label><?php echo esc_html( $copy['search'] ); ?><input type="search" name="s" autocomplete="off"></label>
              <input type="hidden" name="post_type" value="product"><button type="submit"><?php echo esc_html( $copy['all'] ); ?></button>
            </form>
            <div class="cs-grid">
            <?php foreach ( $products as $product ) : ?>
                <article class="cs-card" data-catalog-item>
                <?php if ( $product->get_image_id() ) { echo wp_kses_post( $product->get_image( 'woocommerce_thumbnail', array( 'loading' => 'lazy' ) ) ); } ?>
                <h3><a href="<?php echo esc_url( $product->get_permalink() ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3>
                <p><?php echo esc_html( wp_strip_all_tags( $product->get_short_description() ) ); ?></p>
                <strong><?php echo wp_kses_post( $product->get_price_html() ); ?></strong>
                </article>
            <?php endforeach; ?>
            </div><p data-no-results hidden><?php echo esc_html( $copy['noresults'] ); ?></p>
            <?php if ( wc_get_page_id( 'shop' ) > 0 ) : ?><p><a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php echo esc_html( $copy['shop'] ); ?> &rarr;</a></p><?php endif; ?>
        <?php else : ?>
           <div class="cs-guides"><?php foreach ( $copy['articles'][ $key ] as $article ) : ?>
           <article><h3><?php echo esc_html( $article[0] ); ?></h3><p><?php echo esc_html( $article[1] ); ?></p></article>
           <?php endforeach; ?></div>
        <?php endif; ?>
    </section>
    <?php return ob_get_clean();
} );
