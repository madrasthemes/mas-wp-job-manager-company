<?php
/**
 * Show options for ordering companies on archive pages.
 *
 * @package mas-wp-job-manager-company
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( empty( $catalog_orderby_options ) || ! is_array( $catalog_orderby_options ) ) {
	return;
}
?>
<form class="mas-wpjmc-ordering" method="get">
	<label for="mas-wpjmc-orderby" class="screen-reader-text"><?php esc_html_e( 'Sort companies', 'mas-wp-job-manager-company' ); ?></label>
	<select name="orderby" id="mas-wpjmc-orderby" class="orderby" aria-label="<?php esc_attr_e( 'Sort companies', 'mas-wp-job-manager-company' ); ?>" onchange="this.form.submit()">
		<?php foreach ( $catalog_orderby_options as $id => $name ) : ?>
			<option value="<?php echo esc_attr( $id ); ?>" <?php selected( $orderby, $id ); ?>><?php echo esc_html( $name ); ?></option>
		<?php endforeach; ?>
	</select>
	<input type="hidden" name="paged" value="1" />
	<?php
	foreach ( $_GET as $key => $val ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$key = mas_wpjmc_clean( wp_unslash( $key ) );
		if ( in_array( $key, array( 'orderby', 'submit', 'paged' ), true ) ) {
			continue;
		}
		if ( is_array( $val ) ) {
			foreach ( $val as $inner_val ) {
				printf(
					'<input type="hidden" name="%s[]" value="%s" />',
					esc_attr( $key ),
					esc_attr( mas_wpjmc_clean( wp_unslash( $inner_val ) ) )
				);
			}
		} else {
			printf(
				'<input type="hidden" name="%s" value="%s" />',
				esc_attr( $key ),
				esc_attr( mas_wpjmc_clean( wp_unslash( $val ) ) )
			);
		}
	}
	?>
	<noscript><button type="submit" class="button"><?php esc_html_e( 'Sort', 'mas-wp-job-manager-company' ); ?></button></noscript>
</form>
