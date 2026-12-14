<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMail;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /**
     * Valide et transmet un message de contact par email.
     */
    public function send(ContactRequest $request): JsonResponse
    {
        // Protection honeypot silencieuse contre les robots
        if ($request->filled('website')) {
            return response()->json([
                'message' => __('Message sent!'),
            ]);
        }

        $validated = $request->safe()->only(['name', 'email', 'subject', 'message']);
        $recipient = config('portfolio.owner.email');

        if (! is_string($recipient) || $recipient === '') {
            Log::error('Portfolio owner email is not configured.');

            return response()->json([
                'message' => __('Error occurred'),
            ], 500);
        }

        try {
            Mail::to($recipient)->send(new ContactMail($validated));

            return response()->json([
                'message' => __('Message sent!'),
            ]);
        } catch (\Throwable $exception) {
            Log::error('Contact email dispatch failed.', [
                'error' => $exception->getMessage(),
            ]);

            return response()->json([
                'message' => __('Error occurred'),
            ], 500);
        }
    }
}
