<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LinkedAccount;
use App\Models\RootAccount;

/**
 * LinkedAccountController
 * CRUD operations for platform linked accounts
 * Preserves original React CRUD logic
 */
class LinkedAccountController extends Controller
{
    /**
     * Store new linked platform account
     */
    public function store(Request $request, $accountId)
    {
        $root = RootAccount::findOrFail($accountId);
        
        $validated = $request->validate([
            'platform' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'status' => 'required|in:active,restricted,banned,inactive',
            'notes' => 'nullable|string',
        ]);
        
        $validated['root_id'] = $root->id;
        
        LinkedAccount::create($validated);
        
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true]);
        }
        
        return redirect()->route('accounts.show', $accountId)->with('success', 'Platform linked successfully!');
    }
    
    /**
     * Update existing linked account
     */
    public function update(Request $request, $id)
    {
        $linked = LinkedAccount::findOrFail($id);
        
        $validated = $request->validate([
            'platform' => 'sometimes|string|max:255',
            'username' => 'sometimes|string|max:255',
            'status' => 'sometimes|in:active,restricted,banned,inactive',
            'notes' => 'nullable|string',
        ]);
        
        $linked->update($validated);
        
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'linked' => $linked]);
        }
        
        return redirect()->back()->with('success', 'Link updated successfully!');
    }
    
    /**
     * Delete linked account
     */
    public function destroy($id)
    {
        $linked = LinkedAccount::findOrFail($id);
        $rootId = $linked->root_id;
        
        $linked->delete();
        
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true]);
        }
        
        return redirect()->route('accounts.show', $rootId)->with('success', 'Link removed successfully!');
    }
}
