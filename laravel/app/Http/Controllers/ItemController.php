<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function toggleStatus(Request $request, Item $item): RedirectResponse
    {
        if (! $item->isOwnedBy($request->user())) {
            abort(403, 'Anda tidak memiliki izin untuk mengubah status barang ini.');
        }

        $nextStatus = $item->status === 'traded' ? 'open' : 'traded';
        $item->update(['status' => $nextStatus]);

        $message = $nextStatus === 'traded'
            ? 'Barang ditandai Sudah Ditukar.'
            : 'Barang dibuka kembali untuk barter.';

        return redirect()
            ->route('programs.index')
            ->with('success', $message);
    }

    public function destroy(Request $request, Item $item): RedirectResponse
    {
        if (! $item->isOwnedBy($request->user())) {
            abort(403, 'Anda tidak memiliki izin untuk menghapus barang ini.');
        }

        $item->delete();

        return redirect()
            ->route('programs.index')
            ->with('success', 'Barang berhasil dihapus.');
    }
}
