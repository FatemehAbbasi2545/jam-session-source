/**
 * JamSession Responsive Navigation
 */

(() => {
    'use strict';

    const toggle = document.querySelector('.js-menu-toggle');
    const navigation = document.getElementById('js-primary-nav');

    if (!toggle || !navigation) {
        return;
    }

    const mobile = window.matchMedia('(max-width: 900px)');

    function setExpanded(expanded) {
        toggle.setAttribute('aria-expanded', String(expanded));
        navigation.hidden = !expanded;
    }

    function syncLayout() {
        toggle.hidden = !mobile.matches;
        setExpanded(!mobile.matches);
    }

    toggle.addEventListener('click', () => {
        const expanded =
            toggle.getAttribute('aria-expanded') === 'true';

        setExpanded(!expanded);
    });

    document.addEventListener('keydown', (event) => {
        if (
            event.key === 'Escape' &&
            mobile.matches &&
            !navigation.hidden
        ) {
            setExpanded(false);
            toggle.focus();
        }
    });

    mobile.addEventListener('change', syncLayout);

    syncLayout();
})();