<?php

namespace App\Http\Controllers;

use App\Models\Bloguser; 
use App\Models\blog; 
use App\Models\User; 
use App\Models\Message; 
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function Count()
    {
        $blogCount = blog::count(); // Get the count of blog records
        $blogUserCount = BlogUser::count(); // Get the count of blog records
        $adminCount = User::count(); // Get the count of blog records
        $clientCount = Message::count(); // Get the count of blog records
        return view('admin.dashboard', compact('blogCount','blogUserCount','adminCount','clientCount'));
    }
}
