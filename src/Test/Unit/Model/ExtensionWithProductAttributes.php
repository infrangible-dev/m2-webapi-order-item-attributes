<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\WebapiOrderItemAttributes\Test\Unit\Model;

use Infrangible\WebapiOrderItemAttributes\Api\Data\ProductAttributeInterface;
use Magento\Sales\Api\Data\OrderItemExtension;

/**
 * Extension attributes with the methods Magento only generates in a shop with the enabled module.
 */
class ExtensionWithProductAttributes extends OrderItemExtension
{
    /** @var ProductAttributeInterface[]|null */
    private ?array $productAttributes = null;

    /**
     * Returns the product attributes.
     *
     * @return ProductAttributeInterface[]|null
     */
    public function getProductAttributes(): ?array
    {
        return $this->productAttributes;
    }

    /**
     * Sets the product attributes.
     *
     * @param ProductAttributeInterface[]|null $productAttributes
     *
     * @return $this
     */
    public function setProductAttributes($productAttributes): static
    {
        $this->productAttributes = $productAttributes;

        return $this;
    }
}
