<?php

namespace App\Http\Controllers;

class QrScanController extends Controller
{
    public function __construct() { $this->middleware('auth'); }

    public function index()
    {
        return view('logistica.bl.scan');
    }
}
