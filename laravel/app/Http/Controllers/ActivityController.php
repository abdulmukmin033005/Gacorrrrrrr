<?php

namespace App\Http\Controllers;

use App\Models\BarterOffer;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $myPrograms = Program::query()
            ->where('user_id', $user->id)
            ->withCount([
                'offers as pending_offers_count' => fn ($query) => $query->where('status', 'pending'),
            ])
            ->latest()
            ->get();

        $incomingOffers = BarterOffer::query()
            ->whereHas('program', fn ($query) => $query->where('user_id', $user->id))
            ->with([
                'program:id,nama,status,image',
                'proposer:id,name,phone',
                'offeredProgram:id,nama',
            ])
            ->latest()
            ->get();

        $outgoingOffers = BarterOffer::query()
            ->where('proposer_id', $user->id)
            ->with([
                'program:id,user_id,nama,status,image',
                'program.user:id,name,phone',
                'offeredProgram:id,nama',
            ])
            ->latest()
            ->get();

        return view('activity.index', compact('myPrograms', 'incomingOffers', 'outgoingOffers'));
    }
}
