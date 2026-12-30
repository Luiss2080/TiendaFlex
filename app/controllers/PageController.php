<?php

class PageController extends Controller
{
    public function about()
    {
        return $this->page('pages/nosotros', ['title' => 'Nosotros | TiendaFlex', 'zonas' => (new ShippingZone())->active()]);
    }

    /** Páginas legales de ejemplo: privacidad, términos y cookies. */
    public function legal($pagina)
    {
        $textos = require dirname(__DIR__) . '/config/legales.php';
        if (!isset($textos[$pagina])) {
            return $this->notFound();
        }
        return $this->page('pages/legal', ['title' => $textos[$pagina]['titulo'] . ' | TiendaFlex', 'doc' => $textos[$pagina]]);
    }

    public function contact()
    {
        return $this->page('pages/contacto', ['title' => 'Contacto | TiendaFlex', 'errores' => Session::flash('errores') ?: [], 'viejo' => Session::flash('viejo') ?: []]);
    }

    public function sendContact()
    {
        $this->csrfOrBack();
        $d = [
            'name' => mb_substr(trim((string)$this->getPost('name')), 0, 120),
            'email' => mb_substr(trim((string)$this->getPost('email')), 0, 180),
            'phone' => mb_substr(preg_replace('/[^\d+ ]/', '', (string)$this->getPost('phone')), 0, 40),
            'subject' => mb_substr(trim((string)$this->getPost('subject')), 0, 160),
            'message' => mb_substr(trim((string)$this->getPost('message')), 0, 2000),
        ];
        $e = [];
        if (mb_strlen($d['name']) < 3) {
            $e['name'] = 'Escribe tu nombre.';
        }
        if ($d['email'] === '' && $d['phone'] === '') {
            $e['email'] = 'Déjanos un correo o un teléfono para responderte.';
        } elseif ($d['email'] !== '' && !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
            $e['email'] = 'El correo no tiene un formato válido.';
        }
        if (mb_strlen($d['subject']) < 3) {
            $e['subject'] = 'Escribe el asunto.';
        }
        if (mb_strlen($d['message']) < 10) {
            $e['message'] = 'Cuéntanos un poco más (mínimo 10 letras).';
        }
        if ($e) {
            Session::flash('errores', $e);
            Session::flash('viejo', $d);
            $this->redirect(View::url('contacto'));
        }
        (new ContactMessage())->create($d + ['status' => 'nuevo']);
        $this->flashRedirect(View::url('contacto'), 'success', '¡Mensaje enviado! Te respondemos en menos de un día hábil.');
    }
}
