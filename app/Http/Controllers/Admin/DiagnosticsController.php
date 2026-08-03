<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class DiagnosticsController extends Controller
{
    /**
     * Answers "is every form actually going to work" without needing SSH.
     *
     * Most silent form failures on shared hosting are environmental — a table
     * that never migrated, a storage directory the web user cannot write to,
     * or a PHP upload limit smaller than the files the form asks for.
     */
    public function index()
    {
        return view('admin.diagnostics', [
            'groups' => [
                'Database'         => $this->database(),
                'File Uploads'     => $this->uploads(),
                'Storage'          => $this->storage(),
                'Payments'         => $this->payments(),
                'CRM & Email'      => $this->crm(),
                'Application'      => $this->application(),
            ],
        ]);
    }

    private function check(string $label, bool $ok, string $detail, ?string $fix = null, bool $warnOnly = false): array
    {
        return [
            'label'  => $label,
            'state'  => $ok ? 'ok' : ($warnOnly ? 'warn' : 'fail'),
            'detail' => $detail,
            'fix'    => $ok ? null : $fix,
        ];
    }

    private function database(): array
    {
        $out = [];

        try {
            DB::connection()->getPdo();
            $out[] = $this->check('Connection', true, 'Connected to ' . DB::connection()->getDatabaseName());
        } catch (\Throwable $e) {
            return [$this->check('Connection', false, $e->getMessage(),
                'Check DB_DATABASE, DB_USERNAME and DB_PASSWORD in .env, then delete bootstrap/cache/config.php.')];
        }

        $tables = [
            'leads'                           => 'Contact, popup and download leads',
            'onboarding_submissions'          => 'Credit repair client files',
            'business_onboarding_submissions' => 'Business client files',
            'report_reviews'                  => 'Credit report review uploads',
            'payments'                        => 'Checkout payments',
            'subscriptions'                   => 'Monthly plans',
            'webhook_events'                  => 'Authorize.Net webhooks',
            'users'                           => 'Your dashboard login',
        ];

        foreach ($tables as $table => $what) {
            $exists = Schema::hasTable($table);
            $count  = $exists ? DB::table($table)->count() : 0;

            $out[] = $this->check(
                $table,
                $exists,
                $exists ? $what . ' — ' . number_format($count) . ' row' . ($count === 1 ? '' : 's') : 'Table is missing',
                'Run: php artisan migrate --force'
            );
        }

        // The free_download source only exists after the enum was widened.
        if (Schema::hasTable('leads')) {
            $ok = true;
            $detail = 'contact_form, popup and free_download all accepted';

            try {
                $col = DB::selectOne("SHOW COLUMNS FROM `leads` LIKE 'source'");
                $ok  = $col && str_contains(strtolower($col->Type ?? ''), 'free_download');
                if (! $ok) {
                    $detail = 'The source column does not accept free_download, so Free Downloads leads cannot save.';
                }
            } catch (\Throwable $e) {
                $ok = false;
                $detail = $e->getMessage();
            }

            $out[] = $this->check('leads.source values', $ok, $detail,
                "Run: php artisan migrate --force  (adds free_download to the enum)");
        }

        return $out;
    }

    private function uploads(): array
    {
        $upload = $this->bytes(ini_get('upload_max_filesize'));
        $post   = $this->bytes(ini_get('post_max_size'));

        // The onboarding forms accept 10 MB per file and up to 3 files, plus
        // text fields. The report review form accepts a single 20 MB file.
        $needUpload = 20 * 1024 * 1024;
        $needPost   = 32 * 1024 * 1024;

        return [
            $this->check(
                'upload_max_filesize',
                $upload >= $needUpload,
                ini_get('upload_max_filesize') . ' — forms accept files up to 20 MB',
                'cPanel → MultiPHP INI Editor → set upload_max_filesize to 32M. Files larger than the limit are silently discarded by PHP, so the form reports the file as missing.'
            ),
            $this->check(
                'post_max_size',
                $post >= $needPost,
                ini_get('post_max_size') . ' — onboarding sends up to 3 files at once',
                'cPanel → MultiPHP INI Editor → set post_max_size to 32M. When exceeded PHP discards the whole request including the CSRF token, which shows as a 419 page.'
            ),
            $this->check(
                'file_uploads enabled',
                (bool) ini_get('file_uploads'),
                ini_get('file_uploads') ? 'Enabled' : 'Disabled',
                'Enable file_uploads in MultiPHP INI Editor.'
            ),
            $this->check(
                'max_file_uploads',
                (int) ini_get('max_file_uploads') >= 3,
                ini_get('max_file_uploads') . ' files per request',
                'Set max_file_uploads to at least 5.'
            ),
            $this->check(
                'max_execution_time',
                (int) ini_get('max_execution_time') === 0 || (int) ini_get('max_execution_time') >= 60,
                ini_get('max_execution_time') . 's',
                'Large uploads on a slow connection need 60s or more.',
                true
            ),
        ];
    }

    private function storage(): array
    {
        $paths = [
            'storage/framework/sessions' => storage_path('framework/sessions'),
            'storage/framework/views'    => storage_path('framework/views'),
            'storage/logs'               => storage_path('logs'),
            'storage/app'                => storage_path('app'),
            'bootstrap/cache'            => base_path('bootstrap/cache'),
        ];

        $out = [];

        foreach ($paths as $label => $path) {
            $exists   = is_dir($path);
            $writable = $exists && is_writable($path);

            $out[] = $this->check(
                $label,
                $writable,
                $writable ? 'Writable' : ($exists ? 'NOT writable' : 'Missing'),
                'chmod -R 755 on that directory. Sessions failing here breaks every form with a 419 error.'
            );
        }

        // Prove we can actually write, not just that the flag says so.
        try {
            $probe = 'diagnostics-' . uniqid() . '.txt';
            Storage::disk('local')->put($probe, 'ok');
            $wrote = Storage::disk('local')->exists($probe);
            Storage::disk('local')->delete($probe);

            $out[] = $this->check('Write a test file', $wrote, $wrote ? 'Created and removed a file successfully' : 'Write failed',
                'Uploaded documents cannot be saved until this passes.');
        } catch (\Throwable $e) {
            $out[] = $this->check('Write a test file', false, $e->getMessage(),
                'Uploaded documents cannot be saved until this passes.');
        }

        $htaccess = file_exists(storage_path('.htaccess'));

        $out[] = $this->check('storage/.htaccess present', $htaccess,
            $htaccess ? 'Client documents are blocked from direct web access' : 'MISSING — uploaded IDs may be publicly downloadable',
            'Re-deploy, or copy storage/.htaccess from the repository.');

        return $out;
    }

    private function payments(): array
    {
        $c = config('services.authorize_net');

        return [
            $this->check('API Login ID',     filled($c['api_login_id']),    filled($c['api_login_id']) ? 'Set' : 'Missing', 'Add AUTHORIZE_NET_API_LOGIN_ID to .env'),
            $this->check('Transaction Key',  filled($c['transaction_key']), filled($c['transaction_key']) ? 'Set' : 'Missing', 'Add AUTHORIZE_NET_TRANSACTION_KEY to .env'),
            $this->check('Public Client Key',filled($c['client_key']),      filled($c['client_key']) ? 'Set' : 'Missing — the card form cannot tokenise without it', 'Add AUTHORIZE_NET_PUBLIC_CLIENT_KEY to .env'),
            $this->check('Signature Key',    filled($c['signature_key']),   filled($c['signature_key']) ? 'Set' : 'Missing — webhooks will be rejected', 'Add AUTHORIZE_NET_SIGNATURE_KEY to .env'),
            $this->check('Environment',      $c['environment'] === 'production', 'Currently: ' . $c['environment'], 'Set AUTHORIZE_NET_ENV=production', true),
        ];
    }

    private function crm(): array
    {
        $d = config('services.disputefox');

        return [
            $this->check('DisputeFox forwarding', (bool) $d['enabled'], $d['enabled'] ? 'Enabled' : 'Disabled — contact leads stay in this dashboard only', 'Set DISPUTEFOX_ENABLED=true', true),
            $this->check('Company ID',   filled($d['company_id']),    'Value: ' . ($d['company_id'] ?: 'missing'), 'Set DISPUTEFOX_COMPANY_ID'),
            $this->check('Tab Info ID',  filled($d['tab_info_id']),   'Value: ' . ($d['tab_info_id'] ?: 'missing'), 'Set DISPUTEFOX_TAB_INFO_ID'),
            $this->check('Outbound HTTPS', function_exists('curl_init'), function_exists('curl_init') ? 'cURL available' : 'cURL missing', 'Without cURL the server cannot reach DisputeFox or Authorize.Net.'),
        ];
    }

    private function application(): array
    {
        $configCached = file_exists(base_path('bootstrap/cache/config.php'));

        return [
            $this->check('APP_KEY', filled(config('app.key')), filled(config('app.key')) ? 'Set' : 'Missing',
                'Without it, encrypted fields cannot be read or written.'),
            $this->check('APP_DEBUG off', config('app.debug') === false, config('app.debug') ? 'ON — leaks config on errors' : 'Off',
                'Set APP_DEBUG=false in .env'),
            $this->check('PHP version', version_compare(PHP_VERSION, '8.1', '>='), PHP_VERSION, 'Laravel 10 needs PHP 8.1 or newer.'),
            $this->check('Config cache', true,
                $configCached
                    ? 'Cached — .env edits will NOT take effect until it is cleared'
                    : 'Not cached — .env is read on every request',
                null, true),
        ];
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
