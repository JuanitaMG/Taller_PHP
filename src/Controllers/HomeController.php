<?php

namespace App\Controllers;

class HomeController
{
    public function index()
    {
        require dirname(__DIR__) . '/views/home.php';
    }
}