# HiaDigi redesign: Phase 1 discovery

Date: 18 Dec 2026. Read-only analysis. Nothing on hiadigi.com was changed.

## 1. Existing site (hiadigi.com)

| Item | Finding |
|---|---|
| CMS | WordPress 7.2, PHP 8.5, Cloudflare + LiteSpeed |
| Theme | ThemeREX "Panda" + `trx_addons` (header/footer are `cpt_layouts` posts) |
| Builder | Elementor 4.4.3 + Elementor Pro, ElementsKit Lite, Essential Addons |
| SEO | Yoast SEO 29.1, sitemap at `/sitemap_index.xml`, robots.txt allows all |
| Other plugins | Chaty (chat widget), Instagram Feed, Page Links To |
| Custom post types | `cpt_portfolio` (15), `cpt_services` (4, actually used as "Our Journey" milestones), `cpt_testimonials` (8), `cpt_team` (0), `cpt_layouts` |
| Blog | **0 posts.** The homepage "Latest Articles" block is empty and links to a 404 demo page |

### Business content found (the only content the redesign may use)
- **Hero H1:** "Beyond the Screen, Building Digital Legacies"
- **Services (8):** SEO, Google Ads, Content Writing, Graphic Design, Website Development, Social Media Marketing, Digital Flipbooks, Intelligent Automation Solutions. Each has a page at a root URL (see inventory)
- **Journey:** Founded 2017 · office opened 2018 (site says Mumbai; the footer address is New Delhi, **needs confirmation**) · workforce 21+ in 2021 · 50+ clients in 2022
- **Counters:** experience 7+ years, people 21+ (read from the counters' stored stop values; the "8" and "80" noted earlier were placeholder digits of the animation)
- **Skill bars:** Design 85%, Branding 80%, Web Design 90%
- **SEO packages:** Silver $250/mo (15 keywords), Gold $300/mo (30 keywords), Platinum $350/mo (50 keywords). The live site misspells it "Sliver"
- **Testimonials (8, from CPT):** Hitesh Verma, Waseem Akram Hadi, Disha Singh, Subiya Sheikh, Sean Hws, Greeshma Shivdas, Akash Kumar, Kate Mc Grath
- **Portfolio (15):** Ozcoolers AU, Sariska Courtyard IN, Moore Plumbing AU, Innovative Aviation IN, Printouts Dubai, Pciservices CA, Kritva Technologies IN, Traditional Wellness MY, Digiwiz IN, Gaeevents Dubai, Hotelonlinegroup NO, Rafaela Belly Dancer Dubai, Thethinktank Dubai, Dr. Maj. Sharad Shrivastava IN, Casino UAE. Only 1 has a detail page; 14 link to `#`. No result metrics exist
- **Client logos:** 8 images on the homepage (`/uploads/2023/11/Untitled-design-10…17.png`)
- **Contact:** E-184, T-EXTN-II, near Solanki Road, Vishwas Park, Uttam Nagar, New Delhi 110059 · +91-8286147782 · email shown behind Cloudflare email protection · Facebook, Instagram
- **Legal entity:** HiaDigi Marketing Pvt. Ltd.

### URL inventory (66 sitemap entries, full table in `seo/url-inventory.csv`)
- 8 service pages, legal pages (privacy, terms, refund), about, contacts, talk-with-us, free-consultation, faq, flipbooks, portfolio
- **Location pages:** India (india, delhi) · Singapore (singapore, tampines, bukit-batoks, jurong-east, woodlands, ang-mo-kio) · UAE (dubai, abu-dhabi, sharjah, ajman, al-ain) · Australia (sydney, brisbane, adelaide, perth, melbourne; not in the menu)
- All must keep their exact URLs.

### Existing SEO and quality problems (to fix, not to copy)
1. Many titles end in `Name - ` (Yoast's site-name variable is empty), e.g. "FAQ - ", "Sydney - "
2. 44 of 66 URLs have no meta description
3. 26 URLs have zero or several H1s (homepage has 8)
4. Theme layout posts (`/layouts/main-header-panda/` etc.) are in the sitemap and indexable
5. 18 sitemap entries are literally `#` (portfolio + journey CPTs through Page Links To)
6. Homepage links to 404 demo pages: `/blog-masonry-4-columns/`, `/services-personal/`, `/about-personal/`
7. Service-page titles target unrelated countries ("…Companies in USA", "…Australia"): keep as is unless the client approves changes

## 2. Reference site (joyful-studies-761814.framer.app)

"Reachwise", a **Framer marketplace template** (the page shows "Get template · Free / All-Access $199"). Built with custom Framer code components. Screens are in `reference-screens/` (`d1440_*` desktop, `m390_*` mobile).

### Design tokens (read from the page source)
| Token | Value |
|---|---|
| Background (paper) | `#EEEEE8` |
| Paper 2 / borders | `#DCDCD3` |
| Ink | `#0D0E10`, deep `#08090A`, panel `#16181B` |
| Muted text | `#75766F` |
| Accent (lime) | `#D4FF3A` |
| Highlight (pink, small dots and tags) | `#FF3E88` |
| Display font | Funnel Display (Google, OFL), tight negative tracking |
| Body font | Funnel Sans (Google, OFL) |
| Mono / labels | Geist Mono (Google, OFL), uppercase, wide tracking |
| Container | about 1324px content (58px gutters at 1440) |
| Radius | pills fully rounded; cards about 24–28px |

### Homepage section order
0. Intro loader ("Reaching the right crowd", counter, skippable)
1. Header: logo left, pill nav centre (Services, Work, Pricing, About, Blog), lime "Book a call" pill right
2. Hero: full-bleed greyscale photo, mono eyebrow chip, huge 2-line H1 with lime highlight boxes, 2 CTAs, live counter bottom-left, channel chips, rating bottom-right
3. (00) Clients: H2 with letter highlights and an animated radar of client results
4. (01) Why: H2 + crowd particle visual ("1 in N is your buyer")
5. (02) Services: horizontal accordion of 6 vertical cards, the active one expanded with a mock-up, includes list, price, Explore; scroll switches channel
6. (03) Case studies: dark; client tabs + before/after image slider with big numbers
7. (04) How we work: 4 steps + animated funnel
8. (05) The numbers: lime band, dark dashboard card with 4 KPIs + sparklines, ticker marquee
9. (06) Content: dark masonry wall of social posts
10. (07) Team: 6 greyscale portrait cards
11. Reviews: phone mock-up with notification-style testimonials + 4.9 rating
12. (08) Pricing: dark, 3 plans, monthly/quarterly toggle
13. (09) FAQ: dark "still unsure" card + accordion with timeline
14. (10) Insights: blog, 1 large + 2 small cards
15. (11) Free audit CTA: dark, email + budget form, availability card
16. Footer: brand blurb, 4 link columns, giant wordmark

## 3. Gaps between the reference and HiaDigi's real content
The reference leans on numbers and assets HiaDigi does not have. Under the brief (no fake data) these need a decision:

| Reference section | HiaDigi data | Proposed handling |
|---|---|---|
| Live "people reached" counter, 4.9/126 reviews, "140+ brands" | none | Replace with real figures (50+ clients, since 2017) or drop |
| Clients radar with result tags | client names, no results | Radar plots client **names/countries** (India/SG/UAE/AU…), no metrics |
| Case study before/after numbers | none | Portfolio slider with project image + name + category, no numbers, until real case data is supplied |
| Funnel with numbers | none | Keep 4-step process; funnel shows step names only |
| KPI dashboard | journey milestones | Dashboard shows the 4 journey milestones + verified counters |
| Social content wall | Instagram Feed plugin exists | Pull real posts from the existing Instagram Feed, or omit |
| Team portraits | `cpt_team` empty | Omit until photos are supplied |
| Phone testimonials | 8 real testimonials | Use them (names + quotes only, no invented results) |
| Pricing (3 plans) | 3 real SEO packs | Direct fit |
| Blog (Insights) | 0 posts | Section hidden automatically while there are no posts |
| Six services | eight services | Accordion with 8 cards |

## 4. Environment
The project folder had no code. This Mac has no PHP, MySQL, Docker, Node or Homebrew, so WordPress can't run locally yet. Python 3.9, git and Google Chrome (used headless for screenshots) are available.
