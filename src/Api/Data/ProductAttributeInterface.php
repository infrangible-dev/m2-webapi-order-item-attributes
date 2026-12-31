<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\WebapiOrderItemAttributes\Api\Data;

/**
 * An attribute of the product of an order item.
 *
 * @api
 */
interface ProductAttributeInterface
{
    /**
     * Returns the code of the attribute.
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Sets the code of the attribute.
     *
     * @param string $code
     *
     * @return $this
     */
    public function setCode(string $code): self;

    /**
     * Returns the saved value, for options their ID. Several IDs are separated with commas.
     *
     * @return string
     */
    public function getValue(): string;

    /**
     * Sets the saved value.
     *
     * @param string $value
     *
     * @return $this
     */
    public function setValue(string $value): self;

    /**
     * Returns the value as text in the store view of the order, for options their text.
     *
     * @return string
     */
    public function getText(): string;

    /**
     * Sets the value as text.
     *
     * @param string $text
     *
     * @return $this
     */
    public function setText(string $text): self;
}
