---
layout: default
title: Troubleshooting - Daikin Unified
---

# Troubleshooting

This page answers the most common issues with the Daikin Unified plugin.

## Local control (LAN)

| Symptom | What to check |
|---------|---------------|
| **Both** badge but commands go through the cloud | LAN unreachable (`controlPath` = `degraded_cloud`): check IP / VLAN / firewall, or set **Local IP (override)** |
| Local module does not appear | Check the IPs in **Local control (LAN)**, restart the daemon, check `localTransport` logs |
| Badge stays **Cloud** on a LAN-compatible module | Enable local control; confirm the model; otherwise use the IP override |
| Daemon does not start in **Local only** mode | The daemon health page says "enter at least one module IP address": enter at least one IP in **Local modules (IP)** or enable **Automatic discovery**, save, restart |

## My devices do not appear

**Checks to perform in order:**

1. Is the **plugin daemon** running? (Tools → Health)
2. Is the **mqtt2** plugin installed, active, and running?
3. Are **dependencies** installed? ("Reinstall dependencies" button)
4. **In cloud mode:** are your Daikin credentials correct, and your devices visible in the **Daikin Onecta** app?
5. **In local mode:** are the IPs entered (or discovery enabled), and the modules on the same network as Jeedom? See **Local control (LAN)** above.

**Actions:**

- Restart the plugin service.
- Save the configuration again, then restart.
- Check the logs (see below).

## The plugin service won't start

**Common causes:**

| Cause | Solution |
|-------|----------|
| Dependencies not installed | Click "Reinstall dependencies" |
| Incorrect Daikin credentials | Check email/password or Client ID/Secret |
| mqtt2 not running | Start the mqtt2 plugin |

After fixing, restart the plugin service.

## Daikin connection error

### Mobile App mode

- Verify you can log in to the Daikin Onecta app on your phone.
- If you changed your password, update it in the plugin configuration.
- Check that the Client ID and Client Secret are set and that the OAuth procedure was completed: Mobile App mode needs it too (see below).
- Restart the service after any change.

### Developer Portal mode (and OAuth part of Mobile App mode)

- Verify Client ID and Client Secret are correct.
- If Daikin invalidated your key, restart the connection procedure (see [Connection modes]({{ site.baseurl }}/en_US/authentification.html)).
- Verify the authentication port (default: 8765) is not blocked.

## My commands don't respond

1. Is the device **enabled** in Jeedom?
2. Is there an **error code** shown on the device? (Device tab)
3. Is the plugin service still **running**?
4. In cloud mode, is the **daily quota exhausted**? (see [Limits and best practices]({{ site.baseurl }}/en_US/quota-api.html))

In cloud mode, try sending the same command from the Daikin Onecta app on your phone. If it doesn't work there either, the issue is with the device or Daikin cloud, not Jeedom.

## Few commands on my device

Commands depend on your device model. If you see few commands:

1. Verify **Unknown models** is enabled (Advanced configuration).
2. Wait a few minutes after starting the plugin — sync may take a moment.
3. Restart the plugin service.

If your model is very recent, report it on the [Jeedom forum](https://community.jeedom.com/t/pilotage-nouvelle-gamme-pac-daikin-perfera-ftxm-r/45187/55) to improve support.

## Repeated network errors

If the plugin shows cloud connection errors (timeouts, blocks):

1. Open **Plugins → Daikin Unified → Configuration → Advanced configuration**.
2. Change **HTTP transport** from "Node.js" to "curl".
3. Save and restart the service.

## Check logs

To diagnose an issue:

1. Go to **Analysis → Logs** in Jeedom.
2. Filter by plugin: `daikinRCCloud`.
3. Look for error messages (in red).

## Ask for help

If you cannot find a solution, ask for help and include:

| Information | Where to find it |
|-------------|------------------|
| Plugin version | Configuration → Information |
| Internal service version | Configuration → Information |
| Jeedom version | Jeedom home page |
| Connection mode used | Configuration → Authentication mode |
| Problem description | What you expected vs what happened |
| Log excerpt | Analysis → Logs, filter daikinRCCloud |

### Jeedom forum

- [Plugin discussion thread](https://community.jeedom.com/t/pilotage-nouvelle-gamme-pac-daikin-perfera-ftxm-r/45187/55)
- On Jeedom 4.4+, use the **Create Community post** button on the plugin page to pre-fill a help form.

### GitHub

To report a bug: [GitHub Issues](https://github.com/ThibautTrarbach/daikinRCCloud/issues)

---

[Previous: Limits and best practices]({{ site.baseurl }}/en_US/quota-api.html) — [Back to home]({{ site.baseurl }}/en_US/)
