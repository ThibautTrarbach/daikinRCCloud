---
layout: default
title: Installation - Daikin Unified
---

# Installation

This guide walks you through installing the plugin and making your Daikin devices appear in Jeedom.

## Before you start

Make sure you have Jeedom **4.4** or newer, and that you know how you will reach your devices (see [Connection modes]({{ site.baseurl }}/en_US/authentification.html)):

- **Local:** LAN-compatible **Online Controller** modules (`BRP069A4x` / `B4x`, `BRP084A42`) reachable on the same network as Jeedom
- **Cloud:** **Developer Portal** access (Client ID / Client Secret) or **Mobile App** access (Onecta email / password + Client ID / Client Secret), and your devices visible in the Onecta app
- **Hybrid:** both

## Step 1: Install the plugin

1. Open **Plugins → Plugin management** in Jeedom.
2. Search for **Daikin Unified**.
3. Click **Install**, then **Activate**.

## Step 2: Install the mqtt2 plugin

The **mqtt2** plugin is **mandatory**. It acts as an internal relay between the Daikin plugin and your devices. In most cases, you do not need any special configuration inside it.

1. Install the **mqtt2** plugin from the Jeedom market (if not already installed).
2. Activate it.
3. Check in **Tools → Health** that mqtt2 is running.

## Step 3: Install dependencies

The plugin needs additional components to work. Jeedom installs them automatically:

1. Go to the **Daikin Unified** plugin page.
2. Click **Reinstall dependencies** (or use the dedicated button in plugin management).
3. Wait for the installation to finish (this may take a few minutes).

> **Note:** after each plugin update, rerun dependency installation if Jeedom asks you to.

## Step 4: Choose the connection mode

1. Open **Plugins → Daikin Unified → Configuration**.
2. Choose the **Authentication mode**:
   - **Local only (LAN)**: enter the module IPs in the **Local control (LAN)** section, or enable **Automatic discovery**. No account, no OAuth procedure.
   - **Developer Portal (OAuth)**: enter the Client ID / Client Secret.
   - **Mobile App**: enter the Onecta email / password **and** the Client ID / Client Secret.
3. For **hybrid** mode, choose a cloud mode and check **Enable local control** in the **Local control (LAN)** section.
4. Click **Save**.
5. In cloud mode (Developer Portal or Mobile App), start the plugin service then follow the OAuth procedure in [Connection modes]({{ site.baseurl }}/en_US/authentification.html).

## Step 5: Start the plugin service

1. Go to **Tools → Health** (or the plugin page).
2. Start the Daikin Unified plugin **daemon**.
3. Check that the status shows **Running**.

## Step 6: Check your devices

1. Return to **Plugins → Daikin Unified**.
2. Your Daikin devices should appear under **My devices**.

If no device appears, see the [Troubleshooting]({{ site.baseurl }}/en_US/depannage.html) page.

## What's next?

- [Configure plugin settings]({{ site.baseurl }}/en_US/configuration.html)
- [Learn how to use your devices]({{ site.baseurl }}/en_US/utilisation.html)

---

[Previous: Home]({{ site.baseurl }}/en_US/) — [Next: Configuration]({{ site.baseurl }}/en_US/configuration.html)
