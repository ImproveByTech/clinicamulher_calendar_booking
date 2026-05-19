<?php

// Detecta constantes pré-definidas (wp-config.php) ANTES de qualquer define() nosso.
// O resultado é usado pela página de admin para exibir o aviso.
$GLOBALS['ibt_cm_wp_config_leftovers'] = array_values( array_filter( [
    defined( 'ENVIROMENT_CLINICAMULHER' )                              ? 'ENVIROMENT_CLINICAMULHER'                              : null,
    defined( 'API_CLIENT_ID_CLINICAMULHER' )                          ? 'API_CLIENT_ID_CLINICAMULHER'                          : null,
    defined( 'API_CLIENT_SECRET_CLINICAMULHER' )                      ? 'API_CLIENT_SECRET_CLINICAMULHER'                      : null,
    defined( 'CLINICAMULHER_CONFIG_IBT_PLUGIN_PAGES_ID_ENABLED' )     ? 'CLINICAMULHER_CONFIG_IBT_PLUGIN_PAGES_ID_ENABLED'     : null,
    defined( 'CLINICAMULHER_CONFIG_IBT_PLUGIN_FORM_FIELD_CALENDAR_ID' ) ? 'CLINICAMULHER_CONFIG_IBT_PLUGIN_FORM_FIELD_CALENDAR_ID' : null,
] ) );

$_ibt_cm_opts = function_exists( 'get_option' ) ? get_option( 'ibt_clinicamulher_settings', [] ) : [];

$_ibt_cm_to_arr = function( $text ) {
    return array_values( array_filter( array_map( 'trim', explode( "\n", (string) $text ) ) ) );
};

define( 'API_URL_CLINICAMULHER',          $_ibt_cm_opts['api_url']          ?? '' );
define( 'API_CLIENT_ID_CLINICAMULHER',    $_ibt_cm_opts['api_client_id']    ?? '' );
define( 'API_CLIENT_SECRET_CLINICAMULHER',$_ibt_cm_opts['api_client_secret'] ?? '' );

define( 'IBT_PLUGIN_URL_CLINICAMULHER',         plugin_dir_url( __FILE__ ) );
define( 'IBT_PLUGIN_CLINICAMULHER_SERVER_DEV',  $_SERVER['SERVER_NAME'] === 'dev-lp.impulsionante.com.br' );

define( 'IBT_PLUGIN_PAGES_ID_ENABLED_CLINICAMULHER',
    array_map( 'intval', $_ibt_cm_to_arr( $_ibt_cm_opts['pages'] ?? '' ) )
);

define( 'IBT_PLUGIN_CLINICAMULHER_FORM_FIELD_IDS',
    $_ibt_cm_to_arr( $_ibt_cm_opts['fields'] ?? '' )
);

unset( $_ibt_cm_opts, $_ibt_cm_to_arr );
