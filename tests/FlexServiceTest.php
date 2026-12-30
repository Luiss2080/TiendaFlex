<?php

/** «Flex Hora»: ventana de entrega según hora, anillo y horario de la tienda. */
class FlexServiceTest extends TestCase
{
    public function testMismoDiaDentroDelHorario()
    {
        $v = FlexService::ventana(new DateTimeImmutable('2026-12-30 10:00'), 60); // miércoles
        $this->assertTrue($v['hoy']);
        $this->assertSame('11:00', $v['desde']);
        $this->assertSame('11:30', $v['hasta']);
        $this->assertSame('Hoy, entre 11:00 y 11:30', $v['etiqueta']);
    }

    public function testDespuesDelCierrePasaAManana()
    {
        $v = FlexService::ventana(new DateTimeImmutable('2026-12-30 18:45'), 60);
        $this->assertFalse($v['hoy']);
        $this->assertTrue(strpos($v['etiqueta'], 'Mañana') === 0);
    }

    public function testElDomingoNuncaHayEntrega()
    {
        $v = FlexService::ventana(new DateTimeImmutable('2026-12-27 12:00'), 45); // domingo
        $this->assertFalse($v['hoy']);
        $this->assertTrue(strpos($v['etiqueta'], 'Mañana') === 0, 'El lunes es "Mañana": ' . $v['etiqueta']);
    }

    public function testSabadoTardeSaltaAlLunes()
    {
        $v = FlexService::ventana(new DateTimeImmutable('2026-12-26 18:30'), 90); // sábado
        $this->assertTrue(strpos($v['etiqueta'], 'Lunes') === 0, $v['etiqueta']);
    }

    public function testAntesDeAbrirEsperaLaApertura()
    {
        $v = FlexService::ventana(new DateTimeImmutable('2026-12-30 07:00'), 60);
        $this->assertTrue($v['hoy']);
        $this->assertSame('10:00', $v['desde']);
    }
}
