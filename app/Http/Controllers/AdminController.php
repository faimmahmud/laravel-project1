<?php

namespace App\Http\Controllers;

use App\Models\Contact; // কন্টাক্ট মডেলটি ওপরে ইমপোর্ট করা হলো
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * অ্যাডমিন ড্যাশবোর্ড ভিউ এবং ডেটা প্রদর্শন
     */
    public function dashboard()
    {
        // সর্বশেষ জমা হওয়া মেসেজগুলো আগে দেখাবে (Pagination সহ)
        $contacts = Contact::latest()->paginate(10);

        // ড্যাশবোর্ড ব্লেড ফাইলে ডেটা পাঠানো হলো
        return view('admin.dashboard', compact('contacts'));
    }

    /**
     * ড্যাশবোর্ড থেকে নির্দিষ্ট কন্টাক্ট/অ্যাপয়েন্টমেন্ট রিকোয়েস্ট ডিলিট করার ফাংশন
     */
    public function destroyContact($id)
    {
        // আইডি অনুযায়ী ডেটা খুঁজে বের করে ডিলিট করা
        $contact = Contact::findOrFail($id);
        $contact->delete();

        // সফলভাবে ডিলিট হলে মেসেজসহ ব্যাক রিডাইরেক্ট করবে
        return redirect()->back()->with('success', 'The request has been deleted successfully.');
    }
}
