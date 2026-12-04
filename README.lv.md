# Cenu salīdzināšanas reklāmguvumu uzskaite

Nosūtiet produktu un iegādes pasākumus uz Heureka.sk un Heureka.cz, pamatojoties uz apmeklētāja piekrišanu.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_heureka_conversion` · `1.01.03`

Reģionālajiem variantiem kopīga lietotāja rokasgrāmata; dzimtās valodas pārbaude nav veikta. Papildu izstrādātāju informācija angļu tehniskajā atsaucē.

<!-- user-guide:overview -->
## Pārskats

Heureka.sk/Heureka.cz OCM v2 precēm un pasūtījumu reklāmguvumiem; neveido XML.

<!-- user-guide:features -->
## Galvenās funkcijas

Izolēti veikali, preces/varianta/atsauces ID, vēsturiskas cenas/valūta, nodokļu izvēle un derīgu pasūtījumu filtrs.

<!-- user-guide:requirements -->
## Prasības

Nepieciešams administrators, strādājošs veikals, JavaScript un tēmas āķi. Katru veikalu konfigurējiet atsevišķi.

<!-- user-guide:platforms -->
## Atbalstītās versijas

Mērķis: PrestaShop 8.x/9.x. Ar PHP 7.4 saderīga sintakse; izmantojiet konkrētā PrestaShop prasīto PHP un pārbaudiet instalāciju.

<!-- user-guide:installation -->
## Instalēšana

Veidojiet dublējumu un testējiet testa vidē. Lejupielādējiet instalācijas ZIP un SHA256 no GitHub laidiena pielikumiem, pārbaudiet summu un augšupielādējiet moduļu pārvaldniekā. Neizmantojiet automātisko Source code ZIP.

<!-- user-guide:configuration -->
## Konfigurācija

Izvēlieties tirgu un publisko Conversion Tracking(New) atslēgu: atbalstītas 36 burtciparu zīmes. API Gateway Basic/Base64 un Verified by Customers ir citi dati. Saskaņojiet ITEM_ID, nosaukumus un nodokļus ar neatkarīgo XML plūsmu.

<!-- user-guide:consent -->
## Piekrišanas integrācija

Izvēlieties to pašu avotu kā citi moduļi. Iebūvētais JOObox vai skaidri norādīts Cookiebot/pašu adapteris izmanto īstās analītikas izvēles. Nezināms/noraidīts bloķē SDK; Google Advanced viens pats neatļauj Heureka.

<!-- user-guide:usage -->
## Lietošana

Atļaujiet analītiku, atveriet preci ar ?hgtid=test un pārbaudiet reģionālo SDK/pieprasījumu. HTTP 201 apstiprina šo pieprasījumu; HTTP 401 gadījumā pārbaudiet konversijas atslēgu/tirgu, ne Gateway datus. Pārbaudiet paneli, summas un dublikātus; vēlākas atmaksas/maksājumi netiek sinhronizēti.

<!-- user-guide:verification -->
## Testēšana un pārbaude

Pārbaudiet nezināmu, noraidītu, dotu, atjaunotu un atsauktu piekrišanu; tīklu, glabāšanu, summas un veikalu izolāciju. Diagnostika nepierāda pieņemšanu piegādātāja pusē.

<!-- user-guide:troubleshooting -->
## Problēmu novēršana

Pārbaudiet veikalu, piekrišanas avotu, iestatījumus, āķus, CSP, reklāmu bloķētājus un kešatmiņu. Neuzspiediet piekrišanu un neizpaudiet atslēgas/klientu datus.

<!-- user-guide:limitations -->
## Saderība un ierobežojumi

Nav vispārējas juridiskas vai platformas sertifikācijas. Testējiet tēmu, kasi, optimizāciju, pārlūkus un vairākus veikalus. Nosūtītos datus nevar atsaukt; SDK tīrīšana atkarīga no piegādātāja.

<!-- user-guide:faq -->
## Bieži jautājumi

Nav mērījumu? Vispirms pārbaudiet īsto analītikas piekrišanu. Modulis nekonfigurē Google/Heureka kontus un automātiski nebloķē svešus skriptus.

<!-- user-guide:updates -->
## Atjauninājumi

Dublējiet, testējiet apstiprināto ZIP un atkārtojiet pieņemšanu. Versiju pārbaude automātiski neinstalē atjauninājumus.

<!-- user-guide:license -->
## Licence

Pielāgota MIT atvasināta licence, nevis standarta MIT. Katrā veikala kājenē saglabājiet redzamu klikšķināmu joobox.eu saiti; moduļi koplieto vienu saiti.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Autors un atbalsts

Bezmaksas GitHub modulis neietver individuālu tehnisko atbalstu. Instalēšana, konfigurācija, ražošanas testi, atjauninājumi un problēmu novēršana ir maksas Joobox PrestaShop Cloud pakalpojumi vai saskaņoti ar JOO INTERNET MEDIA LTD.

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
