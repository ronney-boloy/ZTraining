<?php

/* if (headers_sent($arquivo, $linha)) {
    die(
        "HEADERS JÁ ENVIADOS POR: " .
        $arquivo .
        " NA LINHA: " .
        $linha
    );
} */

 session_set_cookie_params([ //Define como o nnavegador  vai guardar  e enviar os cookies
    'lifetime' => 0,  //Define o  tempo  de vida do cookie na sessao por minuto
    'path'   => '/',  //Caminnho absoluto com a barraa
    'domain'  => '',  //Domínio do cookie, por exemplo 'www.php.net'. Para tornar os cookies visíveis em todos os subdomínios, o domínio deve ser prefixado com um ponto, como '.php.net'.
    'secure' => true, //Se true, o cookie só será enviado em conexões seguras.
    'httponly' => true, //Se true, então o PHP tentará enviar a opção httponly ao definir o cookie de sessão.
    'samesite' => 'Lax'
 ]);   



if (session_status() === PHP_SESSION_NONE) {
    session_start();
}




