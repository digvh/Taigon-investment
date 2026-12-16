<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class ContactController extends Controller
{
    public const ALLOWED_SUBJECTS = [
        'General Inquiry',
        'Product Support',
        'Sales',
        'Technical Support',
        'Installation Service',
        'Partnership',
    ];

    public function index()
    {
        return view('pages.contact');
    }

    public function store(Request $request)
    {
        // Reject automated bot submissions that populate the hidden honeypot field
        if ($request->filled('website')) {
            Log::warning('Blocked automated contact spam submission', ['ip' => $request->ip()]);
            return redirect()->route('contact')
                ->with('success', 'Thank you for your message! We will get back to you within 24 hours.');
        }

        $validated = $request->validate([
            'name' => 'required|string|min:2|max:100',
            'email' => 'required|email:rfc|max:100',
            'phone' => ['nullable', 'string', 'max:25', 'regex:/^[0-9+\-\s()]{7,25}$/'],
            'subject' => ['nullable', 'string', Rule::in(self::ALLOWED_SUBJECTS)],
            'message' => 'required|string|min:5|max:1000',
        ]);

        try {
            ContactMessage::create([
                'name' => trim(preg_replace('/[\r\n]+/', ' ', strip_tags($validated['name']))),
                'email' => strtolower(trim(preg_replace('/[\r\n]+/', '', $validated['email']))),
                'phone' => !empty($validated['phone']) ? trim($validated['phone']) : null,
                'subject' => $validated['subject'] ?? 'General Inquiry',
                'message' => trim(strip_tags($validated['message'])),
                'status' => 'new',
            ]);

            Log::info('Contact message received', ['email' => $validated['email']]);

            return redirect()->route('contact')
                ->with('success', 'Thank you for your message! We will get back to you within 24 hours.');
        } catch (\Throwable $e) {
            Log::error('Contact message failed: ' . $e->getMessage());
            error_log('Contact message failed: ' . $e->getMessage());
            return back()->with('error', 'Failed to send message. Please try again.')->withInput();
        }
    }
}
