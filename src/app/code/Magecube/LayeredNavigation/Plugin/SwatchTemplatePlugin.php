<?php
declare(strict_types=1);

namespace Magecube\LayeredNavigation\Plugin;

use Magento\Swatches\Block\LayeredNavigation\RenderLayered;

class SwatchTemplatePlugin
{
    public function beforeToHtml(RenderLayered $subject): void
    {
        $subject->setTemplate('Magecube_LayeredNavigation::layer/swatch-renderer.phtml');
    }
}
