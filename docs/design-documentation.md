# QuickPOS — Design Documentation

## Design Concept
QuickPOS uses a clean, modern SaaS aesthetic built around clarity, trust, and visual hierarchy. White and soft slate backgrounds keep the content readable, while deep navy headings and vibrant blue CTAs guide user attention.

## Color Palette
Defined as CSS custom properties in `assets/css/style.css`:
- **Primary Blue:** `#2563EB`
- **Dark Navy:** `#0F172A`
- **Main Background:** `#F8FAFC`
- **White:** `#FFFFFF`
- **Secondary Blue:** `#DBEAFE`
- **Main Text:** `#1E293B`
- **Muted Text:** `#64748B`
- **Border:** `#E2E8F0`
- **Success:** `#16A34A`

## Typography
- **Font Family:** `Inter` (loaded via Google Fonts) with system-font fallbacks (`-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif`).
- **Hierarchy:** Bold `2.875rem` hero heading, `2rem` section headings, `1.125rem–1.25rem` card headings, and `1rem` body text.

## Layout & Responsive Design Decisions
- **Desktop (`1280px`):** Two-column hero, 4-column features grid, 3-column pricing grid, and 3-column footer.
- **Tablet (`768px`):** Hero stacks into a single centered column; features and pricing adapt cleanly; mobile hamburger menu activates at `<= 768px`.
- **Mobile (`375px`):** Single-column layout for all sections, full-width stacked CTA buttons, and comfortable touch targets (`44px` hamburger button).

## POS Mockup Design
`assets/images/pos-dashboard.svg` is an original vector illustration featuring a browser-style frame, dark navy sidebar, 4 KPI cards (`$12,450` Total Sales, `328` Orders, `$8,920` Net Revenue, `156` Products), a weekly sales area chart, inventory progress bars, and recent transactions.
