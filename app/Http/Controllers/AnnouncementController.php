<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Announcement;
use Illuminate\Support\Facades\DB;

class AnnouncementController extends Controller
{
    public function unread($id)
    {
        $announcements = Announcement::whereDoesntHave('customers', function ($query) use ($id) {
            $query->where('customer_id', $id)
                ->whereNotNull('read_at');
        })->get();

    }

    public function showForm()
    {
        return view('mark-read');
    }

    public function markAsRead(Request $request)
    {
        $customer = Customer::find($request->customer_id);

        $customer->announcements()->syncWithoutDetaching([
            $request->announcement_id => [
                'read_at' => now()
            ]
        ]);

        return back()->with('success', 'Marked as read!');
    }
}
