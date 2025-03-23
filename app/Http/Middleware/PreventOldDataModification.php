<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Models\Finance;

class PreventOldDataModification
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();
        if ($user && $user->role === 'super admin') {
            return $next($request);
        }
        
        // Try to get the Finance record's id from the route parameter.
        $id = $request->route('gcash_id') ?? $request->route('id');
        if ($id) {
            $finance = Finance::find($id);
            if ($finance) {
                // Assume batch_date is stored in Ymd format.
                $batchDate = Carbon::createFromFormat('Ymd', $finance->batch_date);
                if ($batchDate->equalTo(Carbon::yesterday())) {
                    return response()->json(['message' => 'Modifications on yesterday\'s records are not allowed.'], 403);
                }
            }
        }
        
        return $next($request);
    }
}