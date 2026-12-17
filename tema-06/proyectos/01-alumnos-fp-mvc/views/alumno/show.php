<div class="card">
	<div class="card-header">DETALLE DE ALUMNO</div>
	<div class="card-body">
		<dl class="row">
			<dt class="col-sm-2">Id</dt><dd class="col-sm-10"><?= (int) $alumno['id'] ?></dd>
			<dt class="col-sm-2">Nombre</dt><dd class="col-sm-10"><?= e($alumno['nombre']) ?></dd>
			<dt class="col-sm-2">Email</dt><dd class="col-sm-10"><?= e($alumno['email']) ?></dd>
		</dl>
		<a class="btn btn-secondary" href="<?= url('alumno') ?>">Volver</a>
	</div>
</div>
