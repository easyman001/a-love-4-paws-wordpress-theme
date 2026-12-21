<?php
/**
 * page.php
 *
 * Default template for all standard WordPress pages:
 * Contact, Privacy Policy, Sitemap, and any other page
 * not using a custom template.
 *
 * Uses GP's action hooks so our global header/footer
 * fire automatically — no manual calls needed here.
 */

if ( ! defined( 'ABSPATH' ) ) exit;

get_header();
?>

<main id="l4p-main" class="l4p-page-main" role="main">

    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

            <!-- PAGE HERO — title only, no image -->
            <div class="l4p-page-hero">
                <div class="l4p-container">
                    <div class="l4p-page-hero-inner">
                        <h1 class="l4p-page-title"><?php the_title(); ?></h1>
                        <?php if ( function_exists( 'yoast_breadcrumb' ) ) : ?>
                            <nav aria-label="Breadcrumb" class="l4p-page-breadcrumb">
                                <?php yoast_breadcrumb( '<div class="yoast-breadcrumb">', '</div>' ); ?>
                            </nav>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- PAGE CONTENT -->
            <div class="l4p-page-content">
                <div class="l4p-container">
                    <div class="l4p-page-content-inner">
                        <?php the_content(); ?>
                    </div>
                </div>
            </div>

        </article>

    <?php endwhile; endif; ?>

</main>

<?php get_footer(); ?>
