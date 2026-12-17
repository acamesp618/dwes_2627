<?php

class Main extends Controller
{
    public function render(): void
    {
        $this->view->titulo = 'Inicio';
        $this->view->render('main/index');
    }
}
