# Editing the Mell Luxe storefront

The repository contains a WordPress theme. Products, posts, orders, uploads, page content, payment configuration and WordPress settings live in the site database or media library.

## Where to edit

| Area | WordPress location |
| --- | --- |
| Homepage headline, introduction and announcement | Appearance → Customize → Mell Luxe storefront |
| Landing page headline and introduction | Pages → Edit → Mell Luxe page banner on About, Blog, Botanics, Gift Sets, FAQ, Shipping and Returns, and Terms and Privacy |
| Editorial banner photography | Set a featured image on About, Blog, Botanics or Gift Sets. Clear it to restore the theme photograph. |
| Page copy | Edit the page body. Theme sections and the twelve homepage chapters are additional template content. |
| Six homepage product links | Appearance → Customize → Mell Luxe storefront. Enter the matching product slug for each photograph. A blank, missing or hidden listing gives visitors an enquiry link. |
| Journal | Posts, excerpts and featured images |
| Products, prices, images, stock and filters | Products and Products → Categories. The shop shows categories that contain products. Gift Sets and Botanics use the gift-card and botanics category slugs. |
| Cart, checkout and customer dashboard | WooCommerce → Settings → Advanced, with the existing cart and checkout blocks and the My Account shortcode |
| Member login, registration and password reset | Ultimate Member forms and their existing page shortcodes |

The six product names and image pairs are in mellluxe_lineup() in functions.php. The images/range folder contains web copies from images/Whole Sale. The product row and detail viewer use home-lineup.php. A matching simple product without a featured image can use its range photo. Setting a product image in WooCommerce takes priority.

The homepage campaign is in page-home.php. The first slide uses images/garden.webp, an AI-generated campaign image based on the original Beard Oil packaging. The remaining chapters are in home-chapters.php. The storefront uses assets/css/garden.css and js/garden.js. Motion follows the device's reduced-motion preference. The commitment strip comes from header.php. The homepage moves the Customizer announcement below the campaign. The scroll sequence uses assets/css/journey.css, js/journey.js and js/serum.js. Three.js r149 is bundled locally in js/vendor with its MIT licence. Reduced motion uses a manual gallery. When WebGL is unavailable the scroll sequence uses photographs.

## Release checks

The local database contains test products, placeholder images and duplicate journal entries. Keep the production catalogue, media and orders intact when deploying the theme. Verify a staging copy against the production content and installed plugins before release.

The local Packlink PRO 4.3.1 block checkout handler needed a guard when a shipping method lacked a colon. The local plugin edit is outside this theme and can be replaced by an update. Confirm that the installed release handles a missing method suffix before enabling checkout on production.

Local tests exercised anonymous basket changes, checkout rendering, sign-in form display, password recovery navigation and invalid contact submission. Complete a sandbox purchase, authenticated account check and test delivery of contact and order emails on staging.
