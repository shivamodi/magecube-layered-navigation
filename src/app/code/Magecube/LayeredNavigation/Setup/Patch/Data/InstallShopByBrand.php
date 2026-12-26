<?php
declare(strict_types=1);

namespace Magecube\LayeredNavigation\Setup\Patch\Data;

use Magento\Framework\Setup\Patch\DataPatchInterface;

/**
 * Kept so stores that already applied the combined-module patch do not fail setup:upgrade.
 * Brand install now lives in Magecube_ShopByBrand.
 */
class InstallShopByBrand implements DataPatchInterface
{
    public function apply(): self
    {
        return $this;
    }

    public static function getDependencies(): array
    {
        return [];
    }

    public function getAliases(): array
    {
        return [];
    }
}
