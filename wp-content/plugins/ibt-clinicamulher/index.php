<?php
/*
Plugin Name: IBT Clinica Mulher
Plugin URI: https://improvebytech.com/
Description: Plugin personalizado para funcionalidades do site Clinica Mulher. 
Version: 1.0.2
Author: Alexandre Pavon
Author URI: https://sigapavon.com.br/ 
License: GPL2
*/

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Evita acesso direto ao arquivo
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


require_once 'config.php';

if ( is_admin() ) {
    require_once 'admin-settings.php';
}

require_once 'load_resources.php';


// Código principal do plugin
function ibt_clinicamulher_init() {   
    global $post;
    define('POST_ID', $post->ID);
}
add_action( 'wp', 'ibt_clinicamulher_init' );



// Função do shortcode


// Registra o shortcode [ibt_alegriamed_exemplo]
add_shortcode( 'shortcode_ibt_clinicamulher_booking', function ( $atts ) {
    //define o idioma
    require_once 'functions.php';
    require_once 'lang.php';
    clinica_mulher_wizard_define_lang();
    
    global $post;

    ob_start();

    echo '<div id="ibt_master_block">';
    echo '<div id="ibt_master_section" class="ibt_master_section_loading">'; 
        require_once 'calendar.php';
    echo '</div></div>';
    
    return ob_get_clean();
} );





/**
 * 
 * /wp-admin/admin-ajax.php?action=clinica_mulher_ibt_get_slots
 * Deve receber um parâmetro team_id para filtrar os slots por médico ou especialidade, dependendo do que for implementado no backend.
 */
function clinica_mulher_ibt_get_slots() { 
    require_once 'functions.php';
    require_once 'lang.php';
    clinica_mulher_wizard_define_lang();
    
    
    $slots = clinica_mulher_SF_getAvailableSlots($_GET['team_id'] ?? 1102);
    echo json_encode($slots);exit;
}
// Registra o action AJAX para usuários logados e não-logados
add_action('wp_ajax_clinica_mulher_ibt_get_slots', 'clinica_mulher_ibt_get_slots');
add_action('wp_ajax_nopriv_clinica_mulher_ibt_get_slots', 'clinica_mulher_ibt_get_slots');

