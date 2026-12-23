<?php
/**
 * JamSession Featured Article.
 */

defined( 'ABSPATH' ) || exit;
?>

<article class="js-featured-article">

    <div class="js-featured-article__body">

        <span class="js-editorial-label">
            <?php esc_html_e( 'تازه‌ترین نوشته', 'jamsession' ); ?>
        </span>

        <h2 class="js-featured-article__title">
            <a href="<?php the_permalink(); ?>">
                <?php the_title(); ?>
            </a>
        </h2>

        <p class="js-featured-article__excerpt">
            <?php echo esc_html( wp_trim_words( get_the_excerpt(), 40, '…' ) ); ?>
        </p>

        <time class="js-article-date"
              datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">

            <?php echo esc_html( get_the_date() ); ?>

        </time>

        <a class="js-editorial-link"
           href="<?php the_permalink(); ?>">

            <?php esc_html_e( 'ادامه مطالعه', 'jamsession' ); ?>
            <span aria-hidden="true">←</span>

        </a>

    </div>

    <?php if ( has_post_thumbnail() ) : ?>

        <a class="js-featured-article__image"
           href="<?php the_permalink(); ?>"
           aria-label="<?php echo esc_attr( get_the_title() ); ?>">

            <?php the_post_thumbnail( 'large', array(
                'loading' => 'eager',
            ) ); ?>

        </a>

    <?php endif; ?>

</article>
















