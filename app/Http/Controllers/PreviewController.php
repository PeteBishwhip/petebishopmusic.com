<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PreviewController extends Controller
{
    /**
     * Stream the upcoming-single preview as inline audio.
     *
     * The audio file lives in `resources/music/` — outside the public docroot —
     * and is only reachable via a temporary signed URL minted at page-render time.
     *
     * Three gates block casual download:
     *   1. Valid temporary signature (URL is unforgeable + expires).
     *   2. `Sec-Fetch-Dest: audio` — set by the browser only when the request
     *      originates from an <audio> element. Direct navigation in a new
     *      tab sends `Sec-Fetch-Dest: document` and is rejected, so the URL
     *      can't be opened standalone to expose native player controls.
     *   3. `Sec-Fetch-Site: same-origin` — blocks cross-origin embeds /
     *      hotlinking from other sites.
     */
    public function stream(Request $request): BinaryFileResponse
    {
        abort_unless($request->hasValidSignature(), 403);

        $this->ensureAudioContext($request);

        $path = resource_path('music/subscribed-to-you.mp3');

        abort_unless(is_file($path), 404);

        return response()->file($path, [
            'Content-Type' => 'audio/mpeg',
            'Content-Disposition' => 'inline; filename=""',
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0, private',
            'Pragma' => 'no-cache',
            'X-Content-Type-Options' => 'nosniff',
            'X-Robots-Tag' => 'noindex, nofollow',
            'Cross-Origin-Resource-Policy' => 'same-origin',
            'Referrer-Policy' => 'no-referrer',
        ]);
    }

    /**
     * Reject anything that doesn't look like a request from an in-page
     * <audio> element on this origin.
     *
     * Two paths, depending on whether Sec-Fetch-* metadata reaches us:
     *
     *   STRICT (Sec-Fetch present — typical production):
     *     Must be `Sec-Fetch-Dest: audio` + `Sec-Fetch-Site: same-origin`.
     *     Browsers can't be tricked into mislabelling — these are set by
     *     the request context, not by JS or the user.
     *
     *   FALLBACK (Sec-Fetch absent — some reverse proxies strip `Sec-*`
     *   headers, notably Herd/Caddy on `.test` domains):
     *     `Accept` must not advertise HTML — direct browser navigation
     *     sends `Accept: text/html,...`, whereas an <audio> source fetch
     *     sends `Accept: * / *`. Referer must point back at this site.
     */
    private function ensureAudioContext(Request $request): void
    {
        $dest = $request->header('Sec-Fetch-Dest');

        if ($dest !== null) {
            abort_unless(
                $dest === 'audio'
                && $request->header('Sec-Fetch-Site') === 'same-origin',
                403,
            );

            return;
        }

        $accept = (string) $request->header('Accept', '');
        $referer = (string) $request->header('Referer', '');
        $appUrl = (string) config('app.url');

        abort_if(str_contains($accept, 'text/html'), 403);
        abort_unless(
            $referer !== '' && str_starts_with($referer, $appUrl),
            403,
        );
    }
}
