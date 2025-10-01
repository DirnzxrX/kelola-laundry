<?php

namespace App\Http\Controllers;

use App\Models\LoginActivity;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->get('type', 'login'); // Default ke login
        
        if ($type === 'transaksi') {
            $activities = Transaksi::with(['user', 'member', 'outlet'])
                ->latest()
                ->paginate(25);
            $activityType = 'transaksi';
        } else {
            $activities = LoginActivity::with('user')
                ->latest()
                ->paginate(25);
            $activityType = 'login';
        }
        
        return view('activities.index', compact('activities', 'activityType'));
    }
}

