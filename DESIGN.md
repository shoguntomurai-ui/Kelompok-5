# TechCare Design System Architecture (`DESIGN.md`)

## 1. Visual Philosophy: Editorial Technical Workshop
TechCare presents a clean, authoritative, and minimalist editorial interface. It departs from typical noisy SaaS templates by prioritizing technical clarity, clear typography hierarchy, and tangible workshop credibility over decorative fluff.

## 2. Color Palette & Contrast Tokens (Light & Dark Mode)
- **Color Scheme Architecture:**
  - Uses `<meta name="color-scheme" content="light dark">` synced to `:root { color-scheme: light dark; }` and `light-dark()` CSS tokens (with `@media (prefers-color-scheme: dark)` fallbacks).
- **Backgrounds (Light / Dark):**
  - Canvas Primary (`--bg-white`): `#ffffff` / `#0f1319`
  - Canvas Elevated (`--bg-offwhite`): `#f7f8fa` / `#161b24`
  - Subtle Section Fill (`--bg-mist`): `#eef1f5` / `#1d2430`
  - Dark Charcoal (Footer / Admin Sidebar): `#14171c`
- **Text & Contrast (Light / Dark):**
  - Primary Text (`--text-primary`): `#1e2126` / `#f1f5f9` (WCAG AAA compliant)
  - Secondary Text (`--text-secondary`): `#454c59` / `#cbd5e1` (WCAG AA compliant, >= 7.5:1 ratio)
  - Muted Text & Meta (`--text-muted`): `#555d6e` / `#94a3b8` (strictly >= 4.5:1 WCAG AA compliant)
  - Inverted Text on Dark: `#f4f6f8`
- **Accents (Light / Dark):**
  - Primary Accent (`--accent-primary`): `#1a1d24` / `#e2e8f0`
  - Deep Slate Accent (`--accent-slate`): `#2b4c7e` / `#60a5fa` (used for category kickers and active highlights)
  - Focus Ring (`--accent-blue`): `#0284c7` / `#38bdf8` (with `2px` solid outline and `2px` offset)

## 3. Typography Hierarchy
- **Body Font:** `Instrument Sans`, `Inter`, -apple-system, sans-serif.
- **Monospace Font:** `JetBrains Mono`, monospace (used exclusively for booking codes e.g. `TC-2026-X`, hardware specs, error codes).
- **Headings:**
  - Light title weights (`font-weight: 300`) with strong anchors (`font-weight: 600` or `700`).
  - Balanced text wrap (`text-wrap: balance`).
  - Tight tracking on large headings (`-0.025em` to `-0.03em`).

## 4. UI Components & Micro-interactions
- **Buttons:** Sharp corners (`border-radius: 4px`), uppercase tracked text (`letter-spacing: 0.06em`), crisp borders, tactile hover transforms (`translateY(-1px)`).
- **Cards:** Clean single-pixel border, no glowing shadows, high-quality technical imagery or SVG diagrams.
- **Badges & Chips:** Subtle rectangular tags (`border-radius: 4px`), never oversized circular pill badges.
- **Focus Indicators:** Mandatory visible outline on all keyboard focusable elements (`outline: 2px solid #0284c7; outline-offset: 2px;`).
- **Transitions:** Explicitly scoped (`transform`, `opacity`, `background-color`, `border-color`, `box-shadow`) at `220ms cubic-bezier(0.22, 1, 0.36, 1)`. Never `transition: all`.

## 5. Voice & Tone
- Factual, professional, and transparent.
- Clear Indonesian phrasing suited for technical diagnostics and computer repairs.
- No superlative marketing claims or buzzwords.
