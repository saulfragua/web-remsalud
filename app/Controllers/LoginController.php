<?php

namespace App\Controllers;

use App\Core\Controller;

class LoginController extends Controller
{
    public function index()
    {
        require_once APP . "/Views/login/index.php";
    }
}