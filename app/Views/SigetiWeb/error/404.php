<?php $this->layout('app', [
        'title' => $title
]) ?>

<section class="container text-center mt-5">
    <h1><?= ($errorCode ?? 404) ?></h1>
    <h3>Página não encontrada</h3>
    <p>A página que você tentou acessar não existe.</p>

    <a href="<?= url(); ?>" class="btn btn-primary">
        Voltar para Home
    </a>
</section>
