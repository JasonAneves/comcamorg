<?php
//  ini_set('allow_url_fopen',1);
//  phpinfo();
//  exit;
?>

<!DOCTYPE html>

<html xmlns="http://www.w3.org/1999/xhtml">

<head>

	<?php


	$ppb = "../../";
	include $ppb . "privado/config_cliente.php";
	include $ppb . "privado/site/conexao.php";


	if ($url[$ii] != "") {
		$compartilhamento = compartilhamento($url[$i], $url[$ii]);
		if ($compartilhamento['foto'] != '') {
			$compartilhamento['foto'] = getimagesize($CAMINHOIMG . "/gd_" . $compartilhamento['foto']) ? $CAMINHOIMG . "/gd_" . $compartilhamento['foto'] : $CAMINHOIMGCSS . "/sem_foto.jpg";
		} else {
			$compartilhamento['foto'] = $CAMINHO . "/images/brasao_topo.png";
		}
	}

	date_default_timezone_set('America/Sao_Paulo');

	setlocale(LC_TIME, "");

	setlocale(LC_ALL, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf-8', 'portuguese');

	$queryConfig = Conexao::chamar()->prepare("SELECT cliente.*, 
													  municipio.nome municipio, 
													  estado.nome estado,
														cliente_configuracao.*
												 FROM cliente 
											LEFT JOIN municipio 
												   ON cliente.id_municipio = municipio.id
	 										LEFT JOIN estado 
											       ON municipio.id_estado = estado.id 
											LEFT JOIN cliente_configuracao
														 ON cliente_configuracao.id_cliente = cliente.id 
												WHERE cliente.id = :cliente 
												  AND cliente.status_registro = :status_registro 
												LIMIT 1");

	$queryConfig->execute(array(":cliente" => $cliente, ":status_registro" => "A"));

	$configuracao = $queryConfig->fetch(PDO::FETCH_ASSOC);
	?>

	<?
	if (isset($compartilhamento)) {
	?>

		<title><?= utf8_encode($compartilhamento['titulo']) ?></title>
		<meta property="og:image" content="<?= $compartilhamento['foto'] ?>" />
		<meta property="og:title" content="<?= utf8_encode($compartilhamento['titulo']) ?>" />
		<meta property="og:description" content="<?= resumo_artigo($compartilhamento['artigo'], 300) ?>" />

	<?
	} else {
	?>

		<title>Portal ComCam</title>

	<?
	}
	?>

	<meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1" />
	<meta http-equiv="Content-Language" content="PT-BR" />
	<meta name="keywords" content="Portal ComCam" />
	<meta name="author" content="Ingá Digital Ltda" />
	<meta name="URL" content="" />
	<meta name="language" content="portuguese" />
	<meta name="revisit-after" content="2 days" />
	<meta name="document-state" content="Dynamic" />
	<meta name="document-distribution" content="Global" />
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&;900&display=swap" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700;900&display=swap" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@100;300;400;500;700;900&display=swap" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100;300;400;500;700;900&display=swap" rel="stylesheet">
	<link rel="icon" href="<?= $CAMINHO ?>assets/images/favicon.png" type="image/x-icon" />
	<link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css">

	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/r/bs-3.3.5/jq-2.1.4,dt-1.10.8/datatables.min.css" />
	<!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.min.css"> -->
	<link rel="stylesheet" href="<?= $CAMINHO ?>assets/css/lightbox.css">
	<link rel="stylesheet" href="<?= $CAMINHO ?>assets/css/animate.min.css">
	<link rel="stylesheet" href="<?= $CAMINHO ?>assets/css/bootstrap-dropdownhover.min.css">
	<link rel="stylesheet" href="<?= $CAMINHO ?>assets/css/owl.carousel.min.css">
	<link rel="stylesheet" href="<?= $CAMINHO ?>assets/css/owl.theme.default.min.css">
	<!-- css lightbox -->
	<link rel="stylesheet" type="text/css" href="<?= $CAMINHO ?>assets/css/style-light.css">
	<link rel="stylesheet" type="text/css" href="<?= $CAMINHO ?>assets/css/effect.css">
	<link rel="stylesheet" type="text/css" href="<?= $CAMINHO ?>assets/css/flashy.min.css">
	<!-- /end css lightbox -->
	<link rel="stylesheet" type="text/css" href="<?= $CAMINHO; ?>assets/css/styles.css" />
	<link rel="stylesheet" type="text/css" href="<?= $CAMINHO; ?>assets/css/uikit.css" />






	<!-- ACESSIBILIDADE -->
	<link rel="alternate stylesheet" href="<?= $CAMINHO ?>assets/css/escuro.css" title="2">
	<link rel="alternate stylesheet" href="<?= $CAMINHO ?>assets/css/claro.css" title="1">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
	<!-- ACESSIBILIDADE -->
	<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
	<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
	<script type="text/javascript" src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
	<script type="text/javascript" src="<?= $CAMINHO ?>assets/js/main.js"></script>
	<script type="text/javascript" src="<?= $CAMINHO ?>assets/js/jquery.min.js"></script>
	<script type="text/javascript" src="<?= $CAMINHO ?>assets/js/jquery-1.11.3.min.js"></script>
	<script type="text/javascript" src="<?= $CAMINHO ?>assets/js/bootstrap.min.js"></script>
	<script type="text/javascript" src="<?= $CAMINHO ?>assets/js/bootstrap-dropdownhover.min.js"></script>
	<script type="text/javascript" src="<?= $CAMINHO ?>assets/js/jquery.noty.packaged.js"></script>
	<script type="text/javascript" src="<?= $CAMINHO ?>assets/js/uikit-icons.js"></script>
	<script type="text/javascript" src="<?= $CAMINHO ?>assets/js/uikit-icons.min.js"></script>
	<script type="text/javascript" src="<?= $CAMINHO ?>assets/js/uikit.js"></script>
	<script type="text/javascript" src="<?= $CAMINHO ?>assets/js/uikit.min.js"></script>

	<script src="path/to/lightbox.js"></script>
	<script>
		function alerta(link, mensagem, tipo) {
			noty({
				text: mensagem,
				type: tipo ? tipo : 'alert',
				buttons: [{
					addClass: 'btn btn-primary',
					text: 'OK',
					onClick: function($noty) {
						window.location = link;
					}
				}]
			});
		}
	</script>

	<script>
		lightbox.option({
			'resizeDuration': 200,
			'wrapAround': true
		})
	</script>

</head>

<body>

	<header>
		<?php
		include "paginas/01-topo/topo.php";
		include "paginas/02-topo-menu/topo-menu.php";
		?>
	</header>
	<?php
	include "{$ppb}privado/site/sequencia.php";
	?>
	<footer>
		<?php
		include "paginas/13-localizacao/localizacao.php";
		include "paginas/14-rodape/rodape.php";
		?>
	</footer>
	
	<script type="text/javascript" src="<?= $CAMINHO ?>assets/js/lightbox.js"></script>
	<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/ekko-lightbox/4.0.1/ekko-lightbox.min.js"></script>
	<!-- <script type="text/javascript" src="<?= $CAMINHO ?>assets/js/owl.carousel.min.js"></script> -->
	<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery.maskedinput/1.4.1/jquery.maskedinput.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
	<script type="text/javascript" src="assets/js/jquery.flashy.min.js"></script>
	<!-- /end scripts-section lightbox-->
	<!-- <script>

			(function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){

			(i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),

			m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)

			})(window,document,'script','https://www.google-analytics.com/analytics.js','ga');

			ga('create', 'UA-66531202-40', 'auto');

			ga('send', 'pageview');

		</script> -->
	<!-- ACESSIBILIDADE -->
	<script type="text/javascript" src="<?= $CAMINHO ?>assets/js/alterar-contraste.js"></script>
	<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.4.2/jquery.min.js"></script>
	<script src="<?= $CAMINHO ?>assets/js/fonte.js"></script>
	<!-- ACESSIBILIDADE -->
</body>

</html>