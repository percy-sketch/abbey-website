# Updating theabbeypawleysisland.com

The site is a static site built with [Jigsaw](https://jigsaw.tighten.com), a PHP site generator using Blade templates and Tailwind CSS. It lives in the GitHub repository `percy-sketch/abbey-website`.

**Anything pushed to `master` is live.** `.github/workflows/deploy.yml` builds the site and publishes it to GitHub Pages on every push to `master`. It usually takes 2–10 minutes, sometimes up to 30. So all work happens on a branch, and only reaches `master` after the person has seen it and said yes.

## Where things live

| To change… | Edit |
| --- | --- |
| Service times, address, phone, emails, social and giving links | `config.php` → `service`, `contact`, `links` |
| A temporary service change (e.g. Family Worship on break) | `config.php` → `familyWorshipBreak`. It reverts on its own on the `ends` date. |
| Homepage seasonal pop-up (Christmas Eve, Easter…) | `config.php` → `seasonalPopups`. Add an entry with a new `id`, `start`/`end` dates (Eastern, inclusive), image in `source/assets/images/seasonal/`, `alt`, optional `caption`, `note`, `button` + `url`. It disappears on its own after `end`. |
| Staff members, bios, titles, photos | `config.php` → `staff` (photo file `staff-<lastname>.jpg` in `source/assets/images/`) |
| Homepage carousel slides | `config.php` → `heroSlides`. The comments there explain `position`, `title`, `titleAt`, `fit`. |
| The three homepage cards | `config.php` → `featureCards` |
| Homepage intro video | `config.php` → `introVideo` (YouTube ID) |
| Menu | `config.php` → `navigation`. `'featured' => true` outlines an item in Abbey Green. |
| Text on a page | `source/<page>.blade.php` (e.g. `source/give.blade.php`) |
| Green "Join us Sundays" bar, footer, menu, pop-up layout | `source/_partials/` |
| Overall page frame | `source/_layouts/master.blade.php`. `page.blade.php` is the standard text page. |
| Colors and fonts | `tailwind.config.js`. Change only if the brand guide changes. |

These update themselves, so there's nothing to edit: the **Latest News** page pulls Waypoints Weekly from Constant Contact's archive (in Constant Contact: Campaigns > Sent > … > Add to archive). The **Calendar** shows the public Google Calendar. The homepage and **Live Stream** page always show the newest YouTube stream.

Note: the README's "Adding a new sermon" section is out of date. Sermon pages were removed. And the live branch is `master`, not `main`.

## Common patterns

**A simple new text page.** Create `source/<url-name>.blade.php`:

```blade
---
extends: _layouts.page
section: body
title: Page Title
description: One sentence for search engines and link previews.
---

@section('body')
<p class="lead">Opening sentence that says what this page is for.</p>

<h2>Section heading</h2>
<p>Body text…</p>

<p class="not-prose">
  <a href="{{ $page->baseUrl }}contact" class="btn">Get in Touch</a>
</p>
@endsection
```

It appears at `/<url-name>`. It's not in the menu until you add it to `navigation` in `config.php`. Ask whether it should be. For richer layouts, copy the structure of a similar existing page (`who-we-are`, `abbey-kids`, `provision`) rather than inventing new styles.

**Styling rules:**
- Use the `abbey-*` color classes and the existing components: `.btn` (green button), `.btn-outline` (on dark backgrounds), `.section-heading`, `prose` text.
- Use `{{ $page->baseUrl }}` before internal links and images.
- Use `{{ $page->contact['email'] }}` and similar for contact details and times, so they stay in one place.
- Use rounded corners (`rounded-xl` or `rounded-2xl`) and Parchment borders for cards, matching what's there.
- Check that it reads well on phones (`md:` classes for larger screens).

**Images:**
- Photos are `.jpg`; logos and transparent art are `.png`. Save them in `source/assets/images/` (seasonal art goes in `seasonal/`).
- Use descriptive lowercase names (`youth-beach-retreat.jpg`).
- Resize to about 2000 px wide at most, and aim for under ~500 KB.
- Every image needs `alt` text describing what's in it. Use `alt=""` for decorative ornaments. Don't name children.

**Embeds:** YouTube uses `youtube-nocookie.com/embed/<id>`, as on the homepage. Forms go to an outside service (the site can't process forms), and payments go through OnRealm.

## Safe publishing (follow every time)

1. **Start fresh.** `git checkout master && git pull`, then `git checkout -b update/<short-description>`.
2. **Make the change.** Keep it to what was asked.
3. **Build it.** The first time in a session, run `composer install` and `npm ci`. Then run `npm run build && vendor/bin/jigsaw build production`. It should end with "Site built successfully!". If it fails, fix it before going further.
4. **Look at it.** Serve the build (`php -S localhost:8000 -t build_production` in the background) and take screenshots of each changed page at desktop width (1280 px) and phone width (390 px), using Playwright if it's available. Show the screenshots to the person and check them against the brand checklist in `SKILL.md`. If you can't take screenshots, describe exactly what changed and where.
5. **Get a clear yes.** Say in plain words what will go live, for example: "This adds the Easter pop-up to the homepage from March 22 to April 5. OK to publish?" Wait for approval.
6. **Publish.** Commit with a plain-English message in the site's style, `Area: what changed` (e.g. `Homepage: Easter pop-up (Mar 22–Apr 5)`, `Our Team: update Kasey's bio`). Push the branch, open a pull request so there's a record, then merge it into `master`.
7. **Confirm it's live.** Watch the "Build and deploy to GitHub Pages" run in the repository's Actions (e.g. `gh run watch`). When it finishes, check the change on https://www.theabbeypawleysisland.com and tell the person.

**Undo:** If something goes wrong after publishing, `git revert <commit>` on `master` and push. The site returns to the previous version on the next deploy. Explain what happened and that the old version is back.

Never force-push to `master`, delete branches you didn't create, or change `.github/workflows/`, `tailwind.config.js` or the site’s custom-domain settings without asking the person first.
