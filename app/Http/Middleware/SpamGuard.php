<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class SpamGuard
{
    /**
     * Hidden field a human never sees. Bots fill every input they find, so a
     * value here is a bot with effectively no false positives.
     */
    public const HONEYPOT = 'website_url';

    /** Signed render time, so we can tell how long the form was on screen. */
    public const TIMESTAMP = 'form_loaded_at';

    /** A real person cannot read, type and submit any of these in 3 seconds. */
    private const MIN_SECONDS = 3;

    /** Same IP, same form, per hour. */
    private const MAX_PER_HOUR = 8;

    /**
     * Domains seen submitting to this site. xrumgo.site is XRumer, an
     * off-the-shelf forum/form spam tool.
     */
    private const BLOCKED_DOMAINS = [
        'xrumgo.site', 'xrumer.', 'turkey-tour-moscow.ru',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $reason = $this->detect($request);

        if ($reason !== null) {
            Log::info('[spam] blocked submission', [
                'reason' => $reason,
                'ip'     => $request->ip(),
                'route'  => $request->path(),
            ]);

            // Answer as though it worked. A bot that sees an error retries with
            // a different payload; one that sees success moves on.
            return $request->expectsJson()
                ? response()->json(['ok' => true, 'message' => 'Thank you.'])
                : back()->with('lead_success', true);
        }

        return $next($request);
    }

    private function detect(Request $request): ?string
    {
        // 1. Honeypot
        if (filled($request->input(self::HONEYPOT))) {
            return 'honeypot';
        }

        // 2. Submitted too fast. Missing or unreadable stamps are allowed
        //    through — a stale cache or a cleared session must never cost a
        //    real enquiry.
        $stamp = $request->input(self::TIMESTAMP);

        if (filled($stamp)) {
            try {
                $loadedAt = (int) Crypt::decryptString($stamp);

                if ($loadedAt > 0 && (time() - $loadedAt) < self::MIN_SECONDS) {
                    return 'too_fast';
                }
            } catch (\Throwable $e) {
                // Tampered or from an older APP_KEY — ignore rather than block.
            }
        }

        // 3. Obvious junk in the content itself
        $name = trim($request->input('first_name', '') . ' ' . $request->input('last_name', ''));

        if (preg_match('~https?://|www\.|\[url~i', $name)) {
            return 'link_in_name';
        }

        $email = strtolower((string) $request->input('email', ''));

        foreach (self::BLOCKED_DOMAINS as $domain) {
            if ($domain !== '' && str_contains($email, $domain)) {
                return 'blocked_domain';
            }
        }

        // A message that is mostly links is an advert, not an enquiry.
        $message = (string) $request->input('message', '');

        if (preg_match_all('~https?://~i', $message) >= 3) {
            return 'link_spam';
        }

        // 4. Rate limit per IP per form
        $key = 'spam-guard:' . $request->ip() . ':' . $request->path();

        if (RateLimiter::tooManyAttempts($key, self::MAX_PER_HOUR)) {
            return 'rate_limited';
        }

        RateLimiter::hit($key, 3600);

        return null;
    }
}
