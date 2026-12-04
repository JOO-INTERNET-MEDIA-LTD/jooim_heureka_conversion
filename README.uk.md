# Відстеження конверсій із сервісів порівняння цін

Надсилайте події про продукти та покупки на Heureka.sk і Heureka.cz за згодою відвідувачів.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_heureka_conversion` · `1.01.03`

Посібник спільний для регіональних варіантів; перевірки носієм мови не було. Додаткові відомості для розробників містить англійська технічна довідка.

<!-- user-guide:overview -->
## Огляд

Heureka.sk/Heureka.cz OCM v2 для товарів і конверсій замовлень; без створення XML.

<!-- user-guide:features -->
## Основні функції

Окремі магазини, ID товару/комбінації/артикула, історичні ціни/валюта, вибір податків і фільтр дійсних замовлень.

<!-- user-guide:requirements -->
## Вимоги

Потрібні адміністратор, справний магазин, JavaScript і хуки теми. Налаштовуйте кожен магазин окремо.

<!-- user-guide:platforms -->
## Підтримувані версії

Ціль: PrestaShop 8.x/9.x. Синтаксис сумісний із PHP 7.4; використовуйте PHP для конкретної версії PrestaShop і перевіряйте встановлення.

<!-- user-guide:installation -->
## Встановлення

Створіть резервну копію й тестуйте окремо. Завантажте інсталяційний ZIP та SHA256 із вкладень GitHub, перевірте суму й установіть через менеджер модулів. Не використовуйте автоматичний Source code ZIP.

<!-- user-guide:configuration -->
## Налаштування

Виберіть ринок і публічний ключ Conversion Tracking(New): підтримуються 36 буквено-цифрових знаків. API Gateway Basic/Base64 і Verified by Customers використовують інші дані. Узгодьте ITEM_ID, назви й податки з незалежним XML.

<!-- user-guide:consent -->
## Інтеграція згоди

Виберіть те саме джерело, що й інші модулі. Вбудований JOObox або явно налаштований Cookiebot/власний адаптер читає справжній вибір аналітики. Невідома/відхилена згода блокує SDK; Google Advanced сам не дозволяє Heureку.

<!-- user-guide:usage -->
## Використання

Надайте аналітичну згоду, відкрийте товар із ?hgtid=test, перевірте регіональний SDK/запит. HTTP 201 підтверджує цей запит; за HTTP 401 перевірте конверсійний ключ/ринок, не Gateway. Перевірте панель, суми й дублі; пізніші повернення/платежі не синхронізуються.

<!-- user-guide:verification -->
## Тестування та перевірка

Перевірте невідому, відхилену, надану, відновлену й відкликану згоду; мережу, сховище, суми та ізоляцію магазинів. Діагностика не доводить прийняття постачальником.

<!-- user-guide:troubleshooting -->
## Усунення несправностей

Перевірте магазин, джерело згоди, налаштування, хуки, CSP, блокувальники й кеш. Не примушуйте згоду й не публікуйте ключі/дані клієнтів.

<!-- user-guide:limitations -->
## Сумісність та обмеження

Немає загальної правової чи платформної сертифікації. Перевірте тему, оформлення, оптимізатори, браузери й мультимагазин. Надіслані дані неможливо відкликати; очищення SDK залежить від постачальника.

<!-- user-guide:faq -->
## Поширені запитання

Немає вимірювання? Спочатку перевірте справжню аналітичну згоду. Модуль не налаштовує облікові записи Google/Heureka й не блокує сторонні скрипти автоматично.

<!-- user-guide:updates -->
## Оновлення

Зробіть копію, протестуйте погоджений ZIP і повторіть приймання. Перевірка версій не встановлює оновлення автоматично.

<!-- user-guide:license -->
## Ліцензія

Власна ліцензія на основі MIT, не стандартна MIT. Збережіть видиме активне посилання joobox.eu внизу кожного магазину; модулі використовують одне посилання.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Автор і підтримка

Безкоштовний модуль GitHub не включає індивідуальну технічну підтримку. Встановлення, налаштування, виробничі тести, оновлення й усунення проблем є платними послугами Joobox PrestaShop Cloud або погоджуються з JOO INTERNET MEDIA LTD.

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
