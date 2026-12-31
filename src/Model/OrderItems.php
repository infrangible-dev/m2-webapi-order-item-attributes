<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\WebapiOrderItemAttributes\Model;

use FeWeDev\Base\Variables;
use Infrangible\Core\Helper\Stores;
use Infrangible\WebapiOrderItemAttributes\Api\Data\ProductAttributeInterface;
use Infrangible\WebapiOrderItemAttributes\Api\Data\ProductAttributeInterfaceFactory;
use Magento\Catalog\Model\Product;
use Magento\Catalog\Model\ResourceModel\Product\CollectionFactory;
use Magento\Eav\Model\Config;
use Magento\Eav\Model\Entity\Attribute\AbstractAttribute;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Phrase;
use Magento\Sales\Api\Data\OrderItemExtensionFactory;
use Magento\Sales\Api\Data\OrderItemInterface;

/**
 * Adds the attributes of the products to order items.
 */
class OrderItems
{
    private const CONFIG_PATH = 'webapi/infrangible_webapiorderitemattributes/product_attributes';

    /**
     * @param Stores $storeHelper
     * @param Variables $variables
     * @param Config $eavConfig
     * @param CollectionFactory $productCollectionFactory
     * @param OrderItemExtensionFactory $orderItemExtensionFactory
     * @param ProductAttributeInterfaceFactory $productAttributeFactory
     */
    public function __construct(
        protected Stores $storeHelper,
        protected Variables $variables,
        protected Config $eavConfig,
        protected CollectionFactory $productCollectionFactory,
        protected OrderItemExtensionFactory $orderItemExtensionFactory,
        protected ProductAttributeInterfaceFactory $productAttributeFactory
    ) {
    }

    /**
     * Adds the attributes of the settings. The products are loaded with one query per store view.
     *
     * @param OrderItemInterface[] $orderItems
     *
     * @return void
     * @throws LocalizedException
     */
    public function addProductAttributes(array $orderItems): void
    {
        $attributes = $this->getAttributes();

        if ($attributes === []) {
            return;
        }

        $storeItems = [];

        foreach ($orderItems as $orderItem) {
            $storeItems[ $this->variables->intValue($orderItem->getStoreId() ?? 0) ][] = $orderItem;
        }

        foreach ($storeItems as $storeId => $items) {
            $products = $this->getProducts($storeId, $items, array_keys($attributes));

            foreach ($items as $orderItem) {
                $product = $products[ $this->variables->intValue($orderItem->getProductId() ?? 0) ] ?? null;

                if ($product !== null) {
                    $extensionAttributes =
                        $orderItem->getExtensionAttributes() ?? $this->orderItemExtensionFactory->create();
                    $extensionAttributes->setProductAttributes($this->getProductAttributes($product, $attributes));
                    $orderItem->setExtensionAttributes($extensionAttributes);
                }
            }
        }
    }

    /**
     * Returns the attributes of the settings by their code, without deleted ones.
     *
     * @return array
     * @phpstan-return array<string, AbstractAttribute>
     * @throws LocalizedException
     */
    private function getAttributes(): array
    {
        $attributeCodes = explode(
            ',',
            $this->variables->stringValueOrDefault($this->storeHelper->getStoreConfig(self::CONFIG_PATH, ''))
        );

        $attributes = [];

        foreach (array_filter(array_map('trim', $attributeCodes)) as $attributeCode) {
            $attribute = $this->eavConfig->getAttribute(Product::ENTITY, $attributeCode);

            if ($attribute->getId()) {
                $attributes[ $attributeCode ] = $attribute;
            }
        }

        return $attributes;
    }

    /**
     * Loads the products of order items by their IDs. Deleted products are missing.
     *
     * @param int $storeId
     * @param OrderItemInterface[] $orderItems
     * @param string[] $attributeCodes
     *
     * @return Product[]
     * @phpstan-return array<int, Product>
     */
    private function getProducts(int $storeId, array $orderItems, array $attributeCodes): array
    {
        $productIds = array_map(
            fn (OrderItemInterface $orderItem): int => $this->variables->intValue($orderItem->getProductId() ?? 0),
            $orderItems
        );

        $collection = $this->productCollectionFactory->create();

        $collection->setStoreId($storeId);
        $collection->addAttributeToSelect($attributeCodes);
        $collection->addIdFilter(array_values(array_unique($productIds)));

        $products = [];

        foreach ($collection->getItems() as $product) {
            if ($product instanceof Product) {
                $products[ $this->variables->intValue($product->getId()) ] = $product;
            }
        }

        return $products;
    }

    /**
     * Returns the attributes of a product that have a value.
     *
     * @param Product $product
     * @param array $attributes
     *
     * @phpstan-param array<string, AbstractAttribute> $attributes
     *
     * @return ProductAttributeInterface[]
     */
    private function getProductAttributes(Product $product, array $attributes): array
    {
        $productAttributes = [];

        foreach ($attributes as $attributeCode => $attribute) {
            $value = $product->getData($attributeCode);
            $value = is_array($value) ? implode(',', array_filter($value, 'is_scalar')) :
                $this->variables->stringValueOrDefault($value);

            if ($value === '') {
                continue;
            }

            $text = $attribute->usesSource() ? $attribute->getFrontend()->getValue($product) : $value;

            $productAttributes[] = $this->productAttributeFactory->create()
                ->setCode($attributeCode)
                ->setValue($value)
                ->setText(
                    $text instanceof Phrase ? $text->render() : $this->variables->stringValueOrDefault($text)
                );
        }

        return $productAttributes;
    }
}
