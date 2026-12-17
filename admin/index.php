<?php
/**
 * Admin panel tema Silohon V2
 * 
 * @package silohon-v2
 * 
 * @link https://github.com/akbarsilohon/silohon-v2
 * 
 * @author Akbar Silohon
 * 
 * @link https://www.silohon.com
 */
add_action('admin_menu', function(){
    add_menu_page( SL2_NAME, SL2_NAME, 'manage_options', 'sl2', 'sl2_root_panel', SL2_ADMIN_ICON, 1 );
});