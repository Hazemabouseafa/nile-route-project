<?php
/** Site settings available in Appearance > Customize. */
if (!defined('ABSPATH')) { exit; }
function nile_route_customize_register(WP_Customize_Manager $customize): void {
	$customize->add_panel('nile_route_controls',['title'=>__('Nile Route — Site design & content','nile-route'),'priority'=>28,'description'=>__('Edit homepage copy, photos, colors, typography and layout. Use Site Editor/Additional CSS for finer design changes.','nile-route')]);
	$customize->add_section('nile_route_brand', ['title'=>__('Brand, homepage & contact','nile-route'),'panel'=>'nile_route_controls','priority'=>10]);
	$settings = [
		'nile_route_hero_title'=>['label'=>__('Hero headline','nile-route'),'default'=>"Beyond\nThe Ordinary.\nInto Egypt."],
		'nile_route_hero_copy'=>['label'=>__('Hero supporting text','nile-route'),'default'=>__('Discover the timeless beauty of Luxor, Aswan and beyond with personalized private transportation.','nile-route')],
		'nile_route_hero_image'=>['label'=>__('Hero image URL','nile-route'),'default'=>''],
		'nile_route_hero_image_alt'=>['label'=>__('Hero image description','nile-route'),'default'=>__('Illustrative Nile landscape at sunset','nile-route')],
		'nile_route_story_image'=>['label'=>__('Story section photo','nile-route'),'default'=>''],
		'nile_route_service_image'=>['label'=>__('Service section photo','nile-route'),'default'=>''],
		'nile_route_story_headline'=>['label'=>__('Homepage story headline','nile-route'),'default'=>__('Egypt Is Not Just A Destination. It’s A Journey Through Time.','nile-route')],
		'nile_route_story_copy'=>['label'=>__('Homepage story text','nile-route'),'default'=>__('Move between monumental temples, river towns and open desert at your own pace. Nile Route arranges private transportation for sightseeing and journeys between Egypt’s southern landmarks.','nile-route')],
		'nile_route_destinations_title'=>['label'=>__('Destinations section title','nile-route'),'default'=>__('Choose your horizon.','nile-route')],
		'nile_route_service_title'=>['label'=>__('Services section title','nile-route'),'default'=>__('The freedom to take the long look.','nile-route')],
		'nile_route_service_copy'=>['label'=>__('Services section text','nile-route'),'default'=>__('Private transportation for sightseeing and intercity journeys, planned around your chosen stops and pickup.','nile-route')],
		'nile_route_journeys_title'=>['label'=>__('Journeys section title','nile-route'),'default'=>__('Journeys worth the detour.','nile-route')],
		'nile_route_reviews_title'=>['label'=>__('Reviews section title','nile-route'),'default'=>__('Guest notes from the road.','nile-route')],
		'nile_route_reviews_copy'=>['label'=>__('Reviews section introduction','nile-route'),'default'=>__('Read feedback from travelers who have shared their experience with Nile Route.','nile-route')],
		'nile_route_feedback_title'=>['label'=>__('Feedback form title','nile-route'),'default'=>__('Share your experience.','nile-route')],
		'nile_route_booking_title'=>['label'=>__('Booking section title','nile-route'),'default'=>__('Your next journey starts here.','nile-route')],
		'nile_route_footer_tagline'=>['label'=>__('Footer tagline','nile-route'),'default'=>__('Your Journey Through Timeless Egypt.','nile-route')],
		'nile_route_phone'=>['label'=>__('Telephone (international format)','nile-route'),'default'=>'+201008942985'],
		'nile_route_whatsapp'=>['label'=>__('WhatsApp number (digits only, international)','nile-route'),'default'=>'201008942985'],
		'nile_route_email'=>['label'=>__('Contact email','nile-route'),'default'=>''],
	];
	foreach ($settings as $id=>$config) {
		$is_image = in_array($id,['nile_route_hero_image','nile_route_story_image','nile_route_service_image'],true);
		$is_area = in_array($id,['nile_route_hero_title','nile_route_hero_copy','nile_route_story_headline','nile_route_story_copy','nile_route_service_copy','nile_route_reviews_copy'],true);
		$customize->add_setting($id,['default'=>$config['default'],'sanitize_callback'=>$is_image?'esc_url_raw':($is_area?'sanitize_textarea_field':'sanitize_text_field'),'transport'=>'refresh']);
		if ($is_image) { $customize->add_control(new WP_Customize_Image_Control($customize,$id,['section'=>'nile_route_brand','label'=>$config['label']])); }
		else { $customize->add_control($id,['section'=>'nile_route_brand','label'=>$config['label'],'type'=>$is_area?'textarea':'text']); }
	}
	$customize->add_section('nile_route_design',['title'=>__('Colors, type & layout','nile-route'),'panel'=>'nile_route_controls','priority'=>20,'description'=>__('These controls update site-wide design tokens. Site Identity, Menus and Additional CSS are standard WordPress tools.','nile-route')]);
	$colors = ['nile_route_color_nile'=>[__('Deep Nile','nile-route'),'#102d32'],'nile_route_color_gold'=>[__('Egyptian gold','nile-route'),'#c9a45c'],'nile_route_color_sand'=>[__('Desert sand','nile-route'),'#d8c3a5'],'nile_route_color_ivory'=>[__('Warm ivory','nile-route'),'#f7f3ea']];
	foreach ($colors as $id=>[$label,$default]) {
		$customize->add_setting($id,['default'=>$default,'sanitize_callback'=>'sanitize_hex_color','transport'=>'refresh']);
		$customize->add_control(new WP_Customize_Color_Control($customize,$id,['label'=>$label,'section'=>'nile_route_design']));
	}
	$customize->add_setting('nile_route_font_pair',['default'=>'editorial','sanitize_callback'=>static function($value){return in_array($value,['editorial','classic','clean'],true)?$value:'editorial';},'transport'=>'refresh']);
	$customize->add_control('nile_route_font_pair',['label'=>__('Typography style','nile-route'),'section'=>'nile_route_design','type'=>'select','choices'=>['editorial'=>__('Egyptian editorial','nile-route'),'classic'=>__('Classic serif','nile-route'),'clean'=>__('Clean sans serif','nile-route')]]);
	$customize->add_setting('nile_route_content_width',['default'=>1360,'sanitize_callback'=>static function($value){$value=absint($value);return in_array($value,[1120,1240,1360,1480],true)?$value:1360;},'transport'=>'refresh']);
	$customize->add_control('nile_route_content_width',['label'=>__('Page content width','nile-route'),'section'=>'nile_route_design','type'=>'select','choices'=>[1120=>'Compact · 1120px',1240=>'Balanced · 1240px',1360=>'Wide · 1360px',1480=>'Extra wide · 1480px']]);
	$customize->add_setting('nile_route_hero_height',['default'=>'920px','sanitize_callback'=>static function($value){return in_array($value,['760px','840px','920px'],true)?$value:'920px';},'transport'=>'refresh']);
	$customize->add_control('nile_route_hero_height',['label'=>__('Hero height','nile-route'),'section'=>'nile_route_design','type'=>'select','choices'=>['760px'=>__('Short','nile-route'),'840px'=>__('Medium','nile-route'),'920px'=>__('Tall','nile-route')]]);
	$customize->add_setting('nile_route_hero_shade',['default'=>'medium','sanitize_callback'=>static function($value){return in_array($value,['soft','medium','dramatic'],true)?$value:'medium';},'transport'=>'refresh']);
	$customize->add_control('nile_route_hero_shade',['label'=>__('Hero image overlay','nile-route'),'section'=>'nile_route_design','type'=>'select','choices'=>['soft'=>__('Soft','nile-route'),'medium'=>__('Balanced','nile-route'),'dramatic'=>__('Dramatic','nile-route')]]);
}
add_action('customize_register','nile_route_customize_register');
