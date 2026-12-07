---
name: "Toko Kusen Nur Jaya — Design System"
description: "Warm, modern, and trustworthy craftsmanship design system for PD. Nur Jaya custom wooden door and window frame (kusen) ordering and management platform."
---

## Overview

**Toko Kusen Nur Jaya** is a digital ordering and workshop management system for PD. Nur Jaya, a traditional wooden door and window frame (*kusen*) craftsman business. The interface bridges traditional woodworking warmth with modern digital clarity—designed specifically to be approachable and friction-free for both customers ordering custom frames and shop owners transitioning from manual WhatsApp-only workflows.

The visual direction pairs a deep espresso-wood navigation bar and rich teak-brown primary actions with a soft, warm cream canvas and crisp white product cards. Generous whitespace, clear tabular pricing, and friendly rounded-outline iconography create an immediate sense of reliability and craft.

## Colors

The palette is anchored in warm wood tones derived from teak and mahogany craftsmanship, balanced against soft cream backgrounds and deep charcoal text for high readability.

- **Primary & Brand Wood:** Rich teak brown (`#6E3609`) for primary CTAs and key interactive elements, paired with a deep espresso wood header (`#4A2C16`) and warm amber brand badge (`#EBC172`).
- **Surfaces:** Soft warm cream (`#FAF6EE`) for the page canvas, pure white (`#FFFFFF`) for elevated product and dashboard cards, and warm sand (`#F3E5DF`) for subtle dividers and secondary containers.
- **Status Semantics:** Clear, soft-tinted status pills for stock availability and order progress—emerald green for *Tersedia / Selesai / Siap Kirim*, warm amber for *Stok Terbatas / Menunggu Konfirmasi*, and muted crimson for *Habis / Ditolak*.

```yaml
colors:
  header-bg: "#4A2C16"
  on-header: "#FAF6EE"
  header-pill: "#704526"
  brand-amber: "#EBC172"
  on-brand-amber: "#311300"
  success: "#1B6E3A"
  on-success: "#FFFFFF"
  success-container: "#D6F0DF"
  on-success-container: "#124D28"
  warning: "#855200"
  on-warning: "#FFFFFF"
  warning-container: "#FCE8B2"
  on-warning-container: "#5C3800"
  neutral-badge: "#EFE8E0"
  on-neutral-badge: "#4E4540"
  light:
    primary: "#6E3609"
    on-primary: "#FFFFFF"
    primary-container: "#8B4D20"
    on-primary-container: "#FFFFFF"
    secondary: "#795742"
    on-secondary: "#FFFFFF"
    secondary-container: "#FFD1B6"
    on-secondary-container: "#452A18"
    tertiary: "#004C5D"
    on-tertiary: "#FFFFFF"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#8C0009"
    background: "#FAF6EE"
    on-background: "#211A16"
    surface: "#FAF6EE"
    surface-dim: "#E5D7D1"
    surface-bright: "#FFFFFF"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#FFFDF9"
    surface-container: "#F9EBE4"
    surface-container-high: "#F3E5DF"
    surface-container-highest: "#EEE0D9"
    on-surface: "#211A16"
    surface-variant: "#F5DED2"
    on-surface-variant: "#53443B"
    outline: "#867369"
    outline-variant: "#E2D5C8"
    inverse-surface: "#372F2B"
    inverse-on-surface: "#FCEEE7"
    shadow: "#211A16"
```

## Typography

A clean, modern sans-serif pairing balances approachable warmth with crisp legibility for pricing, dimensions, and order codes. **Red Hat Text** leads headings and card titles with geometric clarity, **Instrument Sans** handles body copy, form labels, and navigation, and **Source Code Pro** formats order IDs (`KSN-261115-7K3MP`) and dimensional measurements cleanly.

```yaml
typography:
  display-lg:
    fontFamily: "Red Hat Text"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Red Hat Text"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Red Hat Text"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Red Hat Text"
    fontSize: 20px
    fontWeight: 700
    lineHeight: 28px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Red Hat Text"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Instrument Sans"
    fontSize: 15px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  body-md:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Instrument Sans"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 18px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0px
  label-md:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.1px
  label-sm:
    fontFamily: "Instrument Sans"
    fontSize: 11px
    fontWeight: 600
    lineHeight: 14px
    letterSpacing: 0.2px
  mono-md:
    fontFamily: "Source Code Pro"
    fontSize: 13px
    fontWeight: 600
    lineHeight: 18px
    letterSpacing: 0px
```

## Layout & Spacing

Desktop screens use a centered fixed-max-width container (`1200px` max width) with `24px` horizontal page padding and a consistent `64px` top navigation bar. Product catalogs use a 4-column grid on desktop (`2-col` on tablet, `1-col` on mobile), while the Admin Dashboard pairs a 4-column KPI strip with an asymmetric `2:1` split below for recent orders and low-stock alerts. All spacing adheres to a `4px` / `8px` rhythmic scale.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 48px
  page-margin: 24px
```

## Elevation & Depth

Cards sit on pure white (`surface-container-lowest`) against the warm cream (`surface`) canvas, defined by a subtle `1px` warm sand outline (`outline-variant`) and a soft, diffused warm-tinted ambient shadow (`0 2px 8px rgba(33, 26, 22, 0.04)`). Interactive product cards lift slightly on hover without heavy drop shadows.

## Shapes

Consistent, approachable rounded corners soften the geometric structure of wooden frames: `12px` (`md`) for cards and panels, `8px` (`DEFAULT`) for buttons, inputs, and active navigation pills, and `9999px` (`full`) for status badges and notification counters.

```yaml
rounded:
  sm: 6px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 20px
  full: 9999px
```

## Motion & Micro-interaction

Interactions feel crisp and grounded like well-fitted joinery. Button hover states, card elevation shifts, and tab transitions respond within `150ms` using an ease-out curve. Nothing bounces or loops decoratively, and `prefers-reduced-motion` is respected.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

All interface copy is written in natural, polite, and direct **Bahasa Indonesia** suitable for Indonesian UMKM customers and workshop owners.

- **Tone of voice:** Warm, helpful, and straightforward—avoiding technical jargon (e.g., use *"Unggah Desain Sendiri"* instead of *"Upload Custom Asset"*).
- **Capitalisation:** Title Case for page headings, product names, and primary buttons (*"Pesan Desain Ini"*, *"Katalog Desain Kusen"*); Sentence case for subtitles, helper notes, and form descriptions.
- **Numbers & Currency:** Indonesian Rupiah format with dot thousand separators (`Rp 450.000/m²`), metric units (`cm`, `m²`, `unit`), and `tabular-nums` on all prices, metrics, and order codes.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
