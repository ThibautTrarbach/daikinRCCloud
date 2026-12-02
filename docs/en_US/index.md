---
layout: default
title: Daikin Unified Documentation
---

# Daikin Unified Documentation

**Daikin Unified** controls and monitors your Daikin devices from Jeedom (air conditioners, Altherma heat pumps…), **however they are connected**: through the Daikin cloud (Onecta), directly on your local network (**Online Controller** modules), or both at once. In Jeedom, all your devices look the same and offer the same commands.

> This plugin was previously named **Daikin ONECTA**. Only the name changes: your equipment, commands and settings are kept.

## One integration, three ways to connect

| Mode | How it works | Who it is for |
|------|--------------|---------------|
| **Cloud** | The plugin goes through the Daikin cloud, like the Onecta app (**Developer Portal** or **Mobile App** account) | All devices visible in the Onecta app |
| **Local** | The plugin talks directly to the device's Wi-Fi module on your network, with no Internet and no Daikin account | Devices fitted with a LAN-compatible **Online Controller** module |
| **Both (hybrid)** | Cloud + LAN: local is used as soon as it responds, the cloud takes over otherwise | Mixed installations, or to gain responsiveness and save cloud quota |

Each device shows a **Cloud**, **Local** or **Both** badge so you know how it is controlled. To choose your mode, see [Connection modes]({{ site.baseurl }}/en_US/authentification.html).

## What is this plugin for?

With this plugin, you can integrate your Daikin devices into Jeedom like any other home automation equipment:

- Display their status on your **dashboard** (optional dedicated HVAC widget)
- Control them via **scenarios** or **voice commands**
- Automate heating, air conditioning, or ventilation based on your habits

Your devices are **discovered automatically** once the plugin is configured: through your Daikin account in cloud mode, through their IP or network discovery in local mode. There is no “Add equipment” button.

## What you can do

| Function | Description |
|----------|-------------|
| **On / off** | Turn your device on or off |
| **Modes** | Cool, heat, automatic, dry, fan only |
| **Setpoint** | Set the desired temperature |
| **Ventilation** | Choose fan speed and airflow direction (model-dependent) |
| **Special modes** | Eco, Powerful, Streamer (model-dependent) |
| **Temperatures** | View indoor and outdoor temperature |
| **Humidity** | View indoor humidity (model-dependent) |
| **Consumption** | Track energy consumption in kWh (day, week, month) |
| **Schedules** | Enable or disable schedules configured in Onecta (cloud) |
| **Holiday mode** | Enable away mode (model-dependent) |
| **Update** | Start a firmware update if Daikin offers one (cloud) |

> **Note:** the exact commands depend on your model and connection mode. In local mode, a device only exposes what its module reports (see [Usage]({{ site.baseurl }}/en_US/utilisation.html)).

## Compatible equipment

| Range / type | Examples |
|--------------|----------|
| Single-zone air conditioning | Daikin Perfera (FTXM), Stylish, Emura… |
| Extended air conditioning | Models with eco, streamer, airflow direction modes |
| Dual-zone heat pump | Daikin Altherma (heating + hot water) |
| Multi-zone air conditioning | Installations with multiple zones |

- **In cloud mode:** any device visible in the Daikin Onecta app. Models not listed are supported thanks to **automatic support for recent models** (enabled by default).
- **In local mode:** devices fitted with a LAN-compatible **Online Controller** gateway (`BRP069A4x`, `BRP069B4x`, `BRP084A42`…). The exact list is in [Configuration]({{ site.baseurl }}/en_US/configuration.html#lan-compatible-gateways).

## What you need

| Prerequisite | Cloud | Local |
|--------------|-------|-------|
| **Jeedom** 4.4 or higher | Yes | Yes |
| **mqtt2 plugin** installed and active | Yes | Yes |
| **Daikin account** | **Developer Portal** or **Mobile App** | No |
| **Internet access** | Yes | No (same local network as the devices) |
| **LAN-compatible Online Controller module** | No | Yes |

In hybrid mode, you need the prerequisites of both columns.

## Table of contents

| Page | Description |
|------|-------------|
| [Installation]({{ site.baseurl }}/en_US/installation.html) | Install the plugin and make your devices appear |
| [Configuration]({{ site.baseurl }}/en_US/configuration.html) | Plugin settings (cloud, local, advanced) |
| [Connection modes]({{ site.baseurl }}/en_US/authentification.html) | Choose and set up cloud, local or hybrid |
| [Usage]({{ site.baseurl }}/en_US/utilisation.html) | Control your devices day to day |
| [Limits and best practices]({{ site.baseurl }}/en_US/quota-api.html) | Cloud quota, local polling, responsiveness |
| [Troubleshooting]({{ site.baseurl }}/en_US/depannage.html) | Solve common problems |

## Useful links

- [Changelog]({{ site.baseurl }}/en_US/changelog.html)
- [Jeedom Community](https://community.jeedom.com/t/pilotage-nouvelle-gamme-pac-daikin-perfera-ftxm-r/45187/55)
- [GitHub repository](https://github.com/ThibautTrarbach/daikinRCCloud)

---

**Next:** [Installation]({{ site.baseurl }}/en_US/installation.html)
