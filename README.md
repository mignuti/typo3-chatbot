# Mignuti Chatbot for TYPO3

Adds the [Mignuti Chatbot](https://chatbot.mignuti.com/en/typo3) widget to every page of your TYPO3
site — an AI chatbot trained on your own content. No Fluid template editing: the extension ships a
**site set** (TYPO3 13.1+) and a **static TypoScript template** (all supported versions).

Supported: TYPO3 11.5, 12.4, 13.4 and 14.3. You need a Mignuti Chatbot account for the project ID
and secret.

## Install

**Composer**

```bash
composer require mignuti/typo3-chatbot
vendor/bin/typo3 extension:setup
```

**Classic mode (Extension Manager):** download
[mignuti_chatbot.zip](https://chatbot.mignuti.com/downloads/mignuti_chatbot.zip) and keep the file
name. In TYPO3 12 and 13, first switch off `automaticInstallation` under Admin Tools → Settings →
Extension Configuration → extensionmanager — otherwise the Extension Manager aborts the upload of
any new extension with "Extension … is not available". Then Admin Tools → Extensions → Upload
Extension, and activate it in the list.

## Set up — use one of the two ways

**Site built on site sets** (default for new TYPO3 14 sites, no TypoScript record on the root page):
Site Management → Sites → edit the site → Sets → add **Mignuti Chatbot**, then fill in the values
under Site Management → Settings → **Mignuti Chatbot**.

**Site with a TypoScript record on the root page** (always on TYPO3 11/12, common on 13): include
**Mignuti Chatbot (mignuti_chatbot)** in that record (Advanced Options), then fill in the values in
the Constant Editor → **Mignuti Chatbot**. A root TypoScript record stops site-set TypoScript from
loading, so do not use both.

| Setting                  | Required | Notes                                              |
| ------------------------ | -------- | -------------------------------------------------- |
| Project ID (`prj_…`)     | yes      | Mignuti admin → Embed. Nothing renders without it. |
| Secret (`sec_…`)         | yes      | Domain-bound, safe to ship on the page.            |
| Consent mode             | —        | `pending` (default) or `granted`.                  |
| Accent color             | —        | Optional hex, overrides the admin setting.         |
| Hide for logged-in users | —        | Skip the widget for logged-in frontend users.      |

Clear the TYPO3 caches afterwards and allow your domain in the Mignuti admin under Embed → Allowed
domains.

In `pending` mode the widget waits until your cookie banner calls
`window.MignutiChatbot.setConsent("granted")`.

## How it works

The TypoScript appends one `<script src="https://widget.mignuti.com/v1.js" …>` tag to
`page.footerData`. No PHP runs in the frontend, no database tables are added.

## Support

Documentation: <https://chatbot.mignuti.com/en/typo3> · Issues:
<https://github.com/mignuti/typo3-chatbot/issues>

License: GPL-2.0-or-later. Published by Mignuti Media.
