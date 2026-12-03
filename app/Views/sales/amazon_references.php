<?php foreach ($payments as $payment): ?>
    <?php if ($payment['payment_type'] === lang('Sales.amazon') && ($payment['reference_code'] ?? '') !== ''): ?>
        <div class="invoice-payment-references">
            <?= esc(lang('Sales.amazon')) ?> <?= esc(lang('Sales.reference_code')) ?>:
            <?= esc($payment['reference_code']) ?>
        </div>
    <?php endif; ?>
<?php endforeach; ?>
