<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Venda;

class VendaController extends Controller
{
    public function index()
    {
        $vendas = Venda::with(['user', 'itens'])->latest()->paginate(10);

        return view('admin.vendas.index', compact('vendas'));
    }
}
