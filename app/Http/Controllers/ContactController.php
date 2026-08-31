<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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
            'email'        => ['required', 'email', 'max:190'],
            'phone'        => ['nullable', 'string', 'max:40'],
            'company'      => ['nullable', 'string', 'max:150'],
            'project_type' => ['nullable', 'string', 'max:100'],
            'service'      => ['nullable', 'string', 'max:150'],
            'location'     => ['nullable', 'string', 'max:150'],
            'message'      => ['nullable', 'string', 'max:4000'],
        ]);

        // TODO: wire up Mail::to(config('mail.contact_to'))->send(new ContactEnquiry($data));
        // For now the enquiry is logged so nothing is lost before mail is configured.
        logger()->info('Contact enquiry', $data);

        return redirect()
            ->route('contact')
            ->with('status', 'Thank you — we\'ll be in touch within one business day.')
            ->withFragment('contact-form');
    }
}
