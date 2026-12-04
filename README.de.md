# Conversion-Tracking für Preisvergleichsportale

Senden von Produkt- und Kaufereignissen an Heureka.sk und Heureka.cz basierend auf der Einwilligung des Besuchers.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_heureka_conversion` · `1.01.03`

Benutzerhandbuch. Regionale Varianten verwenden dieselbe Sprachfassung; keine muttersprachliche Prüfung. Weitere Entwicklerdetails stehen in der englischen technischen Referenz.

<!-- user-guide:overview -->
## Überblick

Heureka.sk/Heureka.cz OCM v2 für Produktbesuche und Bestellkonversionen; kein XML-Feedgenerator.

<!-- user-guide:features -->
## Hauptfunktionen

Getrennte Shops, Produkt-/Varianten-/Referenzkennungen, historische Preise/Währung, Steuerwahl und Filter gültiger Bestellungen.

<!-- user-guide:requirements -->
## Voraussetzungen

Administratorzugriff, funktionsfähiger Shop, JavaScript und Theme-Hooks erforderlich. Jeden Multishop getrennt konfigurieren.

<!-- user-guide:platforms -->
## Unterstützte Versionen

Ziel: PrestaShop 8.x/9.x. PHP 7.4-kompatible Syntax; die PHP-Vorgaben der jeweiligen PrestaShop-Version gelten. Installation testen.

<!-- user-guide:installation -->
## Installation

Sichern und im Testshop prüfen. Installations-ZIP und SHA256 aus den GitHub-Release-Anlagen laden, Prüfsumme kontrollieren und im Modulmanager hochladen. Nicht das automatische Source code ZIP installieren.

<!-- user-guide:configuration -->
## Konfiguration

Markt und öffentlichen Schlüssel aus Conversion Tracking(New) wählen: unterstützt 36 alphanumerische Zeichen. API-Gateway-Basic/Base64 und Verified-by-Customers-Schlüssel sind andere Zugangsdaten. ITEM_ID, Namen und Steuerwahl mit dem unabhängigen XML-Feed abgleichen.

<!-- user-guide:consent -->
## Einwilligungsintegration

Gleiche Einwilligungsquelle wie andere Module wählen. Natives JOObox oder explizites Cookiebot/eigener Adapter übernimmt tatsächliche Analyseentscheidungen. Unbekannt/verweigert blockiert das SDK; Google Advanced allein erlaubt Heureka nicht.

<!-- user-guide:usage -->
## Verwendung

Analyse erlauben, Produkt mit ?hgtid=test öffnen und regionales SDK/Anfrage prüfen. HTTP 201 bestätigt diese Anfrage; bei HTTP 401 Konversionsschlüssel/Markt statt Gateway-Zugangsdaten prüfen. Portal, Beträge und Duplikate kontrollieren; spätere Erstattungen/Zahlungen werden nicht synchronisiert.

<!-- user-guide:verification -->
## Tests und Prüfung

Unbekannte, verweigerte, erteilte, wiederhergestellte und widerrufene Einwilligung testen; Netzwerk, Speicher, Beträge und Shop-Trennung prüfen. Diagnose bestätigt keinen Anbieterempfang.

<!-- user-guide:troubleshooting -->
## Fehlerbehebung

Shop, Einwilligungsquelle, Einstellungen, Hooks, CSP, Werbeblocker und Cache prüfen. Einwilligung nicht erzwingen; keine Schlüssel oder Kundendaten veröffentlichen.

<!-- user-guide:limitations -->
## Kompatibilität und Grenzen

Keine allgemeine Rechts- oder Plattformzertifizierung. Theme, Checkout, Optimierung, Browser und Multishop testen. Gesendete Daten sind nicht rückholbar; SDK-Bereinigung ist anbieterspezifisch.

<!-- user-guide:faq -->
## Häufige Fragen

Keine Messung? Zuerst tatsächliche Analyse-Einwilligung prüfen. Das Modul konfiguriert keine Google/Heureka-Konten und blockiert keine fremden Skripte automatisch.

<!-- user-guide:updates -->
## Aktualisierungen

Sichern, geprüftes ZIP zunächst testen und Abnahme wiederholen. Die Versionsprüfung installiert keine Updates automatisch.

<!-- user-guide:license -->
## Lizenz

Eigene MIT-abgeleitete Lizenz, keine Standard-MIT. Sichtbaren anklickbaren joobox.eu-Link im Footer jedes Shops behalten; Joobox-Module teilen einen Link.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Autor und Support

Dieses kostenlose GitHub-Modul bietet keinen individuellen technischen Support. Installation, Konfiguration, Produktionstests, Updates und Fehlerbehebung sind kostenpflichtige Joobox-PrestaShop-Cloud-Leistungen oder ausdrücklich mit JOO INTERNET MEDIA LTD vereinbarte Dienste.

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
