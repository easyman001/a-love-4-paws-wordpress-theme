<?php
/**
 * Template Name: Editorial Page
 * Renders entirely from ACF fields — no classic editor content used.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

// ── HERO
$eyebrow        = get_field('l4p_ed_eyebrow')            ?: '';
$line1          = get_field('l4p_ed_hero_line1')         ?: get_the_title();
$line2          = get_field('l4p_ed_hero_line2')         ?: '';
$hero_intro     = get_field('l4p_ed_hero_intro');
$chapter_num    = get_field('l4p_ed_chapter_num')        ?: '01';
$summary_label  = get_field('l4p_ed_summary_label')      ?: 'In This Guide';
$summary_text   = get_field('l4p_ed_summary_text');
$primary_url    = get_field('l4p_ed_hero_primary_url')   ?: home_url( '/shop/' );
$primary_label  = get_field('l4p_ed_hero_primary_label') ?: 'See Available Kittens';

// ── CONTENT SECTIONS (4 slots)
$sections = [];
for ( $i = 1; $i <= 4; $i++ ) {
    $heading = get_field("l4p_ed_s{$i}_heading");
    if ( $heading ) {
        $sections[] = [
            'eyebrow'        => get_field("l4p_ed_s{$i}_eyebrow"),
            'heading'        => $heading,
            'content'        => get_field("l4p_ed_s{$i}_content"),
            'image'          => get_field("l4p_ed_s{$i}_image"),
            'callout_label'  => get_field("l4p_ed_s{$i}_callout_label"),
            'callout_text'   => get_field("l4p_ed_s{$i}_callout_text"),
            'alt_bg'         => ( $i % 2 === 0 ), // alternate background every other section
        ];
    }
}

// ── STEPS
$steps_eyebrow = get_field('l4p_ed_steps_eyebrow');
$steps_heading = get_field('l4p_ed_steps_heading');
$steps = [];
for ( $i = 1; $i <= 5; $i++ ) {
    $t = get_field("l4p_ed_step{$i}_title");
    if ( $t ) $steps[] = [ 'title' => $t, 'text' => get_field("l4p_ed_step{$i}_text") ];
}

// ── CHECKLIST
$checklist_heading = get_field('l4p_ed_checklist_heading');
$checklist = [];
for ( $i = 1; $i <= 8; $i++ ) {
    $t = get_field("l4p_ed_chk{$i}_title");
    if ( $t ) $checklist[] = [ 'title' => $t, 'sub' => get_field("l4p_ed_chk{$i}_sub") ];
}

// ── FAQ
$faqs = [];
for ( $i = 1; $i <= 6; $i++ ) {
    $q = get_field("l4p_ed_faq{$i}_q");
    if ( $q ) $faqs[] = [ 'q' => $q, 'a' => get_field("l4p_ed_faq{$i}_a") ];
}
?>
<?php get_header(); ?>

<main id="l4p-main" class="l4p-page-main" role="main">

<?php l4p_breadcrumb(); ?>


<!-- HERO -->
<section class="l4p-hero-editorial l4p-container" aria-labelledby="l4p-page-heading">

    <div class="l4p-hero-content">
        <?php if ($eyebrow) : ?>
            <div class="l4p-hero-meta"><span class="l4p-eyebrow"><?php echo esc_html($eyebrow); ?></span></div>
        <?php endif; ?>

        <h1 class="l4p-display-heading" id="l4p-page-heading">
            <?php echo esc_html($line1); ?>
            <?php if ($line2) : ?><br><em><?php echo esc_html($line2); ?></em><?php endif; ?>
        </h1>

        <?php if ($hero_intro) : ?>
            <p class="l4p-hero-intro"><?php echo esc_html($hero_intro); ?></p>
        <?php endif; ?>

        <div class="l4p-hero-actions">
            <a href="<?php echo esc_url($primary_url); ?>" class="l4p-btn l4p-btn-primary" target="_blank" rel="noopener noreferrer">
                <?php echo esc_html($primary_label); ?> <?php l4p_icon_arrow(); ?>
            </a>
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="l4p-btn l4p-btn-outline">Get in Touch</a>
        </div>
    </div>

    <aside class="l4p-hero-aside" aria-hidden="true">
        <div class="l4p-hero-chapter"><?php echo esc_html($chapter_num); ?></div>
        <?php if ($summary_text) : ?>
            <div class="l4p-hero-summary">
                <strong><?php echo esc_html($summary_label); ?></strong>
                <?php echo esc_html($summary_text); ?>
            </div>
        <?php endif; ?>
    </aside>

</section>


<!-- CONTENT SECTIONS -->
<?php foreach ($sections as $idx => $s) :
    $wrap_class = $s['alt_bg'] ? 'l4p-section-alt' : 'l4p-section';
    $has_image  = ! empty($s['image']);
    $section_id = 'l4p-section-' . ($idx + 1);
?>
<section class="<?php echo esc_attr($wrap_class); ?>" aria-labelledby="<?php echo esc_attr($section_id); ?>">
    <div class="l4p-container">
        <div class="l4p-two-col<?php echo $has_image && $idx % 2 !== 0 ? ' reversed' : ''; ?>" style="gap:clamp(2rem,5vw,4rem);">

            <div style="display:flex;flex-direction:column;gap:1.5rem;">
                <div class="l4p-section-header">
                    <?php if ($s['eyebrow']) : ?>
                        <p class="l4p-eyebrow"><?php echo esc_html($s['eyebrow']); ?></p>
                    <?php endif; ?>
                    <h2 class="l4p-section-heading" id="<?php echo esc_attr($section_id); ?>"><?php echo esc_html($s['heading']); ?></h2>
                    <div class="l4p-section-divider" aria-hidden="true"></div>
                </div>

                <?php if ($s['content']) : ?>
                    <div class="l4p-prose"><?php echo wp_kses_post($s['content']); ?></div>
                <?php endif; ?>

                <?php if ($s['callout_label'] && $s['callout_text']) : ?>
                    <div class="l4p-callout" role="note">
                        <span class="l4p-callout-label"><?php echo esc_html($s['callout_label']); ?></span>
                        <p><?php echo esc_html($s['callout_text']); ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($has_image) : ?>
                <div class="l4p-image ratio-4-3 decorated" role="img" aria-label="<?php echo esc_attr($s['heading']); ?>">
                    <img src="<?php echo esc_url($s['image']['url']); ?>"
                         alt="<?php echo esc_attr($s['image']['alt'] ?: $s['heading']); ?>"
                         width="<?php echo esc_attr($s['image']['width']); ?>"
                         height="<?php echo esc_attr($s['image']['height']); ?>"
                         loading="lazy">
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>
<?php endforeach; ?>


<!-- STEPS + CHECKLIST -->
<?php if ($steps || $checklist) :
    $has_both = $steps && $checklist;
?>
<section class="l4p-section<?php echo count($sections) % 2 === 0 ? '-alt' : ''; ?>" aria-labelledby="l4p-steps-heading">
    <div class="l4p-container">

        <?php if ($steps_eyebrow || $steps_heading) : ?>
            <div class="l4p-section-header">
                <?php if ($steps_eyebrow) : ?>
                    <p class="l4p-eyebrow"><?php echo esc_html($steps_eyebrow); ?></p>
                <?php endif; ?>
                <?php if ($steps_heading) : ?>
                    <h2 class="l4p-section-heading" id="l4p-steps-heading"><?php echo esc_html($steps_heading); ?></h2>
                    <div class="l4p-section-divider" aria-hidden="true"></div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="<?php echo $has_both ? 'l4p-two-col' : ''; ?>" style="gap:clamp(2rem,5vw,4rem);">

            <?php if ($steps) : ?>
                <ol class="l4p-steps" aria-label="Steps">
                    <?php foreach ($steps as $step) : ?>
                        <?php l4p_step_item($step['title'], $step['text']); ?>
                    <?php endforeach; ?>
                </ol>
            <?php endif; ?>

            <?php if ($checklist) : ?>
                <div>
                    <?php if ($checklist_heading) : ?>
                        <h3 class="l4p-subsection-heading" style="margin-bottom:1rem;"><?php echo esc_html($checklist_heading); ?></h3>
                    <?php endif; ?>
                    <div class="l4p-checklist" role="list">
                        <?php foreach ($checklist as $item) : ?>
                            <?php l4p_checklist_item($item['title'], $item['sub']); ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>
<?php endif; ?>


<!-- FAQ -->
<?php if ($faqs) : ?>
<section class="l4p-section-alt" aria-labelledby="l4p-faq-heading">
    <div class="l4p-container">
        <div class="l4p-two-col" style="gap:clamp(2rem,6vw,5rem);align-items:start;">

            <div>
                <div class="l4p-section-header">
                    <p class="l4p-eyebrow">FAQ</p>
                    <h2 class="l4p-section-heading" id="l4p-faq-heading">Common Questions</h2>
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


<!-- BREED CARDS — links to all breed pages, always shown -->
<section class="l4p-section" aria-labelledby="l4p-breeds-heading">
    <div class="l4p-container">
        <div class="l4p-section-header">
            <p class="l4p-eyebrow">Our Breeds</p>
            <h2 class="l4p-section-heading" id="l4p-breeds-heading">Find the Right Breed for Your Home</h2>
            <div class="l4p-section-divider" aria-hidden="true"></div>
        </div>
        <div class="l4p-card-grid" role="list">
            <?php
            $breed_cards = [
                [ 'url' => home_url('/himalayan-kittens-for-sale/'),       'label' => 'Breed Guide', 'title' => 'Himalayan Kittens',       'desc' => 'Long silky coat, always-blue eyes, quiet devotion. Best for calm households who can commit to daily grooming.' ],
                [ 'url' => home_url('/exotic-shorthair-kittens-for-sale/'),'label' => 'Breed Guide', 'title' => 'Exotic Shorthair Kittens', 'desc' => 'The Persian\'s charm in a low-maintenance coat. Calm, adaptable, great for apartments.' ],
                [ 'url' => home_url('/persian-kittens-for-sale/'),         'label' => 'Breed Guide', 'title' => 'Persian Kittens',          'desc' => 'One of the world\'s oldest pedigree breeds. Elegantly calm, in the widest range of colours.' ],
            ];
            foreach ($breed_cards as $card) : ?>
                <a href="<?php echo esc_url($card['url']); ?>" class="l4p-card" role="listitem">
                    <div class="l4p-card-body">
                        <span class="l4p-card-label"><?php echo esc_html($card['label']); ?></span>
                        <h3 class="l4p-card-title"><?php echo esc_html($card['title']); ?></h3>
                        <p class="l4p-card-desc"><?php echo esc_html($card['desc']); ?></p>
                        <span class="l4p-card-link">
                            Learn More
                            <svg viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M2 6h8M6 2l4 4-4 4"/></svg>
                        </span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>


<?php l4p_cta_section('l4p_ed_cta'); ?>

</main>

<?php get_footer(); ?>
