<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function index()
    {
        return view('pages.contact');
    }

   public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:100',
        'email' => 'required|email|max:100',
        'phone' => 'nullable|string|max:20',
        'subject' => 'nullable|string|max:200',
        'message' => 'required|string|max:1000',
    ]);

        try {
            ContactMessage::create($validated);

            Log::info('Contact message received', ['email' => $validated['email']]);

            // Queue email notification if needed
            // SendContactNotification::dispatch($request->all());

            return redirect()->route('contact')
                ->with('success', 'Thank you for your message! We will get back to you within 24 hours.');
        } catch (\Exception $e) {
            Log::error('Contact message failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to send message. Please try again.');
        }
    }
}
