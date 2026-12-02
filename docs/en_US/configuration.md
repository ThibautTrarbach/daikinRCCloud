---
layout: default
title: Configuration - Daikin Unified
---

# Configuration

The configuration page is located in **Plugins → Daikin Unified → Configuration**.

Most users only need to change the **Daikin connection** section (and **Local control (LAN)** if they have an Online Controller module). Other settings are available via the **Advanced configuration** checkbox.

---

## Daikin connection

This is the most important section: it defines how Jeedom reaches your devices (cloud, local or both).

### Authentication mode

Three modes are available:

| Mode | Description | Daily quota |
|------|-------------|-------------|
| **Developer Portal** | App on the [Daikin developer portal](https://developer.cloud.daikineurope.com/) | 200 requests/day |
| **Mobile App** | Onecta account credentials (mobile app) **+ Developer Portal (OAuth) setup** | 3000 requests/day |
| **Local only (LAN)** | No Onecta account: Online Controller modules over local HTTP | None (no cloud) |

**Hybrid** mode is obtained by choosing a cloud mode and then enabling **Local control (LAN)** below. See [Connection modes]({{ site.baseurl }}/en_US/authentification.html) to choose.

### Credentials

Depending on the chosen mode:

- **Developer Portal:** enter the **Client ID** and **Client Secret** of your Daikin Developer application.
- **Mobile App:** enter your **Onecta email** and **Onecta password**, **then** the **Client ID** and **Client Secret** in the **Developer Portal (OAuth)** block shown below. This mode also relies on the developer portal OAuth: the authorization procedure is the same as in Developer Portal mode (see [Connection modes]({{ site.baseurl }}/en_US/authentification.html)).
- **Local only (LAN):** no credentials; enter your modules' IPs or enable **Automatic discovery** in the **Local control (LAN)** section below.

### Daily API quota

This field displays the maximum number of cloud requests allowed per day according to your connection mode (not applicable in Local only mode). It is calculated automatically and cannot be edited.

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
| **Enable local control** | Prioritizes local HTTP for **LAN-compatible** Online Controller modules (see the table below) when reachable; otherwise Onecta cloud |
| **Local modules (IP)** | IPv4 addresses of modules **not linked to Onecta**, separated by space / comma / new line. In Local only mode, **required** unless **Automatic discovery** is enabled: without an IP or discovery, the daemon does not start (message on the daemon health page) |
| **Automatic discovery** | Finds modules by UDP broadcast (disabled by default, daemon ≥ 2.3.0). See **Automatic discovery** below |
| **LAN timeout** | Local HTTP timeout (default 5000 ms) |
| **LAN polling interval** | Periodic local HTTP refresh (default 60 s, range 5–300). Independent of cloud polling and the Onecta quota |

On **LAN-compatible** devices only (see the table below, or Local badge), the **Local IP (override)** field forces the LAN address. It is hidden for other models. Restart the daemon after any change.

### LAN-compatible gateways

Local control only works with gateways that expose the classic LAN HTTP API. The model is the one shown in **Device information** (`modelInfo` reported by Onecta); a revision suffix (`BRP084A42-1`) is ignored.

| Gateway | LAN-compatible |
|---------|----------------|
| `BRP069A41`, `BRP069A42`, `BRP069A43`, `BRP069A44` | Yes |
| `BRP069B41`, `BRP069B42`, `BRP069B45` | Yes |
| `BRP069A4x`, `BRP069B4x` (family names reported by Onecta) | Yes (daemon ≥ 2.3.0) |
| `BRP084A42` (firmware < 2.8) | Yes |
| `BRP084A42` with firmware ≥ 2.8 | No: JSON API, not supported |
| `BRP069C*` (e.g. `BRP069C4x`) | No: cloud only |
| `BRP069A61`, `BRP069A62`, `BRP069A78` | No: cloud only |
| `BRP072C*` | No: HTTPS with key, not implemented |

Before daemon 2.3.0, a gateway reported by Onecta under a family name (`BRP069A4x` / `BRP069B4x`) only worked in hybrid mode with a manually entered **Local IP (override)**.

### Automatic discovery

**Automatic discovery** option (disabled by default, daemon ≥ 2.3.0): the daemon sends a UDP broadcast on port 30050 (replies received on port 30000), at startup then about every 5 minutes.

- In **Local only (LAN)** mode: the modules found are added automatically and their IP changes are tracked. The **Local modules (IP)** list becomes optional.
- In hybrid mode (local control enabled with an Onecta account): discovery only looks up the IP of cloud devices, by their MAC address. The IP used is, by priority: **Local IP (override)**, then discovery, then the IP reported by Onecta.

Network limits:

- Jeedom and the modules must be on the **same network (same VLAN)**: the broadcast does not cross routers.
- Jeedom in **Docker**: use `network_mode: host`. On a bridge network, the broadcast does not reach the LAN.
- **UDP port 30000** must be free on the Jeedom machine.

If discovery does not find a module, enter its IP manually.

Device badge: **Cloud** / **Local** / **Both** (from `_device.accessMode`).

---

## Advanced configuration

Check **Advanced configuration** to show additional settings. **Most users can leave the default values.**

### Update frequency (cloud)

These settings determine how often Jeedom queries the Daikin cloud for your device status. In local mode, the **LAN polling interval** of the **Local control (LAN)** section applies.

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

[Previous: Installation]({{ site.baseurl }}/en_US/installation.html) — [Next: Connection modes]({{ site.baseurl }}/en_US/authentification.html)
