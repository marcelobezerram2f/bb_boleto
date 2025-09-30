<?php

namespace Criarenet\BBBoleto;

use GuzzleHttp\Client as Guzzle;


class TitleManager
{

    /**
     * @var $environmentSetup
     * para instancia o objeto EnvironmentSetup
     * 
     */

    private $authenticationToken;

    /**
     * @var $environmentSetup
     * para instancia o objeto EnvironmentSetup
     * 
     */

    private $environmentSetup;


    /**
     * @var $guzzle
     * para instancia o objeto GuzzleHttp\Client
     * 
     */
    private $guzzle;



    public function __construct()
    {
        $this->environmentSetup     = new EnvironmentSetup();
        $this->authenticationToken  = new AuthenticationToken();
        $this->guzzle               = new Guzzle();
    }


    /**
     * Método responsável por registrar o boleto no banco do brasil
     * 
     * @param array $companyParams
     * 
     * @param array $transactionData
     *  
     * @return array $response
     * 
     */


    public function registryTitle($appParams, $transactionData, $token)
    {

        $environment = $this->environmentSetup->setup($appParams['app_key']);

        $url  = $environment->getApiQueryURL();

        $titleBody = array(
            'numeroConvenio' => $transactionData['numeroConvenio'],
            'numeroCarteira' => isset($transactionData['numeroCarteira']) ? $transactionData['numeroCarteira'] : null,
            'numeroVariacaoCarteira' => isset($transactionData['numeroVariacaoCarteira']) ? $transactionData['numeroVariacaoCarteira'] : null,
            'codigoModalidade' => $transactionData['codigoModalidade'],
            'dataEmissao' => isset($transactionData['dataEmissao']) ? $transactionData['dataEmissao'] : null,
            'dataVencimento' => $transactionData['dataVencimento'],
            'valorOriginal' => $transactionData['valorOriginal'],
            'valorAbatimento' => isset($transactionData['valorAbatimento']) ? $transactionData['valorAbatimento'] : null,
            'quantidadeDiasProtesto' => isset($transactionData['quantidadeDiasProtesto']) ? $transactionData['quantidadeDiasProtesto'] : null,
            'indicadorNumeroDiasLimiteRecebimento' => isset($transactionData['indicadorNumeroDiasLimiteRecebimento']) ? $transactionData['indicadorNumeroDiasLimiteRecebimento'] : null,
            'numeroDiasLimiteRecebimento' => isset($transactionData['numeroDiasLimiteRecebimento']) ? $transactionData['numeroDiasLimiteRecebimento'] : null,
            'codigoAceite' => isset($transactionData['codigoAceite']) ? $transactionData['codigoAceite'] : null,
            'codigoTipoTitulo' => isset($transactionData['codigoTipoTitulo']) ? $transactionData['codigoTipoTitulo'] : null,
            'descricaoTipoTitulo' => isset($transactionData['descricaoTipoTitulo']) ? $transactionData['descricaoTipoTitulo'] : null,
            'indicadorPermissaoRecebimentoParcial' => isset($transactionData['indicadorPermissaoRecebimentoParcial']) ? $transactionData['indicadorPermissaoRecebimentoParcial'] : null,
            'numeroTituloBeneficiario' => isset($transactionData['numeroTituloBeneficiario']) ? $transactionData['numeroTituloBeneficiario'] : null,
            'textoCampoUtilizacaoBeneficiario' => isset($transactionData['textoCampoUtilizacaoBeneficiario']) ? $transactionData['textoCampoUtilizacaoBeneficiario'] : null,
            'codigoTipoContaCaucao' => isset($transactionData['codigoTipoContaCaucao']) ? $transactionData['codigoTipoContaCaucao'] : null,
            'numeroTituloCliente' => isset($transactionData['numeroTituloCliente']) ? $transactionData['numeroTituloCliente'] : null,
            'textoMensagemBloquetoOcorrencia' => isset($transactionData['textoMensagemBloquetoOcorrencia']) ? $transactionData['textoMensagemBloquetoOcorrencia'] : null,
            'desconto' => array(
                'tipo' => isset($transactionData['desconto']['tipo']) ? $transactionData['desconto']['tipo'] : null,
                'dataExpiracao' => isset($transactionData['desconto']['dataExpiracao']) ? $transactionData['desconto']['dataExpiracao'] : null,
                'porcentagem' => isset($transactionData['desconto']['porcentagem']) ? $transactionData['desconto']['porcentagem'] : null,
                'valor' => isset($transactionData['desconto']['valor']) ? $transactionData['desconto']['valor'] : null
            ),
            'jurosMora' => array(
                'tipo' => isset($transactionData['jurosMora']['tipo']) ? $transactionData['jurosMora']['tipo'] : null,
                'porcentagem' => isset($transactionData['jurosMora']['porcentagem']) ? $transactionData['jurosMora']['porcentagem'] : null,
                'valor' => isset($transactionData['jurosMora']['valor']) ? $transactionData['jurosMora']['valor'] : null
            ),
            'multa' => array(
                'tipo' => isset($transactionData['multa']['tipo']) ? $transactionData['multa']['tipo'] : null,
                'data' => isset($transactionData['multa']['data']) ? $transactionData['multa']['data'] : null,
                'porcentagem' => isset($transactionData['multa']['porcentagem']) ? $transactionData['multa']['porcentagem'] : null,
                'valor' => isset($transactionData['multa']['valor']) ? $transactionData['multa']['valor'] : null
            ),
            'pagador' => array(
                'tipoInscricao' => $transactionData['pagador']['tipoInscricao'],
                'numeroInscricao' => $transactionData['pagador']['numeroInscricao'],
                'nome' => isset($transactionData['pagador']['nome']) ? $transactionData['pagador']['nome'] : null,
                'endereco' => isset($transactionData['pagador']['endereco']) ? $transactionData['pagador']['endereco'] : null,
                'cep' => isset($transactionData['pagador']['cep']) ? $transactionData['pagador']['cep'] : null,
                'cidade' => isset($transactionData['pagador']['cidade']) ? $transactionData['pagador']['cidade'] : null,
                'bairro' => isset($transactionData['pagador']['bairro']) ? $transactionData['pagador']['bairro'] : null,
                'uf' => isset($transactionData['pagador']['uf']) ? $transactionData['pagador']['uf'] : null,
                'telefone' => isset($transactionData['pagador']['telefone']) ? $transactionData['pagador']['telefone'] : null
            ),
            'email' => isset($transactionData['email']) ? $transactionData['email'] : null,
            'indicadorPix' => $transactionData['indicadorPix']
        );


        $body = $this->unsetNull($titleBody);

        $body = json_encode($body);

        $request =  $this->guzzle->post($url, [
            'headers' => array(
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json',
            ),
            'body' => $body
        ]);

        $body = $request->getBody();
        $contents = $body->getContents();
        $response = json_decode($contents, true);
        $response['httpcode']=$request->getStatusCode();
        $response['action'] = 'register';

        if ($response['httpcode'] == 201) {
            $response['status'] = 'Aberto';
        } else {
            $response['status'] = 'Falha no Registro';
        } 


        return $response;
    }


    /**
     * Método responsável por listar o boletos registrados 
     * 
     * @param array $companyParams
     * 
     * @param array $transactionData
     *  
     * @return array $response
     * 
     */


    public function checkPayTitle($companyParams, $data, $token)
    {
        $environment = $this->environmentSetup->setup($companyParams['app_key']);

        $url  = $environment->getApiQueryURL();
        $request =  $this->guzzle->get($url.
        "&indicadorSituacao=B&agenciaBeneficiario=".$data['agency']."&contaBeneficiario=".$data['account']."&dataInicioMovimento=".$data['start_date']."&dataFimMovimento=".$data['end_date'], [
            'headers' => array(
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json',
            ),
        ]);

        $body = $request->getBody();
        $contents = $body->getContents();
        $result = json_decode($contents, true);
        $titles = $result['boletos'];
        if ($request->getStatusCode()==200){
            $response = [];
            for ($i = 0; $i < count($titles); $i++) {
                if($titles[$i]['estadoTituloCobranca']=='Liquidado'){
                    $dataTitle = [
                        "title_number" => $titles[$i]['numeroBoletoBB'],
                        "register_date" => $titles[$i]['dataRegistro'],
                        "due_date" => $titles[$i]['dataVencimento'],
                        "original_value" => $titles[$i]['valorOriginal'],
                        "status" => $titles[$i]['estadoTituloCobranca'],
                        "pay_date" => $titles[$i]['dataMovimento'],
                        "credit_date" => $titles[$i]['dataCredito'],
                        "actual_value" => $titles[$i]['valorAtual'],
                        "pay_value" => $titles[$i]['valorPago']
                    ];
                    array_push($response, $dataTitle);
                    unset($dataTitle);
                }
               
            }
            
            $response['httpcode']=200;

        } else {
            $response = $result;
            $response['httpcode']=400;
        }
        return $response;
    }

    /**
     * Método responsável por consultar  boleto especifico 
     * 
     * @param integer $id
     * 
     * @param array $transactionData
     *  
     * @return array $response
     * 
     */

    public function queryTitle($companyParams, $data, $token)
    {
        $environment = $this->environmentSetup->setup($companyParams['app_key']);

        $url  = $environment->getTitleQueryURL();

        $request =  $this->guzzle->get($url .
            $data['id'] .
            '?gw-dev-app-key=' . $companyParams['app_key'] .
            '&numeroConvenio=' . $data['numeroConvenio'], [
            'headers' => array(
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json',
            ),
        ]);

        $body = $request->getBody();
        $contents = $body->getContents();
        $response = json_decode($contents, true);
        $response['httpcode']=$request->getStatusCode();

        return $response;
    }

    /**
     * Método responsável por efetuar baixa de  boleto especifico 
     * 
     * @param integer $id
     * 
     * @param array $transactionData
     *  
     * @return array $response
     * 
     */

    public function amortizeTitle($companyParams, $data, $token)
    {

        $environment = $this->environmentSetup->setup($companyParams['app_key']);

        $url  = $environment->getTitleQueryURL();

       $body = json_encode(['numeroConvenio' => $data['agreement']]);
      
       $request =  $this->guzzle->post($url.
        $data['title_number'] .
        '/baixar?gw-dev-app-key=' . $companyParams['app_key'], [
            'headers' => array(
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json',
            ),
            'body' => $body
        ]);
        $body = $request->getBody();
        $contents = $body->getContents();
        $response = json_decode($contents, true);
        $response['httpcode']=$request->getStatusCode();
        $response['action'] = 'amortize';
        if ($response['httpcode'] == 200) {
            $response['status'] = 'Baixado/Cancelado';
        } else {
            $response['status'] = 'Falha na Baixa/Cancelamento';
        } 

        return $response;
    }

    /**
     * Método responsável por efetuar atualizar de  boleto especifico 
     * 
     * @param integer $id
     * @param array $data
     * 
     * @param array $transactionData
     *  
     * @return array $response
     * 
     */

    public function updateTitle($companyParams, $data, $id, $token)
    {

        $environment = $this->environmentSetup->setup($companyParams['app_key']);

        $url  = $environment->getTitleQueryURL();

        $request =  $this->guzzle->patch($url .
            $data['id'] .
            '?gw-dev-app-key=' . $companyParams['app_key'], [
            'headers' => array(
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json',
            ),
            'verify' => false,
            'boby'   => $data
        ]);


        $body = $request->getBody();
        $contents = $body->getContents();
        $response = json_decode($contents, true);
        $response['httpcode']=$request->getStatusCode();

        return $response;
    }

    /**
     * Método responsável por efetuar a exclusão dos parâmetros atribuidos com valor NULL
     * @param array $body
     * 
     * @return array $body
     * 
     */


    public function unsetNull($body)
    {
        $body = array_filter($body);
        $body['desconto'] = array_filter( $body['desconto']);
        $body['jurosMora'] = array_filter( $body['jurosMora']);
        $body['multa'] = array_filter( $body['multa']);
        $body['pagador'] = array_filter( $body['pagador']);
        if (empty($body['desconto'])) {unset($body['desconto']);}
        if (empty($body['jurosMora'])) {unset($body['jurosMora']);}
        if (empty($body['multa'])) {unset($body['multa']);}

        return $body;
    }
}
