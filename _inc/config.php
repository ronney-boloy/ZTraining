<?php

/* if (headers_sent($arquivo, $linha)) {
    die(
        "HEADERS JÁ ENVIADOS POR: " .
        $arquivo .
        " NA LINHA: " .
        $linha
    );
} */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}



