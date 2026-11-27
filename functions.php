<?php
defined('ABSPATH') || exit;
require_once __DIR__.'/inc/settings.php';
require_once __DIR__.'/inc/content.php';
require_once __DIR__.'/inc/starter.php';
require_once __DIR__.'/inc/project-form.php';
add_action('after_setup_theme', function(){
 foreach(['title-tag','post-thumbnails','responsive-embeds','align-wide','custom-logo','wp-block-styles'] as $support) add_theme_support($support);
 add_theme_support('html5',['gallery','caption','style','script']);
});
add_action('wp_enqueue_scripts',function(){
 wp_enqueue_style('verus',get_stylesheet_uri(),[],wp_get_theme()->get('Version'));
 wp_enqueue_script('verus',get_theme_file_uri('assets/js/site.js'),[],wp_get_theme()->get('Version'),true);
});
function verus_blog_url(){return get_post_type_archive_link('verus_artigo');}
function verus_service_url($slug){$page=get_page_by_path($slug); return $page && $page->post_status==='publish'?get_permalink($page):home_url('/#contato');}
function verus_whatsapp_url($message=''){ $n=preg_replace('/\D/','',verus_data('whatsapp'));return $n ? 'https://wa.me/'.$n.($message?'?text='.rawurlencode($message):'') : 'mailto:'.verus_data('email'); }
add_action('wp_head',function(){
 if(defined('WPSEO_VERSION')||defined('RANK_MATH_VERSION')||!is_front_page())return;
 $b=['@context'=>'https://schema.org','@type'=>'HomeAndConstructionBusiness','name'=>verus_data('empresa'),'url'=>home_url('/'),'email'=>verus_data('email'),'telephone'=>verus_data('telefone'),'address'=>verus_data('endereco'),'sameAs'=>array_values(array_filter(array_map('verus_data',['instagram','facebook','pinterest','youtube','linkedin'])))];
 echo '<script type="application/ld+json">'.wp_json_encode($b,JSON_HEX_TAG|JSON_HEX_AMP).'</script>';
});
