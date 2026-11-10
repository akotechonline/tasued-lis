<?php
/**
 * Minimal text PDF writer (A4, Helvetica). Used by the setup to create demonstration
 * full-text files for the repository and the Indigenous Knowledge collection.
 *
 * @package TASUED_LIS
 */

defined( 'ABSPATH' ) || exit;

/**
 * Writes a PDF.
 *
 * @param string $path   Destination file.
 * @param array  $blocks List of array( style, text ): style is 'h1', 'h2', 'p', 'small' or 'gap'.
 * @param string $footer Footer text on every page.
 */
function tl_pdf_write( $path, $blocks, $footer = '' ) {
	$w      = 595;
	$h      = 842;
	$margin = 64;
	$pages  = array();
	$ops    = '';
	$y      = $h - $margin;
	$sizes  = array( 'h1' => array( 20, 'F2', 28 ), 'h2' => array( 13, 'F2', 20 ), 'p' => array( 10.5, 'F1', 15 ), 'small' => array( 8.5, 'F1', 12 ) );
	$esc    = function ( $t ) {
		$t = strtr( $t, array( '’' => "'", '‘' => "'", '“' => '"', '”' => '"', '–' => '-', '—' => '-', '…' => '...', '₦' => 'NGN ' ) );
		$t = preg_replace( '/[^\x20-\x7E]/', '', remove_accents( $t ) );
		return str_replace( array( '\\', '(', ')' ), array( '\\\\', '\\(', '\\)' ), $t );
	};
	$flush  = function () use ( &$ops, &$pages, &$y, $h, $margin, $footer, $esc ) {
		$n    = count( $pages ) + 1;
		$ops .= sprintf( "BT /F1 8 Tf 0.45 0.42 0.5 rg %d %d Td (%s) Tj ET\n", $margin, 36, $esc( $footer . ( $footer ? '   |   ' : '' ) . 'Page ' . $n ) );
		$pages[] = $ops;
		$ops     = '';
		$y       = $h - $margin;
	};
	foreach ( $blocks as $b ) {
		list( $style, $text ) = $b;
		if ( 'gap' === $style ) {
			$y -= (int) $text;
			continue;
		}
		if ( 'break' === $style ) {
			$flush();
			continue;
		}
		list( $size, $font, $lead ) = $sizes[ $style ];
		$max   = (int) floor( ( $w - 2 * $margin ) / ( $size * ( 'F2' === $font ? 0.56 : 0.5 ) ) );
		$lines = explode( "\n", wordwrap( (string) $text, $max, "\n", true ) );
		$color = 'h1' === $style || 'h2' === $style ? '0.2 0.1 0.37 rg' : '0.17 0.15 0.22 rg';
		foreach ( $lines as $line ) {
			if ( $y < $margin + 20 ) {
				$flush();
			}
			$ops .= sprintf( "BT /%s %.1f Tf %s %d %d Td (%s) Tj ET\n", $font, $size, $color, $margin, $y, $esc( $line ) );
			$y   -= $lead;
		}
		$y -= 'p' === $style ? 6 : 4;
	}
	if ( '' !== $ops ) {
		$flush();
	}
	// Objects: 1 catalog, 2 pages, 3 font regular, 4 font bold, then page + content pairs.
	$objs  = array();
	$kids  = array();
	$objs[1] = '<< /Type /Catalog /Pages 2 0 R >>';
	$objs[3] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>';
	$objs[4] = '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>';
	$n = 5;
	foreach ( $pages as $content ) {
		$page_id      = $n++;
		$content_id   = $n++;
		$kids[]       = $page_id . ' 0 R';
		$objs[ $page_id ]    = sprintf( '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %d %d] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents %d 0 R >>', $w, $h, $content_id );
		$objs[ $content_id ] = '<< /Length ' . strlen( $content ) . " >>\nstream\n" . $content . "endstream";
	}
	$objs[2] = '<< /Type /Pages /Kids [' . implode( ' ', $kids ) . '] /Count ' . count( $kids ) . ' >>';
	ksort( $objs );
	$out     = "%PDF-1.4\n";
	$offsets = array();
	foreach ( $objs as $id => $body ) {
		$offsets[ $id ] = strlen( $out );
		$out           .= $id . " 0 obj\n" . $body . "\nendobj\n";
	}
	$xref = strlen( $out );
	$out .= "xref\n0 " . ( count( $objs ) + 1 ) . "\n0000000000 65535 f \n";
	foreach ( $objs as $id => $body ) {
		$out .= sprintf( "%010d 00000 n \n", $offsets[ $id ] );
	}
	$out .= 'trailer << /Size ' . ( count( $objs ) + 1 ) . " /Root 1 0 R >>\nstartxref\n" . $xref . "\n%%EOF";
	return false !== file_put_contents( $path, $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions
}

/**
 * Adds a generated PDF to the Media Library and returns its attachment ID.
 */
function tl_pdf_attachment( $filename, $title, $blocks, $footer = '', $protected = false ) {
	$up  = wp_upload_dir();
	$dir = $protected ? tl_protected_dir() : trailingslashit( $up['path'] );
	$path = $dir . sanitize_file_name( $filename );
	if ( ! tl_pdf_write( $path, $blocks, $footer ) ) {
		return 0;
	}
	$id = wp_insert_attachment(
		array(
			'post_title'     => $title,
			'post_mime_type' => 'application/pdf',
			'post_status'    => 'inherit',
			'guid'           => $protected ? '' : trailingslashit( $up['url'] ) . basename( $path ),
		),
		$path
	);
	if ( $id && ! is_wp_error( $id ) ) {
		update_post_meta( $id, '_tl_bundled', 1 );
		if ( $protected ) {
			update_post_meta( $id, '_tl_protected', 1 );
		}
		return (int) $id;
	}
	return 0;
}
