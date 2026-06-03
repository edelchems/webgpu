<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    public function index()
    {
        $paymentMethods = PaymentMethod::latest()->get();
        return view('admin.payment_methods.index', compact('paymentMethods'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'account_number' => 'nullable|string|max:255',
            'account_name' => 'nullable|string|max:255',
            'fee_type' => 'required|in:fixed,percent',
            'fee_amount' => 'required|numeric|min:0',
            'instruction' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        PaymentMethod::create([
            'name' => $request->name,
            'account_number' => $request->account_number,
            'account_name' => $request->account_name,
            'fee_type' => $request->fee_type,
            'fee_amount' => $request->fee_amount,
            'instruction' => $request->instruction,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return back()->with('success', 'Metode Pembayaran berhasil ditambahkan!');
    }

    public function update(Request $request, PaymentMethod $paymentMethod)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'account_number' => 'nullable|string|max:255',
            'account_name' => 'nullable|string|max:255',
            'fee_type' => 'required|in:fixed,percent',
            'fee_amount' => 'required|numeric|min:0',
            'instruction' => 'nullable|string',
        ]);

        $paymentMethod->update([
            'name' => $request->name,
            'account_number' => $request->account_number,
            'account_name' => $request->account_name,
            'fee_type' => $request->fee_type,
            'fee_amount' => $request->fee_amount,
            'instruction' => $request->instruction,
            'is_active' => $request->has('is_active') ? true : false,
        ]);

        return back()->with('success', 'Metode Pembayaran berhasil diperbarui!');
    }

    public function destroy(PaymentMethod $paymentMethod)
    {
        $paymentMethod->delete();
        return back()->with('success', 'Metode Pembayaran berhasil dihapus!');
    }
}
