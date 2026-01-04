<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RootAccount;
use App\Models\LinkedAccount;

/**
 * SearchController
 * Handles global search functionality
 * Preserves original React search logic
 */
class SearchController extends Controller
{
    /**
     * Search root accounts and linked accounts
     * Preserves original logic: searches by identifier, username, platform
     */
    public function search(Request $request)
    {
        $query = $request->get('q', '');
        
        if (empty($query)) {
            return redirect()->route('dashboard');
        }
        
        $queryLower = strtolower($query);
        
        // Search root accounts by identifier (preserves original logic)
        $rootAccounts = RootAccount::with('linkedAccounts')
            ->whereRaw('LOWER(identifier) LIKE ?', ["%{$queryLower}%"])
            ->get();
        
        // Search linked accounts by username or platform (preserves original logic)
        $linkedAccounts = LinkedAccount::with('rootAccount')
            ->where(function ($q) use ($queryLower) {
                $q->whereRaw('LOWER(username) LIKE ?', ["%{$queryLower}%"])
                  ->orWhereRaw('LOWER(platform) LIKE ?', ["%{$queryLower}%"]);
            })
            ->get();
        
        $allLinkedAccounts = LinkedAccount::all();
        
        return view('search.index', compact('query', 'rootAccounts', 'linkedAccounts', 'allLinkedAccounts'));
    }
}
