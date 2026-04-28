<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('orders as o')
            ->join('products as p', 'o.product_id', '=', 'p.id')
            ->select(
                'p.id',
                'p.name',
                'p.reference',
                DB::raw('SUM(o.quantity) as total_quantity'),
                DB::raw('SUM(o.total) as total_sales')
            )
            ->groupBy('p.id', 'p.name', 'p.reference');

        // Filtro por producto
        if ($request->filled('product_id')) {
            $query->where('p.id', $request->product_id);
        }

        // Filtro por cantidad mínima
        if ($request->filled('min_quantity')) {
            $query->havingRaw('SUM(o.quantity) >= ?', [$request->min_quantity]);
        }

        // Filtro por total mínimo
        if ($request->filled('min_total')) {
            $query->havingRaw('SUM(o.total) >= ?', [$request->min_total]);
        }

        // Filtro por rango de fechas
        if ($request->filled('fecha_inicio')) {
            $query->where('o.created_at', '>=', $request->fecha_inicio);
        }
        if ($request->filled('fecha_fin')) {
            $query->where('o.created_at', '<=', $request->fecha_fin . ' 23:59:59');
        }

        $reporte = $query->get();
        $productos = DB::table('products')->select('id', 'name')->get();

        return view('reporte', compact('reporte', 'productos'));
    }
}