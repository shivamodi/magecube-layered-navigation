<?php
declare(strict_types=1);

namespace Magecube\LayeredNavigation\Model\Layer;

use Magento\Framework\App\RequestInterface;

class FilterState
{
    public function __construct(
        private readonly RequestInterface $request
    ) {
    }

    /**
     * @return string[]
     */
    public function getValues(string $requestVar): array
    {
        $raw = $this->request->getParam($requestVar);
        if ($raw === null || $raw === '' || $raw === []) {
            return [];
        }
        if (is_array($raw)) {
            $parts = $raw;
        } else {
            $parts = explode(',', (string) $raw);
        }

        $values = [];
        foreach ($parts as $part) {
            $part = trim((string) $part);
            if ($part === '') {
                continue;
            }
            $values[] = $part;
        }

        return array_values(array_unique($values));
    }

    public function isSelected(string $requestVar, string $value): bool
    {
        return in_array($value, $this->getValues($requestVar), true);
    }

    public function toggleValue(string $requestVar, string $value): ?string
    {
        $values = $this->getValues($requestVar);
        if (in_array($value, $values, true)) {
            $values = array_values(array_filter($values, static fn(string $item): bool => $item !== $value));
        } else {
            $values[] = $value;
        }

        return $values === [] ? null : implode(',', $values);
    }

    public function removeValue(string $requestVar, string $value): ?string
    {
        $values = array_values(array_filter(
            $this->getValues($requestVar),
            static fn(string $item): bool => $item !== $value
        ));
        return $values === [] ? null : implode(',', $values);
    }
}
