<?php

namespace App\Http\Controllers\Front\instructor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function instructor_index()
    {
        return view('instructor.index');
    }
}
