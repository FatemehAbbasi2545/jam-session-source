<?php
/**
 * JamSession Masthead.
 */

defined( 'ABSPATH' ) || exit;
?>

<header id="masthead" class="js-masthead">

    <div class="js-container">

        <div class="js-masthead__identity">

            <a class="js-brand"
               href="<?php echo esc_url( home_url( '/' ) ); ?>"
               aria-label="<?php esc_attr_e( 'صفحه اصلی JamSession', 'jamsession' ); ?>">

                <?php
                $logo_id = get_theme_mod( 'custom_logo' );

                if ( $logo_id ) {
                    echo wp_get_attachment_image(
                        $logo_id,
                        'medium',
                        false,
                        array(
                            'class' => 'js-brand__logo',
                            'alt'   => '',
                        )
                    );
                }
                ?>

                <span class="js-brand__name" dir="ltr">
                    JamSession<span class="js-brand__accent">.</span>
                </span>

            </a>

            <p class="js-brand__tagline">
                فناوری در حال نوازندگی
            </p>

        </div>

        <?php
        get_template_part(
            'template-parts/header/navigation'
        );
        ?>

    </div>

</header>