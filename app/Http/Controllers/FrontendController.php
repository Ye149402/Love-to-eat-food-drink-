<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;

class FrontendController extends Controller
{
    public function index()
    {
        $items = Item::all();
        return view('frontend.ui.homepage', compact('items'));
    }

     public function detail($id)
    {
        $item= item::find($id);
        return view('frontend.ui.detailpage', compact('item'));
    }
     public function cart()
    {
        
        return view('frontend.ui.cartpage');
    }
    public function menu()
    {
        // eager load to reduce queries
        $categories = Category::with('items')->get();

        return view('frontend.menu', compact('categories'));
    }
    }