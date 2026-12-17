<?php

class Alumno extends Controller
{
    /** GET /alumno */
    public function render(): void
    {
        $this->view->titulo  = 'Tabla de Alumnos - FP MVC';
        $this->view->alumnos = $this->model->getAlumnos();
        $this->view->render('alumno/main/index');
    }

    /** GET /alumno/show/{id} */
    public function show(int $id): void
    {
        $alumno = $this->model->obtener($id);
        if ($alumno === null) {
            throw new HttpException("No existe el alumno con id {$id}.", 404);
        }

        $this->view->titulo = 'Detalle de alumno';
        $this->view->alumno = $alumno;
        $this->view->render('alumno/show');
    }

    /** POST /alumno/delete/{id} - las operaciones que modifican datos nunca por GET */
    public function delete(int $id): void
    {
        $this->requireMethod('POST');

        if ($this->model->eliminar($id)) {
            flash('success', "Alumno {$id} eliminado correctamente.");
        } else {
            flash('danger', "No se ha podido eliminar el alumno {$id}.");
        }

        redirect('alumno');
    }
}
