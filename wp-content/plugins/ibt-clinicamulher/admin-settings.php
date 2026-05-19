<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'admin_menu', 'ibt_clinicamulher_add_admin_menu' );
add_action( 'admin_init', 'ibt_clinicamulher_register_settings' );

function ibt_clinicamulher_add_admin_menu() {
    add_options_page(
        'IBT Clínica Mulher — Configurações',
        'IBT Clínica Mulher',
        'manage_options',
        'ibt-clinicamulher-settings',
        'ibt_clinicamulher_settings_page'
    );
}

function ibt_clinicamulher_register_settings() {
    register_setting(
        'ibt_clinicamulher_settings_group',
        'ibt_clinicamulher_settings',
        [ 'sanitize_callback' => 'ibt_clinicamulher_sanitize_settings' ]
    );
}

function ibt_clinicamulher_sanitize_settings( $input ) {
    $current = get_option( 'ibt_clinicamulher_settings', [] );
    $out     = [];

    $out['api_url']       = esc_url_raw( $input['api_url'] ?? '' );
    $out['api_client_id'] = sanitize_text_field( $input['api_client_id'] ?? '' );

    // Preserva o secret atual se o campo vier vazio (comportamento de campos password)
    $secret = sanitize_text_field( $input['api_client_secret'] ?? '' );
    $out['api_client_secret'] = $secret !== '' ? $secret : ( $current['api_client_secret'] ?? '' );

    $out['pages']      = sanitize_textarea_field( $input['pages']      ?? '' );
    $out['fields']     = sanitize_textarea_field( $input['fields']     ?? '' );
    $out['select_map'] = sanitize_textarea_field( $input['select_map'] ?? '' );
    $out['custom_css'] = wp_strip_all_tags( wp_unslash( $input['custom_css'] ?? '' ) );
    $out['custom_js']  = wp_unslash( $input['custom_js'] ?? '' );

    return $out;
}

function ibt_clinicamulher_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) return;

    $opts      = get_option( 'ibt_clinicamulher_settings', [] );
    $leftovers = $GLOBALS['ibt_cm_wp_config_leftovers'] ?? [];
    ?>
    <div class="wrap">
        <h1><?php echo esc_html( get_admin_page_title() ); ?></h1>

        <?php if ( ! empty( $leftovers ) ) : ?>
        <div class="notice notice-warning">
            <p>
                <strong>Atenção:</strong> As seguintes constantes ainda estão definidas no <code>wp-config.php</code> e devem ser removidas.
                O plugin as ignora e usa apenas os valores configurados abaixo:
                <?php foreach ( $leftovers as $c ) echo '<code>' . esc_html( $c ) . '</code> '; ?>
            </p>
        </div>
        <?php endif; ?>

        <p>Configure as variáveis do plugin.</p>

        <form method="post" action="options.php">
            <?php settings_fields( 'ibt_clinicamulher_settings_group' ); ?>

            <h2 class="title">Credenciais da API</h2>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="ibt_cm_api_url">URL do servidor</label></th>
                    <td>
                        <input type="url" id="ibt_cm_api_url"
                               name="ibt_clinicamulher_settings[api_url]"
                               value="<?php echo esc_attr( $opts['api_url'] ?? '' ); ?>"
                               class="regular-text" placeholder="http://000.000.000.00:0000">
                        <p class="description">URL base da API Salesforce, sem barra no final.</p>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="ibt_cm_client_id">API Client ID <small>(usuário)</small></label></th>
                    <td>
                        <input type="text" id="ibt_cm_client_id"
                               name="ibt_clinicamulher_settings[api_client_id]"
                               value="<?php echo esc_attr( $opts['api_client_id'] ?? '' ); ?>"
                               class="regular-text" autocomplete="off">
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="ibt_cm_client_secret">API Client Secret <small>(senha)</small></label></th>
                    <td>
                        <input type="password" id="ibt_cm_client_secret"
                               name="ibt_clinicamulher_settings[api_client_secret]"
                               value="<?php echo esc_attr( $opts['api_client_secret'] ?? '' ); ?>"
                               class="regular-text" autocomplete="new-password">
                        <p class="description">Deixe em branco para manter o valor já salvo.</p>
                    </td>
                </tr>
            </table>

            <h2 class="title">Páginas habilitadas</h2>
            <p>IDs das páginas WordPress onde o plugin será carregado. <strong>Um ID por linha.</strong></p>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="ibt_cm_pages">IDs das páginas</label></th>
                    <td>
                        <textarea id="ibt_cm_pages"
                                  name="ibt_clinicamulher_settings[pages]"
                                  rows="6" class="large-text code"><?php echo esc_textarea( $opts['pages'] ?? '' ); ?></textarea>
                        <p class="description">Ex: <code>90</code></p>
                    </td>
                </tr>
            </table>

            <h2 class="title">Campos do formulário (Slot do Calendário)</h2>
            <p>Campo oculto do formulário que receberá o ID do slot selecionado. <strong>Um campo por linha.</strong><br>
               Use o formato <code>FORM_ID|FIELD_ID</code> para atualizar somente no formulário com <code>data-id="FORM_ID"</code>.<br>
               Se não informar o <code>FORM_ID</code>, o campo será atualizado em <strong>todos</strong> os formulários da página.</p>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="ibt_cm_fields">Campos do formulário</label></th>
                    <td>
                        <textarea id="ibt_cm_fields"
                                  name="ibt_clinicamulher_settings[fields]"
                                  rows="6" class="large-text code"><?php echo esc_textarea( $opts['fields'] ?? '' ); ?></textarea>
                        <p class="description">Ex: <code>2|field26[]</code> (somente no formulário <code>data-id="2"</code>) &nbsp;|&nbsp; <code>field26[]</code> (todos os formulários)</p>
                    </td>
                </tr>
            </table>

            <h2 class="title">Mapeamento select → calendário</h2>
            <p>Relaciona cada valor do select com um <strong>teamId</strong> da API. Um mapeamento por linha no formato <code>FORM_ID|field_ID|VALOR DO SELECT=teamId</code>. Valores sem mapeamento ocultam o calendário.</p>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="ibt_cm_select_map">Mapeamento</label></th>
                    <td>
                        <textarea id="ibt_cm_select_map"
                                  name="ibt_clinicamulher_settings[select_map]"
                                  rows="6" class="large-text code"><?php echo esc_textarea( $opts['select_map'] ?? '' ); ?></textarea>
                        <p class="description">
                            Ex: <code>2|field24[]|MARCAR ANÁLISES=1102</code> (formulário <code>data-id="2"</code>, campo <code>field24[]</code>)<br>
                            Sem prefixo (<code>MARCAR ANÁLISES=1102</code>), aplica globalmente a qualquer formulário/campo.
                        </p>
                    </td>
                </tr>
            </table>

            <h2 class="title">CSS personalizado</h2>
            <p>Código CSS impresso no header <strong>somente nas páginas onde o calendário é exibido</strong>. Não inclua as tags <code>&lt;style&gt;</code>.</p>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="ibt_cm_custom_css">Código CSS</label></th>
                    <td>
                        <textarea id="ibt_cm_custom_css"
                                  name="ibt_clinicamulher_settings[custom_css]"
                                  rows="10" class="large-text code"><?php echo esc_textarea( $opts['custom_css'] ?? '' ); ?></textarea>
                    </td>
                </tr>
            </table>

            <h2 class="title">JavaScript personalizado</h2>
            <p>Código JS impresso no footer <strong>somente nas páginas onde o calendário é exibido</strong>. Não inclua as tags <code>&lt;script&gt;</code>.</p>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="ibt_cm_custom_js">Código JavaScript</label></th>
                    <td>
                        <textarea id="ibt_cm_custom_js"
                                  name="ibt_clinicamulher_settings[custom_js]"
                                  rows="10" class="large-text code"><?php echo esc_textarea( $opts['custom_js'] ?? '' ); ?></textarea>
                    </td>
                </tr>
            </table>

            <?php submit_button( 'Salvar Configurações' ); ?>
        </form>
    </div>
    <?php
}
