<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Setting;
use App\Models\Testimonial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Read-only content for the public website. */
class SiteController extends Controller
{
    public function settings(): JsonResponse
    {
        $s = Setting::all_values();

        return $this->cached([
            'email' => $s['email'],
            'phone' => $s['phone'],
            'whatsapp' => preg_replace('/\D/', '', $s['whatsapp']),
            'location' => $s['location'],
            'hours' => $s['hours'],
            'linkedin' => $s['linkedin'],
            'instagram' => $s['instagram'],
            'waPopup' => [
                'enabled' => $s['wa_popup_enabled'] === '1',
                'delay' => max(0, (int) $s['wa_popup_delay']),
                'message' => $s['wa_popup_message'],
            ],
        ]);
    }

    public function testimonials(): JsonResponse
    {
        return $this->cached(
            Testimonial::where('is_visible', 1)->orderBy('sort_order')->orderBy('id')
                ->get(['name', 'role', 'text', 'avatar'])
        );
    }

    /** GET /api/posts lists published posts; GET /api/posts?slug=... returns one with its HTML body. */
    public function posts(Request $request): JsonResponse
    {
        $slug = (string) $request->query('slug', '');
        if ($slug !== '') {
            $post = preg_match('/^[a-z0-9-]{1,140}$/', $slug) ? Post::published()->where('slug', $slug)->first() : null;

            return $post ? $this->cached($post->toSiteJson(true)) : response()->json(['error' => 'Not found'], 404);
        }

        return $this->cached(
            Post::published()->orderByDesc('published_at')
                ->get(['id', 'slug', 'title', 'description', 'tags', 'cover_image', 'read_minutes', 'published_at', 'updated_at'])
                ->map(fn (Post $p) => $p->toSiteJson(false))
                ->values()
        );
    }

    private function cached($data): JsonResponse
    {
        return response()->json($data, 200, [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
            ->header('Cache-Control', 'public, max-age=60');
    }
}
