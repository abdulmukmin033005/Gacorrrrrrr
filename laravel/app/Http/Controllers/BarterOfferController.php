<?php

namespace App\Http\Controllers;

use App\Models\BarterOffer;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarterOfferController extends Controller
{
    public function store(Request $request, Program $program): RedirectResponse
    {
        if ($program->isTraded()) {
            return redirect()
                ->route('programs.show', $program)
                ->with('error', 'Barang ini sudah ditukar dan tidak menerima penawaran baru.');
        }

        if ($program->user_id === $request->user()->id) {
            return redirect()
                ->route('programs.show', $program)
                ->with('error', 'Anda tidak dapat mengajukan barter untuk barang milik Anda sendiri.');
        }

        $validated = $request->validate([
            'offered_program_id' => ['nullable', 'integer', 'exists:programs,id'],
            'offered_item_name' => ['nullable', 'string', 'max:120'],
            'message' => ['nullable', 'string', 'max:1000'],
        ], [
            'offered_program_id.exists' => 'Barang yang dipilih tidak ditemukan.',
            'offered_item_name.max' => 'Nama barang yang ditawarkan maksimal :max karakter.',
            'message.max' => 'Catatan penawaran maksimal :max karakter.',
        ]);

        $offeredProgram = null;
        if (! empty($validated['offered_program_id'])) {
            $offeredProgram = Program::query()
                ->where('id', $validated['offered_program_id'])
                ->where('user_id', $request->user()->id)
                ->where('id', '!=', $program->id)
                ->where('status', 'open')
                ->first();

            if (! $offeredProgram) {
                return back()
                    ->withInput()
                    ->withErrors(['offered_program_id' => 'Barang yang dipilih harus milik Anda dan masih tersedia.']);
            }
        }

        $offeredItemName = trim((string) ($validated['offered_item_name'] ?? ''));
        if ($offeredItemName === '' && $offeredProgram) {
            $offeredItemName = $offeredProgram->nama;
        }

        if ($offeredItemName === '') {
            return back()
                ->withInput()
                ->withErrors(['offered_item_name' => 'Pilih barang Anda atau tuliskan nama barang yang ingin ditukar.']);
        }

        BarterOffer::create([
            'program_id' => $program->id,
            'proposer_id' => $request->user()->id,
            'offered_program_id' => $offeredProgram?->id,
            'offered_item_name' => $offeredItemName,
            'message' => $validated['message'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('programs.show', $program)
            ->with('success', 'Penawaran barter berhasil dikirim! Pemilik barang akan meninjau tawaran Anda.');
    }

    public function accept(Request $request, BarterOffer $barterOffer): RedirectResponse
    {
        $barterOffer->loadMissing(['program', 'offeredProgram']);

        if (! $barterOffer->program->isOwnedBy($request->user())) {
            abort(403, 'Hanya pemilik barang atau admin yang dapat menerima tawaran.');
        }

        if ($barterOffer->status !== 'pending') {
            return redirect()
                ->route('programs.show', $barterOffer->program)
                ->with('error', 'Penawaran ini sudah diproses sebelumnya.');
        }

        DB::transaction(function () use ($barterOffer): void {
            $barterOffer->update(['status' => 'accepted']);

            BarterOffer::query()
                ->where('program_id', $barterOffer->program_id)
                ->where('id', '!=', $barterOffer->id)
                ->where('status', 'pending')
                ->update(['status' => 'rejected']);

            $barterOffer->program->update(['status' => 'traded']);

            if ($barterOffer->offeredProgram && $barterOffer->offeredProgram->status === 'open') {
                $barterOffer->offeredProgram->update(['status' => 'traded']);
            }
        });

        return redirect()
            ->route('programs.show', $barterOffer->program)
            ->with('success', 'Penawaran diterima! Status barang kini ditandai Sudah Ditukar.');
    }

    public function reject(Request $request, BarterOffer $barterOffer): RedirectResponse
    {
        $barterOffer->loadMissing('program');

        if (! $barterOffer->program->isOwnedBy($request->user())) {
            abort(403, 'Hanya pemilik barang atau admin yang dapat menolak tawaran.');
        }

        if ($barterOffer->status !== 'pending') {
            return redirect()
                ->route('programs.show', $barterOffer->program)
                ->with('error', 'Penawaran ini sudah diproses sebelumnya.');
        }

        $barterOffer->update(['status' => 'rejected']);

        return redirect()
            ->route('programs.show', $barterOffer->program)
            ->with('success', 'Penawaran barter telah ditolak.');
    }
}
