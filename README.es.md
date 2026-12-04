# Seguimiento de conversiones de comparadores de precios

Envíe eventos de productos y compras a Heureka.sk y Heureka.cz según el consentimiento del visitante.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md) · [Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md) · [Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md) · [Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`en-us` → [English](README.md) · `en-ca` → [English](README.md) · `en-ie` → [English](README.md) · `fr-fr` → [Français](README.fr.md) · `fr-be` → [Français](README.fr.md) · `fr-ca` → [Français](README.fr.md) · `fr-lu` → [Français](README.fr.md) · `de-de` → [Deutsch](README.de.md) · `de-be` → [Deutsch](README.de.md) · `de-lu` → [Deutsch](README.de.md) · `nl-nl` → [Nederlands](README.nl.md) · `nl-be` → [Nederlands](README.nl.md) · `lb-lu` → [Lëtzebuergesch](README.lb.md) · `nb-no` → [Norsk bokmål](README.nb.md) · `no` → [Norsk bokmål](README.nb.md) · `nn` → [Norsk bokmål](README.nb.md) · `nn-no` → [Norsk bokmål](README.nb.md) · `is-is` → [Íslenska](README.is.md)

`jooim_heureka_conversion` · `1.01.03`

Guía de usuario compartida por variantes regionales; sin revisión de hablante nativo. La referencia técnica inglesa contiene detalles adicionales para desarrolladores.

<!-- user-guide:overview -->
## Descripción

Medición Heureka.sk/Heureka.cz OCM v2 de productos y conversiones de pedidos; no genera XML.

<!-- user-guide:features -->
## Funciones principales

Tiendas aisladas, ID producto/combinación/referencia, precios/divisa históricos, modo fiscal y filtro de pedidos válidos.

<!-- user-guide:requirements -->
## Requisitos

Requiere administrador, tienda funcional, JavaScript y hooks del tema. Configure cada tienda por separado.

<!-- user-guide:platforms -->
## Versiones compatibles

Objetivo: PrestaShop 8.x/9.x. Sintaxis compatible con PHP 7.4; utilice el PHP exigido por su versión de PrestaShop y pruebe la instalación.

<!-- user-guide:installation -->
## Instalación

Haga copia y pruebe en preproducción. Descargue ZIP de instalación y SHA256 de los adjuntos de GitHub, compruebe la suma e importe con el gestor de módulos. No instale el Source code ZIP automático.

<!-- user-guide:configuration -->
## Configuración

Seleccione mercado y clave pública Conversion Tracking(New): formato admitido 36 caracteres alfanuméricos. API Gateway Basic/Base64 y Verified by Customers son credenciales distintas. Alinee ITEM_ID, nombres e impuestos con su XML independiente.

<!-- user-guide:consent -->
## Integración del consentimiento

Seleccione la misma fuente que otros módulos. JOObox nativo o Cookiebot/adaptador propio explícito utiliza decisiones analíticas reales. Desconocido/rechazado bloquea SDK; Google Advanced solo no autoriza Heureka.

<!-- user-guide:usage -->
## Uso

Conceda analítica, abra producto con ?hgtid=test e inspeccione SDK regional/solicitud. HTTP 201 confirma esa solicitud; HTTP 401 requiere revisar clave de conversión/mercado, no Gateway. Revise panel, importes y duplicados; devoluciones/pagos posteriores no sincronizados.

<!-- user-guide:verification -->
## Pruebas y verificación

Pruebe consentimiento desconocido, rechazado, concedido, restaurado y retirado; red, almacenamiento, importes y separación de tiendas. El diagnóstico no demuestra recepción del proveedor.

<!-- user-guide:troubleshooting -->
## Solución de problemas

Revise tienda, fuente de consentimiento, ajustes, hooks, CSP, bloqueadores y caché. No fuerce consentimiento ni divulgue claves/datos de clientes.

<!-- user-guide:limitations -->
## Compatibilidad y límites

Sin certificación jurídica o universal de plataforma. Pruebe tema, pago, optimizadores, navegadores y multitienda. Los datos enviados no se pueden recuperar; la limpieza del SDK depende del proveedor.

<!-- user-guide:faq -->
## Preguntas frecuentes

¿Sin medición? Compruebe primero el consentimiento analítico real. El módulo no configura cuentas Google/Heureka ni bloquea automáticamente scripts ajenos.

<!-- user-guide:updates -->
## Actualizaciones

Haga copia, pruebe el ZIP aprobado y repita la aceptación. La comprobación de versiones no instala actualizaciones automáticamente.

<!-- user-guide:license -->
## Licencia

Licencia propia derivada de MIT, no MIT estándar. Mantenga el enlace joobox.eu visible y pulsable en el pie de cada tienda; los módulos comparten un enlace.

[Joobox Module License 1.0](LICENSE) · [joobox.eu](https://joobox.eu/)

<!-- user-guide:support -->
## Autor y asistencia

Este módulo GitHub gratuito no incluye asistencia técnica individual. Instalación, configuración, pruebas productivas, actualizaciones y resolución de problemas son servicios de pago Joobox PrestaShop Cloud o acordados con JOO INTERNET MEDIA LTD.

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
