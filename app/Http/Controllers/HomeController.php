<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function indexVariation($variation)
    {
        $validVariations = ['one-page', '2', '2-one-page', '3', '3-one-page', '4', '4-one-page', 'dark', 'boxed', 'rtl'];
        if (!in_array($variation, $validVariations)) {
            abort(404);
        }
        
        $view = "index-{$variation}";
        return view($view);
    }

    public function demoLanding()
    {
        return view('demo-landing');
    }
}