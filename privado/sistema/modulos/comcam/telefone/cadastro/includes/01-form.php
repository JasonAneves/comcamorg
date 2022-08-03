<div class="conteudo">
    <form id="form-cadastro" action="" enctype="multipart/form-data" method="post">
        <div class="card-form">
            <div class="card-form-topico"><span>&nbsp;Informações Gerais</span></div>
            <div class="card-form-body">
                <div class="row">
                    <div class="col-sm-4 form-group">
                        <label for="descricao" class="control-label">Descrição</label>
                            <input
                                    type="text"
                                    name="descricao"
                                    id="descricao"
                                    value="<?= $object['descricao']?>"
                                    class="form-control input required"
                                    required 
                                    placeholder="Informe a descrição..."/>
                    </div>
                    <div class="col-sm-8 form-group">
                        <label for="telefone" class="control-label">Telefone</label>
                        <input
                                type="text"
                                name="telefone"
                                id="telefone"
                                value="<?= $object['telefone'] ?>"
                                class="form-control input telefone required"
                                required
                                placeholder="Informe o telefone..." />
                    </div>
                </div>
                
            </div>
        </div>

        <?php include "03-button.php"; ?>
        <?php include "04-javaScript.php"; ?>
    </form>
</div>
