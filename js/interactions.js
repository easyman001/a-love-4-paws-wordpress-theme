/**
 * A Love 4 Paws — interactions.js
 * FAQ accordion + mobile nav + kitten colours mega menu
 * No dependencies. Loaded with defer — DOM guaranteed ready.
 */

( function () {
    'use strict';

    /* ----------------------------------------------------------
       FAQ ACCORDION
    ---------------------------------------------------------- */
    function initAccordion() {
        var triggers = document.querySelectorAll( '.l4p-faq-trigger' );

        triggers.forEach( function ( trigger ) {
            trigger.addEventListener( 'click', function () {
                var item   = trigger.closest( '.l4p-faq-item' );
                var isOpen = item.classList.contains( 'is-open' );

                document.querySelectorAll( '.l4p-faq-item.is-open' ).forEach( function ( el ) {
                    el.classList.remove( 'is-open' );
                    el.querySelector( '.l4p-faq-trigger' ).setAttribute( 'aria-expanded', 'false' );
                } );

                if ( ! isOpen ) {
                    item.classList.add( 'is-open' );
                    trigger.setAttribute( 'aria-expanded', 'true' );
                }
            } );
        } );
    }

    /* ----------------------------------------------------------
       KITTEN COLOURS MEGA MENU (desktop)
    ---------------------------------------------------------- */
    function initMegaMenu() {
        var toggle   = document.querySelector( '.l4p-colours-toggle' );
        var panel    = document.getElementById( 'l4p-mega-panel' );
        var backdrop = document.querySelector( '.l4p-mega-backdrop' );

        if ( ! toggle || ! panel ) return;

        function openMega() {
            panel.removeAttribute( 'hidden' );
            toggle.setAttribute( 'aria-expanded', 'true' );
            if ( backdrop ) backdrop.classList.add( 'active' );
        }

        function closeMega() {
            panel.setAttribute( 'hidden', '' );
            toggle.setAttribute( 'aria-expanded', 'false' );
            if ( backdrop ) backdrop.classList.remove( 'active' );
        }

        toggle.addEventListener( 'click', function () {
            if ( toggle.getAttribute( 'aria-expanded' ) === 'true' ) {
                closeMega();
            } else {
                openMega();
            }
        } );

        // Close on backdrop click
        if ( backdrop ) {
            backdrop.addEventListener( 'click', closeMega );
        }

        // Close on Escape
        document.addEventListener( 'keydown', function ( e ) {
            if ( e.key === 'Escape' && toggle.getAttribute( 'aria-expanded' ) === 'true' ) {
                closeMega();
                toggle.focus();
            }
        } );

        // Close when a link inside the panel is clicked
        panel.querySelectorAll( 'a' ).forEach( function ( link ) {
            link.addEventListener( 'click', closeMega );
        } );
    }

    /* ----------------------------------------------------------
       MOBILE NAV TOGGLE
    ---------------------------------------------------------- */
    function initMobileNav() {
        var toggle = document.querySelector( '.l4p-nav-toggle' );
        var nav    = document.getElementById( 'l4p-mobile-nav' );

        if ( ! toggle || ! nav ) return;

        toggle.addEventListener( 'click', function () {
            var isExpanded = toggle.getAttribute( 'aria-expanded' ) === 'true';
            toggle.setAttribute( 'aria-expanded', String( ! isExpanded ) );
            nav.classList.toggle( 'is-open', ! isExpanded );
        } );

        nav.querySelectorAll( 'a' ).forEach( function ( link ) {
            link.addEventListener( 'click', function () {
                nav.classList.remove( 'is-open' );
                toggle.setAttribute( 'aria-expanded', 'false' );
            } );
        } );

        document.addEventListener( 'keydown', function ( e ) {
            if ( e.key === 'Escape' && nav.classList.contains( 'is-open' ) ) {
                nav.classList.remove( 'is-open' );
                toggle.setAttribute( 'aria-expanded', 'false' );
                toggle.focus();
            }
        } );

        // Mobile Kitten Colours sub-panel toggle
        var coloursTog   = nav.querySelector( '.l4p-mob-colours-toggle' );
        var coloursPanel = nav.querySelector( '.l4p-mob-colours-panel' );

        if ( coloursTog && coloursPanel ) {
            coloursTog.addEventListener( 'click', function () {
                var isOpen = coloursTog.getAttribute( 'aria-expanded' ) === 'true';
                coloursTog.setAttribute( 'aria-expanded', String( ! isOpen ) );
                if ( isOpen ) {
                    coloursPanel.setAttribute( 'hidden', '' );
                } else {
                    coloursPanel.removeAttribute( 'hidden' );
                }
            } );
        }
    }

    /* ----------------------------------------------------------
       INIT
    ---------------------------------------------------------- */
    initAccordion();
    initMegaMenu();
    initMobileNav();

} )();