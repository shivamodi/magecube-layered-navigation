<?php
declare(strict_types=1);

namespace Magecube\LayeredNavigation\Plugin;

use Magecube\LayeredNavigation\Model\Layer\FilterState;
use Magento\Framework\UrlInterface;
use Magento\Swatches\Block\LayeredNavigation\RenderLayered;
use Magento\Theme\Block\Html\Pager;

class SwatchUrlPlugin
{
    public function __construct(
        private readonly FilterState $filterState,
        private readonly UrlInterface $url,
        private readonly Pager $pager
    ) {
    }

    public function afterBuildUrl(RenderLayered $subject, string $result, $attributeCode, $optionId): string
    {
        $attributeCode = (string) $attributeCode;
        $optionId = (string) $optionId;
        if ($attributeCode === '' || $optionId === '') {
            return $result;
        }

        return $this->url->getUrl('*/*/*', [
            '_current' => true,
            '_use_rewrite' => true,
            '_query' => [
                $attributeCode => $this->filterState->toggleValue($attributeCode, $optionId),
                $this->pager->getPageVarName() => null,
            ],
        ]);
    }
}
