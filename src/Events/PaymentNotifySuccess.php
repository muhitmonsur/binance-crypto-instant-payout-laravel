<?php

namespace Payerurl\Events;

/**
 * Fired when Payerurl confirms a payment (status_code 200).
 *
 * The callback signature has been verified before this event fires.
 * Listeners must still check that payload['order_id'] is an order
 * that was paid with Payerurl, and (for payments) that the received
 * amount matches the order total, before changing the order.
 */
class PaymentNotifySuccess
{
    /**
     * @var array
     */
    public $payload;

    public function __construct(array $payload)
    {
        $this->payload = $payload;
    }
}
