<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\View\View;

/**
 * Public landing pages.
 */
class HomeController extends Controller
{
    public function index(): View
    {
        return view('home.index');
    }

    public function about(): View
    {
        return view('home.about');
    }

    public function services(): View
    {
        return view('home.services');
    }
}
