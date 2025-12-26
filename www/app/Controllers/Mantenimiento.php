<?php

namespace App\Controllers;

class Mantenimiento extends BaseController
{
    public function index()
    {
        return view('mantenimiento', ['title' => 'Mantenimiento']);
    }
}
