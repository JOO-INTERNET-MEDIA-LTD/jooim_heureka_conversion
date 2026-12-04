# Měření konverzí ze srovnávače

Odesílejte produktové události a nákupy do Heureka.sk a Heureka.cz podle souhlasu návštěvníka.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_heureka_conversion` · `1.01.03`

Uživatelská příručka. Regionální varianty sdílejí jazykový návod; kontrola rodilým mluvčím neproběhla. Další vývojářské podrobnosti obsahuje anglická technická reference.

<!-- user-guide:overview -->
## Přehled

Produktové a objednávkové konverze Heureka.sk/Heureka.cz OCM v2; nevytváří XML feed.

<!-- user-guide:features -->
## Hlavní funkce

Oddělené obchody, ID produktu/kombinace/reference, historické ceny/měna, volba daní a filtr platných objednávek.

<!-- user-guide:requirements -->
## Požadavky

Vyžaduje se správce, funkční obchod, JavaScript a hooky tématu. Každý obchod nastavte samostatně.

<!-- user-guide:platforms -->
## Podporované verze

Cíl: PrestaShop 8.x/9.x. Syntax odpovídá PHP 7.4; použijte PHP podporované konkrétní verzí PrestaShop a ověřte instalaci.

<!-- user-guide:installation -->
## Instalace

Zálohujte a testujte mimo produkci. Stáhněte instalační ZIP a SHA256 z příloh vydání GitHub, ověřte součet a nahrajte přes správce modulů. Nepoužívejte automatický Source code ZIP.

<!-- user-guide:configuration -->
## Konfigurace

Vyberte trh a veřejný klíč Měření konverzí(nové): podporováno 36 alfanumerických znaků. API Gateway Basic/Base64 a Ověřeno zákazníky používají jiné údaje. Slaďte ITEM_ID, názvy a daně s nezávislým XML feedem.

<!-- user-guide:consent -->
## Integrace souhlasu

Zdroj souhlasu musí odpovídat ostatním modulům. Nativní JOObox nebo výslovný Cookiebot/vlastní adaptér vychází ze skutečné analytické volby. Neznámý/odmítnutý souhlas blokuje SDK; Google Advanced sám Heureku nepovoluje.

<!-- user-guide:usage -->
## Použití

Povolte analytiku, otevřete produkt s ?hgtid=test a ověřte regionální SDK a požadavek. HTTP 201 znamená přijetí tohoto požadavku; HTTP 401 vyžaduje kontrolu konverzního klíče/trhu, nikoli Gateway údajů. Ověřte administraci, částky a duplicity; pozdější refundace/platby se nesynchronizují.

<!-- user-guide:verification -->
## Testování a ověření

Ověřte neznámý, odmítnutý, udělený, obnovený a odvolaný souhlas, síťové požadavky, úložiště, částky a oddělení obchodů. Diagnostika nepotvrzuje přijetí poskytovatelem.

<!-- user-guide:troubleshooting -->
## Řešení problémů

Zkontrolujte obchod, zdroj souhlasu, nastavení, hooky, CSP, blokování reklam a cache. Nevynucujte souhlas; nesdílejte klíče ani zákaznické údaje.

<!-- user-guide:limitations -->
## Kompatibilita a omezení

Bez všeobecné právní či platformové certifikace. Otestujte téma, pokladnu, optimalizace, prohlížeče a multishop. Odeslaná data nelze odvolat; úklid SDK závisí na poskytovateli.

<!-- user-guide:faq -->
## Časté dotazy

Nefunguje měření? Nejdříve ověřte skutečný analytický souhlas. Modul nenastavuje účty Google/Heureka ani automaticky neblokuje cizí skripty.

<!-- user-guide:updates -->
## Aktualizace

Zálohujte, ověřený ZIP nejdříve vyzkoušejte a zopakujte akceptační testy. Kontrola vydání neinstaluje aktualizace automaticky.

<!-- user-guide:license -->
## Licence

Vlastní licence odvozená od MIT, nikoli standardní MIT. V každém obchodě ponechte viditelný klikací odkaz joobox.eu v zápatí; moduly sdílejí jeden odkaz.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Autor a podpora

Bezplatný modul nemá individuální technickou podporu. Instalace, konfigurace, produkční testy, aktualizace a řešení problémů jsou placené služby Joobox PrestaShop Cloud nebo služby výslovně dohodnuté s JOO INTERNET MEDIA LTD.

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
