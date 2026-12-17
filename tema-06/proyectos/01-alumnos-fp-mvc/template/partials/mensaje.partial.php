<?php foreach (flash_pull() as $m): ?>
	<div class="alert alert-<?= e($m['tipo']) ?> alert-dismissible fade show" role="alert">
		<?= e($m['texto']) ?>
		<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
	</div>
<?php endforeach; ?>

<?php if (!empty($this->mensaje)): ?>
	<div class="alert alert-info alert-dismissible fade show" role="alert">
		<strong>Mensaje:</strong> <?= e($this->mensaje) ?>
		<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
	</div>
<?php endif; ?>

<?php if (!empty($this->error)): ?>
	<div class="alert alert-danger alert-dismissible fade show" role="alert">
		<strong>Error:</strong> <?= e($this->error) ?>
		<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
	</div>
<?php endif; ?>
