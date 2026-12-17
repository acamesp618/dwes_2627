<?php

class Producto extends Controller
{
    /** GET /producto */
    public function render(): void
    {
        $this->view->titulo    = 'Productos';
        $this->view->productos = $this->model->listar();
        $this->view->render('producto/index');
    }

    /** GET /producto/show/{id} */
    public function show(int $id): void
    {
        $producto = $this->model->obtener($id);
        if ($producto === null) {
            throw new HttpException("No existe el producto con id {$id}.", 404);
        }

        $this->view->titulo   = 'Detalle de producto';
        $this->view->producto = $producto;
        $this->view->render('producto/show');
    }

    /** POST /producto/delete/{id} */
    public function delete(int $id): void
    {
        $this->requireMethod('POST');

        if ($this->model->eliminar($id)) {
            flash('success', "Producto {$id} eliminado correctamente.");
        } else {
            flash('danger', "No se ha podido eliminar el producto {$id}.");
        }

        redirect('producto');
    }
}
