<div class="conteudo">
    <form id="form-cadastro" action="" enctype="multipart/form-data" method="post">
        <div class="card-form">
            <div class="card-form-topico"><span><i class="fa fa-chevron-right" aria-hidden="true"></i> Informações Gerais</span></div>
            <div class="card-form-body">
                <div class="row">
                    <div class="col-sm-12 form-group">
                        <label for="titulo" class="control-label">Título</label>
                        <input
                            type="text"
                            name="titulo"
                            id="titulo"
                            value="<?= $object['titulo'] ?>"
                            class="form-control input required"
                            placeholder="Informe a título..."
                            required />
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12 form-group">
                        <label for="link_url" class="control-label">Link</label>
                        <input
                            type="url"
                            name="link_url"
                            id="link_url"
                            value="<?= $object['link'] ?>"
                            class="form-control input required"
                            placeholder="Informe uma URL válida..."
                            required />
                    </div>
                </div>
            </div>
        </div>
        <?php include "03-button.php"; ?>
        <?php include "04-javaScript.php"; ?>
    </form>
</div>
