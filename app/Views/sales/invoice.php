<?php
/**
 * @var string $sale_id_num
 * @var bool $print_after_sale
 * @var string $customer_info
 * @var string $invoice_number
 * @var string $transaction_date
 * @var float $total
 * @var bool $include_hsn
 * @var string $discount
 * @var array $cart
 * @var float $subtotal
 * @var array $taxes
 * @var array $payments
 * @var float $amount_change
 * @var string $barcode
 * @var int $sale_id
 * @var array $config
 */
?>

<?= view('partial/header') ?>

<?php
if (isset($error_message)) {
    echo '<div class="alert alert-dismissible alert-danger">' . esc($error_message) . '</div>';

    exit;
}
?>

<?php if (!empty($customer_email)): ?>
    <script type="text/javascript">
        $(document).ready(function() {
            const send_email = function() {
                $.get('<?= site_url() . "sales/sendPdf/$sale_id_num" ?>',
                    function(response) {
                        $.notify({
                            message: response.message
                        }, {
                            type: response.success ? 'success' : 'danger'
                        });
                    }, 'json'
                );
            };

            $("#show_email_button").click(send_email);

            <?php if (!empty($email_receipt)): ?>
                send_email();
            <?php endif; ?>
        });
    </script>
<?php endif; ?>

<?= view('partial/print_receipt', ['print_after_sale' => $print_after_sale, 'selected_printer' => 'invoice_printer']) ?>

<div class="print_hide" id="control_buttons" style="text-align: right;">
    <a href="javascript:printdoc();">
        <div class="btn btn-info btn-sm" id="show_print_button"><?= '<span class="glyphicon glyphicon-print">&nbsp;</span>' . lang('Common.print') ?></div>
    </a>
    <?php
    /* This line will allow to print and go back to sales automatically.
     * echo anchor("sales", '<span class="glyphicon glyphicon-print">&nbsp;</span>' . lang('Common.print'), ['class' => 'btn btn-info btn-sm', 'id' => 'show_print_button', 'onclick' => 'window.print();'));
     */
?>
    <?php if (isset($customer_email) && !empty($customer_email)): ?>
        <a href="javascript:void(0);">
            <div class="btn btn-info btn-sm" id="show_email_button"><?= '<span class="glyphicon glyphicon-envelope">&nbsp;</span>' . lang('Sales.send_invoice') ?></div>
        </a>
    <?php endif; ?>
    <?= anchor("sales", '<span class="glyphicon glyphicon-shopping-cart">&nbsp;</span>' . lang('Sales.register'), ['class' => 'btn btn-info btn-sm', 'id' => 'show_sales_button']) ?>
    <?= anchor("sales/manage", '<span class="glyphicon glyphicon-list-alt">&nbsp;</span>' . lang('Sales.takings'), ['class' => 'btn btn-info btn-sm', 'id' => 'show_takings_button']) ?>
</div>

<style>
    .sales-invoice {
        box-sizing: border-box;
        max-width: 210mm;
        min-height: 270mm;
        margin: 0 auto;
        padding: 14mm 18mm 8mm;
        display: flex;
        flex-direction: column;
        color: #171717;
        font-size: 10pt;
        line-height: 1.4;
    }

    .sales-invoice .invoice-brand {
        min-height: 23mm;
        text-align: right;
    }

    .sales-invoice .invoice-brand img {
        max-width: 40mm;
        max-height: 18mm;
    }

    .sales-invoice .invoice-addresses {
        display: flex;
        justify-content: space-between;
        gap: 8mm;
        margin: 7mm 0 12mm;
    }

    .sales-invoice .invoice-meta {
        align-self: flex-start;
        width: auto;
    }

    .sales-invoice th {
        text-align: left;
    }

    .sales-invoice .invoice-meta td {
        padding-left: 4mm;
        text-align: right;
    }

    .sales-invoice h1 {
        margin: 0 0 6mm;
        font-size: 14pt;
        font-weight: bold;
    }

    .sales-invoice .invoice-items {
        width: 100%;
        border-collapse: collapse;
    }

    .sales-invoice .invoice-items th,
    .sales-invoice .invoice-items td {
        padding: 1mm;
        vertical-align: top;
    }

    .sales-invoice .invoice-items thead,
    .sales-invoice .invoice-subtotal,
    .sales-invoice .invoice-total {
        background: #eaeaea;
    }

    .sales-invoice .item-name,
    .sales-invoice .invoice-total {
        font-weight: bold;
    }

    .sales-invoice .invoice-number-cell {
        text-align: right;
        white-space: nowrap;
    }

    .sales-invoice .invoice-subtotal td {
        border-top: 1px solid #ccc;
    }

    .sales-invoice .invoice-notes {
        margin-top: 6mm;
        overflow-wrap: anywhere;
    }

    .sales-invoice .invoice-footer {
        margin-top: auto;
        padding-top: 10mm;
        font-size: 8pt;
    }

    .sales-invoice .invoice-barcode {
        text-align: right;
        margin-bottom: 4mm;
    }

    .sales-invoice .invoice-company-details {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 5mm;
        overflow-wrap: anywhere;
    }

    @media print {
        @page {
            size: A4;
        }

        .sales-invoice {
            min-height: 250mm;
            padding: 5mm 8mm;
            print-color-adjust: exact;
        }

        .sales-invoice tr,
        .sales-invoice .invoice-addresses,
        .sales-invoice .invoice-footer {
            break-inside: avoid;
        }
    }
</style>

<main class="sales-invoice">
    <div class="invoice-brand">
        <?php if ($config['company_logo'] !== '') { ?>
            <img src="<?= esc(base_url('uploads/' . rawurlencode($config['company_logo'])), 'attr') ?>" alt="">
        <?php } ?>
    </div>

    <div class="invoice-addresses">
        <div>
            <?php if (isset($customer)) { ?>
                <?= nl2br(esc($customer_info)) ?>
            <?php } ?>
        </div>
        <table class="invoice-meta">
            <tr>
                <th scope="row"><?= lang('Sales.invoice_number') ?></th>
                <td><?= esc($invoice_number) ?></td>
            </tr>
            <tr>
                <th scope="row"><?= lang('Common.date') ?></th>
                <td><?= esc($transaction_date) ?></td>
            </tr>
            <?= view('sales/amazon_references', ['payments' => $payments]) ?>
        </table>
    </div>

    <h1><?= lang('Sales.invoice') ?> <?= esc($invoice_number) ?></h1>

    <?= view('sales/invoice_greeting') ?>

    <table class="invoice-items">
        <thead>
        <tr>
            <th><?= lang('Sales.position') ?></th>
            <?php
        $invoiceColumns = 6;
if ($include_hsn) {
    $invoiceColumns++;
    ?>
                <th><?= lang('Sales.hsn') ?></th>
            <?php } ?>
            <th><?= lang('Sales.item_name') ?></th>
            <th><?= lang('Sales.quantity') ?></th>
            <th><?= lang('Sales.price') ?></th>
            <th><?= lang('Sales.discount') ?></th>
            <?php
    if ($discount > 0) {
        $invoiceColumns++;
        ?>
                <th><?= lang('Sales.customer_discount') ?></th>
            <?php } ?>
            <th><?= lang('Sales.total') ?></th>
        </tr>
        </thead>
        <tbody>

        <?php
        $position = 0;

foreach ($cart as $item) {
    if ((int) $item['print_option'] === PRINT_YES) {
        ?>
                <tr class="item-row">
                    <td><?= ++$position ?>.</td>
                    <?php if ($include_hsn): ?>
                        <td style="text-align: center;"><?= esc($item['hsn_code']) ?></td>
                    <?php endif; ?>
                    <td class="item-name"><?= ($item['is_serialized'] || $item['allow_alt_description']) && !empty($item['description']) ? esc($item['description']) : esc($item['name'] . ' ' . $item['attribute_values']) ?></td>
                    <td style="text-align: center;"><?= to_quantity_decimals($item['quantity']) ?></td>
                    <td class="invoice-number-cell"><?= to_currency($item['price']) ?></td>
                    <td style="text-align: center;"><?= ($item['discount_type'] === FIXED) ? to_currency($item['discount']) : to_decimals($item['discount']) . '%' ?></td>
                    <?php if ($discount > 0): ?>
                        <td style="text-align: center;"><?= to_currency($item['discounted_total'] / $item['quantity']) ?></td>
                    <?php endif; ?>
                    <td class="invoice-number-cell"><?= to_currency($item['discounted_total']) ?></td>
                </tr>
                <?php if ($item['is_serialized']) { ?>
                    <tr class="item-row">
                        <td class="item-description" colspan="<?= $invoiceColumns - 1 ?>"></td>
                        <td style="text-align: center;"><?= esc($item['serialnumber'])    // TODO: `serialnumber` does not match variable naming conventions for this project.  Should be `serialNumber`?></td>
                    </tr>
        <?php
                }
    }
}
?>

        <tr class="invoice-subtotal">
            <td colspan="<?= $invoiceColumns - 1 ?>"><?= lang('Sales.sub_total') ?></td>
            <td class="invoice-number-cell" id="subtotal"><?= to_currency($subtotal) ?></td>
        </tr>

        <?php foreach ($taxes as $tax) { ?>
            <tr>
                <td colspan="<?= $invoiceColumns - 1 ?>"><?= (float) $tax['tax_rate'] . '% ' . esc($tax['tax_group']) ?></td>
                <td class="invoice-number-cell" id="taxes"><?= to_currency_tax($tax['sale_tax_amount']) ?></td>
            </tr>
        <?php } ?>

        <tr class="invoice-total">
            <td colspan="<?= $invoiceColumns - 1 ?>"><?= lang('Sales.total') ?></td>
            <td class="invoice-number-cell" id="total"><?= to_currency($total) ?></td>
        </tr>

        <?php if (!in_array(lang('Sales.amazon'), array_column($payments, 'payment_type'), true)): ?>
        <?php
$onlySaleCheck         = false;
$showGiftcardRemainder = false;

foreach ($payments as $payment) {
    $onlySaleCheck |= $payment['payment_type'] === lang('Sales.check');
    $splitPayment = explode(':', $payment['payment_type']);
    $showGiftcardRemainder |= $splitPayment[0] === lang('Sales.giftcard');
    ?>
            <tr>
                <td colspan="<?= $invoiceColumns - 1 ?>"><?= esc($splitPayment[0]) ?></td>
                <td class="invoice-number-cell" id="paid"><?= to_currency($payment['payment_amount'] * -1) ?></td>
            </tr>
        <?php } ?>

        <?php if (isset($cur_giftcard_value) && $showGiftcardRemainder) { ?>
            <tr>
                <td colspan="<?= $invoiceColumns - 1 ?>"><?= lang('Sales.giftcard_balance') ?></td>
                <td class="invoice-number-cell" id="giftcard"><?= to_currency($cur_giftcard_value) ?></td>
            </tr>
        <?php } ?>

        <?php if (!empty($payments)) { ?>
            <tr>
                <td colspan="<?= $invoiceColumns - 1 ?>"><?= lang($amount_change >= 0 ? ($onlySaleCheck ? 'Sales.check_balance' : 'Sales.change_due') : 'Sales.amount_due') ?></td>
                <td class="invoice-number-cell" id="change"><?= to_currency($amount_change) ?></td>
            </tr>
        <?php } ?>
        <?php endif; ?>

        </tbody>
    </table>

    <div class="invoice-notes">
        <p><?= nl2br(esc($config['payment_message'])) ?></p>
        <p><?= empty($comments) ? nl2br(esc($config['invoice_default_comments'])) : lang('Sales.comments') . ': ' . nl2br(esc($comments)) ?></p>
        <p><?= nl2br(esc($config['return_policy'])) ?></p>
    </div>

    <div class="invoice-footer">
        <div class="invoice-barcode">
            <?= $barcode ?><br>
            <?= esc($sale_id) ?>
        </div>
        <div class="invoice-company-details">
            <div>
                <?php if ($config['receipt_show_company_name']) { ?>
                    <strong><?= esc($config['company']) ?></strong><br>
                <?php } ?>
                <?= nl2br(esc($config['address'])) ?>
            </div>
            <div>
                <?php foreach (['phone' => 'Config.phone', 'email' => 'Common.email', 'website' => 'Config.website', 'fax' => 'Config.fax'] as $field => $label) { ?>
                    <?php if (($config[$field] ?? '') !== '') { ?>
                        <div><?= esc(lang($label)) ?>: <?= esc($config[$field]) ?></div>
                    <?php } ?>
                <?php } ?>
            </div>
            <div>
                <?php if (($config['tax_id'] ?? '') !== '') { ?>
                    <div><?= esc(lang('Sales.tax_id')) ?>: <?= esc($config['tax_id']) ?></div>
                <?php } ?>
                <?php if (($config['account_number'] ?? '') !== '') { ?>
                    <div><?= esc(lang('Sales.account_number')) ?>: <?= esc($config['account_number']) ?></div>
                <?php } ?>
            </div>
        </div>
    </div>
</main>

<script type="text/javascript">
    $(window).on("load", function() {
        // Install firefox addon in order to use this plugin
        if (window.jsPrintSetup) {
            <?php if (!$config['print_header']) { ?>
                // Set page header
                jsPrintSetup.setOption('headerStrLeft', '');
                jsPrintSetup.setOption('headerStrCenter', '');
                jsPrintSetup.setOption('headerStrRight', '');
            <?php } ?>

            <?php if (!$config['print_footer']) { ?>
                // Set empty page footer
                jsPrintSetup.setOption('footerStrLeft', '');
                jsPrintSetup.setOption('footerStrCenter', '');
                jsPrintSetup.setOption('footerStrRight', '');
            <?php } ?>
        }
    });
</script>

<?= view('partial/footer') ?>
