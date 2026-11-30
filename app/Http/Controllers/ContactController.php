<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Mail\ContactInquiryMail;
use App\Models\ContactMessage;
use App\Models\ProfileSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    /**
     * Store an incoming contact inquiry with anti-spam check.
     */
    public function store(StoreContactRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $previous = url()->previous();
        $target = str_starts_with($previous, url('/')) ? strtok($previous, '#') : route('home');

        // 1. Silent Honeypot Drop for automated spam bots
        if (! empty($validated['website_hp'])) {
            return redirect()->to($target.'#contact')
                ->with('success', __('portfolio.contact.success_message'));
        }

        // 2. Persist message with privacy-conscious hashed IP
        $contactMessage = ContactMessage::create([
            'name' => strip_tags($validated['name']),
            'email' => $validated['email'],
            'subject' => ! empty($validated['subject']) ? strip_tags($validated['subject']) : null,
            'message' => strip_tags($validated['message']),
            'status' => 'new',
            'ip_hash' => hash('sha256', (string) $request->ip()),
        ]);

        // 3. Forward notification email when a valid public recipient email is configured
        $recipient = ProfileSetting::current()?->email_public;

        if ($recipient && filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
            try {
                Mail::to($recipient)->send(new ContactInquiryMail($contactMessage));
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        return redirect()->to($target.'#contact')
            ->with('success', __('portfolio.contact.success_message'));
    }
}
