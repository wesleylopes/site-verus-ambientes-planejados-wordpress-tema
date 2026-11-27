<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#090a0c">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="sr-only" href="#conteudo">Pular para o conteúdo</a>
<header class="top"><div class="wrap nav">
<?php if (has_custom_logo()) { the_custom_logo(); } else { ?><a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Verus Ambientes Planejados — início"><img src="<?php echo esc_url(get_theme_file_uri('assets/images/brand-verus.jpg')); ?>" alt="Verus Ambientes Planejados"></a><?php } ?>
<nav class="links" id="links" aria-label="Navegação principal">
<a href="<?php echo esc_url(home_url('/#home')); ?>">Início</a>
<div class="dropdown"><button class="navGroup" type="button" onclick="toggleSubmenu(this)" aria-expanded="false">Ambientes <span aria-hidden="true">＋</span></button><div class="submenu">
<a href="<?php echo esc_url(verus_service_url('moveis')); ?>">Móveis planejados</a><a href="<?php echo esc_url(get_post_type_archive_link('verus_projeto')); ?>">Projetos realizados</a><a href="<?php echo esc_url(home_url('/#processo')); ?>">Como funciona</a>
</div></div>
<a href="<?php echo esc_url(verus_blog_url()); ?>">Inspiração</a>
<a href="<?php echo esc_url(verus_service_url('a-verus')); ?>">A Verus</a>
<div class="dropdown"><button class="navGroup" type="button" onclick="toggleSubmenu(this)" aria-expanded="false">Complementares <span aria-hidden="true">＋</span></button><div class="submenu">
<a href="<?php echo esc_url(verus_service_url('serralheria')); ?>">Serralheria</a><a href="<?php echo esc_url(verus_service_url('vidracaria')); ?>">Vidraçaria</a>
</div></div>
<a class="menuCta" href="<?php echo esc_url(verus_whatsapp_url('Olá, Verus! Gostaria de solicitar um orçamento.')); ?>" target="_blank" rel="noopener">Solicitar orçamento</a>
</nav>
<a class="btn outline" href="<?php echo esc_url(verus_whatsapp_url('Olá, Verus! Gostaria de solicitar um orçamento.')); ?>" target="_blank" rel="noopener">Solicitar orçamento</a>
<button class="menu" type="button" onclick="toggleMenu(this)" aria-label="Abrir menu" aria-expanded="false"><span class="burger-lines" aria-hidden="true"><i></i><i></i><i></i></span><span class="sr-only">Menu</span></button>
</div></header>
