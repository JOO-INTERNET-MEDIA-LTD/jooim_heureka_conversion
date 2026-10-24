<?php
/** Copyright (c) 2026 JOO INTERNET MEDIA LTD. See LICENSE. */
if (!defined('_PS_VERSION_')) { exit; }
require_once __DIR__ . '/classes/JooboxAdminUi.php';
require_once __DIR__ . '/classes/JooboxManual.php';
require_once __DIR__ . '/classes/JooboxTranslations.php';
require_once __DIR__ . '/classes/ConversionPayload.php';
require_once __DIR__ . '/classes/ReleaseChecker.php';

class Jooim_Heureka_Conversion extends Module
{
    const CONFIG = 'JOOIM_HC_SETTINGS';
    const API_KEY_LENGTH = 36;
    const API_KEY_INPUT_MAX_LENGTH = 256;
    const RELEASE = 'JOOIM_HC_RELEASE';
    const REPOSITORY = 'https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_heureka_conversion';
    private $catalog;
    private $renderedOrders = [];

    public function __construct()
    {
        $this->name = 'jooim_heureka_conversion';
        $this->tab = 'analytics_stats';
        $this->version = '1.01.02';
        $this->author = 'JOO INTERNET MEDIA LTD';
        $this->need_instance = 0;
        $this->bootstrap = true;
        $this->ps_versions_compliancy = ['min' => '8.0.0', 'max' => '9.99.99'];
        parent::__construct();
        $this->displayName = $this->t('module_name');
        $this->description = $this->t('module_description');
    }

    public function install()
    {
        return parent::install() && $this->registerHook('displayHeader')
            && $this->registerHook('displayOrderConfirmation') && $this->registerHook('displayFooter');
    }

    public function uninstall()
    {
        return Configuration::deleteByName(self::CONFIG) && Configuration::deleteByName(self::RELEASE)
            && parent::uninstall();
    }

    public static function defaults()
    {
        return ['enabled' => false, 'market' => 'sk', 'key' => '', 'tax' => 'incl',
            'item_id' => 'combination', 'separator' => '_', 'validated_only' => false, 'consent_source' => 'auto'];
    }

    public function settings()
    {
        $shop = $this->context->shop;
        // No inheritance of another shop's public measurement key or enabled flag.
        $stored = Configuration::get(self::CONFIG, null, (int) $shop->id_shop_group, (int) $shop->id);
        // Single-shop core reads/writes use its effective global context. In multishop,
        // continue requiring a local row so another shop's key is never inherited.
        if (Shop::isFeatureActive()
            && !Configuration::hasKey(self::CONFIG, null, (int) $shop->id_shop_group, (int) $shop->id)) {
            return self::defaults();
        }
        $value = json_decode((string) $stored, true);
        return array_merge(self::defaults(), is_array($value) ? $value : []);
    }

    /** Supported OCM key format for 1.01.02; Gateway Basic credentials are not OCM keys. */
    public static function validApiKey($key)
    {
        return is_string($key) && preg_match('/^[A-Za-z0-9]{' . self::API_KEY_LENGTH . '}$/D', $key) === 1;
    }

    public function t($key) { return JooboxModuleTranslations::text(__DIR__, $this->name, $this->context, $key); }

    private function e($text)
    {
        return htmlspecialchars((string) $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    private function label($text)
    {
        return $this->e($this->t($text));
    }

    private function assetVersion($relativePath)
    {
        static $versions = [];
        if (!isset($versions[$relativePath])) {
            $versions[$relativePath] = $this->version . '-' . substr(hash_file('sha256', __DIR__ . '/' . $relativePath), 0, 12);
        }
        return $versions[$relativePath];
    }

    private function writeConfig($key, $value)
    {
        return Configuration::updateValue($key, json_encode($value), false,
            (int) $this->context->shop->id_shop_group, (int) $this->context->shop->id);
    }

    public function isUsingNewTranslationSystem()
    {
        return true;
    }

    public function getContent()
    {
        if (Shop::isFeatureActive() && Shop::getContext() !== Shop::CONTEXT_SHOP) {
            return $this->displayWarning($this->t('Select one shop to configure this module.'));
        }
        if (!$this->context->employee
            || !$this->context->employee->hasAuthOnShop((int) $this->context->shop->id)) {
            return $this->displayError($this->t('The request could not be processed.'));
        }
        $html = '';
        $saved = $this->settings();
        $settings = $saved;
        if (!Tools::isSubmit('saveJooimHc') && $saved['key'] !== '' && !self::validApiKey($saved['key'])) {
            $html .= $this->displayWarning($this->t('Invalid Heureka Conversion API key.') . ' '
                . $this->t('Use the 36-character alphanumeric key from Conversion Tracking (New), not API Gateway.'));
        }
        if (Tools::isSubmit('saveJooimHc') || Tools::isSubmit('checkJooimHc')) {
            $token = Tools::getValue('hc_token');
            if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !is_string($token)
                || !hash_equals(Tools::getAdminTokenLite('AdminModules'), $token)
                || !$this->context->employee || !$this->context->employee->can('edit', 'AdminModulesSf')
                || !$this->getPermission('configure', $this->context->employee)) {
                return $this->displayError($this->t('The request could not be processed.'));
            }
            if (Tools::isSubmit('saveJooimHc')) {
                $values = [];
                foreach (self::defaults() as $key => $default) {
                    $fallback = is_bool($default) ? '0' : ($key === 'key' ? '' : (string) $saved[$key]);
                    $value = Tools::getValue('hc_' . $key, $fallback);
                    if (!is_string($value) || (is_bool($default) && !in_array($value, ['0', '1'], true))) {
                        return $this->displayError($this->t('Invalid settings.'));
                    }
                    $values[$key] = is_bool($default) ? $value === '1' : trim($value);
                }
                if ($values['key'] === '') { $values['key'] = $saved['key']; }
                $settings = $values; // Preserve selected choices when validation or storage fails.
                if (!JooboxModuleAdminUi::validSource($values['consent_source']) || !in_array($values['market'], ['sk', 'cz'], true)
                    || !in_array($values['tax'], ['incl', 'excl'], true)
                    || !in_array($values['item_id'], ['product', 'combination', 'reference'], true)
                    || !in_array($values['separator'], ['_', '-'], true)) {
                    $html .= $this->displayError($this->t('Invalid settings.'));
                } elseif ($values['key'] !== '' && !self::validApiKey($values['key'])) {
                    $html .= $this->displayError($this->t('Invalid Heureka Conversion API key.') . ' '
                        . $this->t('Use the 36-character alphanumeric key from Conversion Tracking (New), not API Gateway.'));
                } elseif ($values['enabled'] && $values['key'] === '') {
                    $html .= $this->displayError($this->t('Enter an API key before enabling tracking.'));
                } elseif ($this->writeConfig(self::CONFIG, $values)) {
                    $saved = $values;
                    $html .= $this->displayConfirmation($this->t('Settings saved.'));
                } else {
                    $html .= $this->displayError($this->t('The request could not be processed.'));
                }
            }
        }
        $html .= '<link rel="stylesheet" href="' . $this->e($this->_path . 'views/css/admin.css?v=' . $this->assetVersion('views/css/admin.css'))
            . '"><div class="jooim-hc-admin">' . $this->supportPanel()
            . $this->updatePanel(Tools::isSubmit('checkJooimHc'));
        $html .= '<div class="panel hc-settings" data-manual-tabs><div class="hc-heading"><img src="'
            . $this->e($this->_path . 'logo.png') . '" width="64" height="64" alt="">'
            . '<div><h2>' . $this->label('module_name') . '</h2><span class="hc-version">v'
            . $this->e($this->version) . '</span></div></div>'
            . '<nav class="jb-tabs" role="tablist"><a role="tab" id="hc-tab-settings" aria-controls="hc-panel-settings" data-manual-tab href="#hc-panel-settings">' . $this->e(JooboxModuleManual::data(__DIR__, $this->context->language)['settings']) . '</a><a role="tab" id="hc-tab-manual" aria-controls="hc-panel-manual" data-manual-tab href="#hc-panel-manual">' . $this->e(JooboxModuleManual::title(__DIR__, $this->context->language)) . '</a></nav><section id="hc-panel-settings" role="tabpanel" aria-labelledby="hc-tab-settings"><p class="hc-description">' . $this->label('Match ITEM_ID and product names to your Heureka XML feed. Prices use historical order tax values and the order currency.') . '</p>'
            . '<form method="post" class="hc-form"><input type="hidden" name="hc_token" value="'
            . $this->e(Tools::getAdminTokenLite('AdminModules')) . '"><div class="hc-switches">';
        foreach (['enabled' => 'Enable tracking', 'validated_only' => 'Only validated orders'] as $key => $label) {
            $html .= '<div class="hc-switch-cell"><div class="hc-switch-row"><label for="hc_' . $key . '">' . $this->label($label)
                . '</label><span class="hc-switch"><input type="hidden" name="hc_' . $key . '" value="0">'
                . '<input type="checkbox" role="switch" id="hc_' . $key . '" name="hc_' . $key . '" value="1"'
                . ($settings[$key] ? ' checked' : '') . '><span aria-hidden="true" class="hc-switch-track"></span></span></div>';
            if ($key === 'validated_only') {
                $html .= '<p class="hc-help">' . $this->label('Only orders already validated on the confirmation page are sent. Later validation is not synchronized.') . '</p>';
            }
            $html .= '</div>';
        }
        $html .= '</div><p class="hc-consent">' . $this->label('Tracking waits for analytics consent. Connect your consent manager using the integration described in README.md.')
            . '</p><div class="hc-grid">';
        $selects = [
            'consent_source' => ['Consent source', JooboxModuleAdminUi::sourceOptions()],
            'market' => ['Heureka market', ['sk' => 'Heureka.sk', 'cz' => 'Heureka.cz']],
            'tax' => ['Order prices', ['incl' => 'Including tax', 'excl' => 'Excluding tax']],
            'item_id' => ['Feed item identifiers', ['product' => 'Product ID', 'combination' => 'Product ID and combination ID', 'reference' => 'Product reference']],
            'separator' => ['Combination separator', ['_' => '_', '-' => '-']],
        ];
        foreach ($selects as $key => $spec) {
            $html .= '<div class="hc-field"><label for="hc_' . $key . '">' . $this->label($spec[0])
                . '</label><select class="form-control" id="hc_' . $key . '" name="hc_' . $key . '">';
            foreach ($spec[1] as $value => $label) {
                $html .= '<option value="' . $value . '"' . ((string) $settings[$key] === (string) $value ? ' selected' : '')
                    . '>' . $this->label($label) . '</option>';
            }
            $html .= '</select></div>';
        }
        $html .= '</div><div class="hc-key"><label for="hc_key">' . $this->label('API key for conversion tracking')
            . '</label>' . (self::validApiKey($saved['key']) ? '<span class="hc-key-status">' . $this->label('API key saved.') . '</span>' : '')
            . '<input type="password" class="form-control" id="hc_key" name="hc_key" maxlength="' . self::API_KEY_INPUT_MAX_LENGTH
            . '" pattern="\s*[A-Za-z0-9]{36}\s*" autocomplete="new-password" value="" aria-describedby="hc-key-help">'
            . '<p id="hc-key-help" class="hc-help">' . $this->label('Leave blank to keep the saved API key.')
            . '</p><p class="hc-help">' . $this->label('Use the 36-character alphanumeric key from Conversion Tracking (New), not API Gateway.')
            . '</p></div><div class="hc-actions"><button type="submit" class="btn btn-primary" name="saveJooimHc" value="1">'
            . $this->label('Save') . '</button></div></form>' . '<div class="hc-consent"><h3>' . $this->label('Diagnostics') . '</h3><p>' . $this->label('Possible duplicate tracking') . ': ' . $this->label(JooboxModuleAdminUi::duplicateWarning('heureka')) . '</p><p>' . $this->label('Consent source') . ': ' . $this->label(JooboxModuleAdminUi::sourceOptions()[$settings['consent_source']]) . '</p><p>' . $this->label('Configuration checks do not verify visitor consent or remote event acceptance. Test the storefront before production use.') . '</p></div>' . '</section><section id="hc-panel-manual" role="tabpanel" aria-labelledby="hc-tab-manual">' . JooboxModuleManual::render(__DIR__, $this->context->language, $this->name, $this->version) . '</section></div></div><script defer src="' . $this->e($this->_path . 'views/js/manual-tabs.js?v=' . $this->assetVersion('views/js/manual-tabs.js')) . '"></script>';
        return $html;
    }

    private function supportPanel()
    {
        return '<div class="panel hc-support"><h3>' . $this->label('Joobox support for this module') . '</h3><p>'
            . $this->label('This free GitHub module is provided without individual technical support. Installation, configuration, production testing, updates and troubleshooting are available to customers of Joobox PrestaShop Cloud or another paid service expressly agreed with JOO INTERNET MEDIA LTD.')
            . '</p><a class="btn btn-primary" href="https://support.joobox.eu" target="_blank" rel="noopener noreferrer">'
            . $this->label('Get Joobox support') . '</a> <a class="btn btn-default" href="' . self::REPOSITORY
            . '" target="_blank" rel="noopener noreferrer">GitHub</a></div>';
    }

    private function updatePanel($refresh)
    {
        $shop = $this->context->shop;
        $cache = json_decode((string) Configuration::get(self::RELEASE, null,
            (int) $shop->id_shop_group, (int) $shop->id), true);
        // Checks run only from the administration page; never from storefront requests.
        if ($refresh || !is_array($cache) || (int) ($cache['checked'] ?? 0) < time() - 21600) {
            $cache = \Joobox\HeurekaConversion\ReleaseChecker::fetch();
            $cache['checked'] = time();
            $this->writeConfig(self::RELEASE, $cache);
        }
        $messages = ['none' => 'No published release is available.', 'unavailable' => 'The update check is unavailable.',
            'source_only' => 'The release has no installation ZIP and SHA-256 assets.'];
        $status = $messages[$cache['status'] ?? 'unavailable'] ??
            (version_compare($cache['version'], $this->version, '>') ? 'A new module version is available.' : 'The module is up to date.');
        return '<div class="panel hc-updates"><h3>' . $this->label('Update check') . '</h3><p>'
            . $this->label('Current module version') . ': ' . $this->e($this->version) . '</p><p>'
            . $this->label('Latest version on GitHub') . ': ' . $this->e($cache['version'] ?: '—') . '</p><p>'
            . $this->label('Last checked') . ': ' . $this->e(gmdate('Y-m-d H:i:s', (int) $cache['checked'])) . ' UTC</p><p><strong>'
            . $this->label('Update status') . ': ' . $this->label($status) . '</strong></p><p>'
            . $this->label('For PrestaShop installation, do not use GitHub automatic "Source code ZIP". Use only the installation ZIP file from the release assets.')
            . '</p><form method="post"><input type="hidden" name="hc_token" value="'
            . $this->e(Tools::getAdminTokenLite('AdminModules')) . '"><button class="btn btn-default" name="checkJooimHc" value="1">'
            . $this->label('Check now') . '</button></form></div>';
    }

    public function hookDisplayHeader($params)
    {
        $page = $this->context->controller->php_self ?? '';
        if (!in_array($page, ['product', 'order-confirmation'], true)) { return ''; }
        $settings = $this->settings();
        if (!$settings['enabled'] || !self::validApiKey($settings['key'])) { return ''; }
        $this->context->controller->registerJavascript('module-jooim-hc',
            'modules/' . $this->name . '/views/js/tracking.js', ['position' => 'bottom', 'priority' => 200, 'version' => $this->assetVersion('views/js/tracking.js')]);
        return $page === 'product' ? $this->renderPayload(['market' => $settings['market'], 'page' => 'product_detail']) : '';
    }

    public function hookDisplayOrderConfirmation($params)
    {
        $settings = $this->settings();
        $order = $params['order'] ?? null;
        $key = Tools::getValue('key', '');
        if (!$settings['enabled'] || !self::validApiKey($settings['key']) || !($order instanceof Order)
            || !Validate::isLoadedObject($order) || (int) $order->id_shop !== (int) $this->context->shop->id
            || ($this->context->controller->php_self ?? '') !== 'order-confirmation'
            || !is_string($key) || $key === '' || !hash_equals((string) $order->secure_key, $key)
            || (int) Tools::getValue('id_cart') !== (int) $order->id_cart
            || ($settings['validated_only'] && !$order->valid) || isset($this->renderedOrders[$order->id])) {
            return '';
        }
        foreach (['PS_OS_CANCELED', 'PS_OS_ERROR'] as $stateKey) {
            $state = (int) Configuration::get($stateKey, null, (int) $this->context->shop->id_shop_group, (int) $order->id_shop);
            if ($state > 0 && (int) $order->current_state === $state) { return ''; }
        }
        $currency = new Currency((int) $order->id_currency);
        if (!Validate::isLoadedObject($currency)) { return ''; }
        $rows = $order->getProductsDetail();
        if (!is_array($rows)) { return ''; }
        $payload = \Joobox\HeurekaConversion\ConversionPayload::build($order, $rows,
            (string) $currency->iso_code, $settings);
        if ($payload === null) { return ''; }
        $this->renderedOrders[$order->id] = true;
        return $this->renderPayload(['market' => $settings['market'], 'page' => 'thank_you',
            'publicKey' => $settings['key'], 'shop' => (int) $order->id_shop, 'order' => $payload]);
    }

    private function renderPayload(array $payload)
    {
        $payload['cmpExpected'] = Module::isEnabled('jooim_cookie_banner') || $this->settings()['consent_source'] !== 'auto';
        $json = json_encode($payload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
        if ($json === false) { return ''; }
        $this->context->smarty->assign('jooim_hc_payload', $json);
        return $this->display(__FILE__, 'views/templates/hook/payload.tpl');
    }

    public function hookDisplayFooter($params)
    {
        $this->context->smarty->assign('jooim_hc_attribution', $this->t('PrestaShop module by'));
        return JooboxModuleAdminUi::provider($this->_path . 'views/js/consent-provider.js?v=' . $this->assetVersion('views/js/consent-provider.js'), $this->context->shop->id, $this->settings()['consent_source'], Module::isEnabled('jooim_cookie_banner')) . $this->display(__FILE__, 'views/templates/hook/footer.tpl');
    }
}
