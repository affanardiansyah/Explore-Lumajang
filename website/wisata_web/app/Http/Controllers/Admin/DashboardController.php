<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Wisata;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard.index', [
            'totalWisata' => Wisata::query()->count(),
            'totalWisataAr' => Wisata::query()->whereNotNull('model_path')->count(),
            'totalWisataVideo' => Wisata::query()->where('is_video', true)->count(),
            'totalUser' => User::query()->where('role', 'user')->count(),
        ]);
    }
}
