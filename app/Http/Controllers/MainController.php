<?php

namespace App\Http\Controllers;

class MainController extends Controller
{
    // /main now just sends the user to their own role dashboard.
    public function view()
    {
        return redirect()->route(auth()->user()->dashboardRoute());
    }
}
