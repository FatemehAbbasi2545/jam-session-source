<?php
/**
 * JamSession Main Navigation.
 */

defined( 'ABSPATH' ) || exit;
?>

<div class="js-navigation">

    <button
        type="button"
        class="js-menu-toggle"
        aria-controls="js-primary-nav"
        aria-expanded="false"
        hidden>

        <svg width="24" height="24"
             viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="1.5"
             aria-hidden="true">

            <path d="M3 6h18M3 12h18M3 18h18"/>

        </svg>

        <span>منو</span>

    </button>

    <nav id="js-primary-nav"
         class="js-primary-nav"
         aria-label="منوی اصلی">

        <?php
        wp_nav_menu( array(
            'theme_location' => 'jamsession-primary',
            'container'      => false,
            'menu_class'     => 'js-primary-menu',
            'fallback_cb'    => false,
            'depth'          => 1,
        ) );
        ?>

    </nav>

    <form class="js-header-search"
          role="search"
          method="get"
          action="<?php echo esc_url( home_url( '/' ) ); ?>">

        <label class="screen-reader-text"
               for="js-search-input">
            جستجوی مقالات
        </label>

        <input id="js-search-input"
               type="search"
               name="s"
               placeholder="جستجو..."
               value="<?php echo esc_attr( get_search_query( false ) ); ?>"
               required>

        <input type="hidden"
               name="post_type"
               value="post">

        <button type="submit"
                aria-label="جستجو">

            <svg width="20" height="20"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.5"
                 aria-hidden="true">

                <circle cx="10.5" cy="10.5" r="6.5"/>
                <path d="m16 16 5 5"/>

            </svg>

        </button>

    </form>

</div>