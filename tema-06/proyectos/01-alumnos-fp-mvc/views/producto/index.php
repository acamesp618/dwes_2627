<div class="card">
	<div class="card-header">GESTIÓN DE PRODUCTOS</div>
	<div class="card-body">
		<table class="table table-striped align-middle">
			<thead>
				<tr><th>Id</th><th>Nombre</th><th>Precio</th><th class="text-end">Acciones</th></tr>
			</thead>
			<tbody>
				<?php foreach ($productos as $p): ?>
					<tr>
						<td><?= (int) $p['id'] ?></td>
						<td><?= e($p['nombre']) ?></td>
						<td><?= number_format($p['precio'], 2, ',', '.') ?> €</td>
						<td class="text-end">
							<a class="btn btn-sm btn-outline-primary" href="<?= url('producto/show/' . (int) $p['id']) ?>">Ver</a>
							<form class="d-inline" method="post" action="<?= url('producto/delete/' . (int) $p['id']) ?>"
								onsubmit="return confirm('¿Eliminar producto?');">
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
