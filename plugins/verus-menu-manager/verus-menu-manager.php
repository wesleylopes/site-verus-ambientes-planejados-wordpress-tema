<?php
/**
 * Plugin Name: Verus — Gerenciador de Menus
 * Description: Personaliza a visibilidade dos menus administrativos e reconhece automaticamente tipos de conteúdo personalizados.
 * Version: 1.0.0
 * Author: Verus
 */

defined('ABSPATH') || exit;

final class Verus_Menu_Manager {
    const SLUG = 'verus-menu-manager';
    const OPTION = 'verus_menu_visibility';

    private static $items = array();

    public static function init() {
        add_action('admin_menu', array(__CLASS__, 'register'));
        add_action('admin_post_verus_save_menu', array(__CLASS__, 'save'));
        add_action('admin_head', array(__CLASS__, 'filter_menu'), PHP_INT_MAX);
    }

    public static function register() {
        add_menu_page('Gerenciador de Menus', 'Gerenciador de Menus', 'manage_options', self::SLUG, array(__CLASS__, 'render'), 'dashicons-list-view', 81);
    }

    private static function is_custom_post_type($slug) {
        $query = wp_parse_url($slug, PHP_URL_QUERY);
        if (!$query) {
            return false;
        }
        parse_str($query, $args);
        $type = isset($args['post_type']) && is_string($args['post_type']) ? get_post_type_object($args['post_type']) : null;
        return $type && !$type->_builtin;
    }

    private static function is_locked($slug) {
        return in_array($slug, array('options-general.php', self::SLUG), true);
    }

    private static function default_visible($slug) {
        return self::is_locked($slug) || in_array($slug, array('verus-config', 'admin.php?page=verus-config'), true) || self::is_custom_post_type($slug);
    }

    public static function filter_menu() {
        global $menu;
        $overrides = (array) get_option(self::OPTION, array());

        foreach ((array) $menu as $item) {
            if (empty($item[2]) || strpos($item[2], 'separator') === 0 || empty($item[0])) {
                continue;
            }
            $slug = $item[2];
            $visible = self::is_locked($slug) || (array_key_exists($slug, $overrides) ? (bool) $overrides[$slug] : self::default_visible($slug));
            self::$items[$slug] = array(
                'label' => trim(wp_strip_all_tags($item[0])),
                'visible' => $visible,
            );
            if (!$visible) {
                remove_menu_page($slug);
            }
        }
    }

    public static function save() {
        if (!current_user_can('manage_options')) {
            wp_die('Acesso restrito.');
        }
        check_admin_referer('verus_save_menu');
        if (isset($_POST['reset'])) {
            delete_option(self::OPTION);
        } else {
            $values = isset($_POST['visibility']) && is_array($_POST['visibility']) ? wp_unslash($_POST['visibility']) : array();
            $overrides = (array) get_option(self::OPTION, array());
            foreach ($values as $slug => $value) {
                $slug = sanitize_text_field($slug);
                if (self::is_locked($slug)) {
                    continue;
                }
                if ($value === 'auto') {
                    unset($overrides[$slug]);
                } elseif (in_array($value, array('0', '1'), true)) {
                    $overrides[$slug] = (int) $value;
                }
            }
            update_option(self::OPTION, $overrides);
        }
        wp_safe_redirect(add_query_arg('updated', '1', admin_url('admin.php?page=' . self::SLUG)));
        exit;
    }

    public static function render() {
        if (!current_user_can('manage_options')) {
            wp_die('Acesso restrito.');
        }
        $overrides = (array) get_option(self::OPTION, array());
        ?>
        <div class="wrap">
            <h1>Gerenciador de Menus</h1>
            <p>Controle quais menus aparecem na barra lateral para todos os usuários. O modo automático mantém Configurações, Dados da Verus e tipos de conteúdo personalizados visíveis.</p>
            <?php if (isset($_GET['updated'])) : ?>
                <div class="notice notice-success is-dismissible"><p>Visibilidade atualizada.</p></div>
            <?php endif; ?>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <input type="hidden" name="action" value="verus_save_menu">
                <?php wp_nonce_field('verus_save_menu'); ?>
                <table class="widefat striped" style="max-width: 900px">
                    <thead><tr><th>Menu</th><th>Visibilidade</th><th>Estado atual</th></tr></thead>
                    <tbody>
                    <?php foreach (self::$items as $slug => $item) : ?>
                        <?php $value = array_key_exists($slug, $overrides) ? (string) $overrides[$slug] : 'auto'; ?>
                        <tr>
                            <td><?php echo esc_html($item['label']); ?></td>
                            <td>
                                <?php if (self::is_locked($slug)) : ?>
                                    Sempre visível
                                <?php else : ?>
                                    <select aria-label="<?php echo esc_attr($item['label']); ?>" name="<?php echo esc_attr('visibility[' . $slug . ']'); ?>">
                                        <option value="auto" <?php selected($value, 'auto'); ?>>Automático</option>
                                        <option value="1" <?php selected($value, '1'); ?>>Mostrar</option>
                                        <option value="0" <?php selected($value, '0'); ?>>Ocultar</option>
                                    </select>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $item['visible'] ? 'Visível' : 'Oculto'; ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <p><?php submit_button('Salvar alterações', 'primary', 'submit', false); ?>
                <button type="submit" name="reset" value="1" class="button">Restaurar padrão automático</button></p>
            </form>
        </div>
        <?php
    }
}

Verus_Menu_Manager::init();
