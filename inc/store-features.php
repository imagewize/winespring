<?php
/**
 * Store features: product badges, hover image, color dots and card ratings.
 *
 * @package Winespring
 * @since   1.5.0
 */

namespace Winespring;

/**
 * Show the percentage saved on sale badges instead of the word "Sale".
 *
 * The percentage is measured against the regular price by default. In the EU a
 * "from" price must be the lowest price of the 30 days before the discount
 * (Omnibus Directive), which can be lower than the regular price, so a store
 * that supplies that price should return it from
 * `winespring_sale_badge_reference_price`, or turn the percentage off with
 * `winespring_sale_badge_show_percentage`. The theme keeps no price history
 * itself, so it cannot know that price.
 *
 * @param string      $text    Badge text.
 * @param \WC_Product $product Product.
 * @return string Badge text.
 */
function winespring_sale_badge_text( $text, $product ) {
	/**
	 * Filters whether the sale badge shows a percentage. Return false to keep
	 * WooCommerce's own "Sale" text.
	 *
	 * @param bool        $show    Whether to show the percentage. Default true.
	 * @param \WC_Product $product Product.
	 */
	if ( ! apply_filters( 'winespring_sale_badge_show_percentage', true, $product ) ) {
		return $text;
	}

	if ( $product->is_type( 'variable' ) ) {
		// The variation with the largest discount, so a sale on one size shows too.
		$prices  = $product->get_variation_prices();
		$regular = 0;
		$sale    = 0;
		$best    = 0;

		foreach ( $prices['regular_price'] as $id => $price ) {
			$discount = (float) $price > 0 ? 1 - (float) $prices['price'][ $id ] / (float) $price : 0;

			if ( $discount > $best ) {
				$best    = $discount;
				$regular = $price;
				$sale    = $prices['price'][ $id ];
			}
		}
	} else {
		$regular = $product->get_regular_price();
		$sale    = $product->get_sale_price();
	}

	/**
	 * Filters the price the percentage is measured against. Return the lowest
	 * price of the previous 30 days to match the EU price-reduction rule.
	 *
	 * For a variable product the default is the regular price of the variation
	 * with the largest discount, compared with that variation's sale price. A
	 * reference price returned here applies to the whole product.
	 *
	 * @param string|float $reference Reference price. Default: the regular price.
	 * @param \WC_Product  $product   Product.
	 */
	$regular = apply_filters( 'winespring_sale_badge_reference_price', $regular, $product );

	if ( ! is_numeric( $regular ) || ! is_numeric( $sale ) || (float) $regular <= 0 ) {
		return $text;
	}

	$percent = (int) round( ( 1 - (float) $sale / (float) $regular ) * 100 );

	/* translators: %d: discount percentage. */
	return $percent > 0 ? sprintf( __( '-%d%%', 'winespring' ), $percent ) : $text;
}
add_filter( 'woocommerce_sale_badge_text', __NAMESPACE__ . '\winespring_sale_badge_text', 10, 2 );

/**
 * Add "New", "Sold out" and "Low stock" badges to product images in grids.
 *
 * The sale badge is WooCommerce's own inner block; these stack in the opposite
 * corner. Number of days a product counts as new, and the low stock level, are
 * filterable.
 *
 * @param string    $content Rendered block.
 * @param array     $parsed  Parsed block.
 * @param \WP_Block $block   Block instance.
 * @return string Block with badges.
 */
function winespring_product_image_badges( $content, $parsed, $block ) {
	$product = ! empty( $block->context['postId'] ) ? wc_get_product( $block->context['postId'] ) : false;

	if ( ! $product || '' === $content ) {
		return $content;
	}

	$badges = array();

	if ( ! $product->is_in_stock() ) {
		$badges['sold-out'] = __( 'Sold out', 'winespring' );
	} else {
		$low = (int) apply_filters( 'winespring_low_stock_amount', 3, $product );

		if ( $product->managing_stock() && $product->get_stock_quantity() > 0 && $product->get_stock_quantity() <= $low ) {
			$badges['low-stock'] = __( 'Low stock', 'winespring' );
		}
	}

	$days    = (int) apply_filters( 'winespring_new_badge_days', 14, $product );
	$created = $product->get_date_created();

	if ( $days > 0 && $created && $created->getTimestamp() > time() - $days * DAY_IN_SECONDS ) {
		$badges['new'] = __( 'New', 'winespring' );
	}

	if ( ! $badges ) {
		return $content;
	}

	$html = '<span class="winespring-badges">';

	foreach ( $badges as $slug => $label ) {
		$html .= '<span class="winespring-badge winespring-badge--' . esc_attr( $slug ) . '">' . esc_html( $label ) . '</span>';
	}

	$html .= '</span>';

	// Insert straight after the wrapper's opening tag.
	return preg_replace( '/^(\s*<div[^>]*>)/', '$1' . $html, $content, 1 );
}
add_filter( 'render_block_woocommerce/product-image', __NAMESPACE__ . '\winespring_product_image_badges', 10, 3 );

/**
 * Use the same badge text on the classic product gallery, which prints its own
 * "Sale!" flash instead of the sale badge block.
 *
 * @param string      $html    Flash markup.
 * @param \WP_Post    $post    Post.
 * @param \WC_Product $product Product.
 * @return string Flash markup.
 */
function winespring_sale_flash( $html, $post, $product ) {
	return '<span class="onsale">' . esc_html( winespring_sale_badge_text( __( 'Sale', 'winespring' ), $product ) ) . '</span>';
}
add_filter( 'woocommerce_sale_flash', __NAMESPACE__ . '\winespring_sale_flash', 10, 3 );

/**
 * Add the first gallery photo to product cards; the stylesheet fades it in on
 * hover. Decorative, so it has an empty alt text.
 *
 * @param string    $content Rendered block.
 * @param array     $parsed  Parsed block.
 * @param \WP_Block $block   Block instance.
 * @return string Block with the second image.
 */
function winespring_product_hover_image( $content, $parsed, $block ) {
	$product = ! empty( $block->context['postId'] ) ? wc_get_product( $block->context['postId'] ) : false;
	$images  = $product ? $product->get_gallery_image_ids() : array();

	/**
	 * Filters whether product cards show a second photo on hover.
	 *
	 * @param bool              $show    Whether to show it. Default true.
	 * @param \WC_Product|false $product Product.
	 */
	if ( ! $images || empty( $parsed['attrs']['isDescendentOfQueryLoop'] ) || ! apply_filters( 'winespring_product_hover_image', true, $product ) ) {
		return $content;
	}

	$image = wp_get_attachment_image(
		$images[0],
		'woocommerce_single',
		false,
		array(
			'class'   => 'winespring-hover-image',
			'alt'     => '',
			'loading' => 'lazy',
			'sizes'   => '(min-width: 1024px) 25vw, 50vw',
		)
	);

	// Straight after the main image, inside the link.
	return preg_replace_callback(
		'/<img[^>]*data-testid="product-image"[^>]*>/',
		static function ( $matches ) use ( $image ) {
			return $matches[0] . $image;
		},
		$content,
		1
	);
}
add_filter( 'render_block_woocommerce/product-image', __NAMESPACE__ . '\winespring_product_hover_image', 10, 3 );

/**
 * The colors a variable product comes in, with each color's own photo.
 *
 * Reads the color saved on attribute terms by WooCommerce's "Color swatches for
 * attributes" feature. Without it there are no colors.
 *
 * @param \WC_Product|false $product Product.
 * @return array[] List of arrays with name, color, image (attachment ID, or 0), attribute and value.
 */
function winespring_product_colors( $product ) {
	static $cache = array();

	if ( ! $product || ! $product->is_type( 'variable' ) ) {
		return array();
	}

	$product_id = $product->get_id();

	if ( isset( $cache[ $product_id ] ) ) {
		return $cache[ $product_id ];
	}

	$colors = array();

	foreach ( $product->get_attributes() as $taxonomy => $attribute ) {
		if ( ! $attribute->is_taxonomy() || ! $attribute->get_variation() ) {
			continue;
		}

		foreach ( (array) $attribute->get_terms() as $term ) {
			$color = sanitize_hex_color( get_term_meta( $term->term_id, 'color', true ) );

			if ( $color ) {
				$colors[ $taxonomy . ':' . $term->slug ] = array(
					'name'      => $term->name,
					'color'     => $color,
					'image'     => 0,
					'attribute' => $taxonomy,
					'value'     => $term->slug,
				);
			}
		}
	}

	if ( $colors ) {
		foreach ( $product->get_visible_children() as $variation_id ) {
			$variation = wc_get_product( $variation_id );

			foreach ( $variation ? $variation->get_attributes() : array() as $taxonomy => $slug ) {
				$key = $taxonomy . ':' . $slug;

				// The first variation in a color that has a photo of its own.
				if ( isset( $colors[ $key ] ) && ! $colors[ $key ]['image'] ) {
					$colors[ $key ]['image'] = (int) $variation->get_image_id( 'edit' );
				}
			}
		}
	}

	$cache[ $product_id ] = array_values( $colors );

	return $cache[ $product_id ];
}

/**
 * Add each color's photo to product cards. The stylesheet shows the one whose
 * dot is selected; until then they are not displayed, so not downloaded either.
 *
 * @param string    $content Rendered block.
 * @param array     $parsed  Parsed block.
 * @param \WP_Block $block   Block instance.
 * @return string Block with the color photos.
 */
function winespring_product_color_images( $content, $parsed, $block ) {
	if ( empty( $parsed['attrs']['isDescendentOfQueryLoop'] ) || empty( $block->context['postId'] ) ) {
		return $content;
	}

	$images = '';

	foreach ( winespring_product_colors( wc_get_product( $block->context['postId'] ) ) as $index => $color ) {
		if ( $color['image'] ) {
			$images .= wp_get_attachment_image(
				$color['image'],
				'woocommerce_single',
				false,
				array(
					'class'   => 'winespring-color-image winespring-color-image--' . ( $index + 1 ),
					'loading' => 'lazy',
					'sizes'   => '(min-width: 1024px) 25vw, 50vw',
				)
			);
		}
	}

	if ( ! $images ) {
		return $content;
	}

	return preg_replace_callback(
		'/<img[^>]*data-testid="product-image"[^>]*>/',
		static function ( $matches ) use ( $images ) {
			return $matches[0] . $images;
		},
		$content,
		1
	);
}
add_filter( 'render_block_woocommerce/product-image', __NAMESPACE__ . '\winespring_product_color_images', 11, 3 );

/**
 * Show a product's colors as dots under the price on product cards. A color
 * with its own photo is a radio button that shows that photo on the card.
 *
 * @param string    $content Rendered block.
 * @param array     $parsed  Parsed block.
 * @param \WP_Block $block   Block instance.
 * @return string Block with color dots.
 */
function winespring_product_color_dots( $content, $parsed, $block ) {
	if ( empty( $parsed['attrs']['isDescendentOfQueryLoop'] ) || empty( $block->context['postId'] ) ) {
		return $content;
	}

	$product = wc_get_product( $block->context['postId'] );
	$colors  = winespring_product_colors( $product );

	if ( ! $colors ) {
		return $content;
	}

	$dots = '';
	$name = wp_unique_id( 'winespring-color-' ); // A product can be on the page twice.

	foreach ( $colors as $index => $color ) {
		$dot = '<span class="winespring-dots__dot" style="background-color:' . esc_attr( $color['color'] ) . '"></span><span class="screen-reader-text">' . esc_html( $color['name'] ) . '</span>';

		// The stylesheet has rules for the first eight photos.
		if ( $color['image'] && $index < 8 ) {
			// Aludra's quick view reads the attribute and value to start with the picked color.
			$dot = '<label title="' . esc_attr( $color['name'] ) . '"><input type="radio" name="' . esc_attr( $name ) . '" value="' . esc_attr( $color['value'] ) . '" data-attribute="' . esc_attr( wc_variation_attribute_name( $color['attribute'] ) ) . '">' . $dot . '</label>';
		}

		$dots .= '<li>' . $dot . '</li>';
	}

	/* translators: %s: product name. */
	$label = sprintf( __( 'Available colors: %s', 'winespring' ), $product->get_name() );

	return $content . '<ul class="winespring-dots" role="group" aria-label="' . esc_attr( $label ) . '">' . $dots . '</ul>';
}
add_filter( 'render_block_woocommerce/product-price', __NAMESPACE__ . '\winespring_product_color_dots', 10, 3 );

/**
 * Print the average rating and number of reviews beside the stars on product
 * cards. The stars already have a text alternative, so this is hidden from
 * screen readers.
 *
 * @param string    $content Rendered block; empty for a product without reviews.
 * @param array     $parsed  Parsed block.
 * @param \WP_Block $block   Block instance.
 * @return string Block with the figures.
 */
function winespring_product_card_rating( $content, $parsed, $block ) {
	if ( ! trim( $content ) || empty( $parsed['attrs']['isDescendentOfQueryLoop'] ) || empty( $block->context['postId'] ) ) {
		return $content;
	}

	$product = wc_get_product( $block->context['postId'] );

	if ( ! $product ) {
		return $content;
	}

	$figures = '<span class="winespring-card-rating" aria-hidden="true">' . esc_html( wc_format_decimal( $product->get_average_rating(), 1 ) . ' (' . $product->get_review_count() . ')' ) . '</span>';

	return preg_replace( '/<\/div>\s*$/', $figures . '</div>', $content, 1 );
}
add_filter( 'render_block_woocommerce/product-rating', __NAMESPACE__ . '\winespring_product_card_rating', 10, 3 );
