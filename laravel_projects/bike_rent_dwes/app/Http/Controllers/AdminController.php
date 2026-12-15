<?php

namespace App\Http\Controllers;

use App\Models\Bike;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        $bikes = Bike::query()
            ->withCount('bookings')
            ->orderBy('id')
            ->get();

        return view('admin.panel', compact('bikes'));
    }
}
