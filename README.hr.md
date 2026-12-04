# Praćenje konverzija iz usporedbe cijena

Pošaljite proizvode i događaje kupnje na Heureka.sk i Heureka.cz na temelju pristanka posjetitelja.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_heureka_conversion` · `1.01.03`

Korisnički vodič zajednički regionalnim inačicama; bez provjere izvornog govornika. Dodatni razvojni detalji nalaze se u engleskoj tehničkoj dokumentaciji.

<!-- user-guide:overview -->
## Pregled

Heureka.sk/Heureka.cz OCM v2 za proizvode i konverzije narudžbi; ne stvara XML.

<!-- user-guide:features -->
## Glavne značajke

Odvojene trgovine, ID proizvoda/kombinacije/reference, povijesne cijene/valuta, porezni izbor i filtar valjanih narudžbi.

<!-- user-guide:requirements -->
## Zahtjevi

Potrebni su administrator, ispravna trgovina, JavaScript i hookovi teme. Svaku trgovinu postavite zasebno.

<!-- user-guide:platforms -->
## Podržane verzije

Cilj: PrestaShop 8.x/9.x. Sintaksa kompatibilna s PHP 7.4; koristite PHP koji zahtijeva vaš PrestaShop i provjerite instalaciju.

<!-- user-guide:installation -->
## Instalacija

Izradite sigurnosnu kopiju i testirajte izvan produkcije. Preuzmite instalacijski ZIP i SHA256 iz priloga GitHub izdanja, provjerite sažetak i učitajte kroz upravitelj modula. Ne koristite automatski Source code ZIP.

<!-- user-guide:configuration -->
## Postavke

Odaberite tržište i javni ključ Conversion Tracking(New): podržano 36 alfanumeričkih znakova. API Gateway Basic/Base64 i Verified by Customers koriste druge podatke. Uskladite ITEM_ID, nazive i poreze s neovisnim XML feedom.

<!-- user-guide:consent -->
## Integracija privole

Odaberite isti izvor kao ostali moduli. Izvorni JOObox ili izričit Cookiebot/vlastiti adapter koristi stvarne analitičke odluke. Nepoznato/odbijeno blokira SDK; Google Advanced sam ne dopušta Heureku.

<!-- user-guide:usage -->
## Upotreba

Dopustite analitiku, otvorite proizvod s ?hgtid=test i provjerite regionalni SDK/zahtjev. HTTP 201 potvrđuje taj zahtjev; kod HTTP 401 provjerite konverzijski ključ/tržište, ne Gateway podatke. Provjerite portal, iznose i duplikate; kasniji povrati/plaćanja ne sinkroniziraju se.

<!-- user-guide:verification -->
## Testiranje i provjera

Testirajte nepoznatu, odbijenu, danu, obnovljenu i povučenu privolu; mrežu, pohranu, iznose i odvajanje trgovina. Dijagnostika ne dokazuje prihvat pružatelja.

<!-- user-guide:troubleshooting -->
## Rješavanje problema

Provjerite trgovinu, izvor privole, postavke, hookove, CSP, blokatore i predmemoriju. Ne prisiljavajte privolu i ne dijelite ključeve/podatke kupaca.

<!-- user-guide:limitations -->
## Kompatibilnost i ograničenja

Nema opće pravne ni platformske certifikacije. Testirajte temu, naplatu, optimizacije, preglednike i više trgovina. Poslane podatke nije moguće povući; čišćenje SDK-a ovisi o pružatelju.

<!-- user-guide:faq -->
## Česta pitanja

Nema mjerenja? Najprije provjerite stvarnu analitičku privolu. Modul ne postavlja račune Google/Heureka niti automatski blokira tuđe skripte.

<!-- user-guide:updates -->
## Ažuriranja

Izradite kopiju, testirajte odobreni ZIP i ponovite prihvat. Provjera verzija ne instalira ažuriranja automatski.

<!-- user-guide:license -->
## Licenca

Vlastita licenca izvedena iz MIT-a, ne standardni MIT. Zadržite vidljivu poveznicu joobox.eu u podnožju svake trgovine; moduli dijele jednu poveznicu.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Autor i podrška

Besplatni GitHub modul nema pojedinačnu tehničku podršku. Instalacija, postavke, produkcijski testovi, ažuriranja i rješavanje problema plaćene su usluge Joobox PrestaShop Cloud ili dogovorene s JOO INTERNET MEDIA LTD.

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
