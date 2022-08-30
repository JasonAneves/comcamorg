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
        height: 66%;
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

    .badge-dot-xl-passed {
        background-color: #286090 !important;
        height: 9px;
        width: auto;
        position: relative;
        left: 2px;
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
        left: -90px;
        top: 0;
        padding-right: 10px;
        text-align: right;
        color: #adb5bd;
        font-size: 14px;
        white-space: nowrap;
        display: flex;
    }

    .vertical-timeline-element-content:after {
        content: "";
        display: table;
        clear: both;
    }

    .vertical-timeline-active::after {
        content: '';
        position: absolute;
        top: 22px;
        left: 65px;
        height: 25%;
        width: 4px;
        background: #286090;
        border-radius: 0.25rem;
    }

    .vertical-timeline-passed::after {
        content: '';
        position: absolute;
        top: 22px;
        left: 65px;
        height: 51%;
        width: 4px;
        background: #286090;
        border-radius: 0.25rem;
    }

    .vertical-timeline-closed::after {
        content: '';
        position: absolute;
        top: 22px;
        left: 65px;
        height: 64%;
        width: 4px;
        background: #286090;
        border-radius: 0.25rem;
    }
</style>

<?php


if ($object['parecer'] == 'A') {
    $line = "vertical-timeline-passed";
    $dot = "badge-dot-xl-active";
    $dotEnd = "badge-dot-xl";
    $titleParecer = "timeline-title";
    $titleAndamento = "timeline-title-active";
} else if ($object['parecer'] == 'S') {
    $line = "vertical-timeline-closed";
    $dot = "badge-dot-xl-passed";
    $dotEnd = "badge-dot-xl-active";
    $titleParecer = "timeline-title-active";
    $titleAndamento = "timeline-title-active";
    $parecer = "Deferido";
} else if ($object['parecer'] == 'N') {
    $line = "vertical-timeline-closed";
    $dot = "badge-dot-xl-passed";
    $dotEnd = "badge-dot-xl-active";
    $titleParecer = "timeline-title-active";
    $titleAndamento = "timeline-title-active";
    $parecer = "Indefirido";
} else {
    $line = "vertical-timeline-active";
    $dot = "badge-dot-xl";
    $dotEnd = "badge-dot-xl";
    $titleParecer = "timeline-title";
    $titleAndamento = "timeline-title";
}


// <?= $object['parecer'] == "A" ? "vertical-timeline-passed" : "vertical-timeline-active" 
?>


<div class="col-md-12">

    <div class="main-card mb-3 card" <?= $ocutar ?>>
        <div class="card-body">
            <div class="card-form-topico"><span><i class="fa fa-chevron-right" aria-hidden="true"></i> Status do Projeto</span></div>
            <div class="vertical-timeline <?= $line ?>  vertical-timeline--animate vertical-timeline--one-column">
                <div class="vertical-timeline-item vertical-timeline-element">
                    <div>
                        <span class="vertical-timeline-element-icon bounce-in">
                            <i class="badge badge-dot badge-dot-xl badge-dot-xl-passed badge-danger"> </i>
                        </span>
                        <div class="vertical-timeline-element-content bounce-in">
                            <h4 class="timeline-title-active">Projeto Criado</h4>

                            <span class="vertical-timeline-element-date"><?= formata_data_hora_timeline($object['data_criacao']) ?></span> <br>
                        </div>
                    </div>
                </div>
                <div class="vertical-timeline-item vertical-timeline-element">
                    <div>
                        <span class="vertical-timeline-element-icon bounce-in">
                            <i class="badge badge-dot <?= $dot ?> badge-danger"> </i>
                        </span>
                        <div class="vertical-timeline-element-content bounce-in">
                            <h4 class="<?= $titleAndamento ?>">Em Analise</h4>
                            <span class="vertical-timeline-element-date"><?= formata_data_hora_timeline($object['data_analise']) != NULL ? formata_data_hora_timeline($object['data_analise']) : "&nbsp;" ?></span> <br>
                        </div>
                    </div>
                </div>
                <div class="vertical-timeline-item vertical-timeline-element">
                    <div>
                        <span class="vertical-timeline-element-icon bounce-in">
                            <i class="badge badge-dot <?= $dotEnd ?> badge-danger"> </i>
                        </span>
                        <div class="vertical-timeline-element-content bounce-in">
                            <h4 class="<?= $titleParecer ?>">Parecer</h4>
                            <span class="vertical-timeline-element-date"><?= formata_data_hora_timeline($object['data_parecer']) != NULL ? formata_data_hora_timeline($object['data_parecer']) : "&nbsp;" ?></span> <br>
                        </div>
                    </div>
                </div>
            </div>
            <?php 
                if ($object['parecer'] == 'S' || 'N' && $object['parecer'] != NULL  && $buscaAdministrador['master'] != 'S') { ?>
                    <div style=" border: solid 1px #3333;padding: 20px;border-radius: 5px;">
                        <div style="margin: 13px 0;">
                            <span><strong>Parecer: </strong> </span><span><?= $parecer  ?></span>
                        </div>
                        <div>
                            <p><?= $object['descricao']  ?></p>
                        </div>
                    </div>
            <?php }  ?>
        </div>
    </div>
</div>