# Scholar Design System (`redesign/full-site`)

Friendly, calm, welcoming design system for the Yii 2 School & College ERP.

## 1. Foundations

### Typography
- **Font family**: `'Plus Jakarta Sans', system-ui, -apple-system, "Segoe UI", sans-serif` (loaded once in layout `<head>` with weights `400;500;600;700` and `display=swap`).
- **Body**: `font-size: 0.95rem`, `line-height: 1.6`, `font-weight: 400–500`, `font-variant-numeric: tabular-nums` on money/number columns and `.fx` wrappers.
- **Scale**:
  - **Page title**: `1.65rem`, `font-weight: 700`, `letter-spacing: -0.02em`
  - **Section heading**: `1.05rem`, `font-weight: 600`, `letter-spacing: -0.01em`
  - **Body / UI text**: `0.95rem`, `font-weight: 400–500`
  - **Small / metadata / table headers**: `0.8rem` (`0.72rem` uppercase tracking `0.06em` for table headers)

### Spacing Scale
`4px` (`0.25rem`), `8px` (`0.5rem`), `12px` (`0.75rem`), `16px` (`1rem`), `24px` (`1.5rem`), `32px` (`2rem`).

### Radii & Elevation
- **Buttons & Inputs**: `12px` (`8px` for `.btn-sm`)
- **Cards & Panels**: `18px`
- **Pills & Status Chips**: `999px`
- **Border**: `1px solid var(--fx-line)` (`#e8e6f0`)
- **Shadow**: `0 1px 2px rgba(27, 27, 58, 0.04)` (elevated hover/split cards: `0 1px 3px rgba(27, 27, 58, 0.05), 0 4px 16px rgba(27, 27, 58, 0.03)`)

### Color Tokens (`:root` + `.fx`)
| Token | Value | Usage |
|---|---|---|
| `--fx-ink` | `#1b1b3a` | Primary text |
| `--fx-muted` | `#6b6a80` | Secondary labels, eyebrows, table headers |
| `--fx-line` | `#e8e6f0` | Hairline borders & dividers |
| `--fx-bg` | `#f8f7fc` | Page canvas |
| `--fx-surface` | `#ffffff` | Cards, inputs, sidebar |
| `--fx-brand` | `#5b3fd9` | Primary CTA, active nav, links, `:focus-visible` |
| `--fx-brand-dark` | `#4a31b8` | Primary hover/active |
| `--fx-brand-soft` | `#f1eeff` | Tinted active backgrounds & focus rings |
| `--fx-brand-line` | `#d9d2ff` | Brand-tinted borders |
| `--fx-ok` / `soft` / `ink` | `#0e9f6e` / `#e6f7ef` / `#046c4e` | Paid, Active, Present, Passed |
| `--fx-warn` / `soft` / `ink` | `#d97706` / `#fef3e2` / `#92400e` | Pending, Draft, Awaiting |
| `--fx-bad` / `soft` / `ink` | `#e11d48` / `#ffe9ee` / `#9f1239` | Overdue, Failed, Absent, Destructive |
| `--fx-info` / `soft` / `ink` | `#0284c7` / `#e6f4fb` / `#075985` | Informational, Scheduled |

## 2. Voice, Microcopy & Motion
- **Tone**: Calm, encouraging, human. Sentence case, active voice, plain words.
- **Buttons**: Name the action (`Save changes`, `Collect fee`, `Add student`) instead of generic `Submit`.
- **Empty states**: Explain what goes here and invite the next step (`No receipts yet. Collect your first fee and it will appear here.`).
- **Errors**: State what happened and how to fix it without blaming the user.
- **Status rule**: Always `color + icon + text` (never color alone).
- **Motion**: `150ms–200ms` ease transitions on hover/focus; respect `@media (prefers-reduced-motion: reduce)`.

## 3. Component Checklist & States
Every interactive component supports `default`, `hover`, `focus-visible` (`2px solid var(--fx-brand)` with `2px` offset), `active`, `disabled` (`opacity: .55`), `loading`, and `error`:
1. **Actions**: Primary button (`.btn-primary`), Ghost button (`.btn-ghost`), Danger button (`.btn-ghost-danger`), Icon-only button (`aria-label`), Loading button, Text links.
2. **Forms**: Text inputs, Textareas, Selects, Enhanced selects, Checkboxes, Radios, Switches, Date/time pickers, File upload, Input groups, Help text, Inline validation (`.invalid-feedback` + `aria-describedby`), Error summary.
3. **Feedback**: Flash alerts (`.fx-flash` in `views/layouts/main.php` & `widgets/Alert.php`), Toasts, Badges/pills (`.fx-pill`), Status chips (`.fx-tone-*`), Progress bars, Loaders/skeletons, Empty states (`.fx-empty`), Error states (`.fx-err`).
4. **Data Display**: Avatars (initials), Cards (`.fx-card`), KPI tiles (`.fx-kpi`), Key-value lists (`dl`), Tables (`.fx-table`), GridView (header, filter row, sort icons, `ActionColumn`, summary, empty), ListView, Pager (`.pagination`).
5. **Navigation & Overlays**: Tabs, Pill nav (`.fx-nav`), Accordion, Modals/Confirm dialogs, Dropdown menus, Tooltips/Popovers, Breadcrumbs, Sidebar (`.crm-sidebar`), Top bar (`.crm-topbar`), Quick-actions menu, User menu.
6. **Domain Surfaces**: Timeline/activity list, Calendar/timetable cells, Exam question palette (`.fx-pal-*`, `>=44px` touch targets), Print/receipt styles (`@media print`, `.fee-no-print`), Email layout (`mail/layouts/html.php`).

## 4. Preview
Open `docs/design-system.html` directly in a browser (static, non-routed reference).
