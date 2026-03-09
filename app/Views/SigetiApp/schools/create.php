<?= $this->layout('admin/app', [
        'title' => $title,
]) ?>

<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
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
                            <input type="text" class="form-control form-control-user"
                                   placeholder="U.I.M. Raimundo Nunes da Silva">
                        </div>

                        <div class="form-group">
                            <input type="text" class="form-control form-control-user"
                                   placeholder="Rua Nome da Rua, nº 999, Bairro Mutirão">
                        </div>

                        <div class="form-group">
                            <input type="text" class="form-control form-control-user"
                                   placeholder="Código da Escola">
                        </div>

                        <button type="submit" class="btn btn-primary btn-user btn-block">
                            Salvar Escola
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>
</div>
