<?php
/** Copyright (c) 2026 JOO INTERNET MEDIA LTD. See LICENSE. */
if (!defined('_PS_VERSION_')) { exit; }
require_once __DIR__ . '/classes/ConversionPayload.php';
require_once __DIR__ . '/classes/ReleaseChecker.php';

class Jooim_Heureka_Conversion extends Module
{
    const CONFIG = 'JOOIM_HC_SETTINGS';
    const RELEASE = 'JOOIM_HC_RELEASE';
    const REPOSITORY = 'https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_heureka_conversion';
    private $catalog;
    private $renderedOrders = [];

    public function __construct()
    {
        $this->name = 'jooim_heureka_conversion';
        $this->tab = 'analytics_stats';
        $this->version = '1.01.00';
        $this->author = 'JOO INTERNET MEDIA LTD';
        $this->need_instance = 0;
        $this->bootstrap = true;
        $this->ps_versions_compliancy = ['min' => '8.0.0', 'max' => '9.99.99'];
        parent::__construct();
        $this->displayName = $this->t('Heureka Conversion Tracking');
        $this->description = $this->t('Shop-specific Heureka conversion measurement.');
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
            'item_id' => 'combination', 'separator' => '_', 'validated_only' => false];
    }

    public function settings()
    {
        $shop = $this->context->shop;
        // No inheritance of another shop's public measurement key or enabled flag.
        Configuration::get(self::CONFIG, null, (int) $shop->id_shop_group, (int) $shop->id);
        if (!Configuration::hasKey(self::CONFIG, null, (int) $shop->id_shop_group, (int) $shop->id)) {
            return self::defaults();
        }
        $value = json_decode((string) Configuration::get(self::CONFIG, null,
            (int) $shop->id_shop_group, (int) $shop->id), true);
        return array_merge(self::defaults(), is_array($value) ? $value : []);
    }

    public function t($source)
    {
        if ($this->catalog === null) {
            $locale = strtolower(str_replace('_', '-', (string) ($this->context->language->locale ?? 'en')));
            $iso = strtolower((string) ($this->context->language->iso_code ?? 'en'));
            $aliases = ['nb' => 'no', 'nn' => 'no'];
            $iso = $aliases[$iso] ?? $iso;
            $this->catalog = [];
            foreach (array_unique([$locale, $iso, 'en']) as $candidate) {
                if (!preg_match('/^[a-z]{2,3}(?:-[a-z]{2})?$/D', $candidate)) { continue; }
                $file = __DIR__ . '/translations/' . $candidate . '.json';
                if (is_file($file)) {
                    $this->catalog = json_decode(file_get_contents($file), true) ?: [];
                    break;
                }
            }
        }
        return $this->catalog[$source] ?? $source;
    }

    private function e($text)
    {
        return htmlspecialchars((string) $text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    private function label($text)
    {
        return $this->e($this->t($text));
    }

    private function writeConfig($key, $value)
    {
        return Configuration::updateValue($key, json_encode($value), false,
            (int) $this->context->shop->id_shop_group, (int) $this->context->shop->id);
    }

    public function getContent()
    {
        if (Shop::isFeatureActive() && Shop::getContext() !== Shop::CONTEXT_SHOP) {
            return $this->displayWarning($this->t('Select one shop to configure this module.'));
        }
        $html = '';
        if (Tools::isSubmit('saveJooimHc') || Tools::isSubmit('checkJooimHc')) {
            $token = Tools::getValue('hc_token');
            if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !is_string($token)
                || !hash_equals(Tools::getAdminTokenLite('AdminModules'), $token)
                || !$this->context->employee || !$this->context->employee->can('edit', 'AdminModules')) {
                return $this->displayError($this->t('The request could not be processed.'));
            }
            if (Tools::isSubmit('saveJooimHc')) {
                $values = [];
                foreach (self::defaults() as $key => $default) {
                    $value = Tools::getValue('hc_' . $key, is_bool($default) ? '0' : '');
                    if (!is_string($value)) { return $this->displayError($this->t('Invalid settings.')); }
                    $values[$key] = is_bool($default) ? $value === '1' : trim($value);
                }
                if (!in_array($values['market'], ['sk', 'cz'], true)
                    || !in_array($values['tax'], ['incl', 'excl'], true)
                    || !in_array($values['item_id'], ['product', 'combination', 'reference'], true)
                    || !in_array($values['separator'], ['_', '-'], true)
                    || ($values['key'] !== '' && !preg_match('/^[a-zA-Z0-9_-]{8,128}$/D', $values['key']))
                    || ($values['enabled'] && $values['key'] === '')) {
                    $html .= $this->displayError($this->t('Invalid settings.'));
                } else {
                    $html .= $this->writeConfig(self::CONFIG, $values)
                        ? $this->displayConfirmation($this->t('Settings saved.'))
                        : $this->displayError($this->t('The request could not be processed.'));
                }
            }
        }
        $settings = $this->settings();
        $html .= '<div class="panel"><h2>' . $this->label('Heureka Conversion Tracking') . '</h2>'
            . '<p>' . $this->label('Match ITEM_ID and product names to your Heureka XML feed. Prices use historical order tax values and the order currency.') . '</p>'
            . '<p>' . $this->label('Tracking waits for analytics consent. Connect your consent manager using the integration described in README.md.') . '</p>'
            . '<form method="post"><input type="hidden" name="hc_token" value="'
            . $this->e(Tools::getAdminTokenLite('AdminModules')) . '">';
        $selects = [
            'enabled' => ['Enable tracking', ['0' => 'No', '1' => 'Yes']],
            'market' => ['Heureka market', ['sk' => 'Heureka.sk', 'cz' => 'Heureka.cz']],
            'tax' => ['Order prices', ['incl' => 'Including tax', 'excl' => 'Excluding tax']],
            'item_id' => ['Feed item identifiers', ['product' => 'Product ID', 'combination' => 'Product ID and combination ID', 'reference' => 'Product reference']],
            'separator' => ['Combination separator', ['_' => '_', '-' => '-']],
            'validated_only' => ['Only validated orders', ['0' => 'No', '1' => 'Yes']],
        ];
        foreach ($selects as $key => $spec) {
            $html .= '<div class="form-group"><label for="hc_' . $key . '">' . $this->label($spec[0])
                . '</label><select class="form-control" id="hc_' . $key . '" name="hc_' . $key . '">';
            foreach ($spec[1] as $value => $label) {
                $selected = is_bool($settings[$key]) ? (string) (int) $settings[$key] : (string) $settings[$key];
                $html .= '<option value="' . $value . '"' . ($selected === (string) $value ? ' selected' : '')
                    . '>' . $this->label($label) . '</option>';
            }
            $html .= '</select></div>';
        }
        $html .= '<div class="form-group"><label for="hc_key">' . $this->label('Public conversion key')
            . '</label><input class="form-control" id="hc_key" name="hc_key" maxlength="128" autocomplete="off" value="'
            . $this->e($settings['key']) . '"></div><button class="btn btn-primary" name="saveJooimHc" value="1">'
            . $this->label('Save') . '</button></form></div>';
        $html .= $this->supportPanel() . $this->updatePanel(Tools::isSubmit('checkJooimHc'));
        return $html;
    }

    private function supportPanel()
    {
        return '<div class="panel"><h3>' . $this->label('Joobox support for this module') . '</h3><p>'
            . $this->label('This free GitHub module is provided without individual technical support. Installation, configuration, production testing, updates and troubleshooting are available to customers of Joobox PrestaShop Cloud or another paid service expressly agreed with JOO INTERNET MEDIA LTD.')
            . '</p><a class="btn btn-primary" href="https://joobox.eu/en-gb/support" target="_blank" rel="noopener noreferrer">'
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
        return '<div class="panel"><h3>' . $this->label('Update check') . '</h3><p>'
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
        if (!$settings['enabled'] || !$settings['key']) { return ''; }
        $this->context->controller->registerJavascript('module-jooim-hc',
            'modules/' . $this->name . '/views/js/tracking.js', ['position' => 'bottom', 'priority' => 200]);
        return $page === 'product' ? $this->renderPayload(['market' => $settings['market'], 'page' => 'product_detail']) : '';
    }

    public function hookDisplayOrderConfirmation($params)
    {
        $settings = $this->settings();
        $order = $params['order'] ?? null;
        $key = Tools::getValue('key', '');
        if (!$settings['enabled'] || !$settings['key'] || !($order instanceof Order)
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
        $payload['cmpExpected'] = Module::isEnabled('jooim_cookie_banner');
        $json = json_encode($payload, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
        if ($json === false) { return ''; }
        $this->context->smarty->assign('jooim_hc_payload', $json);
        return $this->display(__FILE__, 'views/templates/hook/payload.tpl');
    }

    public function hookDisplayFooter($params)
    {
        $this->context->smarty->assign('jooim_hc_attribution', $this->t('PrestaShop module by'));
        return $this->display(__FILE__, 'views/templates/hook/footer.tpl');
    }
}
