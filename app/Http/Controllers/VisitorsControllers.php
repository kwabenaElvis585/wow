<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visitors;

class VisitorsControllers extends Controller
{
    //
    public function __construct(){

    }

    public function index(){
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login');
        }
        $visitors = Visitors::where('user_id', $user->id)
            ->orderByDesc('timestamp')
            ->get();
            //return json_encode($visitors);
        return view('templates.site.visitor', ['visitors' => $visitors]);
    }

    public function chartAnalysis()
    {
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login');
        }
        $visitors = Visitors::where('user_id', $user->id)->get();
        // Group by week (Sunday to Saturday)
        $daily = collect();
        $startOfWeek = null;
        foreach ($visitors as $visitor) {
            $date = \Carbon\Carbon::parse($visitor->timestamp);
            // Set start of week to Sunday
            $weekStart = $date->copy()->startOfWeek(0); // 0 = Sunday
            $weekEnd = $weekStart->copy()->endOfWeek(6); // 6 = Saturday
            $label = $weekStart->format('M d') . ' - ' . $weekEnd->format('M d');
            if (!$daily->has($label)) {
                $daily[$label] = collect();
            }
            $daily[$label]->push($visitor);
        }
        // Group by week in the month (e.g., '2nd week of Sep 2025')
        $weekly = $visitors->groupBy(function($item) {
            $date = \Carbon\Carbon::parse($item->timestamp);
            $weekOfMonth = intval(ceil($date->day / 7));
            $suffix = ['1st','2nd','3rd','4th','5th'];
            $weekLabel = $suffix[$weekOfMonth-1] ?? ($weekOfMonth.'th');
            return $weekLabel . ' week of ' . $date->format('M Y');
        });
        $monthly = $visitors->groupBy(function($item) {
            return \Carbon\Carbon::parse($item->timestamp)->format('Y-m');
        });
        // Prepare counts for chart.js
        $dailyLabels = $daily->keys();
        $dailyCounts = $daily->map->count()->values();
        $weeklyLabels = $weekly->keys();
        $weeklyCounts = $weekly->map->count()->values();
        $monthlyLabels = $monthly->keys();
        $monthlyCounts = $monthly->map->count()->values();
        return view('templates.site.chart', [
            'dailyLabels' => $dailyLabels,
            'dailyCounts' => $dailyCounts,
            'weeklyLabels' => $weeklyLabels,
            'weeklyCounts' => $weeklyCounts,
            'monthlyLabels' => $monthlyLabels,
            'monthlyCounts' => $monthlyCounts,
        ]);
    }
    public function dailyViews(){
        //display all visitors on daily bases from sunday to monday
    }
    public function weeklyViews(){
        //display all visitors on weekly basis 
    }
    public function monthlyViews()
    {
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login');
        }
        // Group visitors by month (using timestamp field)
        $visitors = Visitors::where('user_id', $user->id)
            ->get()
            ->groupBy(function($item) {
                // Assuming timestamp is a string, parse to date
                $date = \Carbon\Carbon::parse($item->timestamp);
                return $date->format('F Y'); // e.g., 'September 2025'
            });
        // $visitors is now a collection grouped by month name and year
        //return view('templates.site.visitor_monthly', ['visitorsByMonth' => $visitors]);
    }

    public function csv(){}
}
