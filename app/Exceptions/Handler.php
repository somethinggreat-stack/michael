<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Session\TokenMismatchException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on
     * validation exceptions. The onboarding and consultation forms carry an
     * SSN and a live credit-monitoring password, so those are added here —
     * without this they would be written into the session on any validation
     * failure and replayed back into the form.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
        'ssn',
        'ssn_last4',
        'ein',
        'monitoring_password',
        'credit_monitoring_password',
        'credit_monitoring_security_answer',
    ];

    public function register(): void
    {
        /**
         * When an upload is larger than PHP's post_max_size, PHP discards the
         * entire request body before Laravel sees it — including the CSRF
         * token — and the user gets a bare "419 Page Expired". That is the
         * single most confusing failure on these forms, so explain it instead.
         */
        $this->renderable(function (TokenMismatchException $e, $request) {
            $sent  = (int) $request->server('CONTENT_LENGTH', 0);
            $limit = $this->bytes(ini_get('post_max_size'));
            $oversize = $limit > 0 && $sent > $limit;

            $message = $oversize
                ? 'Your files were too large to upload. Please use smaller images (under '
                    . ini_get('upload_max_filesize') . ' each) and try again.'
                : 'Your session expired while the form was open. Please try again.';

            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => $message], 419);
            }

            return back()->withInput($request->except($this->dontFlash))
                ->withErrors(['form' => $message]);
        });
    }

    private function bytes(?string $value): int
    {
        $value = trim((string) $value);

        if ($value === '') {
            return 0;
        }

        $unit = strtolower($value[strlen($value) - 1]);
        $num  = (int) $value;

        return match ($unit) {
            'g'     => $num * 1024 * 1024 * 1024,
            'm'     => $num * 1024 * 1024,
            'k'     => $num * 1024,
            default => $num,
        };
    }
}
