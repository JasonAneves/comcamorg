<div class="conteudo">
    <form id="form-cadastro" action="" enctype="multipart/form-data" method="post">
        <div class="card-form">
            <div class="card-form-topico"><span> Informações Gerais</span></div>
            <div class="card-form-body">
                <div class="row">
                    <div class="col-sm-12 form-group">
                        <label for="descricao" class="control-label">Descrição</label>
                        <input
                            type="text"
                            name="descricao"
                            id="descricao"
                            value="<?= $object['descricao'] ?>"
                            class="form-control input required"
                            required
                            placeholder="Informe a descrição..." />
                    </div>
                    <div class="col-sm-12 form-group">
                        <label for="link_aplicativo" class="control-label">Link</label>
                        <input
                            type="text"
                            name="link_aplicativo"
                            id="link_aplicativo"
                            value="<?= $object['link_aplicativo'] ?>"
                            class="form-control input required"
                            required
                            placeholder="Informe a Link..." />
                    </div>
                    <div class="col-sm-12 form-group">
                        <label for="artigo" class="control-label">Artigo</label>
                        <textarea
                            name="artigo"
                            id="artigo"
                            class="form-control editor"
                            required><?= $object['artigo'] ?>
                        </textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-form">
            <div class="card-form-topico"><span> Galeria de Fotos</span></div>
            <div class="card-form-body">
                <?php require "$root/privado/sistema/classes/galerias/foto.php"; ?>
            </div>
        </div>

        <?php include "03-button.php"; ?>
        <?php include "04-javaScript.php"; ?>
    </form>
</div>
