# Sledenje konverzijam s primerjalnikov cen

Pošljite izdelke in nakupne dogodke na Heureka.sk in Heureka.cz na podlagi soglasja obiskovalcev.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_heureka_conversion` · `1.01.03`

Uporabniški priročnik za regionalne različice; brez pregleda maternega govorca. Dodatne razvojne podrobnosti so v angleški tehnični dokumentaciji.

<!-- user-guide:overview -->
## Pregled

Heureka.sk/Heureka.cz OCM v2 za izdelke in konverzije naročil; ne ustvarja XML.

<!-- user-guide:features -->
## Glavne funkcije

Ločene trgovine, ID izdelka/kombinacije/reference, zgodovinske cene/valuta, davčna izbira in filter veljavnih naročil.

<!-- user-guide:requirements -->
## Zahteve

Potrebni so skrbnik, delujoča trgovina, JavaScript in kljuke teme. Vsako trgovino nastavite posebej.

<!-- user-guide:platforms -->
## Podprte različice

Cilj: PrestaShop 8.x/9.x. Sintaksa združljiva s PHP 7.4; uporabite PHP, ki ga zahteva vaš PrestaShop, in preverite namestitev.

<!-- user-guide:installation -->
## Namestitev

Varnostno kopirajte in testirajte izven produkcije. Prenesite namestitveni ZIP in SHA256 iz prilog GitHub izdaje, preverite vsoto in naložite z upraviteljem modulov. Ne uporabljajte samodejnega Source code ZIP.

<!-- user-guide:configuration -->
## Nastavitve

Izberite trg in javni ključ Conversion Tracking(New): podprtih 36 alfanumeričnih znakov. API Gateway Basic/Base64 in Verified by Customers uporabljajo druge podatke. Uskladite ITEM_ID, imena in davek z neodvisnim XML virom.

<!-- user-guide:consent -->
## Integracija soglasja

Izberite enak vir kot drugi moduli. Izvorni JOObox ali izrecni Cookiebot/lastni adapter upošteva dejanske analitične izbire. Neznano/zavrnjeno blokira SDK; Google Advanced sam ne dovoli Heureke.

<!-- user-guide:usage -->
## Uporaba

Dovolite analitiko, odprite izdelek z ?hgtid=test in preverite regionalni SDK/zahtevo. HTTP 201 potrjuje to zahtevo; pri HTTP 401 preverite konverzijski ključ/trg, ne Gateway podatkov. Preverite portal, zneske in dvojnike; poznejša vračila/plačila se ne sinhronizirajo.

<!-- user-guide:verification -->
## Testiranje in preverjanje

Preverite neznano, zavrnjeno, dano, obnovljeno in umaknjeno soglasje; omrežje, shrambo, zneske in ločevanje trgovin. Diagnostika ne dokazuje prejema pri ponudniku.

<!-- user-guide:troubleshooting -->
## Odpravljanje težav

Preverite trgovino, vir soglasja, nastavitve, kljuke, CSP, blokatorje in predpomnilnik. Ne vsiljujte soglasja ali delite ključev/podatkov strank.

<!-- user-guide:limitations -->
## Združljivost in omejitve

Brez splošnega pravnega ali platformnega certifikata. Preizkusite temo, blagajno, optimizacijo, brskalnike in več trgovin. Poslanih podatkov ni mogoče priklicati; čiščenje SDK je odvisno od ponudnika.

<!-- user-guide:faq -->
## Pogosta vprašanja

Ni meritev? Najprej preverite dejansko analitično soglasje. Modul ne nastavlja računov Google/Heureka in ne blokira tujih skript samodejno.

<!-- user-guide:updates -->
## Posodobitve

Varnostno kopirajte, testirajte odobren ZIP in ponovite prevzem. Preverjanje različic ne namešča posodobitev samodejno.

<!-- user-guide:license -->
## Licenca

Lastna licenca na osnovi MIT, ne standardni MIT. V nogi vsake trgovine ohranite vidno povezavo joobox.eu; moduli delijo eno povezavo.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Avtor in podpora

Brezplačni GitHub modul nima individualne tehnične podpore. Namestitev, nastavitve, produkcijski preizkusi, posodobitve in odpravljanje težav so plačljive storitve Joobox PrestaShop Cloud ali dogovorjene z JOO INTERNET MEDIA LTD.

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
