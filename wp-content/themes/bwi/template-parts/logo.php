<?php
/**
 * Brand logo (mark + wordmark). Used by header and footer.
 * Replace this file's SVG with the official logo artwork when available.
 *
 * @package bwi
 */

$bwi_logo_id = 'bwg-' . ( $args['context'] ?? 'h' );
?>
<span class="brand__mark" aria-hidden="true">
	<svg viewBox="0 0 80 38" width="66" height="32" focusable="false">
		<defs>
			<linearGradient id="<?php echo esc_attr( $bwi_logo_id ); ?>" x1="0" y1="0" x2="1" y2="0.2">
				<stop offset="0" stop-color="#0F4B80"/>
				<stop offset="0.55" stop-color="#1676B8"/>
				<stop offset="1" stop-color="#2DC0B3"/>
			</linearGradient>
		</defs>
		<g transform="skewX(-16) translate(10 0)" fill="url(#<?php echo esc_attr( $bwi_logo_id ); ?>)" fill-rule="evenodd">
			<path d="M2 4h15.5c6.3 0 10 2.9 10 7.6 0 3.2-1.8 5.4-4.6 6.3 3.6.8 5.9 3.4 5.9 7.1 0 5.5-4.2 9-11.1 9H2zm8.4 12.2h5.4c2.4 0 3.7-1.1 3.7-3s-1.3-2.9-3.7-2.9h-5.4zm0 12.4h6.2c2.6 0 4-1.2 4-3.2s-1.4-3.2-4-3.2h-6.2z"/>
			<path d="M29.5 4h8.6l3.5 17.4L46.3 4h6.6l4.7 17.4L61.1 4h8.4l-7.6 30h-7.6l-4.6-16.6L45.1 34h-7.6z"/>
		</g>
	</svg>
</span>
<span class="brand__text"><span class="brand__line1">BE WITH</span><span class="brand__line2">INNOVATIONS</span></span>
