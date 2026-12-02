---
layout: default
title: Configuración - Daikin Unified
---

# Configuración

La página de configuración se encuentra en **Plugins → Daikin Unified → Configuración**.

La mayoría de los usuarios solo necesitan modificar la sección **Conexión Daikin** (y **Control local (LAN)** si poseen un módulo Online Controller). Los demás ajustes son accesibles mediante la casilla **Configuración avanzada**.

---

## Conexión Daikin

Es la sección más importante: define cómo llega Jeedom a sus dispositivos (nube, local o ambos).

### Modo de autenticación

Hay tres modos disponibles:

| Modo | Descripción | Cuota diaria |
|------|-------------|--------------|
| **Developer Portal** | Aplicación en el [portal de desarrolladores Daikin](https://developer.cloud.daikineurope.com/) | 200 consultas/día |
| **Mobile App** | Credenciales de la cuenta Onecta (aplicación móvil) **+ configuración Developer Portal (OAuth)** | 3000 consultas/día |
| **Solo local (LAN)** | Sin cuenta Onecta: módulos Online Controller mediante HTTP local | Ninguna (sin cloud) |

El modo **híbrido** se obtiene eligiendo un modo nube y activando después el **Control local (LAN)** más abajo. Consulte [Modos de conexión]({{ site.baseurl }}/es_ES/authentification.html) para elegir.

### Credenciales

Según el modo elegido:

- **Developer Portal:** introduzca el **Client ID** y el **Client Secret** de su aplicación Daikin Developer.
- **Mobile App:** introduzca su **email Onecta** y su **contraseña Onecta**, **y luego** el **Client ID** y el **Client Secret** en el bloque **Developer Portal (OAuth)** mostrado debajo. Este modo también se apoya en el OAuth del portal de desarrolladores: el procedimiento de autorización es el mismo que en Developer Portal (consulte [Modos de conexión]({{ site.baseurl }}/es_ES/authentification.html)).
- **Solo local (LAN):** sin credenciales; introduzca las IP de sus módulos o active el **Descubrimiento automático** en la sección **Control local (LAN)** más abajo.

### Cuota API diaria

Este campo muestra el número máximo de consultas a la nube autorizadas por día según su modo de conexión (no aplica en Solo local). Se calcula automáticamente y no es modificable.

Para comprender qué implica esto en la práctica, consulte [Límites y buenas prácticas]({{ site.baseurl }}/es_ES/quota-api.html).

### Versiones

Las versiones del plugin y del servicio interno se muestran en solo lectura. Indíquelas si solicita ayuda en el foro.

---

## Control local (LAN)

Esta sección siempre es visible, sin marcar **Configuración avanzada**:

- la casilla **Activar el control local** se oculta en modo **Solo local (LAN)**, donde el LAN se usa de todos modos;
- los demás ajustes se muestran cuando el control local está activado o en modo **Solo local (LAN)**.

| Ajuste | Descripción |
|---------|-------------|
| **Activar el control local** | Prioriza el HTTP local para los módulos Online Controller **compatibles con LAN** (ver la tabla más abajo) si son accesibles; si no, nube Onecta |
| **Módulos locales (IP)** | IPv4 de los módulos **no vinculados a Onecta**, separadas por espacio / coma / línea. En modo Solo local, **obligatorio** salvo si el **Descubrimiento automático** está activado: sin IP ni descubrimiento, el daemon no arranca (mensaje en la página Salud del daemon) |
| **Descubrimiento automático** | Busca los módulos por broadcast UDP (desactivado por defecto, daemon ≥ 2.3.0). Ver **Descubrimiento automático** más abajo |
| **Timeout LAN** | Timeout HTTP local (predeterminado 5000 ms) |
| **Intervalo polling LAN** | Refresco HTTP local periódico (predeterminado 60 s, rango 5–300). Independiente del polling cloud y de la cuota Onecta |

Solo en los equipos **compatibles con LAN** (ver la tabla más abajo, o insignia Local), el campo **IP local (override)** fuerza la dirección LAN. Está oculto para los demás modelos. Reinicie el daemon tras la modificación.

### Gateways compatibles con LAN

El control local solo funciona con los gateways que exponen la API HTTP LAN clásica. El modelo es el que aparece en **Información del dispositivo** (`modelInfo` enviado por Onecta); un sufijo de revisión (`BRP084A42-1`) se ignora.

| Gateway | Compatible con LAN |
|---------|--------------------|
| `BRP069A41`, `BRP069A42`, `BRP069A43`, `BRP069A44` | Sí |
| `BRP069B41`, `BRP069B42`, `BRP069B45` | Sí |
| `BRP069A4x`, `BRP069B4x` (nombres de familia enviados por Onecta) | Sí (daemon ≥ 2.3.0) |
| `BRP084A42` (firmware < 2.8) | Sí |
| `BRP084A42` con firmware ≥ 2.8 | No: API JSON, no soportada |
| `BRP069C*` (p. ej. `BRP069C4x`) | No: solo nube |
| `BRP069A61`, `BRP069A62`, `BRP069A78` | No: solo nube |
| `BRP072C*` | No: HTTPS con clave, no implementado |

Antes del daemon 2.3.0, un gateway enviado por Onecta con un nombre de familia (`BRP069A4x` / `BRP069B4x`) solo funcionaba en modo híbrido con una **IP local (override)** introducida a mano.

### Descubrimiento automático

Opción **Descubrimiento automático** (desactivada por defecto, daemon ≥ 2.3.0): el daemon envía un broadcast UDP al puerto 30050 (respuestas recibidas en el puerto 30000), al arrancar y luego cada 5 minutos aproximadamente.

- En modo **Solo local (LAN)**: los módulos encontrados se añaden automáticamente y se siguen sus cambios de IP. La lista **Módulos locales (IP)** pasa a ser opcional.
- En modo híbrido (control local activado con una cuenta Onecta): el descubrimiento solo busca la IP de los dispositivos cloud, por su dirección MAC. La IP utilizada es, por prioridad: **IP local (override)**, luego descubrimiento, luego la IP enviada por Onecta.

Límites de red:

- Jeedom y los módulos deben estar en la **misma red (misma VLAN)**: el broadcast no atraviesa los routers.
- Jeedom en **Docker**: use `network_mode: host`. En red bridge, el broadcast no llega a la LAN.
- El **puerto UDP 30000** debe estar libre en la máquina Jeedom.

Si el descubrimiento no encuentra un módulo, introduzca su IP a mano.

Insignia del equipo: **Cloud** / **Local** / **Ambos** (según `_device.accessMode`).

---

## Configuración avanzada

Marque **Configuración avanzada** para mostrar los ajustes adicionales. **La mayoría de los usuarios pueden dejar los valores predeterminados.**

### Frecuencia de actualización (nube)

Estos ajustes determinan con qué frecuencia Jeedom consulta la nube Daikin para conocer el estado de sus dispositivos. En local, se aplica el **Intervalo polling LAN** de la sección **Control local (LAN)**.

| Ajuste | Predeterminado | Descripción |
|---------|--------|-------------|
| **Intervalo diurno** | 15 min | Frecuencia de comprobación durante el día |
| **Intervalo nocturno** | 30 min | Frecuencia de comprobación durante la noche |

| **Inicio de la noche** | 22h | Hora a la que comienza el periodo nocturno |
| **Fin de la noche** | 7h | Hora a la que termina el periodo nocturno |

> **Consejo:** con el modo Mobile App y las actualizaciones en tiempo real activadas, puede aumentar estos intervalos sin perder reactividad.

El campo **Número de peticiones planificadas/día** estima cuántas consultas GET planificará el daemon cada día (polling + estadísticas de energía), teniendo en cuenta el modo de autenticación y el WebSocket. La actualización es automática cuando modifica los ajustes. Los comandos y el refresh post-acción se suman a esta estimación.

### Comportamiento tras un comando

Cuando ejecuta un comando (cambiar la temperatura, encender la climatización…), el plugin puede reaccionar de tres formas:

| Modo | Comportamiento | Cuándo usarlo |
|------|--------------|------------------|
| **1 — Actualización completa diferida** | Espera y luego comprueba el estado real en Daikin | Si desea una confirmación sistemática de la nube |
| **2 — Actualización inmediata** | Actualiza Jeedom de inmediato, sin comprobar Daikin | Para ahorrar cuota, si la reactividad es suficiente |
| **3 — Híbrido** (predeterminado) | Actualización inmediata + comprobación Daikin tras un retardo | **Recomendado** — buen equilibrio reactividad / fiabilidad |

**Retardo de actualización:** en modo 1 y 3, tiempo de espera antes de la comprobación en Daikin (predeterminado: 60 segundos). Deje este retardo si sus dispositivos tardan un poco en reaccionar.

**Estrategia de verificación:**

| Estrategia | Descripción |
|-----------|-------------|
| **Fusión con la sincronización** (predeterminado) | Si una sincronización planificada llega pronto, el plugin espera en lugar de hacer una petición adicional |
| **Verificación dedicada** | El plugin consulta Daikin específicamente tras cada comando |
| **Sin verificación** | Ninguna consulta a la nube tras un comando |

**Refresh de estadísticas de energía:** hora diaria (predeterminado 23h58) a la que el plugin actualiza los contadores de consumo kWh.

### Compatibilidad automática de modelos

| Opción | Predeterminado | Descripción |
|--------|--------|-------------|
| **Modelos desconocidos** | Activado | Permite controlar automáticamente modelos Daikin no listados explícitamente |
| **Sensores solo lectura** | Activado | Muestra temperaturas exteriores, diagnósticos, etc. |
| **Publicación si cambio** | Activado | Solo actualiza Jeedom cuando un valor ha cambiado realmente |

Desactive **Modelos desconocidos** únicamente si encuentra un comportamiento anómalo con un dispositivo no reconocido.

### Opciones adicionales

| Opción | Predeterminado | Descripción |
|--------|--------|-------------|
| **WebSocket tiempo real** | Activado | Recibe cambios de estado en directo (solo modo Mobile App) |
| **Puerto de autenticación** | 8765 | Puerto local del callback OAuth (modos Developer Portal y Mobile App) |
| **Prefijo MQTT** | daikinToMQTT | Dejar predeterminado salvo conflicto con otro plugin |

---

## Ajustes expertos

> **No modifique estos ajustes salvo que el soporte se lo indique o sepa por qué.**

### Transporte HTTP

Si el plugin no logra comunicarse con Daikin (errores de red repetidos, bloqueo por un cortafuegos), cambie de **Node.js** a **curl**. Utiliza otro motor de red que a veces evita los bloqueos.

### Configuración de dependencias

Permite elegir qué versión del servicio interno del plugin se instala (rama o versión precisa). **Deje los valores predeterminados** (`release-beta`) salvo indicación contraria del soporte.

En tipo **Commit**, un hash no encontrado hace fallar la clonación: la instalación intenta entonces la descarga de respaldo en lugar de instalar silenciosamente la rama predeterminada.

Tras cualquier modificación, relance la instalación de dependencias.

---

[Anterior: Instalación]({{ site.baseurl }}/es_ES/installation.html) — [Siguiente: Modos de conexión]({{ site.baseurl }}/es_ES/authentification.html)
