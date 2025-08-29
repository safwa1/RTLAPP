<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Show Sahm Holding Company main page
     */
    public function sahm()
    {
        return view('sahm.index');
    }

    /**
     * Show Shahm Financial Solutions page
     */
    public function shahm()
    {
        return view('shahm.index');
    }
}
