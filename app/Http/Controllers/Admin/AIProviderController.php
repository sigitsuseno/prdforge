<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AIProvider;
use App\Models\UsageLog;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AIProviderController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Providers', [
            'providers' => AIProvider::all(),
            'stats' => [
                'total_tokens_in' => UsageLog::sum('tokens_in'),
                'total_tokens_out' => UsageLog::sum('tokens_out'),
                'total_cost' => UsageLog::sum('cost'),
            ]
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'driver' => 'required|string|in:openai,anthropic,mock',
            'api_key' => 'nullable|string',
            'default_model' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        if ($validated['is_active']) {
            AIProvider::where('is_active', true)->update(['is_active' => false]);
        }

        AIProvider::create($validated);

        return redirect()->back();
    }

    public function update(Request $request, AIProvider $provider)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'api_key' => 'nullable|string',
            'default_model' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        if ($validated['is_active']) {
            AIProvider::where('is_active', true)
                ->where('id', '!=', $provider->id)
                ->update(['is_active' => false]);
        }

        $provider->update($validated);

        return redirect()->back();
    }

    public function destroy(AIProvider $provider)
    {
        $provider->delete();
        return redirect()->back();
    }
}
