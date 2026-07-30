<?php

namespace App\Http\Controllers;

use App\Models\ReportReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ReportReviewController extends Controller
{
    /** Credit reports are usually multi-page PDFs, so allow more headroom. */
    private const FILE_RULES = ['file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:20480'];

    private const DISK = 'local';

    private const DOC_DIR = 'credit-report-reviews';

    public function show(string $plan = 'blitz')
    {
        abort_unless(isset(ReportReview::PLANS[$plan]), 404);

        return view('report-review', [
            'planKey' => $plan,
            'plan'    => ReportReview::PLANS[$plan],
        ]);
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'plan_key'   => ['required', Rule::in(array_keys(ReportReview::PLANS))],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name'  => ['nullable', 'string', 'max:100'],
            'email'      => ['required', 'email', 'max:150'],
            'phone'      => ['nullable', 'string', 'max:40'],
            'message'    => ['nullable', 'string', 'max:5000'],
            'report'     => array_merge(['required'], self::FILE_RULES),
        ], [
            'report.required' => 'Please attach your credit report so we can review it.',
            'report.max'      => 'That file is over 20 MB. Please compress it or send a smaller export.',
            'report.mimes'    => 'Please upload a PDF or an image (JPG, PNG or WEBP).',
        ]);

        $reference = 'GCB-R-' . now()->format('ymd') . '-' . strtoupper(Str::random(5));
        $planMeta  = ReportReview::PLANS[$validated['plan_key']];

        $file = $request->file('report');

        $path = $file->storeAs(
            self::DOC_DIR . '/' . $reference,
            'credit-report.' . strtolower($file->getClientOriginalExtension()),
            self::DISK
        );

        ReportReview::create([
            'reference'   => $reference,
            'plan_key'    => $validated['plan_key'],
            'plan_label'  => $planMeta['label'],
            'first_name'  => $validated['first_name'],
            'last_name'   => $validated['last_name'] ?? null,
            'email'       => $validated['email'],
            'phone'       => $validated['phone'] ?? null,
            'message'     => $validated['message'] ?? null,
            'report_path' => $path,
            'report_name' => $file->getClientOriginalName(),
            'status'      => 'new',
            'ip_address'  => $request->ip(),
            'user_agent'  => Str::limit((string) $request->userAgent(), 500, ''),
        ]);

        Log::info('[report-review] submitted', [
            'reference' => $reference,
            'plan'      => $validated['plan_key'],
        ]);

        return redirect()
            ->route('report-review.thanks')
            ->with('review_reference', $reference)
            ->with('review_plan', $planMeta['label']);
    }

    public function thanks()
    {
        return view('report-review-thanks', [
            'reference' => session('review_reference'),
            'plan'      => session('review_plan'),
        ]);
    }
}
