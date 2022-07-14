<?php
ini_set('date.timezone', 'America/Sao_Paulo');

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$cookieIdCliente = filter_input(INPUT_COOKIE, 'id_cliente');
$cookieIdUsuario = filter_input(INPUT_COOKIE, 'id_usuario');

$idUsuario = $cookieIdUsuario ? $cookieIdUsuario : 0;

include "classes/PHPMailer/src/Exception.php";
include "classes/PHPMailer/src/PHPMailer.php";
include "classes/PHPMailer/src/SMTP.php";
include "classes/ImageManager.php";
include "classes/Uploader.php";
include "classes/funcoesPHP.php";

$caminhoUploadImagem  = "$root/www/site/sistema/imagens";
$caminhoUploadArquivo = "$root/www/site/sistema/arquivos";

foreach ($_REQUEST as $campo => $valor) {
	$$campo = $valor;
}

$stCliente = Conexao::chamar()->prepare("SELECT cliente.*,
												municipio.nome municipio,
												estado.nome estado
                                               FROM cliente
									  LEFT JOIN municipio ON cliente.id_municipio = municipio.id
									  LEFT JOIN estado ON municipio.id_estado = estado.id
										  WHERE cliente.id = :id_cliente");
$stCliente->execute(array("id_cliente" => $idCliente));
$buscaCliente = $stCliente->fetch(PDO::FETCH_ASSOC);

$stAdministrador = Conexao::chamar()->prepare("SELECT *
												 FROM usuario
												WHERE id = :id_usuario");
$stAdministrador->execute(array("id_usuario" => $idUsuario));
$buscaAdministrador = $stAdministrador->fetch(PDO::FETCH_ASSOC);

if($buscaAdministrador) {
	$idUsuarioMaster = false;
	if($buscaAdministrador["master"] == 'S') {
		$idUsuarioMaster = true;
	} 
}


$stPermissao = Conexao::chamar()->prepare("SELECT controle_menu_usuario.*
											 FROM controle_menu, controle_menu_usuario
											WHERE (controle_menu.id = controle_menu_usuario.id_menu OR controle_menu.id_menu = controle_menu_usuario.id_menu)
											  AND controle_menu_usuario.id_usuario = :id_usuario
											  AND controle_menu.id = :tela");

if(!(isset($tela)))$tela = '0';
$stPermissao->execute(array("id_usuario" => $idUsuario, "tela" => $tela));
$permissao = $stPermissao->fetch(PDO::FETCH_ASSOC);
$cadastrar = false;
$excluir   = false;

if($permissao) {
	if($permissao['cadastrar'] == 'S') {
		$cadastrar = true;
	}

	if($permissao['excluir'] == 'S') {
		$excluir = true;
	}
}

if($buscaAdministrador) {
	if($buscaAdministrador['master'] == 'S') {
		$cadastrar = true;
		$excluir   = true;
	}
}

class Conexao {
	private static $conexao = NULL;
	private static $destruir = false;

	private static function conectar(){
		if(empty(self::$conexao) && self::$destruir === false){
			try {
				self::$conexao = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8', DB_USER, DB_PASS);
				self::$conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
				if(!self::$conexao){
					echo "Houve um erro ao efetuar a conexao!";
					return NULL;
				}
			} catch(PDOException $e){
				echo "Nao foi possivel conectar ao banco de dados! ".$e->getMessage();
			}
		} else if(self::$destruir === true && isset(self::$conexao)){
			self::$conexao = NULL;
		}
		return self::$conexao instanceof PDO ? self::$conexao : NULL;
	}

	public static function chamar(){
		return self::conectar();
	}

	public static function desconectar(){
		self::$destruir = true;
		return self::conectar();
	}

	public static function reconectar(){
		self::$destruir = false;
		return self::conectar();
	}
}