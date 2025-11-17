<?php

namespace App\Http\Controllers;

use App\Services\SaltEdgeService;
use Illuminate\Http\JsonResponse;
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

    /**
     * Get a specific payment template with field definitions
     */
    public function show(string $identifier): JsonResponse
    {
        try {
            $response = $this->saltEdge->getPaymentTemplate($identifier);
            $template = $response['data'] ?? null;

            if (! $template) {
                return response()->json([
                    'error' => 'Template not found',
                ], 404);
            }

            return response()->json($template);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Failed to fetch template: '.$e->getMessage(),
            ], 500);
        }
    }
}
