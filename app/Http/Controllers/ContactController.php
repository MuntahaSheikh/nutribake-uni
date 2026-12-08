<?php

namespace App\Http\Controllers;

use App\Models\ContactInquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $throttleKey = 'contact-inquiry:' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $msg = "You have sent too many inquiries. Please wait {$seconds} seconds before trying again.";

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 429);
            }

            return back()->withErrors(['message' => $msg])->withInput();
        }

        $request->merge([
            'name'    => trim((string) $request->input('name')),
            'email'   => strtolower(trim((string) $request->input('email'))),
            'message' => trim((string) $request->input('message')),
        ]);

        $validated = $request->validate([
            'name'    => ['required', 'string', 'min:2', 'max:100', "regex:/^[\\pL\\s.'-]+$/u"],
            'email'   => ['required', 'string', 'email:rfc', 'max:255'],
            'topic'   => ['nullable', 'string', Rule::in([
                'General Inquiry',
                'Academic Research',
                'Nutrition Science',
                'Tasting & Samples',
            ])],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'name.required'    => 'Please enter your full name.',
            'name.min'         => 'Full name must be at least 2 characters.',
            'name.regex'       => 'Name may only contain letters, spaces, dots, hyphens, and apostrophes.',
            'email.required'   => 'Please enter your email address.',
            'email.email'      => 'Please provide a valid email address.',
            'topic.in'         => 'Please select a valid inquiry topic.',
            'message.required' => 'Please enter your message.',
            'message.min'      => 'Your message must be at least 10 characters.',
            'message.max'      => 'Your message cannot exceed 2000 characters.',
        ]);

        RateLimiter::hit($throttleKey, 600);

        $inquiry = ContactInquiry::create([
            'user_id' => auth()->id(),
            'name'    => $validated['name'],
            'email'   => $validated['email'],
            'topic'   => $validated['topic'] ?? 'General Inquiry',
            'message' => $validated['message'],
            'status'  => 'New',
        ]);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you for contacting NutriBake. Our laboratory team has received your inquiry (#NB-' . $inquiry->id . ') and will respond shortly.',
                'inquiry' => $inquiry,
            ], 201);
        }

        return back()->with('contact_success', 'Thank you for contacting NutriBake. Our laboratory team will respond shortly.');
    }

    public function adminIndex(Request $request)
    {
        $contactInquiries = ContactInquiry::latest()->get();

        if ($request->expectsJson()) {
            return response()->json($contactInquiries);
        }

        return view('partials.admin.contact', compact('contactInquiries'));
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:New,Reviewed,Replied',
        ]);

        $inquiry = ContactInquiry::findOrFail($id);
        $inquiry->status = $validated['status'];
        $inquiry->save();

        return response()->json([
            'success' => true,
            'message' => "Inquiry #NB-{$inquiry->id} marked as {$inquiry->status}.",
            'inquiry' => $inquiry,
        ]);
    }

    public function destroy($id)
    {
        $inquiry = ContactInquiry::findOrFail($id);
        $inquiry->delete();

        return response()->json([
            'success' => true,
            'message' => 'Inquiry deleted successfully.',
        ]);
    }
}