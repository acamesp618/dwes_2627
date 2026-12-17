<div class="card">
    <div class="card-header">GESTIÓN DE ALUMNOS</div>
    <div class="card-body">
        <table class="table table-striped align-middle">
            <thead>
                <?php require_once __DIR__ . '/partials/alumno.menu.php'; ?>
            </thead>
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Alumno</th>
                    <th>Email</th>
                    <th>Nacionalidad</th>
                    <th>DNI</th>
                    <th>Fec Nacimiento</th>
                    <th class="text-end">Edad</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($alumnos as $a): ?>
                    <tr>
                        <td><?= (int) $a['id'] ?></td>
                        <td><?= e($a['alumno']) ?></td>
                        <td><?= e($a['email']) ?></td>
                        <td><?= e($a['nacionalidad']) ?></td>
                        <td><?= e($a['dni']) ?></td>
                        <td><?= e($a['fecha_nac']) ?></td>
                        <td class="text-end"><?= (int) $a['edad'] ?></td>
                        <td class="text-end">
                            <!-- mostrar -->
                            <a class="btn btn-sm btn-outline-primary" title="Ver" href="<?= url('alumno/show/' . (int) $a['id']) ?>"><i class="bi bi-eye"></i></a>
                            <!-- Editar -->
                            <a class="btn btn-sm btn-outline-success" title="Editar" href="<?= url('alumno/edit/' . (int) $a['id']) ?>"><i class="bi bi-pencil"></i></a>
                            <!-- Eliminar -->
                            <form class="d-inline" method="post" action="<?= url('alumno/delete/' . (int) $a['id']) ?>"
                                onsubmit="return confirm('¿Eliminar alumno?');">
                                <button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-trash3"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer">Curso 26/27</div>
</div>