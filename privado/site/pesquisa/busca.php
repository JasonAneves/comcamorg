<?php
$busca = secure($_POST['busca']);

?>
<div class="row no-margin-left no-margin-right">
		<div class="container no-padding-left no-padding-right">
	<h2>BUSCA AVAN&Ccedil;ADA</h2>
	<hr>

<?php
if(empty($busca)) {

	echo "<div class='alert alert-danger'>Nenhum termo informado para a pesquisa!</div>";

} else {

	echo "<div class='alert alert-success'>Resultados da busca para: {$busca}</div>";

	$qryMenu = Conexao::chamar()->prepare("SELECT id
							                 FROM controle_menu
							                WHERE status_registro = :status_registro");

	$qryMenu->bindValue(":status_registro", "A", PDO::PARAM_STR);
	$qryMenu->execute();
	$buscaMenu = $qryMenu->fetchAll();
	echo "<div class='panel-group' id='accordion'>";
	foreach ($buscaMenu as $indice => $menu) {
		
		switch ($menu['id']) {

			case "49":
				$qryArtigo = Conexao::chamar()->prepare("SELECT * FROM ata WHERE status_registro = 'A' AND (artigo LIKE '%{$busca}%' OR titulo LIKE '%{$busca}%')");
				$qryArtigo->execute();
				$buscaArtigo = $qryArtigo->fetchAll(PDO::FETCH_ASSOC);
				if(count($buscaArtigo) > 0) {
					echo "<div class='panel panel-default'>
						  	
							  <div style='background-color: #0D0D63; color: #fff;' class='panel-heading' data-toggle='collapse' data-parent='#accordion' href='#collapse1' >
								  <h3 class='panel-title'>ATAS <i style='color: #fff;' class='fa fa-plus pull-right' aria-hidden='true'></i></h3>
							  </div>
							
							  <div id='collapse1' class='panel-collapse collapse in'>
							  	<div class='panel-body'>";
					foreach($buscaArtigo as $linkArtigo) {
							echo "<p><a href='{$CAMINHO}/artigos/{$linkArtigo['id']}'>{$linkArtigo['titulo']}</a></p>";
					}
						  echo "</div>
							  </div>
						  </div>";
					echo "<p>&nbsp;</p>";
				}
				break;
			
			case "4":
				$qryNoticia = Conexao::chamar()->prepare("SELECT * FROM noticia WHERE status_registro = 'A' AND (chapeu LIKE '%{$busca}%' OR fonte LIKE '%{$busca}%' OR artigo LIKE '%{$busca}%' OR titulo LIKE '%{$busca}%')");
				$qryNoticia->execute();
				$buscaNoticia = $qryNoticia->fetchAll(PDO::FETCH_ASSOC);
				if(count($buscaNoticia) > 0) {
					echo "<div class='panel panel-default'>
							
							<div style='background-color: #0D0D63; color: #fff;' class='panel-heading' data-toggle='collapse' data-parent='#accordion' href='#collapse2' >
								<h3 class='panel-title'>NOT&Iacute;CIAS <i style='color: #fff;' class='fa fa-plus pull-right' aria-hidden='true'></i></h3>
							</div>
							
							<div id='collapse2' class='panel-collapse collapse in'>
								<div class='panel-body'>";
					foreach($buscaNoticia as $linkNoticia) {
							echo "<p><a href='{$CAMINHO}noticias/{$linkNoticia['id']}'>{$linkNoticia['titulo']}</a></p>";
					}
						echo "</div>
							</div>
						</div>";
					echo "<p>&nbsp;</p>";
				}
				break;

			case "10":
				$qryInstitucional = Conexao::chamar()->prepare("SELECT * FROM institucional WHERE status_registro = 'A' AND (artigo LIKE '%{$busca}%' OR titulo LIKE '%{$busca}%')");
				$qryInstitucional->execute();
				$buscaInstitucional = $qryInstitucional->fetchAll(PDO::FETCH_ASSOC);
				if(count($buscaInstitucional) > 0) {
					echo "<div class='panel panel-default'>
						  	
							  <div style='background-color: #0D0D63; color: #fff;' class='panel-heading' data-toggle='collapse' data-parent='#accordion' href='#collapse3' >
								  <h3 class='panel-title'>INSTITUCIONAL <i style='color: #fff;' class='fa fa-plus pull-right' aria-hidden='true'></i></h3>
							  </div>
							
							  <div id='collapse3' class='panel-collapse collapse in'>
							  	<div class='panel-body'>";
					foreach($buscaInstitucional as $linkInstitucional) {
							echo "<p><a href='{$CAMINHO}institucional/{$linkInstitucional['id']}'>{$linkInstitucional['titulo']}</a></p>";
					}
						  echo "</div>
							  </div>
						  </div>";
					echo "<p>&nbsp;</p>";
				}
				break;

			case "67":
				$qryVideo = Conexao::chamar()->prepare("SELECT * FROM certidao WHERE status_registro = 'A' AND (artigo LIKE '%{$busca}%' OR titulo LIKE '%{$busca}%')");
				$qryVideo->execute();
				$buscaVideo = $qryVideo->fetchAll(PDO::FETCH_ASSOC);
				if(count($buscaVideo) > 0) {
					echo "<div class='panel panel-default'>
						  	
							  <div style='background-color: #0D0D63; color: #fff;' class='panel-heading' data-toggle='collapse' data-parent='#accordion' href='#collapse4' >
								  <h3 class='panel-title'>CERTID&Atilde;O <i style='color: #fff;' class='fa fa-plus pull-right' aria-hidden='true'></i></h3>
							  </div>
							
							  <div id='collapse4' class='panel-collapse collapse in'>
							  	<div class='panel-body'>";
					foreach($buscaVideo as $linkVideo) {
							echo "<p><a href='{$CAMINHO}certidoes/{$linkVideo['id']}'>{$linkVideo['titulo']}</a></p>";
					}
						  echo "</div>
							  </div>
						  </div>";
					echo "<p>&nbsp;</p>";
				}
				break;

			case "44":
				$qryServico = Conexao::chamar()->prepare("SELECT * FROM download WHERE status_registro = 'A' AND (arquivo LIKE '%{$busca}%' OR titulo LIKE '%{$busca}%')");
				$qryServico->execute();
				$buscaServico = $qryServico->fetchAll(PDO::FETCH_ASSOC);
				if(count($buscaServico) > 0) {
					echo "<div class='panel panel-default'>
						  	
							  <div style='background-color: #0D0D63; color: #fff;' class='panel-heading' data-toggle='collapse' data-parent='#accordion' href='#collapse5' >
								  <h3 class='panel-title'>DOWNLOADS <i style='color: #fff;' class='fa fa-plus pull-right' aria-hidden='true'></i></h3>
							  </div>
							
							  <div id='collapse5' class='panel-collapse collapse in'>
							  	<div class='panel-body'>";
					foreach($buscaServico as $linkServico) {
							echo "<p><a href='{$CAMINHO}downloads/{$linkServico['id']}'>{$linkServico['titulo']}</a></p>";
					}
						  echo "</div>
							  </div>
						  </div>";
					echo "<p>&nbsp;</p>";
				}
				break;

			case "46":
				$qryFiliese = Conexao::chamar()->prepare("SELECT * FROM lei WHERE status_registro = 'A' AND (artigo LIKE '%{$busca}%' OR titulo LIKE '%{$busca}%')");
				$qryFiliese->execute();
				$buscaFiliese = $qryFiliese->fetchAll(PDO::FETCH_ASSOC);
				if(count($buscaFiliese) > 0) {
					echo "<div class='panel panel-default'>
						  	
							  <div style='background-color: #0D0D63; color: #fff;' class='panel-heading' data-toggle='collapse' data-parent='#accordion' href='#collapse6' >
								  <h3 class='panel-title'>ATOS <i style='color: #fff;' class='fa fa-plus pull-right' aria-hidden='true'></i></h3>
							  </div>
							
							  <div id='collapse6' class='panel-collapse collapse in'>
							  	<div class='panel-body'>";
					foreach($buscaFiliese as $linkFiliese) {
							echo "<p><a href='{$CAMINHO}atos/{$linkFiliese['id']}'>{$linkFiliese['titulo']}</a></p>";
					}
						  echo "</div>
							  </div>
						  </div>";
					echo "<p>&nbsp;</p>";
				}
				break;

			case "52":
				$qryCurso = Conexao::chamar()->prepare("SELECT * FROM edital WHERE status_registro = 'A' AND (artigo LIKE '%{$busca}%' OR titulo LIKE '%{$busca}%')");
				$qryCurso->execute();
				$buscaCurso = $qryCurso->fetchAll(PDO::FETCH_ASSOC);
				if(count($buscaCurso) > 0) {
					echo "<div class='panel panel-default'>
						  	
							  <div style='background-color: #0D0D63; color: #fff;' class='panel-heading' data-toggle='collapse' data-parent='#accordion' href='#collapse7' >
								  <h3 class='panel-title'>EDITAIS <i style='color: #fff;' class='fa fa-plus pull-right' aria-hidden='true'></i></h3>
							  </div>
							
							  <div id='collapse7' class='panel-collapse collapse in'>
							  	<div class='panel-body'>";
					foreach($buscaCurso as $linkCurso) {
							echo "<p><a href='{$CAMINHO}curso/{$linkCurso['id']}'>{$linkCurso['titulo']}</a></p>";
					}
						  echo "</div>
							  </div>
						  </div>";
					echo "<p>&nbsp;</p>";
				}
				break;
			
			case "55":
				$qryEvento = Conexao::chamar()->prepare("SELECT * FROM concurso WHERE status_registro = 'A' AND (artigo LIKE '%{$busca}%' OR titulo LIKE '%{$busca}%')");
				$qryEvento->execute();
				$buscaEvento = $qryEvento->fetchAll(PDO::FETCH_ASSOC);
				if(count($buscaEvento) > 0) {
					echo "<div class='panel panel-default'>
						  	
							  <div style='background-color: #0D0D63; color: #fff;' class='panel-heading' data-toggle='collapse' data-parent='#accordion' href='#collapse8' >
								  <h3 class='panel-title'>CONCURSOS <i style='color: #fff;' class='fa fa-plus pull-right' aria-hidden='true'></i></h3>
							  </div>
							
							  <div id='collapse8' class='panel-collapse collapse in'>
							  	<div class='panel-body'>";
					foreach($buscaEvento as $linkEvento) {
							echo "<p><a href='{$CAMINHO}concurso/{$linkEvento['id']}'>{$linkEvento['titulo']}</a></p>";
					}
						  echo "</div>
							  </div>
						  </div>";
					echo "<p>&nbsp;</p>";
				}
				break;

				case "58":
				$qryEvento = Conexao::chamar()->prepare("SELECT * FROM conselho WHERE status_registro = 'A' AND (artigo LIKE '%{$busca}%' OR titulo LIKE '%{$busca}%')");
				$qryEvento->execute();
				$buscaEvento = $qryEvento->fetchAll(PDO::FETCH_ASSOC);
				if(count($buscaEvento) > 0) {
					echo "<div class='panel panel-default'>
						  	
							  <div style='background-color: #0D0D63; color: #fff;' class='panel-heading' data-toggle='collapse' data-parent='#accordion' href='#collapse8' >
								  <h3 class='panel-title'>CONSELHOS <i style='color: #fff;' class='fa fa-plus pull-right' aria-hidden='true'></i></h3>
							  </div>
							
							  <div id='collapse8' class='panel-collapse collapse in'>
							  	<div class='panel-body'>";
					foreach($buscaEvento as $linkEvento) {
							echo "<p><a href='{$CAMINHO}conselho/{$linkEvento['id']}'>{$linkEvento['titulo']}</a></p>";
					}
						  echo "</div>
							  </div>
						  </div>";
					echo "<p>&nbsp;</p>";
				}
				break;

				case "61":
				$qryEvento = Conexao::chamar()->prepare("SELECT * FROM comissao WHERE status_registro = 'A' AND (artigo LIKE '%{$busca}%' OR titulo LIKE '%{$busca}%')");
				$qryEvento->execute();
				$buscaEvento = $qryEvento->fetchAll(PDO::FETCH_ASSOC);
				if(count($buscaEvento) > 0) {
					echo "<div class='panel panel-default'>
						  	
							  <div style='background-color: #0D0D63; color: #fff;' class='panel-heading' data-toggle='collapse' data-parent='#accordion' href='#collapse8' >
								  <h3 class='panel-title'>COMISS&Otilde;ES <i style='color: #fff;' class='fa fa-plus pull-right' aria-hidden='true'></i></h3>
							  </div>
							
							  <div id='collapse8' class='panel-collapse collapse in'>
							  	<div class='panel-body'>";
					foreach($buscaEvento as $linkEvento) {
							echo "<p><a href='{$CAMINHO}comissoes/{$linkEvento['id']}'>{$linkEvento['titulo']}</a></p>";
					}
						  echo "</div>
							  </div>
						  </div>";
					echo "<p>&nbsp;</p>";
				}
				break;

				case "64":
				$qryEvento = Conexao::chamar()->prepare("SELECT * FROM chamamento WHERE status_registro = 'A' AND (artigo LIKE '%{$busca}%' OR titulo LIKE '%{$busca}%')");
				$qryEvento->execute();
				$buscaEvento = $qryEvento->fetchAll(PDO::FETCH_ASSOC);
				if(count($buscaEvento) > 0) {
					echo "<div class='panel panel-default'>
						  	
							  <div style='background-color: #0D0D63; color: #fff;' class='panel-heading' data-toggle='collapse' data-parent='#accordion' href='#collapse8' >
								  <h3 class='panel-title'>CHAMAMENTOS <i style='color: #fff;' class='fa fa-plus pull-right' aria-hidden='true'></i></h3>
							  </div>
							
							  <div id='collapse8' class='panel-collapse collapse in'>
							  	<div class='panel-body'>";
					foreach($buscaEvento as $linkEvento) {
							echo "<p><a href='{$CAMINHO}/chamamento/{$linkEvento['id']}'>{$linkEvento['titulo']}</a></p>";
					}
						  echo "</div>
							  </div>
						  </div>";
					echo "<p>&nbsp;</p>";
				}
				break;

				case "67":
				$qryEvento = Conexao::chamar()->prepare("SELECT * FROM certidao WHERE status_registro = 'A' AND (artigo LIKE '%{$busca}%' OR titulo LIKE '%{$busca}%')");
				$qryEvento->execute();
				$buscaEvento = $qryEvento->fetchAll(PDO::FETCH_ASSOC);
				if(count($buscaEvento) > 0) {
					echo "<div class='panel panel-default'>
						  	
							  <div style='background-color: #0D0D63; color: #fff;' class='panel-heading' data-toggle='collapse' data-parent='#accordion' href='#collapse8' >
								  <h3 class='panel-title'>CERTID&Otilde;ES <i style='color: #fff;' class='fa fa-plus pull-right' aria-hidden='true'></i></h3>
							  </div>
							
							  <div id='collapse8' class='panel-collapse collapse in'>
							  	<div class='panel-body'>";
					foreach($buscaEvento as $linkEvento) {
							echo "<p><a href='{$CAMINHO}/certidoes/{$linkEvento['id']}'>{$linkEvento['titulo']}</a></p>";
					}
						  echo "</div>
							  </div>
						  </div>";
					echo "<p>&nbsp;</p>";
				}
				break;

				case "68":
				$qryEvento = Conexao::chamar()->prepare("SELECT * FROM municipio_consorciado WHERE status_registro = 'A' AND (nome LIKE '%{$busca}%' OR observacao LIKE '%{$busca}%')");
				$qryEvento->execute();
				$buscaEvento = $qryEvento->fetchAll(PDO::FETCH_ASSOC);
				if(count($buscaEvento) > 0) {
					echo "<div class='panel panel-default'>
						  	
							  <div style='background-color: #0D0D63; color: #fff;' class='panel-heading' data-toggle='collapse' data-parent='#accordion' href='#collapse8' >
								  <h3 class='panel-title'>CONSORCIADOS <i style='color: #fff;' class='fa fa-plus pull-right' aria-hidden='true'></i></h3>
							  </div>
							
							  <div id='collapse8' class='panel-collapse collapse in'>
							  	<div class='panel-body'>";
					foreach($buscaEvento as $linkEvento) {
							echo "<p><a href='{$CAMINHO}/consorciados/{$linkEvento['id']}'>{$linkEvento['nome']}</a></p>";
					}
						  echo "</div>
							  </div>
						  </div>";
					echo "<p>&nbsp;</p>";
				}
				break;

				case "76":
				$qryEvento = Conexao::chamar()->prepare("SELECT * FROM relatorio WHERE status_registro = 'A' AND (artigo LIKE '%{$busca}%' OR titulo LIKE '%{$busca}%')");
				$qryEvento->execute();
				$buscaEvento = $qryEvento->fetchAll(PDO::FETCH_ASSOC);
				if(count($buscaEvento) > 0) {
					echo "<div class='panel panel-default'>
						  	
							  <div style='background-color: #0D0D63; color: #fff;' class='panel-heading' data-toggle='collapse' data-parent='#accordion' href='#collapse8' >
								  <h3 class='panel-title'>RELAT&Oacute;RIOS <i style='color: #fff;' class='fa fa-plus pull-right' aria-hidden='true'></i></h3>
							  </div>
							
							  <div id='collapse8' class='panel-collapse collapse in'>
							  	<div class='panel-body'>";
					foreach($buscaEvento as $linkEvento) {
							echo "<p><a href='{$CAMINHO}/relatorio/{$linkEvento['id']}'>{$linkEvento['titulo']}</a></p>";
					}
						  echo "</div>
							  </div>
						  </div>";
					echo "<p>&nbsp;</p>";
				}
				break;

				case "80":
				$qryEvento = Conexao::chamar()->prepare("SELECT * FROM especialidade WHERE status_registro = 'A' AND (artigo LIKE '%{$busca}%' OR titulo LIKE '%{$busca}%')");
				$qryEvento->execute();
				$buscaEvento = $qryEvento->fetchAll(PDO::FETCH_ASSOC);
				if(count($buscaEvento) > 0) {
					echo "<div class='panel panel-default'>
						  	
							  <div style='background-color: #0D0D63; color: #fff;' class='panel-heading' data-toggle='collapse' data-parent='#accordion' href='#collapse8' >
								  <h3 class='panel-title'>ESPECIALIDADES <i style='color: #fff;' class='fa fa-plus pull-right' aria-hidden='true'></i></h3>
							  </div>
							
							  <div id='collapse8' class='panel-collapse collapse in'>
							  	<div class='panel-body'>";
					foreach($buscaEvento as $linkEvento) {
							echo "<p><a href='{$CAMINHO}/especialiades/{$linkEvento['id']}'>{$linkEvento['titulo']}</a></p>";
					}
						  echo "</div>
							  </div>
						  </div>";
					echo "<p>&nbsp;</p>";
				}
				break;

				case "84":
				$qryEvento = Conexao::chamar()->prepare("SELECT * FROM expresso_saude WHERE status_registro = 'A' AND (artigo LIKE '%{$busca}%' OR titulo LIKE '%{$busca}%')");
				$qryEvento->execute();
				$buscaEvento = $qryEvento->fetchAll(PDO::FETCH_ASSOC);
				if(count($buscaEvento) > 0) {
					echo "<div class='panel panel-default'>
						  	
							  <div style='background-color: #0D0D63; color: #fff;' class='panel-heading' data-toggle='collapse' data-parent='#accordion' href='#collapse8' >
								  <h3 class='panel-title'>EXPRESSO SA&Uacute;DE <i style='color: #fff;' class='fa fa-plus pull-right' aria-hidden='true'></i></h3>
							  </div>
							
							  <div id='collapse8' class='panel-collapse collapse in'>
							  	<div class='panel-body'>";
					foreach($buscaEvento as $linkEvento) {
							echo "<p><a href='{$CAMINHO}/expresso-saude/{$linkEvento['id']}'>{$linkEvento['titulo']}</a></p>";
					}
						  echo "</div>
							  </div>
						  </div>";
					echo "<p>&nbsp;</p>";
				}
				break;

				case "11":
				$qryEvento = Conexao::chamar()->prepare("SELECT * FROM link WHERE status_registro = 'A' AND (url_link LIKE '%{$busca}%' OR titulo LIKE '%{$busca}%')");
				$qryEvento->execute();
				$buscaEvento = $qryEvento->fetchAll(PDO::FETCH_ASSOC);
				if(count($buscaEvento) > 0) {
					echo "<div class='panel panel-default'>
						  	
							  <div style='background-color: #0D0D63; color: #fff;' class='panel-heading' data-toggle='collapse' data-parent='#accordion' href='#collapse8' >
								  <h3 class='panel-title'>ACESSO R&Aacute;PIDO E LINKS<i style='color: #fff;' class='fa fa-plus pull-right' aria-hidden='true'></i></h3>
							  </div>
							
							  <div id='collapse8' class='panel-collapse collapse in'>
							  	<div class='panel-body'>";
					foreach($buscaEvento as $linkEvento) {
							echo "<p><a href='{$CAMINHO}/eventos/{$linkEvento['id']}'>{$linkEvento['titulo']}</a></p>";
					}
						  echo "</div>
							  </div>
						  </div>";
					echo "<p>&nbsp;</p>";
				}
				break;
		}
	}	
	echo "</div>";
}
?>

	</div>
</div>