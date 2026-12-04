# Conversietracking voor prijsvergelijkers

Stuur product- en aankoopgebeurtenissen naar Heureka.sk en Heureka.cz op basis van toestemming van de bezoeker.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_heureka_conversion` · `1.01.03`

Gebruikershandleiding gedeeld door regionale varianten; geen beoordeling door moedertaalsprekers. Extra ontwikkelaarsdetails staan in de Engelse technische referentie.

<!-- user-guide:overview -->
## Overzicht

Heureka.sk/Heureka.cz OCM v2 voor producten en bestelconversies; genereert geen XML-feed.

<!-- user-guide:features -->
## Belangrijkste functies

Gescheiden winkels, product-/variant-/referentie-ID’s, historische prijzen/valuta, belastingkeuze en filter geldige bestellingen.

<!-- user-guide:requirements -->
## Vereisten

Beheerderstoegang, werkende winkel, JavaScript en thema-hooks vereist. Configureer elke winkel afzonderlijk.

<!-- user-guide:platforms -->
## Ondersteunde versies

Doel: PrestaShop 8.x/9.x. PHP 7.4-compatibele syntaxis; gebruik de PHP-versie die uw PrestaShop vereist en test de installatie.

<!-- user-guide:installation -->
## Installatie

Maak een back-up en test op staging. Download installatie-ZIP en SHA256 uit GitHub-releasebijlagen, controleer de hash en upload via Modulebeheer. Installeer niet de automatische Source code ZIP.

<!-- user-guide:configuration -->
## Configuratie

Kies markt en publieke sleutel Conversion Tracking(New): ondersteund 36 alfanumerieke tekens. API Gateway Basic/Base64 en Verified by Customers zijn andere gegevens. Stem ITEM_ID, namen en belasting af op uw onafhankelijke XML-feed.

<!-- user-guide:consent -->
## Toestemmingsintegratie

Kies dezelfde toestemmingsbron als andere modules. Native JOObox of expliciete Cookiebot/eigen adapter leest echte analysekeuzes. Onbekend/geweigerd blokkeert SDK; Google Advanced alleen staat Heureka niet toe.

<!-- user-guide:usage -->
## Gebruik

Geef analysetoestemming, open product met ?hgtid=test en controleer regionaal SDK/verzoek. HTTP 201 bevestigt dat verzoek; controleer bij HTTP 401 conversiesleutel/markt, niet Gateway-gegevens. Controleer portaal, bedragen en duplicaten; latere restituties/betalingen worden niet gesynchroniseerd.

<!-- user-guide:verification -->
## Testen en controleren

Test onbekende, geweigerde, verleende, herstelde en ingetrokken toestemming; netwerk, opslag, bedragen en winkelscheiding. Diagnostiek bewijst geen ontvangst door de aanbieder.

<!-- user-guide:troubleshooting -->
## Problemen oplossen

Controleer winkel, toestemmingsbron, instellingen, hooks, CSP, advertentieblokkers en cache. Forceer geen toestemming; deel geen sleutels/klantgegevens.

<!-- user-guide:limitations -->
## Compatibiliteit en beperkingen

Geen algemene juridische of platformcertificering. Test thema, checkout, optimalisatie, browsers en multistore. Verzonden gegevens zijn niet terug te halen; SDK-opruiming is aanbiederspecifiek.

<!-- user-guide:faq -->
## Veelgestelde vragen

Geen meting? Controleer eerst daadwerkelijke analysetoestemming. De module configureert geen Google/Heureka-accounts en blokkeert geen andere scripts automatisch.

<!-- user-guide:updates -->
## Updates

Maak een back-up, test de goedgekeurde ZIP en herhaal acceptatie. Versiecontrole installeert updates niet automatisch.

<!-- user-guide:license -->
## Licentie

Eigen MIT-afgeleide licentie, geen standaard-MIT. Behoud een zichtbare klikbare joobox.eu-link in elke winkelfooter; modules delen één link.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Auteur en ondersteuning

Deze gratis GitHub-module bevat geen individuele technische ondersteuning. Installatie, configuratie, productietests, updates en probleemoplossing zijn betaalde Joobox PrestaShop Cloud-diensten of overeengekomen met JOO INTERNET MEDIA LTD.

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
