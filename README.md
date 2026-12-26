# Magecube Layered Navigation

Open-source Hyvä layered navigation for Magento 2. Shoppers can select more than one value in a filter, apply a price range, and update the product list without a full page reload.

The live demo is [https://dev.magecube.in/women.html](https://dev.magecube.in/women.html). Source: [https://github.com/shivamodi/magecube-layered-navigation](https://github.com/shivamodi/magecube-layered-navigation).

## What it does

- Multi-select filters. Values in the same attribute are combined with OR. Different attributes are combined with AND.
- AJAX updates for filters, swatches, sorting, paging, and the price range control.
- Selected color and size swatches stay marked after each update.
- Works on category pages and catalog search.

Shop by Brand is a separate module: `magecube/module-shop-by-brand`. When both modules are enabled, brand logos appear next to Brand filter values.

## Requirements

- Magento Open Source 2.4.7 or later (developed on 2.4.9)
- PHP 8.2 or later
- Hyvä Default Theme

## Quick start

See [docs/INSTALL.md](docs/INSTALL.md).

```bash
php bin/magento module:enable Magecube_LayeredNavigation
php bin/magento setup:upgrade
php bin/magento cache:flush
```

## License

This package is dual-licensed under [OSL-3.0](LICENSE.txt) and [AFL-3.0](LICENSE_AFL.txt). See [NOTICE](NOTICE).
