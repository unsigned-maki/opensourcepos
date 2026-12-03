<?php foreach ($payments as $payment): ?>
    <?php if ((string) $payment['payment_type'] === lang('Sales.amazon') && (string) ($payment['reference_code'] ?? '') !== ''): ?>
        <tr class="invoice-payment-references">
            <th class="meta-head" scope="row"><?= esc(lang('Sales.invoice_reference')) ?></th>
            <td><?= esc($payment['reference_code']) ?></td>
        </tr>
    <?php endif; ?>
<?php endforeach; ?>
