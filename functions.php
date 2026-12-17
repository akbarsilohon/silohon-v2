<?php
/**
 * Root function tema silohon
 * 
 * @package silohon-v2
 * 
 * @link https://github.com/akbarsilohon/silohon-v2
 * 
 * @author Akbar Silohon
 * 
 * @link https://www.silohon.com
 */

define('SL2_NAME', 'Silohon V2');
define('SL2_URI', get_template_directory_uri());
define('SL2_DIR', get_template_directory());
define('SL2_LOGO', get_template_directory_uri() . '/assets/logo2.png');
define('SL2_ADMIN_ICON', get_template_directory_uri() . '/assets/favicon.min.svg');


if(is_admin()){
    require_once 'admin/index.php';
}

// Upstreaming function ------------------------
require_once 'functions/tema.php';


// Daftarkan css untuk view ---------------------
add_action('wp_enqueue_scripts', 'sl2_register_css_view');
function sl2_register_css_view(){
    wp_enqueue_style( 'sl2-google-font', 'https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap', array(), null, 'all' );
    wp_enqueue_style( 'sl2-style', get_stylesheet_uri(), array(), fileatime( SL2_DIR . '/style.css'), 'all' );
    wp_enqueue_script( 'sl2-script', SL2_URI . '/assets/main.js', [], fileatime( SL2_DIR . '/assets/main.js' ), true );
}