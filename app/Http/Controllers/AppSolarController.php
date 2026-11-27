<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Authenticated solar pages: Leads (pipeline), Proposals, Projects/installations,
 * plant Monitoring and Clients. (mirrors solar/react src/pages/app)
 */
class AppSolarController extends Controller
{
    public function leads(): View
    {
        return view('pages.app.leads', ['pageTitle' => 'Leads']);
    }

    public function proposals(): View
    {
        return view('pages.app.proposals', ['pageTitle' => 'Propostas']);
    }

    public function projects(): View
    {
        return view('pages.app.projects', ['pageTitle' => 'Projetos']);
    }

    public function monitoring(): View
    {
        return view('pages.app.monitoring', ['pageTitle' => 'Monitoramento']);
    }

    public function clients(): View
    {
        return view('pages.app.clients', ['pageTitle' => 'Clientes']);
    }
}
