<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class PolicyController extends Controller
{
    public function privacy()
    {
        return view('frontend.policies.privacy');
    }

    public function terms()
    {
        return view('frontend.policies.terms');
    }

    public function shipping()
    {
        return view('frontend.policies.shipping');
    }

    public function returnPolicy()
    {
        return view('frontend.policies.return');
    }

    public function refund()
    {
        return view('frontend.policies.refund');
    }
}
