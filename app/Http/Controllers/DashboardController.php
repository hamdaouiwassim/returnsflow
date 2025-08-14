<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ReturnRequest;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $total = ReturnRequest::count();
        $defective = ReturnRequest::where('reason', 'like', '%défect%')->count();
        $defectiveRate = $total ? round(($defective / $total) * 100, 2) : 0;

        $avgProcessingDays = (int) DB::table('return_requests')
            ->selectRaw('AVG(DATEDIFF(updated_at, created_at)) as avg_days')
            ->value('avg_days');

        $topReturnedProducts = Product::withCount('returnRequests')
            ->orderByDesc('return_requests_count')
            ->limit(5)
            ->get();

        // Monthly returns data for the last 12 months
        $monthlyReturns = $this->getMonthlyReturns();
        
        // Category distribution data
        $categoryData = $this->getCategoryData();
        
        // Processing time distribution
        $processingTimeData = $this->getProcessingTimeData();
        
        // Defective rate trend for the last 12 months
        $defectiveRateTrend = $this->getDefectiveRateTrend();

        return view('dashboard', compact(
            'total',
            'defectiveRate',
            'avgProcessingDays',
            'topReturnedProducts',
            'monthlyReturns',
            'categoryData',
            'processingTimeData',
            'defectiveRateTrend'
        ));
    }

    private function getMonthlyReturns()
    {
        $months = [];
        $data = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[] = $date->format('M');
            
            $count = ReturnRequest::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            $data[] = $count;
        }
        
        return [
            'labels' => $months,
            'data' => $data
        ];
    }

    private function getCategoryData()
    {
        // Sample category data - in a real app, you'd get this from your database
        return [
            'labels' => ['Electronics', 'Clothing', 'Home & Garden', 'Sports', 'Books'],
            'data' => [35, 25, 20, 15, 5]
        ];
    }

    private function getProcessingTimeData()
    {
        $processingTimes = DB::table('return_requests')
            ->selectRaw('
                CASE 
                    WHEN DATEDIFF(updated_at, created_at) <= 2 THEN "1-2 days"
                    WHEN DATEDIFF(updated_at, created_at) <= 5 THEN "3-5 days"
                    WHEN DATEDIFF(updated_at, created_at) <= 10 THEN "6-10 days"
                    WHEN DATEDIFF(updated_at, created_at) <= 15 THEN "11-15 days"
                    ELSE "15+ days"
                END as time_range,
                COUNT(*) as count
            ')
            ->whereNotNull('updated_at')
            ->groupBy('time_range')
            ->orderByRaw('
                CASE time_range
                    WHEN "1-2 days" THEN 1
                    WHEN "3-5 days" THEN 2
                    WHEN "6-10 days" THEN 3
                    WHEN "11-15 days" THEN 4
                    ELSE 5
                END
            ')
            ->get();

        $labels = [];
        $data = [];
        
        foreach ($processingTimes as $item) {
            $labels[] = $item->time_range;
            $data[] = $item->count;
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }

    private function getDefectiveRateTrend()
    {
        $months = [];
        $data = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[] = $date->format('M');
            
            $total = ReturnRequest::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
                
            $defective = ReturnRequest::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->where('reason', 'like', '%défect%')
                ->count();
                
            $rate = $total > 0 ? round(($defective / $total) * 100, 1) : 0;
            $data[] = $rate;
        }
        
        return [
            'labels' => $months,
            'data' => $data
        ];
    }
}