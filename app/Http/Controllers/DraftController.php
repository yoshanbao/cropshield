<?php

namespace App\Http\Controllers;

use App\Models\Draft;
use App\Services\DraftService;
use App\Support\DemoAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DraftController extends Controller
{
    public function store(Request $request, DraftService $drafts)
    {
        $drafts->save($request);

        return redirect()->route('cases.create')->with('success', 'Draft saved to your account.');
    }

    public function destroy(Request $request)
    {
        Draft::where('user_id', $request->user()->id)->delete();

        return redirect()->route('cases.create')->with('success', 'Draft discarded. Saved cases are unchanged.');
    }

    public function demo(Request $request, string $crop)
    {
        abort_unless($request->user()->is_demo && DemoAccess::allowed($request), 403);
        $sample = config('cropshield.demo_samples')[$crop] ?? null;
        abort_unless($sample, 404);

        Draft::updateOrCreate(['user_id' => $request->user()->id], ['data' => [
            'submission_id' => (string) Str::uuid(), 'crop' => $crop, 'mode' => 'demo', 'scenario' => 'supported',
            'sample_photo' => $sample['first'], 'area' => $sample['area'].' (practice)', 'sample_label' => 'Plant 01',
            'symptoms' => $sample['symptoms'], 'observed_on' => today()->subDays(3)->toDateString(),
        ]]);

        return redirect()->route('cases.create')->with('success', 'Labeled '.strtolower($crop).' example loaded.');
    }
}
