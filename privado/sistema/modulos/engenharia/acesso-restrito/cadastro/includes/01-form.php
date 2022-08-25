<!-- STYLE DA TIME LINE -->
<style>
    .card {
        box-shadow: 0 0.46875rem 2.1875rem rgba(4, 9, 20, 0.03), 0 0.9375rem 1.40625rem rgba(4, 9, 20, 0.03), 0 0.25rem 0.53125rem rgba(4, 9, 20, 0.05), 0 0.125rem 0.1875rem rgba(4, 9, 20, 0.03);
        border-width: 0;
        transition: all .2s;
    }

    .card {
        position: relative;
        display: flex;
        flex-direction: column;
        min-width: 0;
        word-wrap: break-word;
        background-color: #fff;
        background-clip: border-box;
        border: 1px solid rgba(26, 54, 126, 0.125);
        border-radius: .25rem;
        margin: 15px;
    }

    .card-body {
        flex: 1 1 auto;
        padding: 1.25rem;
    }

    .badge {
        padding: 0 !important;

    }

    .vertical-timeline {
        width: 100%;
        position: relative;
        padding: 1.5rem 0 1rem;
        margin: 10px 0;
    }

    .vertical-timeline::before {
        content: '';
        position: absolute;
        top: 20px;
        left: 65px;
        height: 65%;
        width: 4px;
        background: #e9ecef;
        border-radius: .25rem;
    }


    .vertical-timeline-element {
        position: relative;
        margin: 0 0 1rem;
    }

    .vertical-timeline--animate .vertical-timeline-element-icon.bounce-in {
        visibility: visible;
        animation: cd-bounce-1 .8s;
    }

    .vertical-timeline-element-icon {
        position: absolute;
        top: 0;
        left: 60px;
    }

    .vertical-timeline-element-icon .badge-dot-xl {
        box-shadow: 0 0 0 5px #fff;
        background: #afafaf;
    }

    .badge-dot-xl {
        height: 9px;
        width: auto;
        position: relative;
        left: 2px;
    }

    .badge:empty {
        display: none;
    }


    .badge-dot-xl-active {
        background-color: #286090;
        border: 5px solid #FFF;
        border-radius: 18px;
        box-shadow: 0 0 2px #888;
        height: 23px;
        width: 23px;
        position: relative;
        right: 4px;
    }



    /* .badge-dot-xl::before {
    content: '';
    width: 10px;
    height: 10px;
    border-radius: .25rem;
    position: absolute;
    left: 50%;
    top: 50%;
    margin: -5px 0 0 -5px;
    background: #286090;
} */

    .vertical-timeline-element-content {
        position: relative;
        margin-left: 90px;
        font-size: 1.8rem;
        color: #a3a3a3;
    }

    .vertical-timeline-element-content .timeline-title {
        font-size: 1.8rem;
        /* text-transform: uppercase; */
        margin: 0 0 .5rem;
        padding: 2px 0 0;
        color: #afafaf;
    }

    .vertical-timeline-element-content .timeline-title-active {
        font-size: 1.8rem;
        /* text-transform: uppercase; */
        margin: 0 0 .5rem;
        padding: 2px 0 0;
        color: #286090;
    }

    .vertical-timeline-element-content .vertical-timeline-element-date {
        display: block;
        position: absolute;
        left: -90px;
        top: 0;
        padding-right: 10px;
        text-align: right;
        color: #adb5bd;
        font-size: 14px;
        white-space: nowrap;
    }

    .vertical-timeline-element-content:after {
        content: "";
        display: table;
        clear: both;
    }

    .vertical-timeline-active::after {
        content: '';
        position: absolute;
        top: 20px;
        left: 65px;
        height: 20%;
        width: 4px;
        background: #286090;
        border-radius: 0.25rem;
    }
</style>

<?php
if ($disabled == true) {
    $desabilitar = "disabled";
    $ocutarBotao = "style='display: none;'";
} else {
    $ocutar = "style='display: none;'";
} ?>
<div class="conteudo">

    <div class="row d-flex justify-content-center">

        <div class="col-md-12">

            <div class="main-card mb-3 card" <?= $ocutar ?>>
                <div class="card-body">
                    <div class="card-form-topico"><span><i class="fa fa-chevron-right" aria-hidden="true"></i> Status do Projeto</span></div>
                    <div class="vertical-timeline vertical-timeline-active vertical-timeline--animate vertical-timeline--one-column">
                        <div class="vertical-timeline-item vertical-timeline-element">
                            <div>
                                <span class="vertical-timeline-element-icon bounce-in">
                                    <i class="badge badge-dot badge-dot-xl-active badge-danger"> </i>
                                </span>
                                <div class="vertical-timeline-element-content bounce-in">
                                    <h4 class="timeline-title-active">Projeto Criado</h4>

                                    <span class="vertical-timeline-element-date">6:00 PM</span>
                                </div>
                            </div>
                        </div>
                        <div class="vertical-timeline-item vertical-timeline-element">
                            <div>
                                <span class="vertical-timeline-element-icon bounce-in">
                                    <i class="badge badge-dot badge-dot-xl badge-danger"> </i>
                                </span>
                                <div class="vertical-timeline-element-content bounce-in">
                                    <h4 class="timeline-title">Em Analise</h4>
                                    <!-- <p>Seu Projeto está sendo analisado pela equipe da comcam</p> -->
                                    <!-- <span class="vertical-timeline-element-date">6:00 PM</span> -->
                                </div>
                            </div>
                        </div>
                        <div class="vertical-timeline-item vertical-timeline-element">
                            <div>
                                <span class="vertical-timeline-element-icon bounce-in">
                                    <i class="badge badge-dot badge-dot-xl badge-danger"> </i>
                                </span>
                                <div class="vertical-timeline-element-content bounce-in">
                                    <h4 class="timeline-title">Parecer</h4>
                                    <!-- <span class="vertical-timeline-element-date">6:00 PM</span> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>


    <form id="form-cadastro" action="" enctype="multipart/form-data" method="post">
        <div class="card-form">
            <div class="card-form-topico"><span><i class="fa fa-chevron-right" aria-hidden="true"></i> Resumo Geral</span></div>
            <div class="card-form-body">
                <div class="row">
                    <div class="col-sm-12 form-group">
                        <label for="titulo" class="control-label">Título</label>
                        <input type="text" name="titulo" id="titulo" value="<?= $object['titulo'] ?>" class="form-control input required" required placeholder="Informe a descrição..." <?= $desabilitar ?> />
                    </div>
                </div>
            </div>
        </div>

        <div class="card-form">
            <div class="card-form-topico"><span><i class="fa fa-chevron-right" aria-hidden="true"></i> Artigo</span></div>
            <div class="card-form-body">
                <div class="row">
                    <div class="col-sm-12 form-group">
                        <textarea name="artigo" id="artigo" class="form-control editor" required <?= $desabilitar ?>><?= $object['artigo'] ?>
                        </textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-form">
            <div class="card-form-topico"><span><i class="fa fa-chevron-right" aria-hidden="true"></i> Galeria de Fotos</span></div>
            <div class="card-form-body">
                <?php require "$root/privado/sistema/classes/galerias/foto.php"; ?>
            </div>
        </div>

        <div class="card-form">
            <div class="card-form-topico"><span><i class="fa fa-chevron-right" aria-hidden="true"></i> Anexos Relacionados</span></div>
            <div class="card-form-body">
                <?php include "$root/privado/sistema/classes/galerias/anexo.php"; ?>
            </div>
        </div>
        <?php include "03-button.php"; ?>
        <?php include "04-javaScript.php"; ?>
    </form>
</div>