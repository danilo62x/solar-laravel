<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Public marketing site (mirrors solar/react src/pages/public): home, simulator,
 * how-it-works, about, contact.
 */
class SiteController extends Controller
{
    public function home(): View
    {
        return view('pages.home', ['pageTitle' => null]);
    }

    public function simulator(): View
    {
        return view('pages.simulator', ['pageTitle' => 'Simulador']);
    }

    public function howItWorks(): View
    {
        return view('pages.how-it-works', ['pageTitle' => 'Como funciona']);
    }

    public function about(): View
    {
        return view('pages.about', ['pageTitle' => 'Sobre']);
    }

    public function contact(): View
    {
        return view('pages.contact', ['pageTitle' => 'Contato']);
    }
}
