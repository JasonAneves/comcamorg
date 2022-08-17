<style>
    .artigo-completo {
        margin: auto;
        text-align: justify;
    }

    @media (min-width: 768px) {
        .artigo-completo {
            width: 70%;
            text-align: justify;
        }
    }

    @media (max-width: 767px) {
        p {
            font-size: 0.9em;
        }
    }

    .titulo-nome {
        font-family: 'Roboto';
        font-size: 40px;
        text-align: left;
        letter-spacing: -0.35px;
        color: #00508A;
        font-weight: 700;
    }

    .nome {
        font-family: 'Roboto';
        font-size: 25px;
        text-align: left;
        letter-spacing: -0.35px;
        color: #3f4e55;
        font-weight: 500;
    }

    .geral {
        display: flex;
        grid-gap: 11rem;
        align-items: center;
        padding: 21px 0;
    }

    .titulo-nome::after {
        content: "";
        position: relative;
        display: block;
        width: 631px;
        height: 3px;
        background: #3C61A7;
        bottom: 114px;
        left: -283px;
    }

    .nome::after {
        content: "";
        position: relative;
        display: block;
        width: 631px;
        height: 3px;
        background: #3C61A7;
        bottom: -62px;
        left: -283px;
    }

    .artigo {
        padding: 86px 0;
    }

    .localizacao h1 {
        padding: 14px 0;
    }

    .iframe {
        padding: 30px 0;
    }

    p {
        font-family: "Roboto";
    }

    h1 {
        font-family: "Montserrat";
    }

    @media(max-width: 600px) {
        .geral img {
            width: 154px !important;
            height: 152px !important;
        }

        .geral {
            grid-gap: 2rem;
        }

        .titulo-nome::after {
            display: none;
        }

        .nome::after {
            display: none;
        }
    }
</style>

<?php
// $html = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d34781.46704001798!2d-52.86717773853264!3d-23.60607697946848!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x9492967c3c084e15%3A0x687880f51dc0f0e!2zUGFyYW5hdmHDrSwgUFI!5e0!3m2!1spt-BR!2sbr!4v1660330315593!5m2!1spt-BR!2sbr';
// preg_match('/pb=!([A-Za-z0-9-!-.-]+)/', $html, $matches);
// echo $matches[1];
if ($id) {

    $registro = Conexao::chamar()->prepare("SELECT * FROM {$tabela} WHERE id = :id AND status_registro = :status_registro LIMIT 1");
    $registro->bindValue(":id", $id, PDO::PARAM_INT);
    $registro->bindValue(":status_registro", "A", PDO::PARAM_STR);
    $registro->execute();
    $registro = $registro->fetch(PDO::FETCH_ASSOC); 
   ?>

    <section>
        <div class="titulo-assosiacao d-flex justify-content-between align-items-center">
            <h1><?= $registro['titulo']  ?></h1>
            <img src="<?= $CAMINHOIMG ?>/<?= $registro['brasao'] ?>" style="width: 100px;">
        </div>
        <div class="info-assosiacao">
            <p>Endereço:&nbsp; <span><?= $registro['endereco'] ?></span></p>
            <p> <span>Cep:&nbsp;<?= $registro['cep'] ?></span></p>
            <p> <span>Telefone:&nbsp;<?= $registro['telefone'] ?></span></p>
            <p><span>Email:&nbsp;<?= $registro['email'] ?></span></p>
            <p>Site:&nbsp;<a href="<?= $registro['site'] ?>" target="_blank"><?= $registro['site'] ?></p></a>
        </div>
        <div class="pref-info">
            <!-- <div class="titulo-pref" style="padding: 60px 0;">
                <h2>Prefeito</h2>
            </div> -->
            <div class="geral">
                <img src="<?= $CAMINHOIMG ?>/<?= $registro['prefeito_foto'] ?>" style="width: 300px;border-radius: 50%;height: 260px;border: solid 11px #c9c9c9;object-fit: cover;z-index: 99999;">
                <div class="titulo ">
                    <p class="titulo-nome ">
                        <?php  if($registro['prefeito_sexo'] === 'M'){ ?>
                        Prefeito:
                        <?php } else { ?>
                        Prefeita:
                            <?php } ?>
                    </p>
                    <p class="nome">
                        <?= $registro['vice'] ?>
                    </p>
                </div>
            </div>

        </div>
        <div class="vice-info">
            <div class="geral">
                <img src="<?= $CAMINHOIMG ?>/<?= $registro['vice_foto'] ?>" style="width: 300px;border-radius: 50%;height: 260px;border: solid 11px #c9c9c9;object-fit: cover;z-index: 99999;">
                <div class="titulo ">
                    <p class="titulo-nome ">
                    <?php  if($registro['vice_sexo'] === 'M'){ ?>
                        Vice-Prefeito:
                        <?php } else { ?>
                       Vice-Prefeita:
                            <?php } ?>
                    </p>
                    <p class="nome">
                        <?= $registro['prefeito'] ?>
                    </p>
                </div>
            </div>

        </div>
        <div class="artigo">
            <div class="titulo-artigo">
                <h1>Artigo:</h1>
            </div>
            <p>
                <?= formataArtigo($registro['artigo']) ?>
                <?php echo ($registro['fonte']) ? ("Fonte: " . '<i><b>' . $registro['fonte']) . '</b></i>' : ''; ?>
            </p>
        </div>
        <div class="localizacao">
            <h1>Localização</h1>
            <iframe class="col-lg-12 iframe" src="<?= $registro['localizacao'] ?>" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>

    </section>

<?php
} else {

    //echo "<script>location.href='" . $CAMINHO . "/publicacoes'</script>";
}
