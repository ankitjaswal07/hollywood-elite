/**
 * Admin meta box helpers: gallery media picker and FAQ repeater.
 * Loaded only on post screens for the theme's post types (see inc/post-types.php).
 *
 * @package HollywoodsElite
 */
( function ( $ ) {
	'use strict';

	/* -------------------------------------------------- Gallery -------- */
	var $gallery = $( '#he-gallery' );
	if ( $gallery.length && window.wp && wp.media ) {
		var $input = $( '#he_gallery_input' );
		var frame = null;

		function parseIds() {
			return ( $input.val() || '' )
				.split( ',' )
				.map( function ( v ) { return parseInt( v, 10 ); } )
				.filter( function ( v ) { return v; } );
		}

		function refreshPreview( ids ) {
			var $preview = $gallery.find( '.he-gallery-preview' ).empty();
			ids.forEach( function ( id ) {
				var $item = $( '<figure class="he-gallery-item"></figure>' ).attr( 'data-id', id );
				var $img = $( '<img alt="" width="80" height="80">' );
				var $remove = $( '<button type="button" class="button-link he-gallery-remove" aria-label="Remove image">&times;</button>' );
				$item.append( $img ).append( $remove );
				$preview.append( $item );

				var attachment = wp.media.attachment( id );
				attachment.fetch().done( function () {
					var sizes = attachment.get( 'sizes' );
					var url = ( sizes && sizes.thumbnail && sizes.thumbnail.url )
						? sizes.thumbnail.url
						: attachment.get( 'url' );
					$img.attr( 'src', url );
				} );
			} );
		}

		$( '#he-gallery-add' ).on( 'click', function ( event ) {
			event.preventDefault();
			if ( frame ) {
				frame.open();
				return;
			}
			frame = wp.media( {
				title: 'Select gallery images',
				button: { text: 'Add to gallery' },
				multiple: 'add',
				library: { type: 'image' }
			} );

			frame.on( 'select', function () {
				var selection = frame.state().get( 'selection' ).toJSON();
				var current = parseIds();
				selection.forEach( function ( attachment ) {
					if ( -1 === current.indexOf( attachment.id ) ) {
						current.push( attachment.id );
					}
				} );
				$input.val( current.join( ',' ) );
				refreshPreview( current );
			} );

			frame.open();
		} );

		$gallery.on( 'click', '.he-gallery-remove', function ( event ) {
			event.preventDefault();
			var id = parseInt( $( this ).closest( '.he-gallery-item' ).attr( 'data-id' ), 10 );
			var ids = parseIds().filter( function ( v ) { return v !== id; } );
			$input.val( ids.join( ',' ) );
			refreshPreview( ids );
		} );

		if ( parseIds().length ) {
			refreshPreview( parseIds() );
		}
	}

	/* -------------------------------------------------- FAQ rows ------- */
	var $faqRows = $( '#he-faq-rows' );
	if ( $faqRows.length ) {
		var $template = $( '#he-faq-row-tmpl' );
		var faqIndex = $faqRows.find( '.he-faq-row' ).length;

		$( '#he-faq-add' ).on( 'click', function ( event ) {
			event.preventDefault();
			var html = $template.html().replace( /__INDEX__/g, 'new' + ( faqIndex++ ) );
			$faqRows.append( html );
			$faqRows.find( '.he-faq-row' ).last().find( 'input' ).trigger( 'focus' );
		} );

		$faqRows.on( 'click', '.he-faq-remove', function ( event ) {
			event.preventDefault();
			$( this ).closest( '.he-faq-row' ).remove();
		} );
	}
} )( jQuery );
