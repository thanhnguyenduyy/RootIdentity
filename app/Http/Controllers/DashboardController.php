<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RootAccount;
use App\Models\LinkedAccount;
use App\Models\Todo;

/**
 * DashboardController
 * Handles dashboard stats, export/import functionality
 * Preserves original React dashboard logic
 */
class DashboardController extends Controller
{
    /**
     * Display dashboard with stats
     * Logic preserved from React: overdue todos, restricted count, platform distribution
     */
    public function index()
    {
        $rootAccounts = RootAccount::with(['linkedAccounts', 'todos'])->get();
        $linkedAccounts = LinkedAccount::all();
        $todos = Todo::all();
        
        // Calculate overdue todos (preserves original logic)
        $today = today();
        $overdueTodos = $todos->filter(function ($todo) use ($today) {
            if ($todo->status === 'completed' || !$todo->deadline) {
                return false;
            }
            return $todo->deadline->lt($today);
        })->sortBy('deadline');
        
        $latestOverdue = $overdueTodos->first();
        
        // Count restricted/banned accounts (preserves original logic)
        $restrictedCount = $rootAccounts->filter(function ($a) {
            return in_array($a->status, ['restricted', 'banned']);
        })->count() + $linkedAccounts->filter(function ($a) {
            return in_array($a->status, ['restricted', 'banned']);
        })->count();
        
        // Platform distribution (preserves original logic)
        $platformData = [];
        foreach ($linkedAccounts as $linked) {
            if (!isset($platformData[$linked->platform])) {
                $platformData[$linked->platform] = [
                    'count' => 0,
                    'rootIdentifiers' => []
                ];
            }
            $platformData[$linked->platform]['count']++;
            $root = $rootAccounts->firstWhere('id', $linked->root_id);
            if ($root && !in_array($root->identifier, $platformData[$linked->platform]['rootIdentifiers'])) {
                $platformData[$linked->platform]['rootIdentifiers'][] = $root->identifier;
            }
        }
        
        // Sort platforms by count (preserves original logic)
        uasort($platformData, function ($a, $b) {
            return $b['count'] - $a['count'];
        });
        
        // Get restricted/banned accounts for sidebar
        $restrictedAccounts = $rootAccounts->filter(function ($a) {
            return in_array($a->status, ['restricted', 'banned']);
        });
        $restrictedLinked = $linkedAccounts->filter(function ($a) {
            return in_array($a->status, ['restricted', 'banned']);
        });
        
        return view('dashboard.index', compact(
            'rootAccounts',
            'linkedAccounts',
            'todos',
            'overdueTodos',
            'latestOverdue',
            'restrictedCount',
            'platformData',
            'restrictedAccounts',
            'restrictedLinked'
        ));
    }
    
    /**
     * Export all data as JSON
     */
    public function export()
    {
        $data = [
            'rootAccounts' => RootAccount::all(),
            'linkedAccounts' => LinkedAccount::all(),
            'todos' => Todo::all(),
        ];
        
        $filename = 'root-accounts-backup-' . date('Y-m-d') . '.json';
        
        return response()->json($data)
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
    
    /**
     * Import data from JSON
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:json'
        ]);
        
        $content = file_get_contents($request->file('file')->getRealPath());
        $data = json_decode($content, true);
        
        if (!$data || !isset($data['rootAccounts'])) {
            return back()->with('error', 'Invalid data format');
        }
        
        // Clear existing data
        Todo::truncate();
        LinkedAccount::truncate();
        RootAccount::truncate();
        
        // Import root accounts
        foreach ($data['rootAccounts'] as $root) {
            RootAccount::create([
                'type' => $root['type'],
                'identifier' => $root['identifier'],
                'purposes' => $root['purposes'] ?? [],
                'status' => $root['status'],
                'notes' => $root['notes'] ?? '',
                'intelligence' => $root['intelligence'] ?? '',
            ]);
        }
        
        // Import linked accounts
        if (isset($data['linkedAccounts'])) {
            foreach ($data['linkedAccounts'] as $linked) {
                LinkedAccount::create([
                    'root_id' => $linked['root_id'],
                    'platform' => $linked['platform'],
                    'username' => $linked['username'],
                    'status' => $linked['status'],
                    'notes' => $linked['notes'] ?? '',
                ]);
            }
        }
        
        // Import todos
        if (isset($data['todos'])) {
            foreach ($data['todos'] as $todo) {
                Todo::create([
                    'root_id' => $todo['root_id'],
                    'title' => $todo['title'],
                    'deadline' => $todo['deadline'] ?? null,
                    'status' => $todo['status'],
                ]);
            }
        }
        
        return back()->with('success', 'Data imported successfully!');
    }
}
