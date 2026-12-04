# Comparison Shopping Conversion Tracking

Send product and purchase events to Heureka.sk and Heureka.cz based on visitor consent.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_heureka_conversion` · `1.01.03`

User guide. Regional variants share this language guide; no native-speaker review is claimed. The English technical reference below contains additional developer details.

<!-- user-guide:overview -->
## Overview

Heureka.sk and Heureka.cz OCM v2 product and order conversion measurement; no XML feed generation.

<!-- user-guide:features -->
## Main features

Shop-isolated settings, product/combination/reference IDs, stored order currency/prices, selectable tax reporting and optional validated-order filter.

<!-- user-guide:requirements -->
## Requirements

Administrator access, a working shop, JavaScript and the theme hooks are required. Configure each multishop store separately.

<!-- user-guide:platforms -->
## Supported versions

Target: PrestaShop 8.x and 9.x. Runtime syntax is PHP 7.4-compatible; use the PHP version supported by your exact PrestaShop release. Test the actual installation.

<!-- user-guide:installation -->
## Installation

Back up and test on staging. Download the installation ZIP and SHA256 from GitHub release assets, verify the checksum and upload through Module Manager. Do not install the automatic Source code ZIP.

<!-- user-guide:configuration -->
## Configuration

Select the market and its Conversion Tracking (New) public key: supported format 36 alphanumeric characters. API Gateway Basic/Base64 credentials and Verified by Customers keys are different. Match ITEM_ID, names and tax mode to your independent XML feed.

<!-- user-guide:consent -->
## Consent integration

Select the same consent source as cooperating modules. Native JOObox or explicit Cookiebot/custom mapping grants analytics only from actual choices. Unknown/denied blocks the SDK; Google Advanced alone never permits Heureka.

<!-- user-guide:usage -->
## Usage

Grant analytics, visit a product with ?hgtid=test and inspect the regional SDK and conversion request. HTTP 201 indicates acceptance of that request; HTTP 401 requires checking the conversion key/market, not Gateway credentials. Check dashboard, totals and duplicates; later refunds/payment changes are not synchronized.

<!-- user-guide:verification -->
## Testing and verification

Test unknown, denied, granted, restored and withdrawn consent; inspect actual network requests and browser storage. Check product/order amounts and two-shop isolation. Diagnostics do not prove vendor acceptance.

<!-- user-guide:troubleshooting -->
## Troubleshooting

Check the selected shop, consent source, saved settings, theme hooks, CSP, ad blockers and caches. Never force consent or share keys/customer data in diagnostic output.

<!-- user-guide:limitations -->
## Compatibility and limitations

No blanket legal or platform certification. Test themes, checkout, cache optimizers, browsers and multishop. Already transmitted data cannot be recalled; external SDK cleanup needs vendor-specific handling.

<!-- user-guide:faq -->
## Frequently asked questions

No tracking? Check actual analytics consent first. Installing a module does not configure Google/Heureka accounts or automatically block unrelated scripts.

<!-- user-guide:updates -->
## Updates

Back up, install a reviewed release ZIP on staging and repeat acceptance checks. The update panel checks metadata; it does not install updates automatically.

<!-- user-guide:license -->
## License

Custom MIT-derived license, not standard MIT. Retain the visible clickable joobox.eu footer credit in every shop; installed Joobox modules share one credit.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Author and support

This free GitHub module has no individual technical support. Installation, configuration, production testing, updates and troubleshooting are paid Joobox PrestaShop Cloud services or services expressly agreed with JOO INTERNET MEDIA LTD.

[JOO INTERNET MEDIA LTD](https://joobox.eu/) · [Joobox](https://support.joobox.eu) · [GitHub](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_heureka_conversion)

<!-- user-guide:example -->
```text
PrestaShop 8.x / 9.x
jooim_heureka_conversion 1.01.03
```

```text
?hgtid=test
heureka('authenticate', CONVERSION_KEY)
HTTP 201 / HTTP 401
ITEM_ID
```

[English](README.md#technical-reference)

<a id="technical-reference"></a>

<!-- preserved-technical-reference -->

# Comparison Shopping Conversion Tracking

Measure product visits and order conversions on Heureka.sk and Heureka.cz, with separate configuration for each shop.

| | |
| --- | --- |
| Module | `jooim_heureka_conversion` |
| Version | `1.01.02` |
| Target platforms | PrestaShop 8.x and 9.x |
| PHP | 7.4 or newer, subject to your PrestaShop version's requirements |
| Author | JOO INTERNET MEDIA LTD |
| License | [Joobox Module License 1.0](LICENSE), a custom MIT-derived license |

## Features

- Current Heureka OCM v2 SDK for product details and order confirmations, for both Slovak and Czech markets.
- Independent settings and public conversion keys per shop, without inheriting another shop's key.
- Consent-first tracking: no Heureka SDK request until the consent adapter grants analytics consent.
- Product, product/combination or reference identifiers, with selectable `_` or `-` combination separator.
- Historical order prices, tax-inclusive or tax-exclusive reporting, actual order currency and separate non-product adjustments.
- Order ID reporting for Heureka's duplicate detection, plus duplicate suppression within the current page.
- Optional validated-order filtering; cancelled and error orders are excluded.
- English source text and 34 locale catalogs covering the requested languages and regional variants.
- Joobox support panel, GitHub link and a cached, read-only check of the latest stable GitHub release.
- Visible storefront footer attribution linking to [joobox.eu](https://joobox.eu/).
- No production dependencies, database migrations, overrides, cron jobs or public module endpoints.

## Installation

1. Download the installation ZIP and `.sha256` file from the assets of a [GitHub release](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_heureka_conversion/releases). **Do not use GitHub's automatic “Source code ZIP”.** If no release asset is published, build the installation ZIP as described below.
2. Verify the ZIP's SHA-256 checksum, then upload it through **Modules → Module Manager → Upload a module**.
3. Install the module on a staging shop. In multishop mode, select one shop before configuring it.
4. Choose Heureka.sk or Heureka.cz and enter that shop's **API key for conversion tracking** from **Conversion tracking (new)** in the Heureka administration. Heureka calls this a public key and embeds it in `heureka('authenticate', ...)`. The API key for **Verified by Customers** is a different key and must not be used here. This version supports the confirmed **36-character alphanumeric** OCM key format (`A–Z`, `a–z`, `0–9`), without hyphens or UUID separators. Surrounding whitespace is trimmed. **API Gateway Basic credentials, including Base64-encoded values, are rejected.** No request is sent to Heureka to validate a key. Replace previously saved Gateway values; they are not converted into conversion keys.
5. Match the item identifier scheme and product names to the exact `ITEM_ID` and names used by the shop's existing Heureka XML feed.
6. Choose the same tax reporting mode as configured in Heureka, integrate your consent manager and enable tracking.
7. Perform the acceptance checks below for each shop before production use.

The configuration panels appear in this order: **Joobox support → Update check → Heureka Conversion Tracking**. Renaming the API key field does not change or remove an existing saved value. Saving requires Module Manager edit access (`AdminModulesSf`) and permission to configure this module; POST and CSRF checks remain enforced.

The form uses keyboard-accessible switches and a responsive layout with compact fields. Saved choices are restored when reopening the page. The API key field stays empty and shows a saved-key badge; leave it blank to retain the existing key, or enter a replacement. A key is required only when enabling tracking without a saved key. Other submitted choices remain visible after validation or storage errors.

Single-shop installations use PrestaShop's effective configuration scope. With multishop enabled, settings and keys remain isolated per shop. Settings are disabled by default until saved separately for each shop. Uninstalling removes all module settings and cached release results. Back up configuration before uninstalling.

## Conversion key and API Gateway

Use the key embedded in the `heureka('authenticate', ...)` snippet for **Conversion Tracking (New)**. Gateway credentials generated for `https://api.heureka.group` use `Authorization: Basic ...` and are a different credential. The OCM SDK uses the conversion key for its own harvest request; pasting a Gateway credential into this module does not authenticate that request.

**Format evidence:** Heureka's public OCM guide identifies which key to use but does not publish an exhaustive length/character specification. The 36-alphanumeric rule is this release's explicit supported-format policy based on the merchant's successful OCM test, not a claimed universal specification from the public guide. No alternative production key was tested. If Heureka supplies a different OCM key format, obtain confirmation before changing this policy. Illustrative keys in documentation are not validation test vectors.

An invalid replacement shows a translated error and preserves the entire previously saved configuration. An invalid key saved by an older candidate is reported in the Back Office and cannot initialize storefront tracking. The form accepts enough input to trim surrounding whitespace; it never truncates a valid 36-character key to satisfy validation.

## Consent integration

With `jooim_cookie_banner` 1.1.0 or newer enabled, analytics consent is connected automatically. The module reads the banner's actual `JooboxConsent.allowed('analytics')` decision, registers start/stop callbacks once, and listens to `joobox:consent-ready` and `joobox:consent`, regardless of script initialization order. Event details and `gtag()` presence are never interpreted as permission. Legacy flags cannot override the active banner; a missing expected API keeps the SDK blocked. Google Advanced mode does not authorize Heureka: an explicit analytics grant is always required.

Without the Joobox banner, the existing external-CMP adapter below remains available. Connect it on every relevant page, including persisted consent on subsequent visits.

Before the module's script loads, set the initial state from the CMP's actual decision:

```js
window.jooimAnalyticsConsent = true; // Only when analytics consent is already granted.
```

For subsequent decisions, dispatch a boolean event:

```js
window.dispatchEvent(new CustomEvent('jooim:analytics-consent', { detail: true }));
// Withdraw consent:
window.dispatchEvent(new CustomEvent('jooim:analytics-consent', { detail: false }));
```

After the module script has loaded, the equivalent API is `window.jooimHeurekaConsent(true)` or `window.jooimHeurekaConsent(false)`. Strings such as `"true"` do not grant consent. An event dispatched before the script registers its listener must also be reflected in `window.jooimAnalyticsConsent`.

This adapter does not replace the CMP or configure Google Consent Mode. Keep the CMP's analytics and Google Consent Mode decisions consistent. Revocation prevents further module processing, removes the module's unconsumed queue entries and attempts to cancel pending SDK tags. It cannot unload already executed third-party code, retract data already sent, or cancel retries already owned by the vendor SDK. Joobox Cookie Banner attempts first-party cookie cleanup and reloads on withdrawal. Other CMPs must provide their own cleanup/reload policy; third-party storage still requires vendor-specific handling. Heureka documents the analytical `hg_ocm_id` cookie.

## Order values, tax and feed matching

This is a **conversion module**, not an XML feed generator. It never creates or modifies product feeds.

Conversions use the order's stored product names, unit prices, totals and ISO currency. They preserve the checkout tax result, including tax-exempt orders, rather than recalculating it with today's settings or forcing the shop's current default currency. Shipping, wrapping, order discounts and rounding are reconciled as one non-product adjustment. Product-level reductions remain in the stored unit prices.

The historical order language may differ from the XML feed's language. Verify exact product naming and identifier matching before enabling the module; it does not rewrite order names into the shop's current default language. The selected ID scheme must also distinguish combinations. Conflicting duplicate identifiers, empty references and invalid payloads are skipped rather than sent with ambiguous data.

Heureka recommends its portal currency: EUR for Slovakia and CZK for Czechia. This module sends the real order currency without converting amounts. Check Heureka's supported currencies before enabling other currencies.

By default, conversions are measured when the customer visits the order confirmation, including pending bank transfer/COD orders. **Only validated orders** requires PrestaShop's stored `valid` flag at that moment. This flag is not a guarantee that payment was collected. Later payment, cancellation, refund or order modifications are not synchronized. Split-cart confirmations report only orders passed to the hook by the core/payment flow; validate your specific checkout.

## Acceptance checks

- Use staging shops on both PrestaShop 8 and 9, including a multishop installation with different keys, currencies and tax rules.
- Deny analytics: verify no Heureka SDK or tracking request. Grant it: verify the correct regional SDK and consent behavior.
- Visit a product with `?hgtid=test` after granting analytics. Follow Heureka's documented test procedure to inspect the `hg_ocm_id` cookie and conversion payload.
- Complete orders with combinations, a discount, shipping, tax exemption and a second currency. Compare identifiers and names with the actual feed, and amounts with the order.
- Check rejected consent, guest checkout, pending payment, validated-only mode, cancelled/error orders and repeated confirmation visits.
- Inspect Heureka's response and dashboard for acceptance and duplicate detection. An enqueued browser call is not proof of an accepted conversion.
- Confirm the theme renders `displayHeader`, `displayOrderConfirmation` and `displayFooter`, and that the visible Joobox footer link is present in every shop.

### Consent and duplicate handling

A valid restored banner receipt starts the relevant page SDK automatically. A fresh analytics grant starts the pending product or order action on the same page; rejection keeps it blocked. Repeated consent notifications, reopening preferences and repeated payload nodes do not create additional same-order submissions. A cancelled, still-unconsumed order may resume once if analytics is granted again on that same page. Orders already handed to the SDK are not replayed. Each regional/page SDK is inserted once for the pending batch; ambiguous mixed-market markup is rejected.

Deduplication is **in-memory for one document lifecycle**. Refreshing or loading a new confirmation document may submit the order again; Heureka's stable order-ID handling is the separate server-side duplicate safeguard. The module does not use persistent cross-session deduplication or replay an order on a different page. Later DOM-injected conversion payloads after the SDK has consumed its initial queue are not a supported AJAX checkout contract.

Use one Heureka integration only. Disable duplicate theme, GTM or other module snippets. CSP, ad blockers and payment flows that omit the confirmation page can prevent measurement. Configure CSP for the official SDK and its actual network destinations after reviewing them on staging.

## Consent sources and interoperability

Choose the same **Consent source** in every participating module for each shop:

| Source | Setup and authority |
| --- | --- |
| Automatic | Existing native Joobox consent takes priority. Without an expected native banner, an unambiguous Cookiebot instance can be detected. |
| Joobox Cookie Banner | Requires the banner's public API; a missing API keeps optional tracking blocked. |
| Cookiebot | Install and configure Cookiebot separately. Only `hasResponse === true`, `consent.method === 'explicit'` and actual boolean category decisions are mapped. Cookiebot owns Google consent commands. |
| Custom CMP adapter | Connect your CMP's verified decisions using the example below. GA4 owns Basic Google signals; no second banner is displayed. |

The shared interface keeps `JooboxConsent.version === '2.0'` and adds `protocolVersion === '2.1'`. `getState(category)` returns `granted`, `denied` or `unknown`; `allowed(category)` is true only for a grant. Analytics and marketing are independent. Missing categories, unknown sources and conflicting source/shop configurations never grant tracking. Use the matching audit implementation in all modules when using these new provider settings; older release tags may not contain them.

For a custom CMP, configure **Custom CMP adapter** and publish its actual current state after the provider script is available, on restoration and on every change:

```js
// Example only: these states must come from the visitor's actual CMP decision.
window.JooboxConsentProvider.publish('custom', '1', {
  analytics: 'granted',
  marketing: 'denied',
  preferences: 'denied',
  ad_user_data: 'denied',
  ad_personalization: 'denied'
});
```

Replace `1` with the current shop ID. Handle `joobox:provider-open` and `joobox:provider-withdraw` by opening or withdrawing through the real CMP. External CMPs own persistence, cleanup and their consent UI. A native Joobox banner configured for an external provider delegates footer actions and hides its own choice dialog.

External integrations can read `window.JooboxConsent.getState('analytics')`, register lifecycle callbacks with `register(category, start, stop)`, or use `subscribe(callback, {id: 'your-integration'})`; subscriptions immediately receive the restored state and return an unsubscribe function. Repeated IDs retain one subscriber. `diagnostics()` identifies source/shop/conflicts without verifying vendor delivery. Google commands, `gtag` presence or `__tcfapi` presence alone never authorize Meta or Heureka. TCF requires a custom adapter that checks both applicable purposes and the particular vendor's authorization; automatic TCF/GPP adapters are not supplied.

## Staging checks and troubleshooting

1. Test a fresh visitor, stored acceptance, stored refusal, analytics-only, marketing-only and both categories. Check requests and storage in browser developer tools; a configured ID alone is not proof of delivery.
2. Grant consent after page load, then withdraw during a pending request. Confirm future events stop. Already transmitted events cannot be recalled; external SDK-owned retries may continue.
3. Repeat initialization and consent notifications. Review the documented per-page deduplication limits and repeat order confirmation in another tab.
4. Test two shops with different IDs, languages, currencies and tax rules. Confirm each shop uses its own saved settings and authority.
5. If tracking stays blocked, inspect `window.JooboxConsent.diagnostics()`, source selection, privacy signals, CSP, ad blockers and required theme hooks. Never force a grant to make a test pass.
6. Review Back Office duplicate-module warnings and manually inspect theme/GTM tags. Detection covers known enabled module names; it cannot discover every third-party installation or safely disable one.

Back Office diagnostics describe saved configuration. They cannot read arbitrary visitors' decisions or verify remote acceptance. Keep early consent scripts in their documented order; do not combine/defer them through theme optimizers without checking the result.

## Languages

English, French, German, Polish, Czech, Slovak, Spanish, Italian, Portuguese, Dutch, Luxembourgish, Danish, Swedish, Norwegian, Finnish, Ukrainian, Bulgarian, Croatian, Estonian, Greek, Hungarian, Irish, Latvian, Lithuanian, Maltese, Romanian and Slovenian are bundled.

Belgian locales use French, Dutch or German; Canadian locales use English or French. Norwegian `nb` and `nn` aliases currently share the Norwegian Bokmal catalog, not a separately translated Nynorsk catalog. The back-office language selects the module interface; storefront attribution uses the storefront language. Unknown locales fall back to English. Catalogs live in `translations/*.json`; native-speaker review is recommended.

## Support and updates

This free GitHub module is provided without individual technical support. Installation, configuration, production testing, updates and troubleshooting are available to customers of Joobox PrestaShop Cloud or another paid service expressly agreed with JOO INTERNET MEDIA LTD.

[Get Joobox support](https://support.joobox.eu) · [GitHub repository](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_heureka_conversion)

The configuration page shows the current version, latest stable GitHub version, last check in UTC and update status. Checks are cached for six hours and use the GitHub API without credentials; storefront requests never check GitHub. Unavailable checks, unpublished releases and releases missing installation assets are reported separately. Updates are never installed automatically. A distribution requires both `jooim_heureka_conversion-VERSION.zip` and its `.sha256` release asset.

## Development and distribution

Regression tests are maintained locally in the ignored `tests/` directory. They are not required by the running module and are not included in this repository or the installation ZIP. Local test commands and results are recorded in the local project documentation.

Check the PHP source syntax with:

```sh
find . -name '*.php' -not -path './dist/*' -exec php -l {} \;
```

Build a reproducible installation archive with Python 3:

```sh
python3 tools/build.py --candidate
```

Output:

```text
dist/audit-candidate/jooim_heureka_conversion-1.01.02.zip
dist/audit-candidate/jooim_heureka_conversion-1.01.02.zip.sha256
```

The module icon is bundled as `logo.png`, following the Joobox navy and cyan ribbon design with a conversion-tracking symbol.

The installation ZIP contains one `jooim_heureka_conversion/` root directory. The build uses an explicit runtime file list; Git metadata, local documentation, tests and development tools are excluded. `docs/`, `dist/` and `tests/` are ignored by Git. README and LICENSE are intentionally included in the repository and installation package.

### Validation status

Local regression checks use PrestaShop API doubles and browser fixtures. They cover consent, validation, shop isolation and tracking lifecycles; they do not certify real PrestaShop compatibility. Module runtime syntax targets PHP 7.4+, while each PrestaShop release imposes its own PHP requirements. Automated execution in this audit uses PHP 8.4 and macOS JavaScriptCore; PHP 7.4/8.1 execution remains unverified.

**Functionally verified on the tested PrestaShop installation**, based on merchant acceptance with Cookie Banner 1.02.00 and Heureka Conversion 1.01.01 on 23 October 2026. This is not universal compatibility certification. The full PrestaShop/PHP matrix, other installations, upgrades, multishop checkout, themes/CSP/optimizers, all languages and third-party CMPs remain installation-specific verification requirements. Native-speaker translation review remains necessary. Official installation assets are the ZIP and checksum attached to the corresponding GitHub Release; local audit candidates are not published releases.

PHPStan was not run: this repository has no installed analysis environment or platform stubs.

Version 1.01.01 was functionally verified with Cookie Banner 1.02.00 on the merchant’s tested PrestaShop installation on 23 October 2026. Analytics denial, grant, restoration and withdrawal, product and order SDK loading, HTTP 201 conversion acceptance and confirmation in Heureka administration were reported successful. Automated tests send no live conversions.

## Official references

- [Heureka.sk conversion measurement](https://sluzby.heureka.sk/napoveda/meranie-konverzii/)
- [Heureka.cz conversion measurement](https://sluzby.heureka.cz/napoveda/mereni-konverzi/)
- [Heureka API Gateway authentication](https://api.heureka.group/docs/getting-started)
- [PrestaShop 8 multistore development](https://devdocs.prestashop-project.org/8/modules/concepts/multistore/)
- [PrestaShop 9 multistore development](https://devdocs.prestashop-project.org/9/development/multistore/)
- [Order confirmation hook](https://devdocs.prestashop-project.org/9/modules/concepts/hooks/list-of-hooks/displayorderconfirmation/)

## License and attribution

Distributed under the **[Joobox Module License 1.0](LICENSE)**, a custom MIT-derived license with a mandatory storefront attribution condition. **It is not the standard MIT License.**

Each shop using the module, including modified copies and every shop in a multishop installation, must retain a visible, readable and clickable footer link with anchor text **joobox.eu** pointing to **https://joobox.eu/**. Custom themes must render the footer hook or provide an equivalent visible footer attribution. See LICENSE for the complete terms.


## Localization

English is the source language. Bundled JSON dictionaries provide deterministic locale → language → English fallback; native PrestaShop XLIFF dictionaries and literal extraction manifests expose the same wordings under `International > Translations > Installed modules translations`. Installed languages are required for the native editor. Existing classic dictionaries remain available where present. Belgian locales use Dutch, French or German; Canadian locales use English or French. Norwegian Bokmål, Luxembourgish and Icelandic catalogs are included. These regional names do not imply separate languages.

Catalog presence and structural validation do not certify translation quality. Some diagnostic and legacy wordings still fall back to English. Run `python3 tools/check-translations.py` for exact per-locale unchanged-English inventories in the ignored local `docs/appearance-localization/` directory. Native speaker review and installation-level native editor checks remain required.


Administration contains the settings and diagnostics directly, without an additional styling tab. Diagnostics display the translated configured consent provider name. The internal value `joobox` corresponds to GDPR Cookie Consent & Google Consent Mode v2. These configuration checks do not observe a visitor’s live consent or prove acceptance by Heureka; verify those in the storefront and vendor account.

The reported acceptance did not conclusively establish absence of duplicate harvest requests, exact ITEM_ID matching with an independent XML feed, Heureka.cz behavior or all external CMPs/languages/platform versions. Per-page deduplication and payload math have isolated automated coverage; these tests do not prove cross-page/provider deduplication or feed matching.

## Multilingual user documentation and Back Office Manual

The language selector links to 28 equivalent user guides in root-level `README.<language>.md` files. English remains `README.md`. Regional French/Dutch/German Belgian variants and English/French Canadian variants use their canonical language guides. Norwegian `no`/`nn` use the Bokmål guide; a separate Nynorsk translation is not supplied. Icelandic and Luxembourgish guides are included. The original extended English technical reference is retained here for developer and detailed integration information.

Open the module configuration and choose **Manual** below the module icon/title. The tab caption and its 15 user-guide sections follow the Back Office language, with regional-language and English fallback. It is read-only, works without external requests and shares its source paragraphs with the localized README. Existing configuration permissions, save forms and frontend consent/measurement behavior remain unchanged. The Heureka settings panel now has Settings and Manual tabs; GA4 keeps Measurement, Orders and Advanced plus Manual; the banner appends Manual to its existing tabs.

Documentation maintenance:

```sh
python3 tools/readme/make.py
python3 tools/readme/make.py --check
python3 tools/readme/check.py
php tools/readme/test.php
```

Edit `tools/readme/locales.json`, update every affected language, regenerate README/Manual files and update the internal project records with every functional change. Commit the public user guides, source messages, renderer and runtime Manual JSON together. `check.py` checks required sections/locales, navigation and local links, technical tokens, API spellings, versions, encoding and exact generated content. Identical untranslated English paragraphs are errors; this cannot certify semantic translation quality. Native-speaker review is not claimed. Internal reports remain in ignored `docs/`; they are not runtime documentation.

Installation archives include localized user README files so their language links work after extraction, as well as the local Manual content. They exclude the documentation generator, tests, internal reports and AGENTS.md. Local candidates are not published releases.
