<?php

declare(strict_types = 1);

namespace App\Services;

class InvoiceService
{
    public function __construct(
        private SalesTaxService $salesTaxService,
        private PaymentGatewayServiceInterface $gatewayService,
        private EmailService $emailService
    ) {
    }
    public function process(array $customer, float $amount)
    {
        // 1. calculate sales tax
        $tax = $this->salesTaxService->calculate($amount, $customer);

        // 2. process invoice
        if (! $this->gatewayService->charge($customer, $amount, $tax)) {
            return false;
        }

        // 3. send receipt
        $this->emailService->send($customer, 'receipt');

        // return "Invoice created";
        return true;
    }
}