<?php
// Normalize legacy banner copy for every viewport before escaping the output.
$banner_copy = static function ($text) {
    $text = html_entity_decode(wp_strip_all_tags((string) $text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = preg_replace('~(?:[\h]*[,|–—-][\h]*|\h+)?(?:\bem\h+)?\bSenador\h+Canedo\b(?:[\h]*[/–-][\h]*GO\b)?~iu', '', $text);
    return trim($text);
};
$slides = get_posts(['post_type'=>'verus_banner','post_status'=>'publish','numberposts'=>-1,'orderby'=>['menu_order'=>'ASC','ID'=>'ASC']]);
?>
<div class="hero vIntro">
 <div class="heroCopy"><h1>Móveis planejados sob medida</h1>
 <p>Tem uma planta, uma foto ou uma ideia? Conte qual ambiente você quer planejar.</p>
 <a class="btn" href="<?php echo esc_url(verus_whatsapp_url('Olá! Quero conversar sobre um projeto de móveis planejados.')); ?>">Conversar sobre meu projeto →</a>
 <a class="vSecondary" href="#projetos">Ver projetos realizados ↓</a></div>
 <div class="vCarousel" aria-label="Destaques da Verus">
 <?php foreach ($slides as $i=>$slide): $url=get_post_meta($slide->ID,'_verus_destino',true); ?>
 <div class="vSlide" <?php if($i)echo 'hidden'; ?>><div class="heroImage"><?php if(has_post_thumbnail($slide)) echo get_the_post_thumbnail($slide,'large'); else { ?><img src="<?php echo esc_url(get_theme_file_uri('assets/images/projeto-cozinha-nichos-01.jpg')); ?>" alt="Cozinha planejada com nichos iluminados"><?php } ?></div>
 <div class="vBannerCaption"><small><?php echo esc_html(get_post_meta($slide->ID,'_verus_rotulo',true)); ?></small><strong><?php echo esc_html($banner_copy(get_the_title($slide))); ?></strong><?php if(has_excerpt($slide))echo '<span>'.esc_html($banner_copy($slide->post_excerpt)).'</span>'; if($url): ?><a href="<?php echo esc_url($url); ?>"><?php echo esc_html(get_post_meta($slide->ID,'_verus_botao',true) ?: 'Saiba mais'); ?> →</a><?php endif; ?></div></div><?php endforeach; ?>
 <?php if(!$slides): ?><div class="heroImage"><img src="<?php echo esc_url(get_theme_file_uri('assets/images/projeto-cozinha-nichos-01.jpg')); ?>" alt="Cozinha planejada com nichos iluminados"></div><?php endif; ?>
 <?php if(count($slides)>1): ?><nav class="vControls" aria-label="Escolher banner">
 <span class="vCount" aria-live="polite">01 / <?php echo esc_html(sprintf('%02d',count($slides))); ?></span>
 <div class="vTracks"><?php foreach ($slides as $index=>$item): ?><button type="button" data-slide="<?php echo (int)$index; ?>" aria-label="<?php echo esc_attr('Banner '.($index+1).' — '.$banner_copy(get_the_title($item))); ?>" aria-current="<?php echo $index===0?'true':'false'; ?>"></button><?php endforeach; ?></div>
 <button class="vDirection" type="button" data-step="-1" aria-label="Banner anterior">←</button>
 <button class="vDirection" type="button" data-step="1" aria-label="Próximo banner">→</button>
 </nav><?php endif; ?>
 </div></div>
