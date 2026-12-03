<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $tasks = $request->user()
            ? $request->user()->tasks()->latest()->get()
            : collect();

        return view('dashboard', [
            'tasks' => $tasks,
        ]);
    }
}