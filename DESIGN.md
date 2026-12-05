# DESIGN.md — Jam Masjid Admin Portal

## Identity & Mood
- **Product:** Jam Masjid Digital Signage Admin Portal
- **Audience:** Takmir & pengurus masjid (non-technical daily operators on desktop, tablet, and mobile)
- **Mood:** Tenang & Hangat — rapi seperti buku panduan modern, fokus pada kejelasan jadwal ibadah dan pengaturan layar tanpa distraksi.
- **Design Read:** Mosque digital-signage admin portal for takmir/pengurus masjid, in a calm warm Deep Blue + Stone editorial handbook style, dial `ENERGY 1 / RHYTHM 2 / MOTION 1`.

## Dials
- **ENERGY:** 1 (Calm)
- **RHYTHM:** 2 (Consistent with intentional breaks between operational summary and live preview)
- **MOTION:** 1 (Hover and focus transitions only; no perpetual pulse or decorative loops)

## Color Tokens (WCAG AA Verified)
- **Light Mode:**
  - Canvas: `stone-50` (`#fafaf9`)
  - Surface: `white` (`#ffffff`)
  - Subtle surface / Table header: `stone-100` / `stone-50`
  - Border: `stone-200` (`#e7e5e4`)
  - Text Primary: `stone-900` (`#1c1917`)
  - Text Secondary / Muted: `stone-600` (`#57534e`, 7.63:1 on white)
- **Dark Mode:**
  - Canvas: `stone-950` (`#0c0a09`)
  - Surface: `stone-900` (`#1c1917`)
  - Elevated / Input: `stone-800` (`#292524`)
  - Border: `stone-800` / `stone-700`
  - Text Primary: `stone-100` (`#f5f5f4`)
  - Text Secondary / Muted: `stone-400` (`#a8a29e`, 6.93:1 on `stone-900`)
- **Primary Accent (Deep Blue):**
  - Primary CTA: `blue-700` (`#1d4ed8`, 6.70:1 with white text), hover `blue-800` (`#1e40af`)
  - Soft active pill: `blue-50 text-blue-800` (8.01:1) / `dark:bg-blue-950/70 dark:text-blue-300` (9.70:1)
- **Semantic Actions (Solid AA):**
  - Edit: `amber-700` (`#b45309`, 5.02:1 with white text), hover `amber-800`
  - Delete: `red-700` (`#b91c1c`, 6.47:1 with white text), hover `red-800`

## Typography
- **Font Family:** `ABeeZee` sans-serif (`--font-sans`), `Amiri` for Arabic content.
- **Numerals:** `tabular-nums` for prayer times, dates, and row numbers.
- **Headers & Labels:** Sentence-case (`Daftar User`, `Nama Masjid`) without template `uppercase tracking-wider`.

## Layout, Accessibility & States
- **Mobile Navigation:** Slide-over drawer (`< lg`) with a labeled `"Menu"` button and `Escape` close support; desktop collapsible sidebar (`>= lg`).
- **Tap Targets:** Minimum `44x44px` on mobile header and drawer controls.
- **Keyboard:** Visible `:focus-visible` blue outline (`2px` solid `#1d4ed8` / `#60a5fa`) across light and dark modes; `@keydown.escape.window` on all modals and dropdowns.
- **States:** Actionable empty states with a direct create CTA; Livewire buttons use `wire:loading.attr="disabled"` and `wire:loading.class="opacity-60 cursor-wait"`.

## Front Display (TV Signage)
- **Dark-Screen Tokens (WCAG AAA on `#0c0a09`):**
  - Surface / Scrim: `#0c0a09` (`stone-950` at 72%-95% opacity)
  - Primary Accent: `#60a5fa` (`blue-400`, 7.77:1 on `#0c0a09`) for mosque title, clock, and section labels
  - Secondary Highlight: `#fbbf24` (`amber-400`, 11.83:1 on `#0c0a09`) for imam names and Dzuhur accent
  - Primary Text: `#fafaf9` (`stone-50`, 18.92:1 on `#0c0a09`)
- **Glassmorphism Dose Cap (R-10):** `backdrop-filter: blur` limited to at most 2 elements simultaneously (Header `.glass` and Jadwal Kajian card); Footer and Running Text bar use solid `stone-950` scrims.
