# Monitoraggio delle conversioni da comparatori di prezzi

Invia prodotti ed eventi di acquisto a Heureka.sk e Heureka.cz in base al consenso del visitatore.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_heureka_conversion` · `1.01.03`

Guida condivisa dalle varianti regionali; nessuna revisione madrelingua. Ulteriori dettagli per sviluppatori sono nella documentazione tecnica inglese.

<!-- user-guide:overview -->
## Panoramica

Misurazione prodotti e conversioni ordini Heureka.sk/Heureka.cz OCM v2; nessuna generazione XML.

<!-- user-guide:features -->
## Funzioni principali

Negozi isolati, ID prodotto/combinazione/riferimento, prezzi/valuta storici, scelta fiscale e filtro ordini validi.

<!-- user-guide:requirements -->
## Requisiti

Servono amministratore, negozio funzionante, JavaScript e hook del tema. Configurare ogni negozio separatamente.

<!-- user-guide:platforms -->
## Versioni supportate

Obiettivo: PrestaShop 8.x/9.x. Sintassi compatibile PHP 7.4; utilizzare il PHP richiesto dalla specifica versione di PrestaShop e verificare l’installazione.

<!-- user-guide:installation -->
## Installazione

Eseguire backup e test in staging. Scaricare ZIP installabile e SHA256 dagli allegati GitHub, verificare l’hash e importare dal gestore moduli. Non installare Source code ZIP automatico.

<!-- user-guide:configuration -->
## Configurazione

Selezionare mercato e chiave pubblica Conversion Tracking(New): supportati 36 caratteri alfanumerici. API Gateway Basic/Base64 e Verified by Customers usano credenziali diverse. Allineare ITEM_ID, nomi e imposte al feed XML indipendente.

<!-- user-guide:consent -->
## Integrazione del consenso

Scegliere la stessa fonte degli altri moduli. JOObox nativo o Cookiebot/adattatore esplicito usa le scelte analitiche reali. Sconosciuto/negato blocca SDK; Google Advanced da solo non autorizza Heureka.

<!-- user-guide:usage -->
## Utilizzo

Consentire analisi, aprire prodotto con ?hgtid=test e controllare SDK regionale/richiesta. HTTP 201 conferma tale richiesta; per HTTP 401 verificare chiave conversioni/mercato, non Gateway. Controllare pannello, importi e duplicati; rimborsi/pagamenti successivi non sincronizzati.

<!-- user-guide:verification -->
## Test e verifica

Provare consenso sconosciuto, negato, concesso, ripristinato e revocato; controllare rete, memoria, importi e isolamento dei negozi. La diagnostica non prova la ricezione del fornitore.

<!-- user-guide:troubleshooting -->
## Risoluzione dei problemi

Controllare negozio, fonte del consenso, impostazioni, hook, CSP, blocchi pubblicitari e cache. Non forzare il consenso né condividere chiavi/dati clienti.

<!-- user-guide:limitations -->
## Compatibilità e limiti

Nessuna certificazione legale o universale della piattaforma. Verificare tema, checkout, ottimizzazioni, browser e multinegozio. Dati trasmessi non richiamabili; pulizia SDK specifica del fornitore.

<!-- user-guide:faq -->
## Domande frequenti

Nessuna misurazione? Verificare prima il consenso analitico reale. Il modulo non configura account Google/Heureka e non blocca automaticamente script estranei.

<!-- user-guide:updates -->
## Aggiornamenti

Eseguire backup, provare lo ZIP approvato e ripetere l’accettazione. Il controllo versioni non installa aggiornamenti automaticamente.

<!-- user-guide:license -->
## Licenza

Licenza personalizzata derivata da MIT, non MIT standard. Conservare il collegamento joobox.eu visibile e cliccabile nel piè di ogni negozio; i moduli condividono un collegamento.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Autore e assistenza

Questo modulo GitHub gratuito non offre supporto tecnico individuale. Installazione, configurazione, test produttivi, aggiornamenti e risoluzione problemi sono servizi a pagamento Joobox PrestaShop Cloud o concordati con JOO INTERNET MEDIA LTD.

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
