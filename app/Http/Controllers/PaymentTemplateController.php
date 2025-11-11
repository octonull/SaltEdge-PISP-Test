<?php

namespace App\Http\Controllers;

use App\Services\SaltEdgeService;
use Illuminate\View\View;

class PaymentTemplateController extends Controller
{
    public function __construct(
        protected SaltEdgeService $saltEdge
    ) {}

    public function index(): View
    {
        $response = $this->saltEdge->listPaymentTemplates();
        $templates = $response['data'] ?? [];

        return view('payment-templates.index', compact('templates'));
    }
}
