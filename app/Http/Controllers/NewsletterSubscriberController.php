<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class NewsletterSubscriberController extends Controller
{
    public function index()
    {
        $subscribers = NewsletterSubscriber::latest()->paginate(10);

        return view('admin.newsletter-subscribers.index', compact('subscribers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|max:255|unique:newsletter_subscribers,email',
        ], [
            'email.unique' => 'This email is already subscribed.',
        ]);

        NewsletterSubscriber::create([
            'email' => strtolower(trim($request->email)),
            'status' => 'active',
        ]);

        return response()->json([
            'message' => 'Subscribed successfully.',
        ]);
    }

    public function destroy(NewsletterSubscriber $newsletterSubscriber)
    {
        $newsletterSubscriber->delete();

        return redirect()->route('admin.newsletter-subscribers.index')->with('success', 'Subscriber deleted successfully.');
    }
}
