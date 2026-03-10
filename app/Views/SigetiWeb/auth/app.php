<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $title ?? null ?></title>

    <link href="<?= url('/resources/assets/css/sb-admin-2.css') ?>" rel="stylesheet">
    <link rel="stylesheet" href="<?= url('/resources/assets/css/login.css') ?>">
</head>

<body class="bg-gradient-primary">

<div class="container">

    <?= $this->section('content') ?>

</div>

</body>
</html>