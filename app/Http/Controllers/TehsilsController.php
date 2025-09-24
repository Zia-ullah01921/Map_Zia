<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TehsilsController extends Controller
{
    
    public function show($district)
    {
        // Yahan tum apna data load kar sakte ho (e.g. JSON file ya DB)
        // Filhal example ke liye ek view return karte hain

        return view('tehsils', [
            'district' => $district
        ]);
    }
}
