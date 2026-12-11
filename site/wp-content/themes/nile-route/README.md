# Nile Route WordPress Theme

A custom, responsive editorial theme for Nile Route Transfers. Built for WordPress 6.4+ and PHP 8.2+. No page builder or paid plugin is required.

## Install

1. In WordPress, open **Appearance → Themes → Add New → Upload Theme**.
2. Upload `nile-route.zip`, install, and activate the theme.
3. Open **Tools → Nile Route setup** and create any missing core pages and destination terms.
4. Under **Settings → Reading**, select the Home page as the static homepage.
5. Open **Nile Route** in the WordPress sidebar for shortcuts to journeys, reviews, private feedback, destinations, pages and design settings.
6. Set the site logo and menus through the standard **Appearance** tools. Use **Appearance → Customize → Nile Route — Site design & content** for hero/story photos and copy, section headings, contact details, global colors, typography, page width and hero height. WordPress **Additional CSS** is available for detailed styling.

## Editing journeys and customer reviews

- **Journeys → Add New** creates a route page using the same existing Nile Route single-journey design. Add the title and main copy in the WordPress editor; set its featured image, destination, pickup, duration, sightseeing stops and itinerary in the editor fields. Select **Feature this journey on the homepage** to add it to the featured routes list.
- Visitors can submit a star rating and review from the homepage. Each valid submission is published immediately and appears in the homepage reviews section. The owner can edit or remove published reviews under **Customer reviews**, or add one directly from **Customer reviews → Add customer review**.
- Customer name, rating and review text are public. The form does not ask for an email address or service type and tells visitors what will be published before they submit.

The setup action creates missing pages, four transfer itineraries, a Nile sunset cruise in Luxor and a Luxor hot air balloon experience, with the two supplied photos included. It does not overwrite existing pages or posts. Review or edit journeys under **Journeys**; assign the `destination` term and fill in the Journey details panel. For featured items, select “Feature this journey on the homepage.” Pages can be edited in the WordPress editor after setup.

## Contact and inquiry flow

The booking form builds a formatted WhatsApp message containing the name, journey, travel date, passenger count, pickup, and additional requests. The message opens at `https://wa.me/201008942985` by default. Change the digits-only international WhatsApp number and the telephone number in the theme Customizer before launch. The submitted message is reviewed and sent by the visitor from WhatsApp; the theme does not store form submissions. Prices are intentionally not displayed.

## Development

The distributed theme includes both a usable progressive-enhancement JavaScript fallback at `assets/js/app.js` and the production GSAP, ScrollTrigger, and Lenis bundle at `assets/build/app.js`. The Vite source entry is `src/js/main.js`.

```sh
npm install
npm run build
```

The production JavaScript is written to `assets/build/app.js`, and Lenis styles are written to `assets/build/nile-route-theme.css`. The theme automatically loads the bundle and its stylesheet when present, and otherwise uses the fallback. Navigation, content, inquiry links, and forms remain functional without the bundle. Animations respect `prefers-reduced-motion`.

## Content and assets

- Journeys are an editable `journey` post type; `destination` is its native taxonomy. Edit destination names and descriptions in the taxonomy screen, and use its image URL field to set each card's image from the WordPress media library.
- Journey meta fields cover hero image URL, pickup, optional duration, itinerary, sightseeing stops, image gallery URLs, WhatsApp inquiry copy, SEO title and description, and the featured toggle. The gallery renders on the individual journey page.
- Homepage hero copy, an optional replacement hero image URL and its text description, the story headline/body, phone, WhatsApp number, contact email and footer tagline are in **Appearance → Customize → Nile Route contact & hero**.
- Use the Nile Route wayfinder monogram SVG files in `assets/images/` as horizontal, stacked, icon-only, monochrome and favicon brand versions, or upload an owner-approved WordPress logo.
- Four local landscape images were generated for this prototype, not supplied or endorsed by the business. They are marked as illustrative in visible captions/alt copy and in their filenames. Replace them with licensed or owner-provided photographs before publication. Do not treat the generated temple/landscape views as documentary proof of the operator's locations, vehicles or service history.
- Asset acquisition checklist: obtain licensed/owner-approved images for Karnak Temple, Luxor Temple, Valley of the Kings, Hatshepsut Temple, Medinet Habu, Colossi of Memnon, the Nile at sunset, Philae Temple, Abu Simbel, Edfu, Kom Ombo, Dendera, a desert road, and Hurghada/the Red Sea. Confirm rights, captions and intended use. Do not add a vehicle fleet image unless the owner supplies one and confirms it represents the business.
- Fonts are declared as Cormorant Garamond, Cinzel and Manrope with system fallbacks. Supply properly licensed, self-hosted font files and add `@font-face` declarations before launch; no font binaries are included.
- Update the starter privacy notice to match the operator's actual contact-data practices and applicable law before publishing.

## Pages and routes

The theme includes the homepage, all-journeys archive, individual journey, destination taxonomy archives, the Luxor and Aswan pages, Private Transfers, About, Contact, Booking Inquiry, FAQ, Privacy Policy, and a custom 404 template. After activation, visit **Settings → Permalinks → Save Changes** if journey routes return a 404.

## Production notes

Set the site title, description, logo, contact email, telephone and WhatsApp number. Add real destination photography and licensed fonts. Review the editable privacy notice. Confirm all operating details and test the quote message on a live WordPress installation before publishing. The theme does not claim fixed prices, vehicle specifications, tour guides, tickets, meals, accommodation, customer statistics, or guaranteed performance scores.
