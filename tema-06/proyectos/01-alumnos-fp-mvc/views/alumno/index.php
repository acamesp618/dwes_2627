<div class="card">
	<div class="card-header">GESTIÓN DE ALUMNOS</div>
	<div class="card-body">
		<table class="table table-striped align-middle">
			<thead>
				<tr><th>Id</th><th>Nombre</th><th>Email</th><th class="text-end">Acciones</th></tr>
			</thead>
			<tbody>
				<?php foreach ($alumnos as $a): ?>
					<tr>
						<td><?= (int) $a['id'] ?></td>
						<td><?= e($a['nombre']) ?></td>
						<td><?= e($a['email']) ?></td>
						<td class="text-end">
							<a class="btn btn-sm btn-outline-primary" href="<?= url('alumno/show/' . (int) $a['id']) ?>">Ver</a>
							<form class="d-inline" method="post" action="<?= url('alumno/delete/' . (int) $a['id']) ?>"
								onsubmit="return confirm('¿Eliminar alumno?');">
								<button class="btn btn-sm btn-outline-danger" type="submit">Eliminar</button>
							</form>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<div class="card-footer">Curso 26/27</div>
</div>
