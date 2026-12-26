<?php
declare(strict_types=1);

namespace Magecube\LayeredNavigation\Plugin;

use Magecube\LayeredNavigation\Model\Layer\FilterState;
use Magento\Catalog\Model\Layer\Filter\AbstractFilter;
use Magento\Catalog\Model\Layer\Filter\ItemFactory;
use Magento\Catalog\Model\ResourceModel\Layer\Filter\AttributeFactory as CatalogFilterResourceFactory;
use Magento\CatalogSearch\Model\ResourceModel\Fulltext\Collection as FulltextCollection;
use Magento\Framework\App\RequestInterface;

class AttributeFilterPlugin
{
    public function __construct(
        private readonly FilterState $filterState,
        private readonly CatalogFilterResourceFactory $catalogFilterResourceFactory,
        private readonly ItemFactory $filterItemFactory
    ) {
    }

    /**
     * @param AbstractFilter $subject
     * @param callable $proceed
     * @return AbstractFilter
     */
    public function aroundApply(AbstractFilter $subject, callable $proceed, RequestInterface $request)
    {
        $requestVar = (string) $subject->getRequestVar();
        if ($requestVar === '' || $requestVar === 'attribute') {
            $attribute = $subject->getAttributeModel();
            $requestVar = (string) $attribute->getAttributeCode();
        }

        $values = $this->filterState->getValues($requestVar);
        if ($values === []) {
            return $proceed($request);
        }

        $attribute = $subject->getAttributeModel();
        $collection = $subject->getLayer()->getProductCollection();

        if ($collection instanceof FulltextCollection) {
            $collection->addFieldToFilter($attribute->getAttributeCode(), $values);
        } else {
            $this->applyCatalogFilter($subject, $values);
        }

        foreach ($values as $value) {
            $label = $subject->getAttributeModel()->getSource()->getOptionText($value);
            if (is_array($label)) {
                $label = implode(', ', $label);
            }
            if ($label === false || $label === null || $label === '') {
                continue;
            }
            $subject->getLayer()->getState()->addFilter(
                $this->createItem($subject, (string) $label, $value)
            );
        }

        return $subject;
    }

    /**
     * @param string[] $values
     */
    private function applyCatalogFilter(AbstractFilter $subject, array $values): void
    {
        $collection = $subject->getLayer()->getProductCollection();
        $attribute = $subject->getAttributeModel();
        $resource = $this->catalogFilterResourceFactory->create();
        $connection = $resource->getConnection();
        $tableAlias = $attribute->getAttributeCode() . '_mcnav';
        $conditions = [
            "{$tableAlias}.entity_id = e.entity_id",
            $connection->quoteInto("{$tableAlias}.attribute_id = ?", $attribute->getAttributeId()),
            $connection->quoteInto("{$tableAlias}.store_id = ?", $collection->getStoreId()),
            $connection->quoteInto("{$tableAlias}.value IN (?)", $values),
        ];
        $collection->getSelect()->join(
            [$tableAlias => $resource->getMainTable()],
            implode(' AND ', $conditions),
            []
        );
    }

    private function createItem(AbstractFilter $filter, string $label, string $value)
    {
        return $this->filterItemFactory->create()
            ->setFilter($filter)
            ->setLabel($label)
            ->setValue($value);
    }
}
