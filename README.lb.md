# Miessung vu Konversioune vu Präisvergläicher

Schécken Produit a Kaf Evenementer ze Heureka.sk an Heureka.cz baséiert op Visiteur Zoustëmmung.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_heureka_conversion` · `1.01.03`

Benotzerhandbuch fir regional Varianten; net vun engem Mammesproochler nogekuckt. Weider Entwécklerdetailer stinn an der englescher technescher Referenz.

<!-- user-guide:overview -->
## Iwwersiicht

Heureka.sk/Heureka.cz OCM v2 fir Produkter a Bestellkonversiounen; kee XML-Generator.

<!-- user-guide:features -->
## Haaptfunktiounen

Getrennte Butteker, Produkt-/Variant-/Referenz-IDen, historesch Präisser/Währung, Steierwahl a Filter fir valabel Bestellungen.

<!-- user-guide:requirements -->
## Viraussetzungen

Administrateur, funktionéierende Buttek, JavaScript an Theme-Hooks sinn néideg. All Buttek separat astellen.

<!-- user-guide:platforms -->
## Ënnerstëtzt Versiounen

Zil: PrestaShop 8.x/9.x. PHP 7.4-kompatibel Syntax; benotzt de PHP vun Ärer PrestaShop-Versioun an test d’Installatioun.

<!-- user-guide:installation -->
## Installatioun

Sécherheetskopie maachen an am Testbuttek testen. Installatiouns-ZIP a SHA256 aus de GitHub-Release-Annexen eroflueden, Hash kontrolléieren an am Modulmanager eroplueden. Net den automatesche Source code ZIP installéieren.

<!-- user-guide:configuration -->
## Astellungen

Maart an ëffentleche Conversion Tracking(New)-Schlëssel wielen: ënnerstëtzt 36 alphanumeresch Zeechen. API Gateway Basic/Base64 a Verified by Customers si verschidden Donnéeën. ITEM_ID, Nimm a Steier mam onofhängegen XML-Feed ofgläichen.

<!-- user-guide:consent -->
## Integratioun vun der Zoustëmmung

Déiselwecht Quell wéi aner Moduler wielen. Nativen JOObox oder ausdréckleche Cookiebot/eegen Adapter liest tatsächlech Analysewahlen. Onbekannt/refuséiert blockéiert SDK; Google Advanced eleng erlaabt Heureka net.

<!-- user-guide:usage -->
## Benotzung

Analyse erlaben, Produkt mat ?hgtid=test opmaachen a regionalen SDK/Ufro kontrolléieren. HTTP 201 bestätegt dës Ufro; bei HTTP 401 Konversiounsschlëssel/Maart amplaz Gateway-Date kontrolléieren. Portal, Montanten an Duplikater iwwerpréiwen; spéider Remboursementer/Bezuelunge ginn net synchroniséiert.

<!-- user-guide:verification -->
## Tester a Kontroll

Onbekannt, refuséiert, erdeelt, restauréiert an zeréckgezunn Zoustëmmung testen; Netzwierk, Späicher, Montanten a Buttekstrennung kontrolléieren. Diagnostik beweist keng Empfangsbestätegung vum Ubidder.

<!-- user-guide:troubleshooting -->
## Problemer léisen

Buttek, Zoustëmmungsquell, Astellungen, Hooks, CSP, Reklammblocker a Cache kontrolléieren. Keng Zoustëmmung erzwingen a keng Schlësselen/Clientendate verëffentlechen.

<!-- user-guide:limitations -->
## Kompatibilitéit a Grenzen

Keng allgemeng juristesch oder Plattformzertifizéierung. Theme, Checkout, Optimiséierung, Browser a Multibuttek testen. Geschéckt Date kënnen net zeréckgeholl ginn; SDK-Botze hänkt vum Ubidder of.

<!-- user-guide:faq -->
## Heefeg Froen

Keng Miessung? Fir d’éischt déi tatsächlech Analysezoustëmmung kontrolléieren. De Modul konfiguréiert keng Google/Heureka-Konten a blockéiert keng friem Skripten automatesch.

<!-- user-guide:updates -->
## Aktualiséierungen

Sécherheetskopie maachen, approuvéierten ZIP testen an Ofnam widderhuelen. Versiounskontroll installéiert keng Aktualiséierungen automatesch.

<!-- user-guide:license -->
## Lizenz

Eegen MIT-ofgeleet Lizenz, net Standard-MIT. Siichtbaren uklickbare joobox.eu-Link am Footer vun all Buttek behalen; Moduler deelen ee Link.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Auteur an Ënnerstëtzung

Dëse gratis GitHub-Modul huet keng individuell technesch Ënnerstëtzung. Installatioun, Astellungen, Produktiounstester, Aktualiséierungen a Problemléisung si bezuelte Joobox PrestaShop Cloud-Servicer oder mat JOO INTERNET MEDIA LTD ofgemaach.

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
