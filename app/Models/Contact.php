<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    // ডাটাবেজে কোন কোন কলামে ডাটা ঢুকবে তা ডিফাইন করা
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'date',
        'services',
        'message'
    ];

    // চেকবক্সের এরে ডাটাকে ডাটাবেজে টেক্সট/JSON হিসেবে কনভার্ট করার কাস্ট
    protected $casts = [
        'services' => 'array',
    ];
}
