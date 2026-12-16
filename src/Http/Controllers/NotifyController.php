<?php

namespace Payerurl\Http\Controllers;

use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Payerurl\Events\PaymentNotifyCancelled;
use Payerurl\Events\PaymentNotifySuccess;

class NotifyController extends Controller
{
    public function payerurlCallback(Request $request)
    {
        /**
         * Payerurl API credentials
         *
         * Refuse every callback until both credentials are configured.
         * Verifying against an empty key would let anyone forge a valid signature.
         */
        $payerurl_public_key = (string) config('payerurl.public_key');
        $payerurl_secret_key = (string) config('payerurl.secret_key');

        if (trim($payerurl_public_key) === '' || trim($payerurl_secret_key) === '') {
            return response()->json([
                'status' => 2030,
                'message' => 'Payerurl credentials are not configured'
            ], 403);
        }

        /**
         * Get Authorization (header, or authStr field as fallback)
         */
        if ($request->header('Authorization')) {
            $authStr = preg_replace('/^Bearer\s+/i', '', (string) $request->header('Authorization'));
        } elseif ($request->has('authStr')) {
            $authStr = (string) $request->input('authStr');
        } else {
            return response()->json([
                'status' => 2030,
                'message' => 'Authorization not found'
            ], 401);
        }

        $decoded = base64_decode($authStr, true);
        $auth = $decoded === false ? [] : explode(':', $decoded, 2);

        if (count($auth) !== 2 || $auth[0] === '' || $auth[1] === '') {
            return response()->json([
                'status' => 2030,
                'message' => 'Authorization not valid'
            ], 401);
        }

        /**
         * Check Public Key
         */
        if (!hash_equals($payerurl_public_key, $auth[0])) {
            return response()->json([
                'status' => 2030,
                'message' => "Public key doesn't match"
            ], 401);
        }

        /**
         * Get Data
         */
        $GETDATA = [
            'order_id'             => $request->order_id,
            'ext_transaction_id'   => $request->ext_transaction_id,
            'transaction_id'       => $request->transaction_id,
            'status_code'          => $request->status_code,
            'note'                 => $request->note,
            'confirm_rcv_amnt'     => $request->confirm_rcv_amnt,
            'confirm_rcv_amnt_curr'=> $request->confirm_rcv_amnt_curr,
            'coin_rcv_amnt'        => $request->coin_rcv_amnt,
            'coin_rcv_amnt_curr'   => $request->coin_rcv_amnt_curr,
            'txn_time'             => $request->txn_time,
        ];

        /**
         * Signature check
         *
         * Runs before any status is handled, so cancellations are verified too.
         */
        $signed = $GETDATA;
        ksort($signed);

        $signature = hash_hmac('sha256', http_build_query($signed), $payerurl_secret_key);

        if (!hash_equals($signature, $auth[1])) {
            return response()->json([
                'status' => 2030,
                'message' => 'Signature not matched'
            ], 401);
        }

        /**
         * Validation
         */
        if (empty($GETDATA['transaction_id'])) {
            return response()->json([
                'status' => 2050,
                'message' => 'Transaction ID not found'
            ]);
        }

        if (empty($GETDATA['order_id'])) {
            return response()->json([
                'status' => 2050,
                'message' => 'Order ID not found'
            ]);
        }

        if (config('payerurl.log_notifications', false)) {
            Log::info('Payerurl Callback', $GETDATA);
        }

        /**
         * Order Cancelled
         */
        if ($GETDATA['status_code'] == 20000) {
            event(new PaymentNotifyCancelled($GETDATA));

            return response()->json([
                'status' => 20000,
                'message' => 'Order Cancelled'
            ]);
        }

        /**
         * Order Not Complete
         */
        if ($GETDATA['status_code'] != 200) {
            return response()->json([
                'status' => 2050,
                'message' => 'Order not complete'
            ]);
        }

        event(new PaymentNotifySuccess($GETDATA));

        return response()->json([
            'status' => 2040,
            'message' => 'Order updated successfully'
        ]);
    }
}
