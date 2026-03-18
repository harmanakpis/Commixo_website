<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\User;
class HomeController extends Controller
{
    public function home()
    {
        // if(auth()->check()){

        //     if(auth()->user()->role == 'admin'){
        //         return redirect()->route('admin.dashboard');
        //     }

        //     if(auth()->user()->role == 'provider'){
        //         return redirect()->route('provider.dashboard');
        //     }

        // }

        $categories = Category::whereNull('parent_id')->get();

        $providers = User::where('role','provider')
                        ->where('status','active')
                        ->latest()
                        ->take(8)
                        ->get();

        return view('home', compact('categories','providers'));
    }
}
