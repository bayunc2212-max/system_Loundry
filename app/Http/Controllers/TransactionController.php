<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Transaction;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $transactions = Transaction::query()
            ->with(['customer'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('invoice_no', 'like', '%'.$request->input('search').'%')
                    ->orWhereHas('customer', function ($q) use ($request) {
                        $q->where('name', 'like', '%'.$request->input('search').'%');
                    });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->when($request->filled('payment_status'), fn ($query) => $query->where('payment_status', $request->input('payment_status')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('transactions.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $services = Service::where('is_active', true)->orderBy('name')->get();

        $servicesForJs = $services->map(function (Service $service) {
            return [
                'id' => $service->id,
                'name' => $service->name,
                'price' => (float) $service->price,
                'unit_type' => $service->unit_type,
                'estimated_days' => $service->estimated_days,
            ];
        })->values();

        return view('transactions.create', compact('customers', 'services', 'servicesForJs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTransactionRequest $request)
    {
        $validated = $request->validated();

        try {
            $data = DB::transaction(function () use ($validated) {
                $services = Service::whereIn('id', collect($validated['items'])->pluck('service_id'))
                    ->where('is_active', true)
                    ->get()
                    ->keyBy('id');

                $items = collect($validated['items'])->map(function (array $item) use ($services) {
                    $service = $services->get($item['service_id']);

                    $quantity = (float) $item['quantity'];
                    $price = (float) $service->price;
                    $subtotal = round($price * $quantity, 2);

                    return [
                        'service_id' => $service->id,
                        'service_name' => $service->name,
                        'unit_type' => $service->unit_type,
                        'quantity' => $quantity,
                        'price' => $price,
                        'subtotal' => $subtotal,
                    ];
                });

                $total = round($items->sum('subtotal'), 2);
                $estimatedDays = $services->max('estimated_days');
                $entryDate = $validated['entry_date'];

                $transaction = Transaction::create([
                    'invoice_no' => $this->generateInvoiceNo($entryDate),
                    'customer_id' => $validated['customer_id'],
                    'user_id' => auth()->id(),
                    'entry_date' => $entryDate,
                    'estimated_date' => now()->parse($entryDate)->addDays($estimatedDays)->toDateString(),
                    'status' => 'diterima',
                    'payment_status' => 'belum_lunas',
                    'total' => $total,
                ]);

                $transaction->items()->createMany($items->all());

                return $transaction;
            });
        } catch (QueryException $e) {
            if ($e->getCode() === '23000') {
                throw ValidationException::withMessages([
                    'items' => 'Nomor invoice gagal dibuat, silakan coba lagi.',
                ]);
            }

            throw $e;
        }

        return redirect()
            ->route('transactions.show', $data)
            ->with('success', 'Transaksi '.$data->invoice_no.' berhasil disimpan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        $transaction->load(['customer', 'user', 'items']);

        return view('transactions.show', compact('transaction'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
        $customers = Customer::orderBy('name')->get();

        return view('transactions.edit', compact('transaction', 'customers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTransactionRequest $request, Transaction $transaction)
    {
        $transaction->update($request->validated());

        return redirect()
            ->route('transactions.show', $transaction)
            ->with('success', 'Transaksi '.$transaction->invoice_no.' berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        $transaction->delete();

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi '.$transaction->invoice_no.' berhasil dihapus.');
    }

    /**
     * Display the printable nota.
     */
    public function print(Transaction $transaction)
    {
        $transaction->load(['customer', 'user', 'items']);

        return view('transactions.print', compact('transaction'));
    }

    /**
     * Generate a unique invoice number in the format LND-YYYYMMDD-XXX.
     */
    private function generateInvoiceNo(string $entryDate): string
    {
        $datePart = now()->parse($entryDate)->format('Ymd');

        $lastInvoice = Transaction::where('invoice_no', 'like', 'LND-'.$datePart.'-%')
            ->orderByDesc('invoice_no')
            ->value('invoice_no');

        $sequence = $lastInvoice
            ? ((int) substr($lastInvoice, -3)) + 1
            : 1;

        if ($sequence > 999) {
            $sequence = 1;
        }

        return 'LND-'.$datePart.'-'.str_pad((string) $sequence, 3, '0', STR_PAD_LEFT);
    }
}
