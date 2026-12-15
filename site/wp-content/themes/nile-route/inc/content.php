<?php
/** Journeys, destinations taxonomy, and dynamic homepage destination cards. */
if (!defined('ABSPATH')) {
	exit;
}

function nile_route_register_content(): void {
	register_post_type(
		'journey',
		[
			'labels'       => [
				'name'          => __('Journeys', 'nile-route'),
				'singular_name' => __('Journey', 'nile-route'),
				'add_new'       => __('Add Journey', 'nile-route'),
				'add_new_item'  => __('Add journey', 'nile-route'),
				'edit_item'     => __('Edit journey', 'nile-route'),
			],
			'public'       => true,
			'has_archive'  => 'journeys',
			'rewrite'      => ['slug' => 'journeys', 'with_front' => false],
			'menu_icon'    => 'dashicons-location-alt',
			'show_in_rest' => true,
			'supports'     => ['title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'custom-fields'],
			'taxonomies'   => ['destination'],
		]
	);
	register_taxonomy(
		'destination',
		['journey'],
		[
			'labels'       => [
				'name'          => __('Destinations', 'nile-route'),
				'singular_name' => __('Destination', 'nile-route'),
				'add_new_item'  => __('Add new destination', 'nile-route'),
				'edit_item'     => __('Edit destination', 'nile-route'),
			],
			'public'       => true,
			'hierarchical' => true,
			'show_in_rest' => true,
			'rewrite'      => ['slug' => 'destinations'],
		]
	);
}
add_action('init', 'nile_route_register_content');

function nile_route_flush_rewrite_on_switch(): void {
	nile_route_register_content();
	flush_rewrite_rules();
}
add_action('after_switch_theme', 'nile_route_flush_rewrite_on_switch');

function nile_route_enqueue_admin_media(string $hook): void {
	$screen = function_exists('get_current_screen') ? get_current_screen() : null;
	if (!$screen) {
		return;
	}
	$is_journey_edit     = in_array($hook, ['post.php', 'post-new.php'], true) && 'journey' === $screen->post_type;
	$is_destination_edit = in_array($hook, ['edit-tags.php', 'term.php'], true) && 'destination' === $screen->taxonomy;
	if (!$is_journey_edit && !$is_destination_edit) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_script(
		'nile-route-admin-media',
		get_template_directory_uri() . '/assets/js/admin-media.js',
		[],
		wp_get_theme()->get('Version'),
		true
	);
}
add_action('admin_enqueue_scripts', 'nile_route_enqueue_admin_media');

function nile_route_destination_add_field(): void {
	wp_nonce_field('nile_route_destination_meta', 'nile_route_destination_nonce');
	?>
	<div class="form-field">
		<label for="nile-destination-image"><?php esc_html_e('Destination card photo', 'nile-route'); ?></label>
		<div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap">
			<input type="url" id="nile-destination-image" name="nile_destination_image" value="" style="flex:1 1 220px">
			<button type="button" class="button" data-nile-media-pick="nile-destination-image" data-nile-media-preview="nile-destination-preview"><?php esc_html_e('Choose image', 'nile-route'); ?></button>
		</div>
		<img id="nile-destination-preview" src="" alt="" style="display:none;max-width:160px;height:auto;margin-top:8px;border:1px solid #dcdcde">
		<p class="description"><?php esc_html_e('Choose an image from the WordPress media library or paste an image URL.', 'nile-route'); ?></p>
	</div>
	<div class="form-field">
		<label for="nile-destination-url"><?php esc_html_e('Card link path or URL (optional)', 'nile-route'); ?></label>
		<input type="text" id="nile-destination-url" name="nile_destination_url" value="" placeholder="/luxor/">
		<p class="description"><?php esc_html_e('Leave empty to link directly to this destination’s journeys list.', 'nile-route'); ?></p>
	</div>
	<div class="form-field">
		<label for="nile-destination-order"><?php esc_html_e('Homepage display order', 'nile-route'); ?></label>
		<input type="number" id="nile-destination-order" name="nile_destination_order" value="10" min="1" max="999">
		<p class="description"><?php esc_html_e('Lower numbers appear first on the homepage.', 'nile-route'); ?></p>
	</div>
	<?php
}
add_action('destination_add_form_fields', 'nile_route_destination_add_field');

function nile_route_destination_edit_field(WP_Term $term): void {
	$image = (string) get_term_meta($term->term_id, '_nile_destination_image', true);
	$url   = (string) get_term_meta($term->term_id, '_nile_destination_url', true);
	$order = get_term_meta($term->term_id, '_nile_destination_order', true);
	$order = '' === $order ? 10 : absint($order);
	wp_nonce_field('nile_route_destination_meta', 'nile_route_destination_nonce');
	?>
	<tr class="form-field">
		<th scope="row"><label for="nile-destination-image"><?php esc_html_e('Destination card photo', 'nile-route'); ?></label></th>
		<td>
			<div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;max-width:600px">
				<input type="url" id="nile-destination-image" name="nile_destination_image" value="<?php echo esc_attr($image); ?>" class="regular-text" style="flex:1 1 260px">
				<button type="button" class="button" data-nile-media-pick="nile-destination-image" data-nile-media-preview="nile-destination-preview"><?php esc_html_e('Choose image', 'nile-route'); ?></button>
			</div>
			<img id="nile-destination-preview" src="<?php echo esc_url($image); ?>" alt="" style="<?php echo $image ? 'display:block;' : 'display:none;'; ?>max-width:200px;height:auto;margin-top:8px;border:1px solid #dcdcde">
			<p class="description"><?php esc_html_e('Choose an image from the WordPress media library or paste an image URL.', 'nile-route'); ?></p>
		</td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="nile-destination-url"><?php esc_html_e('Card link path or URL (optional)', 'nile-route'); ?></label></th>
		<td>
			<input type="text" id="nile-destination-url" name="nile_destination_url" value="<?php echo esc_attr($url); ?>" class="regular-text" placeholder="/luxor/">
			<p class="description"><?php esc_html_e('Optional custom URL or path (e.g. /luxor/ or /journeys/luxor-to-hurghada/). Leave blank for the automatic destination archive.', 'nile-route'); ?></p>
		</td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="nile-destination-order"><?php esc_html_e('Homepage display order', 'nile-route'); ?></label></th>
		<td>
			<input type="number" id="nile-destination-order" name="nile_destination_order" value="<?php echo esc_attr((string) $order); ?>" min="1" max="999" class="small-text">
			<p class="description"><?php esc_html_e('Lower numbers appear first on the homepage.', 'nile-route'); ?></p>
		</td>
	</tr>
	<?php
}
add_action('destination_edit_form_fields', 'nile_route_destination_edit_field');

function nile_route_save_destination_image(int $term_id): void {
	if (!isset($_POST['nile_route_destination_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nile_route_destination_nonce'])), 'nile_route_destination_meta') || !current_user_can('edit_term', $term_id)) {
		return;
	}
	if (isset($_POST['nile_destination_image'])) {
		update_term_meta($term_id, '_nile_destination_image', esc_url_raw(wp_unslash($_POST['nile_destination_image'])));
	}
	if (isset($_POST['nile_destination_url'])) {
		update_term_meta($term_id, '_nile_destination_url', sanitize_text_field(wp_unslash($_POST['nile_destination_url'])));
	}
	if (isset($_POST['nile_destination_order'])) {
		update_term_meta($term_id, '_nile_destination_order', max(1, absint($_POST['nile_destination_order'])));
	}
}
add_action('created_destination', 'nile_route_save_destination_image');
add_action('edited_destination', 'nile_route_save_destination_image');

function nile_route_destination_columns(array $columns): array {
	$new = [];
	foreach ($columns as $key => $label) {
		if ('name' === $key) {
			$new['nr_photo'] = __('Photo', 'nile-route');
		}
		$new[$key] = $label;
		if ('slug' === $key) {
			$new['nr_order'] = __('Order', 'nile-route');
		}
	}
	return $new;
}
add_filter('manage_edit-destination_columns', 'nile_route_destination_columns');

function nile_route_destination_column_content(string $content, string $column, int $term_id): string {
	if ('nr_photo' === $column) {
		$image = (string) get_term_meta($term_id, '_nile_destination_image', true);
		if (!$image) {
			$term     = get_term($term_id, 'destination');
			$defaults = nile_route_default_destination_fallbacks();
			if ($term instanceof WP_Term && isset($defaults[$term->slug])) {
				$image = get_template_directory_uri() . '/assets/images/' . $defaults[$term->slug]['image'];
			}
		}
		return $image ? '<img src="' . esc_url($image) . '" alt="" style="width:48px;height:36px;object-fit:cover;border-radius:3px">' : '—';
	}
	if ('nr_order' === $column) {
		$order = get_term_meta($term_id, '_nile_destination_order', true);
		return esc_html('' !== $order ? (string) absint($order) : '—');
	}
	return $content;
}
add_filter('manage_destination_custom_column', 'nile_route_destination_column_content', 10, 3);

function nile_route_default_destination_fallbacks(): array {
	return [
		'luxor'             => [
			'title' => 'Luxor',
			'copy'  => __('Temple mornings and the monuments of both banks.', 'nile-route'),
			'image' => 'karnak-synthetic.webp',
			'url'   => '/luxor/',
			'order' => 1,
		],
		'luxor-to-aswan'    => [
			'title' => 'Luxor to Aswan',
			'copy'  => __('A southbound road with optional stops at Esna, Edfu and Kom Ombo.', 'nile-route'),
			'image' => 'philae-synthetic.webp',
			'url'   => '/journeys/luxor-to-aswan-via-edfu-kom-ombo/',
			'order' => 2,
		],
		'aswan'             => [
			'title' => 'Aswan',
			'copy'  => __('A river city, with journeys to Philae and Abu Simbel.', 'nile-route'),
			'image' => 'philae-synthetic.webp',
			'url'   => '/aswan/',
			'order' => 3,
		],
		'luxor-to-hurghada' => [
			'title' => 'Luxor to Hurghada',
			'copy'  => __('Travel east with an optional visit to Dendera Temple.', 'nile-route'),
			'image' => 'red-sea-synthetic.webp',
			'url'   => '/journeys/luxor-to-hurghada/',
			'order' => 4,
		],
	];
}

function nile_route_homepage_destinations(): array {
	$defaults  = nile_route_default_destination_fallbacks();
	$asset_uri = get_template_directory_uri() . '/assets/images/';
	$terms     = get_terms(['taxonomy' => 'destination', 'hide_empty' => false]);
	$cards     = [];

	if (!is_wp_error($terms) && !empty($terms)) {
		usort(
			$terms,
			static function (WP_Term $a, WP_Term $b) use ($defaults): int {
				$oa = get_term_meta($a->term_id, '_nile_destination_order', true);
				$ob = get_term_meta($b->term_id, '_nile_destination_order', true);
				$va = '' !== $oa ? (int) $oa : ($defaults[$a->slug]['order'] ?? 100);
				$vb = '' !== $ob ? (int) $ob : ($defaults[$b->slug]['order'] ?? 100);
				if ($va !== $vb) {
					return $va <=> $vb;
				}
				return $a->term_id <=> $b->term_id;
			}
		);

		foreach ($terms as $index => $term) {
			$fallback     = $defaults[$term->slug] ?? null;
			$term_image   = (string) get_term_meta($term->term_id, '_nile_destination_image', true);
			$term_copy    = trim(wp_strip_all_tags((string) $term->description));
			$custom_url   = trim((string) get_term_meta($term->term_id, '_nile_destination_url', true));
			$term_link    = get_term_link($term);
			$resolved_url = '';
			if ('' !== $custom_url) {
				$resolved_url = nile_route_resolve_url($custom_url);
			} elseif ($fallback) {
				$resolved_url = home_url($fallback['url']);
			} elseif (!is_wp_error($term_link)) {
				$resolved_url = $term_link;
			} else {
				$resolved_url = home_url('/journeys/');
			}

			$default_img = $fallback ? $asset_uri . $fallback['image'] : $asset_uri . 'nile-river-synthetic.webp';
			$cards[]     = [
				'number'       => sprintf('%02d', $index + 1),
				'title'        => $term->name,
				'copy'         => '' !== $term_copy ? $term_copy : ($fallback['copy'] ?? __('Private transportation and custom stops tailored to your schedule.', 'nile-route')),
				'image'        => '' !== $term_image ? $term_image : $default_img,
				'url'          => $resolved_url,
				'illustrative' => '' === $term_image,
			];
		}
		return $cards;
	}

	$index = 0;
	foreach ($defaults as $item) {
		$index++;
		$cards[] = [
			'number'       => sprintf('%02d', $index),
			'title'        => $item['title'],
			'copy'         => $item['copy'],
			'image'        => $asset_uri . $item['image'],
			'url'          => home_url($item['url']),
			'illustrative' => true,
		];
	}
	return $cards;
}

function nile_route_seed_default_destinations_if_empty(): bool {
	$existing = get_terms(['taxonomy' => 'destination', 'hide_empty' => false, 'fields' => 'ids']);
	if (!is_wp_error($existing) && !empty($existing)) {
		return false;
	}
	$defaults = nile_route_default_destination_fallbacks();
	foreach ($defaults as $slug => $item) {
		$term = get_term_by('slug', $slug, 'destination');
		if (!$term) {
			$res = wp_insert_term(
				$item['title'],
				'destination',
				[
					'slug'        => $slug,
					'description' => $item['copy'],
				]
			);
			if (is_wp_error($res)) {
				continue;
			}
			$term_id = (int) $res['term_id'];
		} else {
			$term_id = (int) $term->term_id;
		}
		if ('' === (string) get_term_meta($term_id, '_nile_destination_url', true)) {
			update_term_meta($term_id, '_nile_destination_url', $item['url']);
		}
		if ('' === (string) get_term_meta($term_id, '_nile_destination_order', true)) {
			update_term_meta($term_id, '_nile_destination_order', $item['order']);
		}
	}

	$slug_map = [
		'luxor-east-and-west-bank'         => 'luxor',
		'nile-sunset-cruise-in-luxor'      => 'luxor',
		'luxor-hot-air-balloon-ride'       => 'luxor',
		'luxor-to-aswan-via-edfu-kom-ombo' => 'luxor-to-aswan',
		'aswan-and-abu-simbel'             => 'aswan',
		'luxor-to-hurghada'                => 'luxor-to-hurghada',
	];
	foreach ($slug_map as $journey_slug => $dest_slug) {
		$post = get_page_by_path($journey_slug, OBJECT, 'journey');
		$term = get_term_by('slug', $dest_slug, 'destination');
		if ($post && $term && empty(wp_get_object_terms($post->ID, 'destination', ['fields' => 'ids']))) {
			wp_set_object_terms($post->ID, [(int) $term->term_id], 'destination');
		}
	}
	return true;
}

