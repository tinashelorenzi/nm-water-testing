<?php

namespace App\Http\Controllers;

use App\Models\ContactSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'water_source' => 'nullable|string|max:255',
            'testing' => 'nullable|array',
            'testing.*' => 'string|in:microbiological,chemical,physical,full_analysis',
            'urgent' => 'nullable|in:yes,no',
            'additional_info' => 'nullable|string|max:1000',
            'contact_method' => 'nullable|string|in:email,phone,whatsapp',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $submission = ContactSubmission::create([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'water_source' => $request->water_source,
            'testing_required' => $request->testing,
            'urgent' => $request->urgent === 'yes',
            'additional_info' => $request->additional_info,
            'contact_method' => $request->contact_method ?? 'email',
            'status' => 'new',
        ]);

        // Send notification email (optional)
        // Mail::to('info@nmwatertesting.co.za')->send(new ContactFormNotification($submission));

        return redirect()->back()->with('success', 'Thank you for your inquiry! We will contact you within 24 hours.');
    }
}
