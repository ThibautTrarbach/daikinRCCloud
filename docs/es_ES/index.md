---
layout: default
title: Documentación Daikin Unified
---

# Documentación Daikin Unified

**Daikin Unified** controla y supervisa sus dispositivos Daikin desde Jeedom (climatizadores, bombas de calor Altherma…), **sea cual sea la forma en que estén conectados**: a través de la nube Daikin (Onecta), directamente en su red local (módulos **Online Controller**), o ambas a la vez. En Jeedom, todos sus dispositivos se presentan de la misma manera, con los mismos comandos.

> Este plugin se llamaba anteriormente **Daikin ONECTA**. Solo cambia el nombre: sus equipos, comandos y ajustes se conservan.

## Una sola integración, tres formas de conectarse

| Modo | Cómo funciona | Para quién |
|------|---------------|------------|
| **Cloud** | El plugin pasa por la nube Daikin, como la aplicación Onecta (cuenta **Developer Portal** o **Mobile App**) | Todos los dispositivos visibles en la aplicación Onecta |
| **Local** | El plugin habla directamente con el módulo Wi-Fi del dispositivo, en su red, sin Internet ni cuenta Daikin | Dispositivos con un módulo **Online Controller** compatible con LAN |
| **Ambos (híbrido)** | Nube + LAN: se usa el local en cuanto responde, y la nube toma el relevo si no | Instalaciones mixtas, o para ganar reactividad y ahorrar cuota de la nube |

Cada equipo muestra una insignia **Cloud**, **Local** o **Ambos** para saber cómo se controla. Para elegir su modo, consulte [Modos de conexión]({{ site.baseurl }}/es_ES/authentification.html).

## ¿Para qué sirve este plugin?

Con este plugin, puede integrar sus dispositivos Daikin en Jeedom como cualquier otro equipo domótico:

- Mostrar su estado en su **dashboard** (widget HVAC dedicado opcional)
- Controlarlos mediante **escenarios** o **comandos de voz**
- Automatizar la calefacción, la climatización o la ventilación según sus hábitos

Sus dispositivos se **descubren automáticamente** en cuanto el plugin está configurado: mediante su cuenta Daikin en la nube, mediante su IP o el descubrimiento de red en local. No hay botón «Añadir un equipo».

## Qué puede hacer

| Función | Descripción |
|----------|-------------|
| **Encendido / apagado** | Encender o apagar su dispositivo |
| **Modos** | Frío, calor, automático, secado, ventilación sola |
| **Consigna** | Ajustar la temperatura deseada |
| **Ventilación** | Elegir la velocidad y la orientación del flujo de aire (según modelo) |
| **Modos especiales** | Eco, Powerful, Streamer (según modelo) |
| **Temperaturas** | Consultar la temperatura ambiente y exterior |
| **Humedad** | Consultar la humedad ambiente (según modelo) |
| **Consumo** | Seguir el consumo energético en kWh (día, semana, mes) |
| **Programaciones** | Activar o desactivar las programaciones configuradas en Onecta (nube) |
| **Modo vacaciones** | Activar el modo ausencia (según modelo) |
| **Actualización** | Lanzar una actualización de firmware si Daikin la propone (nube) |

> **Nota:** los comandos exactos dependen de su modelo y del modo de conexión. En local, un dispositivo solo expone lo que anuncia su módulo (consulte [Uso]({{ site.baseurl }}/es_ES/utilisation.html)).

## Equipos compatibles

| Gama / tipo | Ejemplos |
|--------------|----------|
| Climatización mono-zona | Daikin Perfera (FTXM), Stylish, Emura… |
| Climatización ampliada | Modelos con modos eco, streamer, orientación del flujo |
| Bomba de calor dual-zona | Daikin Altherma (calefacción + agua caliente) |
| Climatización multi-zona | Instalaciones con varias zonas |

- **En la nube:** cualquier dispositivo visible en la aplicación Daikin Onecta. Los modelos no listados se admiten gracias a la **compatibilidad automática de modelos recientes** (activada por defecto).
- **En local:** dispositivos equipados con una pasarela **Online Controller** compatible con LAN (`BRP069A4x`, `BRP069B4x`, `BRP084A42`…). La lista exacta está en [Configuración]({{ site.baseurl }}/es_ES/configuration.html#gateways-compatibles-con-lan).

## Qué necesita

| Requisito | Nube | Local |
|-----------|------|-------|
| **Jeedom** 4.4 o superior | Sí | Sí |
| **Plugin mqtt2** instalado y activo | Sí | Sí |
| **Cuenta Daikin** | **Developer Portal** o **Mobile App** | No |
| **Acceso a Internet** | Sí | No (misma red local que los dispositivos) |
| **Módulo Online Controller compatible con LAN** | No | Sí |

En modo híbrido, se necesitan los requisitos de ambas columnas.

## Índice

| Página | Descripción |
|------|-------------|
| [Instalación]({{ site.baseurl }}/es_ES/installation.html) | Instalar el plugin y hacer aparecer sus dispositivos |
| [Configuración]({{ site.baseurl }}/es_ES/configuration.html) | Ajustes del plugin (nube, local, avanzado) |
| [Modos de conexión]({{ site.baseurl }}/es_ES/authentification.html) | Elegir y poner en marcha nube, local o híbrido |
| [Uso]({{ site.baseurl }}/es_ES/utilisation.html) | Controlar sus dispositivos a diario |
| [Límites y buenas prácticas]({{ site.baseurl }}/es_ES/quota-api.html) | Cuota de la nube, polling local, reactividad |
| [Resolución de problemas]({{ site.baseurl }}/es_ES/depannage.html) | Resolver los problemas habituales |

## Enlaces útiles

- [Changelog]({{ site.baseurl }}/es_ES/changelog.html)
- [Foro Jeedom](https://community.jeedom.com/t/pilotage-nouvelle-gamme-pac-daikin-perfera-ftxm-r/45187/55)
- [Repositorio GitHub](https://github.com/ThibautTrarbach/daikinRCCloud)

---

**Siguiente:** [Instalación]({{ site.baseurl }}/es_ES/installation.html)
