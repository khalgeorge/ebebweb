# EBEB Butcher Training Centre — WordPress Admin Editing Guide

## Overview

The homepage is fully editable without touching code. Content is managed via **Advanced Custom Fields (ACF)** — available directly on the Home page edit screen in WordPress admin.

If ACF is not installed or disabled, the site falls back to built-in default content automatically. Nothing breaks.

---

## Editing Homepage Content

1. Log in to **WordPress Admin → Pages**
2. Open the **Home** page (set as the static front page)
3. Scroll below the page title — you'll see tabbed field groups for each section
4. Edit, save, and visit the front page to see changes live

### Available Tabs

| Tab | What You Can Edit |
|---|---|
| **Hero** | Headline, subtitle, buttons, hero image, 4 floating stats |
| **Trust Stats** | Section eyebrow/title/intro, 4 stats (value + label) |
| **Why Choose** | Section title, up to 4 feature cards (number, title, description) |
| **Programs** | Section title, full program list (title, level, duration, hours, cert, overview, image) |
| **Gallery Preview** | Section eyebrow and title only (images are pulled from the Media Library via the Gallery page) |
| **Career Stats** | Section title/intro, 4 career stats |
| **Testimonials** | Section title, unlimited testimonials (name, role, company, quote) |
| **Instructors** | Section title, up to 3 instructors (photo, name, specialization) |
| **FAQ** | Section title, unlimited FAQ items (question + answer) |
| **Final CTA** | Eyebrow, title, subtitle, both buttons |

---

## Fallback Priority (ACF → Customizer → Hardcoded)

For the **Final CTA** section specifically, the priority chain is:

1. ACF field (if ACF is active and field has a value)
2. WordPress Customizer → **EBEB Home Final CTA** section
3. Hardcoded default

For all other sections the chain is ACF → hardcoded default.

---

## WordPress Customizer (Secondary)

**Appearance → Customize** contains a subset of editable fields as a backup:

- **EBEB Home Hero** — hero text and buttons
- **EBEB Home Stats** — trust stats (value + label)
- **EBEB Home Final CTA** — CTA section
- **EBEB Footer Contact** — email, phone, hours, WhatsApp link

These Customizer fields are superseded by ACF when both have values.

---

## URL Fields

When entering URLs in button fields, enter the **full URL** (e.g. `https://yoursite.com/admissions`). Leave blank to use the built-in default path.

---

## Images

- **Hero image**: upload via the Hero tab image picker. Falls back to the remote stock photo if empty.
- **Program images**: upload per program in the Programs repeater. Falls back to gallery stock photos if empty.
- **Instructor photos**: upload per instructor in the Instructors repeater. Falls back to stock trainer photos if empty.

---

## Installing ACF (if not already active)

1. **Plugins → Add New** → search "Advanced Custom Fields"
2. Install and activate the free **ACF** plugin by WP Engine
3. Return to the Home page edit screen — the field tabs will appear automatically (registered in code, no import needed)

---

## Stats Counter Animation

The counter animation on stats strips reads the numeric portion of the Value field automatically. Enter values in display format (e.g. `1200+`, `98%`, `65+`) — the theme extracts the number for the animation.
