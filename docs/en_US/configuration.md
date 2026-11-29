---
layout: default
title: Configuration - Daikin ONECTA
---

# Configuration

The configuration page is located in **Plugins → Daikin ONECTA → Configuration**.

Most users only need to change the **Daikin connection** section (and **Local control (LAN)** if they have an Online Controller module). Other settings are available via the **Advanced configuration** checkbox.

---

## Daikin connection

This is the most important section. It links Jeedom to your Daikin account.

### Authentication mode

Three modes are available:

| Mode | Description | Daily quota |
|------|-------------|-------------|
| **Developer Portal** | App on the [Daikin developer portal](https://developer.cloud.daikineurope.com/) | 200 requests/day |
| **Mobile App** | Onecta account credentials (mobile app) **+ Developer Portal (OAuth) setup** | 3000 requests/day |
| **Local only (LAN)** | No Onecta account: Online Controller modules over local HTTP | None (no cloud) |

See the [Authentication]({{ site.baseurl }}/en_US/authentification.html) page for details on each mode.

See the [Authentication]({{ site.baseurl }}/en_US/authentification.html) page for details on each mode.

### Credentials

Depending on the chosen mode:

- **Developer Portal:** enter the **Client ID** and **Client Secret** of your Daikin Developer application.
- **Mobile App:** enter your **Onecta email** and **Onecta password**, **then** the **Client ID** and **Client Secret** in the **Developer Portal (OAuth)** block shown below. This mode also relies on the developer portal OAuth: the authorization procedure is the same as in Developer Portal mode (see [Authentication]({{ site.baseurl }}/en_US/authentification.html)).
- **Local only (LAN):** no credentials; enter your modules' IPs in the **Local control (LAN)** section below.

### Daily API quota

This field displays the maximum number of cloud requests allowed per day according to your connection mode. It is calculated automatically and cannot be edited.

To understand what this means in practice, see [Limits and best practices]({{ site.baseurl }}/en_US/quota-api.html).

### Versions

Plugin and internal service versions are displayed read-only. Include them when asking for help on the forum.

---

## Local control (LAN)

This section is always visible, without ticking **Advanced configuration**:

- the **Enable local control** checkbox is hidden in **Local only (LAN)** mode, where the LAN is always used;
- the other settings are shown when local control is enabled or in **Local only (LAN)** mode.

| Setting | Description |
|---------|-------------|
| **Enable local control** | Prioritizes local HTTP for Online Controller modules (`BRP069A42` / `A43` / `B41`) when reachable; otherwise Onecta cloud |
| **Local modules (IP)** | IPv4 addresses of modules **not linked to Onecta**, separated by space / comma / new line. **Required** in Local only mode: without an IP, the daemon does not start (message on the daemon health page) |
| **LAN timeout** | Local HTTP timeout (default 5000 ms) |
| **LAN polling interval** | Periodic local HTTP refresh (default 60 s, range 5–300). Independent of cloud polling and the Onecta quota |

On **LAN-compatible** devices only (`BRP069A42` / `A43` / `B41`, or Local badge), the **Local IP (override)** field forces the LAN address. It is hidden for other models. Restart the daemon after any change.

Device badge: **Cloud** / **Local** / **Both** (from `_device.accessMode`).

---

## Advanced configuration

Check **Advanced configuration** to show additional settings. **Most users can leave the default values.**

### Update frequency

These settings determine how often Jeedom queries the Daikin cloud for your device status.

| Setting | Default | Description |
|---------|--------|-------------|
| **Daytime interval** | 15 min | Check frequency during the day |
| **Nighttime interval** | 30 min | Check frequency during the night |

| **Night start** | 10 PM | Time when the night period begins |
| **Night end** | 7 AM | Time when the night period ends |

> **Tip:** with Mobile App mode and real-time updates enabled, you can increase these intervals without losing responsiveness.

The **Scheduled requests/day** field estimates how many GET requests the daemon will schedule each day (polling + energy stats), based on authentication mode and WebSocket. It updates automatically when you change settings. Commands and post-action refresh add to this estimate.

### Behavior after a command

When you trigger a command (change temperature, turn on AC, etc.), the plugin can react in three ways:

| Mode | Behavior | When to use |
|------|----------|-------------|
| **1 — Deferred full refresh** | Waits then checks actual state with Daikin | If you want systematic cloud confirmation |
| **2 — Immediate update** | Updates Jeedom right away without checking Daikin | To save quota if responsiveness is enough |
| **3 — Hybrid** (default) | Immediate update + Daikin check after a delay | **Recommended** — good balance of responsiveness / reliability |

**Refresh delay:** in modes 1 and 3, wait time before checking with Daikin (default: 60 seconds). Keep this delay if your devices take a moment to react.

**Verification strategy:**

| Strategy | Description |
|----------|-------------|
| **Merge with sync** (default) | If a scheduled sync is coming soon, the plugin waits instead of making an extra request |
| **Dedicated verification** | The plugin queries Daikin specifically after each command |
| **No verification** | No cloud request after a command |

**Energy stats refresh:** daily time (default 11:58 PM) when the plugin updates kWh consumption counters.

### Automatic model support

| Option | Default | Description |
|--------|--------|-------------|
| **Unknown models** | Enabled | Automatically control Daikin models not explicitly listed |
| **Read-only sensors** | Enabled | Shows outdoor temperatures, diagnostics, etc. |
| **Publish on change** | Enabled | Updates Jeedom only when a value actually changed |

Disable **Unknown models** only if you encounter abnormal behavior with an unrecognized device.

### Additional options

| Option | Default | Description |
|--------|--------|-------------|
| **Real-time WebSocket** | Enabled | Receives state changes live (Mobile App mode only) |
| **Authentication port** | 8765 | Local OAuth callback port (Developer Portal and Mobile App modes) |
| **MQTT prefix** | daikinToMQTT | Leave default unless conflict with another plugin |

---

## Expert settings

> **Only change these settings if support asks you to or if you know why.**

### HTTP transport

If the plugin cannot communicate with Daikin (repeated network errors, firewall blocking), switch from **Node.js** to **curl**. This uses another network engine that sometimes bypasses blocks.

### Dependency configuration

Lets you choose which version of the plugin's internal service is installed (branch or exact version). **Leave default values** (`release-beta`) unless support instructs otherwise.

In **Commit** type, an unknown hash makes the clone fail: the installation then attempts the fallback download instead of silently installing the default branch.

After any change, rerun dependency installation.

---

[Previous: Installation]({{ site.baseurl }}/en_US/installation.html) — [Next: Authentication]({{ site.baseurl }}/en_US/authentification.html)
