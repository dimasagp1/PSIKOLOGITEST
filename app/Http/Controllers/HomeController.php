<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
{
    $user = Auth::user();
    
    if ($user->isAdmin() || $user->isHR()) {
        return redirect()->route('admin.dashboard');
    }
    
    $assignments = $user->testAssignments()
        ->where('status', '!=', 'cancelled')
        ->orderByRaw('urutan is null, urutan asc')
        ->get();

    return view('home', compact('assignments'));
}
}