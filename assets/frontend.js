( function () {
    'use strict';

    function sectorsLayout() {
        document.querySelectorAll( '.nova-block-wrap' ).forEach( function ( wrap ) {
            var grid = wrap.querySelector( '.nb-sectors-grid' );
            var flat = wrap.querySelector( '.nb-sectors-flat' );
            if ( ! grid || ! flat ) return;
            if ( window.innerWidth > 1024 ) {
                grid.style.setProperty( 'display', 'grid',  'important' );
                flat.style.setProperty( 'display', 'none',  'important' );
            } else {
                grid.style.setProperty( 'display', 'none',  'important' );
                flat.style.setProperty( 'display', 'block', 'important' );
            }
        } );
    }

    sectorsLayout();
    window.addEventListener( 'resize', sectorsLayout );
} )();