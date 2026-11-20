<?php
declare(strict_types=1);

/** Controlador de «Mejores clientes». */
class ClienteController
{
    public function __construct(private Pedido $pedido, private Usuario $usuarios)
    {
    }

    public function mejores(): void
    {
        $errores = [];
        $ranking = [];
        try {
            $ranking = $this->pedido->mejoresClientes();
            foreach ($ranking as &$cliente) {
                $datos = $this->usuarios->buscar($cliente['usuario']);
                $cliente['nombre'] = $datos['nombre'] ?? '';
            }
            unset($cliente);
        } catch (Throwable $ex) {
            $errores[] = $ex->getMessage();
        }
        Vista::render('clientes', ['titulo' => 'Mejores clientes', 'ranking' => $ranking, 'errores' => $errores]);
    }
}