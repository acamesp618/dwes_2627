<?php

class Ayuda extends Controller
{
    public function render(): void
    {
        $this->view->titulo = 'Ayuda';
        $this->view->render('ayuda/index');
    }
}
