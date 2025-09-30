<?php

namespace Criarenet\BBBoleto;

/**
 * Class Environment
 *
 * @package Mjbezer\BBBoleto
 */

class Environment {
    private $token;

    private $apiQuery;

    private $authorize;

    private $queryTitle;

    /**
     * Environment constructor.
     *
     * @param $token
     * @param $apiQuery
     */
    private function __construct($authorize, $token, $apiQuery, $queryTitle)
    {
        $this->token      = $token;
        $this->apiQuery   = $apiQuery;
        $this->authorize  = $authorize;
        $this->queryTitle = $queryTitle;
    }

    /**
     * @return Environment
     */
    public static function sandbox($appKey)
    {
        $authorize  = 'https://oauth.hm.bb.com.br/ui/authorize';
        $token      = 'https://oauth.hm.bb.com.br/oauth/token?gw-dev-app-key='.$appKey;
        $apiQuery   = 'https://api.hm.bb.com.br/cobrancas/v2/boletos?gw-dev-app-key='.$appKey;
        $queryTitle = 'https://api.hm.bb.com.br/cobrancas/v2/boletos/';
        return new Environment($authorize, $token, $apiQuery, $queryTitle);
    }

    /**
     * @return Environment
     */
    public static function production($appKey)
    {
        $authorize  = 'https://oauth.bb.com.br/ui/authorize';
        $token      = 'https://oauth.bb.com.br/oauth/token?gw-dev-app-key='.$appKey;
        $apiQuery   = 'https://api.bb.com.br/cobrancas/v2/boletos?gw-dev-app-key='.$appKey;
        $queryTitle = 'https://api.bb.com.br/cobrancas/v2/boletos/';
        return new Environment($authorize, $token, $apiQuery, $queryTitle);
    }


    
     /**
     * Gets the environment's Token URL
     *
     * @return string the Token URL
     */
    public function getAuthorizeUrl()
    {
        return $this->authorize;
    }

    /**
     * Gets the environment's Token URL
     *
     * @return string the Token URL
     */
    public function getTokenUrl()
    {
        return $this->token;
    }

    /**
     * Gets the environment's Api Query URL
     *
     * @return string Api Query URL
     */
    public function getApiQueryURL()
    {
        return $this->apiQuery;
    }

     /**
     * Gets the environment's Title Query URL
     *
     * @return string Title Query URL
     */
    public function getTitleQueryURL()
    {
        return $this->queryTitle;
    }
}
