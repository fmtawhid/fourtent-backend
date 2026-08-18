<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\About;
use App\Models\Brand;
use App\Models\Type;
use App\Models\Portfolio;
use App\Models\Testimonial;
use App\Models\Blog;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Service;

class PageController extends Controller
{
    private function getSidebarData($currentBlogId = null)
    {
        $categories = Category::orderBy('name')->get();

        $recentPosts = Blog::with('category')
            ->where('status', 'published')
            ->when($currentBlogId, fn ($query) => $query->whereKeyNot($currentBlogId))
            ->latest()
            ->take(4)
            ->get();

        $sidebarTags = Blog::with('category')
            ->where('status', 'published')
            ->when($currentBlogId, fn ($query) => $query->whereKeyNot($currentBlogId))
            ->latest()
            ->get()
            ->flatMap(function ($blog) {
                $tags = [];

                if ($blog->category) {
                    $tags[] = $blog->category->name;
                }

                $words = preg_split('/[\s,]+/', strip_tags($blog->title));

                foreach ($words as $word) {
                    $word = trim($word);
                    if (strlen($word) > 4) {
                        $tags[] = $word;
                    }
                }

                return $tags;
            })
            ->map(fn ($tag) => Str::title(str_replace('-', ' ', Str::slug($tag))))
            ->unique()
            ->take(12)
            ->values();

        return compact('categories', 'recentPosts', 'sidebarTags');
    }

    public function index()
    {
        $brands = Brand::where('status', 'active')->get();
        $portfolios_types = Type::all();
        $portfolios = Portfolio::where('status', 'active')->get();
        $testimonials = Testimonial::where('status', 'active')->get();
        $blogs = Blog::where('status', 'published')->get();
        $services = Service::where('status', true)->take(6)->get();
        $indexData = About::with('values')->where('status', 'active')->latest()->first();

        return view('templates.index', compact('brands', 'portfolios_types', 'portfolios', 'testimonials', 'blogs', 'services', 'indexData'));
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
        $portfolioTypes = Type::orderBy('name')->get();
        $portfolios = Portfolio::with('type')
            ->where('status', 'active')
            ->orderBy('id', 'desc')
            ->get();

        return view('templates.portfolio', compact('portfolioTypes', 'portfolios'));
    }
    public function blog(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->query('category');
        $sidebarData = $this->getSidebarData();
        $categories = $sidebarData['categories'];
        $recentPosts = $sidebarData['recentPosts'];
        $sidebarTags = $sidebarData['sidebarTags'];

        $query = Blog::with('category')->where('status', 'published');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($categoryId !== null && $categoryId !== '') {
            $query->where('category_id', $categoryId);
        }

        $blogs = $query->latest()->paginate(10)->appends([
            'search' => $search,
            'category' => $categoryId,
        ]);

        return view('templates.blog', compact('blogs', 'search', 'categories', 'categoryId', 'recentPosts', 'sidebarTags'));
    }
    
    
    public function blogDetails($slug)
    {
        $blog = Blog::with('category')->where('slug', $slug)->where('status', 'published')->firstOrFail();
        $sidebarData = $this->getSidebarData($blog->id);

        return view('templates.blog-details', compact('blog') + $sidebarData);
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
        $about = About::with('values')->where('status', 'active')->latest()->first();

        return view('templates.about', compact('about'));
    }

    
}
