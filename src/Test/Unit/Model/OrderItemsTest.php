<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\WebapiOrderItemAttributes\Test\Unit\Model;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Stores;
use Infrangible\WebapiOrderItemAttributes\Api\Data\ProductAttributeInterface;
use Infrangible\WebapiOrderItemAttributes\Api\Data\ProductAttributeInterfaceFactory;
use Infrangible\WebapiOrderItemAttributes\Model\Data\ProductAttribute;
use Infrangible\WebapiOrderItemAttributes\Model\OrderItems;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\ResourceModel\Product\Collection;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\Eav\Model\Config;
use Magento\Eav\Model\Entity\Attribute\AbstractAttribute;
use Magento\Eav\Model\Entity\Attribute\Frontend\AbstractFrontend;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Phrase;
use Magento\Sales\Api\Data\OrderItemExtension;
use Magento\Sales\Api\Data\OrderItemExtensionFactory;
use Magento\Sales\Api\Data\OrderItemInterface;
use PHPUnit\Framework\TestCase;

/**
 * Tests the product attributes of order items.
 */
class OrderItemsTest extends TestCase
{
    /**
     * Options have their ID and their text, and attributes without value are missing.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testAddProductAttributes(): void
    {
        $extensionAttributes = new ExtensionWithProductAttributes();

        $this->createOrderItems('color,sale,ean,empty', 1)->addProductAttributes(
            [$this->createOrderItem(7, $extensionAttributes)]
        );

        $productAttributes = array_map(
            static fn (ProductAttributeInterface $attribute): array => [
                $attribute->getCode(),
                $attribute->getValue(),
                $attribute->getText()
            ],
            $extensionAttributes->getProductAttributes() ?? []
        );

        $this->assertSame(
            [['color', '12', 'Red'], ['sale', '1', 'Yes'], ['ean', '400', '400']],
            $productAttributes
        );
    }

    /**
     * Order items of deleted products stay as they are.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testDeletedProduct(): void
    {
        $extensionAttributes = new ExtensionWithProductAttributes();

        $this->createOrderItems('color', 1)->addProductAttributes([$this->createOrderItem(8, $extensionAttributes)]);

        $this->assertNull($extensionAttributes->getProductAttributes());
    }

    /**
     * Without attributes in the settings, no products are loaded.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testNoAttributes(): void
    {
        $extensionAttributes = new ExtensionWithProductAttributes();

        $this->createOrderItems('', 0)->addProductAttributes([$this->createOrderItem(7, $extensionAttributes)]);

        $this->assertNull($extensionAttributes->getProductAttributes());
    }

    /**
     * Creates an order item.
     *
     * @param int $productId
     * @param OrderItemExtension $extensionAttributes
     *
     * @return OrderItemInterface
     */
    private function createOrderItem(int $productId, OrderItemExtension $extensionAttributes): OrderItemInterface
    {
        $orderItem = $this->createStub(OrderItemInterface::class);
        $orderItem->method('getStoreId')->willReturn(1);
        $orderItem->method('getProductId')->willReturn($productId);
        $orderItem->method('getExtensionAttributes')->willReturn($extensionAttributes);

        return $orderItem;
    }

    /**
     * Creates the model for a shop with the product 7.
     *
     * @param string $attributeCodes
     * @param int $collections expected number of loaded product collections
     *
     * @return OrderItems
     */
    private function createOrderItems(string $attributeCodes, int $collections): OrderItems
    {
        $storeHelper = $this->createStub(Stores::class);
        $storeHelper->method('getStoreConfig')->willReturn($attributeCodes);

        $eavConfig = $this->createStub(Config::class);
        $eavConfig->method('getAttribute')->willReturnCallback(
            fn (string $entityType, string $code): AbstractAttribute => $this->createAttribute(
                match ($code) {
                    'color' => 'Red',
                    'sale' => new Phrase('Yes'),
                    default => null
                }
            )
        );

        $product = $this->createStub(Product::class);
        $product->method('getId')->willReturn('7');
        $product->method('getData')->willReturnMap(
            [['color', null, '12'], ['sale', null, '1'], ['ean', null, '400'], ['empty', null, null]]
        );

        $collection = $this->createStub(Collection::class);
        $collection->method('getItems')->willReturn([$product]);

        $collectionFactory = $this->createMock(CollectionFactory::class);
        $collectionFactory->expects($this->exactly($collections))->method('create')->willReturn($collection);

        $productAttributeFactory = $this->createStub(ProductAttributeInterfaceFactory::class);
        $productAttributeFactory->method('create')->willReturnCallback(
            static fn (): ProductAttribute => new ProductAttribute()
        );

        return new OrderItems(
            $storeHelper,
            new Variables(),
            $eavConfig,
            $collectionFactory,
            $this->createStub(OrderItemExtensionFactory::class),
            $productAttributeFactory
        );
    }

    /**
     * Creates an attribute.
     *
     * @param Phrase|string|null $text text of the option, or null for attributes without options
     *
     * @return AbstractAttribute
     */
    private function createAttribute(Phrase|string|null $text): AbstractAttribute
    {
        $frontend = $this->createStub(AbstractFrontend::class);
        $frontend->method('getValue')->willReturn($text);

        $attribute = $this->createStub(AbstractAttribute::class);
        $attribute->method('getId')->willReturn('5');
        $attribute->method('usesSource')->willReturn($text !== null);
        $attribute->method('getFrontend')->willReturn($frontend);

        return $attribute;
    }
}
