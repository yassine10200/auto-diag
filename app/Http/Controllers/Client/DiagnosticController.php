<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Diagnostic;
use App\Services\DiagnosticAgentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * AI diagnostic chat for clients.
 */
class DiagnosticController extends Controller
{
    public function __construct(
        protected DiagnosticAgentService $agent
    ) {}

    public function index(): View
    {
        $diagnostics = Auth::user()->diagnostics()
            ->with('repairEstimation')
            ->latest()
            ->paginate(10);

        return view('client.diagnostics.index', compact('diagnostics'));
    }

    public function create(): View
    {
        $vehicles = Auth::user()->vehicles()->get();

        return view('client.diagnostics.create', compact('vehicles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'vehicle_id' => ['nullable', 'exists:vehicles,id'],
            'title' => ['nullable', 'string', 'max:255'],
        ]);

        if (! empty($validated['vehicle_id'])) {
            $vehicle = Auth::user()->vehicles()->findOrFail($validated['vehicle_id']);
        }

        $diagnostic = Diagnostic::create([
            'user_id' => Auth::id(),
            'vehicle_id' => $validated['vehicle_id'] ?? null,
            'title' => $validated['title'] ?? 'New diagnostic session',
            'status' => 'active',
        ]);

        $this->agent->startSession($diagnostic);

        return redirect()->route('client.diagnostics.chat', $diagnostic);
    }

    public function chat(Diagnostic $diagnostic): View
    {
        $this->authorizeDiagnostic($diagnostic);

        $diagnostic->load(['chatMessages', 'vehicle', 'repairEstimation']);

        return view('client.diagnostics.chat', compact('diagnostic'));
    }

    public function sendMessage(Request $request, Diagnostic $diagnostic): JsonResponse
    {
        $this->authorizeDiagnostic($diagnostic);

        if ($diagnostic->status === 'completed') {
            return response()->json(['error' => 'This diagnostic session is completed.'], 422);
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'min:2', 'max:2000'],
        ]);

        $reply = $this->agent->processUserMessage($diagnostic, $validated['message']);

        $diagnostic->refresh()->load('repairEstimation');

        return response()->json([
            'reply' => [
                'role' => $reply->role,
                'content' => $reply->content,
                'created_at' => $reply->created_at->format('H:i'),
            ],
            'status' => $diagnostic->status,
            'estimation' => $diagnostic->repairEstimation,
        ]);
    }

    public function show(Diagnostic $diagnostic): View
    {
        $this->authorizeDiagnostic($diagnostic);

        $diagnostic->load(['chatMessages', 'vehicle', 'repairEstimation']);

        return view('client.diagnostics.show', compact('diagnostic'));
    }

    protected function authorizeDiagnostic(Diagnostic $diagnostic): void
    {
        if ($diagnostic->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
