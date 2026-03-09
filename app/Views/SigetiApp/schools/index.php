<?= $this->layout('admin/app', [
    'title' => $title,
]) ?>

<!-- Main Content -->
<div id="content">

    <!-- Begin Page Content -->
    <div class="container-fluid">

        <!-- Page Heading -->
        <h1 class="h3 mb-2 text-gray-800">Lista de Escolas</h1>

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Escolas Cadastradas</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Código</th>
                            <th>Endereço</th>
                            <th>Ação</th>
                        </tr>
                        </thead>
                        <tfoot>
                        <tr>
                            <th>Nome</th>
                            <th>Código</th>
                            <th>Endereço</th>
                            <th>Ação</th>
                        </tr>
                        </tfoot>
                        <tbody>
                        <tr>
                            <td>U.I.M. Raimundo Nunes da Silva</td>
                            <td>Rua Nome da Rua, nº 999, Bairro Mutirão</td>
                            <td>Código</td>
                            <td>Editar | Deletar</td>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
    <!-- /.container-fluid -->

</div>
<!-- End of Main Content -->
