<?php

namespace App\Http\Controllers;

use App\Models\Credito; // IMPORTANTE: Importar el modelo aquí arriba
use Illuminate\Http\Request;

class CreditoController extends Controller
{
    public function index()
    {
        // Traemos todos los créditos almacenados en la base de datos
        $creditosGuardados = Credito::all();

        $contadores = ['1' => 0, '2' => 0, '3' => 0, '4' => 0];
        $totalIntereses = 0;
        $totalCreditos = 0;
        $resultados = [];

        foreach ($creditosGuardados as $c) {
            $totalCreditos++;
            $contadores[$c->tipo]++;

            // Cálculo financiero: 8% mes anticipado sobre el valor del crédito
            $interes = $c->valor * 0.08;
            $valorTotal = $c->valor + $interes;
            $valorCuota = $valorTotal / $c->plazo;
            $totalIntereses += $interes;

            $resultados[] = [
                'cedula' => $c->cedula,
                'nombre' => $c->nombre,
                'tipo' => $this->obtenerNombreProducto($c->tipo),
                'plazo' => $c->plazo,
                'cuota' => $valorCuota,
                'valor_credito' => $c->valor,
                'total_pagar' => $valorTotal
            ];
        }

        return view('creditos.index', compact('resultados', 'contadores', 'totalIntereses', 'totalCreditos'));
    }

    public function procesar(Request $request)
    {
        // 1. Guardar el nuevo cliente en la base de datos
        Credito::create([
            'cedula' => $request->cedula,
            'nombre' => $request->nombre,
            'tipo'   => $request->tipo,
            'valor'  => $request->valor,
            'plazo'  => $request->plazo,
        ]);

        // 2. Redirigir a la página principal para que vuelva a cargar la lista con el nuevo registro
        return redirect('/creditos');
    }

    // Función auxiliar para mostrar el nombre del producto en la tabla
    private function obtenerNombreProducto($tipo)
    {
        $productos = [1 => 'Vivienda', 2 => 'Estudios', 3 => 'Vehículo', 4 => 'Viaje'];
        return $productos[$tipo] ?? 'Desconocido';
    }
}