# HiaDigi redesign: final report

Date: 21 December 2026. Status: built and tested on a local copy. **Nothing on hiadigi.com has been changed.**

## 1. Approve before launch

| # | Item | Why |
|---|---|---|
| 1 | **Reference design licence.** The reference (Reachwise) is a commercial Framer template. No code, images or logos were copied, but the layout follows it closely | Confirm the client is comfortable with this, or holds a licence |
| 2 | **Office city.** The live site says the 2018 office was in Mumbai; the address is New Delhi | The new site says "India" for 2018 and shows the Delhi address |
| 3 | **New wording.** The four process steps, the FAQ answers and some short section headings were written from facts on the site | New copy needs the client's sign-off |
| 4 | **Colours.** The site uses the HiaDigi logo colours, orange `#F74D0B` and navy `#0C1A4D`, instead of the reference's lime, pink and black. Text on orange is navy because white on this orange is too faint to meet the contrast minimum | Client to confirm the look |
| 5 | **Homepage hero photo** (`uploads/2026/05/2.jpg`) | Chosen from the client's own library |
| 6 | **H1 changes** (section 5) | Can affect SEO |

Copy that already exists on the live site was kept as it is, but should be reviewed: "We treat every patient like family" (automation page), the 400 percent revenue claim (About), and "Trusted SEO Company With 100 % Results" and "We guarantee results" (service and location pages). India and Delhi also share the same title and description.

## 2. What was built

A child theme of Hello Elementor, with 19 custom Elementor widgets. Pages stay editable in Elementor.

- **Homepage:** hero, clients radar, why us, 8 services, selected projects, process, journey, reviews, SEO packages, FAQ, contact call-to-action.
- **37 page layouts:** home, 8 service pages, 18 location pages (India, Singapore, UAE, Australia), about, contacts, talk with us, free consultation, FAQ, portfolio, flipbooks and legal pages.
- **Theme templates:** portfolio archive, portfolio groups, single project, services archive, blog, search, 404.

Package names, prices ($250 / $300 / $350) and keyword counts (15 / 30 / 50) are unchanged.

### Files
| Path | Purpose |
|---|---|
| `dist/hiadigi-theme.zip` | Installable theme |
| `hiadigi-theme/` | Theme source |
| `hiadigi-theme/inc/elementor/widgets/` | The 19 reusable widgets |
| `hiadigi-theme/assets/css/main.css`, `js/main.js` | Design system and interactions (no JS libraries) |
| `hiadigi-theme/setup/` | One-time setup and rollback |
| `docs/01-discovery.md`, `docs/seo/` | Audit, URL inventory, URL comparison |
| `docs/qa-report.txt`, `tools/` | Test results and test scripts |
| `migration/` | Local-only import scripts. Do not deploy |

## 3. How the client edits it

| Content | Where |
|---|---|
| Page text, images, order of sections | Edit with Elementor |
| Highlighted heading word | Put it in braces: `Our {work}` |
| Phone, email, address, hours, WhatsApp, social links, analytics IDs | Appearance → Customize → HiaDigi |
| Menus and footer columns | Appearance → Menus |
| Projects and testimonials | Their own admin menus |
| Forms | Contact |
| Blog | Publish a post; the homepage blog section then appears |

## 4. Test results

| Test | Result |
|---|---|
| Pages × screen sizes, 82 combinations, 320 to 1920px | No sideways scrolling, no script errors, one H1 each, all images have alt attributes, all controls named |
| Menus, mobile menu, services, project tabs, filters, FAQ | All passed |
| Internal links and assets | 148 checked, none broken |
| Contact and booking forms | Empty and invalid entries rejected, consent enforced, emails correct. Emails were captured locally, so **real delivery is untested** |
| Elementor editor (homepage) | All 12 widgets load and are editable, no errors |
| Setup and rollback | Restored content is byte-identical |
| Page weight | Homepage 3.7 MB → 0.8 MB, portfolio 2.6 MB → 0.9 MB, about 2.1 MB → 0.8 MB (before → after converting PNG copies to WebP) |
| Layout stability | No layout shift on the 7 pages measured |
| Accessibility | Text contrast meets 4.5:1 on the 7 pages measured (text over photos not measurable automatically); keyboard focus is visible; animations stop when reduced motion is set |

The full page set ran at 1440 and 390px; the other seven sizes covered six key pages.

**Not tested:** Safari, Firefox, real phones, page-speed scores and real load times, a screen reader, and the live site's own plugins (Elementor Pro, ThemeREX Addons, ElementsKit, Essential Addons, Chaty, Instagram Feed, LiteSpeed). These need a staging copy.

## 5. SEO

- All 45 real live URLs return 200 at the same address. No redirects are needed.
- The other three inventory URLs are `/layouts/…` posts: old theme headers and footers, not pages. The new theme keeps them out of the sitemap and index.
- Titles match on 37 of the 45. The other 8 now end in "HiaDigi" instead of a dangling "-", because the site name is filled in locally. On the live site this needs the site name set in Yoast.
- Meta descriptions all match. Canonicals, robots tags, sitemap and schema were checked with indexing switched on.
- Kept from the old theme: Google Analytics, Meta Pixel and the Search Console verification tag.

**H1 changes.** Several live pages have more than one H1; each now has one.

| Page | Now |
|---|---|
| `/` | Beyond the Screen, Building Digital Legacies (extra H1s removed) |
| `/faq/` | Frequently asked questions |
| `/free-consultation/` | Book a free consultation (was "OUR SERVICES") |
| `/talk-with-us/` | Talk with us (extra H1s removed) |
| `/contacts/` | Contact us (was "Contacts") |
| `/about-us/` | About us (extra H1s removed) |
| `/intelligent-automation-solutions/` | Intelligent Automation Solutions (was "More Than Just Software…") |
| `/portfolio/` | Selected work (was "All Portfolio items") |
| `/portfolio/all-the-ads/` | Innovative Aviation Pvt. Ltd. (country shown separately) |

## 6. Differences from the reference

| Reference | HiaDigi version | Reason |
|---|---|---|
| Live audience counter, star rating, result figures | 50+ clients and founding dates | No verified figures |
| Before/after case studies | Project image, name, country | No case-study data |
| Six services | Eight | HiaDigi offers eight |
| Monthly/quarterly price switch | Monthly only | No quarterly prices |
| Team, social wall, blog sections | Hidden | No content yet |
| Intro loading screen | Left out | Delays the page |
| Lime, pink and black palette | Logo orange and navy | Requested on 21 December 2026 |

## 7. Missing content

- Team photos, case-study results and blog posts.
- Real project descriptions. Projects containing placeholder "lorem ipsum" text hide it.
- One flipbook (`heyzine.com/flip-book/c09856942c`) no longer exists at Heyzine and shows an error.
- Real project screenshots. The portfolio uses the existing illustrations.

## 8. Deployment

Do this on a **staging copy** first, then repeat on the live site after approval.

1. Back up the database and files, and confirm the backup can be restored.
2. On staging, tick "Discourage search engines". Analytics stay off while this is ticked.
3. Install Hello Elementor (parent theme). Check Contact Form 7 is active.
4. Upload `dist/hiadigi-theme.zip` under Appearance → Themes and activate it.
5. Go to Appearance → HiaDigi setup and run all steps. The previous Elementor content is saved first. The Images step stops after 25 seconds: if it reports photos left, run that step again until it says all sizes are ready. It only adds resized copies.
6. Clear the Elementor, LiteSpeed and Cloudflare caches.
7. Check every page type on desktop and a real phone, especially `/services/` and `/portfolio/`, where ThemeREX Addons may use its own template.
8. Send a real test through both forms. On `/talk-with-us/` the old Elementor Pro form is kept if Pro is active.
9. View the page source and confirm Google Analytics and the Meta Pixel each load once.
10. Check the chat button (Chaty) and the Conversai Labs widget still appear and don't overlap.
11. **On the live site, confirm "Discourage search engines" is off.** The dashboard shows a warning if it isn't.
12. Resubmit the sitemap in Search Console and watch for errors for two weeks.

**Do not re-run the layouts step after the client has edited pages.** It overwrites their changes.

**Rollback:** use Restore on the HiaDigi setup page, then reactivate the Panda theme. If anything looks wrong, restore the backup from step 1.

**Local preview:** start it with `bin/serve`, then open http://localhost:8088/.

Do not deploy `wordpress/`, `migration/`, `tools/` or the local mail catcher.

## 9. Analytics note

Until 21 December the local preview loaded the live Google Analytics and Meta Pixel tags, so test visits on 18 and 21 December may appear in the reports. In Google Analytics they can be identified by the hostname `localhost`. This is fixed: tracking now runs only on the public live site.
