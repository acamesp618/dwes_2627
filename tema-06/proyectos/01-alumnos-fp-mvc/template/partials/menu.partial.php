<?php
$opciones = [
	'main'     => ['Inicio', ''],
	'alumno'   => ['Alumnos', 'alumno'],
];
?>
<nav class="navbar navbar-expand-md navbar-dark bg-dark fixed-top">
	<div class="container-fluid">
		<a class="navbar-brand fw-bold" href="<?= url() ?>">
			<i class="bi bi-database"></i> <?= e(APP_NAME) ?>
		</a>

		<button class="navbar-toggler" type="button" data-bs-toggle="collapse"
			data-bs-target="#navbarPrincipal" aria-controls="navbarPrincipal"
			aria-expanded="false" aria-label="Mostrar navegación">
			<span class="navbar-toggler-icon"></span>
		</button>

		<div class="collapse navbar-collapse" id="navbarPrincipal">
			<ul class="navbar-nav me-auto">
				<?php foreach ($opciones as $clave => [$texto, $ruta]): ?>
					<li class="nav-item">
						<a class="nav-link <?= es_activo($clave) ? 'active' : '' ?>" href="<?= url($ruta) ?>"><?= e($texto) ?></a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</div>
</nav>
