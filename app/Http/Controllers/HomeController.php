<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller{
    /**
     * Create a new controller instance.
     *
     * @return void
     */

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */


    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('verified', ['only' => ['edit']]);
    }

    
    public function home(): View{
        return view('home.home');
    }

    public function edit(): View{
        return view('home.edit');
    }
}
