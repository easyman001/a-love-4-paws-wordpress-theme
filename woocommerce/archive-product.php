<?php
/**
 * woocommerce/archive-product.php
 * Kitten listings archive — replaces WC default.
 * Handles /kittens-for-sale/ and breed-filtered views.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

get_header();

// Breed filter from query var or taxonomy
$breed_filter = isset( $_GET['breed'] ) ? sanitize_key( $_GET['breed'] ) : '';
$breed_labels = [
    'exotic-shorthair'   => 'Exotic Shorthair',
    'himalayan'          => 'Himalayan',
    'persian'            => 'Persian',
    'himalayan-munchkin' => 'Himalayan Munchkin',
];
?>

<main id="l4p-main" class="l4p-page-main" role="main">

    <!-- PAGE HERO -->
    <div class="l4p-page-hero">
        <div class="l4p-container">
            <div class="l4p-page-hero-inner">
                <?php if ( function_exists( 'yoast_breadcrumb' ) ) : ?>
                    <nav aria-label="Breadcrumb" class="l4p-page-breadcrumb">
                        <?php yoast_breadcrumb( '<div class="yoast-breadcrumb">', '</div>' ); ?>
                    </nav>
                <?php endif; ?>
                <h1 class="l4p-page-title">
                    <?php
                    if ( $breed_filter && isset( $breed_labels[ $breed_filter ] ) ) {
                        echo esc_html( $breed_labels[ $breed_filter ] ) . ' <em>Kittens for Sale</em>';
                    } else {
                        echo 'Kittens <em>for Sale</em>';
                    }
                    ?>
                </h1>
                <p class="l4p-body-text" style="max-width:52ch;margin-top:0.5rem;">
                    Health-tested, home-raised kittens placed with families across the United States.
                    All kittens are PKD-tested, vet-checked, and fully vaccinated before leaving our care.
                </p>
            </div>
        </div>
    </div>

    <!-- FILTER BAR -->
    <div class="l4p-listings-filter-bar">
        <div class="l4p-container">
            <div class="l4p-filter-inner">

                <div class="l4p-filter-breeds" role="list" aria-label="Filter by breed">
                    <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"
                       class="l4p-filter-pill<?php echo ! $breed_filter ? ' is-active' : ''; ?>"
                       role="listitem">All Breeds</a>
                    <?php foreach ( $breed_labels as $slug => $label ) : ?>
                        <a href="<?php echo esc_url( add_query_arg( 'breed', $slug, wc_get_page_permalink( 'shop' ) ) ); ?>"
                           class="l4p-filter-pill<?php echo $breed_filter === $slug ? ' is-active' : ''; ?>"
                           role="listitem"><?php echo esc_html( $label ); ?></a>
                    <?php endforeach; ?>
                </div>

                <div class="l4p-filter-status" role="list" aria-label="Filter by availability">
                    <?php
                    $status_filter = isset( $_GET['status'] ) ? sanitize_key( $_GET['status'] ) : '';
                    $statuses = [ '' => 'All', 'available' => 'Available', 'reserved' => 'Reserved', 'adopted' => 'Adopted' ];
                    foreach ( $statuses as $val => $label ) :
                        $url = $val ? add_query_arg( 'status', $val, remove_query_arg( 'status' ) ) : remove_query_arg( 'status' );
                    ?>
                        <a href="<?php echo esc_url( $url ); ?>"
                           class="l4p-filter-pill l4p-filter-pill--sm<?php echo $status_filter === $val ? ' is-active' : ''; ?>"
                           role="listitem"><?php echo esc_html( $label ); ?></a>
                    <?php endforeach; ?>
                </div>

            </div>
        </div>
    </div>

    <!-- LISTINGS GRID -->
    <section class="l4p-section" aria-label="Available kittens">
        <div class="l4p-container">

            <?php
            // Build query — apply breed + status filters
            $meta_query = [ 'relation' => 'AND' ];

            if ( $breed_filter ) {
                $meta_query[] = [
                    'key'     => 'l4p_breed',
                    'value'   => $breed_filter,
                    'compare' => '=',
                ];
            }

            if ( $status_filter ) {
                $meta_query[] = [
                    'key'     => 'l4p_status',
                    'value'   => $status_filter,
                    'compare' => '=',
                ];
            }

            $paged = get_query_var( 'paged' ) ?: 1;

            $args = [
                'post_type'      => 'product',
                'post_status'    => 'publish',
                'posts_per_page' => 12,
                'paged'          => $paged,
                'meta_query'     => $meta_query,
                'orderby'        => 'meta_value',
                'meta_key'       => 'l4p_status',
                // available first, then reserved, then adopted
                'order'          => 'ASC',
            ];

            $loop = new WP_Query( $args );
            ?>

            <?php if ( $loop->have_posts() ) : ?>

                <div class="l4p-kitten-grid" role="list"
                     aria-label="<?php echo esc_attr( $loop->found_posts . ' kittens' ); ?>">
                    <?php while ( $loop->have_posts() ) : $loop->the_post(); ?>
                        <div role="listitem">
                            <?php
                            global $product;
                            $product = wc_get_product( get_the_ID() );
                            get_template_part( 'template-parts/kitten-card' );
                            ?>
                        </div>
                    <?php endwhile; ?>
                </div>

                <!-- PAGINATION -->
                <?php if ( $loop->max_num_pages > 1 ) : ?>
                    <nav class="l4p-pagination" aria-label="Listings pages">
                        <?php
                        echo paginate_links( [
                            'total'     => $loop->max_num_pages,
                            'current'   => $paged,
                            'prev_text' => '&larr; Previous',
                            'next_text' => 'Next &rarr;',
                            'type'      => 'list',
                        ] );
                        ?>
                    </nav>
                <?php endif; ?>

            <?php else : ?>

                <div class="l4p-listings-empty">
                    <p class="l4p-section-heading" style="font-size:var(--h3-size);">
                        No kittens available right now
                    </p>
                    <p class="l4p-body-text" style="margin-top:0.75rem;max-width:44ch;">
                        We place kittens throughout the year. Join our waitlist and we'll be in touch when a new litter is ready.
                    </p>
                    <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"
                       class="l4p-btn l4p-btn-primary" style="margin-top:1.5rem;">
                        Join the Waitlist
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4"/></svg>
                    </a>
                </div>

            <?php endif; wp_reset_postdata(); ?>

        </div>
        
        <!-- SEO CONTENT SECTION -->
<section class="l4p-section-alt" aria-label="About our kittens">
    <div class="l4p-container">
        <div class="l4p-two-col" style="gap:clamp(2rem,5vw,4rem);align-items:start;">

            <div>
                <div class="l4p-section-header">
                    <p class="l4p-eyebrow">Home-Raised. Health-Tested.</p>
                    <h2 class="l4p-section-heading">Kittens From a Breeder You Can Trust</h2>
                    <div class="l4p-section-divider" aria-hidden="true"></div>
                </div>
                <div class="l4p-prose">
                    <p>Every kitten listed here was born and raised in our home — not a cage, not a commercial facility. From the day they open their eyes, they are handled daily, socialised around normal household life, and given individual attention throughout their development.</p>
                    <p>All our breeding cats are DNA-tested for Polycystic Kidney Disease (PKD1) and screened for hypertrophic cardiomyopathy (HCM). Every kitten receives a full veterinary examination, age-appropriate vaccinations, and microchipping before leaving our care. Full documentation accompanies every placement.</p>
                    <p>We place kittens with families across the United States. Whether you're in California, Texas, New York, or anywhere between, we arrange safe, stress-minimised transport and guide you through every step of the process.</p>
                </div>
            </div>

            <div style="display:flex;flex-direction:column;gap:1rem;">
                <div class="l4p-section-header" style="margin-bottom:0;">
                    <p class="l4p-eyebrow">Our Breeds</p>
                    <h2 class="l4p-section-heading" style="font-size:var(--h3-size);">Find the Right Match</h2>
                    <div class="l4p-section-divider" aria-hidden="true"></div>
                </div>
                <?php
                $breed_links = [
                    'himalayan-kittens-for-sale'       => [ 'Himalayan Kittens',       'Long silky coat, always-blue eyes. Best for calm, attentive households.' ],
                    'exotic-shorthair-kittens-for-sale'=> [ 'Exotic Shorthair Kittens', 'Persian temperament, low-maintenance coat. Great for apartments.' ],
                    'persian-kittens-for-sale'          => [ 'Persian Kittens',          'The widest coat variety of any breed. Serene, self-possessed, elegant.' ],
                ];
                foreach ( $breed_links as $slug => $data ) : ?>
                    <a href="<?php echo esc_url( home_url( '/' . $slug . '/' ) ); ?>"
                       style="display:flex;flex-direction:column;gap:0.2rem;padding:1rem;border:1px solid var(--border);text-decoration:none;transition:background 0.2s;"
                       onmouseover="this.style.background='var(--accent-bg)'"
                       onmouseout="this.style.background='transparent'">
                        <span style="font-family:var(--font-display);font-size:1.1rem;color:var(--charcoal);"><?php echo esc_html( $data[0] ); ?></span>
                        <span style="font-size:0.82rem;color:var(--muted);"><?php echo esc_html( $data[1] ); ?></span>
                    </a>
                <?php endforeach; ?>
            </div>

        </div>
    </div>
</section>
        
    </section>

</main>

<?php get_footer(); ?>