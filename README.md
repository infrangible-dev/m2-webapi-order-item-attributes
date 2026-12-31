# Infrangible Webapi Order Item Attributes

Returns selected attributes of the products with every order item in the REST and SOAP API of Magento, for example the
manufacturer number or the customs tariff number for an ERP system. The system does not have to request every product.

## How it works

The order items of these requests get the extension attribute `product_attributes`:

- `GET /V1/orders` and `GET /V1/orders/:id`
- `GET /V1/orders/items` and `GET /V1/orders/items/:id`

```json
"extension_attributes": {
    "product_attributes": [
        {"code": "color", "value": "49", "text": "Black"},
        {"code": "ean", "value": "4006381333931", "text": "4006381333931"}
    ]
}
```

- `value` is the saved value, for options their ID (several IDs are separated with commas). `text` is the text of the
  options in the store view of the order.
- The values are the current ones of the product, not those at the time of the order.
- Attributes without value are left out. Order items of deleted products have no `product_attributes`.
- Configurable products have two order items: one of the configurable product and one of the variant, each with the
  attributes of its own product.
- The products of a request are loaded with one query per store view. The shop itself is not affected.

## Configuration

Stores > Configuration > Services > Magento Web API > Order Items: select the product attributes. Everybody with access
to orders in the API can read them.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-webapi-order-item-attributes
bin/magento module:enable Infrangible_WebapiOrderItemAttributes
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile`.

## License

Infrangible Webapi Order Item Attributes is licensed under the MIT License - see the LICENSE file for details.
