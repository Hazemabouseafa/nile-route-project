<?php
/** Site settings and live preview edit triggers in Appearance > Customize. */
if (!defined('ABSPATH')) {
	exit;
}

function nile_route_customize_register(WP_Customize_Manager $customize): void {
	$customize->add_panel(
		'nile_route_controls',
		[
			'title'       => __('Nile Route — Site design & content', 'nile-route'),
			'priority'    => 28,
			'description' => __('Edit every section of the Nile Route website: header, hero, story, destinations, map, services, journeys, reviews, booking CTA, footer, colors and typography.', 'nile-route'),
		]
	);

	// 1. Header, Navigation & Footer Contact
	$customize->add_section(
		'nile_route_header_footer',
		[
			'title'       => __('Header, contact & footer', 'nile-route'),
			'panel'       => 'nile_route_controls',
			'priority'    => 10,
			'description' => __('Control top navigation button, mobile menu tagline, phone, WhatsApp, email and footer copyright.', 'nile-route'),
		]
	);

	// 2. Hero Section
	$customize->add_section(
		'nile_route_hero',
		[
			'title'       => __('Homepage — Hero banner', 'nile-route'),
			'panel'       => 'nile_route_controls',
			'priority'    => 15,
			'description' => __('Edit the opening headline, supporting text, background photo, coordinates and hero buttons.', 'nile-route'),
		]
	);

	// 3. Story Section
	$customize->add_section(
		'nile_route_story',
		[
			'title'       => __('Homepage — Story section', 'nile-route'),
			'panel'       => 'nile_route_controls',
			'priority'    => 20,
			'description' => __('Edit the editorial story copy, photo, caption and aside callout.', 'nile-route'),
		]
	);

	// 4. Destinations & Nile Map
	$customize->add_section(
		'nile_route_destinations_section',
		[
			'title'       => __('Homepage — Destinations & map', 'nile-route'),
			'panel'       => 'nile_route_controls',
			'priority'    => 25,
			'description' => __('Edit the Destinations header and Nile Route map section. Add or edit individual destination cards under Journeys → Destinations.', 'nile-route'),
		]
	);

	// 5. Services & Featured Journeys
	$customize->add_section(
		'nile_route_services_section',
		[
			'title'       => __('Homepage — Services & journeys', 'nile-route'),
			'panel'       => 'nile_route_controls',
			'priority'    => 30,
			'description' => __('Edit service bullet points, section photo, disclaimer and featured journeys display count.', 'nile-route'),
		]
	);

	// 6. Reviews, Feedback, Booking & Archive
	$customize->add_section(
		'nile_route_reviews_booking',
		[
			'title'       => __('Reviews, booking CTA & archive', 'nile-route'),
			'panel'       => 'nile_route_controls',
			'priority'    => 35,
			'description' => __('Edit reviews headings, customer feedback form labels, homepage booking banner and All Journeys archive header.', 'nile-route'),
		]
	);

	// Keep legacy section ID registered for backward compatibility (hidden if empty, or mapped cleanly).
	$settings = [
		// Header & Footer
		'nile_route_header_cta_label'     => ['section' => 'nile_route_header_footer', 'type' => 'text', 'label' => __('Header button text', 'nile-route'), 'default' => __('Book your journey', 'nile-route')],
		'nile_route_header_cta_url'       => ['section' => 'nile_route_header_footer', 'type' => 'text', 'label' => __('Header button path or URL', 'nile-route'), 'default' => '/booking/'],
		'nile_route_header_locations'     => ['section' => 'nile_route_header_footer', 'type' => 'text', 'label' => __('Mobile menu locations line', 'nile-route'), 'default' => 'Luxor · Aswan · Hurghada'],
		'nile_route_phone'                => ['section' => 'nile_route_header_footer', 'type' => 'text', 'label' => __('Telephone (international format)', 'nile-route'), 'default' => '+201008942985'],
		'nile_route_whatsapp'             => ['section' => 'nile_route_header_footer', 'type' => 'text', 'label' => __('WhatsApp number (digits only, international)', 'nile-route'), 'default' => '201008942985'],
		'nile_route_email'                => ['section' => 'nile_route_header_footer', 'type' => 'text', 'label' => __('Contact email', 'nile-route'), 'default' => ''],
		'nile_route_footer_tagline'       => ['section' => 'nile_route_header_footer', 'type' => 'text', 'label' => __('Footer tagline', 'nile-route'), 'default' => __('Your Journey Through Timeless Egypt.', 'nile-route')],
		'nile_route_footer_copyright'     => ['section' => 'nile_route_header_footer', 'type' => 'text', 'label' => __('Footer brand copyright name', 'nile-route'), 'default' => 'Nile Route Transfers'],

		// Hero
		'nile_route_hero_title'           => ['section' => 'nile_route_hero', 'type' => 'textarea', 'label' => __('Hero headline (one line per row)', 'nile-route'), 'default' => "Beyond\nThe Ordinary.\nInto Egypt."],
		'nile_route_hero_copy'            => ['section' => 'nile_route_hero', 'type' => 'textarea', 'label' => __('Hero supporting text', 'nile-route'), 'default' => __('Discover the timeless beauty of Luxor, Aswan and beyond with personalized private transportation.', 'nile-route')],
		'nile_route_hero_image'           => ['section' => 'nile_route_hero', 'type' => 'image', 'label' => __('Hero background photo', 'nile-route'), 'default' => ''],
		'nile_route_hero_image_alt'       => ['section' => 'nile_route_hero', 'type' => 'text', 'label' => __('Hero image description (alt text)', 'nile-route'), 'default' => __('Illustrative Nile landscape at sunset', 'nile-route')],
		'nile_route_hero_cta_label'       => ['section' => 'nile_route_hero', 'type' => 'text', 'label' => __('Primary button text', 'nile-route'), 'default' => __('Plan your journey', 'nile-route')],
		'nile_route_hero_cta_url'         => ['section' => 'nile_route_hero', 'type' => 'text', 'label' => __('Primary button link or #anchor', 'nile-route'), 'default' => '#journey-form'],
		'nile_route_hero_secondary_label' => ['section' => 'nile_route_hero', 'type' => 'text', 'label' => __('Secondary link text', 'nile-route'), 'default' => __('Explore destinations', 'nile-route')],
		'nile_route_hero_secondary_url'   => ['section' => 'nile_route_hero', 'type' => 'text', 'label' => __('Secondary link or #anchor', 'nile-route'), 'default' => '#destinations'],
		'nile_route_hero_coordinates'     => ['section' => 'nile_route_hero', 'type' => 'textarea', 'label' => __('Bottom coordinates label', 'nile-route'), 'default' => "25°41′N 32°38′E\nLuxor, Egypt"],
		'nile_route_hero_scroll_note'     => ['section' => 'nile_route_hero', 'type' => 'text', 'label' => __('Scroll hint label', 'nile-route'), 'default' => __('Scroll to discover', 'nile-route')],

		// Story
		'nile_route_story_side_note'      => ['section' => 'nile_route_story', 'type' => 'text', 'label' => __('Left column note', 'nile-route'), 'default' => 'Luxor · Aswan · The Red Sea'],
		'nile_route_story_eyebrow'        => ['section' => 'nile_route_story', 'type' => 'text', 'label' => __('Story eyebrow', 'nile-route'), 'default' => __('A journey through time', 'nile-route')],
		'nile_route_story_headline'       => ['section' => 'nile_route_story', 'type' => 'textarea', 'label' => __('Story headline', 'nile-route'), 'default' => __('Egypt Is Not Just A Destination. It’s A Journey Through Time.', 'nile-route')],
		'nile_route_story_copy'           => ['section' => 'nile_route_story', 'type' => 'textarea', 'label' => __('Story paragraph', 'nile-route'), 'default' => __('Move between monumental temples, river towns and open desert at your own pace. Nile Route arranges private transportation for sightseeing and journeys between Egypt’s southern landmarks.', 'nile-route')],
		'nile_route_story_image'          => ['section' => 'nile_route_story', 'type' => 'image', 'label' => __('Story section photo', 'nile-route'), 'default' => ''],
		'nile_route_story_image_caption'  => ['section' => 'nile_route_story', 'type' => 'text', 'label' => __('Story photo caption', 'nile-route'), 'default' => 'Karnak Temple'],
		'nile_route_story_image_alt'      => ['section' => 'nile_route_story', 'type' => 'text', 'label' => __('Story photo alt description', 'nile-route'), 'default' => __('A view of Karnak Temple', 'nile-route')],
		'nile_route_story_aside_eyebrow'  => ['section' => 'nile_route_story', 'type' => 'text', 'label' => __('Aside eyebrow', 'nile-route'), 'default' => __('A quieter way to see more', 'nile-route')],
		'nile_route_story_aside_copy'     => ['section' => 'nile_route_story', 'type' => 'textarea', 'label' => __('Aside paragraph', 'nile-route'), 'default' => __('Plan the route around the places that matter to you, with room for the unexpected along the way.', 'nile-route')],
		'nile_route_story_aside_cta'      => ['section' => 'nile_route_story', 'type' => 'text', 'label' => __('Aside link label', 'nile-route'), 'default' => __('The Nile Route approach', 'nile-route')],

		// Destinations & Route Map
		'nile_route_destinations_eyebrow'    => ['section' => 'nile_route_destinations_section', 'type' => 'text', 'label' => __('Destinations eyebrow', 'nile-route'), 'default' => __('Landmarks & open roads', 'nile-route')],
		'nile_route_destinations_title'      => ['section' => 'nile_route_destinations_section', 'type' => 'text', 'label' => __('Destinations section title', 'nile-route'), 'default' => __('Choose your horizon.', 'nile-route')],
		'nile_route_destinations_all_label'  => ['section' => 'nile_route_destinations_section', 'type' => 'text', 'label' => __('Header “View all” link text', 'nile-route'), 'default' => __('View all journeys', 'nile-route')],
		'nile_route_destinations_card_label' => ['section' => 'nile_route_destinations_section', 'type' => 'text', 'label' => __('Card link text', 'nile-route'), 'default' => __('Explore journey', 'nile-route')],
		'nile_route_route_eyebrow'           => ['section' => 'nile_route_destinations_section', 'type' => 'text', 'label' => __('Route map eyebrow', 'nile-route'), 'default' => __('The Nile route', 'nile-route')],
		'nile_route_route_title'             => ['section' => 'nile_route_destinations_section', 'type' => 'text', 'label' => __('Route map headline', 'nile-route'), 'default' => __('Many ways south. One river.', 'nile-route')],
		'nile_route_route_copy'              => ['section' => 'nile_route_destinations_section', 'type' => 'textarea', 'label' => __('Route map text', 'nile-route'), 'default' => __('Trace a path from Luxor to Aswan, with the option to pause at the temples and towns along the way. This illustration is a storytelling map, not a navigation tool.', 'nile-route')],
		'nile_route_route_cta_label'         => ['section' => 'nile_route_destinations_section', 'type' => 'text', 'label' => __('Route map button text', 'nile-route'), 'default' => __('Private transfers', 'nile-route')],

		// Services & Featured Journeys
		'nile_route_service_eyebrow'    => ['section' => 'nile_route_services_section', 'type' => 'text', 'label' => __('Services eyebrow', 'nile-route'), 'default' => __('Travel your way', 'nile-route')],
		'nile_route_service_title'      => ['section' => 'nile_route_services_section', 'type' => 'text', 'label' => __('Services section title', 'nile-route'), 'default' => __('The freedom to take the long look.', 'nile-route')],
		'nile_route_service_copy'       => ['section' => 'nile_route_services_section', 'type' => 'textarea', 'label' => __('Services section text', 'nile-route'), 'default' => __('Private transportation for sightseeing and intercity journeys, planned around your chosen stops and pickup.', 'nile-route')],
		'nile_route_service_image'      => ['section' => 'nile_route_services_section', 'type' => 'image', 'label' => __('Services section photo', 'nile-route'), 'default' => ''],
		'nile_route_service_points'     => ['section' => 'nile_route_services_section', 'type' => 'textarea', 'label' => __('Service bullet points (one per line)', 'nile-route'), 'default' => "Private transportation\nPersonalized itineraries\nDirect communication\nFlexible journey planning"],
		'nile_route_service_disclaimer' => ['section' => 'nile_route_services_section', 'type' => 'textarea', 'label' => __('Services note / disclaimer', 'nile-route'), 'default' => __('Tour guides, entry tickets and other services are not included unless confirmed in your quote.', 'nile-route')],
		'nile_route_service_cta_label'  => ['section' => 'nile_route_services_section', 'type' => 'text', 'label' => __('Services link label', 'nile-route'), 'default' => __('About private transfers', 'nile-route')],
		'nile_route_journeys_eyebrow'   => ['section' => 'nile_route_services_section', 'type' => 'text', 'label' => __('Featured journeys eyebrow', 'nile-route'), 'default' => __('Made for your itinerary', 'nile-route')],
		'nile_route_journeys_title'     => ['section' => 'nile_route_services_section', 'type' => 'text', 'label' => __('Featured journeys title', 'nile-route'), 'default' => __('Journeys worth the detour.', 'nile-route')],

		// Reviews, Booking & Archive
		'nile_route_reviews_title'     => ['section' => 'nile_route_reviews_booking', 'type' => 'text', 'label' => __('Reviews section title', 'nile-route'), 'default' => __('Guest notes from the road.', 'nile-route')],
		'nile_route_reviews_copy'      => ['section' => 'nile_route_reviews_booking', 'type' => 'textarea', 'label' => __('Reviews introduction', 'nile-route'), 'default' => __('Read feedback from travelers who have shared their experience with Nile Route.', 'nile-route')],
		'nile_route_reviews_cta_label' => ['section' => 'nile_route_reviews_booking', 'type' => 'text', 'label' => __('“Write a review” link label', 'nile-route'), 'default' => __('Write a review', 'nile-route')],
		'nile_route_feedback_title'    => ['section' => 'nile_route_reviews_booking', 'type' => 'text', 'label' => __('Feedback form title', 'nile-route'), 'default' => __('Share your experience.', 'nile-route')],
		'nile_route_feedback_note'     => ['section' => 'nile_route_reviews_booking', 'type' => 'textarea', 'label' => __('Feedback form notice text', 'nile-route'), 'default' => __('Your review is published on this website as soon as you submit it. Your name, rating and review will be visible to visitors. Please do not include private contact details.', 'nile-route')],
		'nile_route_feedback_button'   => ['section' => 'nile_route_reviews_booking', 'type' => 'text', 'label' => __('Feedback submit button text', 'nile-route'), 'default' => __('Publish review', 'nile-route')],
		'nile_route_booking_eyebrow'   => ['section' => 'nile_route_reviews_booking', 'type' => 'text', 'label' => __('Booking CTA eyebrow', 'nile-route'), 'default' => __('Start with a conversation', 'nile-route')],
		'nile_route_booking_title'     => ['section' => 'nile_route_reviews_booking', 'type' => 'text', 'label' => __('Booking CTA title', 'nile-route'), 'default' => __('Your next journey starts here.', 'nile-route')],
		'nile_route_booking_copy'      => ['section' => 'nile_route_reviews_booking', 'type' => 'textarea', 'label' => __('Booking CTA description', 'nile-route'), 'default' => __('Tell us where you would like to go. We’ll help shape the route and provide a quote.', 'nile-route')],
		'nile_route_booking_button'    => ['section' => 'nile_route_reviews_booking', 'type' => 'text', 'label' => __('Booking CTA button text', 'nile-route'), 'default' => __('Request a quote', 'nile-route')],
		'nile_route_booking_url'       => ['section' => 'nile_route_reviews_booking', 'type' => 'text', 'label' => __('Booking CTA path or URL', 'nile-route'), 'default' => '/booking/'],
		'nile_route_archive_eyebrow'   => ['section' => 'nile_route_reviews_booking', 'type' => 'text', 'label' => __('All Journeys page eyebrow', 'nile-route'), 'default' => 'Luxor · Aswan · Hurghada'],
		'nile_route_archive_title'     => ['section' => 'nile_route_reviews_booking', 'type' => 'text', 'label' => __('All Journeys page title', 'nile-route'), 'default' => __('Journeys through Egypt.', 'nile-route')],
		'nile_route_archive_copy'      => ['section' => 'nile_route_reviews_booking', 'type' => 'textarea', 'label' => __('All Journeys page description', 'nile-route'), 'default' => __('Private transportation for the landmarks, river towns and routes you want to explore. Request a quote for your preferred itinerary.', 'nile-route')],
	];

	foreach ($settings as $id => $config) {
		$type     = $config['type'];
		$sanitize = 'sanitize_text_field';
		if ('image' === $type) {
			$sanitize = 'esc_url_raw';
		} elseif ('textarea' === $type) {
			$sanitize = 'sanitize_textarea_field';
		}
		$customize->add_setting(
			$id,
			[
				'default'           => $config['default'],
				'sanitize_callback' => $sanitize,
				'transport'         => 'refresh',
			]
		);
		if ('image' === $type) {
			$customize->add_control(
				new WP_Customize_Image_Control(
					$customize,
					$id,
					[
						'section' => $config['section'],
						'label'   => $config['label'],
					]
				)
			);
		} else {
			$customize->add_control(
				$id,
				[
					'section' => $config['section'],
					'label'   => $config['label'],
					'type'    => 'textarea' === $type ? 'textarea' : 'text',
				]
			);
		}
	}

	// Number of featured journeys on homepage (-1 = all featured journeys)
	$customize->add_setting(
		'nile_route_featured_count',
		[
			'default'           => '-1',
			'sanitize_callback' => static function ($value) {
				$allowed = ['-1', '4', '6', '8', '12'];
				return in_array((string) $value, $allowed, true) ? (string) $value : '-1';
			},
			'transport'         => 'refresh',
		]
	);
	$customize->add_control(
		'nile_route_featured_count',
		[
			'label'   => __('Featured journeys shown on homepage', 'nile-route'),
			'section' => 'nile_route_services_section',
			'type'    => 'select',
			'choices' => [
				'-1' => __('Show all featured journeys', 'nile-route'),
				'4'  => __('Up to 4 journeys', 'nile-route'),
				'6'  => __('Up to 6 journeys', 'nile-route'),
				'8'  => __('Up to 8 journeys', 'nile-route'),
				'12' => __('Up to 12 journeys', 'nile-route'),
			],
		]
	);

	// Colors, Typography & Layout
	$customize->add_section(
		'nile_route_design',
		[
			'title'       => __('Colors, type & layout', 'nile-route'),
			'panel'       => 'nile_route_controls',
			'priority'    => 40,
			'description' => __('These controls update site-wide design tokens. Site Identity, Menus and Additional CSS are standard WordPress tools.', 'nile-route'),
		]
	);
	$colors = [
		'nile_route_color_nile'  => [__('Deep Nile', 'nile-route'), '#102d32'],
		'nile_route_color_gold'  => [__('Egyptian gold', 'nile-route'), '#c9a45c'],
		'nile_route_color_sand'  => [__('Desert sand', 'nile-route'), '#d8c3a5'],
		'nile_route_color_ivory' => [__('Warm ivory', 'nile-route'), '#f7f3ea'],
	];
	foreach ($colors as $id => [$label, $default]) {
		$customize->add_setting(
			$id,
			[
				'default'           => $default,
				'sanitize_callback' => 'sanitize_hex_color',
				'transport'         => 'refresh',
			]
		);
		$customize->add_control(
			new WP_Customize_Color_Control(
				$customize,
				$id,
				[
					'label'   => $label,
					'section' => 'nile_route_design',
				]
			)
		);
	}
	$customize->add_setting(
		'nile_route_font_pair',
		[
			'default'           => 'editorial',
			'sanitize_callback' => static function ($value) {
				return in_array($value, ['editorial', 'classic', 'clean'], true) ? $value : 'editorial';
			},
			'transport'         => 'refresh',
		]
	);
	$customize->add_control(
		'nile_route_font_pair',
		[
			'label'   => __('Typography style', 'nile-route'),
			'section' => 'nile_route_design',
			'type'    => 'select',
			'choices' => [
				'editorial' => __('Egyptian editorial', 'nile-route'),
				'classic'   => __('Classic serif', 'nile-route'),
				'clean'     => __('Clean sans serif', 'nile-route'),
			],
		]
	);
	$customize->add_setting(
		'nile_route_content_width',
		[
			'default'           => 1360,
			'sanitize_callback' => static function ($value) {
				$value = absint($value);
				return in_array($value, [1120, 1240, 1360, 1480], true) ? $value : 1360;
			},
			'transport'         => 'refresh',
		]
	);
	$customize->add_control(
		'nile_route_content_width',
		[
			'label'   => __('Page content width', 'nile-route'),
			'section' => 'nile_route_design',
			'type'    => 'select',
			'choices' => [
				1120 => 'Compact · 1120px',
				1240 => 'Balanced · 1240px',
				1360 => 'Wide · 1360px',
				1480 => 'Extra wide · 1480px',
			],
		]
	);
	$customize->add_setting(
		'nile_route_hero_height',
		[
			'default'           => '920px',
			'sanitize_callback' => static function ($value) {
				return in_array($value, ['760px', '840px', '920px'], true) ? $value : '920px';
			},
			'transport'         => 'refresh',
		]
	);
	$customize->add_control(
		'nile_route_hero_height',
		[
			'label'   => __('Hero height', 'nile-route'),
			'section' => 'nile_route_design',
			'type'    => 'select',
			'choices' => [
				'760px' => __('Short', 'nile-route'),
				'840px' => __('Medium', 'nile-route'),
				'920px' => __('Tall', 'nile-route'),
			],
		]
	);
	$customize->add_setting(
		'nile_route_hero_shade',
		[
			'default'           => 'medium',
			'sanitize_callback' => static function ($value) {
				return in_array($value, ['soft', 'medium', 'dramatic'], true) ? $value : 'medium';
			},
			'transport'         => 'refresh',
		]
	);
	$customize->add_control(
		'nile_route_hero_shade',
		[
			'label'   => __('Hero image overlay', 'nile-route'),
			'section' => 'nile_route_design',
			'type'    => 'select',
			'choices' => [
				'soft'     => __('Soft', 'nile-route'),
				'medium'   => __('Balanced', 'nile-route'),
				'dramatic' => __('Dramatic', 'nile-route'),
			],
		]
	);

	// Add Customizer selective refresh pencil icons directly on every frontend section.
	if (isset($customize->selective_refresh)) {
		$partials = [
			'nile_route_header_cta_label'     => '.nav-cta',
			'nile_route_hero_title'           => '#hero-title',
			'nile_route_story_headline'       => '#story-title',
			'nile_route_destinations_title'   => '#destinations-title',
			'nile_route_route_title'          => '#route-title',
			'nile_route_service_title'        => '#service-title',
			'nile_route_journeys_title'       => '#journeys-title',
			'nile_route_reviews_title'        => '#reviews-title',
			'nile_route_booking_title'        => '#journey-form h2',
			'nile_route_footer_tagline'       => '.footer-top p',
		];
		foreach ($partials as $setting_id => $selector) {
			$customize->selective_refresh->add_partial(
				$setting_id,
				[
					'selector'        => $selector,
					'render_callback' => static function () use ($setting_id) {
						return esc_html((string) get_theme_mod($setting_id));
					},
				]
			);
		}
	}
}
add_action('customize_register', 'nile_route_customize_register');
