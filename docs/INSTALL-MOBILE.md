# Installing Digital LEAP on a phone

The system is an installable web app: it goes on the home screen, opens full
screen, and keeps working with no signal. Before this guide existed, the only
route to that was the browser's own install banner — which a phone never shows
on a plain http address, which is how the machine runs in the lab. A student
who missed the banner had no way back to it.

So the install steps now live inside the system, on a page that detects the
device you are holding and shows only the steps for it, with the address to
reach this copy of the system already drawn as a QR code.

## The one-minute version

For a marker or a demo, this is all that is needed:

1. On the machine running the system, open `?r=install` (the link is in the
   account menu, on **My settings**, in the landing footer and under the
   sign-in card).
2. Hold the phone's camera to the QR code. The sign-in page opens on the phone.
   If the camera will not cooperate, press **Copy address** and paste it into a
   message to yourself.
3. On **Android**, open that address in Chrome, sign in, then
   **⋮ → Install app** (or **Add to Home screen**).
4. On **iPhone**, open it in **Safari** — Chrome cannot install on iOS — sign
   in, then **Share → Add to Home Screen → Add**.
5. Launch from the icon. No address bar means it installed.

## Where the page is

`GET ?r=install` is a **public** route, handled by
[AuthController::install()](../digital-leap/app/Controllers/AuthController.php)
and rendered by
[app/Views/auth/install.php](../digital-leap/app/Views/auth/install.php).

It is public on purpose: a phone reaches it by scanning a code before anybody
has signed in on that phone. Signing in first is fine too — the page then
offers **Back to my dashboard** instead of **Open the demo sign-in**.

Entry points, so nobody has to know the route:

| Where | What you see |
| --- | --- |
| Account menu (top of every page) | **Install on your phone**, above the existing install-banner link |
| **My settings → This device** | **Install guide for a new device** |
| Landing page | **Install on your phone** in the footer, and a link in the demo fine print |
| Sign-in / register / reset footer | **Install on a phone** |

## What the page does for you

**It picks your device.** The server reads the `User-Agent` and selects the
matching tab — Android, iPhone/iPad, Computer or Firefox. The browser then
refines that, because iPadOS 13 and later report a *desktop* Safari user
agent: only the browser itself can tell an iPad from a Mac, by its touch
points. You can always pick another tab; the tabs are a real `role="tablist"`
with arrow-key movement, so the page can be driven for someone else.

**It draws the address of *this* deployment as a QR code.** The code is built
from the `Host` header, so a laptop on `localhost`, a LAN address and the
Codespaces link each print their own code. The encoder is
[app/Services/QrCode.php](../digital-leap/app/Services/QrCode.php) — byte mode,
error-correction level L, versions 1–5, written for this project. No QR
library, no web service, nothing to fetch: the SVG is in the page and prints
offline too. It holds up to 106 characters; past that the page says so and
tells you to copy the address instead.

**It tells you whether an install button is even possible.** A phone only
offers one on https — or on `localhost`, which browsers count as secure. The
page states which case you are in rather than letting you hunt for a button
that is not there.

**It shows the one-tap button when the browser can supply it.** Where
`beforeinstallprompt` fired, **Install now** appears and calls the browser's own
prompt. Where it did not, the button is left off the page and the manual steps
are the path. On an iPhone, where that event never fires, the account-menu
entry says **Show me how** and opens this guide instead of doing nothing.

## The HTTPS rule, stated plainly

| Address | Install button | Offline shell |
| --- | --- | --- |
| `https://…` (Codespaces, or TLS at Apache) | yes | yes |
| `http://localhost` | yes — browsers exempt loopback | yes |
| `http://192.168.x.x` (a LAN demo) | **no** | **no** |

The third row is the one that surprises people. Every page still works on a
plain LAN address; only the installable, offline part is missing, because a
service worker refuses to register there. Two ways round it for a phone demo:

- **Use the Codespaces link.** It ends TLS at the edge, so phones see https and
  install normally. This is the route used for the group demo.
- **Give the address a real certificate.** Terminate TLS at Apache or at a
  reverse proxy in front of it. A self-signed certificate is rejected for
  service-worker registration by current browsers.

A phone also has to *reach* the machine. On a campus network, wired machines
are frequently isolated from wireless phones — that is a network rule, not a
system fault.

## Why the iPhone needed more than the steps

An iOS home-screen icon opens a Safari tab unless the page declares that it
runs standalone. `app/Views/layout.php` now carries `mobile-web-app-capable`,
`apple-mobile-web-app-capable`, `apple-mobile-web-app-status-bar-style` and a
sized `apple-touch-icon`, so the icon the guide tells you to create behaves like
the Android one: full screen, no address bar, no browser chrome.

iOS 16.4 is the release after which a home-screen app keeps its service worker.
On anything older the icon opens, but the offline copy does not survive. The
iPhone panel on the page says so rather than promising otherwise.

## The check that actually matters

The guide's third step is a thirty-second test, and it is the one worth running
on a placement site:

1. Open the installed app, sign in once.
2. Turn on **airplane mode**.
3. Reopen it. The workspace is still there, and the sync strip is badged to say
   the copy is the saved one.
4. Add a log book day, press **Save draft**.
5. Switch the network back on. **Send pending** clears the queue, or it drains
   on its own.

## If something does not behave

| Symptom | Cause |
| --- | --- |
| Phone cannot load the address | Phone and machine cannot reach each other — campus VLAN, or a firewall on the machine |
| No install button on Android | Plain http. **Add to Home screen** still exists, but it makes a bookmark, not an app |
| iPhone share sheet has no **Add to Home Screen** | Not Safari, or iOS older than 16.4 |
| App opens with an address bar | That icon is a bookmark shortcut. Delete it and repeat |
| Stale data after signing out | Signing out clears the saved pages on that device; sign out before handing a phone over |
| Edits stuck in the queue | **Settings → This device** shows what is waiting. Only clearing browser data loses it |

## What changed in the code

| File | Change |
| --- | --- |
| `app/routes.php` | public `GET install` route |
| `app/Controllers/AuthController.php` | `install()` plus `phoneAddress()`, `isSecure()`, `installReady()`, `platform()` |
| `app/Services/QrCode.php` | new — QR encoder, GF(256) and Reed–Solomon included |
| `app/Views/auth/install.php` | new — the guide |
| `app/Views/layout.php` | iOS standalone meta and touch icons; menu and footer links |
| `app/Views/settings/index.php`, `app/Views/auth/landing.php` | entry points |
| `public/assets/js/app.js` | `initInstallGuide()` — tabs, install button states, copy control; iOS-aware install box and iPhone-specific steps |
| `public/assets/css/app.css` | install guide sections, token-driven so they read on both the dark landing shell and the light workspace |
| `sw.js` | shell version bumped so an installed copy picks up the changed sheet |
