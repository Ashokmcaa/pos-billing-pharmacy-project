<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Log;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use App\Models\Sale;
use App\Models\Payment;

class PaymentController extends Controller
{
    /**
     * Pay a sale with one or more payment methods (split)
     * Expect payload: { payments: [{method, amount, meta?}, ...] }
     */
    public function paySale(Request $request, $saleId)
    {
        $sale = Sale::findOrFail($saleId);

        $request->validate([
            'payments' => 'required|array|min:1',
            'payments.*.method' => 'required|string',
            'payments.*.amount' => 'required|numeric|min:0.01',
            'payments.*.meta' => 'nullable|array',
        ]);

        $paymentsInput = $request->input('payments', []);

        // total sum check (use bccomp for float safe compare)
        $sum = array_reduce($paymentsInput, fn($carry, $p) => $carry + (float)($p['amount'] ?? 0), 0.0);

        if (bccomp((string)$sum, (string)$sale->total_amount, 2) !== 0) {
            return response()->json(['error' => 'Payment amounts do not match sale total'], 422);
        }

        DB::beginTransaction();
        try {
            foreach ($paymentsInput as $p) {
                $method = $p['method'];
                $amount = (float)$p['amount'];
                $meta   = $p['meta'] ?? null;

                // create payment record
                $payment = Payment::create([
                    'payment_no' => 'PAY-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
                    'method' => $method,
                    'amount' => $amount,
                    // for offline methods mark success immediately; for gateways keep pending
                    'status' => in_array($method, ['cash']) ? 'success' : 'pending',
                    'meta' => $meta,
                    'user_id' => $request->user()?->id ?? null,
                ]);

                // attach to sale pivot
                $sale->payments()->attach($payment->id, ['amount' => $amount]);

                // If method is gateway (card/upi/wallet) you should call gateway here
                // and update payment->status after confirmation (webhook/callback).
                // Example: if method === 'card_terminal_offline' you could set success.
            }

            // recompute paid amount
            $paid = $sale->payments()->sum('sale_payments.amount');

            if (bccomp((string)$paid, (string)$sale->total_amount, 2) === 0) {
                $sale->status = 'paid';
            } else {
                $sale->status = 'partial';
            }
            $sale->save();

            DB::commit();

            return response()->json(['success' => true, 'sale' => $sale->load('payments')], 201);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('paySale error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json(['error' => 'Payment processing failed', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Example webhook/callback handler from a gateway.
     * Gateways will POST txn result; update Payment record.
     */
    public function gatewayWebhook(Request $request)
    {
        // Implement gateway-specific signature verification
        $payload = $request->all();

        // Example expected: ['payment_no' => 'PAY-...', 'status'=>'success','txn_id'=>'...','meta'=>[...] ]
        $paymentNo = $payload['payment_no'] ?? null;
        if (!$paymentNo) {
            return response()->json(['error' => 'payment_no missing'], 400);
        }

        $payment = Payment::where('payment_no', $paymentNo)->first();
        if (!$payment) {
            return response()->json(['error' => 'payment not found'], 404);
        }

        $status = $payload['status'] ?? 'failed';
        $meta   = $payload['meta'] ?? null;

        $payment->status = $status;
        if ($meta) {
            $existing = (array)$payment->meta;
            $payment->meta = array_merge($existing, $meta);
        }
        $payment->save();

        // If success -> ensure related sale status updated
        if ($status === 'success') {
            foreach ($payment->sales as $sale) {
                $paid = $sale->payments()->sum('sale_payments.amount');
                if (bccomp((string)$paid, (string)$sale->total_amount, 2) === 0) {
                    $sale->update(['status' => 'paid']);
                }
            }
        }

        return response()->json(['ok' => true]);
    }
}
