<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Authenticated solar integrator area — dashboard + settings. The commercial /
 * operations pages (leads, proposals, projects, monitoring, clients) live in
 * AppSolarController. (mirrors solar/react src/pages/app)
 */
class AppController extends Controller
{
    public function dashboard(): View
    {
        return view('pages.app.dashboard', ['pageTitle' => 'Painel']);
    }

    public function settings(): View
    {
        return view('pages.app.settings', ['pageTitle' => 'Configurações']);
    }
}
