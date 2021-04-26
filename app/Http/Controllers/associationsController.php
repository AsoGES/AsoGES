<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class associationsController extends Controller
{
    public function __construct() {
        session_start();
    }
}
