<?php

class PanelMiddleware
{
    public function handle(Request $request, Response $response)
    {
        if (!Auth::usuario() || !isset(Auth::PERMISOS[Auth::rol()])) {
            $response->redirect(View::url('login'));
        }
    }
}
