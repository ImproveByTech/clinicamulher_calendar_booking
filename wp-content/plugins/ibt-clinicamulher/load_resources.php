<?php


/**
 * Registra os estilos
 */
function clinica_mulher_ibt_my_register_scripts($hook) {

	if (is_admin() || !is_singular()) return;

	  global $post;
    if (!$post instanceof WP_Post) return;

	if( ! in_array( $post->ID, IBT_PLUGIN_PAGES_ID_ENABLED_CLINICAMULHER ) ) return;

	// create my own version codes
	$my_js_ver  = date("ymd-Gis", filemtime( plugin_dir_path( __FILE__ ) . 'assets/script.js' ));
	$my_css_ver = date("ymd-Gis", filemtime( plugin_dir_path( __FILE__ ) . 'assets/style.css' ));

	// empilha o script do plugin
	wp_register_script('ibt-clinicamulher-plugin_js',plugins_url( 'assets/script.js', __FILE__ ),['jquery'], $my_js_ver,true );
    
	// empilha o script do Bootstrap
    wp_register_script('ibt-clinicamulher-bootstrap_js', plugins_url( 'assets/bootstrap-5-3-7/script.js', __FILE__ ),[], $my_js_ver,true );
	
    // empilha o script do FontAwesome
    //wp_register_script('ibt-clinicamulher-fontawesome', "https://kit.fontawesome.com/abfb2bb6bd.js" );
	
	// empilha o CSS do plugin
	wp_register_style( 'ibt-clinicamulher-plugin_css', 	plugins_url( 'assets/style.css', 	 __FILE__ ), false,   $my_css_ver );
	wp_register_style( 'ibt-clinicamulher-plugin_css_font', 	'https://fonts.googleapis.com/css2?family=DM+Serif+Text:ital@0;1&family=Lora:ital,wght@0,400..700;1,400..700&family=Outfit:wght@100..900&display=swap', ['ibt-clinicamulher-plugin_css'] );
	// empilha o CSS do Bootstrap
	wp_register_style( 'ibt-clinicamulher-bootstrap_css', 	plugins_url( 'assets/bootstrap-5-3-7/ibt-bootstrap-scoped.css', 	 __FILE__ ), false,   $my_css_ver );

	
	wp_enqueue_script('jquery');
	// empilha o script do plugin
	wp_enqueue_script( 'ibt-clinicamulher-plugin_js' );
	
	// empilha o script do Bootstrap
	wp_enqueue_script( 'ibt-clinicamulher-bootstrap_js');

	// empilha o script do FontAwesome
	//wp_enqueue_script( 'ibt-clinicamulher-fontawesome' );

	// empilha o CSS do plugin
	wp_enqueue_style ( 'ibt-clinicamulher-plugin_css' );
	wp_enqueue_style ( 'ibt-clinicamulher-plugin_css_font' );
	// empilha o CSS do Bootstrap
	wp_enqueue_style ( 'ibt-clinicamulher-bootstrap_css' );
	

	// empilha o CSS do calendário
	$my_css_ver = date("ymd-Gis", filemtime( plugin_dir_path( __FILE__ ) . 'assets/calendar-04/css/style.css' ));
	wp_register_style( 'ibt-clinicamulher-calendar_css', 	plugins_url( 'assets/calendar-04/css/style.css', 	 __FILE__ ), false,   $my_css_ver );
	
	// empilha o script do Bootstrap
	$my_js_ver = date("ymd-Gis", filemtime( plugin_dir_path( __FILE__ ) . 'assets/calendar-04/js/main.js' ));
	wp_register_script('ibt-clinicamulher-calendar_js_popper', plugins_url( 'assets/calendar-04/js/popper.js', __FILE__ ) ,[], $my_js_ver,true );
	
	//wp_register_script('ibt-clinicamulher-calendar_js_main', plugins_url( 'assets/calendar-04/js/main.js', __FILE__ ), array('ibt-clinicamulher-calendar_js_popper'), $my_js_ver ,true );


	wp_enqueue_style ( 'ibt-clinicamulher-calendar_css' );

	// empilha o script do Bootstrap
	wp_enqueue_script( 'ibt-clinicamulher-calendar_js_popper');
	
	//wp_enqueue_script( 'ibt-clinicamulher-calendar_js_main' );


}
add_action('wp_enqueue_scripts', 'clinica_mulher_ibt_my_register_scripts');

/**
 * Adiciona uma tag no header do site.
 */
function clinica_mulher_ibt_add_header_css() {
	if ( is_admin() || ! is_singular() ) return;
	global $post;
	if ( ! $post instanceof WP_Post ) return;
	if ( ! in_array( $post->ID, IBT_PLUGIN_PAGES_ID_ENABLED_CLINICAMULHER ) ) return;

	$custom_css = get_option( 'ibt_clinicamulher_settings', [] )['custom_css'] ?? '';
	if ( $custom_css !== '' ) {
		echo '<style id="ibt-clinicamulher-custom-css">' . $custom_css . '</style>' . "\n";
	}
}
add_action( 'wp_head', 'clinica_mulher_ibt_add_header_css' );

function clinica_mulher_ibt_add_header_tag() {
	$plugin_file = WP_PLUGIN_DIR . '/ibt-clinicamulher/index.php';
	$plugin_data = get_plugin_data($plugin_file);

	$versao = $plugin_data['Version'];
	$wp_version = get_bloginfo('version');
	$php_version = PHP_VERSION;

	// Ajuste a tag conforme a necessidade do plugin.
	echo '<meta name="ibt-clinicamulher-plugin-version" content="' . esc_attr($versao) . '" />' . "\n";
	echo '<meta name="ibt-clinicamulher-wordpress-version" content="' . esc_attr($wp_version) . '" />' . "\n";
	echo '<meta name="ibt-clinicamulher-php-version" content="' . esc_attr($php_version) . '" />' . "\n";
}
add_action('wp_head', 'clinica_mulher_ibt_add_header_tag');

/**
 * Adiciona uma tag no header do site.
 */
function clinica_mulher_ibt_add_footer_shortcode() {
	global $post;
	if( ! in_array( $post->ID, IBT_PLUGIN_PAGES_ID_ENABLED_CLINICAMULHER ) ) return;
	if (is_admin() || !is_singular()) return;

	echo '<div id="ibt-calendar-wrapper" style="display: '.(isset($_GET['show_calendar'])&&$_GET['show_calendar']==1 ? 'block':'none').';">';
	echo do_shortcode('[shortcode_ibt_clinicamulher_booking]');
	echo '</div>';

	$ibt_cm_opts = get_option( 'ibt_clinicamulher_settings', [] );

	$select_map = [];
	foreach ( array_filter( array_map( 'trim', explode( "\n", $ibt_cm_opts['select_map'] ?? '' ) ) ) as $line ) {
		$eq = explode( '=', $line, 2 );
		if ( count( $eq ) !== 2 || trim( $eq[0] ) === '' ) continue;
		$left    = trim( $eq[0] );
		$team_id = intval( trim( $eq[1] ) );
		$pipes   = explode( '|', $left, 3 );
		if ( count( $pipes ) === 3 ) {
			$select_map[] = [
				'form_id'  => trim( $pipes[0] ),
				'field_id' => trim( $pipes[1] ),
				'value'    => trim( $pipes[2] ),
				'team_id'  => $team_id,
			];
		} else {
			$select_map[] = [
				'form_id'  => '*',
				'field_id' => '*',
				'value'    => $left,
				'team_id'  => $team_id,
			];
		}
	}
	echo '<script>window.ibt_cm_select_map = ' . wp_json_encode( $select_map ) . ';</script>' . "\n";

	$custom_js = $ibt_cm_opts['custom_js'] ?? '';
	if ( $custom_js !== '' ) {
		echo '<script>' . $custom_js . '</script>' . "\n";
	}

}
add_action('wp_footer', 'clinica_mulher_ibt_add_footer_shortcode');




