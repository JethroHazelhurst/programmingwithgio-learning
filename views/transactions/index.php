<!doctype html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport"
              content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Document</title>
    </head>
    <body>

        <a href="/transactions/upload">Upload transactions</a>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Check</th>
                    <th>Description</th>
                    <th>Amount</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($transactions as $transaction) : ?>
                    <tr>
                        <td><?= $transaction['transaction_id'] ?></td>
                        <td><?= $transaction['transaction_check'] ?></td>
                        <td><?= $transaction['transaction_description'] ?></td>
                        <?php if ($transaction['transaction_amount'] > 0) : ?>
                            <td style="color: green">$<?= $transaction['transaction_amount'] ?></td>
                        <?php else : ?>
                            <td style="color: red"><?= str_replace('-', '-$', $transaction['transaction_amount']) ?></td>
                        <?php endif; ?>
                        <td>
                            <?= htmlspecialchars((new DateTime($transaction['transaction_date']))->format('M j, Y')) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>

            <tfoot>
                <tr>
                    <td colspan="3"><strong>Total</strong></td>
                    <td>
                        <strong>
                            <?= htmlspecialchars(number_format((float) $total, 2)) ?>
                        </strong>
                    </td>
                    <td></td>
                </tr>
            </tfoot>
        </table>

    </body>
</html>
