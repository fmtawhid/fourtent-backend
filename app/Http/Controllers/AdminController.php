<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\Brand;
use App\Models\Service;
use App\Models\Portfolio;
use App\Models\Testimonial;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_blogs' => Blog::count(),
            'total_brands' => Brand::count(),
            'total_services' => Service::count(),
            'total_portfolios' => Portfolio::count(),
            'total_testimonials' => Testimonial::count(),
            'total_contact_messages' => ContactMessage::count(),
            'total_newsletter_subscribers' => NewsletterSubscriber::count(),
        ];

        // Chart data for recent activity (last 7 days)
        $blogsByDay = array_fill(0, 7, 0);
        $brandsByDay = array_fill(0, 7, 0);
        $servicesByDay = array_fill(0, 7, 0);
        
        $blogs = Blog::where('created_at', '>=', now()->subDays(7))->get()->groupBy(function($item) {
            return $item->created_at->format('l');
        });
        
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        $chartData = [];
        foreach ($days as $day) {
            $chartData[$day] = $blogs->get($day, collect())->count();
        }

        $stats['chartLabels'] = json_encode(['M', 'T', 'W', 'T', 'F', 'S', 'S']);
        $stats['chartData'] = json_encode(array_values($chartData));

        return view('admin/dashboard', $stats);
    }
}
