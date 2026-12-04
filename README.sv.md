# Konverteringsspårning för prisjämförelse

Skicka produkt- och köpevent till Heureka.sk och Heureka.cz baserat på besökarnas samtycke.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_heureka_conversion` · `1.01.03`

Användarhandbok gemensam för regionala varianter; ingen modersmålsgranskning. Fler utvecklardetaljer finns i den engelska tekniska referensen.

<!-- user-guide:overview -->
## Översikt

Produkt- och orderkonverteringar med Heureka.sk/Heureka.cz OCM v2; genererar inte XML.

<!-- user-guide:features -->
## Huvudfunktioner

Isolerade butiker, produkt-/variant-/referens-ID, historiska priser/valuta, skatteval och filter för giltiga ordrar.

<!-- user-guide:requirements -->
## Krav

Kräver administratör, fungerande butik, JavaScript och temahookar. Konfigurera varje butik separat.

<!-- user-guide:platforms -->
## Versioner som stöds

Mål: PrestaShop 8.x/9.x. PHP 7.4-kompatibel syntax; använd PHP-versionen som din PrestaShop kräver och testa installationen.

<!-- user-guide:installation -->
## Installation

Säkerhetskopiera och testa i staging. Hämta installations-ZIP och SHA256 från GitHub-releasebilagor, kontrollera hash och ladda upp via modulhanteraren. Installera inte automatiskt Source code ZIP.

<!-- user-guide:configuration -->
## Konfiguration

Välj marknad och offentlig Conversion Tracking(New)-nyckel: stöder 36 alfanumeriska tecken. API Gateway Basic/Base64 och Verified by Customers är andra uppgifter. Matcha ITEM_ID, namn och skatt med oberoende XML-flöde.

<!-- user-guide:consent -->
## Samtyckesintegration

Välj samma källa som andra moduler. Inbyggd JOObox eller uttrycklig Cookiebot/egen adapter använder verkliga analysval. Okänt/nekat blockerar SDK; Google Advanced räcker inte för Heureka.

<!-- user-guide:usage -->
## Användning

Tillåt analys, öppna produkt med ?hgtid=test och kontrollera regionalt SDK/anrop. HTTP 201 bekräftar detta anrop; kontrollera vid HTTP 401 konverteringsnyckel/marknad, inte Gateway-uppgifter. Kontrollera portal, belopp och dubbletter; senare återbetalningar/betalningar synkroniseras inte.

<!-- user-guide:verification -->
## Test och verifiering

Testa okänt, nekat, givet, återställt och återkallat samtycke; nätverk, lagring, belopp och butiksisolering. Diagnostik bevisar inte mottagande hos leverantören.

<!-- user-guide:troubleshooting -->
## Felsökning

Kontrollera butik, samtyckeskälla, inställningar, hookar, CSP, annonsblockerare och cache. Tvinga inte samtycke; dela inte nycklar/kunddata.

<!-- user-guide:limitations -->
## Kompatibilitet och begränsningar

Ingen generell juridisk eller plattformscertifiering. Testa tema, kassa, optimering, webbläsare och multibutik. Skickade data kan inte återtas; SDK-rensning är leverantörsspecifik.

<!-- user-guide:faq -->
## Vanliga frågor

Ingen mätning? Kontrollera först verkligt analyssamtycke. Modulen konfigurerar inte Google/Heureka-konton och blockerar inte andra skript automatiskt.

<!-- user-guide:updates -->
## Uppdateringar

Säkerhetskopiera, testa godkänd ZIP och upprepa acceptans. Versionskontrollen installerar inte uppdateringar automatiskt.

<!-- user-guide:license -->
## Licens

Egen MIT-härledd licens, inte standard-MIT. Behåll synlig klickbar joobox.eu-länk i varje butiks sidfot; moduler delar en länk.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Författare och support

Denna kostnadsfria GitHub-modul saknar individuell teknisk support. Installation, konfiguration, produktionstester, uppdateringar och felsökning är betalda Joobox PrestaShop Cloud-tjänster eller avtalas med JOO INTERNET MEDIA LTD.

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
