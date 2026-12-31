<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\WebapiOrderItemAttributes\Plugin\Sales\Api;

use Infrangible\WebapiOrderItemAttributes\Model\OrderItems;
use Magento\Framework\Exception\LocalizedException;
use Magento\Sales\Api\Data\OrderItemInterface;
use Magento\Sales\Api\Data\OrderItemSearchResultInterface;
use Magento\Sales\Api\OrderItemRepositoryInterface as Subject;

/**
 * Adds the attributes of the products to order items in the API.
 */
class OrderItemRepositoryInterface
{
    /**
     * @param OrderItems $orderItems
     */
    public function __construct(protected OrderItems $orderItems)
    {
    }

    /**
     * Adds the attributes to an order item.
     *
     * @param Subject $subject
     * @param OrderItemInterface $result
     *
     * @return OrderItemInterface
     * @throws LocalizedException
     * @noinspection PhpUnusedParameterInspection the signature of the plugin is given
     */
    public function afterGet(Subject $subject, OrderItemInterface $result): OrderItemInterface
    {
        $this->orderItems->addProductAttributes([$result]);

        return $result;
    }

    /**
     * Adds the attributes to a list.
     *
     * @param Subject $subject
     * @param OrderItemSearchResultInterface $result
     *
     * @return OrderItemSearchResultInterface
     * @throws LocalizedException
     * @noinspection PhpUnusedParameterInspection the signature of the plugin is given
     */
    public function afterGetList(
        Subject $subject,
        OrderItemSearchResultInterface $result
    ): OrderItemSearchResultInterface {
        $this->orderItems->addProductAttributes($result->getItems());

        return $result;
    }
}
