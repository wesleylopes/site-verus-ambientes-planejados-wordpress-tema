<?php
defined('ABSPATH') || exit;
function verus_fields(){return [
 'empresa'=>['Nome da empresa','text','Verus Ambientes Planejados'],'cnpj'=>['CNPJ (opcional)','text',''],'telefone'=>['Telefone de contato','tel','+55 (62) 99376-7872'],'whatsapp'=>['WhatsApp com código do país e DDD','tel','5562993767872'],'email'=>['E-mail','email','contato@verusambientesplanejados.com.br'],'endereco'=>['Endereço','text','Rua JS 6, 284, Qd. 04 Lt. 12, Jardim Sevilha, Senador Canedo/GO, CEP 75262-481'],'horario'=>['Horário de atendimento','text',''],'instagram'=>['Instagram','url','https://www.instagram.com/verus_ambientes_planejados/'],'facebook'=>['Facebook','url',''],'pinterest'=>['Pinterest','url',''],'youtube'=>['YouTube','url',''],'linkedin'=>['LinkedIn','url',''],'termos'=>['Link dos termos de uso','url','']];}
function verus_data($key){$s=get_option('verus_cadastro',[]);return $s[$key]??verus_fields()[$key][2];}
add_action('admin_init',function(){register_setting('verus_config','verus_cadastro',['sanitize_callback'=>function($v){$out=[];foreach(verus_fields() as $k=>$f){$x=is_array($v)&&is_string($v[$k]??null)?$v[$k]:'';$out[$k]=$f[1]==='url'?esc_url_raw($x,['https','http']):($f[1]==='email'?sanitize_email($x):sanitize_text_field($x));}return $out;}]);});
add_action('admin_menu',function(){add_menu_page('Dados da Verus','Dados da Verus','manage_options','verus-config','verus_settings_page','dashicons-store',24);});
function verus_settings_page(){ ?>
<div class="wrap"><h1>Dados da Verus</h1><?php settings_errors(); ?><p>Estes dados alimentam o contato e o rodapé. Deixe redes sem perfil em branco.</p><form method="post" action="options.php"><?php settings_fields('verus_config'); ?><table class="form-table"><?php foreach(verus_fields() as $k=>$f): ?><tr><th><label for="v-<?php echo esc_attr($k); ?>"><?php echo esc_html($f[0]); ?></label></th><td><input class="regular-text" id="v-<?php echo esc_attr($k); ?>" type="<?php echo esc_attr($f[1]); ?>" name="verus_cadastro[<?php echo esc_attr($k); ?>]" value="<?php echo esc_attr(verus_data($k)); ?>"></td></tr><?php endforeach; ?></table><?php submit_button(); ?></form><hr><h2>Conteúdo inicial da Verus</h2><p>Adicione os seis projetos com fotos, três banners, três inspirações e as páginas institucionais. Conteúdos existentes com os mesmos identificadores não serão substituídos.</p><form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"><input type="hidden" name="action" value="verus_import"><?php wp_nonce_field('verus_import'); submit_button('Carregar conteúdo inicial','secondary'); ?></form>
<hr><h2>Atualizar demonstração</h2>
<p>Reaplica os textos, as capas e as galerias do pacote aos projetos, banners e inspirações de demonstração. Edições manuais nesses itens serão substituídas. Itens da demonstração ausentes serão criados.</p>
<form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" onsubmit="return confirm('Reaplicar o conteúdo de demonstração agora?');">
<input type="hidden" name="action" value="verus_import"><input type="hidden" name="refresh_demo" value="1">
<?php wp_nonce_field('verus_import'); ?>
<label><input type="checkbox" name="include_legacy" value="1"> Incluir itens de versões anteriores que ainda usam o endereço e a capa de demonstração.</label>
<?php submit_button('Atualizar imagens e textos da demo','primary'); ?></form></div>
<?php }
