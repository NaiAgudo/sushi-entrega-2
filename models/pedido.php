<?php
declare(strict_types=1);

/**
 * Modelo de pedidos. Representa el pedido actual (cantidades por producto),
 * calcula importes y ofertas, y gestiona el histórico en pedidos.csv.
 */
class Pedido extends Modelo
{
    private Menu $menu;
    /** @var array<int,int> cantidad pedida por identificador de producto */
    private array $cantidades = [];

    public function __construct(Menu $menu, string $archivo = PEDIDOS_FILE)
    {
        parent::__construct($archivo);
        $this->menu = $menu;
    }

    // ---------- Histórico (pedidos.csv: usuario,fecha,total) ----------

    /** Lee el histórico de pedidos. */
    public function cargar(): array
    {
        if (!is_file($this->archivo)) {
            return [];
        }
        $gestor = @fopen($this->archivo, 'rb');
        if ($gestor === false) {
            throw new RuntimeException('No se puede abrir el fichero pedidos.csv.');
        }
        $pedidos = [];
        while (($fila = fgetcsv($gestor, 0, ',', '"', '')) !== false) {
            if ($fila === [null] || count($fila) < 3) {
                continue;
            }
            $pedidos[] = ['usuario' => (string)$fila[0], 'fecha' => (string)$fila[1], 'total' => (float)$fila[2]];
        }
        fclose($gestor);
        return $pedidos;
    }

    /** Añade un pedido (usuario, fecha, total) al final de pedidos.csv. */
    public function guardar(array $datos): void
    {
        $gestor = @fopen($this->archivo, 'ab');
        if ($gestor === false) {
            throw new RuntimeException('No se puede escribir en pedidos.csv. Revisa los permisos.');
        }
        flock($gestor, LOCK_EX);
        fputcsv($gestor, [
            $datos['usuario'],
            $datos['fecha'],
            number_format((float)$datos['total'], 2, '.', ''),
        ], ',', '"', '');
        flock($gestor, LOCK_UN);
        fclose($gestor);
    }

    // ---------- Pedido actual ----------

    public function getCantidades(): array
    {
        return $this->cantidades;
    }

    public function setCantidades(array $cantidades): void
    {
        $this->cantidades = $cantidades;
    }

    /**
     * Valida las cantidades enviadas por el formulario (id => texto) y las guarda en el pedido.
     * Sushi: parejas, máximo 24 por sabor. Sashimi: máximo 24. Resto: máximo 99.
     * Devuelve la lista de errores.
     */
    public function validarCantidades(array $entrada): array
    {
        $errores = [];
        $this->cantidades = [];
        foreach ($this->menu->obtenerProductos() as $id => $p) {
            $bruto = $entrada[$id] ?? '';
            $bruto = is_string($bruto) ? trim($bruto) : 'x';
            if ($bruto === '') {
                $bruto = '0';
            }
            if (!ctype_digit($bruto)) {
                $errores[] = "{$p['tipo']} {$p['nombre']}: la cantidad no es válida.";
                continue;
            }
            $cantidad = (int)$bruto;
            $esSushi = in_array($p['tipo'], TIPOS_SUSHI, true);
            $maximo = ($esSushi || $p['tipo'] === 'Sashimi') ? MAX_PIEZAS : MAX_UNIDADES;
            if ($esSushi && $cantidad % 2 !== 0) {
                $errores[] = "{$p['tipo']} {$p['nombre']}: las piezas de sushi solo se piden en parejas.";
            } elseif ($cantidad > $maximo) {
                $errores[] = "{$p['tipo']} {$p['nombre']}: máximo $maximo.";
            } else {
                $this->cantidades[$id] = $cantidad;
            }
        }
        return $errores;
    }

    /** Indica si hay al menos un producto pedido. */
    public function estaVacio(): bool
    {
        return array_sum($this->cantidades) === 0;
    }

    /** Líneas del pedido con su importe y el subtotal (sin ofertas). */
    public function calcularImportes(): array
    {
        $lineas = [];
        $subtotalCent = 0;
        foreach ($this->menu->obtenerProductos() as $id => $p) {
            $cantidad = $this->cantidades[$id] ?? 0;
            if ($cantidad <= 0) {
                continue;
            }
            $importeCent = $cantidad * self::centimos($p['precio']);
            $subtotalCent += $importeCent;
            $lineas[] = [
                'tipo'     => $p['tipo'],
                'nombre'   => $p['nombre'],
                'cantidad' => $cantidad,
                'precio'   => $p['precio'],
                'importe'  => $importeCent / 100,
            ];
        }
        return ['lineas' => $lineas, 'subtotal' => $subtotalCent / 100];
    }

    /**
     * Comprueba las ofertas: bandeja de nigiri (2 piezas de cada sabor) y
     * bandeja de maki (8 piezas de cada sabor), con 25% de descuento por bandeja.
     */
    public function comprobarOfertas(): array
    {
        $ofertas = [];
        $reglas = ['Nigiri' => 2, 'Maki' => 8];
        foreach ($reglas as $tipo => $piezasPorSabor) {
            $productos = $this->menu->obtenerPorTipo($tipo);
            if (!$productos) {
                continue;
            }
            $bandejas = PHP_INT_MAX;
            $precioBandejaCent = 0;
            foreach ($productos as $id => $p) {
                $bandejas = min($bandejas, intdiv($this->cantidades[$id] ?? 0, $piezasPorSabor));
                $precioBandejaCent += $piezasPorSabor * self::centimos($p['precio']);
            }
            if ($bandejas > 0) {
                $descuentoCent = $bandejas * (int)round($precioBandejaCent * 25 / 100);
                $ofertas[] = [
                    'concepto'  => 'Bandeja de ' . strtolower($tipo),
                    'cantidad'  => $bandejas,
                    'descuento' => $descuentoCent / 100,
                ];
            }
        }
        return $ofertas;
    }

    /** Resumen completo: líneas, ofertas, subtotal, descuento y total. */
    public function resumen(): array
    {
        $importes = $this->calcularImportes();
        $ofertas = $this->comprobarOfertas();
        $descuentoCent = 0;
        foreach ($ofertas as $oferta) {
            $descuentoCent += self::centimos($oferta['descuento']);
        }
        $subtotalCent = self::centimos($importes['subtotal']);
        return [
            'lineas'    => $importes['lineas'],
            'ofertas'   => $ofertas,
            'subtotal'  => $subtotalCent / 100,
            'descuento' => $descuentoCent / 100,
            'total'     => ($subtotalCent - $descuentoCent) / 100,
        ];
    }

    /** Clientes con al menos un pedido, ordenados de mayor a menor gasto total. */
    public function mejoresClientes(): array
    {
        $acumulado = [];
        foreach ($this->cargar() as $pedido) {
            $usuario = $pedido['usuario'];
            $acumulado[$usuario] ??= ['usuario' => $usuario, 'pedidos' => 0, 'centimos' => 0];
            $acumulado[$usuario]['pedidos']++;
            $acumulado[$usuario]['centimos'] += self::centimos($pedido['total']);
        }
        $ranking = array_values($acumulado);
        usort($ranking, fn(array $a, array $b): int => [$b['centimos'], $a['usuario']] <=> [$a['centimos'], $b['usuario']]);
        foreach ($ranking as &$cliente) {
            $cliente['total'] = $cliente['centimos'] / 100;
        }
        unset($cliente);
        return $ranking;
    }

    /** Convierte euros a céntimos enteros (evita errores de decimales). */
    private static function centimos(float $euros): int
    {
        return (int)round($euros * 100);
    }
}