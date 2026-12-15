<?php
/** Nile Route Overview hub, WordPress Dashboard widget, and Admin Bar shortcuts. */
if (!defined('ABSPATH')) {
	exit;
}

function nile_route_admin_menu(): void {
	add_menu_page(
		__('Nile Route Overview', 'nile-route'),
		__('Nile Route', 'nile-route'),
		'edit_posts',
		'nile-route-dashboard',
		'nile_route_admin_dashboard',
		'dashicons-location-alt',
		3
	);
	add_submenu_page(
		'nile-route-dashboard',
		__('Overview', 'nile-route'),
		__('Overview', 'nile-route'),
		'edit_posts',
		'nile-route-dashboard',
		'nile_route_admin_dashboard'
	);
	add_submenu_page(
		'nile-route-dashboard',
		__('Add Program / Journey', 'nile-route'),
		__('+ Add Program', 'nile-route'),
		'edit_posts',
		'post-new.php?post_type=journey'
	);
	add_submenu_page(
		'nile-route-dashboard',
		__('All Programs / Journeys', 'nile-route'),
		__('All Programs', 'nile-route'),
		'edit_posts',
		'edit.php?post_type=journey'
	);
	add_submenu_page(
		'nile-route-dashboard',
		__('Destinations', 'nile-route'),
		__('Destinations', 'nile-route'),
		'manage_categories',
		'edit-tags.php?taxonomy=destination&post_type=journey'
	);
	if (current_user_can('edit_theme_options')) {
		add_submenu_page(
			'nile-route-dashboard',
			__('Edit Frontend Visually', 'nile-route'),
			__('Edit Frontend', 'nile-route'),
			'edit_theme_options',
			'customize.php?autofocus[panel]=nile_route_controls'
		);
	}
}
add_action('admin_menu', 'nile_route_admin_menu');

function nile_route_customizer_section_url(string $section = '', string $panel = ''): string {
	$args = [];
	if ('' !== $section) {
		$args['autofocus[section]'] = $section;
	} elseif ('' !== $panel) {
		$args['autofocus[panel]'] = $panel;
	}
	$args['return'] = admin_url('admin.php?page=nile-route-dashboard');
	return add_query_arg($args, admin_url('customize.php'));
}

function nile_route_overview_counts(): array {
	global $wpdb;
	$journeys_count  = wp_count_posts('journey');
	$reviews_count   = wp_count_posts('nile_review');
	$feedback_count  = wp_count_posts('nile_feedback');
	$pages_count     = wp_count_posts('page');
	$dest_count      = wp_count_terms(['taxonomy' => 'destination', 'hide_empty' => false]);
	$featured_total  = (int) $wpdb->get_var(
		"SELECT COUNT(DISTINCT p.ID) FROM {$wpdb->posts} p INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id WHERE p.post_type = 'journey' AND p.post_status = 'publish' AND pm.meta_key = '_nile_featured' AND pm.meta_value = '1'"
	);

	return [
		'journeys' => (int) ($journeys_count->publish ?? 0),
		'featured' => $featured_total,
		'dests'    => is_wp_error($dest_count) ? 0 : (int) $dest_count,
		'reviews'  => (int) ($reviews_count->publish ?? 0),
		'pages'    => (int) ($pages_count->publish ?? 0),
		'feedback' => (int) ($feedback_count->publish ?? 0) + (int) ($feedback_count->private ?? 0),
	];
}

function nile_route_handle_overview_actions(): void {
	if (!isset($_POST['nile_route_seed_destinations']) || !current_user_can('manage_categories')) {
		return;
	}
	check_admin_referer('nile_route_seed_destinations_action', 'nile_route_seed_destinations_nonce');
	if (function_exists('nile_route_seed_default_destinations_if_empty')) {
		nile_route_seed_default_destinations_if_empty();
	}
	wp_safe_redirect(add_query_arg('nr_seeded', '1', admin_url('admin.php?page=nile-route-dashboard')));
	exit;
}
add_action('admin_init', 'nile_route_handle_overview_actions');

function nile_route_overview_styles(): void {
	$screen = function_exists('get_current_screen') ? get_current_screen() : null;
	if (!$screen || !in_array($screen->id, ['toplevel_page_nile-route-dashboard', 'dashboard'], true)) {
		return;
	}
	?>
	<style id="nile-route-overview-styles">
		.nr-overview { max-inline-size: 1220px; margin-block-start: 16px; }
		.nr-hero-bar {
			display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px;
			padding: 22px 24px; border-radius: 8px;
			background: linear-gradient(135deg, #102d32 0%, #163d44 100%); color: #f7f3ea;
		}
		.nr-hero-bar h1 { margin: 0 0 6px; color: #f7f3ea; font-size: 24px; line-height: 1.25; display: flex; align-items: center; gap: 10px; }
		.nr-hero-bar p { margin: 0; color: rgba(247, 243, 234, .88); max-inline-size: 62ch; font-size: 13.5px; }
		.nr-actions { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; }
		.nr-btn {
			display: inline-flex; align-items: center; gap: 7px; min-block-size: 38px; padding: 6px 14px;
			border-radius: 6px; border: 1px solid #c9a45c; background: transparent; color: #f7f3ea;
			text-decoration: none; font-weight: 600; font-size: 13px; line-height: 1.2; cursor: pointer;
			transition: background .15s, color .15s, border-color .15s;
		}
		.nr-btn:hover, .nr-btn:focus-visible { background: rgba(201, 164, 92, .18); color: #fff; }
		.nr-btn:focus-visible { outline: 2px solid #f7f3ea; outline-offset: 2px; }
		.nr-btn--primary { background: #c9a45c; color: #102d32; border-color: #c9a45c; }
		.nr-btn--primary:hover, .nr-btn--primary:focus-visible { background: #d9b670; color: #102d32; }
		.nr-btn .dashicons { font-size: 17px; width: 17px; height: 17px; flex: none; }

		.nr-stats {
			display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 12px;
			margin: 18px 0 26px; padding: 0; list-style: none;
		}
		.nr-stat {
			display: flex; align-items: center; gap: 12px; padding: 14px 16px; min-inline-size: 0;
			background: #fff; border: 1px solid #dcdcde; border-radius: 8px;
		}
		.nr-stat__icon {
			display: grid; place-items: center; inline-size: 38px; block-size: 38px; flex: none;
			border-radius: 8px; background: #f2eee6; color: #102d32;
		}
		.nr-stat__num { display: block; font-size: 20px; font-weight: 700; color: #102d32; line-height: 1.1; }
		.nr-stat__label { display: block; font-size: 12px; color: #50575e; margin-block-start: 2px; }

		.nr-section-title { margin: 26px 0 12px; font-size: 17px; font-weight: 600; color: #1d2327; display: flex; align-items: center; gap: 8px; }
		.nr-section-title .dashicons { color: #102d32; }

		.nr-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(min(100%, 270px), 1fr));
			grid-auto-rows: auto;
			gap: 16px;
		}
		.nr-card {
			grid-row: span 3;
			display: grid;
			grid-template-rows: auto 1fr auto;
			grid-template-rows: subgrid;
			gap: 10px;
			min-inline-size: 0;
			padding: 18px;
			background: #fff;
			border: 1px solid #dcdcde;
			border-radius: 8px;
			box-shadow: 0 1px 2px rgba(0, 0, 0, .03);
		}
		.nr-card__head { display: flex; align-items: center; gap: 12px; min-inline-size: 0; }
		.nr-card__icon {
			display: grid; place-items: center; inline-size: 40px; block-size: 40px; flex: none;
			border-radius: 8px; background: #102d32; color: #c9a45c;
		}
		.nr-card__icon .dashicons { font-size: 20px; width: 20px; height: 20px; }
		.nr-card__head h3 { margin: 0; font-size: 15px; line-height: 1.3; color: #1d2327; }
		.nr-badge {
			margin-inline-start: auto; padding: 2px 9px; border-radius: 99px;
			background: #f0f0f1; color: #1d2327; font-size: 12px; font-weight: 600; white-space: nowrap;
		}
		.nr-card__desc { margin: 0; color: #50575e; font-size: 13px; line-height: 1.5; }
		.nr-card__foot { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; padding-block-start: 6px; border-top: 1px solid #f0f0f1; }
		.nr-card__foot .button { display: inline-flex; align-items: center; gap: 5px; min-block-size: 34px; }
		.nr-card__foot .button .dashicons { font-size: 15px; width: 15px; height: 15px; }
		.nr-card__foot a:focus-visible, .nr-card__foot button:focus-visible { outline: 2px solid #102d32; outline-offset: 2px; }

		.nr-widget-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 10px; margin-block-start: 10px; }
		.nr-widget-tile {
			display: flex; align-items: center; gap: 9px; padding: 10px 12px; min-block-size: 40px;
			border: 1px solid #dcdcde; border-radius: 6px; background: #fff; color: #102d32;
			text-decoration: none; font-weight: 600; font-size: 12.5px;
		}
		.nr-widget-tile:hover, .nr-widget-tile:focus-visible { border-color: #102d32; background: #f7f3ea; color: #102d32; }
		.nr-widget-tile .dashicons { color: #102d32; flex: none; }
		.nr-widget-tile--primary { background: #102d32; border-color: #102d32; color: #f7f3ea; }
		.nr-widget-tile--primary .dashicons { color: #c9a45c; }
		.nr-widget-tile--primary:hover, .nr-widget-tile--primary:focus-visible { background: #173f46; color: #fff; }
	</style>
	<?php
}
add_action('admin_head', 'nile_route_overview_styles');

function nile_route_admin_dashboard(): void {
	if (!current_user_can('edit_posts')) {
		return;
	}
	$counts        = nile_route_overview_counts();
	$add_journey   = admin_url('post-new.php?post_type=journey');
	$journeys_url  = admin_url('edit.php?post_type=journey');
	$dests_url     = admin_url('edit-tags.php?taxonomy=destination&post_type=journey');
	$add_review    = admin_url('post-new.php?post_type=nile_review');
	$reviews_url   = admin_url('edit.php?post_type=nile_review');
	$feedback_url  = admin_url('edit.php?post_type=nile_feedback');
	$add_page      = admin_url('post-new.php?post_type=page');
	$pages_url     = admin_url('edit.php?post_type=page');
	$menus_url     = admin_url('nav-menus.php');
	$live_edit_url = nile_route_customizer_section_url('', 'nile_route_controls');
	?>
	<div class="wrap nr-overview">
		<?php if (isset($_GET['nr_seeded'])) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e('Default destination cards are now available in Destinations for editing.', 'nile-route'); ?></p></div>
		<?php endif; ?>

		<section class="nr-hero-bar" aria-labelledby="nr-overview-heading">
			<div>
				<h1 id="nr-overview-heading"><span class="dashicons dashicons-location-alt" aria-hidden="true"></span> <?php esc_html_e('Nile Route — Overview & Site Control', 'nile-route'); ?></h1>
				<p><?php esc_html_e('Add new journeys and destinations, upload photos, and edit every section of the live website from one place.', 'nile-route'); ?></p>
			</div>
			<div class="nr-actions">
				<a class="nr-btn nr-btn--primary" href="<?php echo esc_url($add_journey); ?>">
					<span class="dashicons dashicons-plus-alt2" aria-hidden="true"></span>
					<?php esc_html_e('Add Program / Journey', 'nile-route'); ?>
				</a>
				<a class="nr-btn" href="<?php echo esc_url($dests_url); ?>">
					<span class="dashicons dashicons-location" aria-hidden="true"></span>
					<?php esc_html_e('Add Destination', 'nile-route'); ?>
				</a>
				<a class="nr-btn" href="<?php echo esc_url($add_review); ?>">
					<span class="dashicons dashicons-star-filled" aria-hidden="true"></span>
					<?php esc_html_e('Add Review', 'nile-route'); ?>
				</a>
				<?php if (current_user_can('edit_theme_options')) : ?>
					<a class="nr-btn" href="<?php echo esc_url($live_edit_url); ?>">
						<span class="dashicons dashicons-admin-customizer" aria-hidden="true"></span>
						<?php esc_html_e('Visual Frontend Editor', 'nile-route'); ?>
					</a>
				<?php endif; ?>
				<a class="nr-btn" href="<?php echo esc_url(home_url('/')); ?>" target="_blank" rel="noopener noreferrer">
					<span class="dashicons dashicons-external" aria-hidden="true"></span>
					<?php esc_html_e('View Live Site', 'nile-route'); ?>
				</a>
			</div>
		</section>

		<ul class="nr-stats" aria-label="<?php esc_attr_e('Site content summary', 'nile-route'); ?>">
			<li class="nr-stat"><span class="nr-stat__icon" aria-hidden="true"><span class="dashicons dashicons-location-alt"></span></span><div><span class="nr-stat__num"><?php echo esc_html((string) $counts['journeys']); ?></span><span class="nr-stat__label"><?php esc_html_e('Programs / Journeys', 'nile-route'); ?></span></div></li>
			<li class="nr-stat"><span class="nr-stat__icon" aria-hidden="true"><span class="dashicons dashicons-sticky"></span></span><div><span class="nr-stat__num"><?php echo esc_html((string) $counts['featured']); ?></span><span class="nr-stat__label"><?php esc_html_e('Featured on Homepage', 'nile-route'); ?></span></div></li>
			<li class="nr-stat"><span class="nr-stat__icon" aria-hidden="true"><span class="dashicons dashicons-admin-site-alt3"></span></span><div><span class="nr-stat__num"><?php echo esc_html((string) $counts['dests']); ?></span><span class="nr-stat__label"><?php esc_html_e('Destinations', 'nile-route'); ?></span></div></li>
			<li class="nr-stat"><span class="nr-stat__icon" aria-hidden="true"><span class="dashicons dashicons-star-filled"></span></span><div><span class="nr-stat__num"><?php echo esc_html((string) $counts['reviews']); ?></span><span class="nr-stat__label"><?php esc_html_e('Customer Reviews', 'nile-route'); ?></span></div></li>
			<li class="nr-stat"><span class="nr-stat__icon" aria-hidden="true"><span class="dashicons dashicons-admin-page"></span></span><div><span class="nr-stat__num"><?php echo esc_html((string) $counts['pages']); ?></span><span class="nr-stat__label"><?php esc_html_e('Published Pages', 'nile-route'); ?></span></div></li>
			<li class="nr-stat"><span class="nr-stat__icon" aria-hidden="true"><span class="dashicons dashicons-format-chat"></span></span><div><span class="nr-stat__num"><?php echo esc_html((string) $counts['feedback']); ?></span><span class="nr-stat__label"><?php esc_html_e('Private Feedback', 'nile-route'); ?></span></div></li>
		</ul>

		<h2 class="nr-section-title" id="nr-content-heading"><span class="dashicons dashicons-portfolio" aria-hidden="true"></span> <?php esc_html_e('Programs, Destinations & Content', 'nile-route'); ?></h2>
		<div class="nr-grid">
			<article class="nr-card">
				<header class="nr-card__head">
					<span class="nr-card__icon" aria-hidden="true"><span class="dashicons dashicons-location-alt"></span></span>
					<h3><?php esc_html_e('Programs & Journeys', 'nile-route'); ?></h3>
					<span class="nr-badge"><?php echo esc_html((string) $counts['journeys']); ?></span>
				</header>
				<p class="nr-card__desc"><?php esc_html_e('Add new transfer or sightseeing programs, upload photos and gallery images, set itinerary steps, and feature them on the homepage.', 'nile-route'); ?></p>
				<footer class="nr-card__foot">
					<a class="button button-primary" href="<?php echo esc_url($add_journey); ?>"><span class="dashicons dashicons-plus-alt2" aria-hidden="true"></span> <?php esc_html_e('Add Program', 'nile-route'); ?></a>
					<a class="button" href="<?php echo esc_url($journeys_url); ?>"><?php esc_html_e('Manage Programs', 'nile-route'); ?></a>
				</footer>
			</article>

			<article class="nr-card">
				<header class="nr-card__head">
					<span class="nr-card__icon" aria-hidden="true"><span class="dashicons dashicons-admin-site-alt3"></span></span>
					<h3><?php esc_html_e('Destination Cards', 'nile-route'); ?></h3>
					<span class="nr-badge"><?php echo esc_html((string) $counts['dests']); ?></span>
				</header>
				<p class="nr-card__desc"><?php esc_html_e('Add, reorder, or edit the destination cards shown on the homepage (title, description, photo and target link).', 'nile-route'); ?></p>
				<footer class="nr-card__foot">
					<a class="button button-primary" href="<?php echo esc_url($dests_url); ?>"><span class="dashicons dashicons-edit" aria-hidden="true"></span> <?php esc_html_e('Manage Destinations', 'nile-route'); ?></a>
					<?php if (0 === $counts['dests'] && current_user_can('manage_categories')) : ?>
						<form method="post" style="margin:0">
							<?php wp_nonce_field('nile_route_seed_destinations_action', 'nile_route_seed_destinations_nonce'); ?>
							<button type="submit" name="nile_route_seed_destinations" value="1" class="button"><?php esc_html_e('Load Default 4 Cards', 'nile-route'); ?></button>
						</form>
					<?php endif; ?>
				</footer>
			</article>

			<article class="nr-card">
				<header class="nr-card__head">
					<span class="nr-card__icon" aria-hidden="true"><span class="dashicons dashicons-star-filled"></span></span>
					<h3><?php esc_html_e('Customer Reviews', 'nile-route'); ?></h3>
					<span class="nr-badge"><?php echo esc_html((string) $counts['reviews']); ?></span>
				</header>
				<p class="nr-card__desc"><?php esc_html_e('Publish new customer reviews or edit and remove existing ratings displayed in the homepage reviews grid.', 'nile-route'); ?></p>
				<footer class="nr-card__foot">
					<a class="button button-primary" href="<?php echo esc_url($add_review); ?>"><span class="dashicons dashicons-plus-alt2" aria-hidden="true"></span> <?php esc_html_e('Add Review', 'nile-route'); ?></a>
					<a class="button" href="<?php echo esc_url($reviews_url); ?>"><?php esc_html_e('Manage Reviews', 'nile-route'); ?></a>
				</footer>
			</article>

			<article class="nr-card">
				<header class="nr-card__head">
					<span class="nr-card__icon" aria-hidden="true"><span class="dashicons dashicons-admin-page"></span></span>
					<h3><?php esc_html_e('Site Pages', 'nile-route'); ?></h3>
					<span class="nr-badge"><?php echo esc_html((string) $counts['pages']); ?></span>
				</header>
				<p class="nr-card__desc"><?php esc_html_e('Edit Luxor, Aswan, Contact, Booking Inquiry, FAQ and Privacy Policy pages or add new pages in WordPress.', 'nile-route'); ?></p>
				<footer class="nr-card__foot">
					<a class="button button-primary" href="<?php echo esc_url($pages_url); ?>"><?php esc_html_e('Manage Pages', 'nile-route'); ?></a>
					<a class="button" href="<?php echo esc_url($add_page); ?>"><span class="dashicons dashicons-plus-alt2" aria-hidden="true"></span> <?php esc_html_e('Add Page', 'nile-route'); ?></a>
				</footer>
			</article>

			<article class="nr-card">
				<header class="nr-card__head">
					<span class="nr-card__icon" aria-hidden="true"><span class="dashicons dashicons-format-chat"></span></span>
					<h3><?php esc_html_e('Private Feedback', 'nile-route'); ?></h3>
					<span class="nr-badge"><?php echo esc_html((string) $counts['feedback']); ?></span>
				</header>
				<p class="nr-card__desc"><?php esc_html_e('Read private customer messages and convert consented submissions into public testimonial drafts.', 'nile-route'); ?></p>
				<footer class="nr-card__foot">
					<a class="button" href="<?php echo esc_url($feedback_url); ?>"><?php esc_html_e('Review Feedback', 'nile-route'); ?></a>
				</footer>
			</article>

			<?php if (current_user_can('edit_theme_options')) : ?>
				<article class="nr-card">
					<header class="nr-card__head">
						<span class="nr-card__icon" aria-hidden="true"><span class="dashicons dashicons-menu-alt3"></span></span>
						<h3><?php esc_html_e('Navigation Menus', 'nile-route'); ?></h3>
					</header>
					<p class="nr-card__desc"><?php esc_html_e('Add, reorder, or rename links in the top header navigation and footer menu.', 'nile-route'); ?></p>
					<footer class="nr-card__foot">
						<a class="button" href="<?php echo esc_url($menus_url); ?>"><?php esc_html_e('Edit Header & Footer Menus', 'nile-route'); ?></a>
					</footer>
				</article>
			<?php endif; ?>
		</div>

		<?php if (current_user_can('edit_theme_options')) : ?>
			<h2 class="nr-section-title" id="nr-frontend-heading"><span class="dashicons dashicons-admin-customizer" aria-hidden="true"></span> <?php esc_html_e('Edit Every Part of the Live Frontend', 'nile-route'); ?></h2>
			<div class="nr-grid">
				<?php
				$frontend_sections = [
					['dashicons-format-image', __('Logo, Title & Site Icon', 'nile-route'), __('Upload your site logo, update site title/tagline and set the browser icon.', 'nile-route'), 'title_tagline', __('Edit Logo & Identity', 'nile-route')],
					['dashicons-align-center', __('Header Button, Contact & Footer', 'nile-route'), __('Change header CTA button, phone, WhatsApp number, email, footer tagline and copyright.', 'nile-route'), 'nile_route_header_footer', __('Edit Header & Footer', 'nile-route')],
					['dashicons-cover-image', __('Hero Banner & Main Photo', 'nile-route'), __('Edit the main hero headline, subtitle, background image, buttons and coordinates.', 'nile-route'), 'nile_route_hero', __('Edit Hero Banner', 'nile-route')],
					['dashicons-media-text', __('Story Section & Photo', 'nile-route'), __('Edit the story headline, paragraph, Karnak photo, caption and aside callout.', 'nile-route'), 'nile_route_story', __('Edit Story Section', 'nile-route')],
					['dashicons-location', __('Destinations Header & Route Map', 'nile-route'), __('Edit the Destinations title, Nile route map heading, description and button text.', 'nile-route'), 'nile_route_destinations_section', __('Edit Destinations & Map', 'nile-route')],
					['dashicons-car', __('Services List & Featured Count', 'nile-route'), __('Edit services copy, photo, bullet points list, disclaimer and featured journeys count.', 'nile-route'), 'nile_route_services_section', __('Edit Services & List', 'nile-route')],
					['dashicons-megaphone', __('Reviews, Booking CTA & Archive', 'nile-route'), __('Edit reviews headings, feedback form copy, yellow booking banner and All Journeys header.', 'nile-route'), 'nile_route_reviews_booking', __('Edit Reviews & Booking', 'nile-route')],
					['dashicons-admin-appearance', __('Colors, Fonts & Layout', 'nile-route'), __('Customize brand palette colors, typography style, content width, hero height and overlay.', 'nile-route'), 'nile_route_design', __('Edit Colors & Layout', 'nile-route')],
					['dashicons-editor-code', __('Additional CSS', 'nile-route'), __('Add custom CSS rules with live preview for fine-grained visual adjustments.', 'nile-route'), 'custom_css', __('Edit Custom CSS', 'nile-route')],
				];
				foreach ($frontend_sections as [$icon, $title, $desc, $section_id, $cta_label]) :
					?>
					<article class="nr-card">
						<header class="nr-card__head">
							<span class="nr-card__icon" aria-hidden="true"><span class="dashicons <?php echo esc_attr($icon); ?>"></span></span>
							<h3><?php echo esc_html($title); ?></h3>
						</header>
						<p class="nr-card__desc"><?php echo esc_html($desc); ?></p>
						<footer class="nr-card__foot">
							<a class="button" href="<?php echo esc_url(nile_route_customizer_section_url($section_id)); ?>">
								<span class="dashicons dashicons-edit" aria-hidden="true"></span>
								<?php echo esc_html($cta_label); ?>
							</a>
						</footer>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
	<?php
}

function nile_route_register_dashboard_widget(): void {
	if (!current_user_can('edit_posts')) {
		return;
	}
	wp_add_dashboard_widget(
		'nile_route_quick_overview',
		__('Nile Route — Quick Overview & Frontend Controls', 'nile-route'),
		'nile_route_render_dashboard_widget',
		null,
		null,
		'normal',
		'high'
	);
}
add_action('wp_dashboard_setup', 'nile_route_register_dashboard_widget');

function nile_route_render_dashboard_widget(): void {
	$counts = nile_route_overview_counts();
	?>
	<p style="margin-top:0">
		<?php
		printf(
			/* translators: 1: journeys count, 2: destinations count, 3: reviews count */
			esc_html__('%1$d Programs · %2$d Destinations · %3$d Customer Reviews', 'nile-route'),
			(int) $counts['journeys'],
			(int) $counts['dests'],
			(int) $counts['reviews']
		);
		?>
	</p>
	<div class="nr-widget-grid">
		<a class="nr-widget-tile nr-widget-tile--primary" href="<?php echo esc_url(admin_url('post-new.php?post_type=journey')); ?>"><span class="dashicons dashicons-plus-alt2" aria-hidden="true"></span> <?php esc_html_e('Add Program', 'nile-route'); ?></a>
		<a class="nr-widget-tile" href="<?php echo esc_url(admin_url('edit.php?post_type=journey')); ?>"><span class="dashicons dashicons-location-alt" aria-hidden="true"></span> <?php esc_html_e('Manage Programs', 'nile-route'); ?></a>
		<a class="nr-widget-tile" href="<?php echo esc_url(admin_url('edit-tags.php?taxonomy=destination&post_type=journey')); ?>"><span class="dashicons dashicons-admin-site-alt3" aria-hidden="true"></span> <?php esc_html_e('Destinations', 'nile-route'); ?></a>
		<a class="nr-widget-tile" href="<?php echo esc_url(admin_url('edit.php?post_type=nile_review')); ?>"><span class="dashicons dashicons-star-filled" aria-hidden="true"></span> <?php esc_html_e('Reviews', 'nile-route'); ?></a>
		<a class="nr-widget-tile" href="<?php echo esc_url(admin_url('edit.php?post_type=page')); ?>"><span class="dashicons dashicons-admin-page" aria-hidden="true"></span> <?php esc_html_e('Pages', 'nile-route'); ?></a>
		<?php if (current_user_can('edit_theme_options')) : ?>
			<a class="nr-widget-tile" href="<?php echo esc_url(nile_route_customizer_section_url('', 'nile_route_controls')); ?>"><span class="dashicons dashicons-admin-customizer" aria-hidden="true"></span> <?php esc_html_e('Edit Frontend Sections', 'nile-route'); ?></a>
			<a class="nr-widget-tile" href="<?php echo esc_url(nile_route_customizer_section_url('nile_route_header_footer')); ?>"><span class="dashicons dashicons-phone" aria-hidden="true"></span> <?php esc_html_e('WhatsApp & Header', 'nile-route'); ?></a>
		<?php endif; ?>
		<a class="nr-widget-tile" href="<?php echo esc_url(admin_url('admin.php?page=nile-route-dashboard')); ?>"><span class="dashicons dashicons-dashboard" aria-hidden="true"></span> <?php esc_html_e('Full Overview', 'nile-route'); ?></a>
	</div>
	<?php
}

function nile_route_admin_bar_menu(WP_Admin_Bar $bar): void {
	if (!current_user_can('edit_posts')) {
		return;
	}
	$bar->add_node(
		[
			'id'    => 'nile-route-overview',
			'title' => '<span class="ab-icon dashicons dashicons-location-alt" aria-hidden="true"></span><span class="ab-label">' . esc_html__('Nile Route Edit', 'nile-route') . '</span>',
			'href'  => admin_url('admin.php?page=nile-route-dashboard'),
		]
	);
	$items = [
		['nile-route-bar-overview', __('Overview Control Center', 'nile-route'), admin_url('admin.php?page=nile-route-dashboard')],
		['nile-route-bar-add-journey', __('+ Add Program / Journey', 'nile-route'), admin_url('post-new.php?post_type=journey')],
		['nile-route-bar-journeys', __('All Programs', 'nile-route'), admin_url('edit.php?post_type=journey')],
		['nile-route-bar-destinations', __('Destinations Cards', 'nile-route'), admin_url('edit-tags.php?taxonomy=destination&post_type=journey')],
		['nile-route-bar-reviews', __('Customer Reviews', 'nile-route'), admin_url('edit.php?post_type=nile_review')],
	];
	if (current_user_can('edit_theme_options')) {
		$items[] = ['nile-route-bar-customize', __('Visual Frontend Editor', 'nile-route'), nile_route_customizer_section_url('', 'nile_route_controls')];
	}
	foreach ($items as [$id, $title, $href]) {
		$bar->add_node(
			[
				'id'     => $id,
				'parent' => 'nile-route-overview',
				'title'  => esc_html($title),
				'href'   => $href,
			]
		);
	}
}
add_action('admin_bar_menu', 'nile_route_admin_bar_menu', 80);
