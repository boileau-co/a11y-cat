# A11y Cat

Lightweight WordPress accessibility plugin that fixes WCAG compliance issues for sites using the Divi page builder. Adds screen reader, keyboard navigation, and ARIA enhancements.

## Project Structure

```
a11y-cat.php                    # Main plugin file — hooks, enqueue, skip-to-content, viewport fix
assets/
  css/a11y-cat.css              # Compiled CSS (skip button, focus indicators, SR styles)
  js/a11y-cat.js                # Core JS fixes — blurb links, video keyboard, Gravity Forms
  js/a11y-nav.js                # Dropdown menu keyboard navigation
  js/aria-grande-links.js       # Link accessibility — PDF, external, image links
  scss/a11y-cat.scss            # SCSS source
lib/
  plugin-update-checker/        # GitHub auto-update library (YahnisElsts v5)
```

## Tech Stack

- **Backend:** PHP (WordPress hooks/actions)
- **Frontend:** JavaScript (jQuery, loaded by WordPress)
- **Styling:** SCSS
- **Required:** WordPress + Divi theme
- **Licensed plugins:** WordPress, ACF Pro, Gravity Forms, Divi, Divi Supreme Pro, WP-SCSS

## Conventions

- PHP functions use `cd_` prefix
- JavaScript wraps in `jQuery(function ($) { ... })` ready handler
- jQuery attribute selectors for DOM targeting (`:has()`, `[href$=".pdf"]`, `[target="_blank"]`)
- `!important` is used intentionally to override Divi's aggressive styles
- All fixes are non-invasive — DOM is modified after Divi renders
- ARIA attributes and labels follow WCAG 2.1 guidelines

## Installation & Updates

Install via GitHub repo (`Boileau-co/a11y-cat`) or copy to `/wp-content/plugins/a11y-cat/`. Auto-updates via Plugin Update Checker — create a GitHub release matching the version in `a11y-cat.php` header.

## Versioning

- Version is set in two places: the plugin header and `A11Y_CAT_VERSION` constant in `a11y-cat.php`
- Both must match and follow semver (e.g. `1.0.0`)
- Asset URLs include the version for cache busting

## No Build/Test Process

No npm, Composer, or build tools. SCSS source is in `assets/scss/`; compiled CSS is in `assets/css/`. Changes tested manually on WordPress + Divi.

## Terminology

- **"Project Notes"** = This CLAUDE.md file
- **"Archive Convo"** = Summarize the current conversation and append an entry to the Session Archive section below

## Workflow Preferences

- **Publishing changes:** Commit and push to GitHub (always confirm before pushing)
- **Conversation naming:** The first message in a new conversation is the conversation name, not a prompt. Acknowledge it as the session title and wait for the next message before taking any action.

## Session Archive

<!-- When "Archive Convo" is requested, append an entry using this format:

### [Date] - [Conversation Name/First Message]
**Topics covered:**
- Bullet list of what was discussed

**Decisions made:**
- Any choices, solutions, or approaches agreed upon

**Issues resolved:**
- Problems that were solved and how

**Dead ends:**
- Things we tried that didn't work and why (so we don't repeat them)

**Open items:**
- Anything left unfinished or to revisit next time

Include enough detail that a future conversation can understand the context without needing to read the original conversation.
-->
