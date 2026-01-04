<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;
use App\Models\RootAccount;

/**
 * TodoController
 * CRUD operations for security tasks
 * Preserves original React CRUD logic
 */
class TodoController extends Controller
{
    /**
     * Store new todo
     */
    public function store(Request $request, $accountId)
    {
        $root = RootAccount::findOrFail($accountId);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'deadline' => 'nullable|date',
            'status' => 'sometimes|in:pending,completed,overdue',
        ]);
        
        $validated['root_id'] = $root->id;
        $validated['status'] = $validated['status'] ?? 'pending';
        
        Todo::create($validated);
        
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true]);
        }
        
        return redirect()->route('accounts.show', ['account' => $accountId, 'tab' => 'todos'])
            ->with('success', 'Task added successfully!');
    }
    
    /**
     * Update existing todo (includes toggle complete)
     */
    public function update(Request $request, $id)
    {
        $todo = Todo::findOrFail($id);
        
        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'deadline' => 'nullable|date',
            'status' => 'sometimes|in:pending,completed,overdue',
        ]);
        
        $todo->update($validated);
        
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'todo' => $todo]);
        }
        
        return redirect()->back()->with('success', 'Task updated successfully!');
    }
    
    /**
     * Toggle todo completion status (preserves original React logic)
     */
    public function toggle($id)
    {
        $todo = Todo::findOrFail($id);
        
        $todo->status = $todo->status === 'completed' ? 'pending' : 'completed';
        $todo->save();
        
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true, 'todo' => $todo]);
        }
        
        return redirect()->back();
    }
    
    /**
     * Delete todo
     */
    public function destroy($id)
    {
        $todo = Todo::findOrFail($id);
        $rootId = $todo->root_id;
        
        $todo->delete();
        
        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true]);
        }
        
        return redirect()->route('accounts.show', ['account' => $rootId, 'tab' => 'todos'])
            ->with('success', 'Task deleted successfully!');
    }
}
