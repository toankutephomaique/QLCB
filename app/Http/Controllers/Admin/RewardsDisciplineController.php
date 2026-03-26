<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievements_Violations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RewardsDisciplineController extends Controller
{
    public function index(Request $request)
    {
        $years = Achievements_Violations::select('year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');

        $selectedYear = $request->input('year', $years->first() ?? date('Y'));

        $records = Achievements_Violations::with(['officer', 'officer.position'])
            ->where('year', $selectedYear)
            ->orderBy('created_at', 'desc')
            ->get();

        $achievements = $records->where('type', 'achievement');
        $violations = $records->where('type', 'violation');

        return view('admin.rewards_disciplines.index', compact('achievements', 'violations', 'years', 'selectedYear'));
    }
}
