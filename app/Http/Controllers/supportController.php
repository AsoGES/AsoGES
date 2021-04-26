<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class supportController extends Controller
{
    public function __construct() {
        session_start();
    }
    public function supportPage() {
        return view("soporte.index");
    }
    public function create() {
        return view("soporte.create");
    }
}
