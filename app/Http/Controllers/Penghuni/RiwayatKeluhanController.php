<?php

namespace App\Http\Controllers\Penghuni;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RiwayatKeluhanController extends Controller
{
    public function index(Request $request): View
    {
        $laporans = $request->user()->laporans()->with('kamar')->latest()->get();

        return view('penghuni.riwayat-keluhan.index', compact('laporans'));
    }
}
