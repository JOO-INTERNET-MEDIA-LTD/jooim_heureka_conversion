# Meranie konverzií z porovnávača

Odosielajte produktové udalosti a nákupy do Heureka.sk a Heureka.cz podľa súhlasu návštevníka.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_heureka_conversion` · `1.01.03`

Používateľská príručka. Regionálne varianty používajú spoločný jazykový návod; kontrola rodeným hovoriacim nebola vykonaná. Anglická technická referencia obsahuje ďalšie vývojárske podrobnosti.

<!-- user-guide:overview -->
## Prehľad

Meranie produktov a objednávkových konverzií Heureka.sk/Heureka.cz OCM v2; negeneruje XML feed.

<!-- user-guide:features -->
## Hlavné funkcie

Oddelené obchody, ID produktu/kombinácie/referencie, uložená mena/ceny objednávky, voliteľný daňový režim a filter platných objednávok.

<!-- user-guide:requirements -->
## Požiadavky

Vyžaduje sa administrátorský prístup, funkčný obchod, JavaScript a hooky témy. Každý obchod v multishop nastavte osobitne.

<!-- user-guide:platforms -->
## Podporované verzie

Cieľ: PrestaShop 8.x a9.x. Syntax modulu je kompatibilná s PHP 7.4; použite PHP podporované konkrétnou verziou PrestaShop. Otestujte reálnu inštaláciu.

<!-- user-guide:installation -->
## Inštalácia

Vytvorte zálohu a použite testovací obchod. Z príloh GitHub vydania stiahnite inštalačný ZIP a SHA256, overte kontrolný súčet a nahrajte cez správcu modulov. Nepoužívajte automatický Source code ZIP.

<!-- user-guide:configuration -->
## Konfigurácia

Vyberte trh a verejný kľúč Meranie konverzií(nové): podporovaných 36 alfanumerických znakov. API Gateway Basic/Base64 a Overené zákazníkmi používajú iné údaje. Zlaďte ITEM_ID, názvy a daňový režim s nezávislým XML feedom.

<!-- user-guide:consent -->
## Integrácia súhlasu

Vyberte rovnaký zdroj súhlasu ako v spolupracujúcich moduloch. Natívny JOObox alebo výslovný Cookiebot/vlastný adaptér vychádza zo skutočných analytických volieb. Neznámy/odmietnutý súhlas blokuje SDK; samotný Google Advanced Heureku nepovolí.

<!-- user-guide:usage -->
## Používanie

Udeľte analytický súhlas, otvorte produkt s ?hgtid=test a skontrolujte regionálne SDK a konverznú požiadavku. HTTP 201 znamená prijatie tejto požiadavky; pri HTTP 401 overte konverzný kľúč/trh, nie Gateway údaje. Overte administráciu, sumy a duplicity; neskoršie refundácie/platby sa nesynchronizujú.

<!-- user-guide:verification -->
## Testovanie a overenie

Otestujte neznámy, odmietnutý, udelený, obnovený a odvolaný súhlas; skontrolujte sieťové požiadavky a úložisko. Overte sumy produktov/objednávok a oddelenie dvoch obchodov. Diagnostika nepotvrdzuje prijatie poskytovateľom.

<!-- user-guide:troubleshooting -->
## Riešenie problémov

Skontrolujte obchod, zdroj súhlasu, uložené nastavenia, hooky, CSP, blokovanie reklám a cache. Nevynucujte súhlas a nezdieľajte kľúče ani zákaznícke údaje v diagnostike.

<!-- user-guide:limitations -->
## Kompatibilita a obmedzenia

Nejde o všeobecnú právnu ani platformovú certifikáciu. Otestujte tému, pokladňu, optimalizácie, prehliadače a multishop. Odoslané údaje nemožno vziať späť; čistenie SDK závisí od poskytovateľa.

<!-- user-guide:faq -->
## Časté otázky

Meranie nefunguje? Najprv overte skutočný analytický súhlas. Modul nenastavuje účty Google/Heureka ani automaticky neblokuje nesúvisiace skripty.

<!-- user-guide:updates -->
## Aktualizácie

Zálohujte, overený ZIP otestujte a zopakujte akceptačné skúšky. Panel aktualizácií kontroluje údaje o vydaní; aktualizácie neinštaluje automaticky.

<!-- user-guide:license -->
## Licencia

Vlastná licencia odvodená od MIT, nie štandardná MIT. V každom obchode ponechajte viditeľný klikateľný odkaz joobox.eu vo footeri; moduly Joobox zdieľajú jeden odkaz.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Autor a podpora

Bezplatný GitHub modul sa poskytuje bez individuálnej technickej podpory. Inštalácia, konfigurácia, produkčné testovanie, aktualizácie a riešenie problémov sú platené služby Joobox PrestaShop Cloud alebo služby výslovne dohodnuté s JOO INTERNET MEDIA LTD.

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
