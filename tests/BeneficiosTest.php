<?php

/** Combo Resorte y Envío Flex gratis. */
class BeneficiosTest extends TestCase
{
    private function linea($precio, $categoria, $cantidad = 1)
    {
        return ['product' => ['final_price' => $precio, 'category_id' => $categoria], 'quantity' => $cantidad];
    }

    public function testDosEstantesNoDescuentan()
    {
        $r = BeneficiosService::calcular([$this->linea(100, 1), $this->linea(100, 2)], 15);
        $this->assertSame(0, $r['porcentaje']);
        $this->assertSame(215.0, $r['total']);
    }

    public function testTresEstantesDescuentanCincoPorCiento()
    {
        $r = BeneficiosService::calcular([$this->linea(100, 1), $this->linea(100, 2), $this->linea(100, 3)], 15);
        $this->assertSame(5, $r['porcentaje']);
        $this->assertSame(15.0, $r['descuento']);
        $this->assertSame(300.0, $r['total']);
    }

    public function testCuatroEstantesDescuentanDiezPorCiento()
    {
        $r = BeneficiosService::calcular([$this->linea(50, 1), $this->linea(50, 2), $this->linea(50, 3), $this->linea(50, 4)], 10);
        $this->assertSame(20.0, $r['descuento']);
        $this->assertSame(190.0, $r['total']);
    }

    public function testEnvioGratisDesdeLaMeta()
    {
        $r = BeneficiosService::calcular([$this->linea(250, 1, 2)], 20);
        $this->assertTrue($r['envio_gratis']);
        $this->assertSame(500.0, $r['total']);
    }

    public function testLaMetaSeMideConElDescuentoAplicado()
    {
        $r = BeneficiosService::calcular([$this->linea(200, 1), $this->linea(200, 2), $this->linea(110, 3)], 20);
        $this->assertFalse($r['envio_gratis']);
        $this->assertSame(15.5, $r['falta_envio']);
        $this->assertSame(504.5, $r['total']);
    }

    public function testCarritoVacio()
    {
        $r = BeneficiosService::calcular([], 20);
        $this->assertFalse($r['envio_gratis']);
        $this->assertSame(0.0, $r['descuento']);
    }
}
