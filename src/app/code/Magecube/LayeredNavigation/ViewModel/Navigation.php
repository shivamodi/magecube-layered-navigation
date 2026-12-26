<?php
declare(strict_types=1);

namespace Magecube\LayeredNavigation\ViewModel;

use Magecube\LayeredNavigation\Model\Layer\FilterState;
use Magento\Catalog\Model\Layer\Filter\FilterInterface;
use Magento\Catalog\Model\Layer\Filter\Item;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\Block\ArgumentInterface;

class Navigation implements ArgumentInterface
{
    public function __construct(
        private readonly FilterState $filterState,
        private readonly RequestInterface $request,
        private readonly UrlInterface $url
    ) {
    }

    public function isSelected(Item $item): bool
    {
        return $this->filterState->isSelected(
            (string) $item->getFilter()->getRequestVar(),
            (string) $item->getValue()
        );
    }

    public function isOptionSelected(string $requestVar, string $value): bool
    {
        return $this->filterState->isSelected($requestVar, $value);
    }

    public function isBrandFilter(FilterInterface $filter): bool
    {
        try {
            return $filter->getAttributeModel()->getAttributeCode() === 'manufacturer';
        } catch (\Throwable) {
            return false;
        }
    }

    public function isPriceFilter(FilterInterface $filter): bool
    {
        return $filter->getRequestVar() === 'price';
    }

    /**
     * @return array{min:float,max:float,from:float,to:float}
     */
    public function getPriceBounds(FilterInterface $filter): array
    {
        $min = 0.0;
        $max = 0.0;
        foreach ($filter->getItems() as $item) {
            $value = (string) $item->getValue();
            if (str_contains($value, '-')) {
                [$from, $to] = array_pad(explode('-', $value, 2), 2, '0');
                $min = $min === 0.0 ? (float) $from : min($min, (float) $from);
                $max = max($max, (float) $to);
            }
        }
        if ($max <= $min) {
            $max = $min + 100;
        }

        $current = (string) $this->request->getParam('price', '');
        $from = $min;
        $to = $max;
        if (str_contains($current, '-')) {
            [$fromRaw, $toRaw] = array_pad(explode('-', $current, 2), 2, '');
            if ($fromRaw !== '') {
                $from = (float) $fromRaw;
            }
            if ($toRaw !== '') {
                $to = (float) $toRaw;
            }
        }

        return ['min' => $min, 'max' => $max, 'from' => $from, 'to' => $to];
    }

    public function getPriceFilterUrl(float $from, float $to): string
    {
        return $this->url->getUrl('*/*/*', [
            '_current' => true,
            '_use_rewrite' => true,
            '_query' => [
                'price' => ((int) $from) . '-' . ((int) $to),
                'p' => null,
            ],
        ]);
    }
}
