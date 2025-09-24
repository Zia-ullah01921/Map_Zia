<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Tehsils_2Controller extends Controller
{
     public function show2($district)
    {
        // Yahan tum apna data load kar sakte ho (e.g. JSON file ya DB)
        // Filhal example ke liye ek view return karte hain

        return view('tehsils_2', [
            'district' => $district
        ]);
    }
}
