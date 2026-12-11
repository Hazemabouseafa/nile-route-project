<?php
/** Private service feedback and owner-reviewed public testimonials. */
if (!defined('ABSPATH')) { exit; }

function nile_route_register_reviews_and_feedback(): void {
	register_post_type('nile_review', [
		'labels'=>['name'=>__('Customer reviews','nile-route'),'singular_name'=>__('Customer review','nile-route'),'add_new_item'=>__('Add customer review','nile-route'),'edit_item'=>__('Edit customer review','nile-route')],
		'public'=>true,'publicly_queryable'=>false,'exclude_from_search'=>true,'show_ui'=>true,'show_in_rest'=>true,'has_archive'=>false,
		'menu_icon'=>'dashicons-star-filled','supports'=>['title','editor','revisions'],'rewrite'=>false,
	]);
	register_post_type('nile_feedback', [
		'labels'=>['name'=>__('Customer feedback','nile-route'),'singular_name'=>__('Customer feedback','nile-route'),'edit_item'=>__('Review customer feedback','nile-route')],
		'public'=>false,'show_ui'=>true,'show_in_rest'=>false,'exclude_from_search'=>true,'publicly_queryable'=>false,
		'menu_icon'=>'dashicons-format-chat','supports'=>['title','editor'],'capability_type'=>'post','map_meta_cap'=>true,
	]);
}
add_action('init','nile_route_register_reviews_and_feedback');

function nile_route_feedback_meta_box(): void { add_meta_box('nile-feedback-details',__('Submission details','nile-route'),'nile_route_feedback_meta_box_render','nile_feedback','side','high'); }
add_action('add_meta_boxes_nile_feedback','nile_route_feedback_meta_box');
function nile_route_feedback_meta_box_render(WP_Post $post): void {
	$name = (string)get_post_meta($post->ID,'_nile_feedback_name',true);
	$email = (string)get_post_meta($post->ID,'_nile_feedback_email',true);
	$service = (string)get_post_meta($post->ID,'_nile_feedback_service',true);
	$rating = absint(get_post_meta($post->ID,'_nile_feedback_rating',true));
	$consent = get_post_meta($post->ID,'_nile_feedback_public_consent',true)==='1';
	echo '<p><strong>'.esc_html__('Name','nile-route').':</strong> '.esc_html($name).'</p>';
	echo '<p><strong>'.esc_html__('Email','nile-route').':</strong> '.($email?'<a href="mailto:'.esc_attr($email).'">'.esc_html($email).'</a>':esc_html__('Not provided','nile-route')).'</p>';
	echo '<p><strong>'.esc_html__('Service','nile-route').':</strong> '.esc_html($service).'</p>';
	echo '<p><strong>'.esc_html__('Rating','nile-route').':</strong> '.esc_html($rating).' / 5</p>';
	echo '<p><strong>'.esc_html__('Public display consent','nile-route').':</strong> '.esc_html($consent?__('Yes','nile-route'):__('No','nile-route')).'</p>';
}

function nile_route_review_meta_box(): void { add_meta_box('nile-review-rating',__('Review rating','nile-route'),'nile_route_review_meta_box_render','nile_review','side','high'); }
add_action('add_meta_boxes_nile_review','nile_route_review_meta_box');
function nile_route_review_meta_box_render(WP_Post $post): void {
	wp_nonce_field('nile_route_save_review','nile_route_review_nonce');
	$rating = absint(get_post_meta($post->ID,'_nile_review_rating',true));
	echo '<label for="nile-review-rating"><strong>'.esc_html__('Rating','nile-route').'</strong></label><select id="nile-review-rating" name="_nile_review_rating" style="width:100%;margin-top:6px">';
	for ($n=5;$n>=1;$n--) { printf('<option value="%1$d" %2$s>%1$d / 5</option>',$n,selected($rating?:5,$n,false)); }
	echo '</select>';
}
function nile_route_save_review_rating(int $post_id): void {
	if (!isset($_POST['nile_route_review_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nile_route_review_nonce'])),'nile_route_save_review')) { return; }
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE || get_post_type($post_id)!=='nile_review' || !current_user_can('edit_post',$post_id)) { return; }
	$rating = isset($_POST['_nile_review_rating']) ? absint($_POST['_nile_review_rating']) : 5;
	update_post_meta($post_id,'_nile_review_rating',min(5,max(1,$rating)));
}
add_action('save_post_nile_review','nile_route_save_review_rating');

function nile_route_feedback_admin_columns(array $columns): array {
	return ['cb'=>$columns['cb'],'title'=>__('Customer','nile-route'),'service'=>__('Service','nile-route'),'rating'=>__('Rating','nile-route'),'consent'=>__('Public consent','nile-route'),'date'=>__('Received','nile-route')];
}
add_filter('manage_nile_feedback_posts_columns','nile_route_feedback_admin_columns');
function nile_route_feedback_admin_column(string $column,int $post_id): void {
	if ($column==='service') { echo esc_html(get_post_meta($post_id,'_nile_feedback_service',true)); }
	if ($column==='rating') { echo esc_html(absint(get_post_meta($post_id,'_nile_feedback_rating',true))).' / 5'; }
	if ($column==='consent') { echo get_post_meta($post_id,'_nile_feedback_public_consent',true)==='1'?esc_html__('Yes','nile-route'):esc_html__('No','nile-route'); }
}
add_action('manage_nile_feedback_posts_custom_column','nile_route_feedback_admin_column',10,2);

function nile_route_feedback_review_action(array $actions,WP_Post $post): array {
	if ($post->post_type==='nile_feedback' && get_post_meta($post->ID,'_nile_feedback_public_consent',true)==='1' && current_user_can('edit_posts')) {
		$url = wp_nonce_url(admin_url('admin-post.php?action=nile_route_prepare_review&feedback_id='.$post->ID),'nile_route_prepare_review_'.$post->ID);
		$actions['prepare_review'] = '<a href="'.esc_url($url).'">'.esc_html__('Prepare public review draft','nile-route').'</a>';
	}
	return $actions;
}
add_filter('post_row_actions','nile_route_feedback_review_action',10,2);
function nile_route_prepare_review_draft(): void {
	$id = isset($_GET['feedback_id']) ? absint($_GET['feedback_id']) : 0;
	if (!$id || !current_user_can('edit_posts') || !wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['_wpnonce']??'')),'nile_route_prepare_review_'.$id)) { wp_die(esc_html__('You cannot prepare this review.','nile-route')); }
	$feedback = get_post($id);
	if (!$feedback || $feedback->post_type!=='nile_feedback' || get_post_meta($id,'_nile_feedback_public_consent',true)!=='1') { wp_die(esc_html__('The customer has not approved public display.','nile-route')); }
	$name = (string)get_post_meta($id,'_nile_feedback_name',true);
	$review_id = wp_insert_post(['post_type'=>'nile_review','post_status'=>'draft','post_title'=>$name?:__('Customer','nile-route'),'post_content'=>$feedback->post_content,'meta_input'=>['_nile_review_rating'=>absint(get_post_meta($id,'_nile_feedback_rating',true))]],true);
	if (is_wp_error($review_id)) { wp_die(esc_html($review_id->get_error_message())); }
	wp_safe_redirect(admin_url('post.php?post='.(int)$review_id.'&action=edit&nile_review_draft=1'));
	exit;
}
add_action('admin_post_nile_route_prepare_review','nile_route_prepare_review_draft');

function nile_route_feedback_form(): void {
	if (!isset($_GET['feedback'])) { return; }
	$state = sanitize_key(wp_unslash($_GET['feedback']));
	$messages = [
		'received'=>__('Thank you. Your review is now published on the Nile Route website.','nile-route'),
		'invalid'=>__('Please check your name, rating and feedback, then try again.','nile-route'),
		'rate'=>__('Please wait a little before sending another message.','nile-route'),
	];
	if (isset($messages[$state])) { echo '<p class="feedback-notice" role="status">'.esc_html($messages[$state]).'</p>'; }
}
function nile_route_feedback_post_value(string $key): string {
	$value = $_POST[$key] ?? '';
	return is_string($value) ? wp_unslash($value) : '';
}
function nile_route_submit_feedback(): void {
	$back = wp_get_referer() ?: home_url('/');
	if (!isset($_POST['nile_feedback_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['nile_feedback_nonce'])),'nile_route_public_feedback')) { wp_safe_redirect(add_query_arg('feedback','invalid',$back).'#customer-feedback'); exit; }
	if (!empty($_POST['website'])) { wp_safe_redirect(add_query_arg('feedback','received',$back).'#customer-feedback'); exit; }
	$ip = sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR']??''));
	$rate_key = 'nile_feedback_'.hash_hmac('sha256',$ip,wp_salt('nonce'));
	if (get_transient($rate_key)) { wp_safe_redirect(add_query_arg('feedback','rate',$back).'#customer-feedback'); exit; }
	$name = sanitize_text_field(nile_route_feedback_post_value('customer_name'));
	$message = sanitize_textarea_field(nile_route_feedback_post_value('customer_message'));
	$rating = absint(nile_route_feedback_post_value('customer_rating'));
	if ($name==='' || $message==='' || $rating<1 || $rating>5) { wp_safe_redirect(add_query_arg('feedback','invalid',$back).'#customer-feedback'); exit; }
	$id = wp_insert_post(['post_type'=>'nile_review','post_status'=>'publish','post_title'=>$name,'post_content'=>$message,'meta_input'=>[
		'_nile_review_rating'=>$rating,
	]],true);
	if (is_wp_error($id)) { wp_safe_redirect(add_query_arg('feedback','invalid',$back).'#customer-feedback'); exit; }
	set_transient($rate_key,'1',MINUTE_IN_SECONDS*5);
	wp_safe_redirect(add_query_arg('feedback','received',$back).'#customer-feedback');
	exit;
}
add_action('admin_post_nopriv_nile_route_submit_feedback','nile_route_submit_feedback');
add_action('admin_post_nile_route_submit_feedback','nile_route_submit_feedback');
