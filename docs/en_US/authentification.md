---
layout: default
title: Authentication - Daikin ONECTA
---

# Authentication

To control your Daikin devices from Jeedom, choose a connection mode: Onecta cloud, or **local only** (LAN, no Daikin account).

## Which mode to choose?

**Developer Portal** is the **official** mode provided by Daikin (public API from the developer portal).

**Mobile App** is **not officially supported** by Daikin. It relies on a non-public API dedicated to the official mobile app: this mode may **stop working at any time** without notice.

| | Developer Portal (recommended) | Mobile App | Local only |
|---|-------------------------------|------------|------------|
| **Status** | Official Daikin | Unofficial — may break at any time | Local HTTP (Online Controller) |
| **Credentials** | Client ID + Client Secret | Onecta email + password **and** Client ID + Client Secret | None (LAN IPs) |
| **Same account as mobile app?** | No (separate developer account) | Yes (+ app on the developer portal) | No |
| **Daily quota** | 200 requests | 3000 requests | None |
| **Real-time updates** | No | Yes | LAN polling |
| **Setup** | OAuth procedure | OAuth procedure + 2 fields | List of IPs |

> **Important:** **Mobile App** mode also relies on the developer portal OAuth. You must **complete the Developer Portal procedure** (app creation, Client ID / Secret, Redirect URI and authorization) **in addition to** entering your Onecta email and password.

### Local only mode (LAN)

1. Select **Local only (LAN)**.
2. Enter the **IPv4** addresses of the Online Controller modules (`BRP069A4x` / `B4x`, `BRP084A42`), or enable **Automatic discovery**.
3. Save and restart the daemon.

No Onecta account is required: the cloud client is not started.

---

## Developer Portal mode

This mode uses an application created on the [Daikin developer portal](https://developer.cloud.daikineurope.com/). This is the **official** Daikin way of working. Quota: 200 requests/day. OAuth setup is required for the first connection.

### Initial configuration

1. Open **Plugins → Daikin ONECTA → Configuration**.
2. Select **Developer Portal (OAuth)**.
3. Enter the **Client ID** and **Client Secret** of your application.
4. Click **Save**.

### First connection tutorial

#### Step 1: Create a developer account

Go to [developer.cloud.daikineurope.com](https://developer.cloud.daikineurope.com/) and sign in.

#### Step 2: Access your applications

Click your email address at the top right, then choose **My Apps**.

#### Step 3: Create an application

Click **New App**, give it a name (e.g. "Jeedom"), select **Onecta OIDC** as *Auth Strategy*, then confirm.

![Creating an application on the Daikin developer portal](../assets/images/authentification/01-daikin-new-app.png)

#### Step 4: Copy credentials

Copy the **Client ID** and **Client Secret** into the plugin configuration, then save.

#### Step 5: Start the plugin and get the URL

1. Start the plugin service.
2. Open the plugin **logs** (**Analysis → Logs**, filter `daikinRCCloud`).
3. Copy the **authentication URL** shown in the logs (e.g. `https://JEEDOM_IP:8765`).

![Authentication URL in the logs](../assets/images/authentification/02-auth-url-logs.png)

#### Step 6: Configure the redirect URL

1. Return to the Daikin developer portal.
2. Edit your application.
3. Paste the copied URL in the **Redirect URI** field.
4. Click **Update**.

![Redirect URI configuration on the Daikin portal](../assets/images/authentification/03-redirect-uri.png)

#### Step 7: Authorize access

1. Open the authentication URL in a browser.
2. Accept the certificate if your browser shows it.
3. Follow the Daikin authorization procedure.

#### Step 8: Verify

A success message confirms the connection is established. Your devices should appear in Jeedom.

![Successful authorization](../assets/images/authentification/04-auth-success.png)

### Troubleshooting

- If Daikin invalidates your API key, restart the connection procedure from step 5.
- Verify the authentication port (default: 8765) is not blocked by a firewall.
- See the [Jeedom community tutorial](https://community.jeedom.com/t/onecta-cloud-api-key-invalidation-action-required/127311/33?u=thibaut_t) if your key was invalidated.

---

## Mobile App mode

> **Warning:** this mode is **not officially supported** by Daikin. It relies on a non-public API dedicated to the Onecta app and may **stop working at any time**. Prefer [Developer Portal mode](#developer-portal-mode) for long-term use.

This mode uses the same account as the **Daikin Onecta** or **Daikin Residential Controller** app on your phone.

> **Developer Portal setup is also required.** Mobile App mode partly relies on the developer portal OAuth: without Client ID / Client Secret and OAuth authorization, the connection does not fully work.

### Configuration

1. Open **Plugins → Daikin ONECTA → Configuration**.
2. Select **Mobile App**.
3. Enter your **Onecta email**.
4. Enter your **Onecta password**.
5. In the **Developer Portal (OAuth)** block shown just below, enter your app's **Client ID** and **Client Secret** (steps 1 to 4 of the [Developer Portal tutorial](#developer-portal-mode)).
6. Click **Save**.
7. Start or restart the plugin service.
8. Complete the OAuth procedure with steps 5 to 8 of the [Developer Portal tutorial](#developer-portal-mode): authentication URL in the logs, Redirect URI, authorization.

### How it works

- Once the OAuth procedure is done, connection happens automatically when the plugin starts.
- Your password is stored securely in Jeedom.
- Real-time updates are enabled by default, making the plugin very responsive without consuming much quota.

### Troubleshooting

- Verify you can log in to the Daikin Onecta app on your phone with the same credentials.
- If you changed your Onecta password, update it in the plugin configuration.
- Check that the **Client ID** / **Client Secret** are set and that the OAuth authorization was completed (see Troubleshooting in [Developer Portal mode](#developer-portal-mode)).
- Restart the plugin service after any change.

---

[Previous: Configuration]({{ site.baseurl }}/en_US/configuration.html) — [Next: Usage]({{ site.baseurl }}/en_US/utilisation.html)
