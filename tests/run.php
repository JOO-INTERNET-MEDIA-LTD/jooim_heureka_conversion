<?php
/** Isolated API doubles: these checks do not replace PrestaShop integration tests. */
error_reporting(E_ALL);
set_error_handler(static function ($severity, $message, $file, $line) { throw new ErrorException($message, 0, $severity, $file, $line); });
define('_PS_VERSION_', '9.0.0');
#[AllowDynamicProperties]
class Module {
    public static $cmpEnabled = false;
    public static function isEnabled($name) { return $name === 'jooim_cookie_banner' && self::$cmpEnabled; }
    public static $testContext;
    public $context;
    public function __construct() { $this->context = self::$testContext; }
    public function install() { return true; }
    public function uninstall() { return true; }
    public function registerHook($hook) { return in_array($hook, ['displayHeader','displayOrderConfirmation','displayFooter'], true); }
    public function display($file, $template) { return $this->context->smarty->values['jooim_hc_payload'] ?? 'footer'; }
    public function displayError($message) { return 'ERROR:' . $message; }
    public function displayWarning($message) { return 'WARNING:' . $message; }
    public function displayConfirmation($message) { return 'SUCCESS:' . $message; }
}
class Configuration {
    public static $data = [];
    public static function hasKey($key, $lang = null, $group = null, $shop = null) { return isset(self::$data[$shop][$key]); }
    public static function get($key, $lang = null, $group = null, $shop = null) { return self::$data[$shop][$key] ?? self::$data[0][$key] ?? false; }
    public static function updateValue($key, $value, $html = false, $group = null, $shop = null) { self::$data[$shop][$key] = $value; return true; }
    public static function deleteByName($key) { foreach (self::$data as &$data) { unset($data[$key]); } return true; }
}
class Shop {
    const CONTEXT_SHOP = 1;
    public static $context = 1;
    public static function isFeatureActive() { return true; }
    public static function getContext() { return self::$context; }
}
class Tools {
    public static $input = [];
    public static $admin;
    public static function getValue($key, $default = false) { return self::$input[$key] ?? $default; }
    public static function isSubmit($key) { return isset(self::$input[$key]); }
    public static function getAdminTokenLite($name) { return self::$admin; }
}
class Validate { public static function isLoadedObject($object) { return !empty($object->id); } }
class Currency { public $id; public $iso_code = 'EUR'; public function __construct($id) { $this->id = $id; } }
#[AllowDynamicProperties]
class Order { public $rows = []; public function getProductsDetail() { return $this->rows; } }
require __DIR__ . '/../jooim_heureka_conversion.php';
use Joobox\HeurekaConversion\ConversionPayload;
use Joobox\HeurekaConversion\ReleaseChecker;
$count = 0;
function check($condition, $message) { global $count; ++$count; if (!$condition) { throw new RuntimeException($message); } }
function context($shop = 1, $locale = 'en-GB', $iso = 'en') {
    return (object) ['shop' => (object) ['id' => $shop, 'id_shop_group' => 1],
        'language' => (object) ['locale' => $locale, 'iso_code' => $iso],
        'employee' => new class { public $allow = true; public function can($action, $tab) { return $this->allow; } },
        'controller' => new class { public $php_self = 'order-confirmation'; public $scripts = [];
            public function registerJavascript($id, $path, $options) { $this->scripts[$id] = [$path,$options]; } },
        'smarty' => new class { public $values = []; public function assign($name, $value) { $this->values[$name] = $value; } }];
}
Tools::$admin = bin2hex(random_bytes(16));
Module::$testContext = context();
$module = new Jooim_Heureka_Conversion();
check($module->install(), 'installation hooks');
check(!$module->settings()['enabled'], 'new shops disabled');
$settings = array_merge($module::defaults(), ['enabled' => true, 'key' => 'public-measurement-id']);
Configuration::$data[0][$module::CONFIG] = json_encode($settings);
check(!$module->settings()['enabled'], 'global key not inherited');
Configuration::$data[1][$module::CONFIG] = json_encode($settings);
check($module->settings()['enabled'], 'local shop settings loaded');
Module::$testContext = context(2);
$second = new Jooim_Heureka_Conversion();
check(!$second->settings()['enabled'], 'second shop isolation');
$order = new Order();
$order->id = 123; $order->id_shop = 1; $order->id_cart = 456; $order->id_currency = 1;
$order->secure_key = bin2hex(random_bytes(16)); $order->valid = false; $order->current_state = 2;
$order->total_paid_tax_incl = 25.0; $order->total_paid_tax_excl = 20.0;
$row = ['product_id' => 42, 'product_attribute_id' => 7, 'product_quantity' => 2,
    'unit_price_tax_incl' => 12.0, 'unit_price_tax_excl' => 10.0,
    'product_reference' => 'REF-42', 'product_name' => 'Product </script><script>alert(1)</script>'];
$order->rows = [$row];
$payload = ConversionPayload::build($order, [$row], 'EUR', $settings);
check($payload['items'][0]['id'] === '42_7', 'combination identifiers');
check($payload['total'] === 25.0 && $payload['adjustment'] === 1.0, 'shipping reconciliation');
check($payload['items'][0]['price'] === 12.0, 'historical inclusive price');
$exclusive = ConversionPayload::build($order, [$row], 'EUR', array_merge($settings,['tax'=>'excl']));
check($exclusive['total'] === 20.0 && $exclusive['items'][0]['price'] === 10.0, 'exclusive tax values');
$nonPayer = clone $order; $nonPayer->total_paid_tax_incl = 20.0;
$nonPayerRow = $row; $nonPayerRow['unit_price_tax_incl'] = 10.0;
check(ConversionPayload::build($nonPayer,[$nonPayerRow],'EUR',$settings)['adjustment'] === 0.0,'non VAT payer');
check(ConversionPayload::build($order,[$row],'CZK',$settings)['currency']==='CZK','order currency preserved');
check(ConversionPayload::build($order,[$row],'invalid',$settings) === null,'invalid currency');
check(ConversionPayload::build($order,[],'EUR',$settings) === null,'empty products');
foreach (['product'=>'42','reference'=>'REF-42'] as $mode=>$expected) {
    check(ConversionPayload::build($order,[$row],'EUR',array_merge($settings,['item_id'=>$mode]))['items'][0]['id']===$expected,'identifier mode '.$mode);
}
check(ConversionPayload::build($order,[$row],'EUR',array_merge($settings,['separator'=>'-']))['items'][0]['id']==='42-7','feed separator');
$negative = clone $order; $negative->total_paid_tax_incl = -1;
check(ConversionPayload::build($negative,[$row],'EUR',$settings)===null,'negative total');
foreach (['product_quantity'=>0,'unit_price_tax_incl'=>-1,'product_name'=>''] as $key=>$value) {
    $bad=$row;$bad[$key]=$value;check(ConversionPayload::build($order,[$bad],'EUR',$settings)===null,'bad row '.$key);
}
$discounted=clone $order;$discounted->total_paid_tax_incl=20;
check(ConversionPayload::build($discounted,[$row],'EUR',$settings)['adjustment']===-4.0,'negative discount adjustment');
check(ConversionPayload::build($order,[$row,$row],'EUR',$settings)['items'][0]['quantity']===4,'duplicate rows merged');
$conflict=$row;$conflict['unit_price_tax_incl']=13;
check(ConversionPayload::build($order,[$row,$conflict],'EUR',$settings)===null,'conflicting duplicate rejected');
$module->context->controller->php_self='product';
$productJson=$module->hookDisplayHeader([]);
check(json_decode($productJson,true)['page']==='product_detail','product payload');
check(strpos($productJson,'publicKey')===false,'no unnecessary product page key');
check(count($module->context->controller->scripts)===1,'local asset registration');
$module->context->controller->php_self='index';
check($module->hookDisplayHeader([])==='','no catalog-wide tracking');
$module->context->controller->php_self='order-confirmation';
Tools::$input=['key'=>$order->secure_key,'id_cart'=>456];
check($second->hookDisplayOrderConfirmation(['order'=>$order])==='','cross shop order blocked');
Tools::$input['key']=bin2hex(random_bytes(16));
check($module->hookDisplayOrderConfirmation(['order'=>$order])==='','wrong order key blocked');
Tools::$input['key']=[];
check($module->hookDisplayOrderConfirmation(['order'=>$order])==='','array key blocked');
Tools::$input=['key'=>$order->secure_key,'id_cart'=>999];
check($module->hookDisplayOrderConfirmation(['order'=>$order])==='','wrong cart blocked');
Tools::$input['id_cart']=456;
Configuration::$data[1]['PS_OS_CANCELED']=6;$order->current_state=6;
check($module->hookDisplayOrderConfirmation(['order'=>$order])==='','cancelled order blocked');
$order->current_state=2;
Configuration::$data[1][$module::CONFIG]=json_encode(array_merge($settings,['validated_only'=>true]));
check($module->hookDisplayOrderConfirmation(['order'=>$order])==='','unvalidated order filter');
Configuration::$data[1][$module::CONFIG]=json_encode($settings);
$json=$module->hookDisplayOrderConfirmation(['order'=>$order]);
check(json_decode($json,true)['order']['orderId']==='123','conversion payload');
check(strpos($json,'</script>')===false,'script breakout escaped');
check(strpos($json,$order->secure_key)===false,'secure order key never exposed');
check($module->hookDisplayOrderConfirmation(['order'=>$order])==='','duplicate hook suppressed');
check(ReleaseChecker::parse(404,'')['status']==='none','no releases');
foreach ([429,500,0] as $code) { check(ReleaseChecker::parse($code,'{}')['status']==='unavailable','HTTP failure '.$code); }
check(ReleaseChecker::parse(200,'{broken')['status']==='unavailable','malformed JSON');
check(ReleaseChecker::parse(200,json_encode(['tag_name'=>'bad']))['status']==='unavailable','invalid tag');
foreach ([['tag_name'=>[],'assets'=>[]],['tag_name'=>'1.00.00','assets'=>'invalid']] as $badRelease) {
    check(ReleaseChecker::parse(200,json_encode($badRelease))['status']==='unavailable','invalid API schema');
}
$release=['tag_name'=>'v1.01.00','assets'=>[['name'=>'jooim_heureka_conversion-1.01.00.zip'],['name'=>'jooim_heureka_conversion-1.01.00.zip.sha256']]];
check(ReleaseChecker::parse(200,json_encode($release))['status']==='available','installation release');
$release['prerelease']=true;
check(ReleaseChecker::parse(200,json_encode($release))['status']==='unavailable','prerelease excluded');
check(ReleaseChecker::parse(200,json_encode(['tag_name'=>'1.00.00','assets'=>[]]))['status']==='source_only','no install assets');
// Cache prevents tests from making any network requests.
Configuration::$data[1][$module::RELEASE]=json_encode(['status'=>'none','version'=>'','checked'=>time()]);
Tools::$input=[];Shop::$context=0;
check(strpos($module->getContent(),'WARNING:')===0,'single shop required');Shop::$context=1;
$_SERVER['REQUEST_METHOD']='POST';Tools::$input=['saveJooimHc'=>'1','hc_token'=>'wrong'];
check(strpos($module->getContent(),'ERROR:')===0,'CSRF blocked');
Tools::$input=['saveJooimHc'=>'1','hc_token'=>Tools::$admin];
$module->context->employee->allow=false;
check(strpos($module->getContent(),'ERROR:')===0,'edit permission enforced');
$module->context->employee->allow=true;
foreach ($settings as $key=>$value) { Tools::$input['hc_'.$key]=is_bool($value)?($value?'1':'0'):$value; }
Tools::$input['hc_market']='attacker.invalid';
check(strpos($module->getContent(),'ERROR:Invalid settings.')===0,'invalid market blocked');
Tools::$input['hc_market']='cz';
check(strpos($module->getContent(),'SUCCESS:')===0 && $module->settings()['market']==='cz','valid form saves');
check(!$second->settings()['enabled'],'saving first shop preserves second shop');
$english=json_decode(file_get_contents(__DIR__.'/../translations/en.json'),true);
foreach (glob(__DIR__.'/../translations/*.json') as $file) {
    $catalog=json_decode(file_get_contents($file),true,512,JSON_THROW_ON_ERROR);
    check(array_keys($catalog)===array_keys($english),'catalog coverage '.basename($file));
    check(count(array_filter($catalog,static function($value){return is_string($value)&&$value!=='';}))===count($english),'nonempty translations '.basename($file));
}
Module::$testContext=context(1,'sk-SK','sk');$slovak=new Jooim_Heureka_Conversion();
check($slovak->t('Enable tracking')==='Povoliť meranie','Slovak locale');
Module::$testContext=context(1,'fr-CA','fr');$canadian=new Jooim_Heureka_Conversion();
check($canadian->t('Enable tracking')==='Activer le suivi','Canadian locale');
Module::$testContext=context(1,'../../escape','zz');$fallback=new Jooim_Heureka_Conversion();
check($fallback->t('Enable tracking')==='Enable tracking','safe fallback locale');
Module::$cmpEnabled=true;
$renderer=new ReflectionMethod($module,'renderPayload');$renderer->setAccessible(true);
$payloadWithCmp=json_decode($renderer->invoke($module,['market'=>'sk','page'=>'product_detail']),true);
check($payloadWithCmp['cmpExpected']===true,'active CMP requirement reaches browser');
Module::$cmpEnabled=false;
check($module->uninstall(),'uninstall');
check(!isset(Configuration::$data[1][$module::CONFIG]),'uninstall removes settings');
echo "Passed $count isolated PHP checks.\n";
