<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $name = $user->name;
        $tasks = $user->tasks;
        $count = $tasks->count();
        return view('dashboard', compact('name','tasks','count'));
    }
}