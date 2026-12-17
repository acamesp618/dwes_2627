<div class="card border-danger">
	<div class="card-header text-danger">
		<h4 class="mb-0">ERROR <?= (int) $codigo ?></h4>
	</div>
	<div class="card-body">
		<h5 class="card-subtitle mb-2 text-muted"><?= e($subtitulo) ?></h5>
		<p class="lead"><?= e($detalle) ?></p>
		<a class="btn btn-secondary" href="<?= url() ?>">Volver al inicio</a>
	</div>
</div>
