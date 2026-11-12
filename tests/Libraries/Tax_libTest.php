<?php

namespace Tests\Libraries;

use App\Libraries\Sale_lib;
use App\Libraries\Tax_lib;
use App\Models\Customer;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;
use Tests\Support\OsposConfigFixtureTrait;

/**
 * @internal
 */
final class Tax_libTest extends CIUnitTestCase
{
    use OsposConfigFixtureTrait;

    private int $priorScale;

    protected function setUp(): void
    {
        parent::setUp();
        $this->priorScale = bcscale();
    }

    protected function tearDown(): void
    {
        bcscale($this->priorScale);
        parent::tearDown();
    }

    public function testGetTaxes_AppliesCustomRateInsteadOfDestinationTaxes(): void
    {
        bcscale(4);
        $this->injectOsposSettings(['tax_decimals' => 2, 'currency_decimals' => 2, 'totals_decimals' => 2]);
        helper('tax');
        $saleLib = $this->getMockBuilder(Sale_lib::class)->disableOriginalConstructor()->getMock();
        $saleLib->method('getCustomTaxPercent')->willReturn('10');
        $saleLib->method('get_mode')->willReturn('sale');
        $saleLib->method('get_customer')->willReturn(-1);
        $saleLib->method('get_item_total')->willReturn('90.00');
        $customer = $this->getMockBuilder(Customer::class)->disableOriginalConstructor()->getMock();
        $customer->method('getInfo')->willReturn((object) ['taxable' => true]);
        $reflection = new ReflectionClass(Tax_lib::class);
        $taxLib     = $reflection->newInstanceWithoutConstructor();

        foreach (['sale_lib' => $saleLib, 'customer' => $customer, 'config' => ['use_destination_based_tax' => true, 'tax_included' => false]] as $name => $value) {
            $reflection->getProperty($name)->setValue($taxLib, $value);
        }
        $cart                = [['item_id' => 1, 'line' => 1, 'quantity' => '1', 'price' => '100', 'discount' => '10', 'discount_type' => 0]];
        [$taxes, $itemTaxes] = $taxLib->get_taxes($cart);
        $this->assertCount(1, $taxes);
        $this->assertEquals(9, array_values($taxes)[0]['sale_tax_amount']);
        $this->assertSame('10', $itemTaxes[0]['percent']);
        $this->assertEquals(9, $itemTaxes[0]['item_tax_amount']);
    }
}
