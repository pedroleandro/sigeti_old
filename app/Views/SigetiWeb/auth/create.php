<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?= $title ?? null ?></title>

    <link rel="stylesheet" href="<?= url('/public/assets/css/login.css') ?>">
</head>
<body>
<main>

    <section class="login">

        <header class="login-header">

            <div class="logo">
                <img src="<?= url('/public/assets/images/logo.png') ?>" alt="SIGETI">
            </div>

            <h1>SIGETI</h1>
            <p>Sistema de Gestão de Chamados</p>

        </header>

        <?= flash_message() ?>

        <form class="user" action="<?= url('/login/store') ?>" method="post">

            <?= csrf_input() ?>

            <div class="form-group">
                <input
                        type="text"
                        class="form-control form-control-user"
                        name="name"
                        placeholder="Nome Completo"
                        required
                >

                <input
                        type="email"
                        class="form-control form-control-user"
                        name="email"
                        placeholder="Email@email.com"
                        required
                >

                <input
                        type="text"
                        class="form-control form-control-user"
                        name="document"
                        placeholder="CPF"
                        required
                >

                <input
                        type="password"
                        class="form-control form-control-user"
                        name="password"
                        placeholder="Informe sua senha"
                        required
                >

                <input
                        type="password"
                        class="form-control form-control-user"
                        name="password-confirm"
                        placeholder="Confirme sua senha"
                        required
                >

                <select class="form-control form-control-user" name="role" id="role">
                    <option value="">Selecione uma opção</option>
                    <option value="tecnico">Técnico</option>
                    <option value="professor">Professor</option>
                </select>

                <select class="form-control form-control-user" name="school" id="school">
                    <option value="">Selecione sua escola</option>
                    <option value="">U.I.M.</option>
                    <option value="">U.I.M.</option>
                </select>

                <a class="forgot-password" href="<?= url('/login')?>">
                    Voltar para fazer Login!
                </a>
            </div>

            <button class="btn btn-primary btn-user btn-block" type="submit">
                Enviar Solicitação
            </button>

        </form>

    </section>

</main>
</body>
</html>

