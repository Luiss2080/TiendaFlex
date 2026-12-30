<?php

/** Permisos por rol del panel. */
class AuthPermisosTest extends TestCase
{
    public function testAdminPuedeTodo()
    {
        $this->assertTrue(Auth::puede('usuarios', 'admin'));
        $this->assertTrue(Auth::puede('pedidos', 'admin'));
    }

    public function testVentasNoGestionaCatalogoNiUsuarios()
    {
        $this->assertTrue(Auth::puede('pedidos', 'ventas'));
        $this->assertFalse(Auth::puede('productos', 'ventas'));
        $this->assertFalse(Auth::puede('usuarios', 'ventas'));
    }

    public function testAlmacenSoloCatalogo()
    {
        $this->assertTrue(Auth::puede('productos', 'almacen'));
        $this->assertFalse(Auth::puede('pedidos', 'almacen'));
    }

    public function testClienteNoEntraAlPanel()
    {
        $this->assertFalse(Auth::puede('pedidos', 'cliente'));
    }

    public function testAccesoRapidoSoloEnLocal()
    {
        $antes = $_ENV['APP_ENV'] ?? null;
        $_ENV['ACCESO_ADMIN_EMAIL'] = 'a@x.example';
        $_ENV['ACCESO_ADMIN_CLAVE'] = 'clave-de-prueba';
        $_ENV['APP_ENV'] = 'production';
        $this->assertSame([], Auth::accesoRapido());
        $_ENV['APP_ENV'] = 'local';
        $this->assertSame(1, count(Auth::accesoRapido()));
        unset($_ENV['ACCESO_ADMIN_EMAIL'], $_ENV['ACCESO_ADMIN_CLAVE']);
        $_ENV['APP_ENV'] = $antes;
    }
}
