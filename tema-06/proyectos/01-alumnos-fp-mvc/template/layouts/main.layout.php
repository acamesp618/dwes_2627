<!doctype html>
<html lang="es">

<head>
	<?php $this->partial('head') ?>
	<title><?= e($this->titulo ?? 'Inicio') ?> - <?= e(APP_NAME) ?></title>
</head>

<body>
	<?php $this->partial('menu') ?>

	<main class="container" style="padding-top: 6rem; padding-bottom: 5rem;">
		<?php $this->partial('mensaje') ?>

		<?= $contenido ?>
	</main>

	<?php $this->partial('footer') ?>
	<?php $this->partial('javascript') ?>
</body>

</html>
