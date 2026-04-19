<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\User;
use App\Models\Setting;
use App\Models\Page;
use App\Models\Blog;


use Illuminate\Support\Facades\Mail;
class HomeController extends Controller
{
  public function home(Request $request)
    {
        // Categories
        $categories = Category::whereNull('parent_id')->get();

        // Settings
        $settings = Setting::pluck('value', 'key')->toArray();

        // Base Query (reuse karenge)
        $query = User::where('role', 'provider')
            ->where('status', 'active')
            ->where('is_verified', 1)
            ->with('categories');

        // AJAX request (Load More / Infinite Scroll)
        if ($request->ajax()) {

            $providers = $query
                ->latest()
                ->paginate(15);

            return view('partials.providers', compact('providers'))->render();
        }

        // Initial Page Load
        $providers = $query
            ->latest()
            ->paginate(15);

        return view('home', compact('categories', 'providers'));
    }


     public function page($slug)
    {
        $page = Page::where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

         $categories = \App\Models\Category::with(['children', 'users'])
        ->whereNull('parent_id') // only main categories
        ->where('status', 1)
        ->get();

        //  $blogs = Blog::where('status', 1)->latest()->paginate(6);
           $blogs = Blog::latest()->paginate(10);
        // return view('blogs.index', compact('blogs'));

        // 🔥 Dynamic view mapping
        $view = match ($slug) {
            'about-us'   => 'pages.about-us',
            'categories' => 'pages.categories',
            'blogs'      => 'pages.blogs',
            'careers'    => 'pages.careers',
            'contact-us' => 'pages.contact',
            'privacy-policy' => 'pages.privacy',
            'terms-and-conditions'=> 'pages.terms',
            'disclaimer' => 'pages.disclaimer',
            'cookie-policy' => 'pages.cookies',
            'guidelines' => 'pages.guidelines',
            default      => 'pages.about-us', // fallback view
        };

        return view($view, compact('page','categories','blogs'));
    }

    public function contactSend(Request $request)
    {  
        // 🔥 VALIDATION
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email',
            'phone' => 'required',
            'subject' => 'required',
            'message' => 'required',
        ]);
        // 🔥 SEND EMAIL
       try {
            Mail::send('emails.contact', ['data' => $request->all()], function ($message) use ($request) {
                $message->to(env('CONTACT_EMAIL'))
                        ->subject('New Contact Form: ' . $request->subject);
            });

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Message sent successfully!');
    }
}
