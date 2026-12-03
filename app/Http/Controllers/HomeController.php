<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(VehicleCatalogController $vehicleCatalog)
    {
        $road = $vehicleCatalog->catalogData('road');
        $rail = $vehicleCatalog->catalogData('rail');
        $air = $vehicleCatalog->catalogData('air');

        return view('index', [
            'featuredVehicles' => $road['ok'] ? ($road['featured'] ?? []) : [],
            'featuredRail' => $rail['ok'] ? ($rail['featured'] ?? []) : [],
            'featuredAir' => $air['ok'] ? ($air['featured'] ?? []) : [],
            'roadMode' => $road['road_mode'] ?? ['id' => 0, 'name' => 'Road Transport'],
            'railMode' => $rail['rail_mode'] ?? ['id' => 0, 'name' => 'Rail Transport'],
            'airMode' => $air['air_mode'] ?? ['id' => 0, 'name' => 'Air Transport'],
        ]);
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