<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Carbon\Carbon;

class ProfileController extends Controller
{
    public function index()
    {
        $menus = Menu::latest()->get();

        return view('profile.index', compact('menus'));
    }
}
