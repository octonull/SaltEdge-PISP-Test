<?php

namespace App\Http\Controllers;

use App\Services\SaltEdgeService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProviderController extends Controller
{
    public function __construct(
        protected SaltEdgeService $saltEdge
    ) {}

    public function index(Request $request): View
    {
        $filters = [];

        if ($request->filled('country_code')) {
            $filters['country_code'] = $request->input('country_code');
        }

        $filters['payment_initiation'] = true;

        $response = $this->saltEdge->listProviders($filters);
        $providers = $response['data'] ?? [];

        return view('providers.index', compact('providers'));
    }
}
