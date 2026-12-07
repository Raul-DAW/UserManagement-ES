<?php

namespace App\Http\Controllers;

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\AdvancedMiddleware;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(){
        return view('admin.index');
    }

      public function __construct()
    {
       // $this->middleware('auth');
        //$this->middleware('verified', ['only' => ['edit', 'update']]);
        //$this->middleware('auth', ['except' => ['home']]);
       $this->middleware(AdvancedMiddleware::class);
    }
}
