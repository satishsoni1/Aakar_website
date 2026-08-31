<?php

namespace App\Http\Controllers;

use App\Mail\ContactEnquiryMail;
use App\Models\ContactEnquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function show()
    {
        return view('pages.contact');
    }

    public function submit(Request $request)
    {
        $data = $request->validate([
            'fname'        => ['required', 'string', 'max:100'],
            'lname'        => ['required', 'string', 'max:100'],
            'email'        => ['required', 'email:rfc', 'max:190'],
            'phone'        => ['nullable', 'string', 'max:40'],
            'company'      => ['nullable', 'string', 'max:150'],
            'project_type' => ['nullable', 'string', 'max:100'],
            'service'      => ['nullable', 'string', 'max:150'],
            'location'     => ['nullable', 'string', 'max:150'],
            'message'      => ['nullable', 'string', 'max:4000'],
            // honeypot: real users never fill this hidden field
            'website'      => ['nullable', 'size:0'],
        ]);

        $enquiry = ContactEnquiry::create([
            'first_name'   => $data['fname'],
            'last_name'    => $data['lname'],
            'email'        => $data['email'],
            'phone'        => $data['phone'] ?? null,
            'company'      => $data['company'] ?? null,
            'project_type' => $data['project_type'] ?? null,
            'service'      => $data['service'] ?? null,
            'location'     => $data['location'] ?? null,
            'message'      => $data['message'] ?? null,
            'ip_address'   => $request->ip(),
            'user_agent'   => substr((string) $request->userAgent(), 0, 255),
        ]);

        // Email the team. A mail failure must never break the visitor's flow —
        // the enquiry is already safely stored in the database.
        try {
            Mail::to(config('mail.contact_to'))->send(new ContactEnquiryMail($enquiry));
            $enquiry->forceFill(['emailed_at' => now()])->save();
        } catch (\Throwable $e) {
            Log::error('Contact enquiry email failed', [
                'enquiry_id' => $enquiry->id,
                'error'      => $e->getMessage(),
            ]);
        }

        return redirect()
            ->route('contact')
            ->with('status', 'Thank you — we\'ll be in touch within one business day.')
            ->withFragment('contact-form');
    }
}
