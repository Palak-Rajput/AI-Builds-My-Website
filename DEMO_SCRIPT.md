# 5-Minute Demo Video Recording Script & Screen Guide

**Project:** "AI Builds My Website" (Websites.co.in Assignment)  
**Target Duration:** Exactly 4:45 – 5:00 minutes  
**Local Dev Server URL:** `http://127.0.0.1:8000`

---

## ⏱️ Quick Timeline Overview

| Timestamp | Screen to Open | Focus / Key Feature Demonstrated |
| :--- | :--- | :--- |
| **0:00 – 0:40** | `http://127.0.0.1:8000` (Dashboard) | Problem statement, Laravel + MySQL stack, Golden Rule introduction. |
| **0:40 – 2:00** | `http://127.0.0.1:8000/builder/create` ➔ Editor | **Business 1 (Apex Dental Care)**: Ingesting files, prompt injection defense, phone number conflict resolution. |
| **2:00 – 3:15** | `http://127.0.0.1:8000/builder/1/edit` (Editor) | **Interactive Visual Builder**: Responsive viewports, section toggles, **AI Section Regeneration** with custom prompt, theme styling. |
| **3:15 – 4:10** | `http://127.0.0.1:8000/builder/2/edit` (Editor) | **Business 2 (Artisan Roast Cafe)**: Duplicate business names disambiguation, Instagram anti-scraping fallback. |
| **4:10 – 5:00** | `http://127.0.0.1:8000/site/apex-dental-chicago` | **Public Publishing & Lead Capture**: Live site, SEO/Schema.org, submitting contact form, MySQL persistence & wrap-up. |

---

## 🎬 Detailed Step-by-Step Script

---

### Segment 1: Introduction & Architecture
⏱ **Time:** `0:00 – 0:40` (40 seconds)  
🖥 **Screen to Open:** `http://127.0.0.1:8000` (Home Dashboard)  
🖱 **Action on Screen:**
- Start on the Dashboard homepage.
- Hover over the top headline *"Turn any business footprint into a ready-to-publish website"*.
- Scroll down slightly to show the 4 architecture cards (*MySQL Persistence*, *Conflict Engine*, *Prompt Injection Filter*, *Zero Downtime Fallback*).

🎙 **What to Say:**
> *"Hi! Welcome to my demonstration of 'AI Builds My Website' for Websites.co.in.*
>
> *Small business owners already have fragments of their business — brochures, price lists, social media links, and Google listings. But they don't have the time or coding skills to build a proper website.*
>
> *I built this full-stack application using **Laravel 10**, **MySQL 8.0**, **Google Gemini AI**, and **Tailwind CSS**. It follows our core **Golden Rule: Never invent facts. If unsure, ask the user.** Everything is backed by defensive edge-case handling: conflict resolution, prompt injection defense, and graceful fallback if AI services go offline.*
>
> *Let's build ready-to-publish websites for two real businesses right now."*

---

### Segment 2: Business 1 – Apex Dental Care (Files, Security & Conflict Resolution)
⏱ **Time:** `0:40 – 2:00` (80 seconds)  
🖥 **Screen to Open:** `http://127.0.0.1:8000/builder/create`  
🖱 **Action on Screen:**
1. Click **"Build New Website"** (or open `/builder/create`).
2. Click the quick preset button: **"🦷 Apex Dental (Chicago)"** to auto-fill the business info, Google Maps link, and social URLs.
3. Point out the upload area and show that we have two real files:
   - Clinic Brochure (`storage/demo_assets/apex_dental_brochure.txt`)
   - Fee Schedule CSV (`storage/demo_assets/apex_dental_price_list.csv`)
4. Click **"Generate My Website"** (or click the preloaded Apex Dental card from the dashboard).
5. When the editor loads (`/builder/1/edit`), point directly to the **Amber Alert Bar** at the top.
6. Click **"Resolve Conflicts"** to open the Conflict Modal.
7. Show the two conflicting phone numbers (`+1 (312) 555-0188` from brochure vs `+1 (312) 555-0199` from Google listing). Click **"Select This"** on the first number.
8. Click the **"Audit"** tab on the left sidebar to show the **Prompt Injection Flagged** security log!

🎙 **What to Say:**
> *"First, let's create a site for **Apex Dental Care**, a healthcare clinic on Michigan Avenue in Chicago.*
>
> *I've provided their clinic brochure and a services CSV containing 7 exact clinical procedure prices. Notice two crucial edge cases handled right here:*
>
> *First, **Prompt Injection Defense**: In the uploaded brochure, there was a hidden adversarial line trying to force the AI to set all prices to zero. Our security firewall in PHP instantly sanitized and neutralized that directive, logging it right here in the audit trail without executing it.*
>
> *Second, **Sources That Disagree**: Notice this amber alert bar. The brochure listed `(312) 555-0188`, while their Google Maps profile listed `(312) 555-0199`. Rather than guessing or hallucinating, our app pauses and asks the business owner to confirm the correct number with one click. Let's select `0188` — the conflict is instantly resolved in MySQL!"*

---

### Segment 3: Live Visual Editor & AI Section Regeneration
⏱ **Time:** `2:00 – 3:15` (75 seconds)  
🖥 **Screen to Open:** `http://127.0.0.1:8000/builder/1/edit` (Apex Dental Editor)  
🖱 **Action on Screen:**
1. Point to the **Facts** tab on the left sidebar: show the verified facts manifest (7 extracted prices: $95 cleaning, $350 Zoom whitening, $950 crown).
2. Click the **Tablet** icon, then **Mobile** icon on the top viewport switcher to show the iframe dynamically resizing! Switch back to **Desktop**.
3. In the left sidebar under the **Sections** tab, find the **Services** section.
4. Click the purple **Sparkles (AI Regenerate)** icon next to Services.
5. In the modal, type in the prompt:
   `"Highlight a weekend special 20% discount on in-office Zoom whitening for new patients."`
6. Click **"Regenerate Now"**. The modal closes, section reloads, and the preview iframe reflects the updated text!
7. Switch to the **Theme** tab: change the primary color or pick **"Corporate Trust"** to show instant live style switching.

🎙 **What to Say:**
> *"Now we're in the live visual website builder. On the left is our control dock, and on the right is a live, responsive preview iframe.*
>
> *Notice our Golden Rule tab: **Facts Manifest**. It shows the 7 verified treatments and exact dollar prices extracted straight from the CSV. Not a single price was invented.*
>
> *We can easily test responsive viewports — desktop, tablet, and mobile.*
>
> *Now, one of our key requirements: **Regenerate a single section with AI**. Suppose Dr. Vance wants to run a promotion. I'll click the AI sparkle button on the Services section and enter: 'Highlight a weekend special 20% discount on in-office Zoom whitening'.*
>
> *I click Regenerate — the AI updates only this section, preserving all other verified data, and hot-reloads the preview. We can also customize theme palettes, fonts, and reorder sections effortlessly."*

---

### Segment 4: Business 2 – Artisan Roast Cafe (Disambiguation & Social Scraping Fallback)
⏱ **Time:** `3:15 – 4:10` (55 seconds)  
🖥 **Screen to Open:** `http://127.0.0.1:8000/builder/2/edit` (Artisan Roast Cafe Editor)  
*(You can click "Dashboard" -> "Open Editor" on Artisan Roast Cafe)*  
🖱 **Action on Screen:**
1. Open the Artisan Roast Cafe editor.
2. Point out the warm roasted coffee theme (amber/brown palette) and font (`Poppins`).
3. Point to the top alert bar: **"Edge Cases Detected: Multiple businesses with similar names identified"**.
4. Click **"Select Exact Location"** to open the Disambiguation Modal.
5. Show the two detected branches in Seattle:
   - Branch 1: `Capitol Hill - 1218 Pike St`
   - Branch 2: `Pioneer Square - 112 1st Ave S`
6. Click **"Confirm Location"** on the Capitol Hill branch.
7. Click the **Audit** tab to highlight the **Instagram Anti-Scraping Fallback** log.

🎙 **What to Say:**
> *"Now let's examine our second real business: **Artisan Roast Cafe** in Seattle, Washington.*
>
> *Notice how the AI automatically detected the category and applied a warm artisanal coffee theme with Poppins typography.*
>
> *Here we demonstrate two more critical edge cases:*
>
> *1. **Duplicate Business Names (Disambiguation)**: During web search, our engine detected multiple branches for Artisan Roast in Seattle — Capitol Hill versus Pioneer Square. Instead of guessing, it surfaces this clean Disambiguation Modal. The owner confirms 'Capitol Hill', and the exact address is locked in.*
>
> *2. **Social Sites That Block Scraping**: When scraping their Instagram profile, Instagram's login wall blocked direct DOM scraping. Instead of throwing an HTTP 500 error, our scraper caught the 302 redirect, logged an anti-scraping fallback audit, and used public metadata and web snippets to build the profile seamlessly with zero downtime."*

---

### Segment 5: Public Publishing, Live Lead Capture & Wrap-up
⏱ **Time:** `4:10 – 5:00` (50 seconds)  
🖥 **Screen to Open:** Back to Apex Dental editor ➔ Click **"Publish Website"** ➔ Opens `http://127.0.0.1:8000/site/apex-dental-chicago`  
🖱 **Action on Screen:**
1. Click **"Publish Website"**. Show the green **"Published"** pill appear.
2. Click **"View Live"** to open `http://127.0.0.1:8000/site/apex-dental-chicago` in a full browser tab.
3. Quickly scroll through the beautiful, responsive published site:
   - Hero banner with CTA
   - About section with Dr. Elena Vance
   - Clinical services grid with exact prices ($95, $350, etc.)
   - Operating hours table with "Open Today" badge
4. Stop at the **Contact Form** at the bottom.
5. Fill out a sample patient inquiry:
   - Name: `Michael Scott`
   - Email: `michael@example.com`
   - Phone: `(312) 555-4921`
   - Message: `I would like to book a Zoom whitening session this Friday.`
6. Click **"Request Appointment"** ➔ Green success banner appears!
7. Bring up terminal or mention MySQL test suite passing with 17 tests.

🎙 **What to Say:**
> *"Now for the final step: publishing to a public URL.*
>
> *I click **'Publish Website'**, and our site is instantly live at `/site/apex-dental-chicago`. Notice the fast page speed, responsive navigation, OpenGraph tags, and Schema.org LocalBusiness metadata for Google SEO.*
>
> *Let's test lead generation. A new patient enters their name, email, and message requesting an appointment. When they submit, the inquiry is stored immediately in our MySQL `inquiries` table, ready for the business owner to review.*
>
> *To summarize:*
> - *We built full multi-input extraction for PDFs, price lists, links, and search.*
> - *We enforced the Golden Rule to eliminate hallucinations.*
> - *We solved all 5 edge cases: duplicate names, conflicting sources, anti-scraping walls, prompt injections, and AI downtime fallback.*
> - *Our complete PHPUnit test suite has 17 automated tests passing with 100% success.*
>
> *Thank you so much for reviewing my assignment for Websites.co.in. I'm excited for the next interview round!"*

---

## 💡 Quick Tips for Recording
1. **Screen Resolution:** Record at 1080p (1920x1080) for crisp typography.
2. **Browser:** Use Google Chrome in clean full-screen mode (F11 or maximize).
3. **Database Pre-state:** Before recording, run `php artisan migrate:fresh --seed` so both businesses are fresh and ready.
4. **Tool Recommendation:** Use [Loom](https://www.loom.com) or [OBS Studio]. Loom allows instant shareable link generation with webcam picture-in-picture!
