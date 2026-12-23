<?php
/**
 * JamSession Homepage.
 */

defined( 'ABSPATH' ) || exit;

get_header();

$articles = new WP_Query( array(
    'post_type'           => 'post',
    'post_status'         => 'publish',
    'posts_per_page'      => 12,
    'orderby'             => 'date',
    'order'               => 'DESC',
    'ignore_sticky_posts' => true,
    'no_found_rows'       => true,
) );
?>

<main id="primary" class="js-homepage">

    <div class="js-container">

        <h1 class="screen-reader-text">
            <?php echo esc_html( get_bloginfo( 'name' ) ); ?>
        </h1>

        <?php if ( $articles->have_posts() ) : ?>

            <section class="js-homepage__featured"
                     aria-label="<?php esc_attr_e( 'تازه‌ترین مقاله', 'jamsession' ); ?>">

                <?php
                $articles->the_post();

                get_template_part(
                    'template-parts/article/featured'
                );
                ?>

            </section>

            <?php if ( $articles->have_posts() ) : ?>

                <section class="js-homepage__latest"
                         aria-labelledby="js-latest-title">

                    <h2 id="js-latest-title"
                        class="js-section-heading">

                        <?php esc_html_e( 'تازه‌ترین نوشته‌ها', 'jamsession' ); ?>

                    </h2>

                    <div class="js-article-grid">

                        <?php while ( $articles->have_posts() ) : ?>

                            <?php
                            $articles->the_post();

                            get_template_part(
                                'template-parts/article/card'
                            );
                            ?>

                        <?php endwhile; ?>

                    </div>

                </section>

            <?php endif; ?>

        <?php else : ?>

            <section class="js-homepage__empty">

                <h2>
                    <?php esc_html_e( 'به‌زودی در JamSession', 'jamsession' ); ?>
                </h2>

                <p>
                    <?php esc_html_e( 'آغاز سفری در جهان اندیشه و فناوری.', 'jamsession' ); ?>
                </p>

            </section>

        <?php endif; ?>

    </div>

</main>

<?php
wp_reset_postdata();

get_footer();