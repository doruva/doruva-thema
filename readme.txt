=== Doruva Thema ===
Contributors: doruva
Requires at least: 6.4
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 2.13.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A fast, editorial block theme with thirteen style variations, self-hosted fonts with Turkish glyphs and more than thirty patterns.

== Description ==

Doruva Thema is a full site editing (block) theme for agencies and the businesses they build for. It ships thirteen distinct style variations — a flagship management-consultancy style (Kerte), a flagship medical-clinic style (Aheste), a flagship furniture-workshop style (Zıvana), a flagship engineering and contracting style (Mesnet), a flagship culture-magazine style (Haşiye), a flagship personal-blog style (Mevsimlik), a flagship creative-agency style (Hamle), a flagship architecture-office style (Revak), a flagship restaurant and meyhane style (Çıra), a flagship fashion-label style (Argaç), a flagship SaaS style (Ayar), a flagship photography style (Pus) and a flagship content-creator style (Cıvıl) — each with its own deliberate font pairing, palette and details.

* Thirteen style variations: Kerte, Aheste, Zıvana, Mesnet, Haşiye, Mevsimlik, Hamle, Revak, Çıra, Argaç, Ayar, Pus and Cıvıl — all flagships.
* Four header and three footer template parts.
* Eighty block patterns: heroes, services, numbered principles, statistics, team, testimonials, pricing, FAQ, calls to action, logos, gallery, contact, opening hours, blog grids and lists.
* Block styles: cards, hairline rules, eyebrow labels, arrow buttons, check lists, arches and more.
* Self-hosted variable fonts subset to Latin and Turkish (ş, ğ, ı, İ, ç, ö, ü), loaded with font-display: swap.
* Fluid typography and spacing.
* Motion and depth: scroll-reveal entrances, animated counters, marquee bands, accessible carousels and tabs, a pricing switch, a header that turns solid on scroll, layered image compositions, rotating badges, grain and soft gradient accents. All of it is CSS plus one small deferred vanilla script (no jQuery, no libraries) and it switches off for visitors who prefer reduced motion.
* Icons (Lucide) are printed as tiny CSS masks only when used.
* Accessible: skip link, semantic landmarks, visible focus styles, sufficient colour contrast.

An optional companion plugin, Doruva Starter Sites, can import complete demo websites for every style variation. The theme works fully without it.

== Installation ==

1. In your admin panel, go to Appearance → Themes and click Add New.
2. Search for "Doruva Thema", click Install and then Activate.
3. Go to Appearance → Doruva Thema for a short introduction, or open Appearance → Editor → Styles to choose a style variation.

== Frequently Asked Questions ==

= How do I change the look of the whole site? =

Open Appearance → Editor → Styles and pick one of the thirteen style variations. Colours, fonts and details change; your content stays.

= How do I add an icon? =

Add an empty Paragraph block and give it the additional CSS classes "doruva-icon doruva-icon--compass" (replace "compass" with any icon name from the assets/icons folder). Only icons used on a page are loaded.

= Does the theme load anything from external servers? =

No. Fonts, icons and images are bundled with the theme.

= Is the theme translation ready? =

Yes. A Turkish translation is included.

== Changelog ==

= 2.13.1 =
* Fix (Cıvıl): the "Seriler" dropdown showed white text on a white panel; it now uses ink text, and the open mobile menu keeps white text on navy. The dropdown arrow now sits next to its label.
* Cıvıl: styled the new rail buttons on the video row.

= 2.13.0 =
* Redesigned the content-creator style variation "Cıvıl" (2.0). It is now clean and airy: a white base with blush and mist bands, one signature rose-to-coral "Kordon" gradient (the text-safe version keeps white text at 4.9:1 or more on every stop), navy ink and a navy footer, all text WCAG AA.
* New Cıvıl fonts: Plus Jakarta Sans for headings and DM Sans for text, both self-hosted OFL subsets with Turkish glyphs and ₺.
* Cıvıl's look is now white cards with soft shadows, pill buttons in the gradient, and one highlighted word per heading with a hand-drawn stroke.
* New Cıvıl styles: people photos in arch, circle and blob frames with floating stat chips; a followers-per-platform strip; media kit progress bars; a navy behind-the-camera band with a phone-framed reel; a six-square feed strip; three-card testimonials; and a mobile-first link page.
* Removed from Cıvıl: the candy bands, scalloped edges, hard ink shadows and stickers.
* Removed the Baloo 2, Nunito and Caveat Brush fonts, which only Cıvıl 1.0 used.
* Appearance → Doruva Thema describes the new Cıvıl.

= 2.12.1 =
* Sticky headers are opaque once the page scrolls. The translucent, blurred bar let large display headings and dark bands show through behind the logo and menu (most visible on Hamle and on Cıvıl's night video stage). Fixed in the shared masthead and in the Hamle, Cıvıl, Aheste, Zıvana, Mevsimlik and Revak variations.

= 2.12.0 =
* New flagship content-creator / influencer style variation "Cıvıl": cream, candy, lemon, mint, sky and lilac bands with plum ink and a night-plum video stage, raspberry accents, all text WCAG AA; rounded Baloo 2 headings, Nunito text and a Caveat Brush hand for stickers (new self-hosted OFL fonts); app-like cards with a hard ink shadow, pill buttons, highlighter emphasis and scalloped edges where two coloured bands meet (chosen automatically from the neighbouring bands); styles for the link-in-bio hero, reels rail, feed grid, discount codes, media kit, packages, brief form and journal cards. Motion is small and removed with reduced motion.
* Appearance → Doruva Thema lists Cıvıl.

= 2.11.0 =
* New flagship photography style variation "Pus" (replaces the photography variation "Kaya"): near-monochrome paper, fog and graphite with darkroom and night bands and one chinagraph red used only for pencil marks, all text WCAG AA; Host Grotesk (roman and italic) in light weights for headings and text and Fragment Mono for captions, labels and buttons, new self-hosted OFL fonts; square corners and hairlines; light and dark bands meet in a "band of haze" that is chosen automatically from the neighbouring bands; styles for paced series sequences, the full-screen viewer, contact sheets with grease-pencil marks, the print editions table, packages, the request form and a ruled exhibition list.
* Removed the Inter Tight font, which only the Kaya variation used.
* Appearance → Doruva Thema lists Pus.

= 2.10.0 =
* New flagship B2B software / SaaS style variation "Ayar" (replaces the technology variation "Akış"): chalk, sage and forest ink with one emerald, a vermilion "now line" and mint on dark, built in contrast-checked tones with WCAG AA text; Funnel Display for headings and figures, Funnel Sans (with italics) for text and Martian Mono for timestamps and labels, new self-hosted OFL fonts; 10–18 px rounded corners; light bands change tone at a "time ruler" (a hairline with hour ticks and one vermilion now tick), forest-night bands carry a mint glow and faint schedule bars, and a "dawn" band closes each page with the now line crossing it; styles for drawn product screens in browser and phone frames, the product tour, the price table with a monthly / yearly switch, the comparison matrix, integrations, changelog, status strip and request form.
* Argaç: the header navigation no longer wraps onto two lines between 1024 and 1280 px (smaller labels and tighter spacing at that width).
* Appearance → Doruva Thema lists Ayar.

= 2.9.0 =
* New flagship fashion style variation "Argaç" (replaces the fashion variation "Leyl"): raw cloth, gauze and hemp tones with soot ink and one plum dye, charcoal bands with a woven texture and a buckthorn yellow, one plum "dye bath" band, built in contrast-checked tones with WCAG AA text; Gloock (a sharp Didone, with ₺ and Turkish glyphs) for headings, look numbers and prices, and Jost (with italics) for text and spaced labels, new self-hosted OFL fonts; square corners throughout; bands meet at a dashed seam and fade in like a selvedge; photographs open like a curtain with scroll-driven animation where supported; styles for the new lookbook, size guide, traceability and stockists blocks and for product cards, swatches, hotspots and the fitting form.
* Removed the Bodoni Moda font, which only the retired "Leyl" variation used.
* Appearance → Doruva Thema lists Argaç.

= 2.8.0 =
* New flagship restaurant style variation "Çıra" (replaces the fine-dining variation "Közde"): tahini, menu paper and flour with one pepper red, aubergine night bands lit by an ember glow, built in OKLCH-checked tones with WCAG AA contrast; Young Serif for headings and Karla (with italics) for text and menus, new self-hosted OFL fonts with Turkish glyphs; light bands fade into each other, and a dusk band takes the page from day to night; menu sheets set on paper with a double rule; arched and rounded photo crops; styles for the new menu, reservation and events blocks.
* Removed the Cormorant and Jost fonts, which only the retired "Közde" variation used.
* Zıvana: a WhatsApp shortcut in the mobile masthead, where the showroom button is hidden.
* Theme URI, the admin page's documentation link and the footer credit patterns point to the new doruva.com product pages (English in the source, Turkish in the translation).
* Appearance → Doruva Thema lists Çıra.

= 2.7.0 =
* New flagship architecture-office style variation "Revak" (replaces the architecture variation "Ölçek"): lime plaster, travertine and basalt with one muted oxide, built in OKLCH with WCAG AA contrast; Spectral (ExtraLight, Light and Light italic) for display type and captions with Albert Sans for text and labels (new self-hosted OFL fonts with Turkish glyphs); tonal fades between light bands and warm basalt bands with grain; a section-cut flag before every index label; gallery-style photo captions; slow, optional scroll-driven settling of photographs (transforms only, off with reduced motion); and styles for the new project index, drawing viewer, material palette and project data blocks.
* Removed the Space Grotesk and IBM Plex Mono 500 fonts, which only the retired "Ölçek" variation used.
* Appearance → Doruva Thema lists Revak.

= 2.6.0 =
* New flagship creative-agency style variation "Hamle" (replaces the agency variation "Ritim"): paper and ink with a signature lime and an ultra blue, built in OKLCH with WCAG AA contrast (lime is never text on paper; the ultra band switches every text colour to white); Bricolage Grotesque (variable width, weight and optical size) for oversized display type and text, with emphasis set in its condensed width instead of a faux italic, and DM Mono for index labels (new self-hosted OFL fonts with Turkish glyphs); dark bands with an ultra glow and grain that start with a slanted "slash" edge; pill buttons; black-and-white portraits that take the lime on hover; scroll-driven image and wordmark motion (transforms only, off with reduced motion); and styles for the new work grid, kinetic heading, text marquee, still reel, credits and awards blocks.
* Removed the Syne and Manrope fonts, which only the retired "Ritim" variation used.
* Appearance → Doruva Thema lists Hamle.

= 2.5.0 =
* New flagship personal-blog style variation "Mevsimlik" (replaces the personal blog variation "Defne"): notebook paper, fountain-pen ink and one indigo, with a red-pen colour for handwritten notes and four small series colours, built in OKLCH with WCAG AA contrast; Alegreya for reading and headings, Alegreya Sans for labels and Caveat for sparing handwritten accents (new self-hosted OFL fonts with Turkish glyphs); ruled-paper and margin-line details, taped photos, hand-drawn underlines and circles, a field-notebook single post with a series box, and styles for the new now list, reading list, year archive and photo diary blocks.
* Removed the Literata font, which only the retired "Defne" variation used.
* Appearance → Doruva Thema lists Mevsimlik.

= 2.4.0 =
* New flagship magazine style variation "Haşiye" (replaces the magazine variation "Kıyı"): newsprint and ink palette with a single duplicator violet and five small section colours, built in OKLCH with WCAG AA contrast; Noto Serif Display (variable, condensed width) for headlines, Faustina for long reads and Schibsted Grotesk for kickers and bylines (new self-hosted OFL fonts with Turkish glyphs); printed-page double rules; violet-asterisk eyebrows; drop caps; pull quotes; sidenotes in a margin column on wide screens; a CSS-only reading-progress bar on single posts; and styles for the story grid, issue contents, issue covers, author cards and the newsletter band.
* Single posts carry their categories as body classes (doruva-term-<slug>) so a style variation can colour a story by its section.
* Removed the Public Sans font, which only the retired "Kıyı" variation used.
* Appearance → Doruva Thema lists Haşiye.

= 2.3.0 =
* New flagship engineering and contracting style variation "Mesnet" (replaces the engineering variation "Altay"): concrete, steel and graphite palette with a single safety-orange signal, built in OKLCH with WCAG AA contrast; Archivo as a variable condensed grotesk (width 62–100 %) with JetBrains Mono for labels and data (new self-hosted OFL font with Turkish glyphs); emphasis drawn as a 45° section hatch; signal-square eyebrows; blueprint grids on page heads, the dark band and the footer; drawing title blocks; a truss-girder section edge that draws itself on scroll; and styles for data sheets, the project grid, certificates, the safety dashboard, job listings and the office map.
* Removed the consultancy variation "Norvik" (Kerte now covers consultancy) and the engineering variation "Altay".
* The Archivo font file is now the variable version with a width axis; Altay was its only previous user.
* Appearance → Doruva Thema lists Kerte and Mesnet.

= 2.2.0 =
* New flagship furniture style variation "Zıvana" (replaces the furniture variation "Ahşap"): paper, linen, walnut and clay palette built in OKLCH with WCAG AA contrast, Brygada 1918 + Instrument Sans (two new self-hosted OFL fonts with Turkish glyphs), emphasis drawn as a dimension line with end ticks, ruler-tick eyebrows, square 2–4 px edges, a light paper-grain texture, a smoked-walnut dark band with a wood-grain line drawing (assets/images/grain.svg), and styles for product cards, finish swatches, dimension sheets and lookbook hotspots.
* Removed the DM Sans font files, which only the retired "Ahşap" variation used.

= 2.1.1 =
* Fix: scroll reveals no longer blank content after a fast jump scroll. When the observer fires for an element that is already well inside the viewport, or for an element taller than the viewport (for example a long card grid on phones), the entrance animation is skipped and the content simply stays visible.
* Aheste: tighter section rhythm (at most about 80 px of padding per side, tide transitions inside it), a hairline-framed partner band with stronger logo contrast (one row on wide screens), and a 404 page with olive-branch artwork, highlighted error code and styles for quick links and a call band.

= 2.1.0 =
* New flagship health style variation "Aheste" (replaces the clinic variation "Lina"): olive, apricot and linen palette built in OKLCH with WCAG AA contrast, Fraunces + Figtree with 18 px body text, highlighter emphasis in headings, pill buttons with 48 px touch targets, pine dark-section remapping and an olive-branch line drawing for the dark band.
* Variation-scoped stylesheets: a style variation can declare settings.custom.doruva.variation and ship assets/css/variations/<slug>.css. The file is loaded on the front end and in the editors only while that variation is active, so it never affects other variations.
* New image assets/images/leaves.svg (decorative mask).
* Turkish translation updated.

= 2.0.0 =
* New flagship style variation "Kerte" for corporate and consultancy sites: tonal palette built in OKLCH, Newsreader + Geist + Geist Mono, eyebrow rules and dark-section remapping.
* New section system (assets/css/sections.css): sections, tonal "tide" transitions between sections, contour artwork, dusk glow, answer-first blocks, FAQ styling, insight grids, article layout, author cards, corporate masthead and footer.
* Cross-page View Transitions (progressive enhancement) for the header and page titles.
* Motion rewrite: scroll reveals never start from a hidden state. Entrance animations start only just before an element scrolls into view; content already on screen, content without JavaScript and content whose observer never fires stays fully visible. Counters keep the real number until counting starts.
* Scroll-driven image settle and section glow where supported (CSS animation-timeline), static elsewhere; everything respects prefers-reduced-motion.
* Magnetic primary buttons on fine pointers.
* Related-posts query loops (class doruva-related) show posts from the same category, excluding the current post.
* Works with the new Doruva Blocks plugin (optional) for heroes, logo walls, figures, tabs, testimonials, case studies, process, team, facts and location cards.

= 1.2.1 =
* Fix: scroll-reveal content (split headings, image wipes, fading sections) is now always revealed once it is on screen, even when the browser delays the observer callback.

= 1.2.0 =
* New: six creative style variations — Ritim (agency), Ölçek (architecture), Közde (fine dining), Leyl (fashion), Akış (SaaS) and Kaya (photography) — with 11 new self-hosted OFL font files (Syne, Manrope, Space Grotesk, Cormorant, Jost, Bodoni Moda, Geist, Geist Mono, Inter Tight).
* New effects, all opt-in and reduced-motion aware: split-text heading reveal, clip-path image wipe, light parallax, sticky stacking cards, pinned horizontal scroll, decorative cursor ring (fine pointers only), magnetic buttons, image hover swap, accessible lightbox, masonry grid, HTML/CSS product interface mock-ups.
* New: 15 patterns (kinetic hero, horizontal case strip, stacking cards, manifesto, grid-line numbers, project index, image wipe, restaurant menu tabs, product swap, lookbook, editorial collage, SaaS hero, integrations, masonry lightbox, full-bleed photo hero).

= 1.1.0 =
* New: scroll reveal, counters, marquee, carousel, tabs and pricing switch (assets/js/doruva.js, deferred, reduced-motion aware).
* New: 22 patterns (layered hero, full-screen hero with stats, service cards, process steps, bento grid, tabs, testimonial carousel, pricing switch, map contact, mega footer, transparent header and more).
* New: author box and share links on single posts.
* Improved: hover states, header scroll state, decorative layers.

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 2.13.0 =
The Cıvıl style variation is redesigned (white base, one rose-to-coral gradient, new fonts). Other variations are unchanged.

= 2.12.1 =
Sticky headers no longer let page text show through when you scroll.

= 2.12.0 =
Adds the Cıvıl (content creator) style variation and three fonts. Existing variations are unchanged.

= 2.11.0 =
The "Kaya" photography style variation is replaced by "Pus". Sites that use Kaya fall back to the default style; pick Pus or another variation under Appearance → Editor → Styles.

= 2.10.0 =
The "Akış" technology style variation is replaced by "Ayar". Sites that use Akış fall back to the default style; pick Ayar or another variation under Appearance → Editor → Styles.

= 2.9.0 =
The "Leyl" fashion style variation is replaced by "Argaç". Sites that use Leyl fall back to the default style; pick Argaç or another variation under Appearance → Editor → Styles.

= 2.8.0 =
The "Közde" restaurant style variation is replaced by "Çıra". Sites that use Közde fall back to the default style; pick Çıra or another variation under Appearance → Editor → Styles.

= 2.7.0 =
The "Ölçek" architecture style variation is replaced by "Revak". Sites that use Ölçek fall back to the default style; pick Revak or another variation under Appearance → Editor → Styles.

= 2.6.0 =
The "Ritim" agency style variation is replaced by "Hamle". Sites that use Ritim fall back to the default style; pick Hamle or another variation under Appearance → Editor → Styles.

= 2.5.0 =
The "Defne" personal blog style variation is replaced by "Mevsimlik". Sites that use Defne fall back to the default style; pick Mevsimlik or another variation under Appearance → Editor → Styles.

= 2.4.0 =
The "Kıyı" magazine style variation is replaced by "Haşiye". Sites that use Kıyı fall back to the default style; pick Haşiye or another variation under Appearance → Editor → Styles.

= 2.3.0 =
The "Norvik" and "Altay" style variations are removed; "Mesnet" replaces Altay. Sites that use either fall back to the default style; pick Kerte, Mesnet or another variation under Appearance → Editor → Styles.

= 2.2.0 =
The "Ahşap" style variation is replaced by "Zıvana". Sites that use "Ahşap" fall back to the default style; pick Zıvana or another variation under Appearance → Editor → Styles.

= 2.1.1 =
Fixes content that could disappear for a moment after a fast scroll. Recommended for all sites.

= 2.1.0 =
The clinic variation "Lina" is replaced by "Aheste". Sites using Lina keep their saved styles; choose Aheste in Styles to switch.

= 1.2.0 =
Six creative style variations and new opt-in effects. No breaking changes.

= 1.1.0 =
Richer patterns and subtle motion. No breaking changes.

= 1.0.0 =
Initial release.

== Copyright ==

Doruva Thema, (C) 2026 Doruva.
Doruva Thema is distributed under the terms of the GNU GPL v2 or later.

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

== Resources ==

Fonts (all SIL Open Font License 1.1, https://openfontlicense.org; licence texts in assets/fonts):
* Hanken Grotesk, Copyright 2021 The Hanken Grotesk Project Authors.
* Instrument Serif, Copyright 2022 The Instrument Serif Project Authors.
* Archivo, Copyright 2020 The Archivo Project Authors.
* JetBrains Mono, Copyright 2020 The JetBrains Mono Project Authors.
* Fraunces, Copyright 2020 The Fraunces Project Authors.
* Figtree, Copyright 2022 The Figtree Project Authors.
* Newsreader, Copyright 2020 The Newsreader Project Authors.
* Geist and Geist Mono, Copyright 2024 The Geist Project Authors.
* Brygada 1918, Copyright 2020 The Brygada 1918 Project Authors.
* Noto Serif Display, Copyright 2012 Google Inc.
* Faustina, Copyright 2016 The Faustina Project Authors.
* Schibsted Grotesk, Copyright 2023 The Schibsted-Grotesk Project Authors.
* Instrument Sans, Copyright 2022 The Instrument Sans Project Authors.
* Alegreya, Copyright 2011 The Alegreya Project Authors.
* Gloock, Copyright 2022 The Gloock Project Authors (https://github.com/duartp/gloock).
* Funnel Display and Funnel Sans, Copyright 2024 The Funnel Project Authors (https://github.com/Dicotype/Funnel).
* Host Grotesk, Copyright 2023 The Host Grotesk Project Authors (https://github.com/Element-Type/HostGrotesk).
* Fragment Mono, Copyright 2022 The Fragment-Mono Project Authors (https://github.com/weiweihuanghuang/fragment-mono).
* Plus Jakarta Sans, Copyright 2020 The Plus Jakarta Sans Project Authors (https://github.com/tokotype/PlusJakartaSans).
* DM Sans, Copyright 2014 The DM Sans Project Authors (https://github.com/googlefonts/dm-fonts).
* Martian Mono, Copyright 2021 The Martian Mono Project Authors (https://github.com/evilmartians/mono).
* Jost, Copyright 2020 The Jost Project Authors (https://github.com/indestructible-type/Jost).
* Alegreya Sans, Copyright 2013 The Alegreya Sans Project Authors.
* Bricolage Grotesque, Copyright 2022 The Bricolage Grotesque Project Authors (https://github.com/ateliertriay/bricolage).
* DM Mono, Copyright 2020 The DM Mono Project Authors (https://www.github.com/googlefonts/dm-mono).
* Caveat, Copyright 2014 The Caveat Project Authors.
* Spectral, Copyright 2017 The Spectral Project Authors (https://github.com/productiontype/Spectral).
* Young Serif, Copyright 2023 The Young Serif Project Authors (https://github.com/noirblancrouge/YoungSerif).
* Karla, Copyright 2019 The Karla Project Authors (https://github.com/googlefonts/karla).
* Albert Sans, Copyright 2021 The Albert Sans Project Authors (https://github.com/usted/Albert-Sans).
Fonts were subset to Latin and Turkish characters and converted to WOFF2; source files: https://github.com/google/fonts

Icons:
* Lucide, Copyright (c) Lucide Contributors 2022 and Cole Bemis 2013-2022 (Feather), ISC License, https://lucide.dev. Licence text in assets/icons/LICENSE-lucide.txt.

Images:
* All images in assets/images (including the stylised map art-map.webp) and screenshot.png are original artwork created for this theme and released under GPLv2 or later (CC0-compatible). They contain no third-party photographs.
