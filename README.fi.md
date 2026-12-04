# Hintavertailun konversioseuranta

Lähetä tuote- ja ostotapahtumat osoitteeseen Heureka.sk ja Heureka.cz vierailijan suostumuksen perusteella.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_heureka_conversion` · `1.01.03`

Aluevarianttien yhteinen käyttöopas; ei äidinkielisen tarkistusta. Englanninkielinen tekninen viite sisältää kehittäjien lisätiedot.

<!-- user-guide:overview -->
## Yleiskuva

Heureka.sk/Heureka.cz OCM v2 tuote- ja tilauskonversioihin; ei luo XML-syötettä.

<!-- user-guide:features -->
## Pääominaisuudet

Eristetyt kaupat, tuote-/variantti-/viitetunnisteet, historialliset hinnat/valuutta, verovalinta ja kelvollisten tilausten suodatus.

<!-- user-guide:requirements -->
## Vaatimukset

Tarvitaan ylläpitäjä, toimiva kauppa, JavaScript ja teeman hookit. Määritä kukin kauppa erikseen.

<!-- user-guide:platforms -->
## Tuetut versiot

Kohde: PrestaShop 8.x/9.x. PHP 7.4-yhteensopiva syntaksi; käytä PrestaShop-versiosi edellyttämää PHP:tä ja testaa asennus.

<!-- user-guide:installation -->
## Asennus

Varmuuskopioi ja testaa testiympäristössä. Lataa asennus-ZIP ja SHA256 GitHub-julkaisun liitteistä, tarkista summa ja tuo moduulienhallinnasta. Älä asenna automaattista Source code ZIP:iä.

<!-- user-guide:configuration -->
## Asetukset

Valitse markkina ja julkinen Conversion Tracking(New)-avain: tuettu 36 aakkosnumeerista merkkiä. API Gateway Basic/Base64 ja Verified by Customers ovat eri tunnuksia. Sovita ITEM_ID, nimet ja verot riippumattomaan XML-syötteeseen.

<!-- user-guide:consent -->
## Suostumuksen integrointi

Valitse sama lähde kuin muissa moduuleissa. Natiivi JOObox tai erikseen määritetty Cookiebot/oma sovitin käyttää todellisia analytiikkavalintoja. Tuntematon/evätty estää SDK:n; Google Advanced yksin ei salli Heurekaa.

<!-- user-guide:usage -->
## Käyttö

Salli analytiikka, avaa tuote parametrilla ?hgtid=test ja tarkista alueellinen SDK/pyyntö. HTTP 201 vahvistaa pyynnön; HTTP 401 edellyttää konversioavaimen/markkinan tarkistusta, ei Gateway-tunnuksia. Tarkista portaali, summat ja kaksoiskappaleet; myöhempiä palautuksia/maksuja ei synkronoida.

<!-- user-guide:verification -->
## Testaus ja tarkistus

Testaa tuntematon, evätty, myönnetty, palautettu ja peruttu suostumus; verkko, tallennus, summat ja kauppojen eristys. Diagnostiikka ei todista toimittajan vastaanottoa.

<!-- user-guide:troubleshooting -->
## Vianmääritys

Tarkista kauppa, suostumuslähde, asetukset, hookit, CSP, mainosestot ja välimuisti. Älä pakota suostumusta tai jaa avaimia/asiakastietoja.

<!-- user-guide:limitations -->
## Yhteensopivuus ja rajoitukset

Ei yleistä oikeudellista tai alustasertifiointia. Testaa teema, kassa, optimointi, selaimet ja monikauppa. Lähetettyjä tietoja ei voi perua; SDK:n siivous riippuu toimittajasta.

<!-- user-guide:faq -->
## Usein kysytyt kysymykset

Ei mittausta? Tarkista ensin todellinen analytiikkasuostumus. Moduuli ei määritä Google/Heureka-tilejä eikä estä muita skriptejä automaattisesti.

<!-- user-guide:updates -->
## Päivitykset

Varmuuskopioi, testaa hyväksytty ZIP ja toista hyväksyntätestit. Versiotarkistus ei asenna päivityksiä automaattisesti.

<!-- user-guide:license -->
## Lisenssi

Oma MIT-johdannaislisenssi, ei tavallinen MIT. Säilytä näkyvä napsautettava joobox.eu-linkki jokaisen kaupan alatunnisteessa; moduulit jakavat yhden linkin.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Tekijä ja tuki

Ilmainen GitHub-moduuli ei sisällä henkilökohtaista teknistä tukea. Asennus, asetukset, tuotantotestaus, päivitykset ja vianmääritys ovat maksullisia Joobox PrestaShop Cloud-palveluja tai sovitaan JOO INTERNET MEDIA LTD:n kanssa.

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
