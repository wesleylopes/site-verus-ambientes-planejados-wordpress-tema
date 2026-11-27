<?php
defined('ABSPATH') || exit;
// Projects have a single form; banners and inspirations keep their normal editors.
add_filter('use_block_editor_for_post_type',function($use,$type){return $type==='verus_projeto'?false:$use;},10,2);
add_action('init',function(){remove_post_type_support('verus_projeto','editor');},20);
function verus_block_photo_ids($block){
 $ids=$block['attrs']['ids']??[];
 foreach($block['innerBlocks']??[] as $child){if($child['blockName']==='core/image'&&!empty($child['attrs']['id']))$ids[]=$child['attrs']['id'];}
 if(!$ids && !empty($block['innerHTML'])){preg_match_all('/wp-image-([0-9]+)/',$block['innerHTML'],$m);$ids=$m[1];}
 return array_values(array_unique(array_filter(array_map('absint',(array)$ids),'wp_attachment_is_image')));
}
function verus_project_photos($post){
 if(metadata_exists('post',$post->ID,'_verus_fotos'))return (array)get_post_meta($post->ID,'_verus_fotos',true);
 $ids=[];foreach(parse_blocks($post->post_content) as $b)if($b['blockName']==='core/gallery')$ids=array_merge($ids,verus_block_photo_ids($b));return array_values(array_unique($ids));
}
function verus_project_text($post){
 $text='';foreach(parse_blocks($post->post_content) as $b){if($b['blockName']==='core/gallery' && verus_block_photo_ids($b))continue;$text.=serialize_block($b);}return trim($text);
}
function verus_detail_labels(){return ['cliente'=>'Cliente','local'=>'Localização','materiais'=>'Materiais e acabamentos','medidas'=>'Medidas','ano'=>'Ano de conclusão','detalhes'=>'Outros detalhamentos'];}
add_action('add_meta_boxes_verus_projeto',function(){
 remove_meta_box('postimagediv','verus_projeto','side');remove_meta_box('postexcerpt','verus_projeto','normal');
 add_meta_box('verus-project-form','Ficha do projeto','verus_project_form','verus_projeto','normal','high');
});
function verus_project_form($p){
 wp_nonce_field('verus_project_save','verus_project_token');$cover=get_post_thumbnail_id($p); ?>
<div id="verus-project">
<h3>1. Imagem da capa</h3><p>Esta foto aparece na listagem e na abertura do projeto.</p>
<input type="hidden" name="verus_capa" id="v-cover-id" value="<?php echo absint($cover); ?>"><div id="v-cover-view"><?php if($cover)echo wp_get_attachment_image($cover,'medium'); ?></div>
<button type="button" class="button" data-action="cover">Escolher ou trocar capa</button> <button type="button" class="button-link" data-action="clear-cover">Remover capa</button>
<h3><label for="v-excerpt">2. Descrição do projeto</label></h3><textarea id="v-excerpt" class="widefat" name="excerpt" rows="5"><?php echo esc_textarea($p->post_excerpt); ?></textarea>
<h3>3. Galeria de fotos</h3><p>Selecione várias imagens. Use as setas para definir a ordem de exibição.</p><ul id="v-photo-list">
<?php foreach(verus_project_photos($p) as $id){if(!wp_attachment_is_image($id))continue; ?><li data-id="<?php echo absint($id); ?>"><?php echo wp_get_attachment_image($id,'thumbnail'); ?><div><button type="button" class="button" data-action="up" aria-label="Mover foto para antes">←</button> <button type="button" class="button" data-action="down" aria-label="Mover foto para depois">→</button> <button type="button" class="button-link-delete" data-action="remove">Remover</button></div></li><?php } ?></ul>
<input type="hidden" id="v-photo-ids" name="verus_fotos" value="<?php echo esc_attr(implode(',',verus_project_photos($p))); ?>"><button type="button" class="button" data-action="photos">Adicionar fotos à galeria</button>
<h3>4. Detalhamentos</h3><p>Preencha os campos que se aplicam a este trabalho. Campos vazios não aparecem no site.</p>
<?php foreach(verus_detail_labels() as $key=>$label): ?><p><label for="v-<?php echo esc_attr($key); ?>"><strong><?php echo esc_html($label); ?></strong></label><br><textarea id="v-<?php echo esc_attr($key); ?>" name="verus_extra[<?php echo esc_attr($key); ?>]" class="widefat" rows="<?php echo $key==='detalhes'?3:1; ?>"><?php echo esc_textarea(get_post_meta($p->ID,'_verus_'.$key,true)); ?></textarea></p><?php endforeach; ?>
</div><?php }
add_action('admin_enqueue_scripts',function($hook){$screen=get_current_screen();if(!$screen||$screen->post_type!=='verus_projeto'||!in_array($hook,['post.php','post-new.php'],true))return;wp_enqueue_media();wp_enqueue_script('verus-form',get_theme_file_uri('assets/js/project-form.js'),['media-editor'],'2.1.0',true);wp_add_inline_style('common','#verus-project h3{margin-top:24px;border-top:1px solid #ddd;padding-top:14px}#v-photo-list{display:flex;flex-wrap:wrap;gap:12px}#v-photo-list li{border:1px solid #ddd;padding:8px}#v-photo-list img{width:140px;height:100px;object-fit:cover;display:block;margin-bottom:6px}#v-cover-view img{max-width:100%;height:auto;max-height:200px}');});
add_action('save_post_verus_projeto',function($id){
 if(wp_is_post_revision($id)||wp_is_post_autosave($id)||!current_user_can('edit_post',$id)||empty($_POST['verus_project_token'])||!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['verus_project_token'])),'verus_project_save'))return;
 if(isset($_POST['verus_capa'])){$img=absint($_POST['verus_capa']);if(!$img)delete_post_thumbnail($id);elseif(wp_attachment_is_image($img))set_post_thumbnail($id,$img);}
 if(isset($_POST['verus_fotos'])&&is_string($_POST['verus_fotos'])){$photos=array_values(array_unique(array_filter(wp_parse_id_list(wp_unslash($_POST['verus_fotos'])),'wp_attachment_is_image')));update_post_meta($id,'_verus_fotos',$photos);}
 foreach(verus_detail_labels() as $k=>$unused){$v=$_POST['verus_extra'][$k]??null;if(is_string($v))update_post_meta($id,'_verus_'.$k,sanitize_textarea_field(wp_unslash($v)));}
});
