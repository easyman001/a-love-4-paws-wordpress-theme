/**
 * listings.js
 * Loaded only on single product pages — deferred, no dependencies.
 * Handles: thumbnail gallery switching + payment option selection.
 */
( function () {
    'use strict';

    /* ── GALLERY ── */
    function initGallery() {
        var mainImg   = document.getElementById( 'l4p-gallery-main-img' );
        var thumbs    = document.querySelectorAll( '.l4p-sp-thumb' );
        if ( ! mainImg || ! thumbs.length ) return;

        thumbs.forEach( function ( thumb ) {
            thumb.addEventListener( 'click', function () {
                var fullSrc = thumb.dataset.full;
                var altText = thumb.dataset.alt;
                if ( ! fullSrc ) return;

                // Fade out, swap src, fade in — no layout shift
                mainImg.style.opacity = '0';
                setTimeout( function () {
                    mainImg.src = fullSrc;
                    if ( altText ) mainImg.alt = altText;
                    mainImg.style.opacity = '1';
                }, 200 );

                // Update active state
                thumbs.forEach( function ( t ) { t.classList.remove( 'is-active' ); } );
                thumb.classList.add( 'is-active' );
            } );

            // Keyboard support
            thumb.addEventListener( 'keydown', function ( e ) {
                if ( e.key === 'Enter' || e.key === ' ' ) {
                    e.preventDefault();
                    thumb.click();
                }
            } );
        } );

        // CSS transition for opacity swap
        mainImg.style.transition = 'opacity 0.2s ease';
    }

    /* ── PAYMENT OPTION SELECTION ── */
    function initPaymentOptions() {
        var options = document.querySelectorAll( '.l4p-sp-payment-option' );
        if ( ! options.length ) return;

        options.forEach( function ( option ) {
            option.addEventListener( 'click', function () {
                options.forEach( function ( o ) { o.classList.remove( 'is-selected' ); } );
                option.classList.add( 'is-selected' );
                var radio = option.querySelector( 'input[type="radio"]' );
                if ( radio ) radio.checked = true;
            } );
        } );
    }

    /* ── INIT ── */
    document.addEventListener( 'DOMContentLoaded', function () {
        initGallery();
        initPaymentOptions();
    } );

} )();