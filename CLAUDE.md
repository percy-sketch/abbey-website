# The Abbey at Pawleys Island website

This repository is the live website, theabbeypawleysisland.com. Before making any change, read and follow the `abbey-brand` skill (`.claude/skills/abbey-brand/`). Its `references/website.md` explains where everything lives and how to publish safely.

The essentials:

- **A push to `master` goes live within minutes** (GitHub Pages via `.github/workflows/deploy.yml`). Work on a branch. Build with `npm run build && vendor/bin/jigsaw build production`. Show the person the result, and merge only after they say yes.
- Site-wide details (service times, contact info, staff, pop-ups, menu, homepage slides) live in `config.php`. Change them there, not in page templates.
- Use the brand colors and fonts already defined in `tailwind.config.js` (`abbey-*` classes). Don't add new colors or fonts.
- The people who maintain this site are church staff, not programmers. Explain in plain words and never ask them to read code.
