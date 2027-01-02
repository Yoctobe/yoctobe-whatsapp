# Yoctobe WhatsApp

A WhatsApp panel for WordPress that is built to convert. The site asks the visitor what they need, and WhatsApp opens with the message already written and a reference code. The assistant on the business number reads the code, so it knows the site, the request, the language and the page before the first reply.

- **Intent buttons, not a blank chat.** Up to five buttons, for example "Book a free demo", "Get pricing", "Ask an expert". The first one is the main one.
- **Reference code in every message**, for example `(ref PM-DEMO-FR-128)`.
- **English and French**, chosen from the page language (Polylang, WPML or the site language).
- **Opens by itself at the right moment**: after 50% scroll on pages, or when a desktop visitor is about to leave. Once per visit, never after the visitor closes it. On phones a small prompt appears instead of the whole panel.
- **QR code on desktop**, to continue on a phone.
- **Block under blog posts** and a shortcode for buttons inside content.
- **Voice agent** in the panel, when its address is set: the visitor leaves a name and email address, then talks on the page or calls on WhatsApp.
- **Next free slot** in the panel, when a slots address is set.
- **Google Analytics events**, and an optional click log for matching bookings to pages and campaigns.
- **Stays out of the way of other buttons.** When a back-to-top button or a phone toolbar sits in the same corner, the launcher moves just above it.
- **Your own launcher icon**, shown as it is and never recoloured, inside the coloured button or alone.
- **One plugin for every site**, with presets for Yoctobe, Promed HIS, Prolab LIS and BlackFlow.
- Small: about 4.5 KB of script and 3 KB of styles, compressed. No jQuery, no outside service. The QR script (8 KB) loads only on desktop, when the panel opens.
- Every button is a plain WhatsApp link, so it still works when scripts are delayed or blocked.

## Setting up

1. Install and activate. The preset that matches the site's address is loaded.
2. Open **Settings > WhatsApp panel** and enter the WhatsApp number with its country code. Nothing shows on the site until a number is saved.
3. Check the buttons, texts and colours, then save.

Saving clears the page cache (WP Super Cache, WP Rocket, LiteSpeed Cache, W3 Total Cache, WP Fastest Cache, SiteGround), so visitors see the change at once.

### The WhatsApp logo

The plugin ships a plain chat bubble. To show the official WhatsApp logo, download it from Meta's WhatsApp brand page, upload it to the media library and paste its address under **Launcher icon**. Meta's guidelines ask for their own files, unmodified, which is why the logo is not part of this repository.

## Reference code

Each message ends with `(ref SITE-BUTTON-LANGUAGE-PAGE)`:

| Part | Example | Meaning |
| --- | --- | --- |
| Site | `PM` | Site code from the settings (`YB`, `PM`, `PL`, `BF`) |
| Button | `DEMO` | Key of the button the visitor chose |
| Language | `FR` | `EN` or `FR` |
| Page | `128` | WordPress number of the page or post, `0` on lists and the blog index |
| Extra | `Q` or `K3F9` | Optional. `Q` means the QR code was scanned. Four characters are a click number, added when a click log address is set |

Pattern for the assistant:

```
\(ref ([A-Z0-9]{2,6})-([A-Z0-9]{1,12})-(EN|FR)-(\d+)(?:-([A-Z0-9]{1,4}))?\)
```

When the visitor taps the free slot, the message also carries it, for example `Preferred time: Tue 5 Jan, 10:00 (Europe/London).`

## In content

- `[yoctobe_whatsapp]` shows the block with every button. `title` and `text` replace its two lines.
- `[yoctobe_whatsapp intent="DEMO" label="Book my demo"]` shows one button.
- Any link or menu item that points to `#whatsapp` opens the panel, and one to `#talk` opens it on the voice agent.

## Measuring

Google Analytics (or the data layer) receives:

- `whatsapp_open` with `trigger` (`click`, `scroll`, `exit`, `time`, `teaser`, `link`)
- `whatsapp_click` with `intent`, `ref`, `placement` (`panel`, `post`, `shortcode`, and the same with `-slot`) and `language`
- `whatsapp_talk` with `step` (`open`, `here`, `call`) and `language`. No name, email or phone is ever sent to it
- `whatsapp_teaser` when the phone prompt is shown

Mark `whatsapp_click` as a key event to count conversions. The page also fires `ywa:open`, `ywa:click`, `ywa:talk` and `ywa:teaser` for other scripts.

## Voice agent

Under **Settings > WhatsApp panel > Voice agent**:

- **Agent address**: in Rayan BI, open the voice agent and copy the line under "Or share its address". Change it at any time. Empty hides the button.
- **Form for the details**, English and French: the address of a Rayan BI form without captcha, whose questions have the keys `first_name`, `email` and `phone`. With no form, the agent opens without asking for details.
- **WhatsApp call**: a second button calls the agent on the panel's WhatsApp number, which must accept calls. WhatsApp opens call links on phones only, so a desktop visitor gets a QR code.
- **Privacy policy**: linked under the form.

The form and the agent are opened with the same `visitor` number, so Rayan BI links the conversation to the contact and the agent knows the name. When Rayan BI's `site.js` is on the site, its visitor number is reused. Otherwise a new one is made for each talk and is not stored. Closing the panel or going back ends the talk; a click elsewhere on the page does not.

Themes and security plugins often send `Permissions-Policy: microphone=()`, which silences the agent. When an agent address is set, the plugin rewrites that one directive to allow this site and the agent's address, and leaves the rest of the header alone. If the web server itself adds the header, change it there.

## Optional addresses

**Free slots address.** A `GET` address that answers JSON, with CORS allowed for the site:

```json
{ "slots": ["2027-01-05T10:00:00Z", "2027-01-05T14:30:00Z"] }
```

The panel shows the first slot that is at least 15 minutes away, in the visitor's own time zone. `{"next":"..."}` works too.

**Click log address.** Each click is sent as a `POST` with a `text/plain` body holding JSON:

```json
{ "ref": "PM-DEMO-FR-128-K3F9", "click": "K3F9", "intent": "DEMO", "lang": "fr", "site": "promedhis.com", "page": 128, "path": "/fr/tarifs/", "placement": "panel", "slot": null, "utm": { "source": "linkedin", "campaign": "demo-fr" }, "from": "https://www.google.com", "at": "2027-01-04T09:12:44.000Z" }
```

The four characters at the end of the code are also in the WhatsApp message, so the service behind the number can match a booking to its click, page and campaign. Nothing is sent when this address is empty. If you use it, say so in the site's privacy policy.

## Settings from an assistant

On WordPress 6.9 and later the plugin registers two abilities, for administrators only:

- `yoctobe-whatsapp/get-settings` returns the saved settings, the built-in texts and the preset names.
- `yoctobe-whatsapp/update-settings` takes `{"settings": {...}}` with only the keys to change, and an optional `"preset"`. It runs the same checks as the settings page and clears the page cache. With no input it only clears the cache.

## For developers

- `ywa_show` filter: return `false` to hide everything on a request.
- `ywa_lang` filter: return `en` or `fr`.
- `ywa_purge_cache` action: runs whenever the plugin clears page caches, for a cache it does not know.
- With `SCRIPT_DEBUG` on, the site loads `assets/chat.js` instead of `assets/chat.min.js`.

## Releasing

Sites check `main` once an hour and install a higher version by themselves. **Whatever is on `main` goes live.**

1. Change `assets/chat.js`, then rebuild: `npx terser assets/chat.js -c -m -o assets/chat.min.js`.
2. Raise the version in `yoctobe-whatsapp.php`, in both places.
3. Push to `main`. To skip the wait, open `/wp-json/ywa/v1/update` on a site.

## Licence

GPLv2 or later. The QR code is drawn with [qrcode-generator](https://github.com/kazuhikoarase/qrcode-generator) by Kazuhiko Arase, MIT licence, kept in `assets/qr.js`. WhatsApp is a trademark of its owner; this plugin is not made or endorsed by WhatsApp, and it ships a plain chat bubble instead of their logo.
