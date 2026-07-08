<?php

namespace App\Http\Controllers\Frontend\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ModuleChat;
use App\Models\Module;

class ModuleChatController extends Controller
{
    // Show chat messages for a module
    public function index($moduleId)
    {
        $module = Module::with('course')->findOrFail($moduleId);
        $messages = ModuleChat::with('user')
                        ->where('module_id', $moduleId)
                        ->latest()
                        ->get();

        return view('frontend.user.modules.chat', compact('module', 'messages'));
    }

    // Send a new message
    public function store(Request $request, $moduleId)
    {
        $request->validate([
            'message' => 'required|string',
        ]);

        ModuleChat::create([
            'module_id' => $moduleId,
            'user_id' => auth()->id(),
            'message' => $request->message,
        ]);

        return redirect()->back();
    }
}
