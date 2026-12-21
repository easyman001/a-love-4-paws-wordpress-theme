<?php
/**
 * Template Name: Home Page
 *
 * ACF-powered homepage template.
 * Set a static page using this template in Settings > Reading.
 *
 * EDITABLE via ACF (tabbed in the page editor):
 *   Hero · Stats Bar · Intro · Breed Cards · Why Us (traits) ·
 *   Process Steps · Testimonials · CTA
 *
 * HARDCODED (rarely changes):
 *   Standards grid · section labels · icons · layout structure
 */
if ( ! defined( 'ABSPATH' ) ) exit;

// ── HERO
$hero_eyebrow  = get_field('l4p_home_hero_eyebrow')  ?: 'A Love 4 Paws';
$hero_line1    = get_field('l4p_home_hero_line1')    ?: 'Kittens raised';
$hero_line2    = get_field('l4p_home_hero_line2')    ?: 'with love,';
$hero_line3    = get_field('l4p_home_hero_line3')    ?: 'placed with care.';
$hero_intro    = get_field('l4p_home_hero_intro');
$hero_image    = get_field('l4p_home_hero_image');
$hero_cta_url  = get_field('l4p_home_hero_cta_url') ?: home_url( '/shop/' );
$hero_trust    = get_field('l4p_home_hero_trust')    ?: 'PKD tested · Vet-checked · Ships nationwide';

// ── STATS BAR
$s1l = get_field('l4p_home_stat1_label') ?: 'Breeds';        $s1v = get_field('l4p_home_stat1_value') ?: '3';
$s2l = get_field('l4p_home_stat2_label') ?: 'PKD Tested';    $s2v = get_field('l4p_home_stat2_value') ?: '100%';
$s3l = get_field('l4p_home_stat3_label') ?: 'Families Placed'; $s3v = get_field('l4p_home_stat3_value') ?: '50+';
$s4l = get_field('l4p_home_stat4_label') ?: 'Shipping';      $s4v = get_field('l4p_home_stat4_value') ?: 'US-Wide';

// ── INTRO PANEL
$intro_heading = get_field('l4p_home_intro_heading') ?: 'Small-scale breeding done the right way';
$intro_text    = get_field('l4p_home_intro_text');

// ── BREED CARDS  (3 cards, each fully editable)
$breeds = [];
for ( $i = 1; $i <= 3; $i++ ) {
    $label = get_field("l4p_home_breed{$i}_label");
    if ( $label ) {
        $breeds[] = [
            'label' => $label,
            'title' => get_field("l4p_home_breed{$i}_title"),
            'desc'  => get_field("l4p_home_breed{$i}_desc"),
            'url' => get_field("l4p_home_breed{$i}_url") ?: home_url('/kittens-for-sale/'),
            'image' => get_field("l4p_home_breed{$i}_image"),
        ];
    }
}

// ── WHY US
$why_heading     = get_field('l4p_home_why_heading')     ?: 'Health, honesty, and a home-raised start';
$why_body        = get_field('l4p_home_why_body');
$why_quote       = get_field('l4p_home_why_quote')       ?: 'We want every kitten we place to be the best cat that family ever had.';
$why_image       = get_field('l4p_home_why_image');
$why_cta_label   = get_field('l4p_home_why_cta_label')  ?: 'Our Story';
$why_cta_url     = get_field('l4p_home_why_cta_url')    ?: home_url('/about/');

// Traits (why-us cards) — labels & text editable
$why_traits = [];
for ( $i = 1; $i <= 6; $i++ ) {
    $t = get_field("l4p_home_trait{$i}_title");
    if ( $t ) $why_traits[] = [ 'title' => $t, 'text' => get_field("l4p_home_trait{$i}_text") ];
}
// Hardcoded fallback traits so the section always renders
if ( empty($why_traits) ) {
    $why_traits = [
        [ 'title' => 'Home-raised',       'text' => 'Every litter is raised inside our home, surrounded by family life. Our kittens know children, sounds, and routines before they meet you.' ],
        [ 'title' => 'PKD tested',        'text' => 'All our breeding cats are tested negative for Polycystic Kidney Disease. Every kitten comes with documentation you can verify.' ],
        [ 'title' => 'No early placement','text' => 'We never let kittens go before 12 weeks. Full vaccination, vet-check, and parasite treatment are complete before they leave us.' ],
        [ 'title' => 'Lifetime support',  'text' => 'Questions don\'t stop when you take your kitten home. We remain available by phone and message for the life of your pet.' ],
        [ 'title' => 'Health guarantee',  'text' => 'Each kitten comes with a written health guarantee and all vaccination, deworming, and vet records included in the purchase.' ],
        [ 'title' => 'Nationwide shipping','text'=> 'We safely ship kittens across the US via USDA-approved nanny transport so distance is never a barrier to finding your perfect cat.' ],
    ];
}

// ── PROCESS STEPS
$steps = [];
for ( $i = 1; $i <= 4; $i++ ) {
    $t = get_field("l4p_home_step{$i}_title");
    if ( $t ) $steps[] = [ 'title' => $t, 'text' => get_field("l4p_home_step{$i}_text") ];
}
if ( empty($steps) ) {
    $steps = [
        [ 'title' => 'Browse & enquire',    'text' => 'Check our available kittens page or join the waitlist. Tell us a little about your home and lifestyle.' ],
        [ 'title' => 'We match you',        'text' => 'We match kittens to families based on temperament, not just availability. We want the right fit on both sides.' ],
        [ 'title' => 'Secure with a deposit','text'=> 'A deposit holds your kitten while they complete vaccinations and health checks. We send updates throughout.' ],
        [ 'title' => 'Welcome home',        'text' => 'At 12+ weeks your kitten travels safely to you with full health records, food sample, and a care guide.' ],
    ];
}
$process_image = get_field('l4p_home_process_image');

// ── TESTIMONIALS
$testimonials = [];
for ( $i = 1; $i <= 3; $i++ ) {
    $q = get_field("l4p_home_testi{$i}_quote");
    if ( $q ) $testimonials[] = [ 'quote' => $q, 'author' => get_field("l4p_home_testi{$i}_author") ];
}
if ( empty($testimonials) ) {
    $testimonials = [
        [ 'quote' => 'Our Exotic Shorthair arrived calm, socialised, and completely healthy. The whole experience was transparent and stress-free — we knew exactly what to expect at every step.', 'author' => 'Sarah M. — Austin, TX' ],
        [ 'quote' => 'I was nervous about shipping but they walked me through every detail and kept me updated the whole time. Our Himalayan settled in within a day — she\'s an absolute gem.', 'author' => 'James & Rita K. — Portland, OR' ],
        [ 'quote' => 'The level of care and honesty was unlike any breeder I\'d dealt with before. The paperwork was thorough, communication was immediate, and Biscuit is genuinely the sweetest cat.', 'author' => 'Monica T. — Chicago, IL' ],
    ];
}

// ── CTA BAND  (reuses the same l4p_cta_* fields pattern as other templates)
?>

<?php get_header(); ?>

<main id="l4p-main" tabindex="-1">

<!-- ══════════════════════════════════════════
     HERO
══════════════════════════════════════════ -->
<section class="l4p-home-hero" aria-labelledby="l4p-home-heading">

    <div class="l4p-home-hero-content">
        <div class="l4p-hero-meta">
            <span class="l4p-eyebrow"><?php echo esc_html($hero_eyebrow); ?></span>
        </div>

        <h1 class="l4p-display-heading" id="l4p-home-heading">
            <?php echo esc_html($hero_line1); ?><br>
            <em><?php echo esc_html($hero_line2); ?></em><br>
            <?php echo esc_html($hero_line3); ?>
        </h1>

        <?php if ( $hero_intro ) : ?>
            <p class="l4p-body-text" style="max-width:46ch;font-size:1.05rem;line-height:1.7;"><?php echo esc_html($hero_intro); ?></p>
        <?php endif; ?>

        <div class="l4p-hero-actions">
            <a href="<?php echo esc_url($hero_cta_url); ?>" class="l4p-btn l4p-btn-primary" target="_blank" rel="noopener noreferrer">
                See Available Kittens <?php l4p_icon_arrow(); ?>
            </a>
            
            <a href="<?php echo esc_url(home_url('/kittens-for-sale/')); ?>" class="l4p-btn l4p-btn-outline">View All Kittens</a>
        </div>

        <?php if ( $hero_trust ) : ?>
            <div class="l4p-hero-trust">
                <?php l4p_icon_star(); ?>
                <span><?php echo esc_html($hero_trust); ?></span>
            </div>
        <?php endif; ?>
    </div>

    <div class="l4p-home-hero-image" role="img" aria-label="<?php echo esc_attr($hero_line1 . ' ' . $hero_line2); ?>">
        <?php if ( $hero_image ) : ?>
            <img src="<?php echo esc_url($hero_image['url']); ?>"
                 alt="<?php echo esc_attr($hero_image['alt'] ?: 'A Love 4 Paws kitten'); ?>"
                 width="<?php echo esc_attr($hero_image['width']); ?>"
                 height="<?php echo esc_attr($hero_image['height']); ?>"
                 loading="eager" fetchpriority="high">
        <?php else : ?>
            <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;background:var(--l4p-parchment);">
                <p style="font-family:var(--l4p-font-display);color:var(--l4p-muted);text-align:center;padding:2rem;font-size:0.9rem;">
                    Upload hero image<br><span style="font-size:0.75rem;">ACF → Hero tab → Hero Image</span>
                </p>
            </div>
        <?php endif; ?>
    </div>

</section>


<!-- ══════════════════════════════════════════
     STATS BAR
══════════════════════════════════════════ -->
<div class="l4p-stats-bar" aria-label="At a glance">
    <div class="l4p-container">
        <dl class="l4p-stats-inner">
            <?php foreach ( [ [$s1l,$s1v], [$s2l,$s2v], [$s3l,$s3v], [$s4l,$s4v] ] as $stat ) : ?>
                <div class="l4p-stat-item">
                    <dd class="l4p-stat-value"><?php echo esc_html($stat[1]); ?></dd>
                    <dt class="l4p-stat-label"><?php echo esc_html($stat[0]); ?></dt>
                </div>
            <?php endforeach; ?>
        </dl>
    </div>
</div>


<!-- ══════════════════════════════════════════
     INTRO PANEL
══════════════════════════════════════════ -->
<section class="l4p-section" aria-labelledby="l4p-intro-heading">
    <div class="l4p-container">
        <div class="l4p-intro-panel">
            <p class="l4p-eyebrow">Our Breeding Programme</p>
            <h2 class="l4p-section-heading" id="l4p-intro-heading"><?php echo esc_html($intro_heading); ?></h2>
            <div class="l4p-section-divider"></div>
            <?php if ( $intro_text ) : ?>
                <p class="l4p-body-text" style="font-size:1rem;"><?php echo esc_html($intro_text); ?></p>
            <?php else : ?>
                <p class="l4p-body-text" style="font-size:1rem;">
                    At A Love 4 Paws we keep our litters intentionally small never more than we can give individual attention to.
                    Every kitten is raised underfoot in our home, handled daily from birth, weaned with care, and only placed once
                    they are fully ready. We do not cut corners on health testing, socialisation, or nutrition.
                </p>
            <?php endif; ?>
            <a href="<?php echo esc_url(home_url('/about/')); ?>" class="l4p-btn l4p-btn-outline" style="margin-top:0.5rem;">
                Meet the Breeders <?php l4p_icon_arrow(); ?>
            </a>
        </div>
    </div>
</section>


<!-- ══════════════════════════════════════════
     BREED CARDS
══════════════════════════════════════════ -->
<?php if ( $breeds ) : ?>
<section class="l4p-section-alt" aria-labelledby="l4p-breeds-heading">
    <div class="l4p-container">

        <div class="l4p-section-header">
            <p class="l4p-eyebrow">Our Breeds</p>
            <h2 class="l4p-section-heading" id="l4p-breeds-heading">Three breeds, one standard of care</h2>
            <div class="l4p-section-divider"></div>
        </div>

        <div class="l4p-card-grid" role="list">
            <?php foreach ( $breeds as $breed ) : ?>
                <article class="l4p-page-card" role="listitem">
                    <div class="l4p-page-card-image">
                        <?php if ( $breed['image'] ) : ?>
                            <img src="<?php echo esc_url($breed['image']['url']); ?>"
                                 alt="<?php echo esc_attr($breed['image']['alt'] ?: $breed['label']); ?>"
                                 width="<?php echo esc_attr($breed['image']['width']); ?>"
                                 height="<?php echo esc_attr($breed['image']['height']); ?>"
                                 loading="lazy">
                        <?php else : ?>
                            <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;background:var(--l4p-parchment);">
                                <p style="font-family:var(--l4p-font-display);color:var(--l4p-muted);font-size:0.85rem;text-align:center;">
                                    <?php echo esc_html($breed['label']); ?><br>
                                    <span style="font-size:0.72rem;opacity:.6;">Add image in ACF</span>
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="l4p-page-card-body">
                        <p class="l4p-page-card-label"><?php echo esc_html($breed['label']); ?></p>
                        <h3 class="l4p-page-card-title"><?php echo esc_html($breed['title']); ?></h3>
                        <?php if ( $breed['desc'] ) : ?>
                            <p class="l4p-page-card-desc"><?php echo esc_html($breed['desc']); ?></p>
                        <?php endif; ?>
                        <a href="<?php echo esc_url($breed['url']); ?>" class="l4p-page-card-link">
                            Learn more <?php l4p_icon_arrow(); ?>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

    </div>
</section>
<?php endif; ?>



<!-- ══════════════════════════════════════════
     FEATURED KITTENS
══════════════════════════════════════════ -->
<?php if ( function_exists( 'wc_get_products' ) ) : ?>
<section class="l4p-section" aria-labelledby="l4p-featured-heading">
    <div class="l4p-container">
        <div class="l4p-section-header">
            <p class="l4p-eyebrow">Available Now</p>
            <h2 class="l4p-section-heading" id="l4p-featured-heading">
                Kittens Looking for a Home
            </h2>
            <div class="l4p-section-divider" aria-hidden="true"></div>
        </div>
        <?php l4p_homepage_kittens_grid( 3 ); ?>
    </div>
</section>
<?php endif; ?>


<!-- ══════════════════════════════════════════
     WHY US  —  text + image + trait cards
══════════════════════════════════════════ -->
<section class="l4p-section" aria-labelledby="l4p-why-heading">
    <div class="l4p-container">

        <div class="l4p-two-col" style="align-items:center;gap:clamp(2rem,6vw,5rem);">

            <div class="l4p-content-block">
                <div class="l4p-section-header" style="margin-bottom:0;">
                    <p class="l4p-eyebrow">Why A Love 4 Paws</p>
                    <h2 class="l4p-section-heading" id="l4p-why-heading"><?php echo esc_html($why_heading); ?></h2>
                    <div class="l4p-section-divider"></div>
                </div>

                <?php if ( $why_body ) : ?>
                    <p class="l4p-body-text"><?php echo esc_html($why_body); ?></p>
                <?php else : ?>
                    <p class="l4p-body-text">
                        We are not a cattery that ships numbers. Every decision we make from which cats we breed,
                        to how long kittens stay with us is guided by the welfare of the animal first.
                        When you take home a Love 4 Paws kitten, you are getting a pet that has been cared for as if it were our own.
                    </p>
                <?php endif; ?>

                <?php if ( $why_quote ) : ?>
                    <div class="l4p-pull-quote"><p><?php echo esc_html($why_quote); ?></p></div>
                <?php endif; ?>

                <a href="<?php echo esc_url($why_cta_url); ?>" class="l4p-btn l4p-btn-outline" style="align-self:flex-start;">
                    <?php echo esc_html($why_cta_label); ?> <?php l4p_icon_arrow(); ?>
                </a>
            </div>

            <div class="l4p-content-image l4p-ratio-4-3 l4p-decorated"
                 role="img" aria-label="A Love 4 Paws breeder caring for kittens">
                <?php if ( $why_image ) : ?>
                    <img src="<?php echo esc_url($why_image['url']); ?>"
                         alt="<?php echo esc_attr($why_image['alt'] ?: 'Our cattery'); ?>"
                         width="<?php echo esc_attr($why_image['width']); ?>"
                         height="<?php echo esc_attr($why_image['height']); ?>"
                         loading="lazy">
                <?php else : ?>
                    <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;background:var(--l4p-parchment);">
                        <p style="font-family:var(--l4p-font-display);color:var(--l4p-muted);font-size:0.85rem;text-align:center;">
                            Lifestyle image<br><span style="font-size:0.72rem;opacity:.6;">ACF → Why Us → Image</span>
                        </p>
                    </div>
                <?php endif; ?>
            </div>

        </div>

        <!-- Trait cards -->
        <div class="l4p-traits-grid" role="list" aria-label="Our commitments" style="margin-top:clamp(3rem,6vw,5rem);">
            <?php foreach ( $why_traits as $trait ) : ?>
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


<!-- ══════════════════════════════════════════
     HOW IT WORKS
══════════════════════════════════════════ -->
<section class="l4p-section-alt" aria-labelledby="l4p-process-heading">
    <div class="l4p-container">

        <div class="l4p-two-col l4p-reversed" style="align-items:start;gap:clamp(2rem,6vw,5rem);">

            <div class="l4p-content-block">
                <div class="l4p-section-header" style="margin-bottom:0;">
                    <p class="l4p-eyebrow">The Process</p>
                    <h2 class="l4p-section-heading" id="l4p-process-heading">From enquiry to homecoming</h2>
                    <div class="l4p-section-divider"></div>
                </div>

                <ol class="l4p-steps-list" style="margin-top:1.5rem;" aria-label="Adoption steps">
                    <?php foreach ( $steps as $i => $step ) : ?>
                        <li class="l4p-step-item">
                            <span class="l4p-step-number" aria-hidden="true">0<?php echo $i + 1; ?></span>
                            <div class="l4p-step-content">
                                <h3 class="l4p-subsection-heading"><?php echo esc_html($step['title']); ?></h3>
                                <p class="l4p-body-text" style="font-size:0.9rem;"><?php echo esc_html($step['text']); ?></p>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ol>

                <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="l4p-btn l4p-btn-primary" style="align-self:flex-start;margin-top:0.5rem;">
                    Start the Process <?php l4p_icon_arrow(); ?>
                </a>
            </div>

            <div class="l4p-content-image l4p-ratio-3-4 l4p-decorated"
                 role="img" aria-label="Kitten ready for adoption">
                <?php if ( $process_image ) : ?>
                    <img src="<?php echo esc_url($process_image['url']); ?>"
                         alt="<?php echo esc_attr($process_image['alt'] ?: 'A Love 4 Paws kitten'); ?>"
                         width="<?php echo esc_attr($process_image['width']); ?>"
                         height="<?php echo esc_attr($process_image['height']); ?>"
                         loading="lazy">
                <?php else : ?>
                    <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;background:var(--l4p-parchment);">
                        <p style="font-family:var(--l4p-font-display);color:var(--l4p-muted);font-size:0.85rem;text-align:center;">
                            Portrait image<br><span style="font-size:0.72rem;opacity:.6;">ACF → Process → Image</span>
                        </p>
                    </div>
                <?php endif; ?>
            </div>

        </div>

    </div>
</section>


<!-- ══════════════════════════════════════════
     STANDARDS  —  hardcoded (rarely changes)
══════════════════════════════════════════ -->
<section class="l4p-section" aria-labelledby="l4p-standards-heading">
    <div class="l4p-container">

        <div class="l4p-section-header">
            <p class="l4p-eyebrow">Our Standards</p>
            <h2 class="l4p-section-heading" id="l4p-standards-heading">What every kitten comes with</h2>
            <div class="l4p-section-divider"></div>
        </div>

        <div class="l4p-standards-grid" role="list">

            <div class="l4p-standard-item" role="listitem">
                <div class="l4p-standard-check" aria-hidden="true"><?php l4p_icon_check(); ?></div>
                <div class="l4p-standard-text">
                    <strong>Full vaccination record</strong>
                    <span>FVRCP core vaccinations administered and documented before placement.</span>
                </div>
            </div>

            <div class="l4p-standard-item" role="listitem">
                <div class="l4p-standard-check" aria-hidden="true"><?php l4p_icon_check(); ?></div>
                <div class="l4p-standard-text">
                    <strong>Vet health certificate</strong>
                    <span>Signed by our licensed veterinarian within 10 days of travel or pickup.</span>
                </div>
            </div>

            <div class="l4p-standard-item" role="listitem">
                <div class="l4p-standard-check" aria-hidden="true"><?php l4p_icon_check(); ?></div>
                <div class="l4p-standard-text">
                    <strong>PKD-negative parents</strong>
                    <span>Both sire and dam are tested and clear — paperwork provided on request.</span>
                </div>
            </div>

            <div class="l4p-standard-item" role="listitem">
                <div class="l4p-standard-check" aria-hidden="true"><?php l4p_icon_check(); ?></div>
                <div class="l4p-standard-text">
                    <strong>Parasite-free treatment</strong>
                    <span>Deworming and flea prevention completed prior to leaving our care.</span>
                </div>
            </div>

            <div class="l4p-standard-item" role="listitem">
                <div class="l4p-standard-check" aria-hidden="true"><?php l4p_icon_check(); ?></div>
                <div class="l4p-standard-text">
                    <strong>Starter food &amp; care guide</strong>
                    <span>We send the food they know, a feeding schedule, and a full written care guide.</span>
                </div>
            </div>

            <div class="l4p-standard-item" role="listitem">
                <div class="l4p-standard-check" aria-hidden="true"><?php l4p_icon_check(); ?></div>
                <div class="l4p-standard-text">
                    <strong>Written health guarantee</strong>
                    <span>Genetic health guarantee covering congenital defects for the first year.</span>
                </div>
            </div>

        </div>

    </div>
</section>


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


<!-- ══════════════════════════════════════════
     TESTIMONIALS
══════════════════════════════════════════ -->
<section class="l4p-section-alt" aria-labelledby="l4p-testi-heading">
    <div class="l4p-container">

        <div class="l4p-section-header">
            <p class="l4p-eyebrow">Families we've placed</p>
            <h2 class="l4p-section-heading" id="l4p-testi-heading">Heard from happy homes</h2>
            <div class="l4p-section-divider"></div>
        </div>

        <div class="l4p-testimonials-grid">
            <?php foreach ( $testimonials as $testi ) : ?>
                <blockquote class="l4p-testimonial-item">
                    <div class="l4p-testimonial-stars" aria-label="5 out of 5 stars">
                        <?php for ( $s = 0; $s < 5; $s++ ) : ?>
                            <svg width="13" height="13" viewBox="0 0 16 16" aria-hidden="true">
                                <path fill="currentColor" d="M8 1l1.5 3.5L13 5l-2.5 2.5.5 3.5L8 9.5 5 11l.5-3.5L3 5l3.5-.5z"/>
                            </svg>
                        <?php endfor; ?>
                    </div>
                    <p class="l4p-testimonial-text"><?php echo esc_html($testi['quote']); ?></p>
                    <?php if ( $testi['author'] ) : ?>
                        <cite class="l4p-testimonial-author"><?php echo esc_html($testi['author']); ?></cite>
                    <?php endif; ?>
                </blockquote>
            <?php endforeach; ?>
        </div>

    </div>
</section>


<!-- ══════════════════════════════════════════
     CTA BAND
══════════════════════════════════════════ -->
<?php l4p_cta_section('l4p_home_cta'); ?>

</main>

<?php get_footer(); ?>
