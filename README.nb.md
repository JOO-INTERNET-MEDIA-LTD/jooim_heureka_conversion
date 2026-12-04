# Konverteringssporing for prissammenligning

Send produkt- og kjøpsbegivenheter til Heureka.sk og Heureka.cz basert på besøkendes samtykke.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_heureka_conversion` · `1.01.03`

Brukerveiledning felles for regionale varianter; ikke morsmålsvurdert. Norsk no/nn viser til bokmål, ikke egen nynorsk oversettelse. Flere utviklerdetaljer finnes i engelsk teknisk referanse.

<!-- user-guide:overview -->
## Oversikt

Heureka.sk/Heureka.cz OCM v2 for produktbesøk og ordrekonverteringer; lager ikke XML.

<!-- user-guide:features -->
## Hovedfunksjoner

Isolerte butikker, produkt-/variant-/referanse-ID, historiske priser/valuta, avgiftsvalg og filter for gyldige ordrer.

<!-- user-guide:requirements -->
## Krav

Krever administrator, fungerende butikk, JavaScript og temahooker. Konfigurer hver butikk separat.

<!-- user-guide:platforms -->
## Støttede versjoner

Mål: PrestaShop 8.x/9.x. PHP 7.4-kompatibel syntaks; bruk PHP som din PrestaShop-versjon krever og test installasjonen.

<!-- user-guide:installation -->
## Installasjon

Sikkerhetskopier og test i staging. Last ned installasjons-ZIP og SHA256 fra GitHub-utgivelsesvedlegg, kontroller hash og last opp i modulbehandleren. Ikke installer automatisk Source code ZIP.

<!-- user-guide:configuration -->
## Konfigurasjon

Velg marked og offentlig Conversion Tracking(New)-nøkkel: støtter 36 alfanumeriske tegn. API Gateway Basic/Base64 og Verified by Customers er andre opplysninger. Samsvar ITEM_ID, navn og avgift med uavhengig XML-feed.

<!-- user-guide:consent -->
## Samtykkeintegrasjon

Velg samme kilde som andre moduler. Innebygd JOObox eller uttrykkelig Cookiebot/egen adapter bruker faktiske analysevalg. Ukjent/avslått blokkerer SDK; Google Advanced alene tillater ikke Heureka.

<!-- user-guide:usage -->
## Bruk

Gi analysesamtykke, åpne produkt med ?hgtid=test og kontroller regionalt SDK/forespørsel. HTTP 201 bekrefter forespørselen; ved HTTP 401 sjekk konverteringsnøkkel/marked, ikke Gateway-data. Kontroller portal, beløp og duplikater; senere refusjoner/betalinger synkroniseres ikke.

<!-- user-guide:verification -->
## Testing og kontroll

Test ukjent, avslått, gitt, gjenopprettet og trukket samtykke; nettverk, lagring, beløp og butikkisolasjon. Diagnostikk beviser ikke leverandørmottak.

<!-- user-guide:troubleshooting -->
## Feilsøking

Kontroller butikk, samtykkekilde, innstillinger, hooker, CSP, annonseblokkering og hurtigbuffer. Ikke tving samtykke eller del nøkler/kundedata.

<!-- user-guide:limitations -->
## Kompatibilitet og begrensninger

Ingen generell juridisk eller plattformsertifisering. Test tema, kasse, optimalisering, nettlesere og multibutikk. Sendte data kan ikke tilbakekalles; SDK-opprydding er leverandørspesifikk.

<!-- user-guide:faq -->
## Vanlige spørsmål

Ingen måling? Kontroller først faktisk analysesamtykke. Modulen konfigurerer ikke Google/Heureka-kontoer og blokkerer ikke andre skript automatisk.

<!-- user-guide:updates -->
## Oppdateringer

Sikkerhetskopier, test godkjent ZIP og gjenta akseptanse. Versjonskontroll installerer ikke oppdateringer automatisk.

<!-- user-guide:license -->
## Lisens

Egen MIT-avledet lisens, ikke standard-MIT. Behold synlig klikkbar joobox.eu-lenke i hver butikks bunntekst; moduler deler én lenke.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Forfatter og støtte

Denne gratis GitHub-modulen har ikke individuell teknisk støtte. Installasjon, konfigurasjon, produksjonstester, oppdateringer og feilsøking er betalte Joobox PrestaShop Cloud-tjenester eller avtalt med JOO INTERNET MEDIA LTD.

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
