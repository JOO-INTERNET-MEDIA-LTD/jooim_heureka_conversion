# Śledzenie konwersji z porównywarek cen

Wysyłaj zdarzenia dotyczące produktów i zakupów do Heureka.sk i Heureka.cz na podstawie zgody odwiedzającego.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_heureka_conversion` · `1.01.03`

Instrukcja użytkownika. Warianty regionalne współdzielą tłumaczenie; nie przeprowadzono weryfikacji przez rodzimego użytkownika języka. Dodatkowe szczegóły techniczne są po angielsku.

<!-- user-guide:overview -->
## Przegląd

Śledzenie produktów i konwersji zamówień Heureka.sk/Heureka.cz OCM v2; bez generowania XML.

<!-- user-guide:features -->
## Główne funkcje

Oddzielne sklepy, ID produktu/wariantu/referencji, historyczne ceny/waluta, wybór podatków i filtr poprawnych zamówień.

<!-- user-guide:requirements -->
## Wymagania

Wymagane: administrator, działający sklep, JavaScript i hooki motywu. Każdy sklep konfiguruj osobno.

<!-- user-guide:platforms -->
## Obsługiwane wersje

Cel: PrestaShop 8.x/9.x. Składnia zgodna z PHP 7.4; użyj PHP wymaganego przez konkretną wersję PrestaShop i przetestuj instalację.

<!-- user-guide:installation -->
## Instalacja

Wykonaj kopię i testuj poza produkcją. Pobierz instalacyjny ZIP i SHA256 z załączników wydania GitHub, sprawdź sumę i wgraj przez menedżera modułów. Nie instaluj automatycznego Source code ZIP.

<!-- user-guide:configuration -->
## Konfiguracja

Wybierz rynek i publiczny klucz Conversion Tracking(New): obsługiwane 36 znaków alfanumerycznych. API Gateway Basic/Base64 i Verified by Customers to inne dane. Dopasuj ITEM_ID, nazwy i podatki do niezależnego pliku XML.

<!-- user-guide:consent -->
## Integracja zgody

Źródło zgody zgodne z innymi modułami. Natywny JOObox albo jawny Cookiebot/własny adapter odczytuje rzeczywisty wybór analityczny. Nieznana/odrzucona zgoda blokuje SDK; sam Google Advanced nie zezwala Heurece.

<!-- user-guide:usage -->
## Użytkowanie

Zezwól na analitykę, otwórz produkt z ?hgtid=test, sprawdź regionalny SDK i żądanie. HTTP 201 potwierdza to żądanie; HTTP 401 wymaga kontroli klucza konwersji/rynku, nie danych Gateway. Sprawdź panel, kwoty i duplikaty; późniejsze zwroty/płatności nie są synchronizowane.

<!-- user-guide:verification -->
## Testy i weryfikacja

Sprawdź zgodę nieznaną, odmowę, akceptację, przywrócenie i wycofanie; sieć, pamięć, kwoty i rozdzielenie sklepów. Diagnostyka nie dowodzi przyjęcia przez dostawcę.

<!-- user-guide:troubleshooting -->
## Rozwiązywanie problemów

Sprawdź sklep, źródło zgody, ustawienia, hooki, CSP, blokery i cache. Nie wymuszaj zgody ani nie ujawniaj kluczy lub danych klientów.

<!-- user-guide:limitations -->
## Zgodność i ograniczenia

Brak ogólnej certyfikacji prawnej lub platformowej. Sprawdź motyw, kasę, optymalizacje, przeglądarki i multisklep. Wysłanych danych nie można cofnąć; usuwanie danych SDK zależy od dostawcy.

<!-- user-guide:faq -->
## Częste pytania

Brak pomiaru? Najpierw sprawdź rzeczywistą zgodę analityczną. Moduł nie konfiguruje kont Google/Heureka ani automatycznie nie blokuje obcych skryptów.

<!-- user-guide:updates -->
## Aktualizacje

Wykonaj kopię, przetestuj zatwierdzony ZIP i powtórz odbiór. Kontrola wersji nie instaluje aktualizacji automatycznie.

<!-- user-guide:license -->
## Licencja

Licencja własna oparta na MIT, nie standardowa MIT. Zachowaj widoczny klikalny odnośnik joobox.eu w stopce każdego sklepu; moduły współdzielą jeden odnośnik.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Autor i wsparcie

Bezpłatny moduł GitHub nie obejmuje indywidualnej pomocy technicznej. Instalacja, konfiguracja, testy produkcyjne, aktualizacje i naprawy to płatne usługi Joobox PrestaShop Cloud lub uzgodnione z JOO INTERNET MEDIA LTD.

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
