<?= $this->layout('admin/app', [
        'title' => $title,
]) ?>

<div class="container-fluid">

    <div class="d-sm-flex align-items-center justify-content-between">
        <h1 class="h3 mb-0 text-gray-800">Cadastrar Nova Escola</h1>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-12 col-md-8">
            <div class="card shadow my-5">
                <div class="card-body p-5">

                    <div class="text-center">
                        <h1 class="h4 text-gray-900 mb-4">Nova Escola</h1>
                    </div>

                    <form method="post">

                        <div class="form-group">
                            <label for="name">Nome da Escola</label>
                            <input type="text" class="form-control form-control-user"
                                   placeholder="U.I.M. Raimundo Nunes da Silva" id="name" name="name">
                        </div>

                        <div class="form-group">
                            <label for="address">Endereço Completo</label>
                            <input type="text" class="form-control form-control-user"
                                   placeholder="Rua Nome da Rua, nº 999, Bairro Mutirão" id="address" name="address">
                        </div>

                        <div class="form-group">
                            <label for="code">Código</label>
                            <input type="text" class="form-control form-control-user"
                                   placeholder="Código da Escola" id="code" name="code">
                        </div>

                        <button type="submit" class="btn btn-primary btn-user btn-block">
                            Cadastrar
                        </button>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
