---
layout: default
title: Modos de conexión - Daikin Unified
---

# Modos de conexión

Daikin Unified puede llegar a sus dispositivos de dos formas, **nube** y **local**, y combinarlas. Elija el modo en **Plugins → Daikin Unified → Configuración**, campo **Modo de autenticación**, y active si es necesario el **Control local (LAN)**.

## ¿Qué modo elegir?

| | Solo local | Nube — Developer Portal | Nube — Mobile App | Híbrido (nube + local) |
|---|------------|-------------------------|-------------------|------------------------|
| **Principio** | HTTP en su red, módulo Online Controller | API oficial de Daikin | API de la aplicación Onecta | Nube + LAN, el local tiene prioridad |
| **Cuenta Daikin** | Ninguna | Client ID + Client Secret | Email + contraseña Onecta **y** Client ID + Client Secret | La del modo nube elegido |
| **Internet requerido** | No | Sí | Sí | Sí (la LAN sigue funcionando sin él) |
| **Cuota diaria** | Ninguna | 200 consultas | 3000 consultas | La del modo nube, menos solicitada |
| **Actualizaciones** | Polling LAN (60 s por defecto) | Polling en la nube | Tiempo real (WebSocket) | Polling LAN + nube |
| **Dispositivos** | Pasarelas compatibles con LAN | Todos los de la aplicación Onecta | Todos los de la aplicación Onecta | Todos; LAN para los compatibles |
| **Estado** | Soportado | Oficial Daikin (recomendado en la nube) | No oficial — puede romperse en cualquier momento | Soportado |

En resumen:

- **¿Todos sus dispositivos tienen una pasarela compatible con LAN?** El modo **Solo local** basta: sin cuenta, sin cuota, sin depender de Internet.
- **¿Algunos dispositivos solo son accesibles por la nube** (pasarelas `BRP069C*`, `BRP069A6x`…)? Elija un modo nube. **Developer Portal** es el modo oficial de Daikin; **Mobile App** se basa en una API no pública que puede dejar de funcionar sin aviso.
- **¿Quiere lo mejor de ambos?** Elija un modo nube y active el **control local**: es el modo **híbrido**.

> **Importante:** el modo **Mobile App** también se apoya en el OAuth del portal de desarrolladores. Debe **realizar el procedimiento Developer Portal** (creación de la aplicación, Client ID / Secret, Redirect URI y autorización) **además** de introducir el email y la contraseña Onecta.

---

## Modo Solo local (LAN)

El plugin controla los módulos **Online Controller** compatibles con LAN directamente en su red. No se requiere ninguna cuenta Daikin: el cliente cloud no se inicia.

1. Abra **Plugins → Daikin Unified → Configuración**.
2. Seleccione **Solo local (LAN)**.
3. En la sección **Control local (LAN)**, introduzca las **IPv4** de sus módulos (`BRP069A4x` / `B4x`, `BRP084A42`), o active el **Descubrimiento automático**.
4. Guarde e inicie (o reinicie) el daemon.

Los dispositivos aparecen con la insignia **Local**. Consulte [Configuración]({{ site.baseurl }}/es_ES/configuration.html) para la lista de pasarelas compatibles y los límites de red del descubrimiento.

---

## Modo Developer Portal

Modo **nube oficial** de Daikin. Este modo utiliza una aplicación creada en el [portal de desarrolladores Daikin](https://developer.cloud.daikineurope.com/). Es el funcionamiento **oficial** de Daikin. Cuota: 200 consultas/día. Se requiere el procedimiento OAuth para la primera conexión.

### Configuración inicial

1. Abra **Plugins → Daikin Unified → Configuración**.
2. Seleccione **Developer Portal (OAuth)**.
3. Introduzca el **Client ID** y el **Client Secret** de su aplicación.
4. Haga clic en **Guardar**.

### Tutorial de primera conexión

#### Paso 1: Crear una cuenta de desarrollador

Vaya a [developer.cloud.daikineurope.com](https://developer.cloud.daikineurope.com/) e inicie sesión.

#### Paso 2: Acceder a sus aplicaciones

Haga clic en su dirección de email arriba a la derecha, luego elija **My Apps**.

#### Paso 3: Crear una aplicación

Haga clic en **New App**, asígnela un nombre (p. ej. «Jeedom»), seleccione **Onecta OIDC** como *Auth Strategy* y valide.

![Creación de una aplicación en el portal de desarrolladores Daikin](../assets/images/authentification/01-daikin-new-app.png)

#### Paso 4: Copiar las credenciales

Copie el **Client ID** y el **Client Secret** en la configuración del plugin, luego guarde.

#### Paso 5: Iniciar el plugin y recuperar la URL

1. Inicie el servicio del plugin.
2. Abra los **logs** del plugin (**Análisis → Logs**, filtro `daikinRCCloud`).
3. Copie la **URL de autenticación** mostrada en los logs (p. ej. `https://IP_JEEDOM:8765`).

![URL de autenticación en los logs](../assets/images/authentification/02-auth-url-logs.png)

#### Paso 6: Configurar la URL de redirección

1. Vuelva al portal de desarrolladores Daikin.
2. Edite su aplicación.
3. Pegue la URL copiada en el campo **Redirect URI**.
4. Haga clic en **Update**.

![Configuración del Redirect URI en el portal Daikin](../assets/images/authentification/03-redirect-uri.png)

#### Paso 7: Autorizar el acceso

1. Abra la URL de autenticación en un navegador.
2. Acepte el certificado si su navegador lo muestra.
3. Siga el procedimiento de autorización Daikin.

#### Paso 8: Verificar

Un mensaje de éxito confirma que la conexión está establecida. Sus dispositivos deberían aparecer en Jeedom.

![Autorización correcta](../assets/images/authentification/04-auth-success.png)

### En caso de problema

- Si Daikin invalida su clave API, reinicie el procedimiento de conexión desde el paso 5.
- Compruebe que el puerto de autenticación (predeterminado: 8765) no está bloqueado por un cortafuegos.
- Consulte el [tutorial en la comunidad Jeedom](https://community.jeedom.com/t/onecta-cloud-api-key-invalidation-action-required/127311/33?u=thibaut_t) en caso de invalidación de clave.

---

## Modo Mobile App

> **Atención:** este modo **no está soportado oficialmente** por Daikin. Se basa en una API no pública dedicada a la app Onecta y puede **dejar de funcionar en cualquier momento**. Prefiera el [modo Developer Portal](#modo-developer-portal) para un uso duradero.

Este modo utiliza la misma cuenta que la aplicación **Daikin Onecta** o **Daikin Residential Controller** en su teléfono.

> **La configuración Developer Portal también es necesaria.** El modo Mobile App se apoya en parte en el OAuth del portal de desarrolladores: sin Client ID / Client Secret y sin autorización OAuth, la conexión no funciona completamente.

### Configuración

1. Abra **Plugins → Daikin Unified → Configuración**.
2. Seleccione **Mobile App**.
3. Introduzca su **email Onecta**.
4. Introduzca su **contraseña Onecta**.
5. En el bloque **Developer Portal (OAuth)** mostrado justo debajo, introduzca el **Client ID** y el **Client Secret** de su aplicación (pasos 1 a 4 del [tutorial Developer Portal](#modo-developer-portal)).
6. Haga clic en **Guardar**.
7. Inicie o reinicie el servicio del plugin.
8. Complete el procedimiento OAuth con los pasos 5 a 8 del [tutorial Developer Portal](#modo-developer-portal): URL de autenticación en los logs, Redirect URI, autorización.

### Funcionamiento

- Una vez realizado el procedimiento OAuth, la conexión se realiza automáticamente al iniciar el plugin.
- Su contraseña se almacena de forma segura en Jeedom.
- Las actualizaciones en tiempo real están activadas por defecto, lo que hace el plugin muy reactivo sin consumir mucha cuota.

### En caso de problema

- Compruebe que puede conectarse a la aplicación Daikin Onecta en su teléfono con las mismas credenciales.
- Si ha cambiado su contraseña Onecta, actualícela en la configuración del plugin.
- Compruebe que el **Client ID** / **Client Secret** están introducidos y que la autorización OAuth se ha realizado (consulte «En caso de problema» del [modo Developer Portal](#modo-developer-portal)).
- Reinicie el servicio del plugin tras cualquier modificación.

## Modo híbrido (nube + local)

El modo híbrido combina un modo nube (Developer Portal o Mobile App) y el control local:

1. Configure primero su modo nube (véase más arriba) y compruebe que sus dispositivos aparecen.
2. En la sección **Control local (LAN)**, marque **Activar el control local**.
3. Guarde y reinicie el daemon.

Los dispositivos cuya pasarela es compatible con LAN pasan a la insignia **Ambos**: el daemon los controla en local en cuanto responden, y vuelve a la nube si no. Los demás siguen en **Cloud**. La IP local se encuentra automáticamente (IP comunicada por Onecta, o **Descubrimiento automático**); si es necesario, fuércela con el campo **IP local (override)** del equipo.

La nube sigue siendo útil para las funciones que solo expone Daikin (programaciones Onecta, actualizaciones de firmware…) y para los dispositivos no compatibles con LAN.

---

[Anterior: Configuración]({{ site.baseurl }}/es_ES/configuration.html) — [Siguiente: Uso]({{ site.baseurl }}/es_ES/utilisation.html)
