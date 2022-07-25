<?php

include "../config_cliente.php";


session_start();

$siteOnline = 2;

switch ($siteOnline) {

    case 0:
        $CAMINHOSIS = "http://localhost/www/sistema/";
        break;

    case 1:
        $CAMINHOSIS = "http://www.ingapublica.com.br/www/sistema/";
        break;

    case 2:
        $CAMINHOSIS = "http://localhost/portal-comcam/www/site/sistema/";
        break;

    default:
        exit('variavel $ siteOnline nao definida');
        break;

}

// $CAMINHOIMG   = $CAMINHOSIS . "imagens";
// $CAMINHOANEXO = $CAMINHOSIS . "arquivos";

$caminhoUploadArquivo = "/var/www1/ingapublica.com.br/www/cis_amerios/www/sistema/arquivos/";

class Conexao {

    private static $conexao  = NULL;
    private static $destruir = false;

    private static function conectar() {

        if (empty(self::$conexao) && self::$destruir === false) {
            try {
                self::$conexao = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8', DB_USER, DB_PASS);
                self::$conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$conexao->setAttribute(PDO::MYSQL_ATTR_INIT_COMMAND, 'SET NAMES utf8');

                if (!self::$conexao) {
                    echo "Houve um erro ao efetuar a conex&atilde;o!";
                    return NULL;
                }

            } catch (PDOException $e) {
                echo "N&atilde;o foi poss&iacute;vel conectar ao banco de dados! " . $e->getMessage();
            }

        } else if (self::$destruir === true && isset(self::$conexao)) {
            self::$conexao = NULL;
        }

        return self::$conexao instanceof PDO ? self::$conexao : NULL;
    }

    public static function chamar() {
        return self::conectar();
    }

    public static function desconectar() {
        self::$destruir = true;
        return self::conectar();
    }

    public static function reconectar() {
        self::$destruir = false;
        return self::conectar();
    }
}

require_once 'funcoes.php';
require_once 'modelo_email.php';
