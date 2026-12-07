<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    /** GET /contact : show the form */
    public function show(): View
    {
        $title = 'Contact Us';
        $subjects = ['General question', 'Course help', 'Feedback'];

        return view('contact', compact('title', 'subjects'));
    }

    /** POST /contact : validate and handle the form */
    public function submit(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:50'],
            'email' => ['required', 'email', 'max:100'],
            'subject' => ['required', 'in:General question,Course help,Feedback'],
            'message' => ['required', 'string', 'min:10', 'max:500'],
        ]);

        // Redirect after POST so a refresh doesn't resubmit the form.
        // with() stores the data in the session for ONE request (flash data).
        return redirect()
            ->route('contact.thanks')
            ->with('contact', $validated);
    }

    /** GET /contact/thanks : success page */
    public function thanks(): View|RedirectResponse
    {
        // If someone opens this URL directly there is no flash data, so go back
        if (! session()->has('contact')) {
            return redirect()->route('contact.show');
        }

        $title = 'Thank You';
        $contact = session('contact');

        return view('thanks', compact('title', 'contact'));
    }
}