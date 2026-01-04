<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RootAccount;

/**
 * RootAccountController
 * CRUD operations for root identity accounts
 * Preserves original React CRUD logic
 */
class RootAccountController extends Controller
{
    /**
     * Display list of root accounts with optional type filter
     */
    public function index(Request $request)
    {
        $type = $request->get('type', 'all');
        
        $query = RootAccount::with('linkedAccounts');
        
        if ($type !== 'all') {
            $query->where('type', $type);
        }
        
        $accounts = $query->get();
        $linkedAccounts = \App\Models\LinkedAccount::all();
        
        // Count by type (preserves original logic)
        $counts = RootAccount::selectRaw('type, count(*) as count')
            ->groupBy('type')
            ->pluck('count', 'type')
            ->toArray();
        
        return view('accounts.index', compact('accounts', 'linkedAccounts', 'type', 'counts'));
    }
    
    /**
     * Display single root account with linked accounts and todos
     */
    public function show($id, Request $request)
    {
        $account = RootAccount::with(['linkedAccounts', 'todos'])->findOrFail($id);
        
        $activeTab = $request->get('tab', 'linked');
        
        return view('accounts.show', compact('account', 'activeTab'));
    }
    
    /**
     * Store new root account
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:gmail,phone,apple,other',
            'identifier' => 'required|string|max:255',
            'purposes' => 'nullable|array',
            'status' => 'required|in:active,restricted,banned,inactive',
            'notes' => 'nullable|string',
            'intelligence' => 'nullable|string',
        ]);
        
        $validated['purposes'] = $validated['purposes'] ?? [];
        
        RootAccount::create($validated);
        
        $redirectType = $request->get('redirect_type', 'all');
        return redirect()->route('accounts.index', ['type' => $redirectType])->with('success', 'Root identity registered successfully!');
    }
    
    /**
     * Update existing root account
     */
    public function update(Request $request, $id)
    {
        $account = RootAccount::findOrFail($id);
        
        $validated = $request->validate([
            'type' => 'sometimes|in:gmail,phone,apple,other',
            'identifier' => 'sometimes|string|max:255',
            'purposes' => 'nullable|array',
            'status' => 'sometimes|in:active,restricted,banned,inactive',
            'notes' => 'nullable|string',
            'intelligence' => 'nullable|string',
        ]);
        
        $account->update($validated);
        
        // Return based on request type
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'account' => $account]);
        }
        
        $redirectType = $request->get('redirect_type');
        if ($redirectType) {
            return redirect()->route('accounts.index', ['type' => $redirectType])->with('success', 'Account updated successfully!');
        }
        
        return redirect()->back()->with('success', 'Account updated successfully!');
    }
    
    /**
     * Delete root account (cascade deletes linked accounts and todos)
     */
    public function destroy($id, Request $request)
    {
        $account = RootAccount::findOrFail($id);
        
        // Cascade delete is handled by database foreign key constraints
        $account->delete();
        
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true]);
        }
        
        $redirectType = $request->get('redirect_type', 'all');
        return redirect()->route('accounts.index', ['type' => $redirectType])->with('success', 'Account deleted successfully!');
    }
}
