<?php

namespace App\Http\Controllers;

use App\Models\Admin\Category;
use App\Models\Business;
use App\Models\Leads;
use App\Models\User;

use Illuminate\Http\Request;



class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['auth', 'role:super-admin|admin|agent']);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $countRegisteredBusiness = Business::count();
        $countCategories = Category::count();
        $countLeads = Leads::count();
        $leadTarget = 100;
        $registrationTarget = 1500;
        $userCount = User::count();
        return view('dashboard', compact('countRegisteredBusiness', 'countCategories', 'countLeads', 'registrationTarget', 'userCount', 'leadTarget'));
    }
}
