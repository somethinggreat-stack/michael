<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'first_name'       => ['required', 'string', 'max:100'],
            'last_name'        => ['nullable', 'string', 'max:100'],
            'email'            => ['required', 'email', 'max:150'],
            'phone'            => ['nullable', 'string', 'max:40'],
            'service_interest' => ['nullable', 'string', 'max:150'],
            'message'          => ['required', 'string', 'max:5000'],
        ]);

        $contact = Contact::create(array_merge($validated, [
            'source_page' => '/contact',
            'status'      => 'new',
            'ip_address'  => $request->ip(),
            'user_agent'  => Str::limit((string) $request->userAgent(), 500, ''),
        ]));

        if ($request->expectsJson()) {
            return response()->json([
                'ok'      => true,
                'id'      => $contact->id,
                'message' => 'Thanks — your message has been received.',
            ]);
        }

        return back()->with('success', 'Thanks — your message has been received.');
    }
}
