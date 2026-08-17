<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\Type;
use App\Models\Portfolio;
use App\Models\Testimonial;
use App\Models\Blog;
use App\Models\ContactMessage;
use App\Models\Service;

class PageController extends Controller
{
    public function index()
    {
        $brands = Brand::where('status', 'active')->get();
        $portfolios_types = Type::all();
        $portfolios = Portfolio::where('status', 'active')->get();
        $testimonials = Testimonial::where('status', 'active')->get();
        $blogs = Blog::where('status', 'published')->get();
        
        return view('templates.index', compact('brands', 'portfolios_types', 'portfolios', 'testimonials', 'blogs'));
    }
    public function services()
    {
        $services = Service::where('status', true)->get();

        return view('templates.services', compact('services'));
    }

    public function serviceDetails($slug)
    {
        $service = Service::with('serviceItems')->where('slug', $slug)->where('status', true)->firstOrFail();

        return view('templates.single-service', compact('service'));
    }
    public function portfolio()
    {
        return view('templates.portfolio');
    }
    public function blog(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $query = Blog::where('status', 'published');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $blogs = $query->latest()->paginate(10)->appends(['search' => $search]);

        return view('templates.blog', compact('blogs', 'search'));
    }
    
    
    public function blogDetails($slug)
    {
        $blog = Blog::where('slug', $slug)->where('status', 'published')->firstOrFail();
        return view('templates.blog-details', compact('blog'));
    }
    public function contact()
    {
        return view('templates.contact');
    }

    public function storeContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'message' => 'required|string',
        ]);

        ContactMessage::create($validated);

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => 'Your message has been sent successfully.',
            ]);
        }

        return redirect()->route('contact')->with('success', 'Your message has been sent successfully.');
    }

    public function about()
    {
        return view('templates.about');
    }

    
}
