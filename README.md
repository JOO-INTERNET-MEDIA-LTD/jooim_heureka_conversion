# Heureka Conversion Tracking for PrestaShop

Measure product visits and order conversions on Heureka.sk and Heureka.cz, with separate configuration for each shop.

| | |
| --- | --- |
| Module | `jooim_heureka_conversion` |
| Version | `1.01.00` |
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
4. Choose Heureka.sk or Heureka.cz and enter that shop's **public conversion measurement key**, not its Verified by Customers key.
5. Match the item identifier scheme and product names to the exact `ITEM_ID` and names used by the shop's existing Heureka XML feed.
6. Choose the same tax reporting mode as configured in Heureka, integrate your consent manager and enable tracking.
7. Perform the acceptance checks below for each shop before production use.

Settings are disabled by default until saved separately for each shop. Uninstalling removes all module settings and cached release results. Back up configuration before uninstalling.

## Consent integration

With `jooim_cookie_banner` 1.1.0 or newer enabled, analytics consent is connected automatically. The module reads the banner's current effective decision and listens for changes, regardless of script initialization order. Legacy flags cannot override the active banner; a missing expected API keeps the SDK blocked. Google Advanced mode does not authorize Heureka: an explicit analytics grant is always required.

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

This adapter does not replace the CMP or configure Google Consent Mode. Keep the CMP's analytics and Google Consent Mode decisions consistent. Revocation prevents further module processing; it cannot unload an already executed third-party SDK or retract sent data. Joobox Cookie Banner attempts first-party cookie cleanup and reloads on withdrawal. Other CMPs must provide their own cleanup/reload policy; third-party storage still requires vendor-specific handling. Heureka documents the analytical `hg_ocm_id` cookie.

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

Use one Heureka integration only. Disable duplicate theme, GTM or other module snippets. CSP, ad blockers and payment flows that omit the confirmation page can prevent measurement. Configure CSP for the official SDK and its actual network destinations after reviewing them on staging.

## Languages

English, French, German, Polish, Czech, Slovak, Spanish, Italian, Portuguese, Dutch, Luxembourgish, Danish, Swedish, Norwegian, Finnish, Ukrainian, Bulgarian, Croatian, Estonian, Greek, Hungarian, Irish, Latvian, Lithuanian, Maltese, Romanian and Slovenian are bundled.

Belgian locales use French, Dutch or German; Canadian locales use English or French. Norwegian `nb` and `nn` aliases currently share the Norwegian Bokmal catalog, not a separately translated Nynorsk catalog. The back-office language selects the module interface; storefront attribution uses the storefront language. Unknown locales fall back to English. Catalogs live in `translations/*.json`; native-speaker review is recommended.

## Support and updates

This free GitHub module is provided without individual technical support. Installation, configuration, production testing, updates and troubleshooting are available to customers of Joobox PrestaShop Cloud or another paid service expressly agreed with JOO INTERNET MEDIA LTD.

[Get Joobox support](https://joobox.eu/en-gb/support) · [GitHub repository](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_heureka_conversion)

The configuration page shows the current version, latest stable GitHub version, last check in UTC and update status. Checks are cached for six hours and use the GitHub API without credentials; storefront requests never check GitHub. Unavailable checks, unpublished releases and releases missing installation assets are reported separately. Updates are never installed automatically. A distribution requires both `jooim_heureka_conversion-VERSION.zip` and its `.sha256` release asset.

## Development and distribution

Run PHP regression checks and syntax validation:

```sh
php tests/run.php
find . -name '*.php' -not -path './dist/*' -exec php -l {} \;
```

On macOS with JavaScriptCore available, run the isolated JavaScript tests from the module root:

```sh
/System/Library/Frameworks/JavaScriptCore.framework/Versions/A/Helpers/jsc tests/tracking.js
```

Build a reproducible installation archive with Python 3:

```sh
python3 tools/build.py
```

Output:

```text
dist/jooim_heureka_conversion-1.01.00.zip
dist/jooim_heureka_conversion-1.01.00.zip.sha256
```

The installation ZIP contains one `jooim_heureka_conversion/` root directory. The build uses an explicit runtime file list; Git metadata, local documentation, tests and development tools are excluded. `docs/` and `dist/` are ignored by Git. README and LICENSE are intentionally included in the repository and installation package.

### Validation status

Version 1.01.00 passed 128 isolated PHP checks and 25 isolated JavaScript checks on PHP 8.4 / JavaScriptCore. Hook signatures, configuration methods and order APIs were compared with official PrestaShop 8.2.0 and 9.0.0 sources. These checks use API doubles and do not establish full platform compatibility.

**Actual PrestaShop 8/9 installation, database lifecycle, theme rendering, CMP integration and Heureka conversion acceptance remain pending.** PHPStan was not run: the project has no installed PHPStan or PrestaShop analysis stubs. PHP 7.4/8.1 execution and other supported platform runtime combinations also require verification before release approval.

## Official references

- [Heureka.sk conversion measurement](https://sluzby.heureka.sk/napoveda/meranie-konverzii/)
- [Heureka.cz conversion measurement](https://sluzby.heureka.cz/napoveda/mereni-konverzi/)
- [PrestaShop 8 multistore development](https://devdocs.prestashop-project.org/8/modules/concepts/multistore/)
- [PrestaShop 9 multistore development](https://devdocs.prestashop-project.org/9/development/multistore/)
- [Order confirmation hook](https://devdocs.prestashop-project.org/9/modules/concepts/hooks/list-of-hooks/displayorderconfirmation/)

## License and attribution

Distributed under the **[Joobox Module License 1.0](LICENSE)**, a custom MIT-derived license with a mandatory storefront attribution condition. **It is not the standard MIT License.**

Each shop using the module, including modified copies and every shop in a multishop installation, must retain a visible, readable and clickable footer link with anchor text **joobox.eu** pointing to **https://joobox.eu/**. Custom themes must render the footer hook or provide an equivalent visible footer attribution. See LICENSE for the complete terms.
