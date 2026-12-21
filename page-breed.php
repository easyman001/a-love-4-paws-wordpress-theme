<?php
/**
 * Template Name: Breed Page
 * Renders entirely from ACF fields — no classic editor content used.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

// ── HERO
$eyebrow      = get_field('l4p_breed_eyebrow')     ?: 'A Love 4 Paws';
$line1        = get_field('l4p_breed_hero_line1')  ?: get_the_title();
$line2        = get_field('l4p_breed_hero_line2')  ?: 'for Sale';
$intro        = get_field('l4p_breed_hero_intro');
$hero_img     = get_field('l4p_breed_hero_image');
$cta_url      = get_field('l4p_breed_hero_cta_url') ?: home_url( '/shop/' );
$trust        = get_field('l4p_breed_hero_trust')  ?: 'PKD tested · Vet-checked · Ships nationwide';

// ── STATS
$s1l = get_field('l4p_stat1_label') ?: 'Coat';        $s1v = get_field('l4p_stat1_value') ?: '—';
$s2l = get_field('l4p_stat2_label') ?: 'Grooming';    $s2v = get_field('l4p_stat2_value') ?: '—';
$s3l = get_field('l4p_stat3_label') ?: 'Temperament'; $s3v = get_field('l4p_stat3_value') ?: '—';
$s4l = get_field('l4p_stat4_label') ?: 'Ships';       $s4v = get_field('l4p_stat4_value') ?: 'US Nationwide';

// ── BREED INTRO
$intro_eyebrow = get_field('l4p_intro_eyebrow')    ?: 'The Breed';
$intro_heading = get_field('l4p_intro_heading');
$intro_content = get_field('l4p_intro_content');
$intro_quote   = get_field('l4p_intro_pull_quote');
$intro_image   = get_field('l4p_intro_image');

// ── TRAITS
$traits_eyebrow = get_field('l4p_traits_eyebrow') ?: 'Temperament';
$traits_heading = get_field('l4p_traits_heading');
$traits = [];
for ( $i = 1; $i <= 6; $i++ ) {
    $t = get_field("l4p_trait{$i}_title");
    if ( $t ) $traits[] = [ 'title' => $t, 'text' => get_field("l4p_trait{$i}_text") ];
}

// ── COMPARISON TABLE
$active_breed = get_field('l4p_compare_active') ?: 'exotic';
$cols = [
    'exotic'    => 'Exotic Shorthair',
    'himalayan' => 'Himalayan',
    'persian'   => 'Persian',
];
$table_rows = [
    'Coat Length'   => [ 'exotic' => 'Short, dense, plush',     'himalayan' => 'Long, silky',           'persian' => 'Long, silky' ],
    'Grooming'      => [ 'exotic' => 'Weekly brush',             'himalayan' => 'Daily brushing',        'persian' => 'Daily brushing' ],
    'Eye Colour'    => [ 'exotic' => 'Copper, blue, or green',   'himalayan' => 'Always blue',           'persian' => 'Copper, blue, or green' ],
    'Temperament'   => [ 'exotic' => 'Calm, playful, adaptable', 'himalayan' => 'Gentle, quiet, devoted','persian' => 'Calm, quiet, elegant' ],
    'Ideal Home'    => [ 'exotic' => 'Apartments, busy homes',   'himalayan' => 'Quiet households',      'persian' => 'Quiet households' ],
    'Coat Variety'  => [ 'exotic' => 'Wide range',               'himalayan' => 'Pointed only',          'persian' => 'Widest range' ],
];

// ── STANDARDS
$std_eyebrow = get_field('l4p_standards_eyebrow') ?: 'Our Standards';
$std_heading = get_field('l4p_standards_heading') ?: 'What Every Kitten Comes With';
$standards = [];
for ( $i = 1; $i <= 6; $i++ ) {
    $t = get_field("l4p_std{$i}_title");
    if ( $t ) $standards[] = [ 'title' => $t, 'text' => get_field("l4p_std{$i}_text") ];
}

// ── FAQ
$faqs = [];
for ( $i = 1; $i <= 6; $i++ ) {
    $q = get_field("l4p_faq{$i}_q");
    if ( $q ) $faqs[] = [ 'q' => $q, 'a' => get_field("l4p_faq{$i}_a") ];
}
?>

<?php get_header(); ?>

<main id="l4p-main" class="l4p-page-main" role="main">



<?php l4p_breadcrumb(); ?>


<!-- HERO -->
<section class="l4p-hero l4p-container" aria-labelledby="l4p-page-heading">

    <div class="l4p-hero-content">
        <div class="l4p-hero-meta"><span class="l4p-eyebrow"><?php echo esc_html($eyebrow); ?></span></div>

        <h1 class="l4p-display-heading" id="l4p-page-heading">
            <?php echo esc_html($line1); ?><br><em><?php echo esc_html($line2); ?></em>
        </h1>

        <?php if ($intro) : ?>
            <p class="l4p-body-text" style="max-width:48ch;font-size:1.05rem;line-height:1.7;"><?php echo esc_html($intro); ?></p>
        <?php endif; ?>

        <div class="l4p-hero-actions">
            <a href="<?php echo esc_url($cta_url); ?>" class="l4p-btn l4p-btn-primary" target="_blank" rel="noopener noreferrer">
                See Available Kittens <?php l4p_icon_arrow(); ?>
            </a>
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="l4p-btn l4p-btn-outline">Join the Waitlist</a>
        </div>

        <?php if ($trust) : ?>
            <div class="l4p-hero-trust"><?php l4p_icon_star(); ?><span><?php echo esc_html($trust); ?></span></div>
        <?php endif; ?>
    </div>

    <div class="l4p-hero-image" role="img" aria-label="<?php echo esc_attr($line1); ?> kitten">
        <?php if ($hero_img) : ?>
            <img src="<?php echo esc_url($hero_img['url']); ?>"
                 alt="<?php echo esc_attr($hero_img['alt'] ?: $line1 . ' kitten'); ?>"
                 width="<?php echo esc_attr($hero_img['width']); ?>"
                 height="<?php echo esc_attr($hero_img['height']); ?>"
                 loading="eager" fetchpriority="high">
        <?php else : ?>
            <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;background:var(--parchment);">
                <p style="font-family:var(--font-display);color:var(--muted);text-align:center;padding:1rem;font-size:0.9rem;">Upload hero image<br><span style="font-size:0.75rem;">ACF → Hero tab → Hero Image</span></p>
            </div>
        <?php endif; ?>
    </div>

</section>


<!-- STATS BAR -->
<div class="l4p-stats-bar" aria-label="Breed at a glance">
    <div class="l4p-container">
        <dl class="l4p-stats-inner">
            <?php foreach ( [ [$s1l,$s1v], [$s2l,$s2v], [$s3l,$s3v], [$s4l,$s4v] ] as $stat ) : ?>
                <div class="l4p-stat-item">
                    <dt class="l4p-stat-label"><?php echo esc_html($stat[0]); ?></dt>
                    <dd class="l4p-stat-value"><?php echo esc_html($stat[1]); ?></dd>
                </div>
            <?php endforeach; ?>
        </dl>
    </div>
</div>



<?php
// ── AVAILABLE KITTENS GRID — filtered by this breed ──────────
$breed_meta_map = [
    'exotic'             => 'exotic-shorthair',
    'himalayan'          => 'himalayan',
    'persian'            => 'persian',
    'himalayan-munchkin' => 'himalayan-munchkin',
];
$breed_meta_slug = $breed_meta_map[ $active_breed ] ?? '';
$breed_label     = $cols[ $active_breed ] ?? '';

if ( $breed_meta_slug && class_exists( 'WooCommerce' ) ) :

    // Use WP_Query directly — wc_get_products() silently ignores
    // custom meta_query filters, causing wrong breed to show
    $listings_query = new WP_Query( [
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => 6,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'meta_query'     => [
            'relation' => 'AND',
            [
                'key'     => 'l4p_breed',
                'value'   => $breed_meta_slug,
                'compare' => '=',
            ],
            [
                'key'     => 'l4p_status',
                'value'   => [ 'available', 'reserved' ],
                'compare' => 'IN',
            ],
        ],
    ] );

    if ( $listings_query->have_posts() ) : ?>

        <section class="l4p-section-alt" aria-labelledby="l4p-listings-heading">
            <div class="l4p-container">
                <div class="l4p-section-header">
                    <p class="l4p-eyebrow">Available Now</p>
                    <h2 class="l4p-section-heading" id="l4p-listings-heading">
                        <?php echo esc_html( $breed_label ); ?> Kittens Ready for Their Forever Home
                    </h2>
                    <div class="l4p-section-divider" aria-hidden="true"></div>
                </div>
                <div class="l4p-kitten-grid" role="list">
                    <?php while ( $listings_query->have_posts() ) : $listings_query->the_post();
                        global $product;
                        $product = wc_get_product( get_the_ID() );
                        if ( ! $product ) continue;
                    ?>
                        <div role="listitem">
                            <?php get_template_part( 'template-parts/kitten-card' ); ?>
                        </div>
                    <?php endwhile; wp_reset_postdata(); ?>
                </div>
                <div style="margin-top:1.75rem;text-align:center;">
                    <a href="<?php echo esc_url( home_url( '/kittens-for-sale/?breed=' . urlencode( $breed_meta_slug ) ) ); ?>"
                       class="l4p-btn l4p-btn-outline">
                        View All <?php echo esc_html( $breed_label ); ?> Listings
                        <?php l4p_icon_arrow(); ?>
                    </a>
                </div>
            </div>
        </section>

    <?php else : ?>

        <section class="l4p-section-alt" aria-labelledby="l4p-waitlist-heading">
            <div class="l4p-container" style="text-align:center;padding-block:clamp(3rem,6vw,5rem);">
                <p class="l4p-eyebrow">Availability</p>
                <h2 class="l4p-section-heading" id="l4p-waitlist-heading" style="margin-top:0.5rem;">
                    No <?php echo esc_html( $breed_label ); ?> Kittens Available Right Now
                </h2>
                <p class="l4p-body-text" style="max-width:44ch;margin:0.75rem auto 0;">
                    We place kittens throughout the year. Join our waitlist and we'll contact you as soon as a new litter is ready.
                </p>
                <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"
                   class="l4p-btn l4p-btn-primary" style="margin-top:1.5rem;">
                    Join the Waitlist <?php l4p_icon_arrow(); ?>
                </a>
            </div>
        </section>

    <?php endif; ?>

<?php endif; ?>


<!-- BREED INTRO -->
<?php if ($intro_heading || $intro_content) : ?>
<section class="l4p-section" aria-labelledby="l4p-intro-heading">
    <div class="l4p-container">
        <div class="l4p-two-col">

            <div class="l4p-content-block" style="display:flex;flex-direction:column;gap:1.5rem;">
                <div class="l4p-section-header">
                    <p class="l4p-eyebrow"><?php echo esc_html($intro_eyebrow); ?></p>
                    <?php if ($intro_heading) : ?>
                        <h2 class="l4p-section-heading" id="l4p-intro-heading"><?php echo esc_html($intro_heading); ?></h2>
                    <?php endif; ?>
                    <div class="l4p-section-divider" aria-hidden="true"></div>
                </div>

                <?php if ($intro_content) : ?>
                    <div class="l4p-prose"><?php echo wp_kses_post($intro_content); ?></div>
                <?php endif; ?>

                <?php if ($intro_quote) : ?>
                    <div class="l4p-pull-quote"><p><?php echo esc_html($intro_quote); ?></p></div>
                <?php endif; ?>

                <a href="<?php echo esc_url($cta_url); ?>" class="l4p-btn l4p-btn-outline" style="align-self:flex-start;" target="_blank" rel="noopener noreferrer">
                    Browse Available Kittens <?php l4p_icon_arrow(); ?>
                </a>
            </div>

            <?php if ($intro_image) : ?>
                <div class="l4p-image ratio-3-4 decorated" role="img" aria-label="<?php echo esc_attr($line1); ?> portrait">
                    <img src="<?php echo esc_url($intro_image['url']); ?>"
                         alt="<?php echo esc_attr($intro_image['alt'] ?: $line1); ?>"
                         width="<?php echo esc_attr($intro_image['width']); ?>"
                         height="<?php echo esc_attr($intro_image['height']); ?>"
                         loading="lazy">
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>
<?php endif; ?>


<!-- TRAITS GRID -->
<?php if ($traits) : ?>
<section class="l4p-section" style="padding-top:0;" aria-labelledby="l4p-traits-heading">
    <div class="l4p-container">
        <div class="l4p-section-header">
            <p class="l4p-eyebrow"><?php echo esc_html($traits_eyebrow); ?></p>
            <?php if ($traits_heading) : ?>
                <h2 class="l4p-section-heading" id="l4p-traits-heading"><?php echo esc_html($traits_heading); ?></h2>
            <?php endif; ?>
            <div class="l4p-section-divider" aria-hidden="true"></div>
        </div>

        <div class="l4p-traits-grid" role="list">
            <?php foreach ($traits as $trait) : ?>
                <article class="l4p-trait-card" role="listitem">
                    <div class="l4p-trait-icon" aria-hidden="true">
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="8" cy="8" r="5"/><path d="M8 5v3l2 1.5"/></svg>
                    </div>
                    <h3 class="l4p-subsection-heading"><?php echo esc_html($trait['title']); ?></h3>
                    <p class="l4p-body-text" style="font-size:0.88rem;"><?php echo esc_html($trait['text']); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>


<!-- COMPARISON TABLE -->
<section class="l4p-section-alt" aria-labelledby="l4p-compare-heading">
    <div class="l4p-container">
        <div class="l4p-section-header">
            <p class="l4p-eyebrow">Compare Breeds</p>
            <h2 class="l4p-section-heading" id="l4p-compare-heading">How <?php echo esc_html($cols[$active_breed]); ?> Compares</h2>
            <div class="l4p-section-divider" aria-hidden="true"></div>
        </div>

        <div class="l4p-table-wrap" role="region" aria-label="Breed comparison" tabindex="0">
            <table class="l4p-table">
                <thead>
                    <tr>
                        <th scope="col"></th>
                        <?php foreach ($cols as $key => $label) : ?>
                            <th scope="col" class="<?php echo $key === $active_breed ? 'is-active' : ''; ?>">
                                <?php echo esc_html($label); ?>
                            </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($table_rows as $row_label => $values) : ?>
                        <tr>
                            <td><?php echo esc_html($row_label); ?></td>
                            <?php foreach ($cols as $key => $label) : ?>
                                <td class="<?php echo $key === $active_breed ? 'is-active' : ''; ?>">
                                    <?php echo esc_html($values[$key]); ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <p style="margin-top:1.25rem;font-size:0.82rem;color:var(--muted);">
            Not sure which breed fits your lifestyle?
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" style="color:var(--accent);border-bottom:1px solid var(--accent-lt);">Get in touch</a> — we're happy to help you decide.
        </p>
    </div>
</section>


<!-- STANDARDS GRID -->
<?php if ($standards) : ?>
<section class="l4p-section" aria-labelledby="l4p-standards-heading">
    <div class="l4p-container">
        <div class="l4p-section-header">
            <p class="l4p-eyebrow"><?php echo esc_html($std_eyebrow); ?></p>
            <h2 class="l4p-section-heading" id="l4p-standards-heading"><?php echo esc_html($std_heading); ?></h2>
            <div class="l4p-section-divider" aria-hidden="true"></div>
        </div>

        <div class="l4p-standards-grid" role="list">
            <?php foreach ($standards as $item) : ?>
                <div class="l4p-standard-item" role="listitem">
                    <div class="l4p-standard-check" aria-hidden="true"><?php l4p_icon_check(); ?></div>
                    <div class="l4p-standard-text">
                        <strong><?php echo esc_html($item['title']); ?></strong>
                        <span><?php echo esc_html($item['text']); ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>


<!-- ============================================================
     BLOCK EDITOR CONTENT
     All section content — traits, prose, comparison table,
     standards grid, FAQ — is built here in Gutenberg.
     Our child CSS styles all block output automatically.
     ============================================================ -->
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

    <div class="l4p-entry-content l4p-container">
        <?php the_content(); ?>
    </div>

<?php endwhile; endif; ?>


<!-- FAQ -->
<?php if ($faqs) : ?>
<section class="l4p-section-alt" aria-labelledby="l4p-faq-heading">
    <div class="l4p-container">
        <div class="l4p-two-col" style="gap:clamp(2rem,6vw,5rem);align-items:start;">

            <div>
                <div class="l4p-section-header">
                    <p class="l4p-eyebrow">FAQ</p>
                    <h2 class="l4p-section-heading" id="l4p-faq-heading">Questions We Hear Often</h2>
                    <div class="l4p-section-divider" aria-hidden="true"></div>
                </div>
                <p class="l4p-body-text" style="margin-top:1rem;max-width:34ch;">
                    More questions? <a href="<?php echo esc_url(home_url('/contact/')); ?>" style="color:var(--accent);border-bottom:1px solid var(--accent-lt);">Get in touch</a>.
                </p>
            </div>

            <div class="l4p-faq" role="list">
                <?php foreach ($faqs as $i => $faq) : ?>
                    <?php l4p_faq_item($i + 1, $faq['q'], $faq['a']); ?>
                <?php endforeach; ?>
            </div>

        </div>
    </div>
</section>
<?php endif; ?>







<?php l4p_cta_section('l4p_cta'); ?>


</main>


<?php get_footer(); ?>