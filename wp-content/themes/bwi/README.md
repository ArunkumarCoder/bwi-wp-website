# Be With Innovations — WordPress theme

Custom classic theme for the Be With Innovations website. It has no plugin dependencies.

## Install

1. Copy this folder to `wp-content/themes/bwi`.
2. Activate **Be With Innovations** under Appearance → Themes.
3. Load any page once. The theme then creates everything that's missing:
   - Pages: Home (set as the front page), About, Services, 5 service pages under Services, Agency Partnerships, Contact, FAQ, Privacy Policy and Terms & Conditions.
   - Permalinks: set to `/%postname%/`.
   - Portfolio: 4 project types and 6 concept/demo projects.
   It never overwrites content you've edited.

## Routes

| Route | Template |
|---|---|
| `/` | `front-page.php` |
| `/about/` | `page-about.php` |
| `/services/` | `page-services.php` |
| `/services/{wordpress-development, shopify-development, laravel-development, react-nextjs-development, headless-cms-development}/` | `templates/service-detail.php` (content comes from `bwi_service_pages()` in `inc/data.php`) |
| `/agency-partnerships/` | `page-agency-partnerships.php` |
| `/portfolio/` | `archive-portfolio.php` (a custom post type archive with category filters) |
| `/portfolio/{slug}/` | `single-portfolio.php` (case study) |
| `/contact/` | `page-contact.php` (supports presets such as `?service=agency` or `?service=shopify`) |
| `/faq/` | `page-faq.php` |
| `/privacy-policy/`, `/terms-and-conditions/` | `page.php` (legal layout; the text is edited in the WordPress editor) |

## Structure

- `assets/css/main.css`: the whole design system, starting with the design tokens (colours, type, spacing, containers, breakpoints).
- `header.php` / `footer.php`: the approved header and footer. Every page uses them. Don't restyle them.
- `inc/components.php`: reusable components:
  - `bwi_section_heading()`
  - `bwi_page_hero()`
  - `bwi_service_card()`
  - `bwi_portfolio_card()`
  - `bwi_feature_grid()`
  - `bwi_process()`
  - `bwi_faq()` / `bwi_faq_section()`
  - `bwi_cta()`
  - `bwi_tech_badges()`
  - `bwi_checklist()`
  - `bwi_button()`
- `inc/data.php`: site copy for services, process, reasons, tech stack, FAQs and demo projects.
- `inc/contact.php`: the enquiry form. It has a nonce, a honeypot and a time trap. Each enquiry is emailed and also saved under **Enquiries** in the dashboard.
- `inc/portfolio.php`: the Portfolio post type, the project types and the case study fields.
- `inc/icons.php`: a single, consistent SVG icon set.
- `assets/img/`: code-drawn placeholder artwork. To replace it, set a featured image on a project, or swap the SVG files.

## Business details

Go to Appearance → Customize → **Business details** to set the contact email (which also receives enquiries), location, working hours, legal company name, founder introduction and social URLs. Leave a field empty to hide it on the site.

## Before launch

- Replace `hello@example.com` with the real contact email. Until then, enquiries are sent to the WordPress admin email.
- Fill in every highlighted `[placeholder]` in the Privacy Policy and Terms & Conditions, and have both reviewed.
- Set the social profile URLs (they currently point to `#`).
- Replace the placeholder artwork with real images, and the inline logo in `template-parts/logo.php` with the official logo file.
- Add a founder introduction if you want the Leadership section on the About page to appear.
- Make sure WordPress can send email (for example with an SMTP plugin).
