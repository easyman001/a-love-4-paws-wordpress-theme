<?php
/**
 * woocommerce/single-product.php
 * Single kitten listing page — replaces WC default.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

get_header();

while ( have_posts() ) : the_post();
    global $product;
    if ( ! $product instanceof WC_Product ) $product = wc_get_product( get_the_ID() );
    if ( ! $product ) continue;

    $product_id   = $product->get_id();
    $name         = $product->get_name();
    $description  = $product->get_description();
    $short_desc   = $product->get_short_description();
    $price        = floatval( $product->get_regular_price() );
    $price_html   = $product->get_price_html();

    $breed_slug   = get_post_meta( $product_id, 'l4p_breed', true );
    $gender       = get_post_meta( $product_id, 'l4p_gender', true );
    $coat_colour  = get_post_meta( $product_id, 'l4p_coat_colour', true );
    $age_weeks    = intval( get_post_meta( $product_id, 'l4p_age_weeks', true ) );
    $status       = get_post_meta( $product_id, 'l4p_status', true ) ?: 'available';
    $deposit_pct  = intval( get_post_meta( $product_id, 'l4p_deposit_pct', true ) ?: 35 );

    $breed_name   = ucwords( str_replace( '-', ' ', $breed_slug ) );
    $breed_url    = home_url( '/' . $breed_slug . '-kittens-for-sale/' );
    $age_text     = $age_weeks ? ( $age_weeks < 16 ? "{$age_weeks} weeks" : round( $age_weeks / 4.3 ) . ' months' ) : '';
    $deposit_amt  = $price ? '$' . number_format( $price * ( $deposit_pct / 100 ), 2 ) : '';
    $balance_amt  = $price ? '$' . number_format( $price * ( 1 - $deposit_pct / 100 ), 2 ) : '';
    $is_available = $status === 'available';

    // Gallery images
    $gallery_ids  = $product->get_gallery_image_ids();
    $main_img_id  = $product->get_image_id();
    $all_imgs     = $main_img_id ? array_merge( [ $main_img_id ], $gallery_ids ) : $gallery_ids;
?>

<main id="l4p-main" class="l4p-page-main" role="main">

    <!-- BREADCRUMB -->
    <?php if ( function_exists( 'yoast_breadcrumb' ) ) : ?>
        <nav aria-label="Breadcrumb" class="l4p-breadcrumb">
            <div class="l4p-container">
                <?php yoast_breadcrumb( '<div class="yoast-breadcrumb">', '</div>' ); ?>
            </div>
        </nav>
    <?php endif; ?>

    <!-- PRODUCT MAIN -->
    <section class="l4p-single-product l4p-section" aria-label="<?php echo esc_attr( $name ); ?>">
        <div class="l4p-container">
            <div class="l4p-sp-grid">

                <!-- GALLERY -->
                <div class="l4p-sp-gallery" aria-label="<?php echo esc_attr( $name ); ?> photos">

                    <?php if ( $all_imgs ) : ?>
                        <!-- Main image — LCP, eager loaded -->
                        <div class="l4p-sp-main-image" id="l4p-gallery-main">
                            <?php
                            echo wp_get_attachment_image( $all_imgs[0], 'l4p-kitten-single', false, [
                                'id'       => 'l4p-gallery-main-img',
                                'loading'  => 'eager',
                                'fetchpriority' => 'high',
                                'decoding' => 'sync',
                                'class'    => 'l4p-sp-main-img',
                                'alt'      => esc_attr( $name . ( $coat_colour ? ', ' . $coat_colour : '' ) ),
                            ] );
                            ?>
                            <span class="l4p-sp-status l4p-kc-status--<?php echo esc_attr( $status ); ?>">
                                <?php echo esc_html( ucfirst( $status ) ); ?>
                            </span>
                        </div>

                        <!-- Thumbnails — lazy loaded -->
                        <?php if ( count( $all_imgs ) > 1 ) : ?>
                            <div class="l4p-sp-thumbs" role="list" aria-label="Photo thumbnails">
                                <?php foreach ( $all_imgs as $i => $img_id ) : ?>
                                    <button class="l4p-sp-thumb<?php echo $i === 0 ? ' is-active' : ''; ?>"
                                            data-full="<?php echo esc_url( wp_get_attachment_image_url( $img_id, 'l4p-kitten-single' ) ); ?>"
                                            data-alt="<?php echo esc_attr( $name . ' photo ' . ( $i + 1 ) ); ?>"
                                            aria-label="<?php echo esc_attr( 'View photo ' . ( $i + 1 ) ); ?>"
                                            role="listitem">
                                        <?php echo wp_get_attachment_image( $img_id, 'thumbnail', false, [
                                            'loading'  => 'lazy',
                                            'decoding' => 'async',
                                            'class'    => 'l4p-sp-thumb-img',
                                        ] ); ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                    <?php else : ?>
                        <div class="l4p-sp-no-image" aria-hidden="true">
                            <span>No photo yet</span>
                        </div>
                    <?php endif; ?>

                </div>

                <!-- DETAILS SIDEBAR -->
                <div class="l4p-sp-details">

                    <?php if ( $breed_name ) : ?>
                        <a href="<?php echo esc_url( $breed_url ); ?>" class="l4p-sp-breed-link">
                            <?php echo esc_html( $breed_name ); ?>
                        </a>
                    <?php endif; ?>

                    <h1 class="l4p-sp-name"><?php echo esc_html( $name ); ?></h1>

                    <!-- Meta pills -->
                    <div class="l4p-sp-meta">
                        <?php if ( $coat_colour ) : ?>
                            <span class="l4p-kc-tag"><?php echo esc_html( $coat_colour ); ?></span>
                        <?php endif; ?>
                        <?php if ( $gender ) : ?>
                            <span class="l4p-kc-tag"><?php echo esc_html( ucfirst( $gender ) ); ?></span>
                        <?php endif; ?>
                        <?php if ( $age_text ) : ?>
                            <span class="l4p-kc-tag"><?php echo esc_html( $age_text ); ?></span>
                        <?php endif; ?>
                    </div>

                    <?php if ( $short_desc ) : ?>
                        <div class="l4p-sp-short-desc l4p-prose">
                            <?php echo wp_kses_post( $short_desc ); ?>
                        </div>
                    <?php endif; ?>

                    <!-- Price + payment options -->
                    <?php if ( $price && $is_available ) : ?>
                        <div class="l4p-sp-pricing">

                            <div class="l4p-sp-price-full">
                                <span class="l4p-sp-price-label">Adoption fee</span>
                                <span class="l4p-sp-price-amount"><?php echo $price_html; ?></span>
                            </div>

                            <?php if ( $deposit_amt ) : ?>
                                <div class="l4p-sp-price-deposit">
                                    <span class="l4p-sp-price-label">Reservation deposit</span>
                                    <span class="l4p-sp-price-amount l4p-sp-price-amount--deposit">
                                        <?php echo esc_html( $deposit_amt ); ?>
                                        <small>(<?php echo esc_html( $deposit_pct ); ?>% — balance <?php echo esc_html( $balance_amt ); ?> on collection)</small>
                                    </span>
                                </div>
                            <?php endif; ?>

                        </div>
                    <?php endif; ?>

                    <!-- Add to cart / enquire form -->
                    <?php if ( $is_available ) : ?>

                        <form class="l4p-sp-form" method="post" action="<?php echo esc_url( wc_get_cart_url() ); ?>">
                            <?php wp_nonce_field( 'l4p_add_to_cart_' . $product_id, 'l4p_cart_nonce' ); ?>
                            <input type="hidden" name="add-to-cart" value="<?php echo esc_attr( $product_id ); ?>">
                            <input type="hidden" name="quantity" value="1">

                            <!-- Payment type selector -->
                            <?php if ( $deposit_amt ) : ?>
                                <div class="l4p-sp-payment-choice" role="group" aria-label="Choose payment type">
                                    <label class="l4p-sp-payment-option is-selected">
                                        <input type="radio" name="l4p_payment_type" value="deposit" checked>
                                        <div class="l4p-sp-payment-option-inner">
                                            <span class="l4p-sp-payment-option-title">Pay Deposit</span>
                                            <span class="l4p-sp-payment-option-amount"><?php echo esc_html( $deposit_amt ); ?></span>
                                            <span class="l4p-sp-payment-option-note">Reserve this kitten now</span>
                                        </div>
                                    </label>
                                    <label class="l4p-sp-payment-option">
                                        <input type="radio" name="l4p_payment_type" value="full">
                                        <div class="l4p-sp-payment-option-inner">
                                            <span class="l4p-sp-payment-option-title">Pay in Full</span>
                                            <span class="l4p-sp-payment-option-amount"><?php echo $price_html; ?></span>
                                            <span class="l4p-sp-payment-option-note">Complete adoption fee</span>
                                        </div>
                                    </label>
                                </div>
                            <?php else : ?>
                                <input type="hidden" name="l4p_payment_type" value="full">
                            <?php endif; ?>

                            <button type="submit" class="l4p-btn l4p-btn-primary l4p-sp-submit">
                                Reserve <?php echo esc_html( $name ); ?>
                                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4"/></svg>
                            </button>

                            <a href="<?php echo esc_url( add_query_arg( 'kitten', urlencode( $name ), home_url( '/contact/' ) ) ); ?>"
                               class="l4p-sp-enquire-link">
                                Have a question? Get in touch first →
                            </a>

                        </form>

                    <?php else : ?>

                        <div class="l4p-sp-unavailable">
                            <p class="l4p-sp-unavailable-msg">
                                <?php echo $status === 'reserved'
                                    ? esc_html__( 'This kitten is currently reserved. Join our waitlist to be notified when a similar kitten becomes available.', 'alove4paws-child' )
                                    : esc_html__( 'This kitten has been adopted into their forever home.', 'alove4paws-child' );
                                ?>
                            </p>
                            <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"
                               class="l4p-btn l4p-btn-outline" style="margin-top:1rem;">
                                Join the Waitlist
                                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4"/></svg>
                            </a>
                        </div>

                    <?php endif; ?>

                    <!-- Trust signals -->
                    <div class="l4p-sp-trust">
                        <?php
                        $trust_items = [
                            'PKD & HCM tested parents',
                            'Full vet examination',
                            'Vaccinated & microchipped',
                            'Ships nationwide',
                        ];
                        foreach ( $trust_items as $item ) :
                        ?>
                            <div class="l4p-sp-trust-item">
                                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path d="M3 8l3.5 3.5L13 4"/>
                                </svg>
                                <span><?php echo esc_html( $item ); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                </div><!-- .l4p-sp-details -->

            </div><!-- .l4p-sp-grid -->
        </div>
    </section>

    <!-- FULL DESCRIPTION -->
    <?php if ( $description ) : ?>
        <section class="l4p-section-alt" aria-label="About <?php echo esc_attr( $name ); ?>">
            <div class="l4p-container">
                <div class="l4p-sp-description l4p-prose" style="max-width:72ch;">
                    <h2 class="l4p-section-heading" style="margin-bottom:1.25rem;">
                        About <?php echo esc_html( $name ); ?>
                    </h2>
                    <?php echo wp_kses_post( $description ); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- RELATED KITTENS -->
    <?php
    $related = wc_get_products( [
        'status'     => 'publish',
        'limit'      => 3,
        'exclude'    => [ $product_id ],
        'meta_query' => [ [
            'key'     => 'l4p_status',
            'value'   => 'available',
            'compare' => '=',
        ] ],
    ] );
    if ( $related ) :
    ?>
        <section class="l4p-section" aria-label="Other available kittens">
            <div class="l4p-container">
                <div class="l4p-section-header">
                    <p class="l4p-eyebrow">Also Available</p>
                    <h2 class="l4p-section-heading">Other Kittens Looking for a Home</h2>
                    <div class="l4p-section-divider" aria-hidden="true"></div>
                </div>
                <div class="l4p-kitten-grid" role="list">
                    <?php foreach ( $related as $related_product ) :
                        global $product;
                        $product = $related_product;
                        setup_postdata( $product->get_id() );
                    ?>
                        <div role="listitem">
                            <?php get_template_part( 'template-parts/kitten-card' ); ?>
                        </div>
                    <?php endforeach; wp_reset_postdata(); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

</main>

<?php endwhile; ?>
<?php get_footer(); ?>