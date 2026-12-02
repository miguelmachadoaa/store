<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use Illuminate\Http\Request;

class AbandonedCartController extends Controller
{
    public function index(Request $request)
    {
        // Base: solo carritos con items, excluye convertidos (ya compraron)
        $base = Cart::has('items')
            ->whereIn('status', ['active', 'abandoned']);

        // ---- Listado paginado ----
        $query = (clone $base)
            ->with(['user', 'items.product'])
            ->orderByDesc('last_activity_at')
            ->orderByDesc('updated_at');

        // Búsqueda por nombre, email (usuario o carrito), teléfono o session_id
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('session_id', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $carts = $query->paginate(15)->withQueryString();

        // ---- Cards analíticas ----
        // total_amount es accessor (no columna), por eso sumamos en PHP.
        // Con pocos carritos es instantáneo; si crece, cambia por withSum(join products).
        $allCarts = (clone $base)->get();

        $cards = [
            'total_abandoned'    => $allCarts->count(),
            'total_value'        => $allCarts->sum(fn ($c) => $c->total_amount),
            'total_with_contact' => $allCarts->filter(fn ($c) =>
                ! empty($c->email) || ! empty($c->phone)
            )->count(),
        ];

        return view('admin.carts.index', compact('carts', 'cards'));
    }

    public function show(Cart $cart)
    {
        $cart->load(['user', 'items.product']);

        return view('admin.carts.show', compact('cart'));
    }
}