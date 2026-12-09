# Physiora — Physiotherapy & Rehab WordPress Theme

- Author: Nour El Houda Bouajila (https://nour-hb.vercel.app/)
- Version: 1.0.0 | License: GNU General Public License v2 or later
- Requires WordPress 6.0+, PHP 7.4+
- Niche: physiotherapy and rehab clinics (sports physio, pain, post-surgical, vestibular, concussion, pelvic health, paediatric, dry needling, telehealth)
- Demo clinic (fictional): Physiora Physiotherapy & Rehab, 245 James Street South, Hamilton, ON L8P 3B5 — (905) 555 0148, hello@physiora.ca

## Pages and sections (single-page app, same structure as the Quinte Smiles theme)

Hero with booking CTA, live open-hours status and photo collage slider; quick facts (hours, acute injury help, location); About with animated counters; care philosophy panel; why choose us bento grid; **Find your care path quiz** (3 questions, recommends a service); Services (10 services, filter tabs, detail modal with price and duration); How it works (4-step first visit); Pricing and insurance (direct billing, WSIB, MVA); Booking form (3 steps, opens the visitor email app prefilled); Location band; Team (4 physiotherapists); Testimonials rotator; FAQ; Gallery with filters; Contact with a second booking form; footer.

## What is advanced and modern about this theme

- Interactive care path quiz that recommends a service from the visitor answers, with a result card and one-click booking.
- JS-rendered services grid with category filters and a detail modal for every service.
- Live open/closed status computed from real clinic hours, in the notice bar.
- Light theme as default with a saved dark mode toggle (localStorage), plus reduced-motion support.
- Draggable photo collage slider, animated counters, scroll reveal, parallax images, sticky pill header with services mega dropdown and mobile menu.
- SEO: meta and Open Graph tags, Physiotherapy/MedicalClinic JSON-LD with services, FAQPage JSON-LD, semantic headings.
- Self-contained icons: Lucide is vendored in assets/lucide.min.js, so the theme has no icon CDN dependency. Google Fonts (Sora, Inter, Source Serif 4) load from Google Fonts.

## Palette and fonts

- Deep teal #083a3d, teal #0f5f5c, bright teal #14a098, deep navy #10233f, aqua #c9ecec, warm coral #ff6f59, warm sand #f6efe6.
- Headings: Sora. Body: Inter. Accent italics: Source Serif 4.

## How to install

1. In WordPress go to Appearance > Themes > Add New > Upload Theme.
2. Upload `physiora-theme.zip`, then Activate.
3. Set the front page to use the theme template (the demo renders from `front-page.php` / `index.php`).
4. Replace the demo clinic details (name, address, phone, email, hours) in `index.php` and the JSON-LD block with the real clinic details. The booking forms open the visitor email app addressed to `hello@physiora.ca`; change that address in the two `mailto:` lines in the script at the end of `index.php`.
5. To change photos, replace files in `assets/` keeping the same filenames.

## Files

- `index.php` — the full demo (head, styles, all sections, scripts), 1386 lines
- `front-page.php` — renders the demo via `get_template_part('index')`
- `functions.php` — theme setup, menus, custom logo, post thumbnails, stylesheet enqueue
- `style.css` — theme header (styles are inlined in `index.php`, same pattern as Quinte Smiles)
- `theme.json` — colour palette and fonts
- `screenshot.png` — 1200x900 real render of the theme
- `assets/` — 20 generated photos (hero, services, team, gallery), logo, favicon, vendored Lucide icons
- `screenshots/` — 6 real rendered UI screenshots (hero, services, quiz, team, booking, about)

## Demo content note

All clinic details, team members, prices, testimonials and reviews are fictional demo content created for this theme. Replace them with the real clinic information before publishing a live site.
