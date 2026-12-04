# Konverteringssporing for prissammenligning

Send produkt- og købsbegivenheder til Heureka.sk og Heureka.cz baseret på besøgendes samtykke.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_heureka_conversion` · `1.01.03`

Brugervejledning fælles for regionale varianter; ingen modersmålsrevision. Flere udviklerdetaljer findes i den engelske tekniske reference.

<!-- user-guide:overview -->
## Oversigt

Heureka.sk/Heureka.cz OCM v2 for produkter og ordrekonverteringer; genererer ikke XML.

<!-- user-guide:features -->
## Vigtigste funktioner

Adskilte butikker, produkt-/variant-/reference-ID, historiske priser/valuta, afgiftsvalg og filter for gyldige ordrer.

<!-- user-guide:requirements -->
## Krav

Kræver administrator, fungerende butik, JavaScript og tema-hooks. Konfigurer hver butik separat.

<!-- user-guide:platforms -->
## Understøttede versioner

Mål: PrestaShop 8.x/9.x. PHP 7.4-kompatibel syntaks; brug PHP-versionen til din PrestaShop og test installationen.

<!-- user-guide:installation -->
## Installation

Sikkerhedskopiér og test i staging. Hent installations-ZIP og SHA256 fra GitHub-releasebilag, kontrollér hash og upload via moduladministrationen. Brug ikke automatisk Source code ZIP.

<!-- user-guide:configuration -->
## Konfiguration

Vælg marked og offentlig Conversion Tracking(New)-nøgle: understøtter 36 alfanumeriske tegn. API Gateway Basic/Base64 og Verified by Customers er andre legitimationsoplysninger. Match ITEM_ID, navne og afgifter med separat XML-feed.

<!-- user-guide:consent -->
## Samtykkeintegration

Vælg samme kilde som andre moduler. Indbygget JOObox eller udtrykkelig Cookiebot/egen adapter bruger faktiske analysevalg. Ukendt/afvist blokerer SDK; Google Advanced alene tillader ikke Heureka.

<!-- user-guide:usage -->
## Brug

Tillad analyse, åbn produkt med ?hgtid=test og kontrollér regionalt SDK/anmodning. HTTP 201 bekræfter anmodningen; ved HTTP 401 kontrollér konverteringsnøgle/marked, ikke Gateway-data. Kontrollér portal, beløb og dubletter; senere refusioner/betalinger synkroniseres ikke.

<!-- user-guide:verification -->
## Test og kontrol

Test ukendt, afvist, givet, gendannet og tilbagekaldt samtykke; netværk, lager, beløb og butiksadskillelse. Diagnostik beviser ikke leverandørmodtagelse.

<!-- user-guide:troubleshooting -->
## Fejlfinding

Kontrollér butik, samtykkekilde, indstillinger, hooks, CSP, reklameblokering og cache. Tving ikke samtykke; del ikke nøgler/kundedata.

<!-- user-guide:limitations -->
## Kompatibilitet og begrænsninger

Ingen generel juridisk eller platformcertificering. Test tema, checkout, optimering, browsere og multibutik. Sendte data kan ikke tilbagekaldes; SDK-oprydning afhænger af leverandøren.

<!-- user-guide:faq -->
## Ofte stillede spørgsmål

Ingen måling? Kontrollér først det faktiske analysesamtykke. Modulet konfigurerer ikke Google/Heureka-konti og blokerer ikke andre scripts automatisk.

<!-- user-guide:updates -->
## Opdateringer

Sikkerhedskopiér, test den godkendte ZIP og gentag accept. Versionskontrol installerer ikke opdateringer automatisk.

<!-- user-guide:license -->
## Licens

Egen MIT-afledt licens, ikke standard-MIT. Bevar et synligt klikbart joobox.eu-link i hver butiks sidefod; moduler deler ét link.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Forfatter og support

Dette gratis GitHub-modul har ingen individuel teknisk support. Installation, konfiguration, produktionstest, opdateringer og fejlfinding er betalte Joobox PrestaShop Cloud-tjenester eller aftalt med JOO INTERNET MEDIA LTD.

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
