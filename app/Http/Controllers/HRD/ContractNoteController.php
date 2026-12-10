<?php

namespace App\Http\Controllers\HRD;

use App\Http\Controllers\Controller;
use App\Models\HRD\Contract;
use App\Models\HRD\ContractNote;
use Illuminate\Http\Request;

class ContractNoteController extends Controller
{
    public function index(Contract $contract)
    {
        abort_unless(auth()->user()->can('read-contracts'), 403);

        $notes = $contract->notes()->with('author:id,name')->get()->map(fn ($n) => [
            'id'     => $n->id,
            'note'   => $n->note,
            'author' => $n->author->name ?? '-',
            'date'   => $n->created_at->translatedFormat('d M Y H:i'),
            'mine'   => $n->user_id === auth()->id(),
        ]);

        return response()->json($notes);
    }

    public function store(Request $request, Contract $contract)
    {
        abort_unless(auth()->user()->can('edit-contracts'), 403);

        $data = $request->validate([
            'note' => ['required', 'string', 'max:2000'],
        ]);

        $contract->notes()->create([
            'user_id' => auth()->id(),
            'note'    => $data['note'],
        ]);

        return response()->json([
            'ok'    => true,
            'count' => $contract->notes()->count(),
        ]);
    }

    public function destroy(ContractNote $note)
    {
        abort_unless($note->user_id === auth()->id(), 403);

        $contractId = $note->contract_id;
        $note->delete();

        return response()->json([
            'ok'    => true,
            'count' => ContractNote::where('contract_id', $contractId)->count(),
        ]);
    }
}