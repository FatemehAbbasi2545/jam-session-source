<?php
/**
 * JamSession Article Card.
 */

defined( 'ABSPATH' ) || exit;
?>

<article class="js-article-card">

    <?php if ( has_post_thumbnail() ) : ?>

        <a class="js-article-card__image"
           href="<?php the_permalink(); ?>"
           aria-label="<?php echo esc_attr( get_the_title() ); ?>">

            <?php the_post_thumbnail( 'medium_large' ); ?>

        </a>

    <?php endif; ?>

    <div class="js-article-card__body">

        <?php $categories = get_the_category(); ?>

        <?php if ( ! empty( $categories ) ) : ?>

            <a class="js-article-category"
               href="<?php echo esc_url( get_category_link( $categories[0]->term_id ) ); ?>">

                <?php echo esc_html( $categories[0]->name ); ?>

            </a>

        <?php endif; ?>

        <h3 class="js-article-card__title">
            <a href="<?php the_permalink(); ?>">
                <?php the_title(); ?>
            </a>
        </h3>

        <p class="js-article-card__excerpt">
            <?php echo esc_html( wp_trim_words( get_the_excerpt(), 24, '…' ) ); ?>
        </p>

        <time class="js-article-date"
              datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">

            <?php echo esc_html( get_the_date() ); ?>

        </time>

    </div>

</article>