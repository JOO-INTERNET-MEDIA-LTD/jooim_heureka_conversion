# Kainų palyginimo konversijų stebėjimas

Siųsti prekių ir pirkimo įvykius į Heureka.sk ir Heureka.cz, remiantis lankytojo sutikimu.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_heureka_conversion` · `1.01.03`

Regioniniams variantams bendras naudotojo vadovas; gimtakalbio patikra neatlikta. Papildoma kūrėjų informacija pateikta angliškoje techninėje nuorodoje.

<!-- user-guide:overview -->
## Apžvalga

Heureka.sk/Heureka.cz OCM v2 produktams ir užsakymų konversijoms; nekuria XML.

<!-- user-guide:features -->
## Pagrindinės funkcijos

Izoliuotos parduotuvės, produkto/varianto/nuorodos ID, istorinės kainos/valiuta, mokesčių pasirinkimas ir galiojančių užsakymų filtras.

<!-- user-guide:requirements -->
## Reikalavimai

Reikia administratoriaus, veikiančios parduotuvės, JavaScript ir temos kablių. Kiekvieną parduotuvę konfigūruokite atskirai.

<!-- user-guide:platforms -->
## Palaikomos versijos

Tikslas: PrestaShop 8.x/9.x. Su PHP 7.4 suderinama sintaksė; naudokite konkrečiam PrestaShop reikalingą PHP ir patikrinkite diegimą.

<!-- user-guide:installation -->
## Diegimas

Sukurkite kopiją ir testuokite bandomojoje aplinkoje. Atsisiųskite diegimo ZIP ir SHA256 iš GitHub laidos priedų, patikrinkite sumą ir įkelkite per modulių valdymą. Nenaudokite automatinio Source code ZIP.

<!-- user-guide:configuration -->
## Konfigūracija

Pasirinkite rinką ir viešą Conversion Tracking(New) raktą: palaikomi 36 raidiniai-skaitiniai ženklai. API Gateway Basic/Base64 ir Verified by Customers yra kiti duomenys. Suderinkite ITEM_ID, pavadinimus ir mokesčius su nepriklausomu XML srautu.

<!-- user-guide:consent -->
## Sutikimo integracija

Pasirinkite tą patį šaltinį kaip kituose moduliuose. Savasis JOObox arba aiškus Cookiebot/nuosavas adapteris naudoja tikrus analitikos pasirinkimus. Nežinomas/atmestas blokuoja SDK; vien Google Advanced neleidžia Heureka.

<!-- user-guide:usage -->
## Naudojimas

Leiskite analitiką, atverkite produktą su ?hgtid=test ir tikrinkite regioninį SDK/užklausą. HTTP 201 patvirtina tą užklausą; HTTP 401 atveju tikrinkite konversijos raktą/rinką, ne Gateway duomenis. Tikrinkite skydelį, sumas ir dublikatus; vėlesni grąžinimai/mokėjimai nesinchronizuojami.

<!-- user-guide:verification -->
## Testavimas ir patikra

Tikrinkite nežinomą, atmestą, suteiktą, atkurtą ir atšauktą sutikimą; tinklą, saugyklą, sumas ir parduotuvių izoliavimą. Diagnostika neįrodo tiekėjo priėmimo.

<!-- user-guide:troubleshooting -->
## Trikčių šalinimas

Patikrinkite parduotuvę, sutikimo šaltinį, nustatymus, kablius, CSP, reklamų blokavimą ir podėlį. Neverskite sutikti ir neskelbkite raktų/klientų duomenų.

<!-- user-guide:limitations -->
## Suderinamumas ir apribojimai

Nėra visuotinio teisinio ar platformos sertifikavimo. Testuokite temą, atsiskaitymą, optimizavimą, naršykles ir kelias parduotuves. Išsiųstų duomenų neatsiimsite; SDK valymas priklauso nuo tiekėjo.

<!-- user-guide:faq -->
## Dažni klausimai

Nėra matavimų? Pirmiausia patikrinkite tikrąjį analitikos sutikimą. Modulis nekonfigūruoja Google/Heureka paskyrų ir automatiškai neblokuoja svetimų scenarijų.

<!-- user-guide:updates -->
## Atnaujinimai

Kopijuokite, testuokite patvirtintą ZIP ir pakartokite priėmimą. Versijų tikrinimas automatiškai nediegia atnaujinimų.

<!-- user-guide:license -->
## Licencija

Individuali MIT pagrindu sukurta licencija, ne standartinė MIT. Kiekvienos parduotuvės apačioje išlaikykite matomą paspaudžiamą joobox.eu nuorodą; moduliai dalijasi viena nuoroda.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Autorius ir pagalba

Nemokamas GitHub modulis neteikia individualios techninės pagalbos. Diegimas, konfigūracija, gamybiniai testai, atnaujinimai ir trikčių šalinimas yra mokamos Joobox PrestaShop Cloud paslaugos arba sutartos su JOO INTERNET MEDIA LTD.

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
