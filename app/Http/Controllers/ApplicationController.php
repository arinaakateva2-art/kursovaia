<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\User;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        Application::create([
            'name' => $request->name,
            'email' => auth()->check() ? auth()->user()->email : null,
            'message' => $request->message,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Заявка отправлена! Мы свяжемся с вами.');
    }

    public function index()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        $applications = Application::latest()->get();
        return view('admin.applications', compact('applications'));
    }

    public function updateStatus(Request $request, Application $application)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'admin_comment' => 'nullable|string|max:1000',
        ]);

        $application->update([
            'status' => $request->status,
            'admin_comment' => $request->admin_comment, 
        ]);

        if ($request->status === 'approved') {
            $user = User::where('email', $application->email)->first(); 
            if ($user) {
                $user->update(['role' => 'author']);
            }
        }

        return redirect()->back()->with('success', 'Заявка успешно обработана!');
    }
}