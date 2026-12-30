<?php

class AuthController extends Controller
{
    public function form()
    {
        if (Auth::usuario()) {
            $this->redirect(View::url('panel'));
        }
        return $this->renderWithLayout('auth/login', [
            'title' => 'Ingresar al panel | TiendaFlex', 'rapido' => Auth::accesoRapido(),
        ], 'layouts/vacio');
    }

    public function login()
    {
        $this->csrfOrBack();
        $r = Auth::intentar((string)$this->getPost('email'), (string)$this->getPost('password'));
        if ($r !== true) {
            $this->flashRedirect(View::url('login'), 'error', $r);
        }
        $this->redirect(View::url('panel'));
    }

    public function logout()
    {
        $this->csrfOrBack();
        Session::logout();
        $this->redirect(View::url('login'));
    }
}
