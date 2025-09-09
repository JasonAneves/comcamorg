<script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
<script src="https://js.hcaptcha.com/1/api.js" async defer></script>
<?php
if (isset($_POST['enviar'])) {
  if (!empty($_POST['g-recaptcha-response'])) {
    $url = "https://www.google.com/recaptcha/api/siteverify";
    $secret = "6Lf2mBwqAAAAAGwuGviD1DXgJ1fF7Gl6d7USL2Uj";
    $response = $_POST['g-recaptcha-response'];
    $variaveis = "secret=" . $secret . "&response=" . $response;

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $variaveis);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
    curl_setopt($ch, CURLOPT_HEADER, 0);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $resposta = curl_exec($ch);
    $resultado = json_decode($resposta);
  }

  if (!empty($_POST)) {
    if ($_SESSION['validacao']) {
      $mens = "Selecione a imagem correta...";
    } else if (empty($_POST['nome'])) {
      $mens = "Informe seu nome!";
    } else if (empty($_POST['email']) || filter_var($_POST['email'], FILTER_VALIDATE_EMAIL) === false) {
      $mens = "Forneça um e-mail válido!";
    } else if (empty($_POST['telefone'])) {
      $mens = "Informe seu telefone!";
    } else {
      // Verificar e processar o anexo
      $fileError = $_FILES['arquivo']['error'];
      $fileType = $_FILES['arquivo']['type'];
      $fileTmpName = $_FILES['arquivo']['tmp_name'];
      $fileName = $_FILES['arquivo']['name'];

      if ($fileError === UPLOAD_ERR_OK) {
        if ($fileType === 'application/pdf') {
          $uploadDir = 'uploads/'; // Diretório onde o arquivo será salvo
          if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
          }
          $uploadFile = $uploadDir . basename($fileName);
          if (move_uploaded_file($fileTmpName, $uploadFile)) {
            $fileAttachment = $uploadFile;
          } else {
            $mens = "Erro ao salvar o arquivo. Tente novamente.";
          }
        } else {
          $mens = "Apenas arquivos PDF são permitidos.";
        }
      } else {
        $mens = "Erro no upload do arquivo.";
      }

      $to = $configuracao['email'];
      $subject = "Contato Comcam";

      $html  = "<html><body>";
      $html .= "<p>" . date("d/m/Y H:i") . "</p>";
      $html .= "<p><strong>Nome: </strong>";
      $html .= "$_POST[nome]</p>";
      $html .= "<p><strong>Email: </strong>";
      $html .= "$_POST[email]</p>";
      $html .= "<p><strong>Telefone: </strong>";
      $html .= "$_POST[telefone]</p>";
      $html .= "<p><strong>Mensagem: </strong>";
      $html .= nl2br($_POST['mensagem']) . "</p>";
      $html .= "<p><strong>IP do remetente: </strong>";
      $html .= $_SERVER['REMOTE_ADDR'] . "</p>";
      $html .= "</body></html>";

      $headers = "From: {$configuracao['email']}\r\n";
      $headers .= "Return-Path: {$_POST['nome']} <{$_POST['email']}>\r\n";
      $headers .= "MIME-Version: 1.1\r\n";
      $headers .= "Content-Type: multipart/mixed; boundary=\"boundary1\"\r\n\r\n";

      $message = "--boundary1\r\n";
      $message .= "Content-Type: text/html; charset=UTF-8\r\n";
      $message .= "Content-Transfer-Encoding: 7bit\r\n\r\n";
      $message .= $html . "\r\n\r\n";

      if (isset($fileAttachment)) {
        $message .= "--boundary1\r\n";
        $message .= "Content-Type: application/pdf; name=\"" . basename($fileAttachment) . "\"\r\n";
        $message .= "Content-Transfer-Encoding: base64\r\n";
        $message .= "Content-Disposition: attachment; filename=\"" . basename($fileAttachment) . "\"\r\n\r\n";
        $message .= chunk_split(base64_encode(file_get_contents($fileAttachment))) . "\r\n\r\n";
        $message .= "--boundary1--";
      }

      $mailSent = mail($to, html_entity_decode($subject), $message, $headers);
      $mailSent = mail($_POST['email'], html_entity_decode($subject), html_entity_decode("Obrigado, recebemos sua mensagem em breve entraremos em contato"), $headers);

      if ($mailSent) {
        $mens = "Sua mensagem foi enviada com sucesso. Em breve entraremos em contato.";
        $redirect = true;
        $_POST['email'] = "";
        $_POST['nome'] = "";
        $_POST['telefone'] = "";
        $_POST['mensagem'] = "";
        if (isset($fileAttachment)) {
          unlink($fileAttachment); // Exclui o arquivo temporário após o envio
        }
      } else {
        $mens = "Erro ao enviar a mensagem! Tente novamente mais tarde!";
      }
    }
  }
}
?>

<section>
  <div class="fale-conosco-geral" id="fale-conosco-ancora">
    <div class="container">
      <?php
      if (!empty($_POST) && isset($mens)) {
        if (isset($redirect) && $redirect) {
          echo "<script>
                            swal('$mens').then(() => {
                                setTimeout(() => {
                                    window.location.href = 'https://comcam.org.br/';
                                }, 2000,); // Tempo de atraso em milissegundos (2000ms = 2s)
                            });
                        </script>";
        } else {
          echo "<div class='alert alert-danger' onclick='$(this).hide();'>{$mens}</div>";
        }
      }
      ?>
      <div class="titulo-fale-conosco">
        <h1>Fale&nbsp;</h1>
        <h2>Conosco</h2>
      </div>
      <div class="form-fale-conosco" name="fale-conosco" id="fale-conosco-ancora">
        <div id="form-main">
          <div id="form-div">
            <form class="form" name="contato" action="" enctype="multipart/form-data" method="POST">
              <p class="nome-contato ">
                <input class="form-control" name="nome" type="text" class="" value="<?= isset($_POST['nome']) ? $_POST['nome'] : '' ?>" placeholder="    Nome" id="nome" />
              </p><br>

              <p class="email-contato">
                <input class="form-control" name="email" type="text" class="" value="<?= isset($_POST['email']) ? $_POST['email'] : '' ?>" id="email" placeholder="    Email" />
              </p><br>

              <p class="telefone-contato">
                <input class="form-control" type="tel" name="telefone" class="" value="<?= isset($_POST['telefone']) ? $_POST['telefone'] : '' ?>" id="telefone" placeholder="    Telefone"></input>
              </p><br>

              <p class="mensagem-contato">
                <textarea rows="5" class="form-control" type="text" name="mensagem" class="" value="<?= isset($_POST['mensagem']) ? $_POST['mensagem'] : '' ?>" id="mensagem" placeholder="    Mensagem"></textarea>
              </p>
              <br>
              <hr>
              <p class="arquivo-contato">
                <label for="arquivo" class="col-md-12">Anexo (PDF apenas):</label>
                <input type="file" class="form-control" id="arquivo" name="arquivo" accept=".pdf" style="font-size: 12px !important;">
              </p>
              <br>
              <div class="h-captcha" data-sitekey="1db08e12-09ee-4d48-9f26-1bc4efaea932"></div>
              <div class="form-group">
                <div class="col-md-12 col-sm-12 col-xs-12" style="display: flex; align-items: center;justify-content:center;flex-wrap: wrap;">
                  <button type="reset" class="btn btn-warning" style="margin: 10px;">
                    <i class="fa fa-refresh"></i> Limpar
                  </button>
                  <button type="submit" class="btn btn-primary valida_enviar" name="enviar" onclick="return valida()" style="margin: 10px;">
                    <i class="fa fa-send"></i> Enviar
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script>
    function valida() {
      if (grecaptcha.getResponse() == "") {
        swal("reCAPTCHA não foi preenchido !", "", "error");


        return false;
      }
    }
  </script>
</section>