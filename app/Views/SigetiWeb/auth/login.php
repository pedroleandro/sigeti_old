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

        <form action="<?= url('/login') ?>" method="post">

            <?= csrf_input() ?>

            <div class="form-group">
                <label for="email">Email</label>
                <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Digite seu email"
                        required
                >
            </div>

            <div class="form-group">
                <label for="password">Senha</label>
                <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Digite sua senha"
                        required
                >

                <a class="forgot-password" href="/forgot-password">
                    Esqueceu sua senha?
                </a>
            </div>

            <div class="form-actions">
                <button type="submit">Entrar</button>
            </div>

        </form>

    </section>

</main>
</body>
</html>
