<?php

/** Datos de la navegación pública y del chat: rutas reales, iconos existentes y preguntas que el chat sí entiende. */
class NavegacionChatTest extends TestCase
{
    private function iconos()
    {
        return require dirname(__DIR__) . '/resources/iconos.php';
    }

    private function grupos()
    {
        $nav_grupos = [];
        $nav_whatsapp = '';
        include dirname(__DIR__) . '/app/views/partials/nav_datos.php';
        return $nav_grupos;
    }

    public function testElMenuTieneTresGruposConItemsConIconoYDescripcion()
    {
        $g = $this->grupos();
        $this->assertTrue(count($g) >= 3);
        $iconos = $this->iconos();
        foreach ($g as $id => $grupo) {
            $this->assertTrue(isset($iconos[$grupo[1]]), "icono del grupo $id");
            foreach ($grupo[2] as $i) {
                $this->assertTrue(isset($iconos[$i[3]]), "icono de {$i[1]}");
                $this->assertTrue(mb_strlen($i[2]) > 10, "descripción de {$i[1]}");
            }
        }
    }

    public function testLosEnlacesLegalesDelMenuTienenPaginaReal()
    {
        $legales = require dirname(__DIR__) . '/app/config/legales.php';
        foreach ($this->grupos() as $grupo) {
            foreach ($grupo[2] as $i) {
                if (strpos($i[0], '/legal/') === 0) {
                    $this->assertTrue(isset($legales[substr($i[0], 7)]), 'página legal ' . $i[0]);
                }
            }
        }
    }

    public function testLasPreguntasFrecuentesDelChatTienenIconoYLasEntiendeElBot()
    {
        $iconos = $this->iconos();
        $vistos = [];
        $chat = new ReflectionClass('ChatService');
        $bot = $chat->newInstanceWithoutConstructor();
        foreach (ChatService::menu() as $q) {
            $this->assertTrue(isset($iconos[$q['icono']]), 'icono de ' . $q['id']);
            $this->assertTrue(!isset($vistos[$q['id']]), 'id repetido ' . $q['id']);
            $vistos[$q['id']] = true;
            $this->assertSame($q['id'], $bot->intencion($q['etiqueta']), 'la pregunta «' . $q['etiqueta'] . '» debe ir a ' . $q['id']);
        }
        $this->assertTrue(count($vistos) >= 6);
    }

    public function testLasRedesDelPieIncluyenLasCincoPrincipales()
    {
        $src = file_get_contents(dirname(__DIR__) . '/app/views/partials/redes.php');
        foreach (['TikTok', 'WhatsApp', 'Instagram', 'Facebook', "'X'"] as $red) {
            $this->assertTrue(strpos($src, $red) !== false, $red);
        }
    }
}
