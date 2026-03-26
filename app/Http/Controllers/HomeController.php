<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Hiển thị trang chủ cho user
     */
    public function index()
    {
        return view('home.index');
    }
}
