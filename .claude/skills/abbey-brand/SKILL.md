---
name: abbey-brand
description: Brand and communication standards for The Abbey at Pawleys Island (an Anglican church), plus how to safely update its website (the percy-sketch/abbey-website Jigsaw site on GitHub Pages). Use this skill for anything that will carry The Abbey's name or look - website edits of any size (a new page, staff bio, seasonal pop-up, service-time change, menu item, photo), Waypoints Weekly newsletters, Constant Contact emails, Canva graphics, social posts, bulletins, signage, letters, or event announcements - even when the request doesn't say "brand", and whenever someone asks how something should look, sound, or be worded for The Abbey.
---

# The Abbey brand

The Abbey at Pawleys Island is an Ancient-Future Anglican church, rooted in Scripture, the Sacraments and the Spirit. Everything it publishes should feel warm, unhurried, reverent and welcoming: a pilgrim's guidebook more than a corporate brochure. These standards come from **The Abbey Brand Guide.pdf** and the existing website, which was built from it. When this file and the brand guide disagree, the guide wins. Tell the person what the conflict is so it can be fixed here.

Who uses this: the Creative Communications Guide (Shana Grugan) and other staff, often while Percy Strickland (Assistant Rector, who set up the site) is away. Assume the person is not a programmer. Explain things in plain words, show them the result, and never make them read code to approve a change.

## What to read for the task

- **Any website change** → read `references/website.md` first. It covers where things live, the common edits, and the safe way to publish. A push to `master` goes live on theabbeypawleysisland.com within minutes, so the publish steps matter.
- **Writing words** (web copy, emails, social, letters) → read `references/voice.md`.
- **Graphics** (Canva, flyers, slides) → the colors, fonts and logos below are enough.

## Colors

| Name | Hex | Role | Typical use |
| --- | --- | --- | --- |
| Abbey Green | `#3c5b3b` | Primary | Buttons, links, announcement bar, accents |
| Midnight Prayer | `#00264d` | Primary | Body text and headings, dark backgrounds |
| Pilgrim Sage | `#8b9576` | Primary | Secondary text, soft accents |
| Parchment | `#d4c4ab` | Primary | Backgrounds (often at 10–40% tint), borders, panels |
| Muted Teal | `#638480` | Accent | Occasional accent |
| Ochre Gold | `#b69564` | Accent | Occasional accent, seasonal warmth |
| Walnut Brown | `#664629` | Accent | Occasional accent |
| Manuscript Red | `#d22532` | Use sparingly | A single highlight at most; never large areas or body text |

On the website these are the Tailwind classes `abbey-green`, `abbey-midnight`, `abbey-sage`, `abbey-parchment`, `abbey-teal`, `abbey-gold`, `abbey-walnut` and `abbey-red` (for example `text-abbey-green`, `bg-abbey-parchment/40`). Use those names, never raw hex values in page code, so the palette stays changeable in one place (`tailwind.config.js`).

Default pairing: Midnight text on a light Parchment background, with Abbey Green for actions. White text goes only on Abbey Green, Midnight or dark photos.

## Typography

| Brand guide font | Role | Website substitute | Website class |
| --- | --- | --- | --- |
| Garamond Regular | Headings, body, quotes | EB Garamond | `font-serif` (the default) |
| Avenir Regular | Subheadings, captions, buttons, labels | Jost | `font-sans` |
| Ellume | Special display font, social and poster headlines only, sparingly | Cormorant Garamond (placeholder) | `font-display` |

In Canva and print, use the real fonts if the brand kit has them (Garamond, Avenir, Ellume), otherwise the substitutes above. Sans-serif labels and buttons are usually uppercase with slight letter spacing. Headings stay in Garamond, in sentence or title case, never all caps.

## Logos

All logo files are in `source/assets/images/` in the website repository.

| File | Use on |
| --- | --- |
| `abbey-logo-full-color.png` | Light backgrounds (the default) |
| `abbey-logo-white.png` | Dark backgrounds and photos |
| `abbey-logo-monochrome-green.png` | One-color uses, subtle placements |
| `abbey-logomark.png` | The knot mark alone: favicon, small spaces, section ornaments |
| `abbey-kids-logo.png`, `yabbey-logo.png`, `provision-logo.png` | Only for Abbey Kids, Yabbey (youth) and the Provision capital campaign |

Use the files as they are. Don't recolor, stretch, crop, add effects or rebuild the logo from text. Give it clear space around it. The brand guide also has hand-drawn icons (dove, chalice, Bible, hill, compass) and vine ornaments. Several are already in `source/assets/images/` (`icon-*.png`, `*-vine.png`, `welcome-compass.png`). Prefer those over stock icons.

## Names and essentials

- **The Abbey at Pawleys Island** on first mention, then **The Abbey**, with a capital T in mid-sentence too.
- Address: 46 Gathering Lane, Pawleys Island, SC 29585 · Phone: 843.314.0277 · info@theabbeypawleysisland.com
- Sunday services: 10:30 AM worship and 4 PM Family Worship. Check `config.php` for the current wording, because seasonal breaks change it.
- Staff titles use "Guide" (Care Ministry Guide, Creative Communications Guide). Copy titles exactly from `config.php`'s `staff` list.
- Giving and the "My Abbey" member portal are on OnRealm. Link out, never collect payment or personal data on the site.
- Newsletter: **Waypoints Weekly**. Youth: **Yabbey** (Instagram @yabbeypi). Children: **Abbey Kids**.

## Before you finish

Before you call any piece done, check it against this list. Say what you checked.

1. Colors and fonts come from the tables above, with red used once at most.
2. The right logo variant for the background, unaltered.
3. Names, times, address and titles match the essentials above and `config.php`.
4. The wording sounds like `references/voice.md`: warm, plain, inviting, with no hype.
5. Every image has real alt text, or `alt=""` if it's purely decorative.
6. For the website: it built, you looked at it, and the person approved it before it reached `master` (see `references/website.md`).
