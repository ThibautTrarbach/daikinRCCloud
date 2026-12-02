---
layout: default
title: Changelog Daikin Unified (Beta)
---

# Changelog Daikin Unified

Todas las modificaciones notables de este plugin se documentarán en esta página.

## [2.0.0] - 2026-12-02

&gt; El plugin pasa a llamarse **Daikin Unified**: un solo plugin para controlar sus dispositivos Daikin en la nube, en local (LAN) o ambos. El identificador técnico (`daikinRCCloud`) no cambia: equipos, comandos, ajustes y logs se conservan, no se requiere ninguna acción.

### Modificado — Plugin
- Nombre mostrado **Daikin Unified** (en lugar de **Daikin ONECTA**) en los menús de Jeedom, el panel móvil y el post de la comunidad pre-rellenado
- Descripción del plugin: nube Onecta y/o control local LAN

### Modificado — Documentación
- Documentación reorganizada en torno a los tres modos de conexión (nube, local, híbrido) en lugar de solo la nube Onecta
- La página **Autenticación** pasa a ser **Modos de conexión**: comparativa de los modos, puesta en marcha del modo Solo local y del modo híbrido
- **Límites y buenas prácticas**: comparativa cuota de la nube / polling local

## [1.2.0] - 2026-12-02

> Daemon **2.3.0** requerido para el descubrimiento automático y las nuevas funciones LAN (un daemon 2.2.0 sigue arrancando, sin estas funciones)

### Añadido — Plugin
- Opción **Descubrimiento automático** (`daikin_local_discovery`, desactivada por defecto) en la sección **Control local (LAN)**: el daemon busca los módulos por broadcast UDP. En modo **Solo local**, la lista de IP pasa a ser opcional: el daemon arranca sin IP si el descubrimiento está activado
- Nuevas funciones LAN del daemon 2.3.0, creadas por el autodescubrimiento de comandos (nada que configurar): modos Powerful / Econo / Streamer, limitación de potencia (off / auto / fijo 40–100 %), consumo de calefacción / refrigeración por día / semana / mes

### Modificado — Plugin
- Gateways compatibles con LAN alineados con el daemon 2.3.0: `BRP069A41` a `A44`, `BRP069B41` / `B42` / `B45`, nombres de familia Onecta `BRP069A4x` / `BRP069B4x` y `BRP084A42` (sufijo de revisión `-1` ignorado). El modo híbrido funciona con los nombres de familia enviados por Onecta, sin override de IP manual, y el campo **IP local (override)** se muestra para estos modelos
- Un equipo **Solo local** aparece con el modelo `BRP069B4x` (en lugar de `BRP069A42`). Sus infos `_isInWarningState` / `_isInCautionState` (siempre `off`) ya no se publican: el plugin no las elimina, puede eliminarlas a mano

### Modificado — Documentación
- Tabla de gateways compatibles con LAN, descubrimiento automático y sus límites de red, funciones disponibles en LAN

## [1.1.0] - 2026-11-29

> Versión mínima del daemon requerida: **2.2.0** (el plugin se niega a iniciar un daemon más antiguo; reinstale las dependencias)

### Añadido — Plugin
- Control local LAN (Online Controller): configuración del plugin + override de IP por equipo; el daemon prioriza el LAN si es accesible
- Modo de autenticación **Solo local (LAN)**: arranque sin Onecta
- Insignia de equipo **Cloud** / **Local** / **Ambos** (`_device.accessMode`)
- Ajuste **Intervalo de polling LAN** (`daikin_local_pollIntervalSeconds`, predeterminado 60 s) — refresco local independiente de la cuota cloud

### Modificado — Plugin
- Modo **Mobile App**: la página de configuración también muestra el bloque **Developer Portal (OAuth)** (Client ID / Client Secret, tutorial, puerto de autenticación), ya que este modo también se apoya en el OAuth del portal de desarrolladores. Documentación actualizada en consecuencia
- Página de configuración: sección **Control local (LAN)** dedicada, visible sin marcar **Configuración avanzada**. La casilla **Activar el control local** se oculta en modo **Solo local**; IP, timeout y polling LAN se muestran cuando el LAN está activo
- Logs: las versiones del plugin y del daemon ya no se escriben en nivel info en cada lectura (nivel debug)

### Modificado — Documentación
- Control local (LAN), modo **Solo local**, insignia de acceso, campos Min/Max/Unidad atenuados y refresco del widget documentados (instalación, configuración, autenticación, uso, cuotas, resolución de problemas) en todos los idiomas

### Seguridad — Plugin
- Los valores recibidos del daemon (MQTT) ya no se interpretan como expresiones Jeedom: se guardan tal cual (corrige una posible ejecución de código mediante un valor falsificado)
- Acceso HTTP a la carpeta `data/` prohibido (`.htaccess`) y `settings.yml` creado con `0600`: contiene la contraseña Onecta, el client secret y las credenciales MQTT
- Las credenciales MQTT ya no se escriben en los logs en modo debug
- Escape de los datos mostrados en la insignia de acceso y en el widget HVAC (dashboard, móvil, panel)
- Panel móvil: solo se muestran los equipos autorizados en lectura para el usuario
- Página de equipo: la información recibida del daemon (modelo, n.º de serie, SSID, informe de debug…) se muestra como texto plano y ya no se interpreta como HTML
- Notificación de autenticación: solo se muestran las URL de Daikin (`daikin.eu`, `daikineurope.com`) o del servidor de callback local

### Corregido — Plugin
- Widget del plugin: iconos propios para las direcciones (oscilación horizontal / vertical, parada, windNice, flujo de suelo); los valores sin icono propio (fixed, valores desconocidos) muestran su texto bajo el icono dentro de la burbuja en lugar de desbordar en blanco sobre blanco; etiqueta completa como tooltip; en la pestaña Dirección solo se resalta el botón activo de cada eje
- Widget del plugin (dashboard, móvil, panel): los botones +/− de consigna actualizan la pantalla al instante y se acumulan (p. ej. 4 clics = +2 °C); se envía un único comando 1 s después del último clic
- Widget del plugin: la visualización se actualiza tras un comando sin recargar la página (el comentario al inicio de las plantillas bloqueaba el redibujado por el core)
- Control local: las IP de los módulos introducidas en la configuración se perdían al guardar (campo duplicado guardado como array), lo que impedía el arranque en modo **Solo local**. Queda un único campo, los valores dañados se reparan al actualizar, y la página de salud del daemon indica claramente que se requiere una IP en modo local
- Widget HVAC del plugin: ahora se actualiza en cada cambio de valor, sin recargar la página, conservando la zona y la pestaña seleccionadas
- Instalación de dependencias en modo **Commit**: una referencia inválida instalaba silenciosamente la rama predeterminada; ahora se detecta el error y se intenta la descarga de respaldo
- Paso de consigna: 0,5 °C en todas partes (dashboard, móvil, panel); el dashboard pasaba por error al grado entero en el rango 18–32 °C
- Comandos existentes: límites mín/máx, unidad y listas de valores siguen ahora al daemon en cada arranque. En la página del equipo, los campos Min, Max y Unidad están atenuados: un valor personalizado anteriormente se sustituye por el del daemon (el nombre, la visibilidad y el historial siguen siendo suyos)
- Traducciones: estimación del polling, mensajes del panel de soporte y del informe de debug ahora traducidos
- Nivel de log **Error** transmitido al daemon con un valor inválido (`danger`): ahora se envía como `error`
- Traducciones de la página de configuración del plugin ignoradas (sección duplicada en los archivos de idioma)
- Guardar un equipo alteraba la información del daemon (`&`, `<`, `>` convertidos en entidades HTML, incluso en el informe de debug)
- Página de configuración del plugin: bucle de refresco permanente (varias decenas por segundo) mientras la página permanecía abierta
- Alerta de soporte parcial: ya no hay aviso PHP cuando el daemon no envía `supportStatus` (soporte considerado completo)

## [1.0.0] - 2026-10-24

> **Release candidate** hacia el canal estable — el plugin **1.0.0** está listo.

### Info
- La versión **1.0.0** del plugin está finalizada y es la release candidate hacia la versión estable

### Añadido — Plugin
- Widget HVAC opcional (dashboard / móvil / panel), inspirado en **DaikinOnlineCtrl** (AGPL, Masterfion & A.Barrau & Bison)
- Opción de equipo **Usar widget HVAC** (desactivada por defecto)
- Adaptación multi-zona / depósito ACS (selector de zona, pestañas ocultas si no disponibles)

### Modificado — Documentación
- Documentación en línea revisada y mejorada (instalación, configuración, autenticación, uso, cuotas, resolución de problemas)

## [0.10.4] - 2026-09-04

> Daemon incluido en la rama `release-beta`: **2.1.7** (mínimo requerido: 2.0.0)

### Modificado — Plugin
- Panel «Información API / diagnóstico» oculto cuando el soporte es completo; limpieza automática de la configuración de diagnóstico almacenada
- Alineación con el daemon: metadatos de soporte MQTT solo en caso de faltas

### Modificado — Daemon
- IP/MAC/SSID del gateway y versión de software de la unidad interior: publicación en `_device` (sin comandos MQTT dedicados)
- Diagnóstico de soporte MQTT publicado solo en caso de faltas

### Añadido — Daemon
- Inventario API / mismatches settable en el informe de debug
- BRP069C4x: `intelligentEyeMode`, `frontPanelSetting`, `installationPosition`

### Corregido — Daemon
- BRP069A78: `operationMode` y consigna ACS marcados settable como la API
- `climateControl/name`: lectura sola intencional (identidad del equipo)

---

## [0.10.3] - 2026-09-01

> Daemon incluido en la rama `release-beta`: **2.1.5** (mínimo requerido: 2.0.0)

### Corregido — Daemon
- BRP069B4x / BRP069A4x: cobertura estática completa (`gatewayDiagnosticsPack`, `auxiliaryUnitPack`) — [#42](https://github.com/ThibautTrarbach/daikinRCCloud/issues/42)
- BRP069A78: diagnósticos gateway, offset agua de salida, depósito ACS, unidades hydro/outdoor/UI — [#41](https://github.com/ThibautTrarbach/daikinRCCloud/issues/41)
- Informe de debug: enmascaramiento del número de serie (`serialNumber`)

---

## [0.10.2] - 2026-09-01

> Daemon incluido en la rama `release-beta`: **2.1.3** (mínimo requerido: 2.0.0)

### Añadido — Plugin
- Panel de diagnóstico de soporte ampliado: mensaje de soporte, puntos de gestión, unidades detectadas, datapoints no mapeados, informe de debug con botón copiar
- Enlace GitHub para reportar dispositivos no soportados (`githubIssueUrl`)
- Sincronización de metadatos de soporte daemon → configuración del equipo
- Limpieza automática de comandos de soporte obsoletos (logical IDs `_supportStatus`, `_configCoverage`, etc.)

### Añadido — Daemon
- `gatewayDiagnosticsPack` y `auxiliaryUnitPack`: sensores de red/diagnóstico del gateway y unidades indoor/outdoor (BRP069C4x)
- Mapeo read-only `isPowerfulModeActive` (API firmware 2.6.x)
- Módulo de metadatos de soporte: informe de debug, URL de issue GitHub, comandos de soporte sincronizados

### Corregido — Daemon
- Auditoría de cobertura API: normalización de rutas datapoint, conteo de metadatos `_device`
- Preset mode Home Assistant: fallback a `_isPowerfulModeActive` si `_powerfulMode` está ausente

### Modificado — Daemon
- Enriquecimiento `_device`: `ipAddress`, `macAddress`, alias `ssid`
- Informe de debug: mensaje de soporte, indicador de truncamiento de datapoints no mapeados

---

## [0.10.1] - 2026-09-01

> Daemon incluido en la rama `release-beta`: **2.1.2** (mínimo requerido: 2.0.0)

### Añadido — Plugin
- Alertas de estado de soporte: notificación en caso de soporte parcial o configuración incompleta de un dispositivo Daikin (banner UI + información de diagnóstico)
- Limpieza de equipos fantasma: eliminación automática de IDs lógicos creados desde topics MQTT internos (puente del sistema)
- Notificaciones de autenticación: solicitud de validación OAuth con mensaje al usuario y gestión de la expiración del tiempo de espera

### Añadido — Daemon
- Timeout de autorización OAuth configurable (`authorizationTimeoutSeconds`, 60–3600 s)
- Limpieza al inicio de topics MQTT retenidos obsoletos
- WebSocket: soporte de características anidadas y referencias en actualizaciones push

### Modificado
- Aclaración de la documentación: distinción entre el puente Daikin2MQTT y los dispositivos Daikin reales
- Apagado controlado del daemon reforzado (omitir operaciones durante el apagado)
- Gestión de rate-limit mejorada: fusión de actualizaciones parciales, conservación de valores anteriores

---

## [0.10.0] - 2026-08-30

> Daemon incluido en la rama `release-beta`: **2.1.0** (mínimo requerido: 2.0.0)

### Cambio importante
- El daemon V1 (< 2.0.0) ya no es compatible — migración obligatoria al daemon V2
- **Reinstalación de dependencias requerida** tras actualizar el plugin
- Rama predeterminada de dependencias: `release-beta`
- Migración automática de ramas V1 (`release-stable`, `dev`, `release-dev`, etc.) hacia `release-beta`
- Requisitos: Jeedom 4.4+, plugin **mqtt2** instalado y en ejecución

### Añadido — Plugin
- Renovación completa de la página de configuración (secciones plegables, modo «Configuración avanzada» memorizado)
- Visualización de versiones del plugin y del daemon (útil para el soporte comunitario)
- Modo **Mobile App**: conexión con email/contraseña Onecta, cuota ~3000 req/día
- Modo **Developer Portal**: OAuth Client ID/Secret, cuota ~200 req/día
- Estimación automática de la cuota API y de las peticiones/día según el modo de autenticación
- Nuevos ajustes avanzados: estrategia refresh post-acción, fusión con polling, coalescencia de comandos, refresh estadísticas energía, WebSocket, DynamicGateway, sensores solo lectura, publicación si delta, transporte HTTP curl, prefijo MQTT
- Contraseña Onecta almacenada cifrada
- Comprobaciones mqtt2 con mensajes de error explícitos si está ausente o no iniciado
- Primera versión de la documentación en línea: instalación, configuración, autenticación, uso, cuotas API, resolución de problemas. Contenido generado rápidamente por una IA antes de su publicación — **aún no revisado ni validado**

### Añadido — Daemon (vía el plugin)
- Conexión simplificada con la misma cuenta que la aplicación Onecta (modo Mobile App)
- Actualizaciones en tiempo real vía WebSocket (reactividad sin consumir la cuota API)
- Soporte automático de modelos Daikin no listados (DynamicGateway)
- Contadores de energía kWh actualizados diariamente a hora configurable
- Respuesta inmediata en Jeedom tras un comando (publicación optimista MQTT)
- Ahorro de cuota: fusión refresh/polling, polling adaptativo según presupuesto API, skip si WebSocket confirma el cambio
- Contorno de bloqueos de red/WAF Daikin (transporte HTTP curl)
- Estado del presupuesto API visible en el puente del sistema MQTT

### Modificado
- Interfaz de autenticación: conmutación dinámica Mobile App / Developer Portal con cuotas mostradas
- Valores predeterminados de polling: 15 min (día) / 30 min (noche); retardo refresh post-acción: 60 s (en lugar de 120 s)
- Instalación del daemon más fiable: ejecución vía `main.js` compilado, comprobaciones en la instalación
- Mensajes de error explícitos (mqtt2 ausente, daemon demasiado antiguo, `main.js` no encontrado)
- ~90 nuevas traducciones de interfaz (FR, EN, ES, DE, IT)
- Ramificación versionada conservada con stubs V3 comentados para futuras evoluciones

### Eliminado
- Soporte del daemon V1 (< 2.0.0) y autenticación OAuth vía MQTT
- Código V1 del plugin (configuración, mensajes MQTT legacy)
- Ramas de dependencias obsoletas: `release-stable`, `dev`, `release-dev`

---

## [0.9.3] - 2025-12-10

### Mejora
- Mejora de la actualización del plugin
- Mejoras de los logs del plugin con traducciones
- Corrección de valores que podían estar vacíos en la página de configuración
- Mejor gestión de errores en la página de configuración y en las tareas ejecutadas durante la instalación o actualización del plugin


---
## [0.9.2] - 2025-12-09

### Corrección
- Corrección de un bug de actualización de la configuración

### Breaking change
- El plugin requiere ahora Jeedom 4.4 como mínimo

---

## [0.9.1] - 2025-12-05

### Información
- El Daemon 2.0.x aún no está disponible correctamente. En los próximos días, se propondrá probarlo en modo alpha para evitar impactar sus instalaciones en producción durante el periodo de calefacción

### Añadido
- Configuración de dependencias: posibilidad de elegir la rama o el commit a instalar
- Soporte de parámetros de polling (día/noche) para el daemon 2.0.0+
- Soporte de modos de actualización tras acción para el daemon 2.0.0+
- Compatibilidad con versiones V1 y V2 del daemon
- Internacionalización completa (FR, EN, ES, DE, IT)
- Enlace hacia la futura documentación y changelog

### Modificado
- Mejora de la gestión de mensajes MQTT
- Optimización de la creación de equipos

### Corregido
- Diversas correcciones de bugs

---

## [0.9.0] - En el año 2022 (Sin recuerdo de la fecha)

### Añadido
- Versión inicial del plugin
