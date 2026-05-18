<?php 


/**
 * Definir no wp-config.php
 */
if ( ! defined( 'ENVIROMENT_CLINICAMULHER' ) ) {
    define( 'ENVIROMENT_CLINICAMULHER', 'test' );//    test | prod 
}
if ( ! defined( 'API_CLIENT_ID_CLINICAMULHER' ) ) {
    define( 'API_CLIENT_ID_CLINICAMULHER', 'republica45' );// 
}
if ( ! defined( 'API_CLIENT_SECRET_CLINICAMULHER' ) ) {
    define( 'API_CLIENT_SECRET_CLINICAMULHER', 'evJIMyV8fyGs' );// 
}

if(ENVIROMENT_CLINICAMULHER=='prod'){
    define( 'API_URL_CLINICAMULHER', 'http://185.202.223.81:5004' ); 
    define( 'API_CLIENT_ID_CLINICAMULHER', 'republica45' ); 
    define( 'API_CLIENT_SECRET_CLINICAMULHER', 'evJIMyV8fyGs' ); 
}else{ 
    define( 'API_URL_CLINICAMULHER', 'http://185.202.223.81:5006' ); 
}


define( 'IBT_PLUGIN_URL_CLINICAMULHER', plugin_dir_url( __FILE__ ) );//slug da página de agendamento

define( 'IBT_PLUGIN_CLINICAMULHER_SERVER_DEV', ($_SERVER['SERVER_NAME']=='dev-lp.impulsionante.com.br'?true:false) );//slug da página de agendamento



/**
 * Definir no wp-config.php as seguintes constantes para habilitar o plugin apenas em páginas específicas, utilizando os IDs das páginas:
 */
if ( ! defined( 'CLINICAMULHER_CONFIG_IBT_PLUGIN_PAGES_ID_ENABLED' ) ) {
define( 'CLINICAMULHER_CONFIG_IBT_PLUGIN_PAGES_ID_ENABLED', [
    //Ambiente de Testes
    'test' => [
        90,       //Contato - Clínica Mulher
        2352,     //Teste Shortcode - Site Testes Improve
        2385,     //Teste Shortcode - Site Testes Improve
        662,     //Teste Shortcode - Site Testes Improve
    ],
    //Ambiente de Produção
    'prod' => [
        90,       //Contato - Clínica Mulher
    ],
] );   
}
define( 'IBT_PLUGIN_PAGES_ID_ENABLED_CLINICAMULHER', CLINICAMULHER_CONFIG_IBT_PLUGIN_PAGES_ID_ENABLED[ENVIROMENT_CLINICAMULHER] );  




/**
 * Definir no wp-config.php o IDs do campo oculto do formulário 
 * que representa o ID do Slot do Calendário selecionado (data e hora) 
 * para integração com a API da Salesforce. 
 */
if ( ! defined( 'CLINICAMULHER_CONFIG_IBT_PLUGIN_FORM_FIELD_CALENDAR_ID' ) ) {
define( 'CLINICAMULHER_CONFIG_IBT_PLUGIN_FORM_FIELD_CALENDAR_ID', [
    //Ambiente de Testes
    'test' => [
        'field26[]',       //Contato - Clínica Mulher
        'field30[]',     //Teste Shortcode - Site Testes Improve
    ],
    //Ambiente de Produção
    'prod' => [
        '-',       //Contato - Clínica Mulher
    ],
] );   
}
define( 'IBT_PLUGIN_CLINICAMULHER_FORM_FIELD_IDS', CLINICAMULHER_CONFIG_IBT_PLUGIN_FORM_FIELD_CALENDAR_ID[ENVIROMENT_CLINICAMULHER] );  

