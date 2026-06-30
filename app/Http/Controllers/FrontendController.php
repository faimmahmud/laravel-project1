<?php

namespace App\Http\Controllers;

use App\Models\Contact; // ওপরে কন্টাক্ট মডেলটি অবশ্যই ইমপোর্ট করতে হবে
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    /**
     * কন্টাক্ট এবং অ্যাপয়েন্টমেন্ট ফর্মের ডেটা ডাটাবেজে সেভ করার মেথড
     */
    public function submitContact(Request $request)
    {
        // ১. ফর্ম থেকে আসা ডেটাগুলোর সিকিউরিটি ও ভ্যালিডেশন চেক
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255',
            'phone'    => 'nullable|string|max:20',
            'address'  => 'nullable|string|max:255',
            'date'     => 'nullable|date',
            'services' => 'nullable|array', // অ্যাপয়েন্টমেন্ট চেকবক্সের এরের জন্য ভ্যালিডেশন
            'message'  => 'required|string',
        ]);

        // ২. ডাটাবেজের 'contacts' টেবিলে নতুন রেকর্ড তৈরি ও সেভ করা
        Contact::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'address'  => $request->address,
            'date'     => $request->date,
            'services' => $request->services, // মডেল কাস্টিংয়ের কারণে এটি অটোমেটিক JSON আকারে ডাটাবেজে সেভ হবে
            'message'  => $request->message,
        ]);

        // ৩. ডেটা সফলভাবে সেভ হওয়ার পর সাকসেস মেসেজসহ আগের পেজে রিডাইরেক্ট করা
        return redirect()->back()->with('success', 'Thank you! Your request has been recorded successfully.');
    }

    /**
     * সব নিউজ বা ব্লগ পোস্টের লিস্ট পেজ ভিউ
     */
    public function newsIndex()
    {
        return view('home.news');
    }

    /**
     * সিঙ্গেল নিউজ ডিটেইলস পেজ ভিউ
     */
    public function showNews($slug)
    {
        return view('home.news-details');
    }
}
