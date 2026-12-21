<?php
/**
 * template-parts/kitten-card.php
 *
 * Single kitten listing card.
 * Called from archive-product.php and any listing shortcode/loop.
 * Relies on the global $product being set by the WC loop.
 *
 * @var WC_Product $product
 */

if ( ! defined( 'ABSPATH' ) ) exit;

global $product;
if ( ! $product instanceof WC_Product ) {
    $product = wc_get_product( get_the_ID() );
}
if ( ! $product ) return;

$product_id  = $product->get_id();
$name        = $product->get_name();
$permalink   = get_permalink( $product_id );
$price_html  = $product->get_price_html();

// Kitten meta
$breed_slug  = get_post_meta( $product_id, 'l4p_breed', true );
$gender      = get_post_meta( $product_id, 'l4p_gender', true );
$coat_colour = get_post_meta( $product_id, 'l4p_coat_colour', true );
$age_weeks   = intval( get_post_meta( $product_id, 'l4p_age_weeks', true ) );
$status      = get_post_meta( $product_id, 'l4p_status', true ) ?: 'available';

// Derived
$breed_name  = ucwords( str_replace( '-', ' ', $breed_slug ) );
$age_text    = $age_weeks ? ( $age_weeks < 16 ? "{$age_weeks} wks" : round( $age_weeks / 4.3 ) . ' mo' ) : '';
$gender_icon = $gender === 'female' ? '♀' : ( $gender === 'male' ? '♂' : '' );

// Image — explicit dimensions prevent CLS
$img_id   = $product->get_image_id();
$img_html = $img_id
    ? wp_get_attachment_image( $img_id, 'l4p-kitten-card', false, [
        'alt'     => esc_attr( $name . ( $coat_colour ? ' — ' . $coat_colour : '' ) ),
        'loading' => 'lazy',
        'decoding'=> 'async',
        'width'   => '600',
        'height'  => '450',
        'class'   => 'l4p-kc-img',
      ] )
    : '<div class="l4p-kc-img-placeholder" aria-hidden="true"></div>';
?>

<article class="l4p-kitten-card" itemscope itemtype="https://schema.org/Product">

    <a href="<?php echo esc_url( $permalink ); ?>" class="l4p-kc-image-link" tabindex="-1" aria-hidden="true">
        <div class="l4p-kc-image-wrap">
            <?php echo $img_html; // already escaped via wp_get_attachment_image ?>
            <span class="l4p-kc-status l4p-kc-status--<?php echo esc_attr( $status ); ?>" aria-label="<?php echo esc_attr( ucfirst( $status ) ); ?>">
                <?php echo esc_html( ucfirst( $status ) ); ?>
            </span>
        </div>
    </a>

    <div class="l4p-kc-body">

        <?php if ( $breed_name ) : ?>
            <p class="l4p-kc-breed" itemprop="category"><?php echo esc_html( $breed_name ); ?></p>
        <?php endif; ?>

        <h2 class="l4p-kc-name" itemprop="name">
            <a href="<?php echo esc_url( $permalink ); ?>"><?php echo esc_html( $name ); ?></a>
        </h2>

        <div class="l4p-kc-meta" aria-label="Kitten details">
            <?php if ( $coat_colour ) : ?>
                <span class="l4p-kc-tag" itemprop="color"><?php echo esc_html( $coat_colour ); ?></span>
            <?php endif; ?>
            <?php if ( $gender ) : ?>
                <span class="l4p-kc-tag" aria-label="<?php echo esc_attr( ucfirst( $gender ) ); ?>">
                    <?php echo esc_html( $gender_icon . ' ' . ucfirst( $gender ) ); ?>
                </span>
            <?php endif; ?>
            <?php if ( $age_text ) : ?>
                <span class="l4p-kc-tag"><?php echo esc_html( $age_text ); ?></span>
            <?php endif; ?>
        </div>

        <?php if ( $price_html ) : ?>
            <div class="l4p-kc-price" itemprop="offers" itemscope itemtype="https://schema.org/Offer">
                <meta itemprop="priceCurrency" content="<?php echo esc_attr( get_woocommerce_currency() ); ?>">
                <meta itemprop="availability" content="<?php echo $status === 'available' ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock'; ?>">
                <?php echo $price_html; // WC escaped output ?>
            </div>
        <?php endif; ?>

        <a href="<?php echo esc_url( $permalink ); ?>"
           class="l4p-kc-cta <?php echo $status !== 'available' ? 'l4p-kc-cta--unavailable' : ''; ?>"
           <?php echo $status !== 'available' ? 'aria-disabled="true"' : ''; ?>>
            <?php echo $status === 'available' ? esc_html__( 'Meet Me', 'alove4paws-child' ) : esc_html( ucfirst( $status ) ); ?>
            <?php if ( $status === 'available' ) : ?>
                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true" focusable="false">
                    <path d="M3 8h10M9 4l4 4-4 4"/>
                </svg>
            <?php endif; ?>
        </a>

    </div>

</article>