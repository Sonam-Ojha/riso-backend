<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LeadController extends Controller
{
    /** POST /api/lead: saves a contact-form enquiry (the site also emails it through Web3Forms). */
    public function store(Request $request): JsonResponse
    {
        $clean = fn (string $key, int $max) => mb_substr(trim(mb_scrub((string) $request->input($key, ''), 'UTF-8')), 0, $max);

        // Bots fill the hidden "website" field; real visitors never see it. Pretend it worked.
        if ($clean('website', 200) !== '') {
            return response()->json(['ok' => true]);
        }

        $lead = [
            'name' => $clean('name', 150),
            'email' => $clean('email', 190),
            'phone' => $clean('phone', 40),
            'project_type' => $clean('projectType', 80),
            'budget' => $clean('budget', 80),
            'message' => $clean('message', 5000),
            'source_page' => $clean('page', 255),
        ];

        $valid = Validator::make($lead, ['name' => 'required', 'message' => 'required', 'email' => 'required|email'])->passes();
        if (! $valid) {
            return response()->json(['ok' => false, 'error' => 'Name, a valid email and a message are required.'], 422);
        }

        $ip = substr((string) $request->ip(), 0, 45);
        if (Lead::where('ip', $ip)->where('created_at', '>', now()->subMinutes(10))->count() >= 5) {
            return response()->json(['ok' => false, 'error' => 'Too many messages. Please try again later.'], 429);
        }

        Lead::create($lead + ['ip' => $ip]);

        return response()->json(['ok' => true]);
    }
}
