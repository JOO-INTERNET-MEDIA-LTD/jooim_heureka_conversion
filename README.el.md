# Παρακολούθηση μετατροπών από σύγκριση τιμών

Στείλτε εκδηλώσεις προϊόντων και αγορές στο Heureka.sk και το Heureka.cz με βάση τη συγκατάθεση του επισκέπτη.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_heureka_conversion` · `1.01.03`

Κοινός οδηγός για περιφερειακές παραλλαγές· χωρίς έλεγχο από φυσικό ομιλητή. Πρόσθετες λεπτομέρειες προγραμματισμού στην αγγλική τεχνική αναφορά.

<!-- user-guide:overview -->
## Επισκόπηση

Heureka.sk/Heureka.cz OCM v2 για προϊόντα και μετατροπές παραγγελιών· δεν δημιουργεί XML.

<!-- user-guide:features -->
## Κύριες λειτουργίες

Απομονωμένα καταστήματα, ID προϊόντος/παραλλαγής/αναφοράς, ιστορικές τιμές/νόμισμα, φορολογική επιλογή και φίλτρο έγκυρων παραγγελιών.

<!-- user-guide:requirements -->
## Απαιτήσεις

Απαιτούνται διαχειριστής, λειτουργικό κατάστημα, JavaScript και hooks θέματος. Ρυθμίστε κάθε κατάστημα χωριστά.

<!-- user-guide:platforms -->
## Υποστηριζόμενες εκδόσεις

Στόχος: PrestaShop 8.x/9.x. Σύνταξη συμβατή με PHP 7.4· χρησιμοποιήστε την PHP που απαιτεί το συγκεκριμένο PrestaShop και δοκιμάστε την εγκατάσταση.

<!-- user-guide:installation -->
## Εγκατάσταση

Δημιουργήστε αντίγραφο και δοκιμάστε εκτός παραγωγής. Κατεβάστε ZIP εγκατάστασης και SHA256 από συνημμένα GitHub, ελέγξτε το άθροισμα και ανεβάστε μέσω διαχείρισης πρόσθετων. Όχι το αυτόματο Source code ZIP.

<!-- user-guide:configuration -->
## Ρυθμίσεις

Επιλέξτε αγορά και δημόσιο κλειδί Conversion Tracking(New): υποστηρίζει 36 αλφαριθμητικούς χαρακτήρες. API Gateway Basic/Base64 και Verified by Customers είναι διαφορετικά στοιχεία. Αντιστοιχίστε ITEM_ID, ονόματα και φόρους με ανεξάρτητο XML feed.

<!-- user-guide:consent -->
## Ενσωμάτωση συγκατάθεσης

Επιλέξτε ίδια πηγή με άλλα πρόσθετα. Εγγενές JOObox ή ρητό Cookiebot/προσαρμοσμένος προσαρμογέας διαβάζει πραγματικές αναλυτικές επιλογές. Άγνωστο/απορριφθέν αποκλείει SDK· μόνο Google Advanced δεν επιτρέπει Heureka.

<!-- user-guide:usage -->
## Χρήση

Δώστε αναλυτική συγκατάθεση, ανοίξτε προϊόν με ?hgtid=test και ελέγξτε περιφερειακό SDK/αίτημα. HTTP 201 επιβεβαιώνει αυτό το αίτημα· σε HTTP 401 ελέγξτε κλειδί μετατροπών/αγορά, όχι Gateway. Ελέγξτε πίνακα, ποσά και διπλά· μεταγενέστερες επιστροφές/πληρωμές δεν συγχρονίζονται.

<!-- user-guide:verification -->
## Δοκιμές και επαλήθευση

Δοκιμάστε άγνωστη, απορριφθείσα, δοθείσα, επαναφερθείσα και ανακληθείσα συγκατάθεση· δίκτυο, αποθήκευση, ποσά και απομόνωση καταστημάτων. Τα διαγνωστικά δεν αποδεικνύουν παραλαβή παρόχου.

<!-- user-guide:troubleshooting -->
## Αντιμετώπιση προβλημάτων

Ελέγξτε κατάστημα, πηγή συγκατάθεσης, ρυθμίσεις, hooks, CSP, αποκλεισμούς και κρυφή μνήμη. Μην επιβάλλετε συγκατάθεση ή κοινοποιείτε κλειδιά/στοιχεία πελατών.

<!-- user-guide:limitations -->
## Συμβατότητα και περιορισμοί

Χωρίς γενική νομική ή πλατφορμική πιστοποίηση. Δοκιμάστε θέμα, ολοκλήρωση αγοράς, βελτιστοποίηση, προγράμματα περιήγησης και πολλαπλά καταστήματα. Απεσταλμένα δεδομένα δεν ανακαλούνται· καθαρισμός SDK ανά πάροχο.

<!-- user-guide:faq -->
## Συχνές ερωτήσεις

Δεν μετρά; Ελέγξτε πρώτα την πραγματική αναλυτική συγκατάθεση. Το πρόσθετο δεν ρυθμίζει λογαριασμούς Google/Heureka ούτε αποκλείει αυτόματα ξένα σενάρια.

<!-- user-guide:updates -->
## Ενημερώσεις

Δημιουργήστε αντίγραφο, δοκιμάστε εγκεκριμένο ZIP και επαναλάβετε αποδοχή. Ο έλεγχος εκδόσεων δεν εγκαθιστά αυτόματα ενημερώσεις.

<!-- user-guide:license -->
## Άδεια

Ειδική άδεια βασισμένη σε MIT, όχι τυπική MIT. Κρατήστε ορατό ενεργό σύνδεσμο joobox.eu στο υποσέλιδο κάθε καταστήματος· τα πρόσθετα μοιράζονται έναν σύνδεσμο.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Συντάκτης και υποστήριξη

Το δωρεάν πρόσθετο GitHub δεν παρέχει ατομική τεχνική υποστήριξη. Εγκατάσταση, ρυθμίσεις, δοκιμές παραγωγής, ενημερώσεις και αντιμετώπιση προβλημάτων είναι πληρωμένες υπηρεσίες Joobox PrestaShop Cloud ή συμφωνούνται με JOO INTERNET MEDIA LTD.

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
