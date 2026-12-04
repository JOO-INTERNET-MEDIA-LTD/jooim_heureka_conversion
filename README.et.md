# Hinnavõrdluse konversioonide jälgimine

Saatke külastaja nõusolekul toote- ja ostuüritused saidile Heureka.sk ja Heureka.cz.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_heureka_conversion` · `1.01.03`

Piirkondlike variantide ühine kasutusjuhend; emakeelse kõneleja kontrolli pole tehtud. Täiendavad arendajadetailid on ingliskeelses tehnilises viites.

<!-- user-guide:overview -->
## Ülevaade

Heureka.sk/Heureka.cz OCM v2 toodete ja tellimuste konversioonidele; ei loo XML-i.

<!-- user-guide:features -->
## Põhifunktsioonid

Eraldatud poed, toote/variandi/viite-ID, ajaloolised hinnad/valuuta, maksurežiim ja kehtivate tellimuste filter.

<!-- user-guide:requirements -->
## Nõuded

Vajalikud on administraator, töötav pood, JavaScript ja teema hook’id. Seadistage iga pood eraldi.

<!-- user-guide:platforms -->
## Toetatud versioonid

Siht: PrestaShop 8.x/9.x. PHP 7.4-ga ühilduv süntaks; kasutage konkreetsele PrestaShopile sobivat PHP-d ja testige paigaldust.

<!-- user-guide:installation -->
## Paigaldamine

Varundage ja testige katsekeskkonnas. Laadige GitHubi väljalaske manustest paigaldus-ZIP ja SHA256, kontrollige räsi ning laadige moodulihaldurisse. Ärge kasutage automaatset Source code ZIP-i.

<!-- user-guide:configuration -->
## Seadistamine

Valige turg ja avalik Conversion Tracking(New) võti: toetatud 36 tähtnumbrilist märki. API Gateway Basic/Base64 ja Verified by Customers on muud andmed. Sobitage ITEM_ID, nimed ja maksud sõltumatu XML-vooga.

<!-- user-guide:consent -->
## Nõusoleku integreerimine

Valige teiste moodulitega sama allikas. Kohalik JOObox või selgesõnaline Cookiebot/oma adapter kasutab tegelikke analüütikavalikuid. Tundmatu/keelatud blokeerib SDK; Google Advanced üksi Heurekat ei luba.

<!-- user-guide:usage -->
## Kasutamine

Lubage analüütika, avage toode parameetriga ?hgtid=test ja kontrollige piirkondlikku SDK-d/päringut. HTTP 201 kinnitab seda päringut; HTTP 401 korral kontrollige konversioonivõtit/turgu, mitte Gateway andmeid. Kontrollige portaali, summasid ja duplikaate; hilisemaid tagastusi/makseid ei sünkroonita.

<!-- user-guide:verification -->
## Testimine ja kontroll

Testige tundmatut, keelatud, antud, taastatud ja tagasi võetud nõusolekut; võrku, salvestust, summasid ja poodide eraldamist. Diagnostika ei tõenda teenusepakkuja vastuvõttu.

<!-- user-guide:troubleshooting -->
## Tõrkeotsing

Kontrollige poodi, nõusolekuallikat, seadeid, hook’e, CSP-d, reklaamiblokeerijaid ja vahemälu. Ärge sundige nõusolekut ega jagage võtmeid/kliendiandmeid.

<!-- user-guide:limitations -->
## Ühilduvus ja piirangud

Üldine õigus- või platvormisertifikaat puudub. Testige teemat, kassat, optimeerimist, brausereid ja mitut poodi. Saadetud andmeid ei saa tagasi kutsuda; SDK puhastus sõltub teenusepakkujast.

<!-- user-guide:faq -->
## Korduvad küsimused

Mõõtmine puudub? Kontrollige esmalt tegelikku analüütikanõusolekut. Moodul ei seadista Google/Heureka kontosid ega blokeeri automaatselt võõraid skripte.

<!-- user-guide:updates -->
## Uuendused

Varundage, testige heakskiidetud ZIP-i ja korrake vastuvõtuteste. Versioonikontroll ei paigalda uuendusi automaatselt.

<!-- user-guide:license -->
## Litsents

Kohandatud MIT-põhine litsents, mitte tavaline MIT. Säilitage iga poe jaluses nähtav klõpsatav joobox.eu link; moodulid jagavad ühte linki.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Autor ja tugi

Tasuta GitHubi moodul ei sisalda individuaalset tehnilist tuge. Paigaldus, seadistus, tootmistestid, uuendused ja tõrkeotsing on tasulised Joobox PrestaShop Cloudi teenused või kokku lepitud JOO INTERNET MEDIA LTD-ga.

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
