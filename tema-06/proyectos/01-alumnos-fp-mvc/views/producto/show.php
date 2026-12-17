<div class="card">
	<div class="card-header">DETALLE DE PRODUCTO</div>
	<div class="card-body">
		<dl class="row">
			<dt class="col-sm-2">Id</dt><dd class="col-sm-10"><?= (int) $producto['id'] ?></dd>
			<dt class="col-sm-2">Nombre</dt><dd class="col-sm-10"><?= e($producto['nombre']) ?></dd>
			<dt class="col-sm-2">Precio</dt><dd class="col-sm-10"><?= number_format($producto['precio'], 2, ',', '.') ?> €</dd>
		</dl>
		<a class="btn btn-secondary" href="<?= url('producto') ?>">Volver</a>
	</div>
</div>
