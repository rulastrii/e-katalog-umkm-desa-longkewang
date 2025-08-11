<?php

namespace App\Http\Controllers;

use App\Models\LogAdmin;

class LogAdminController extends Controller
{
    public function index()
    {
        $log = LogAdmin::with('admin')->latest()->get();
        return view('admin.log.index', compact('log'));
    }
}
