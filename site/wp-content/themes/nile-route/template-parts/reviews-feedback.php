<?php
if (!defined('ABSPATH')) {
	exit;
}
$reviews          = new WP_Query(['post_type' => 'nile_review', 'post_status' => 'publish', 'posts_per_page' => -1, 'no_found_rows' => true]);
$reviews_title    = get_theme_mod('nile_route_reviews_title', __('Guest notes from the road.', 'nile-route'));
$reviews_copy     = get_theme_mod('nile_route_reviews_copy', __('Read feedback from travelers who have shared their experience with Nile Route.', 'nile-route'));
$reviews_cta      = get_theme_mod('nile_route_reviews_cta_label', __('Write a review', 'nile-route'));
$feedback_title   = get_theme_mod('nile_route_feedback_title', __('Share your experience.', 'nile-route'));
$feedback_note    = get_theme_mod('nile_route_feedback_note', __('Your review is published on this website as soon as you submit it. Your name, rating and review will be visible to visitors. Please do not include private contact details.', 'nile-route'));
$feedback_button  = get_theme_mod('nile_route_feedback_button', __('Publish review', 'nile-route'));
?>
<section class="section section--sand reviews-section" id="guest-reviews" aria-labelledby="reviews-title">
	<div class="wrap">
		<div class="reviews-heading">
			<div><h2 id="reviews-title"><?php echo esc_html($reviews_title); ?></h2><p class="lede"><?php echo esc_html($reviews_copy); ?></p></div>
			<a class="text-link" href="#customer-feedback"><?php echo esc_html($reviews_cta); ?> <span class="arrow" aria-hidden="true">↓</span></a>
		</div>
		<?php if ($reviews->have_posts()) : ?>
			<div class="reviews-grid">
			<?php while ($reviews->have_posts()) : $reviews->the_post(); $rating = min(5, max(1, absint(get_post_meta(get_the_ID(), '_nile_review_rating', true) ?: 5))); ?>
				<article class="review-card"><div class="review-stars" aria-label="<?php echo esc_attr(sprintf(_n('%d out of 5 stars', '%d out of 5 stars', $rating, 'nile-route'), $rating)); ?>"><?php echo esc_html(str_repeat('★', $rating)); ?><span class="screen-reader-text"><?php echo esc_html(sprintf(__('%d out of 5 stars', 'nile-route'), $rating)); ?></span></div><blockquote><?php the_content(); ?></blockquote><p class="review-author"><?php the_title(); ?></p></article>
			<?php endwhile; wp_reset_postdata(); ?>
			</div>
		<?php else : ?>
			<p class="reviews-empty"><?php esc_html_e('Be the first to share your experience with Nile Route.', 'nile-route'); ?></p>
		<?php endif; ?>
		<div class="feedback-panel" id="customer-feedback">
			<div class="feedback-intro"><h3><?php echo esc_html($feedback_title); ?></h3><p><?php echo esc_html($feedback_note); ?></p><?php nile_route_feedback_form(); ?></div>
			<form class="feedback-form" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
				<input type="hidden" name="action" value="nile_route_submit_feedback">
				<?php wp_nonce_field('nile_route_public_feedback', 'nile_feedback_nonce'); ?>
				<div class="feedback-honeypot" aria-hidden="true"><label for="nile-feedback-website">Website</label><input id="nile-feedback-website" type="text" name="website" tabindex="-1" autocomplete="off"></div>
				<label><?php esc_html_e('Your name', 'nile-route'); ?><input type="text" name="customer_name" maxlength="100" autocomplete="name" required></label>
				<fieldset class="rating-field"><legend><?php esc_html_e('Your rating', 'nile-route'); ?></legend><div class="rating-options">
				<?php for ($n = 5; $n >= 1; $n--) : ?><label><input type="radio" name="customer_rating" value="<?php echo esc_attr($n); ?>" required><span aria-hidden="true"><?php echo esc_html($n); ?></span><span class="screen-reader-text"><?php echo esc_html(sprintf(__('%d out of 5 stars', 'nile-route'), $n)); ?></span></label><?php endfor; ?>
				</div></fieldset>
				<label class="feedback-message"><?php esc_html_e('Your feedback', 'nile-route'); ?><textarea name="customer_message" rows="4" maxlength="3000" required></textarea></label>
				<button class="button button--ink" type="submit"><?php echo esc_html($feedback_button); ?> <span class="arrow" aria-hidden="true">↗</span></button>
			</form>
		</div>
	</div>
</section>
