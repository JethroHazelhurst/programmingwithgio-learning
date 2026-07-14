<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Invoice Number</th>
            <th>Amount</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($invoices as $invoice) : ?>
            <tr>
                <td><?= $invoice['id'] ?></td>
                <td><?= $invoice['invoice_number'] ?></td>
                <td>£<?= $invoice['amount'] ?></td>
                <td><?= \App\Enums\InvoiceStatus::tryFrom($invoice['status'])->toString() ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>