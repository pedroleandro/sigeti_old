<?php $this->layout('app', [
        'title' => $title
]) ?>

<section class="container text-center mt-5">
    <h1><?= ($errorCode ?? 500) ?></h1>
    <h3>Estamos em manutenção</h3>
    <p>Serviço indisponível temporariamente.</p>
</section>
