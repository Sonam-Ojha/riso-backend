<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Click;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ClickController extends Controller
{
    private const KINDS = ['whatsapp', 'call', 'email', 'instagram', 'linkedin'];

    /** POST /api/click {kind, page}: counts a click on a contact button. Sent with sendBeacon, so it always answers 204. */
    public function store(Request $request): Response
    {
        // sendBeacon posts a JSON Blob; Laravel only parses it as JSON when the content type says so.
        $data = json_decode($request->getContent(), true);
        $data = is_array($data) ? $data : $request->all();

        $kind = (string) ($data['kind'] ?? '');
        $page = mb_substr(mb_scrub((string) ($data['page'] ?? ''), 'UTF-8'), 0, 255);
        $agent = (string) $request->userAgent();
        $ip = substr((string) $request->ip(), 0, 45);

        // Skip unknown buttons and crawlers; at most 30 counted clicks per visitor per hour.
        if (in_array($kind, self::KINDS, true) && $agent !== '' && ! preg_match('/bot|crawl|spider|slurp|preview|headless/i', $agent)) {
            if (Click::where('ip', $ip)->where('created_at', '>', now()->subHour())->count() < 30) {
                Click::create(['kind' => $kind, 'page' => $page, 'ip' => $ip]);
            }
        }

        return response()->noContent();
    }
}
