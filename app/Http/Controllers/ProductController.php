<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index (){
        $products= Product::get(); // Obtener todos los datos de la tabla productos
        return view('contacto', compact('products'));
    }
}
