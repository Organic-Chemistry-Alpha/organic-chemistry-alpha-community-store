<?php
/**
 * Plugin Name: OCA Community Store
 * Description: Install a multilingual community storefront and editable WooCommerce demonstration catalogue.
 * Version: 1.0.0
 * Requires at least: 6.9
 * Requires PHP: 8.3
 * Requires Plugins: woocommerce
 * License: GPL-2.0-or-later
 */
namespace CommunityStore\Oca;
defined( 'ABSPATH' ) || exit;

const PREFIX = 'oca_community';
const TITLE = 'OCA Community Store';
const EDITION = 'oca';
const SECTIONS = array( 'home', 'catalogue', 'guide', 'shipping', 'payment' );

function language() {
    $lang = get_option( PREFIX . '_language', substr( determine_locale(), 0, 2 ) );
    return in_array( $lang, array( 'pl', 'de', 'en' ), true ) ? $lang : 'en';
}

function copy_for( $lang ) {
    static $cache = array();
    if ( ! isset( $cache[ $lang ] ) ) {
        $cache[ $lang ] = json_decode( file_get_contents( __DIR__ . '/languages/' . $lang . '.json' ), true, 512, JSON_THROW_ON_ERROR );
    }
    return $cache[ $lang ];
}

function page_id( $key ) {
    $ids = get_posts( array(
        'post_type' => 'page', 'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ),
        'meta_key' => PREFIX . '_page', 'meta_value' => $key, 'fields' => 'ids', 'numberposts' => 1,
    ) );
    return (int) ( $ids[0] ?? 0 );
}

function install_demo( $lang, $make_home = false ) {
    if ( ! class_exists( '\WC_Product_Simple' ) ) {
        return new \WP_Error( 'woocommerce', 'Activate WooCommerce first.' );
    }
    if ( ! in_array( $lang, array( 'pl', 'de', 'en' ), true ) ) {
        return new \WP_Error( 'language', 'Choose PL, DE or EN.' );
    }
    global $wpdb;
    // A connection-scoped mutex is released automatically if PHP exits during setup.
    $lock = 'cstore_' . md5( $wpdb->prefix . PREFIX . DB_NAME );
    if ( '1' !== (string) $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 0)', $lock ) ) ) {
        return new \WP_Error( 'busy', 'Another installation is running. Please retry.' );
    }
    try {
        $copy = copy_for( $lang );
        foreach ( SECTIONS as $key ) {
            if ( page_id( $key ) ) {
                continue;
            }
            $id = wp_insert_post( array(
                'post_type' => 'page', 'post_status' => 'publish',
                'post_title' => $copy['pages'][ $key ],
                'post_content' => '[' . PREFIX . ' view="' . $key . '"]',
                'meta_input' => array( PREFIX . '_page' => $key ),
            ), true );
            if ( is_wp_error( $id ) ) {
                return $id;
            }
        }
        foreach ( $copy['products'] as $row ) {
            $sku = strtoupper( PREFIX ) . '-' . $row['sku'];
            $existing = wc_get_product_id_by_sku( $sku );
            if ( $existing ) {
                if ( '1' !== get_post_meta( $existing, PREFIX . '_demo', true ) ) {
                    return new \WP_Error( 'sku', $copy['collision'] . ' ' . $sku );
                }
                continue;
            }
            $product = new \WC_Product_Simple();
            $product->set_name( $row['name'] );
            $product->set_sku( $sku );
            $product->set_regular_price( $row['price'] );
            $product->set_short_description( $row['description'] );
            $product->set_status( 'publish' );
            $product->set_catalog_visibility( 'visible' );
            $product->update_meta_data( PREFIX . '_demo', '1' );
            $product->save();
        }
        update_option( PREFIX . '_language', $lang );
        if ( $make_home ) {
            update_option( 'page_on_front', page_id( 'home' ) );
            update_option( 'show_on_front', 'page' );
        }
        return true;
    } catch ( \Throwable $error ) {
        return new \WP_Error( 'import', $error->getMessage() );
    } finally {
        $wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );
    }
}

add_action( 'admin_menu', static function () {
    add_management_page( TITLE, TITLE, 'manage_options', PREFIX, __NAMESPACE__ . '\setup_page' );
} );

function setup_page() {
    $copy = copy_for( language() );
    $result = null;
    if ( isset( $_POST['community_import'] ) ) {
        check_admin_referer( PREFIX . '_import' );
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( esc_html( $copy['forbidden'] ) );
        }
        $result = install_demo( sanitize_key( wp_unslash( $_POST['community_language'] ?? '' ) ), ! empty( $_POST['community_home'] ) );
        $copy = copy_for( language() );
    }
    ?>
    <div class="wrap"><h1><?php echo esc_html( TITLE ); ?></h1>
    <p><?php echo esc_html( $copy['setup'] ); ?></p>
    <?php if ( null !== $result ) : ?>
        <div class="notice <?php echo is_wp_error( $result ) ? 'notice-error' : 'notice-success'; ?>"><p>
        <?php echo esc_html( is_wp_error( $result ) ? $result->get_error_message() : $copy['done'] ); ?></p></div>
    <?php endif; ?>
    <form method="post"><?php wp_nonce_field( PREFIX . '_import' ); ?>
    <p><label><?php echo esc_html( $copy['language'] ); ?>
    <select name="community_language"><?php foreach ( array( 'pl' => 'Polski', 'de' => 'Deutsch', 'en' => 'English' ) as $code => $name ) : ?>
    <option value="<?php echo esc_attr( $code ); ?>" <?php selected( language(), $code ); ?>><?php echo esc_html( $name ); ?></option>
    <?php endforeach; ?></select></label></p>
    <p><label><input type="checkbox" name="community_home" value="1"> <?php echo esc_html( $copy['makehome'] ); ?></label></p>
    <p><button class="button button-primary" name="community_import" value="1"><?php echo esc_html( $copy['install'] ); ?></button></p></form>
    <?php if ( page_id( 'home' ) ) : ?><p><a href="<?php echo esc_url( get_permalink( page_id( 'home' ) ) ); ?>"><?php echo esc_html( $copy['open'] ); ?></a></p><?php endif; ?>
    </div><?php
}

function page_link( $key ) {
    $id = page_id( $key );
    return $id ? get_permalink( $id ) : '';
}

require_once __DIR__ . '/views.php';
if ( ! function_exists( 'oca_steps_routes' ) ) {
    require_once __DIR__ . '/features/oca-checkout-steps/oca-checkout-steps.php';
}
