<?php
defined('ABSPATH') || exit;
/* Manual starter import. Source images are shipped locally; no remote requests. */
function verus_import_image($name,$label){
 static $cache=[];
 if(isset($cache[$name]))return $cache[$name];
 $old=get_posts(['post_type'=>'attachment','post_status'=>'inherit','fields'=>'ids','numberposts'=>1,'meta_key'=>'_verus_asset','meta_value'=>$name]);
 $file=get_theme_file_path('assets/images/'.basename($name)); if(!is_readable($file))wp_die('Imagem inicial indisponível.');
 if ($old && is_readable(get_attached_file($old[0])) && hash_file('sha256',get_attached_file($old[0])) === hash_file('sha256',$file)) return $cache[$name]=$old[0];
 $upload=wp_upload_bits($name,null,file_get_contents($file));if($upload['error'])wp_die(esc_html($upload['error']));
 $id=wp_insert_attachment(['post_mime_type'=>'image/jpeg','post_title'=>$label,'post_status'=>'inherit'],$upload['file'],0,true);if(is_wp_error($id))wp_die(esc_html($id->get_error_message()));
 update_post_meta($id,'_verus_asset',$name);update_post_meta($id,'_wp_attachment_image_alt',$label);
 wp_update_attachment_metadata($id,wp_generate_attachment_metadata($id,$upload['file']));return $cache[$name]=$id;
}
function verus_insert_once($type,$slug,$title,$fields=[]){
 $existing=get_page_by_path($slug,OBJECT,$type);
 $refresh=!empty($GLOBALS['verus_refresh_demo']);
 if ($type!=='page' && $refresh) {
   $known=get_posts(['post_type'=>$type,'post_status'=>['publish','draft','pending','private','future'],'meta_key'=>'_verus_demo_key','meta_value'=>$slug,'numberposts'=>1]);
   if($known)$existing=$known[0];
 }
 if($existing){
   if(!$refresh || $type==='page')return 0;
   $marked=get_post_meta($existing->ID,'_verus_demo_key',true)===$slug;
   $legacy=!empty($_POST['include_legacy']) && get_post_meta(get_post_thumbnail_id($existing),'_verus_asset',true);
   if(!$marked && !$legacy){$GLOBALS['verus_skipped']++;return 0;}
   $result=wp_update_post(array_merge($fields,['ID'=>$existing->ID,'post_title'=>$title]),true);
   if(is_wp_error($result))wp_die(esc_html($result->get_error_message()));
   update_post_meta($result,'_verus_demo_key',$slug);
   return $result;
 }
 $id=wp_insert_post(array_merge(['post_type'=>$type,'post_name'=>$slug,'post_title'=>$title,'post_status'=>'publish'],$fields),true);if(is_wp_error($id))wp_die(esc_html($id->get_error_message()));update_post_meta($id,'_verus_demo_key',$slug);return $id;
}
add_action('admin_post_verus_import',function(){
 if(!current_user_can('manage_options'))wp_die('Sem permissão.');check_admin_referer('verus_import');
 $GLOBALS['verus_refresh_demo']=isset($_POST['refresh_demo']);
 $GLOBALS['verus_skipped']=0;
 require_once ABSPATH.'wp-admin/includes/image.php';
 $items=json_decode(file_get_contents(__DIR__.'/projects.json'),true);
 foreach($items as $i=>$p){$slug=sanitize_title($p['title']);if(empty($GLOBALS['verus_refresh_demo']) && get_page_by_path($slug,OBJECT,'verus_projeto'))continue;
 $photos=[];foreach($p['images'] as $j=>$name)$photos[]=verus_import_image($name,$p['title'].' — vista '.($j+1));
 $content='';if(count($photos)>1){$content='<!-- wp:gallery {"linkTo":"media"} --><figure class="wp-block-gallery has-nested-images columns-default is-cropped">';
 foreach($photos as $aid){$src=wp_get_attachment_url($aid);$content.='<!-- wp:image {"id":'.(int)$aid.',"sizeSlug":"full","linkDestination":"media"} --><figure class="wp-block-image size-full"><a href="'.esc_url($src).'"><img src="'.esc_url($src).'" alt="'.esc_attr(get_post_meta($aid,'_wp_attachment_image_alt',true)).'" class="wp-image-'.(int)$aid.'"/></a></figure><!-- /wp:image -->';}$content.='</figure><!-- /wp:gallery -->';}
 $id=verus_insert_once('verus_projeto',$slug,$p['title'],['menu_order'=>$i,'post_excerpt'=>$p['description'],'post_content'=>$content]);
 if($id){update_post_meta($id,'_verus_fotos',$photos);set_post_thumbnail($id,$photos[0]);update_post_meta($id,'_verus_detalhes',implode("\n",$p['details']));}}
 $banners=[['Móveis planejados para viver melhor.','Projetos sob medida para a sua rotina.','projeto-cozinha-nichos-01.jpg','#projetos','Ver projetos'],['Da bancada ao último nicho.','Conheça as escolhas de cada projeto.','projeto-home-office.jpg','#projetos','Explorar o portfólio'],['Planeje seu próximo ambiente.','Converse com a equipe sobre o seu espaço.','projeto-cozinha-ilha-01.jpg','#contato','Fale com a Verus']];
 foreach($banners as $i=>[$t,$d,$img,$url,$btn]){$id=verus_insert_once('verus_banner','destaque-verus-'.($i+1),$t,['post_excerpt'=>$d,'menu_order'=>$i]);if($id){set_post_thumbnail($id,verus_import_image($img,$t));foreach(['rotulo'=>'Ambientes planejados','destino'=>$url,'botao'=>$btn] as $k=>$v)update_post_meta($id,'_verus_'.$k,$v);}}
 $articles=[['Como pensar uma cozinha para a rotina','Antes de desenhar os armários, acompanhe o caminho entre a geladeira, a pia e o fogão. Reserve uma bancada livre onde os alimentos são preparados.','projeto-cozinha-ilha-01.jpg'],['Como aproveitar melhor cada espaço','Meça os objetos que precisam de lugar. A altura das prateleiras pode acompanhar caixas, livros ou utensílios. Guarde perto das mãos o que é usado todos os dias.','projeto-closet-branco.jpg'],['Escolhas que fazem diferença no projeto','Compare amostras sob a luz do próprio ambiente. Observe o tom das portas junto à bancada e experimente os puxadores antes de definir o acabamento.','projeto-cozinha-nichos-01.jpg']];
 foreach($articles as [$t,$body,$img]){$id=verus_insert_once('verus_artigo',sanitize_title($t),$t,['post_content'=>'<!-- wp:paragraph --><p>'.esc_html($body).'</p><!-- /wp:paragraph -->']);if($id)set_post_thumbnail($id,verus_import_image($img,$t));}
 foreach(['a-verus'=>'A Verus','moveis'=>'Móveis planejados','serralheria'=>'Serralheria','vidracaria'=>'Vidraçaria'] as $slug=>$title)verus_insert_once('page',$slug,$title);
 wp_safe_redirect(add_query_arg(['page'=>'verus-config','verus_imported'=>1,'ignored'=>$GLOBALS['verus_skipped']],admin_url('admin.php')));exit;
});
add_action('admin_notices',function(){if(isset($_GET['verus_imported'])&&($_GET['page']??'')==='verus-config')echo '<div class="notice notice-success"><p>Conteúdo processado. Itens existentes preservados por falta de identificação como demo: '.absint($_GET['ignored']??0).'.</p></div>';});
