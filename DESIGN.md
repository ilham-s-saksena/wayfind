# TVRI Kalimantan Barat --- Design System

> **Purpose:** This document defines the visual language, UX principles,
> layout rules, reusable components, and content patterns for every page
> in the official TVRI Kalimantan Barat website. Treat it as the single
> source of truth for UI decisions.\
> **Language:** All interface copy should be written in clear, natural
> Indonesian unless a page explicitly requires another language.

------------------------------------------------------------------------

## 1. Product Identity and Design Direction

### 1.1 Product

The website is the official digital presence of **TVRI Kalimantan
Barat**, a regional public broadcasting station serving West Kalimantan.

It is more than an institutional landing page. It is a public-facing
broadcast and information portal that should help visitors:

-   Discover regional news and editorial content.
-   Watch TVRI Kalimantan Barat live.
-   Explore programs and broadcast schedules.
-   Learn about the station, its people, and activities.
-   Explore the station building through a public-facing internal map.
-   Discover internship opportunities and understand availability,
    requirements, and application status.

### 1.2 Design concept

**Modern Public Broadcasting Network**

The experience should feel like a credible, established television
broadcaster with the polish of an international newsroom and the
accessibility expected from a public institution.

Use the following references as *directional qualities*, not as
templates to copy:

-   **BBC:** strong editorial hierarchy, readable news layouts,
    restrained use of color.
-   **NHK:** clarity, trust, calm composition, and disciplined
    information design.
-   **DW:** contemporary broadcast identity and clean digital
    presentation.
-   **TVRI:** preserve the recognizable blue identity, logo proportions,
    and public-service character.

### 1.3 Core attributes

Every page should feel:

1.  **Credible** --- factual, calm, authoritative, and never gimmicky.
2.  **Editorial** --- content-led, with strong headlines and
    photography.
3.  **Public-minded** --- inclusive, accessible, and useful to a broad
    audience.
4.  **Regional** --- recognizably rooted in West Kalimantan without
    relying on clichés.
5.  **Broadcast-oriented** --- connected to newsrooms, programs, live
    television, and production.
6.  **Modern and durable** --- contemporary but not trend-dependent.

### 1.4 Anti-AI-slop principles

Avoid visual decisions that make the website look like a generic
AI-generated startup template.

**Do not use:**

-   Excessive gradients, glowing borders, neon effects, or cyberpunk
    styling.
-   Glassmorphism as a default surface treatment.
-   Random floating blobs, decorative orbs, abstract 3D shapes, or
    meaningless patterns.
-   Excessive rounded cards, pill-shaped containers, or oversized radii.
-   A card for every single piece of content.
-   Generic stock photography that does not represent TVRI or West
    Kalimantan.
-   Fake metrics, fabricated testimonials, invented staff names, or
    fictional institutional claims.
-   Emoji as interface icons.
-   Decorative animation that competes with reading or navigation.
-   Dense layouts with too many competing calls to action.

Prefer strong typography, real photography, clear grids, deliberate
whitespace, restrained color, and functional components.

------------------------------------------------------------------------

## 2. Brand and Visual Identity

### 2.1 Logo usage

-   Use the official TVRI logo asset supplied by the project. Do not
    redraw, recreate, distort, recolor, or approximate it.
-   Preserve the logo's original aspect ratio and clear space.
-   Use the approved regional lockup, such as **TVRI Kalimantan Barat**,
    where available.
-   Do not place the logo over visually noisy photography unless a
    sufficiently opaque, high-contrast surface protects legibility.
-   Never generate a fake TVRI logo with CSS, text, or an
    image-generation tool.

### 2.2 Color palette

The palette below is a practical web implementation palette inspired by
TVRI's established blue identity. It is a design-system recommendation,
**not a claim that every hexadecimal value is an official corporate
specification**. If the project contains an official brand guide or
approved assets, those take precedence.

  ------------------------------------------------------------------------
  Token                                          Hex Usage
  --------------------- ---------------------------- ---------------------
  `brand-900`                              `#102B55` Deep brand surfaces,
                                                     footer, dark hero
                                                     overlays

  `brand-800`                              `#153B70` Primary dark blue,
                                                     navigation accents

  `brand-700`                              `#0759A5` Primary actions,
                                                     links, active states

  `brand-600`                              `#1473C9` Hover states and
                                                     selected emphasis

  `brand-100`                              `#E8F1FB` Subtle blue
                                                     backgrounds

  `brand-50`                               `#F4F8FD` Very light section
                                                     backgrounds

  `accent-cyan`                            `#12BCEB` Small broadcast/live
                                                     accents only

  `white`                                  `#FFFFFF` Main surfaces and
                                                     reversed text

  `surface`                                `#F7F9FC` Page background

  `surface-muted`                          `#EEF2F6` Secondary panels

  `border`                                 `#DCE3EC` Dividers and
                                                     component borders

  `text-primary`                           `#14243B` Main text and
                                                     headlines

  `text-secondary`                         `#53647A` Supporting text

  `text-muted`                             `#718096` Metadata and
                                                     low-emphasis labels

  `success`                                `#16834A` Available, confirmed,
                                                     successful

  `warning`                                `#B7791F` Pending, limited
                                                     capacity, caution

  `danger`                                 `#C43D3D` Closed, rejected,
                                                     errors

  `info`                                   `#1769AA` Informational notices
  ------------------------------------------------------------------------

**Color rules**

-   Blue is the primary brand color; white and neutral surfaces should
    carry most of the interface.
-   Use deep navy for strong contrast and institutional authority.
-   Use cyan sparingly for live/broadcast indicators or a small
    highlight. It must not become a second dominant brand color.
-   Do not place long paragraphs in bright blue.
-   Do not use color alone to communicate a status; pair it with a label
    or icon.
-   Maintain WCAG AA contrast wherever practical.

### 2.3 Typography

Use the project's approved TVRI typefaces if they are available and
licensed for web use. Otherwise use a restrained, highly legible
sans-serif stack.

Recommended fallback:

``` css
font-family:
  "Inter",
  "Arial",
  "Helvetica Neue",
  sans-serif;
```

If an approved Avenir/Gotham web font is supplied, use it according to
its license and the project's font-loading conventions.

**Typographic character**

-   Headlines: confident, compact, editorial; avoid excessively heavy
    weights.
-   Body: neutral, readable, and comfortable for long-form Indonesian
    content.
-   Metadata: smaller, clear, and consistently aligned.
-   Navigation: medium weight with restrained emphasis.

Suggested scale (desktop):

  Role                        Size     Weight   Line height
  -------------------- ----------- ---------- -------------
  Display / hero         `48–64px`        700    1.05--1.12
  H1                     `40–48px`        700      1.1--1.2
  H2                     `30–36px`        700    1.15--1.25
  H3                     `22–26px`   600--700          1.25
  H4                     `18–20px`        600           1.3
  Body large                `18px`        400     1.55--1.7
  Body                      `16px`        400     1.55--1.7
  Small                     `14px`   400--500     1.45--1.6
  Caption / metadata     `12–13px`   400--500           1.4

On mobile, scale display and heading sizes down fluidly. Do not allow
headings to overflow or become excessively tall.

### 2.4 Shape, borders, and elevation

-   Prefer square or gently rounded editorial geometry.
-   Standard card radius: `8–12px`.
-   Large media/hero radius: `0–12px`, depending on the composition.
-   Buttons: `6–8px` radius; use pill shapes only for compact labels or
    where the established design calls for it.
-   Use thin neutral borders and subtle shadows only when needed to
    distinguish layers.
-   Avoid heavy shadows, neumorphism, glowing outlines, and nested
    card-on-card layouts.

Suggested spacing scale:

`4, 8, 12, 16, 24, 32, 40, 48, 64, 80, 96px`

------------------------------------------------------------------------

## 3. Layout and Responsive System

### 3.1 Page structure

-   Use a centered content container with a maximum width around
    `1280–1360px`.
-   Use consistent horizontal page gutters: approximately `32–56px` on
    desktop, `20–24px` on tablet, and `16–20px` on mobile.
-   Use a 12-column grid on desktop where appropriate.
-   Maintain consistent alignment between section headings, media edges,
    and content columns.
-   Give each major section a clear beginning and end; do not compress
    the entire homepage into one continuous wall of cards.

### 3.2 Responsive breakpoints

Use the project's existing breakpoint system if one exists. Otherwise
use these practical targets:

-   Small mobile: below `480px`
-   Mobile: `480–767px`
-   Tablet: `768–1023px`
-   Desktop: `1024–1439px`
-   Wide desktop: `1440px` and above

Responsive behavior must be designed, not merely scaled:

-   Desktop navigation may collapse into a mobile menu.
-   Multi-column news layouts should become a clear vertical editorial
    sequence.
-   Side-by-side homepage sections should stack in a deliberate order.
-   Tables should become responsive cards or horizontally scrollable
    regions with clear affordances.
-   Hero imagery should use a mobile-specific crop where possible.
-   Primary actions must remain visible and easy to tap.

### 3.3 Section rhythm

-   Use generous vertical spacing between major homepage sections.
-   Alternate white and very light neutral/blue section surfaces only
    when it improves hierarchy.
-   Avoid alternating background colors mechanically.
-   Use section labels, headings, and a contextual "Lihat semua" link
    consistently.
-   Do not introduce decorative section separators without a functional
    or editorial reason.

------------------------------------------------------------------------

## 4. Global Navigation and Shared Components

### 4.1 Utility bar

A slim top bar may contain:

-   "Lembaga Penyiaran Publik"
-   Links to TVRI Nasional / TVRI World / TVRI Sport, if approved and
    relevant.
-   Utility links such as Tentang TVRI, Karir, Kontak, or social
    channels.

Keep it compact and avoid duplicating the main navigation.

### 4.2 Main header

The main header should contain:

-   Official TVRI Kalimantan Barat logo/lockup.
-   Primary navigation: Beranda, Berita, Program, Jadwal Siaran, Galeri,
    Profil.
-   A clear **TVRI Live** action.
-   A responsive mobile menu with keyboard and screen-reader support.

Header behavior:

-   Use a white or near-white surface with a subtle bottom border.
-   Keep the logo visually prominent but not oversized.
-   Indicate the current page with a clear active state, such as a blue
    underline or text treatment.
-   Sticky behavior is optional; if used, keep the header compact and
    avoid covering content.

### 4.3 Buttons

Use a small, consistent button system.

**Primary** - Solid `brand-700` background. - White text. - Used for the
most important action on a page.

**Secondary** - White or transparent background with a brand-colored
border and text. - Used for a supporting action.

**Tertiary / text** - No filled surface. - Brand-colored text with a
clear hover/focus state. - Used for editorial navigation such as "Lihat
semua berita".

Button requirements:

-   Use action-oriented Indonesian labels.
-   Include a visible focus state.
-   Provide hover, active, disabled, and loading states.
-   Keep touch targets at least `44 × 44px` where practical.
-   Use Lucide or the project's existing icon library consistently. Do
    not mix icon styles.

### 4.4 Links and metadata

-   Links must be visually distinguishable from plain text.
-   News metadata should use a consistent order: category, publication
    date, and optionally reading time or views if real data is
    available.
-   Do not display fabricated view counts or engagement numbers.
-   Use Indonesian date formatting consistently, for example
    `25 November 2026`.

### 4.5 Cards

Cards are appropriate for news, programs, internship divisions, and map
destinations, but not every content block needs a card.

A standard content card may contain:

-   Image or media thumbnail.
-   Category or status label.
-   Title.
-   Short supporting text, where useful.
-   Date or relevant metadata.
-   A clear click/tap affordance.

Use consistent image ratios within the same content collection. Do not
stretch images to fit.

------------------------------------------------------------------------

## 5. Homepage Design

The homepage should function as a broadcast portal, not a generic
corporate landing page.

### 5.1 Hero section

The hero is the most important entry point.

**Content**

-   A strong image from TVRI Kalbar or a recognizable West Kalimantan
    location.
-   A concise station statement or editorial headline.
-   One short supporting sentence.
-   Two prominent public-service actions:
    1.  **Jelajahi Peta TVRI Kalbar** --- links to the public internal
        building map.
    2.  **Program Magang** --- links to the internship portal.
-   A separate, consistently accessible TVRI Live action in the header.

**Layout**

-   Use a wide, cinematic image with a deliberate crop.
-   Use a deep-blue overlay or split composition only as needed to
    protect text contrast.
-   Keep headline and actions grouped in a clear text area.
-   Both primary actions must be visible without scrolling on common
    desktop sizes.
-   On mobile, stack the actions and ensure both remain easy to tap.

**CTA hierarchy**

The map and internship actions are the two featured homepage service
shortcuts. They should have comparable visual prominence. Do not make
one look like a disabled or insignificant tertiary link.

Suggested icon direction: - Map: map pin, map, or navigation icon. -
Internship: graduation cap, briefcase, or users icon.

Do not use emoji.

### 5.2 Latest news

-   Use an editorial layout with one lead story and a smaller list/grid
    of supporting stories.
-   Prioritize headline readability over decorative treatment.
-   Show category and publication date.
-   Use real, approved editorial photography.
-   Provide "Lihat Semua Berita".
-   Keep headline lengths and image crops consistent within the layout.

### 5.3 Live streaming

-   Provide a clearly identifiable live-streaming panel.
-   Use an actual stream/player integration supplied by the project.
-   Show a live indicator only when the stream is genuinely live.
-   Include a clear "Tonton Sekarang" action.
-   Provide graceful unavailable/error states if the stream is offline
    or cannot load.
-   Do not autoplay audio.

### 5.4 Featured programs

-   Present current and recurring programs with authentic thumbnails or
    approved artwork.
-   Each item should link to a program detail page where available.
-   Do not invent program titles, schedules, presenters, or
    descriptions.
-   Provide "Lihat Semua Program".

### 5.5 Broadcast schedule

-   Display the schedule in a simple, scannable list or table.
-   Include day/date context and local broadcast time (WIB).
-   Provide a clear route to the complete schedule.
-   Make the current or next program easy to identify only when schedule
    data is reliable.
-   Do not hardcode sample times as real broadcast information.

### 5.6 About TVRI Kalimantan Barat

-   Use a concise station introduction.
-   Include a real station/building image if approved.
-   Link to a detailed profile page.
-   Keep the tone institutional, informative, and human.

### 5.7 Gallery

-   Use authentic photos from newsroom activity, production, programs,
    events, and community engagement.
-   Keep a consistent crop and image quality.
-   Provide alt text and a route to the complete gallery.
-   Avoid using unrelated stock images to fill empty slots.

### 5.8 Footer

Include:

-   TVRI Kalimantan Barat logo/lockup and a concise public-service
    statement.
-   Main navigation.
-   Institutional information links.
-   Contact information and official social channels.
-   Privacy policy, terms, accessibility information if available, and
    sitemap.
-   Copyright notice.

Do not invent addresses, phone numbers, email addresses, or social
accounts. Use verified project content.

------------------------------------------------------------------------

## 6. Public Internal Map Portal

### 6.1 Purpose

The map portal is a public-facing wayfinding experience for visitors who
want to understand the TVRI Kalimantan Barat site layout and find
specific rooms or facilities.

It should feel like a practical visitor-navigation product, not a
decorative map illustration.

### 6.2 Key capabilities

Depending on available building data, support:

-   A site/building overview.
-   Building and floor selection.
-   A clear floor plan with labeled rooms.
-   Search by room name, department, service, or facility.
-   Room detail panels with name, floor, description, and relevant
    visitor information.
-   Route guidance from a selected starting point to a destination.
-   A visible route path and step-by-step directions.
-   A clear reset/clear route action.
-   Mobile-friendly navigation and map controls.

### 6.3 Map interface layout

Recommended desktop structure:

-   **Top bar:** TVRI Kalbar identity, page title, return-to-main-site
    link.
-   **Left panel:** search, building/floor selector, category filters,
    destination results.
-   **Main canvas:** interactive floor plan/map.
-   **Detail panel:** selected room or facility details and route
    action.

On smaller screens:

-   Keep the map as the main focus.
-   Convert search and destination lists into collapsible sheets or
    panels.
-   Keep zoom, floor selection, and route controls reachable.
-   Ensure route instructions remain readable without obscuring the map.

### 6.4 Map visual language

-   Use a restrained neutral base for the floor plan.
-   Use TVRI blue for selected rooms and route emphasis.
-   Use clear, consistent room labels.
-   Use distinct but accessible styles for entrances, stairs, elevators,
    restrooms, public facilities, and restricted areas.
-   Use a clear legend.
-   Show the user's selected origin and destination with different
    visual treatments.
-   Do not rely on color alone to distinguish room types.

### 6.5 Public access and safety

-   The map is public, but not every internal space must be publicly
    discoverable.
-   Only publish rooms and routes approved for public access.
-   Clearly mark restricted or staff-only areas without exposing
    sensitive operational details.
-   Do not expose security infrastructure, access-control locations,
    equipment vulnerabilities, or sensitive operational layouts.
-   If a destination is not publicly accessible, explain the limitation
    and direct visitors to the appropriate public contact/reception
    point.

### 6.6 Map interaction states

Design and implement:

-   Initial state with no selected destination.
-   Search results state.
-   Selected destination state.
-   Route preview state.
-   No route available state.
-   Empty search state.
-   Loading and map-data error states.
-   Mobile panel expanded/collapsed states.

------------------------------------------------------------------------

## 7. Internship Portal

### 7.1 Purpose

The internship portal is a dedicated public service for students from
**SMA/SMK and universities** who want to apply for an internship
placement at TVRI Kalimantan Barat.

It must communicate opportunities transparently: divisions, capacity,
requirements, duration, active interns, and queue availability.

This is an internship service, not a generic corporate recruitment page.
Do not position it as a full-time job vacancy portal unless a separate
recruitment feature is explicitly introduced.

### 7.2 Main user journey

1.  Visitor opens the internship portal.
2.  Visitor reads the program overview and eligibility.
3.  Visitor browses available divisions.
4.  Visitor opens a division detail page.
5.  Visitor checks capacity, requirements, placement duration, and
    current availability.
6.  Visitor submits an application or joins the waiting list.
7.  Visitor receives a clear application/queue status.
8.  Visitor can track the application using an appropriate secure
    method.
9.  When a placement becomes available, the next eligible person in the
    queue is notified according to the published policy.

### 7.3 Internship landing page

Recommended sections:

-   Hero with a clear "Program Magang TVRI Kalimantan Barat" heading.
-   Short introduction and eligibility summary.
-   How the internship process works.
-   Division availability overview.
-   Application requirements and required documents.
-   Current internship participants (only with approved public display
    and consent).
-   FAQ.
-   Application CTA and waiting-list explanation.

### 7.4 Division listing

Each division should have a clear, comparable summary:

-   Division name.
-   Short description of the work/learning area.
-   Available capacity.
-   Occupied capacity.
-   Remaining capacity.
-   Application status.
-   Internship duration or available period, if defined.
-   Link to division details.

Possible division categories may include Teknik & Transmisi, Produksi
Siaran, Pemberitaan, Multimedia & IT, and Administrasi. These are
examples only; use the actual divisions approved by TVRI Kalbar.

### 7.5 Capacity and status design

Capacity must be represented with explicit numbers and text, not color
alone.

Example display (illustrative only):

-   `2 / 4 slots occupied`
-   `2 slots available`
-   Status: `Pendaftaran Dibuka`

Recommended statuses:

  -----------------------------------------------------------------------
  Status                  Meaning                 Visual treatment
  ----------------------- ----------------------- -----------------------
  Open                    Capacity is available   Success/green + text
                          and applications are    
                          accepted                

  Limited                 Few slots remain        Warning/amber + text

  Full                    No current capacity;    Neutral or warning +
                          waiting list may be     text
                          open                    

  Waitlist closed         No capacity and no      Muted + text
                          queue intake            

  Temporarily unavailable Division is not         Muted + explanation
                          accepting applicants    
  -----------------------------------------------------------------------

Do not use an arbitrary progress bar as the only capacity indicator.
Pair any bar with readable numbers.

### 7.6 Division detail page

Include:

-   Division overview and learning objectives.
-   Typical tasks and supervised learning activities.
-   Skills or background that may be useful.
-   Eligibility and required documents.
-   Capacity and current status.
-   Internship period/duration.
-   Application steps and selection notes.
-   Current intern list, if public display is approved.
-   Waiting-list information.
-   A clear apply/join-waitlist action.

Do not promise a placement, certificate, allowance, or specific work
assignment unless it is confirmed by the institution.

### 7.7 Current interns and privacy

The portal may show current interns and their placement end dates to
make capacity transparent, but this is personal information and must be
handled carefully.

-   Publish names, photos, school/university, or end dates only with
    institutional approval and the individual's informed consent.
-   Prefer minimal public information, such as first name and
    institution, if full identity is unnecessary.
-   Never expose phone numbers, email addresses, student IDs, home
    addresses, application documents, or private notes.
-   Provide a clear privacy notice and retention policy.
-   Do not expose a public applicant list or queue position that reveals
    personal details.
-   Provide applicants with a secure status-tracking mechanism.

### 7.8 Waiting list and queue UX

When a division is full:

-   Explain that current capacity is full.
-   Show whether the waiting list is open.
-   Explain how the queue works and what happens when a slot becomes
    available.
-   Provide a "Gabung Antrean" action only when the queue is accepting
    applicants.
-   Explain that joining the queue is not a guarantee of placement.
-   Explain the notification and response window.
-   Allow applicants to withdraw from the queue.
-   Prevent duplicate active applications where appropriate.

When capacity becomes available:

-   The system should follow a transparent, documented queue policy.
-   Notify the next eligible applicant through the configured channel.
-   Set a clear response deadline.
-   If the applicant declines or does not respond, proceed according to
    the published policy.
-   Keep the status visible to the applicant.

The interface must not imply that the queue advances automatically
unless the backend workflow actually supports it.

### 7.9 Application form UX

-   Divide long forms into logical steps.
-   Explain why each field or document is required.
-   Use clear labels and validation messages in Indonesian.
-   Show upload requirements, file types, and size limits before upload.
-   Preserve entered data when validation fails where technically
    possible.
-   Provide a review step before final submission.
-   Show a confirmation screen with a reference number or secure
    tracking instructions.
-   Never display sensitive submitted documents publicly.

### 7.10 Internship states

Design complete states for:

-   No divisions currently published.
-   Division open.
-   Division almost full.
-   Division full with waiting list open.
-   Division full with waiting list closed.
-   Application draft.
-   Application submitted.
-   Under review.
-   Accepted.
-   Rejected.
-   Waitlisted.
-   Offered a newly available slot.
-   Offer accepted or expired.
-   Internship active.
-   Internship completed.
-   Application withdrawn.

Use plain-language explanations and next steps for every state.

------------------------------------------------------------------------

## 8. News, Programs, and Editorial Pages

### 8.1 News listing

-   Provide clear page title and concise introduction.
-   Support categories and pagination or progressive loading.
-   Use a strong lead story when editorially appropriate.
-   Keep card image ratios consistent.
-   Include publication date and category.
-   Provide search/filter controls only when they are useful and
    supported by the content volume.

### 8.2 News detail

Recommended structure:

-   Category and publication date.
-   Headline and optional summary/deck.
-   Author or newsroom credit, if supplied.
-   Lead image with caption and credit.
-   Readable article body with sensible line length.
-   Related stories.
-   Share controls.
-   Clear return to news listing.

Article body should be comfortable to read: approximately `65–80`
characters per line on desktop, with generous paragraph spacing. Do not
place the article in a narrow card surrounded by unnecessary UI.

### 8.3 Program listing and detail

-   Use authentic program imagery or approved artwork.
-   Show program title, description, and schedule only when verified.
-   Provide episode or video content where available.
-   Distinguish current, recurring, archived, and special programs.
-   Never invent presenter identities, schedules, or episode
    availability.

### 8.4 Schedule page

-   Make day/date selection obvious.
-   Display all times in WIB unless a different timezone is explicitly
    required.
-   Provide a readable timeline/list.
-   Distinguish program title from supporting description.
-   Show schedule update time if the data can change.
-   Provide empty and unavailable states.

------------------------------------------------------------------------

## 9. Photography and Media Direction

Photography is a major part of the visual identity. It must feel like
real broadcast journalism and regional documentation.

### 9.1 Preferred subjects

Use authentic, approved images of:

-   TVRI Kalbar reporters and presenters.
-   Newsroom and studio environments.
-   Camera operators, production crews, and field reporting.
-   Pontianak and recognizable West Kalimantan landmarks.
-   Kapuas River and surrounding communities.
-   Regional cultural activities and traditions.
-   Education, public services, sports, economy, and community events.
-   The actual TVRI Kalbar building and facilities, where appropriate.

### 9.2 Image treatment

-   Prefer natural lighting and realistic colors.
-   Use documentary/editorial compositions.
-   Avoid excessive color grading, artificial HDR, plastic-looking
    faces, or synthetic environments.
-   Do not fabricate TVRI signage, uniforms, studios, or identifiable
    staff.
-   Do not use generated images as documentary evidence.
-   Use image overlays only to support legibility.
-   Crop with `object-fit: cover` and set focal positions deliberately.
-   Always provide meaningful alt text for informative images.

### 9.3 Image ratios

Choose a ratio per content type and keep it consistent:

-   Hero: wide landscape, approximately `16:9` or wider.
-   Lead news: `16:9` or `3:2`.
-   News thumbnails: `16:9`.
-   Program artwork: use the actual supplied artwork ratio.
-   Gallery: consistent landscape crops unless the gallery is
    intentionally mixed.

Do not stretch images or mix inconsistent ratios within one row.

------------------------------------------------------------------------

## 10. Motion and Interaction

Motion should support orientation and feedback, not provide decoration.

-   Use short, restrained transitions, typically `150–250ms`.
-   Use subtle hover changes for links, buttons, and cards.
-   Use motion to clarify menus, drawers, tabs, and map interactions.
-   Avoid parallax-heavy hero sections, endless carousels, and
    auto-moving content.
-   Carousels must provide visible controls and should not move
    automatically unless there is a strong editorial reason.
-   Respect `prefers-reduced-motion`.
-   Do not autoplay video with sound.
-   Ensure every interactive component works with keyboard input.

------------------------------------------------------------------------

## 11. Accessibility and Usability

Target **WCAG 2.2 AA** as the accessibility baseline.

-   Use semantic HTML landmarks and heading order.
-   Provide visible keyboard focus.
-   Ensure text and controls have sufficient contrast.
-   Give form fields persistent labels, not placeholder-only labels.
-   Associate validation errors with their fields.
-   Provide alt text for informative images; use empty alt text for
    purely decorative images.
-   Make controls keyboard accessible.
-   Use descriptive link text; avoid repeated ambiguous labels such as
    "Click here".
-   Do not rely on color alone for status or selection.
-   Ensure touch targets are comfortably usable.
-   Provide captions/subtitles for video where available.
-   Support reduced motion.
-   Make map controls and directions accessible outside the visual map
    canvas where possible.

------------------------------------------------------------------------

## 12. Content and Localization

-   Default interface language: **Bahasa Indonesia**.
-   Use natural, concise, formal-but-friendly Indonesian.
-   Keep institutional copy factual and clear.
-   Avoid exaggerated marketing language and empty slogans.
-   Use consistent terms across the website: "Berita", "Program",
    "Jadwal Siaran", "Peta TVRI Kalbar", and "Program Magang".
-   Format dates in Indonesian.
-   Use WIB for local broadcast schedules.
-   Do not publish placeholder content, invented news, fake names,
    sample schedules, or fabricated institutional claims in production.
-   Clearly distinguish editorial content from promotional or
    institutional announcements.

------------------------------------------------------------------------

## 13. Data Integrity and Trust

This website represents a public broadcaster. Trust is more important
than visual novelty.

-   All news, schedules, program descriptions, contact details, staff
    information, internship capacity, and map destinations must come
    from approved data sources.
-   Mark unavailable or pending information honestly.
-   Do not show a "LIVE" label unless the stream is actually live.
-   Do not show an internship slot as available unless the capacity data
    confirms it.
-   Do not imply a room is publicly accessible unless that access is
    approved.
-   Show update timestamps where information is operational or
    time-sensitive.
-   Provide useful empty, loading, error, and offline states rather than
    hiding failures.

------------------------------------------------------------------------

## 14. Design Tokens and Component Consistency

Implement colors, typography, spacing, radii, and shadows as centralized
design tokens rather than scattering arbitrary values throughout the
codebase.

Suggested CSS custom properties:

``` css
:root {
  --color-brand-900: #102B55;
  --color-brand-800: #153B70;
  --color-brand-700: #0759A5;
  --color-brand-600: #1473C9;
  --color-brand-100: #E8F1FB;
  --color-brand-50: #F4F8FD;
  --color-accent-cyan: #12BCEB;

  --color-white: #FFFFFF;
  --color-surface: #F7F9FC;
  --color-surface-muted: #EEF2F6;
  --color-border: #DCE3EC;

  --color-text-primary: #14243B;
  --color-text-secondary: #53647A;
  --color-text-muted: #718096;

  --color-success: #16834A;
  --color-warning: #B7791F;
  --color-danger: #C43D3D;
  --color-info: #1769AA;

  --radius-sm: 6px;
  --radius-md: 8px;
  --radius-lg: 12px;

  --content-max-width: 1360px;
  --page-gutter: clamp(16px, 3.5vw, 56px);

  --shadow-subtle: 0 2px 10px rgb(16 43 85 / 6%);
}
```

These values are starting tokens. Align them with the existing project
architecture and official brand assets rather than introducing a
parallel styling system.

### 14.1 Component states

Every interactive component must define:

-   Default
-   Hover
-   Focus-visible
-   Active/pressed
-   Disabled
-   Loading, where applicable
-   Error or unavailable, where applicable

### 14.2 Reusable component families

Build reusable patterns for:

-   Global utility bar and header.
-   Main navigation and mobile navigation.
-   Primary, secondary, and text buttons.
-   Section heading with optional "View all" action.
-   News card and lead story.
-   Program card.
-   Live player panel.
-   Schedule row and day selector.
-   Breadcrumbs.
-   Status badge.
-   Capacity indicator.
-   Form field, file upload, and validation message.
-   Empty, loading, and error states.
-   Footer.

Do not create near-identical components with different styling for each
page. Extend shared components through clear variants.

------------------------------------------------------------------------

## 15. Technical Implementation Guidance

This document describes design behavior, not a mandate to rewrite the
application's architecture.

-   Follow the project's existing framework, routing, component
    conventions, and CSS strategy.
-   Reuse existing components and dependencies before adding new ones.
-   If the project uses Vue, prefer the established Vue component
    patterns already present.
-   If Tailwind CSS is installed, use the project's configured Tailwind
    setup; do not add Tailwind through a CDN.
-   If shadcn-vue or another component library is already present, use
    it selectively and restyle it to match this design system.
-   Use the existing icon library consistently (Lucide is preferred when
    already installed).
-   Keep business logic, data access, and presentation concerns
    appropriately separated.
-   Do not replace working functionality merely to match a visual
    reference.
-   Do not introduce new dependencies for simple UI needs.
-   Ensure all pages work at mobile, tablet, and desktop widths.

------------------------------------------------------------------------

## 16. AI Agent Rules --- Mandatory Design Checklist

Before considering any page or component complete, verify the following:

### Brand and visual quality

-   [ ] Does it look like a professional public broadcaster?
-   [ ] Is the TVRI blue identity used consistently and with restraint?
-   [ ] Does it avoid generic AI-template styling?
-   [ ] Are typography, spacing, and alignment deliberate?
-   [ ] Are real and approved assets used where available?

### UX and content

-   [ ] Is the page's primary purpose immediately clear?
-   [ ] Is the main action obvious?
-   [ ] Are labels and copy natural Indonesian?
-   [ ] Are loading, empty, error, and disabled states considered?
-   [ ] Is all displayed data genuine or clearly identified as
    illustrative?

### Responsive behavior

-   [ ] Does the layout work on mobile, tablet, and desktop?
-   [ ] Are navigation and controls usable by touch?
-   [ ] Do tables, maps, media, and forms adapt intentionally?
-   [ ] Is content order still logical on narrow screens?

### Accessibility

-   [ ] Is semantic structure correct?
-   [ ] Is keyboard focus visible?
-   [ ] Is contrast sufficient?
-   [ ] Are form labels and validation messages accessible?
-   [ ] Are informative images described with alt text?

### Implementation discipline

-   [ ] Have existing project patterns and components been checked
    first?
-   [ ] Have unnecessary dependencies and refactors been avoided?
-   [ ] Are shared design tokens used instead of arbitrary one-off
    values?
-   [ ] Do all interactive states have a coherent design?

**If a proposed visual treatment conflicts with this document, follow
this document unless an explicit product or brand decision overrides
it.**

------------------------------------------------------------------------

## 17. Final Design Principle

The TVRI Kalimantan Barat website should feel like a trusted regional
broadcast institution with a modern digital service layer.

Its visual identity comes from **editorial discipline, authentic
regional storytelling, broadcast credibility, clear public information,
and practical services** --- not from decorative effects.

Every page should answer three questions quickly:

1.  Where am I?
2.  What useful information or service can I access here?
3.  What is the clearest next action?

Design for the public first. Keep the interface calm, confident,
accessible, and unmistakably TVRI Kalimantan Barat.
