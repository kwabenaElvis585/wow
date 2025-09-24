<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Visitors;
use Illuminate\Support\Facades\Response;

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

    public function csv()
    {
        $user = auth()->user();
        if (!$user) {
            return redirect()->route('login');
        }

        $visitors = Visitors::where('user_id', $user->id)->get();

        // Group by week (Sunday to Saturday)
        $daily = collect();
        foreach ($visitors as $visitor) {
            $date = \Carbon\Carbon::parse($visitor->timestamp);
            $weekStart = $date->copy()->startOfWeek(0); // 0 = Sunday
            $weekEnd = $weekStart->copy()->endOfWeek(6); // 6 = Saturday
            $label = $weekStart->format('M d') . ' - ' . $weekEnd->format('M d');
            if (!$daily->has($label)) {
                $daily[$label] = 0;
            }
            $daily[$label]++;
            $daily->put($label, $daily->get($label) + 1);
        }

        // Group by week in the month
        $weekly = $visitors->groupBy(function($item) {
            $date = \Carbon\Carbon::parse($item->timestamp);
            $weekOfMonth = intval(ceil($date->day / 7));
            $suffix = ['1st','2nd','3rd','4th','5th'];
            $weekLabel = $suffix[$weekOfMonth-1] ?? ($weekOfMonth.'th');
            return $weekLabel . ' week of ' . $date->format('M Y');
        });

        // Group by month
        $monthly = $visitors->groupBy(function($item) {
            return \Carbon\Carbon::parse($item->timestamp)->format('F Y');
        });

        $fileName = 'visitor_analytics.csv';
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use ($daily, $weekly, $monthly) {
            $file = fopen('php://output', 'w');

            // Add data to CSV
            $this->addSectionToCsv($file, 'Weekly Visitors (Sunday-Saturday)', ['Period', 'Visitors'], $daily->map(fn($count, $label) => [$label, $count]));
            $this->addSectionToCsv($file, 'Week-in-Month Visitors', ['Period', 'Visitors'], $weekly->map(fn($items, $label) => [$label, $items->count()]));
            $this->addSectionToCsv($file, 'Monthly Visitors', ['Month', 'Visitors'], $monthly->map(fn($items, $label) => [$label, $items->count()]));

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    private function addSectionToCsv($file, $sectionTitle, $headers, $data)
    {
        fputcsv($file, [$sectionTitle]);
        fputcsv($file, $headers);
        foreach ($data as $row) {
            fputcsv($file, $row);
        }
        fputcsv($file, []); // Add a blank line for spacing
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
}
