<?php
/**
 * Template part: top bar with the opening hours of the store.
 *
 * Loaded above the header via the storefront_before_header hook.
 *
 * @package vinyl-child
 */

defined( 'ABSPATH' ) || exit;
?>

<div class="vinyl-top-bar">
	<div class="col-full">
		<p class="vinyl-top-bar__text">
			<?php echo esc_html( 'Open: di t/m za 10:00 - 17:00' ); ?>
		</p>
	</div>
</div>