<?php

namespace CustomFields\Smarty\Plugins;

use CustomFields\Service\CustomFieldService;
use Symfony\Component\HttpFoundation\RequestStack;
use TheliaSmarty\Template\AbstractSmartyPlugin;
use TheliaSmarty\Template\SmartyPluginDescriptor;

class CustomFieldsPlugin extends AbstractSmartyPlugin
{
    public function __construct(
        private readonly RequestStack $requestStack,
        private readonly CustomFieldService $customFieldService,
    ) {}

    public function getPluginDescriptors(): array
    {
        return [
            new SmartyPluginDescriptor('function', 'custom_field_value', $this, 'getCustomFieldValue'),
            new SmartyPluginDescriptor('function', 'custom_field_repeater', $this, 'assignRepeaterRows'),
        ];
    }

    public function getCustomFieldValue(array $params, \Smarty_Internal_Template $smarty): string|int|null
    {
        return $this->customFieldService->getCustomFieldValue(
            $params['code'],
            $params['source'] ?? 'general',
            isset($params['source_id']) ? (int) $params['source_id'] : null,
            $params['locale'] ?? $this->getCurrentLocale()
        );
    }

    /**
     * Assigns the rows of a repeater field, each one indexed by sub-field code:
     * {custom_field_repeater code="links" source="option_page_menu" assign="rows"}
     */
    public function assignRepeaterRows(array $params, \Smarty_Internal_Template $smarty): void
    {
        $smarty->assign($params['assign'], $this->customFieldService->getRepeaterValues(
            $params['code'],
            $params['source'] ?? 'general',
            isset($params['source_id']) ? (int) $params['source_id'] : null,
            $params['locale'] ?? $this->getCurrentLocale()
        ));
    }

    private function getCurrentLocale(): string
    {
        return $this->requestStack->getCurrentRequest()->getSession()->getLang()->getLocale();
    }
}
