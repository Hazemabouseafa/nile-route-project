<?php
get_header();
$hero                = (string) get_theme_mod('nile_route_hero_title', "Beyond\nThe Ordinary.\nInto Egypt.");
$hero_lines          = preg_split('/\r\n|\r|\n/', $hero) ?: [];
$hero_image          = (string) get_theme_mod('nile_route_hero_image', '');
$hero_alt            = (string) get_theme_mod('nile_route_hero_image_alt', __('Illustrative Nile landscape at sunset', 'nile-route'));
$hero_cta_label      = (string) get_theme_mod('nile_route_hero_cta_label', __('Plan your journey', 'nile-route'));
$hero_cta_url        = nile_route_resolve_url((string) get_theme_mod('nile_route_hero_cta_url', '#journey-form'), '#journey-form');
$hero_sec_label      = (string) get_theme_mod('nile_route_hero_secondary_label', __('Explore destinations', 'nile-route'));
$hero_sec_url        = nile_route_resolve_url((string) get_theme_mod('nile_route_hero_secondary_url', '#destinations'), '#destinations');
$hero_coords         = nile_route_multiline_items((string) get_theme_mod('nile_route_hero_coordinates', "25°41′N 32°38′E\nLuxor, Egypt"));
$hero_scroll_note    = (string) get_theme_mod('nile_route_hero_scroll_note', __('Scroll to discover', 'nile-route'));

$story_side_note     = (string) get_theme_mod('nile_route_story_side_note', 'Luxor · Aswan · The Red Sea');
$story_eyebrow       = (string) get_theme_mod('nile_route_story_eyebrow', __('A journey through time', 'nile-route'));
$story_headline      = (string) get_theme_mod('nile_route_story_headline', __('Egypt Is Not Just A Destination. It’s A Journey Through Time.', 'nile-route'));
$story_copy          = (string) get_theme_mod('nile_route_story_copy', __('Move between monumental temples, river towns and open desert at your own pace. Nile Route arranges private transportation for sightseeing and journeys between Egypt’s southern landmarks.', 'nile-route'));
$story_image         = (string) get_theme_mod('nile_route_story_image', '') ?: get_template_directory_uri() . '/assets/images/karnak-synthetic.webp';
$story_image_caption = (string) get_theme_mod('nile_route_story_image_caption', 'Karnak Temple');
$story_image_alt     = (string) get_theme_mod('nile_route_story_image_alt', __('A view of Karnak Temple', 'nile-route'));
$story_aside_eyebrow = (string) get_theme_mod('nile_route_story_aside_eyebrow', __('A quieter way to see more', 'nile-route'));
$story_aside_copy    = (string) get_theme_mod('nile_route_story_aside_copy', __('Plan the route around the places that matter to you, with room for the unexpected along the way.', 'nile-route'));
$story_aside_cta     = (string) get_theme_mod('nile_route_story_aside_cta', __('The Nile Route approach', 'nile-route'));

$dest_eyebrow        = (string) get_theme_mod('nile_route_destinations_eyebrow', __('Landmarks & open roads', 'nile-route'));
$dest_title          = (string) get_theme_mod('nile_route_destinations_title', __('Choose your horizon.', 'nile-route'));
$dest_all_label      = (string) get_theme_mod('nile_route_destinations_all_label', __('View all journeys', 'nile-route'));
$dest_card_label     = (string) get_theme_mod('nile_route_destinations_card_label', __('Explore journey', 'nile-route'));
$destinations        = nile_route_homepage_destinations();

$route_eyebrow       = (string) get_theme_mod('nile_route_route_eyebrow', __('The Nile route', 'nile-route'));
$route_title         = (string) get_theme_mod('nile_route_route_title', __('Many ways south. One river.', 'nile-route'));
$route_copy          = (string) get_theme_mod('nile_route_route_copy', __('Trace a path from Luxor to Aswan, with the option to pause at the temples and towns along the way. This illustration is a storytelling map, not a navigation tool.', 'nile-route'));
$route_cta_label     = (string) get_theme_mod('nile_route_route_cta_label', __('Private transfers', 'nile-route'));

$service_eyebrow     = (string) get_theme_mod('nile_route_service_eyebrow', __('Travel your way', 'nile-route'));
$service_title       = (string) get_theme_mod('nile_route_service_title', __('The freedom to take the long look.', 'nile-route'));
$service_copy        = (string) get_theme_mod('nile_route_service_copy', __('Private transportation for sightseeing and intercity journeys, planned around your chosen stops and pickup.', 'nile-route'));
$service_image       = (string) get_theme_mod('nile_route_service_image', '') ?: get_template_directory_uri() . '/assets/images/red-sea-synthetic.webp';
$service_points      = nile_route_multiline_items((string) get_theme_mod('nile_route_service_points', "Private transportation\nPersonalized itineraries\nDirect communication\nFlexible journey planning"));
$service_disclaimer  = (string) get_theme_mod('nile_route_service_disclaimer', __('Tour guides, entry tickets and other services are not included unless confirmed in your quote.', 'nile-route'));
$service_cta_label   = (string) get_theme_mod('nile_route_service_cta_label', __('About private transfers', 'nile-route'));

$journeys_eyebrow    = (string) get_theme_mod('nile_route_journeys_eyebrow', __('Made for your itinerary', 'nile-route'));
$journeys_title      = (string) get_theme_mod('nile_route_journeys_title', __('Journeys worth the detour.', 'nile-route'));
$featured_count      = (int) get_theme_mod('nile_route_featured_count', '-1');
if (0 === $featured_count) {
	$featured_count = -1;
}

$booking_eyebrow     = (string) get_theme_mod('nile_route_booking_eyebrow', __('Start with a conversation', 'nile-route'));
$booking_title       = (string) get_theme_mod('nile_route_booking_title', __('Your next journey starts here.', 'nile-route'));
$booking_copy        = (string) get_theme_mod('nile_route_booking_copy', __('Tell us where you would like to go. We’ll help shape the route and provide a quote.', 'nile-route'));
$booking_button      = (string) get_theme_mod('nile_route_booking_button', __('Request a quote', 'nile-route'));
$booking_url         = nile_route_resolve_url((string) get_theme_mod('nile_route_booking_url', '/booking/'), '/booking/');
?>
<main id="main-content">
<section class="hero" aria-labelledby="hero-title"><div class="hero-media" role="img" aria-label="<?php echo esc_attr($hero_alt); ?>"<?php if ($hero_image) : ?> style="background-image:url('<?php echo esc_url($hero_image); ?>')"<?php endif; ?>></div><div class="hero-arch" aria-hidden="true"></div><div class="wrap hero-content"><h1 id="hero-title"><?php foreach ($hero_lines as $line) : ?><span><?php echo esc_html($line); ?></span><?php endforeach; ?></h1><p class="hero-copy"><?php echo esc_html(get_theme_mod('nile_route_hero_copy', __('Discover the timeless beauty of Luxor, Aswan and beyond with personalized private transportation.', 'nile-route'))); ?></p><div class="hero-actions"><a class="button" href="<?php echo esc_url($hero_cta_url); ?>"><?php echo esc_html($hero_cta_label); ?> <span class="arrow" aria-hidden="true">↗</span></a><a class="text-link" href="<?php echo esc_url($hero_sec_url); ?>"><?php echo esc_html($hero_sec_label); ?> <span class="arrow" aria-hidden="true">↓</span></a></div></div><div class="hero-bottom"><span class="coordinates"><?php echo wp_kses(implode('<br>', array_map('esc_html', $hero_coords)), ['br' => []]); ?></span><span class="scroll-note"><?php echo esc_html($hero_scroll_note); ?></span></div></section>

<section class="section" aria-labelledby="story-title"><div class="wrap story-grid"><div class="story-note"><span class="micro"><?php echo esc_html($story_side_note); ?></span><div class="rule" style="margin-top:1rem"></div></div><div class="story-copy"><p class="eyebrow"><?php echo esc_html($story_eyebrow); ?></p><h2 id="story-title"><?php echo esc_html($story_headline); ?></h2><p class="lede"><?php echo esc_html($story_copy); ?></p></div><figure class="story-image"><img src="<?php echo esc_url($story_image); ?>" width="1536" height="1024" loading="lazy" alt="<?php echo esc_attr($story_image_alt); ?>"><?php if ('' !== $story_image_caption) : ?><figcaption><?php echo esc_html($story_image_caption); ?></figcaption><?php endif; ?></figure><aside class="story-aside"><p class="micro"><?php echo esc_html($story_aside_eyebrow); ?></p><p><?php echo esc_html($story_aside_copy); ?></p><a class="text-link" href="<?php echo esc_url(nile_route_about_whatsapp_url()); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html($story_aside_cta); ?> <span class="arrow" aria-hidden="true">↗</span></a></aside></div></section>

<section class="section section--dark" id="destinations" aria-labelledby="destinations-title"><div class="wrap"><div class="destination-head"><div><p class="eyebrow"><?php echo esc_html($dest_eyebrow); ?></p><h2 id="destinations-title"><?php echo esc_html($dest_title); ?></h2></div><a class="text-link" href="<?php echo esc_url(home_url('/journeys/')); ?>"><?php echo esc_html($dest_all_label); ?> <span class="arrow" aria-hidden="true">↗</span></a></div><div class="destination-track">
<?php foreach ($destinations as $destination) : ?><article class="destination"><img src="<?php echo esc_url($destination['image']); ?>" width="1536" height="1024" loading="lazy" alt="<?php echo esc_attr($destination['title'] . ($destination['illustrative'] ? ' · illustrative landscape' : ' destination image')); ?>"><div class="destination-content"><span class="destination-number"><?php echo esc_html($destination['number']); ?></span><h3><?php echo esc_html($destination['title']); ?></h3><p><?php echo esc_html($destination['copy']); ?></p><a class="text-link" href="<?php echo esc_url($destination['url']); ?>"><?php echo esc_html($dest_card_label); ?> <span class="arrow" aria-hidden="true">↗</span></a></div></article><?php endforeach; ?></div></div></section>

<section class="section section--dark" aria-labelledby="route-title"><div class="wrap route-grid"><div class="route-copy"><p class="eyebrow"><?php echo esc_html($route_eyebrow); ?></p><h2 id="route-title"><?php echo esc_html($route_title); ?></h2><p class="lede"><?php echo esc_html($route_copy); ?></p><a class="text-link" href="<?php echo esc_url(nile_route_about_whatsapp_url()); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html($route_cta_label); ?> <span class="arrow" aria-hidden="true">↗</span></a></div>
<svg class="route-map" viewBox="0 0 720 680" role="img" aria-labelledby="route-map-title route-map-desc"><title id="route-map-title"><?php esc_html_e('Nile Route journey map', 'nile-route'); ?></title><desc id="route-map-desc"><?php esc_html_e('An artistic, not geographically precise, route linking Dendera, Luxor, Esna, Edfu, Kom Ombo, Aswan, Abu Simbel and Hurghada.', 'nile-route'); ?></desc><path class="tributary" d="M384 82 C350 180 430 230 383 330 S330 500 384 620 M390 95 C500 110 528 175 557 221"/><path class="river" d="M382 70 C395 137 360 187 386 251 C412 311 355 348 384 402 C412 459 362 495 386 552 C405 598 380 625 388 652"/><g><circle class="marker" cx="382" cy="91" r="7"/><text x="405" y="96">Dendera</text><circle class="marker" cx="384" cy="236" r="7"/><text x="405" y="241">Luxor</text><circle class="marker" cx="381" cy="311" r="7"/><text x="405" y="316">Esna</text><circle class="marker" cx="382" cy="397" r="7"/><text x="405" y="402">Edfu</text><circle class="marker" cx="384" cy="475" r="7"/><text x="407" y="480">Kom Ombo</text><circle class="marker" cx="385" cy="552" r="7"/><text x="407" y="557">Aswan</text><circle class="marker" cx="386" cy="641" r="7"/><text x="408" y="646">Abu Simbel</text><circle class="marker" cx="558" cy="222" r="7"/><text x="576" y="228">Hurghada</text></g></svg>
</div></section>

<section class="section section--sand" aria-labelledby="service-title"><div class="wrap services-grid"><figure class="service-image"><img src="<?php echo esc_url($service_image); ?>" width="1536" height="1024" loading="lazy" alt="<?php echo esc_attr__('Private transportation and sightseeing in Egypt', 'nile-route'); ?>"></figure><div class="service-copy"><p class="eyebrow"><?php echo esc_html($service_eyebrow); ?></p><h2 id="service-title"><?php echo esc_html($service_title); ?></h2><p class="lede"><?php echo esc_html($service_copy); ?></p><?php if ($service_points) : ?><ul class="service-points"><?php foreach ($service_points as $point) : ?><li><?php echo esc_html($point); ?></li><?php endforeach; ?></ul><?php endif; ?><?php if ('' !== $service_disclaimer) : ?><p class="micro" style="margin-top:1.5rem"><?php echo esc_html($service_disclaimer); ?></p><?php endif; ?><a class="text-link" href="<?php echo esc_url(nile_route_about_whatsapp_url()); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html($service_cta_label); ?> <span class="arrow" aria-hidden="true">↗</span></a></div></div></section>

<section class="section section--dark" aria-labelledby="journeys-title"><div class="wrap"><p class="eyebrow"><?php echo esc_html($journeys_eyebrow); ?></p><h2 id="journeys-title"><?php echo esc_html($journeys_title); ?></h2><div class="journey-list"><?php $query = new WP_Query(['post_type' => 'journey', 'posts_per_page' => $featured_count, 'meta_key' => '_nile_featured', 'meta_value' => '1']); if (!$query->have_posts()) { $query = new WP_Query(['post_type' => 'journey', 'posts_per_page' => $featured_count]); } $count = 0; if ($query->have_posts()) : while ($query->have_posts()) : $query->the_post(); $count++; ?><a class="journey-row" href="<?php the_permalink(); ?>"><span><?php echo esc_html(sprintf('%02d', $count)); ?></span><strong><?php the_title(); ?></strong><em aria-hidden="true">↗</em></a><?php endwhile; wp_reset_postdata(); else : ?><a class="journey-row" href="<?php echo esc_url(home_url('/journeys/')); ?>"><span>01</span><strong><?php esc_html_e('Luxor to Aswan via Edfu and Kom Ombo', 'nile-route'); ?></strong><em aria-hidden="true">↗</em></a><a class="journey-row" href="<?php echo esc_url(home_url('/journeys/')); ?>"><span>02</span><strong><?php esc_html_e('Luxor East & West Bank', 'nile-route'); ?></strong><em aria-hidden="true">↗</em></a><?php endif; ?></div></div></section>

<?php get_template_part('template-parts/reviews-feedback'); ?>
<section class="booking-band" id="journey-form"><div class="wrap booking-inner"><div><p class="eyebrow" style="color:var(--nile)"><?php echo esc_html($booking_eyebrow); ?></p><h2><?php echo esc_html($booking_title); ?></h2><p><?php echo esc_html($booking_copy); ?></p></div><a class="button" href="<?php echo esc_url($booking_url); ?>"><?php echo esc_html($booking_button); ?> <span class="arrow" aria-hidden="true">↗</span></a></div></section>
</main><?php get_footer(); ?>
