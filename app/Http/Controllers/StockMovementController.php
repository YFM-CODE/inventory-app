<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\StockMovement;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $query = StockMovement::with('item', 'user', 'approvedBy');

        if ($request->filled('type'))   $query->where('type', $request->type);
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('date_from')) $query->whereDate('transaction_date', '>=', $request->date_from);
        if ($request->filled('date_to'))   $query->whereDate('transaction_date', '<=', $request->date_to);
        if ($request->filled('search')) {
            $query->whereHas('item', fn($q) => $q->where('name', 'like', '%' . $request->search . '%'));
        }

        $movements = $query->latest()->paginate(15)->withQueryString();
        $pendingCount = StockMovement::where('status', 'pending')->count();
        return view('stock.index', compact('movements', 'pendingCount'));
    }

    public function create(Request $request)
    {
        $items = Item::where('is_active', true)->orderBy('name')->get();
        $type  = $request->get('type', 'in');
        return view('stock.create', compact('items', 'type'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'item_id'          => 'required|exists:items,id',
            'type'             => 'required|in:in,out,adjustment,return_in,return_out',
            'qty'              => 'required|integer|min:1',
            'price'            => 'nullable|numeric|min:0',
            'supplier'         => 'nullable|string|max:255',
            'customer'         => 'nullable|string|max:255',
            'notes'            => 'nullable|string',
            'transaction_date' => 'required|date',
        ]);

        $item        = Item::findOrFail($data['item_id']);
        $stockBefore = $item->stock_qty;

        // Staff input → pending; Admin → auto-approved
        $status = auth()->user()->isAdmin() ? 'approved' : 'pending';

        DB::transaction(function () use ($data, $item, $stockBefore, $status) {
            $movement = StockMovement::create([
                ...$data,
                'reference_no' => StockMovement::generateReference(),
                'user_id'      => auth()->id(),
                'stock_before' => $stockBefore,
                'stock_after'  => $stockBefore, // updated on approve
                'status'       => $status,
                'approved_by'  => $status === 'approved' ? auth()->id() : null,
                'approved_at'  => $status === 'approved' ? now() : null,
                'price'        => $data['price'] ?? 0,
            ]);

            if ($status === 'approved') {
                $this->applyMovement($item, $movement);
            }

            AuditLog::record('create', $movement, [], $movement->toArray());
        });

        $msg = $status === 'pending'
            ? 'Transaksi dikirim, menunggu persetujuan admin.'
            : 'Transaksi berhasil disimpan.';

        return redirect()->route('stock.index')->with('success', $msg);
    }

    public function approve(StockMovement $stockMovement)
    {
        if ($stockMovement->status !== 'pending') {
            return back()->with('error', 'Transaksi sudah diproses.');
        }

        DB::transaction(function () use ($stockMovement) {
            $item = $stockMovement->item;
            $this->applyMovement($item, $stockMovement);
            $stockMovement->update([
                'status'      => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);
            AuditLog::record('approve', $stockMovement, ['status' => 'pending'], ['status' => 'approved']);
        });

        return back()->with('success', 'Transaksi disetujui.');
    }

    public function reject(StockMovement $stockMovement)
    {
        if ($stockMovement->status !== 'pending') {
            return back()->with('error', 'Transaksi sudah diproses.');
        }
        $stockMovement->update(['status' => 'rejected']);
        AuditLog::record('reject', $stockMovement, ['status' => 'pending'], ['status' => 'rejected']);
        return back()->with('success', 'Transaksi ditolak.');
    }

    private function applyMovement(Item $item, StockMovement $movement): void
    {
        $stockBefore = $item->stock_qty;
        $newStock    = match($movement->type) {
            'in', 'return_in'   => $stockBefore + $movement->qty,
            'out', 'return_out' => max(0, $stockBefore - $movement->qty),
            'adjustment'        => $movement->qty,
            default             => $stockBefore,
        };
        $item->update(['stock_qty' => $newStock]);
        $movement->update(['stock_before' => $stockBefore, 'stock_after' => $newStock]);
    }
}