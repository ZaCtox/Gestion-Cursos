<?php

namespace App\Controllers;

class QuienesSomos extends BaseController
{
    public function index()
    {
        return view('quienes_somos', ['title' => 'Quienes Somos']);
    }
}
