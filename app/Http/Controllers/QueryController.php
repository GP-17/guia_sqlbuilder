<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Order;

class QueryController extends Controller
{
    // PUNTO 2
    public function ej2_qb(){
        $orders = DB::table('orders')->where('user_id', 2)->get();
        return response()->json($orders);
    }

    public function ej2_eloquent(){
        $orders = Order::where('user_id', 2)->get();
        return response()->json($orders);
    }

    // PUNTO 3
    public function ej3_qb(){
        $results = DB::table('orders')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->select('orders.*', 'users.name', 'users.email')
            ->get();

        return response()->json($results);
    }

    // PUNTO 4
    public function ej4_qb(){
        $orders = DB::table('orders')
            ->whereBetween('total', [100, 250])
            ->get();

        return response()->json($orders);
    }

    // PUNTO 5
    public function ej5_qb(){
        $users = DB::table('users')
            ->where('name', 'like', 'R%')
            ->get();

        if ($users->isEmpty()) {
            return response()->json(['error' => 'No se encontraron usuarios con nombre que empiece con R.'], 404);
        } else {
            return response()->json($users);
        }
    }

    // PUNTO 6
    public function ej6_qb(){
        $orderCount = DB::table('orders')
            ->where('user_id', 5)
            ->count();

        $totalSum = DB::table('orders')
            ->where('user_id', 5)
            ->sum('total');

        return response()->json([
            'userId' => 5,
            'NumeroOrdenes' => $orderCount,
            'TotalSum' => $totalSum,
        ]);
    }

    // PUNTO 7
    public function ej7_qb(){
        $orders = DB::table('orders')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->select('orders.product', 'orders.total', 'orders.quantity', 'users.name', 'users.email')
            ->orderBy('orders.total', 'desc')
            ->get();

        return response()->json($orders);
    }

    // PUNTO 8
    public function ej8_qb(){
        $total = DB::table('orders')->sum('total');
        return response()->json([
            'mensaje' => 'Suma total de todos los pedidos',
            'total_general' => $total
        ]);
    }

    public function ej8_eloquent(){
        $total = Order::sum('total');
        return response()->json([
            'mensaje' => 'Suma total de todos los pedidos (Eloquent)',
            'total_general' => $total
        ]);
    }

    // PUNTO 9
    public function ej9_qb(){
        $pedido = DB::table('orders')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->select('orders.*', 'users.name as usuario_nombre', 'users.email as usuario_email')
            ->orderBy('orders.total', 'asc')
            ->first();

        return response()->json($pedido);
    }

    public function ej9_eloquent(){
        $pedido = Order::with('user')
            ->orderBy('total', 'asc')
            ->first();

        return response()->json([
            'pedido' => $pedido,
            'usuario' => $pedido ? $pedido->user : null
        ]);
    }

    // PUNTO 10
    public function ej10_qb(){
        $result = DB::table('orders')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->select(
                'users.name as usuario',
                DB::raw('GROUP_CONCAT(orders.product) as productos'),
                DB::raw('SUM(orders.quantity) as cantidad_total'),
                DB::raw('SUM(orders.total) as total_general')
            )
            ->groupBy('users.id')
            ->get();

        return response()->json($result);
    }

    public function ej10_eloquent(){
        $usuarios = User::with('orders')->get()->map(function($user){
            return [
                'usuario' => $user->name,
                'productos' => $user->orders->pluck('product')->implode(', '),
                'cantidad_total' => $user->orders->sum('quantity'),
                'total_general' => $user->orders->sum('total')
            ];
        });

        return response()->json($usuarios);
    }
}
