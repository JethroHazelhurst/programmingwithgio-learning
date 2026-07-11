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
                <td><?= htmlspecialchars($invoice->id) ?></td>
                <td><?= htmlspecialchars($invoice->invoice_number) ?></td>
                <td>£<?= number_format((float) $invoice->amount, 2) ?></td>
                <td><?= htmlspecialchars($invoice->status) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>