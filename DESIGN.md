# DESIGN.md: Wastra (Sistem Informasi Penyewaan Baju Adat)

## Design Read
Reading this as: operational web application (admin & catalog management) for a traditional Nusantara attire rental studio ("Wastra"), in a warm archival batik-paper editorial style, dial **ENERGY 2 / RHYTHM 2 / MOTION 1**.

## Identity & Mood
- **Product name:** Wastra (Sistem Informasi Penyewaan Baju Adat)
- **Visual character:** Warm archival ledger inspired by Javanese sogan batik and woven songket textiles. Calm, trustworthy, and practical for daily studio operations (cataloging attire, recording rentals, calculating late fees, and printing receipts).
- **Theme decision (R-21):** Fixed warm parchment light mode by brand identity (sogan paper ledger); dark mode is not shipped because the light warm-paper aesthetic is the core identity requested by the owner ("krem, cokelat sogan, aksen emas").

## Dials
- **ENERGY: 2 (Balanced)** Clear typographic hierarchy with warm editorial serif titles and crisp operational tables.
- **RHYTHM: 2 (Consistent with deliberate breaks)** Asymmetric 2-column desktop workbench (form + live register), distinct summary strip on Dashboard, and full-width print-ready receipt layout.
- **MOTION: 1 (Calm)** Hover/focus state transitions and modal open/close transitions only; all non-essential transitions disabled under `prefers-reduced-motion: reduce`.

## Color Palette (2 core + 1 accent + neutrals)
- **Core 1 (Warm Parchment / Base):** `#F7F2E8` (page canvas), `#FFFDF8` (elevated paper cards)
- **Core 2 (Sogan Brown / Structure & Ink):** `#2B1B12` (navigation rail), `#4A2C1D` (primary actions), `#351E13` (primary hover), `#231812` (primary ink), `#5A4537` (secondary ink)
- **Accent (Burnished Gold / Key Focus):** `#B58428` (double-rule identity motif & focus accent), `#7C5810` (high-contrast text accent on light surfaces), `#E5CFA7` (warm gold text on dark sogan rail)
- **Functional Status Colors (paired with text labels, never color alone):**
  - Available / Returned: `#1F5A3D` on `#E8F4ED`
  - Rented / Active: `#7A4B0C` on `#FDF3E1`
  - Late / Danger: `#8B261D` on `#FBECEB`

## Typography
- **Display & Section Headings:** `'Cormorant Garamond', Georgia, 'Times New Roman', serif` (gives traditional Nusantara editorial authority while remaining readable at fluid sizes).
- **UI, Forms, and Tables:** `'Plus Jakarta Sans', 'Segoe UI', system-ui, sans-serif` (clean Indonesian humanist sans-serif designed for crisp legibility in forms and numeric tables, with `font-variant-numeric: tabular-nums` on Rupiah values).

## Identity Motif & Radii
- **Identity Motif:** Double-hairline woven rule (`3px solid` burnished gold over `1px solid` sogan border) marking the studio header and official printable rental receipt.
- **Border Radius Scale:** `4px` on inputs and compact badges, `8px` on buttons, `10px` on cards and dialogs (deliberate variation; no universal pill shapes).
