<?php $this->layout('auth/app') ?>

<div class="row justify-content-center mt-5">
    <div class="col-xl-5 col-lg-6 col-md-8">
        <div class="card o-hidden border-0 shadow-lg">
            <div class="card-body p-5">
                <div class="text-center mb-4">

                    <img src="<?= url('/public/assets/images/logo.png') ?>" width="80">

                    <h1 class="h4 text-gray-900 mt-3">SIGETI</h1>
                    <p class="text-muted">Sistema de Gestão de Chamados</p>

                </div>

                <?= flash_message() ?>

                <form class="user" action="<?= url('/login') ?>" method="post">

                    <?= csrf_input() ?>

                    <div class="form-group">
                        <label for="school">Escola</label>
                        <select name="school" id="school" class="form-control">
                            <option value="">Selecione a sua escola</option>
                            <option value="">U.I.M Raimundo Nunes da Silva</option>
                            <option value="">U.I.M Arlindo Oliveira</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="name">Nome Completo</label>
                        <input type="text" class="form-control form-control-user"
                               name="name"
                               placeholder="Informe seu nome completo">
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control form-control-user"
                               name="email"
                               placeholder="seuemail@email.com">
                    </div>

                    <div class="form-group">
                        <label for="password">Senha</label>
                        <input type="password" class="form-control form-control-user"
                               name="password"
                               placeholder="informe sua senha">
                    </div>

                    <div class="form-group">
                        <label for="document">Documento</label>
                        <input type="text" class="form-control form-control-user"
                               name="document"
                               placeholder="Informe apenas números">
                    </div>

                    <div class="form-group">
                        <a class="" href="<?= url('/login') ?>">
                            Tem usuário? Fazer login
                        </a>
                    </div>

                    <button type="submit"
                            class="btn btn-primary btn-user btn-block">
                        Solicitar Cadastro
                    </button>

                </form>

            </div>
        </div>
    </div>
</div>