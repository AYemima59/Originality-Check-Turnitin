<?php

namespace App\Http\Controllers;

use App\Models\ComparisonSource;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $sourceCount = ComparisonSource::count();

        // Jika belum login (tamu)
        if (!$request->user()) {
            return view('dashboard', [
                'total'       => 0,
                'completed'   => 0,
                'average'     => 0,
                'lowCount'    => 0,
                'midCount'    => 0,
                'highCount'   => 0,
                'recent'      => collect(),
                'sourceCount' => $sourceCount,
            ]);
        }

        // Jika sudah login
        $query = $request->user()->submissions();

        $total = (clone $query)->count();
        $completed = (clone $query)->where('status', 'completed')->count();
        $average = (clone $query)->where('status', 'completed')->avg('similarity_score') ?? 0;

        $lowCount = (clone $query)->where('status', 'completed')->where('similarity_score', '<', 20)->count();
        $midCount = (clone $query)->where('status', 'completed')->whereBetween('similarity_score', [20, 35])->count();
        $highCount = (clone $query)->where('status', 'completed')->where('similarity_score', '>', 35)->count();

        $recent = (clone $query)->latest()->take(5)->get();

        return view('dashboard', compact(
            'total',
            'completed',
            'average',
            'lowCount',
            'midCount',
            'highCount',
            'recent',
            'sourceCount'
        ));
    }
}