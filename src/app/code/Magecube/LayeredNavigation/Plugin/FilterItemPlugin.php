<?php
declare(strict_types=1);

namespace Magecube\LayeredNavigation\Plugin;

use Magecube\LayeredNavigation\Model\Layer\FilterState;
use Magento\Catalog\Model\Layer\Filter\Item;
use Magento\Framework\UrlInterface;
use Magento\Theme\Block\Html\Pager;

class FilterItemPlugin
{
    public function __construct(
        private readonly FilterState $filterState,
        private readonly UrlInterface $url,
        private readonly Pager $pager
    ) {
    }

    public function afterGetUrl(Item $subject, string $result): string
    {
        $filter = $subject->getFilter();
        $requestVar = (string) $filter->getRequestVar();
        $value = (string) $subject->getValue();
        if (!$this->isMultiSelectAttribute($requestVar, $value)) {
            return $result;
        }

        return $this->url->getUrl('*/*/*', [
            '_current' => true,
            '_use_rewrite' => true,
            '_query' => [
                $requestVar => $this->filterState->toggleValue($requestVar, $value),
                $this->pager->getPageVarName() => null,
            ],
        ]);
    }

    public function afterGetRemoveUrl(Item $subject, string $result): string
    {
        $filter = $subject->getFilter();
        $requestVar = (string) $filter->getRequestVar();
        $value = $subject->getValue();
        if (is_array($value)) {
            $value = implode(',', $value);
        }
        $value = (string) $value;
        if (!$this->isMultiSelectAttribute($requestVar, $value) || str_contains($value, ',')) {
            return $result;
        }

        return $this->url->getUrl('*/*/*', [
            '_current' => true,
            '_use_rewrite' => true,
            '_query' => [
                $requestVar => $this->filterState->removeValue($requestVar, $value),
                $this->pager->getPageVarName() => null,
            ],
        ]);
    }

    private function isMultiSelectAttribute(string $requestVar, string $value): bool
    {
        if ($requestVar === '' || $value === '') {
            return false;
        }
        if (in_array($requestVar, ['price', 'cat', 'q', 'p'], true)) {
            return false;
        }
        return !str_contains($value, '-');
    }
}
