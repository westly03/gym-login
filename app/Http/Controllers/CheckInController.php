<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use Carbon\Carbon;

class CheckInController extends Controller
{
    public function checkIn(Request $request)
    {
        $request->validate([
            'code' => 'required'
        ]);

        $member = Member::where('unique_code', $request->code)->first();

        if (!$member) {
            return response()->json([
                'message' => 'Invalid member code'
            ], 404);
        }

        // If no expiration date
        if (!$member->expires_at) {
            return response()->json([
                'message' => 'Membership has no expiration date',
                'member' => $member
            ], 400);
        }

        // Check expiration
        if (Carbon::today()->greaterThan($member->expires_at)) {
            $member->update([
                'status' => 'EXPIRED'
            ]);

            return response()->json([
                'message' => 'Membership expired',
                'member' => $member
            ], 403);
        }

        return response()->json([
            'message' => 'Check-in successful',
            'member' => $member
        ]);
    }
}
