<?php

namespace App\Http\Controllers\Front;

use App\CentralLogics\Helpers;
use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\AvailabilityTimeSlot;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class DashboardController extends Controller
{
    public function index()
    {
        return view('web.index');
    }

    public function about()
    {
        return view('web.about-us');
    }

    public function services()
    {
        return view('web.services');
    }

    public function instructors()
    {
        return view('web.instructors');
    }

    public function contact_us()
    {
        return view('web.contact-us');
    }
    public function packages()
    {
        return view('web.packages');
    }



}
