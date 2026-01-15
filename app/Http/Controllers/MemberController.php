<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use Carbon\Carbon;
use Inertia\Inertia;

class MemberController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validate input
        $request->validate([
            'name' => 'required|string',
            'unique_code' => 'required|string|unique:members,unique_code',
            'subscription_type' => 'nullable|string|in:1_month,3_months,9_months,1_year',
        ]);

        $startDate = Carbon::today();

        $expiresAt = null; // Default to null if no subscription type

        switch ($request->subscription_type) {
            case '1_month':
                $expiresAt = $startDate->copy()->addMonth();
                break;
            case '3_months':
                $expiresAt = $startDate->copy()->addMonths(3);
                break;
            case '9_months':
                $expiresAt = $startDate->copy()->addMonths(9);
                break;
            case '1_year':
                $expiresAt = $startDate->copy()->addYear();
                break;
        }


        // 2. Save member
        $member = Member::create([
            'name' => $request->name,
            'unique_code' => $request->unique_code,
            'subscription_type' => $request->subscription_type,
            'start_date' => $startDate,
            'expires_at' => $expiresAt, 
            'status' => 'active',
        ]);

        // 3. Return response
        return response()->json([
            'message' => 'Member added successfully',
            'member' => [
                'id' => $member->id,
                'name' => $member->name,
                'status' => $member->status,
                'subscription_type' => $member->subscription_type,
                'start_date' => $member->start_date,
                'expires_at' => $member->expires_at
            ]
        ]);
    }

    public function index()
    {
        $members = Member::all();

        return Inertia::render('MembersList', [
            'members' => $members
        ]);
    }
}
