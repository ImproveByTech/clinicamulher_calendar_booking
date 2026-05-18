<?php  
require_once __DIR__ . '/vendor/autoload.php';
require_once 'config.php';

use Symfony\Component\HttpClient\HttpClient;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface;




/**
 * Faz uma requisição POST para um endpoint da API, com token de autenticação.
 * Se o token expirar, faz o refresh automaticamente e tenta novamente.
 *
 * @param string $endpoint Nome do endpoint (ex: '/minha-rota')
 * @param string $method Método de envio (post|get)
 * @param array $body Dados para enviar no corpo da requisição (opcional)
 * @return array|WP_Error Resposta da API ou erro
 */
function clinica_mulher_ibt_wizard_api_request($endpoint, $method,$body = []) { 
    $base_url = API_URL_CLINICAMULHER;
    $token = get_option('ibt_wizard_mulher_api_token', null);

    $response = clinica_mulher_ibt_wizard_api_request_call($base_url . $endpoint, $method, $body, $token);

    // Se o token expirou ou inválido, tenta refrescar e refaz a chamada
    if (is_wp_error($response) || (isset($response['code']) && in_array($response['code'], [401, 'invalid_token']))) {
        $token = clinica_mulher_ibt_wizard_api_refresh_token();
        if (!$token) {
            return new WP_Error('token_refresh_failed', 'Não foi possível atualizar o token.');
        }
        $response = clinica_mulher_ibt_wizard_api_request_call($base_url . $endpoint, $method, $body, $token);
    }

    return $response;
}

/**
 * Executa a requisição POST propriamente dita.
 */
function clinica_mulher_ibt_wizard_api_request_call($url, $method, $body, $token) {
    $httpClient = HttpClient::create();

    try {
        $response = $httpClient->request(
            strtoupper($method) === 'GET' ? 'GET' : 'POST',
            $url,
            [
                // se quiser forçar HTTP/1.1 (às vezes ajuda em SF sandbox):
                // 'http_version' => '1.1',

                'headers' => [
                    'Authorization' => 'Bearer ' . $token,
                    'Accept'        => 'application/json',
                    'Content-Type'        => 'multipart/form-data',
                ],
                // deixa o client serializar e setar Content-Type automaticamente:
                'body'    => $body,
                'timeout' => 20,
            ]
        );

        // Não dê exit antes de consumir a resposta.
        $status  = $response->getStatusCode();     // isso já evita exception no __destruct
        $content = $response->getContent(false);   // false => não lança exception em 4xx/5xx
        // Opcional: log para comparar com o Postman
        // error_log("SF RESP($status): " . $content);

        // Se a API sempre retorna JSON:
        $data = json_decode($content, true);

        if ($status === 401) {
            return ['code' => 401, 'message' => 'Token inválido ou expirado'];
        }
        if ($status >= 400) {
            // devolve payload de erro do Apex (útil p/ depurar)
            return new WP_Error('sf_api_error', "HTTP $status", ['response' => $data ?: $content]);
        }

        return $data ?: $content;

    } catch (ClientExceptionInterface|RedirectionExceptionInterface|ServerExceptionInterface|TransportExceptionInterface $e) {
        // Exceptions específicas do HttpClient
        return new WP_Error('http_client_exception', $e->getMessage(), ['exception' => $e]);
    } catch (\Exception $e) {
        return new WP_Error('http_exception', $e->getMessage(), ['exception' => $e]);
    }
}

/**
 * Faz refresh do token usando client_id e client_secret.
 * Salva o novo token em options.
 */
function clinica_mulher_ibt_wizard_api_refresh_token() {
    $url = API_URL_CLINICAMULHER . '/token';
    $body = [
        'username'     => API_CLIENT_ID_CLINICAMULHER,
        'password' => API_CLIENT_SECRET_CLINICAMULHER,
    ];

    $httpClient = HttpClient::create();
     try {
        $result = $httpClient->request('POST', $url, [
            'headers' => [
                
            ],
            'body' => $body,
            'timeout' => 20,
        ]);
        $data = $result->toArray();

        if (isset($data['access_token'])) {
            update_option('ibt_wizard_mulher_api_token', $data['access_token']);
            return $data['access_token'];
        }

    } catch (\Symfony\Component\HttpClient\Exception\ClientException $e) {
        if ($e->getCode() === 401) {
            return ['code' => 401, 'message' => 'Token inválido ou expirado'];
        }
        return new WP_Error('http_client_exception', $e->getMessage(), ['exception' => $e]);
    } catch (\Exception $e) {
        return new WP_Error('http_exception', $e->getMessage(), ['exception' => $e]);
    }

    return false;
}



/**
 * Busca em Salesforce e retorna a lista de slots do médico selecionado ou de todos os da especialidade/consultation selecionada
 */
function clinica_mulher_SF_getAvailableSlots($team_id){

    $slots_filtered = [];

    $body = [
                "teamfk"=> $team_id
            ];
            
    $slots = clinica_mulher_ibt_wizard_api_request('/sf_get_slots','post',$body ); 


    if(is_wp_error($slots)){ 
        return [
            'all' => [],
            'by_date' => [],
            'error' => $slots->error_data['sf_api_error']['response']['detail'],
        ];
    }
    
    

    //trecho que pega offline o JSON
    //$slots = json_decode(file_get_contents(__DIR__ . '/slots.json'), true);
    
    if(is_array($slots) && isset($slots) && isset($slots['slots']) && is_array($slots['slots'])) {
        $slots_all = $slots['slots'];
    }

    $slots_date = [];
    for($i=0; $i<count($slots_all); $i++) {
        $dateString = $slots_all[$i]['startDate'];
        // Ajusta o fuso de +0000 para +00:00
        $dateString = preg_replace('/(\+|\-)(\d{2})(\d{2})$/', '$1$2:$3', $dateString);
        // Cria objeto DateTime
        $date = new DateTime($dateString);

        $slots_all[$i]['time'] = $date->format('H:i');
        $slots_all[$i]['year'] = intval($date->format('Y'));
        $slots_all[$i]['month'] = intval($date->format('m'));
        $slots_all[$i]['day'] = intval($date->format('d'));

        $slots_all[$i]['date'] = $date->format('d-m-Y');
        
        $slots_date[($date->format('Y-m-d'))] [] = $slots_all[$i];
    }

    return [
        'events' => $slots_all,
        'by_date' => $slots_date,
    ];
}




/**
 * Manipulação de cookies
 */
function clinica_mulher_wizard_set_cookie($cookie_name,$object) {
    $_SESSION[$cookie_name] = $object;
}
function clinica_mulher_wizard_get_cookie($cookie_name) {
    if( isset( $_SESSION[$cookie_name] ) ) {
        return $_SESSION[$cookie_name];
    } else {
        return null;
    }
}
function clinica_mulher_wizard_del_cookie($cookie_name) {
    unset( $_SESSION[$cookie_name]);
}
function clinica_mulher_wizard_clear_cookies() {
    unset( $_SESSION);
    session_unset();
}

function clinica_mulher_wizard_define_lang() {
    $path  = strtolower( trim( parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' ) );
    $first = explode( '/', $path )[0] ?? '';

    if ( $first === 'en' ) { 
        $lang = 'EN';
    } else {
        $lang = 'PT';
    }

    if ( ! defined( 'IBT_LANG_CLINICAMULHER' ) ) {
        define( 'IBT_LANG_CLINICAMULHER', $lang );
    }


}

