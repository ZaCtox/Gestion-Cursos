<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class ClientController extends Controller
{
    public function questionnaires()
    {
        return view('client/questionnaires');
    }
}
