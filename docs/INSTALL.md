# Installation

Install Hyvä Default Theme first. This module replaces Hyvä layered navigation templates on category and search pages.

Clone the repository, or unpack the release zip, then copy the module into Magento.

```bash
git clone https://github.com/shivamodi/magecube-layered-navigation.git
```

## 1. Copy the files

```bash
MAGENTO_ROOT=/var/www/html
PACKAGE=/path/to/magecube-layered-navigation

mkdir -p "$MAGENTO_ROOT/app/code/Magecube"
cp -a "$PACKAGE/src/app/code/Magecube/LayeredNavigation" \
  "$MAGENTO_ROOT/app/code/Magecube/LayeredNavigation"
```

## 2. Composer path install (optional)

```bash
cd /var/www/html
composer config repositories.magecube-layered-navigation path /path/to/magecube-layered-navigation/src/app/code/Magecube/LayeredNavigation
composer require magecube/module-layered-navigation:@dev
```

If Composer only drops the package into `vendor/`, use the copy method above.

## 3. Enable the module

```bash
cd /var/www/html
php bin/magento module:enable Magecube_LayeredNavigation
php bin/magento setup:upgrade
php bin/magento cache:flush
```

In production mode, also compile and deploy static content:

```bash
php bin/magento setup:di:compile
php bin/magento setup:static-content:deploy -f
php bin/magento cache:flush
```

## 4. Confirm the storefront

1. Open a category that has layered navigation, for example `/women.html`.
2. Select two values in the same filter. Both should stay selected, and the product list should update.
3. Apply a price range.
4. Open catalog search and confirm the same filters appear.

Attributes must be set to **Use in Layered Navigation**. Color and size should use swatches if you want swatch filters.

## 5. Optional: Shop by Brand

Install `magecube/module-shop-by-brand` if you also want `/brands` pages, admin brand management, and brand logos in the Brand filter.

## 6. Rebuild theme CSS (optional)

If the store rebuilds Hyvä Tailwind CSS, add the module templates to the theme content paths so utility classes used by the filters are included:

```json
{
  "src": "app/code/Magecube/LayeredNavigation"
}
```

Then rebuild the theme CSS.
