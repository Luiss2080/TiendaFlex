<?php

/** Ayudantes de vistas: montos Bs sin partirse, escape, iniciales y estado de atención. */
class VistasTest extends TestCase
{
    public function testDineroUsaEspacioDuroYDosDecimales()
    {
        $t = dinero_txt(1234.5);
        $this->assertSame("Bs\u{00A0}1.234,50", $t);
    }

    public function testDineroEnvuelveEnNoWrap()
    {
        $this->assertTrue(strpos(dinero(10), 'whitespace-nowrap') !== false);
    }

    public function testEscapaHtml()
    {
        $this->assertSame('&lt;b&gt;&quot;x&quot;', e('<b>"x"'));
    }

    public function testIniciales()
    {
        $this->assertSame('DR', iniciales('Diego Roca'));
    }

    public function testAtencionLunesALasDiezEstaAbierto()
    {
        $this->assertTrue(atencion_estado(new DateTimeImmutable('2026-12-28 10:00'))['abierto']);
    }

    public function testAtencionDomingoCerrado()
    {
        $r = atencion_estado(new DateTimeImmutable('2026-12-27 10:00'));
        $this->assertFalse($r['abierto']);
        $this->assertTrue(strpos($r['texto'], 'lunes') !== false);
    }

    public function testAtencionDespuesDeLas19Cerrado()
    {
        $this->assertFalse(atencion_estado(new DateTimeImmutable('2026-12-29 19:00'))['abierto']);
    }
}
