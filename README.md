# Boleto Banco do Brasil

O módulo do gateway de pagamento por boleto bancário do banco do brasil foi implementado através de sistema de pacote para implementar esse módulo é necessário seguir os passos abaixo:

no arquivo ***composer.json*** insira:
```
"repositories": [
       {
           "type": "composer",
           "url": "https://nexus.criarenet.com/repository/composer",
           "options" : {
            "ssl" : {
              "cafile" : "/etc/ssl/certs/cacert.pem"
            }
          }
       }
   ],
   "require": {
       ...
       "criarenet/bb-boleto": "^1.0"
   }
```

na linha de comando digite:

`composer require criarenet/bb-boleto`

Após a baixa do pacote, é necessáŕio incluir o service provider do pacote para que os métodos de controller e, ou repositories possam acessar as funcionalidades do pacote.

**config/app.php**

```
   'providers' => [

        /*
         * Laravel Framework Service Providers...
         */
         
         ...
        \Criarenet\BBBoleto\BoletoBBServiceProvider::class,

         ...

```
# Credenciais de uso Boleto Banco do Brasil

Para uso do pacote é necessário obter as credencias e infoma-las no momento de instalação do APP de Registo e Gerenciamento  de Boletos.

**developer_application_key**
É a credencial para acionar as APIS do Banco do Brasil.

No ambiente de Sandbox essa chave possui o formato : **d27bc7790bffabc01365e17d90050f56b991a5be**

No ambiente de Produção essa chave possui o formato :**707bc7790bffabc01365e17d90050f56b991a5be**

**Credenciais OAuth**

- client_id

É o identificador público e único no OAuth do Banco do Brasil.
```
Ex: eyJpZCI6Ijk4YTk1IiwiY29kaWdvUHVibGljYWRvciI6MCwiY29kaWdvU29mdHdhcmUiOjUxOTM1LCJzZXF1ZW5jaWFsSW5zdGFsYWNhbyI6MX0
```

- client_secret

É conhecido apenas para sua aplicação e o servidor de autorização. Por isso, tome muito cuidado com seu armazenamento. Em caso de suspeita de fraude, deverá acessar suas Credenciais dentro da sua Aplicação e realizar a troca do mesmo.

```
Ex: eyJpZCI6IjNkNWYwZGEtMjIxNC00YzNiLWI1MGUtODRlNDhlMGJjYThmYWZmYzViYWQtNWRhNyIsImNvZGlnb1B1YmxpY2Fkb3IiOjAsImNvZGlnb1NvZnR3YXJlIjo1MTkzNSwic2VxdWVuY2lhbEluc3RhbGFjYW8iOjEsInNlcXVlbmNpYWxDcmVkZW5jaWFsIjoxLCJhbWJpZW50ZSI6ImhvbW9sb2dhY2FvIiwiaWF0IjoxNjcyMTcyNjAxMTIyfQ
```

 -  Authentication_code
 
É a string do cliente_id concatenada com client_secret e criptopgrafada em base64. Não é necessário criptografar os dois camspo o Banco do Brasil já fornece esse parâmetro criptografado.
```
Basic ZXlKcFpDSTZJams0WVRrMUlpd2lZMjlrYVdkdlVIVmliR2xqWVdSdmNpSTZNQ3dpWTI5a2FXZHZVMjltZEhkaGNtVWlPalV4T1RNMUxDSnpaWEYxWlc1amFXRnNTVzV6ZEdGc1lXTmhieUk2TVgwOmV5SnBaQ0k2SWpOa05XWXdaR0V0TWpJeE5DMDBZek5pTFdJMU1HVXRPRFJsTkRobE1HSmpZVGhtWVdabVl6VmlZV1F0TldSaE55SXNJbU52WkdsbmIxQjFZbXhwWTJGa2IzSWlPakFzSW1OdlpHbG5iMU52Wm5SM1lYSmxJam8xTVRrek5Td2ljMlZ4ZFdWdVkybGhiRWx1YzNSaGJHRmpZVzhpT2pFc0luTmxjWFZsYm1OcFlXeERjbVZrWlc1amFXRnNJam94TENKaGJXSnBaVzUwWlNJNkltaHZiVzlzYjJkaFkyRnZJaXdpYVdGMElqb3hOamN5TVRjeU5qQXhNVEl5ZlE=
```





