<?php

namespace Criarenet\BBBoleto;

use GuzzleHttp\Client as Guzzle;
class AuthenticationToken 
{

     /**
     * @var $environmentSetup
     * para instancia o objeto EnvironmentSetup
     * 
     */

    private $environmentSetup;

     /**
     * @var $callbackSetup
     * para instancia o objeto CallbackSetup
     * 
     */

    private $callbackSetup;


     /**
     * @var $guzzle
     * para instancia o objeto GuzzleHttp\Client
     * 
     */
    private $guzzle;

    /**
     * metodo construtor
     * 
     * @return void 
     * 
     */

    public function __construct()
    {
         $this->environmentSetup = new EnvironmentSetup();
         $this->guzzle           = new Guzzle();
    }

    /**
     * Metodo responsável por retorno do Token de acesso
     *  
     * @param array $data
     * 
     * @return array $response 
     *  
     */

    public function getToken($data)
    {

        $environment = $this->environmentSetup->setup($data['app_key']);

        $url  = $environment->getTokenUrl();
      
        $request = $this->guzzle->post($url,[
            'headers' => array(
                'gw-dev-app-key' => $data['app_key'] ,
                'Authorization' => $data['auth_code'],
                'Content-Type' => 'application/x-www-form-urlencoded',
            ),
            'verify' => false,
            'form_params' => array(
                'grant_type' => 'client_credentials',
                'client_id' =>  $data['client_id'],
                'client_secret' =>  $data['client_secret'] ,
                'scope' => 'cobrancas.boletos-info cobrancas.boletos-requisicao'
            )
        ]);

        $body = $request->getBody();

        $contents = $body->getContents();
       
        $result  =  json_decode($contents);
        
        $response['access_token'] = $result->access_token;
        
        return $response;

    }


}
