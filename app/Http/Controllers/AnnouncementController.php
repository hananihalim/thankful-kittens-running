<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Announcement;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;

class AnnouncementController extends Controller
{
    public function unread($id)
{
        $announcements = Announcement::whereDoesntHave('customers', function ($query) use ($id) {
            $query->where('customer_id', $id)
                ->whereNotNull('read_at');
        })->get();

        return view('unread', compact('announcements')); // ✅ REQUIRED
    }

    public function showForm()
    {
        return view('mark-read');
    }

    public function markAsRead(Request $request)
    {
        $request->validate([
            'announcement_id' => 'required|exists:announcements,id',
            'customer_id' => 'required|exists:customers,id',
        ]);

        $customer = Customer::find($request->customer_id);

        $customer->announcements()->syncWithoutDetaching([
            $request->announcement_id => [
                'read_at' => now()
            ]
        ]);

        return back()->with('success', 'Marked as read!');
    }
}
