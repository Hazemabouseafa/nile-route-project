<?php
/** Journey editorial fields and admin table columns. */
if (!defined('ABSPATH')) {
	exit;
}

function nile_route_add_journey_meta_box(): void {
	add_meta_box(
		'nile-journey-details',
		__('Journey / Program details', 'nile-route'),
		'nile_route_journey_meta_box',
		'journey',
		'normal',
		'high'
	);
}
add_action('add_meta_boxes', 'nile_route_add_journey_meta_box');

function nile_route_journey_meta_box(WP_Post $post): void {
	wp_nonce_field('nile_route_save_journey', 'nile_route_journey_nonce');
	$fields = [
		'_nile_hero_image'       => __('Hero banner image URL (optional — Featured Image also works)', 'nile-route'),
		'_nile_duration'         => __('Duration (optional, e.g. Full day · 6–8 hours)', 'nile-route'),
		'_nile_pickup'           => __('Pickup information', 'nile-route'),
		'_nile_stops'            => __('Sightseeing stops (one per line)', 'nile-route'),
		'_nile_itinerary'        => __('Journey itinerary (one step per line)', 'nile-route'),
		'_nile_gallery'          => __('Gallery image URLs (one per line)', 'nile-route'),
		'_nile_whatsapp_message' => __('WhatsApp inquiry message (optional)', 'nile-route'),
		'_nile_seo_title'        => __('SEO title (optional)', 'nile-route'),
		'_nile_seo_description'  => __('Meta description (optional)', 'nile-route'),
	];
	echo '<div style="display:grid;grid-template-columns:minmax(180px,1fr) 2fr;gap:12px;align-items:start">';
	foreach ($fields as $key => $label) {
		$value = (string) get_post_meta($post->ID, $key, true);
		$multi = in_array($key, ['_nile_stops', '_nile_itinerary', '_nile_gallery'], true);
		printf('<label for="%1$s"><strong>%2$s</strong></label>', esc_attr($key), esc_html($label));
		if ('_nile_hero_image' === $key) {
			echo '<div><div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">';
			printf('<input id="%1$s" name="%1$s" type="url" value="%2$s" style="flex:1 1 240px">', esc_attr($key), esc_attr($value));
			printf(
				'<button type="button" class="button" data-nile-media-pick="%1$s" data-nile-media-preview="nile-journey-hero-preview">%2$s</button>',
				esc_attr($key),
				esc_html__('Choose image', 'nile-route')
			);
			echo '</div>';
			printf(
				'<img id="nile-journey-hero-preview" src="%1$s" alt="" style="%2$smax-width:220px;height:auto;margin-top:8px;border:1px solid #dcdcde">',
				esc_url($value),
				$value ? 'display:block;' : 'display:none;'
			);
			echo '</div>';
		} elseif ('_nile_gallery' === $key) {
			echo '<div>';
			printf('<textarea id="%1$s" name="%1$s" rows="4" style="width:100%%">%2$s</textarea>', esc_attr($key), esc_textarea($value));
			printf(
				'<p style="margin:6px 0 0"><button type="button" class="button" data-nile-media-pick="%1$s" data-nile-media-mode="append">%2$s</button></p>',
				esc_attr($key),
				esc_html__('Add gallery images', 'nile-route')
			);
			echo '</div>';
		} elseif ($multi) {
			printf('<textarea id="%1$s" name="%1$s" rows="4" style="width:100%%">%2$s</textarea>', esc_attr($key), esc_textarea($value));
		} else {
			printf('<input id="%1$s" name="%1$s" type="text" value="%2$s" style="width:100%%">', esc_attr($key), esc_attr($value));
		}
	}
	echo '</div>';
	echo '<p style="margin-top:14px;padding-top:12px;border-top:1px solid #dcdcde"><label><input type="checkbox" name="_nile_featured" value="1" ' . checked(get_post_meta($post->ID, '_nile_featured', true), '1', false) . '> <strong>' . esc_html__('Feature this journey on the homepage', 'nile-route') . '</strong></label></p>';
}

function nile_route_save_journey_meta(int $post_id): void {
	if (!isset($_POST['nile_route_journey_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nile_route_journey_nonce'])), 'nile_route_save_journey')) {
		return;
	}
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
		return;
	}
	if (!current_user_can('edit_post', $post_id) || 'journey' !== get_post_type($post_id)) {
		return;
	}
	$plain     = ['_nile_hero_image', '_nile_duration', '_nile_pickup', '_nile_whatsapp_message', '_nile_seo_title', '_nile_seo_description'];
	$multiline = ['_nile_stops', '_nile_itinerary', '_nile_gallery'];
	foreach ($plain as $key) {
		if (isset($_POST[$key])) {
			$value = '_nile_hero_image' === $key ? esc_url_raw(wp_unslash($_POST[$key])) : sanitize_text_field(wp_unslash($_POST[$key]));
			update_post_meta($post_id, $key, $value);
		}
	}
	foreach ($multiline as $key) {
		if (isset($_POST[$key])) {
			update_post_meta($post_id, $key, sanitize_textarea_field(wp_unslash($_POST[$key])));
		}
	}
	update_post_meta($post_id, '_nile_featured', isset($_POST['_nile_featured']) ? '1' : '0');
}
add_action('save_post', 'nile_route_save_journey_meta');

function nile_route_journey_columns(array $columns): array {
	return [
		'cb'                   => $columns['cb'] ?? '<input type="checkbox">',
		'nr_thumb'             => __('Photo', 'nile-route'),
		'title'                => __('Journey / Program', 'nile-route'),
		'taxonomy-destination' => __('Destinations', 'nile-route'),
		'nr_duration'          => __('Duration', 'nile-route'),
		'nr_featured'          => __('Homepage', 'nile-route'),
		'date'                 => $columns['date'] ?? __('Date', 'nile-route'),
	];
}
add_filter('manage_journey_posts_columns', 'nile_route_journey_columns');

function nile_route_journey_column_content(string $column, int $post_id): void {
	if ('nr_thumb' === $column) {
		$hero = (string) get_post_meta($post_id, '_nile_hero_image', true);
		if (has_post_thumbnail($post_id)) {
			echo get_the_post_thumbnail($post_id, [56, 42], ['style' => 'width:56px;height:42px;object-fit:cover;border-radius:3px']);
		} elseif ($hero) {
			echo '<img src="' . esc_url($hero) . '" alt="" style="width:56px;height:42px;object-fit:cover;border-radius:3px">';
		} else {
			echo '—';
		}
	} elseif ('nr_duration' === $column) {
		$dur = (string) get_post_meta($post_id, '_nile_duration', true);
		echo $dur ? esc_html($dur) : '—';
	} elseif ('nr_featured' === $column) {
		$featured = '1' === get_post_meta($post_id, '_nile_featured', true);
		echo $featured
			? '<span style="display:inline-block;padding:2px 8px;border-radius:99px;background:#102d32;color:#f7f3ea;font-size:11px;font-weight:600">' . esc_html__('Featured', 'nile-route') . '</span>'
			: '<span style="color:#646970">' . esc_html__('Standard', 'nile-route') . '</span>';
	}
}
add_action('manage_journey_posts_custom_column', 'nile_route_journey_column_content', 10, 2);
