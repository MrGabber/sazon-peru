---
name: "Sazón Perú — Warm Editorial Peruvian Heritage"
description: "An approachable, editorial, photography-driven design system for Sazón Perú, a family-owned Peruvian restaurant in Lawrence, Massachusetts (Est. 2018)."
---

## Overview

Sazón Perú's design system pairs contemporary editorial typography and generous warm-cream breathing room with subtle, grounded references to Peruvian culinary heritage. Rather than cold luxury fine dining, the interface feels like a welcoming family table: warm, authentic, bold yet unpretentious, and rich in personality.

Target audience includes local Lawrence and Merrimack Valley families, Peruvian-American regulars seeking the taste of home, and curious diners discovering Peruvian comfort food for the first time. Every layout prioritizes clear scannability, appetizing food photography, effortless menu browsing, and immediate access to directions and phone ordering.

## Colors

The palette is anchored by **Warm Cream** (`#FAF5EB`) for open editorial reading surfaces, **Primary Burgundy** (`#922C32`) for primary actions and brand focal points, and **Dark Charcoal** (`#211D1A`) for immersive cultural sections and the footer. **Terracotta** (`#BC6545`) and **Muted Gold** (`#C5A36A`) provide warm earthy and textile-inspired accents.

- **Primary (`#922C32`)**: Used for primary CTAs, active navigation indicators, and key brand moments. Paired with crisp white (`#FFFFFF`) text.
- **Surface (`#FAF5EB`)**: The dominant warm-cream canvas, paired with Dark Charcoal (`#211D1A`) text and warm taupe (`#615E57`) secondary copy.
- **Surface Dark (`#211D1A`)**: Used for immersive storytelling bands, the footer, and the lightbox viewer, paired with Warm Cream (`#FAF5EB`) text.
- **Terracotta (`#BC6545`) & Muted Gold (`#C5A36A`)**: Used sparingly for geometric textile borders, dish category accents, and heritage callouts.

```yaml
colors:
  primary: "#922C32"
  on-primary: "#FFFFFF"
  primary-container: "#FFEDEC"
  on-primary-container: "#410008"
  terracotta: "#BC6545"
  terracotta-deep: "#783115"
  muted-gold: "#C5A36A"
  surface: "#FAF5EB"
  on-surface: "#211D1A"
  on-surface-muted: "#615E57"
  surface-container-low: "#F5F0E6"
  surface-container: "#EFE9DC"
  surface-container-high: "#E7E2D8"
  surface-dark: "#211D1A"
  on-surface-dark: "#FAF5EB"
  on-surface-dark-muted: "#CAC6BD"
  outline: "#CAC6BD"
  outline-variant: "#E7E2D8"
```

## Typography

Editorial serif **Cormorant Garamond** brings warmth, literary grace, and heritage character to display headlines and dish titles, while **DM Sans** provides crisp, modern legibility for descriptions, prices, navigation, and mobile controls.

```yaml
typography:
  display-xl:
    fontFamily: "Cormorant Garamond"
    fontSize: 64px
    fontWeight: 600
    lineHeight: 68px
    letterSpacing: -1px
  display-xl-mobile:
    fontFamily: "Cormorant Garamond"
    fontSize: 32px
    fontWeight: 600
    lineHeight: 38px
    letterSpacing: -0.5px
  display-lg:
    fontFamily: "Cormorant Garamond"
    fontSize: 48px
    fontWeight: 600
    lineHeight: 54px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Cormorant Garamond"
    fontSize: 28px
    fontWeight: 600
    lineHeight: 34px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Cormorant Garamond"
    fontSize: 36px
    fontWeight: 600
    lineHeight: 42px
    letterSpacing: -0.25px
  headline-lg-mobile:
    fontFamily: "Cormorant Garamond"
    fontSize: 26px
    fontWeight: 600
    lineHeight: 32px
    letterSpacing: -0.2px
  headline-md:
    fontFamily: "Cormorant Garamond"
    fontSize: 28px
    fontWeight: 600
    lineHeight: 34px
    letterSpacing: 0px
  headline-sm:
    fontFamily: "Cormorant Garamond"
    fontSize: 22px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-lg:
    fontFamily: "DM Sans"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "DM Sans"
    fontSize: 16px
    fontWeight: 500
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "DM Sans"
    fontSize: 18px
    fontWeight: 400
    lineHeight: 28px
    letterSpacing: 0px
  body-md:
    fontFamily: "DM Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-sm:
    fontFamily: "DM Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0px
  label-lg:
    fontFamily: "DM Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.2px
  label-md:
    fontFamily: "DM Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.8px
  label-sm:
    fontFamily: "DM Sans"
    fontSize: 11px
    fontWeight: 600
    lineHeight: 14px
    letterSpacing: 1px
```

## Layout & Spacing

The desktop layout uses a **12-column grid** inside a centered `1280px` max-width container with generous `64px`–`96px` vertical section rhythm and `48px` horizontal page padding. Mobile layouts (`390px`) are designed independently with `20px` horizontal gutters, thumb-friendly full-width or two-up actions, and a sticky bottom action bar (`Menu`, `Directions`, `Call`) so essential visitor actions are always one tap away.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section-sm: 48px
  section-lg: 80px
  page-margin: 24px
```

## Elevation & Depth

Depth is achieved primarily through **tonal surface shifts** (`surface` → `surface-container-low` → `surface-container`) and crisp `1px` hairline rules (`outline-variant`), rather than heavy drop shadows. Photography sits clean and unencumbered; subtle warm-tinted elevation is reserved only for sticky navigation bars and floating modal/lightbox surfaces.

## Shapes

Corner radii are restrained and architectural—`4px` (`sm`) for editorial photography frames and inputs, `8px` (`DEFAULT`) for cards and buttons, and `9999px` (`full`) for language pills and category filter chips.

```yaml
rounded:
  none: 0px
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  full: 9999px
```

## Motion & Micro-interaction

Interactions are warm, deliberate, and unhurried—never flashy. Hover states on editorial cards and links respond smoothly, sticky headers transition cleanly, and all animations respect `prefers-reduced-motion: reduce`.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 300ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 200ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Tone**: Warm, hospitable, proud of Peruvian culinary roots, and plain-spoken. Never pretentious or overly formal.
- **Capitalisation**: Title case for primary navigation and section headlines; sentence case for descriptions and secondary labels.
- **Bilingual authenticity**: Dish titles appear in traditional Spanish (*Lomo Saltado*, *Ceviche Clásico*, *Ají de Gallina*, *Jalea Mixta*, *Leche de Tigre*) with clear English or Spanish descriptions controlled by the EN/ES switcher.
- **Factual integrity**: Never invent unverified prices, hours, or customer reviews; mark any unverified operational details clearly as placeholders.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Searchbar** → `@components/searchbar.html` — `searchbar-standard`, `searchbar-with-suggestions`
- **Tabs** → `@components/tabs.html` — `tabs-horizontal`, `tabs-with-icon`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
