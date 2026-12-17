var navPos = jQuery( 'container02' ).offset().top; // グローバルメニューの位置
var navHeight = jQuery( 'container02' ).outerHeight(); // グローバルメニューの高さ
jQuery( window ).on( 'scroll', function() {
	if ( jQuery( this ).scrollTop() > navPos ) {
		jQuery( 'body' ).css( 'padding-top', navHeight );
		jQuery( 'container02' ).addClass( 'm_fixed' );
	} else {
		jQuery( 'body' ).css( 'padding-top', 0 );
		jQuery( 'container02' ).removeClass( 'm_fixed' );
	}
});