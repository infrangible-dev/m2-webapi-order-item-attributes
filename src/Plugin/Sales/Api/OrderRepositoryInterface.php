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
use Magento\Sales\Api\Data\OrderInterface;
use Magento\Sales\Api\Data\OrderSearchResultInterface;
use Magento\Sales\Api\OrderRepositoryInterface as Subject;

/**
 * Adds the attributes of the products to the items of orders in the API.
 */
class OrderRepositoryInterface
{
    /**
     * @param OrderItems $orderItems
     */
    public function __construct(protected OrderItems $orderItems)
    {
    }

    /**
     * Adds the attributes to the items of an order.
     *
     * @param Subject $subject
     * @param OrderInterface $result
     *
     * @return OrderInterface
     * @throws LocalizedException
     * @noinspection PhpUnusedParameterInspection the signature of the plugin is given
     */
    public function afterGet(Subject $subject, OrderInterface $result): OrderInterface
    {
        $this->orderItems->addProductAttributes($result->getItems());

        return $result;
    }

    /**
     * Adds the attributes to a list.
     *
     * @param Subject $subject
     * @param OrderSearchResultInterface $result
     *
     * @return OrderSearchResultInterface
     * @throws LocalizedException
     * @noinspection PhpUnusedParameterInspection the signature of the plugin is given
     */
    public function afterGetList(
        Subject $subject,
        OrderSearchResultInterface $result
    ): OrderSearchResultInterface {
        $orderItems = array_map(static fn (OrderInterface $order): array => $order->getItems(), $result->getItems());

        $this->orderItems->addProductAttributes(array_merge([], ...array_values($orderItems)));

        return $result;
    }
}
