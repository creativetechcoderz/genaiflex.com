# Gen AI Flex tool page style guide

Every tool page is one JSON file in `content/tools/{slug}.json`. The fields map 1:1 to the
theme's "Tool details" box (theme v1.1.0), so the file can be imported without retyping.

## Audience and voice
- Global readers (US, UK, EU, Asia). English, USD prices, no country-specific angle.
- People choosing a tool: plain words, short sentences, concrete facts. No hype
  ("revolutionary", "game-changer", "unleash"), no filler, no keyword stuffing.
- Be fair: say who it suits and who should pick something else.

## Accuracy rules (non-negotiable)
- Every price, plan name, limit, model name and feature must come from the tool's
  **official** pages (pricing page, help centre, official blog/changelog), checked on the day of
  writing. Third-party articles may be used only to find things, never as the source of a fact.
- Never invent a number. If a plan's price is not published (e.g. "Contact sales"), say so.
- If official pages disagree or something is unclear, leave it out of the page and explain it in
  `notes_for_owner`.
- **Never claim hands-on testing.** Leave `hands_on` empty; it is for the owner's own notes.
- Never copy sentences from the vendor or other sites; write everything fresh.
- Regional prices vary: use the US-dollar prices shown on the official page.

## Google guidelines
- Follow Search Essentials and people-first content guidance.
- `seo_title`: at most 60 characters, unique, includes the tool name. Pattern idea:
  "ChatGPT Review 2026: Plans, Pricing & Who It's For".
- `seo_description`: 140–155 characters, factual, no clickbait.
- FAQ answers: direct and factual, the answer first, at most about 60 words each.
- No claims that cannot be checked from the page's own sources.

## Fields
| Field | Format | Notes |
|---|---|---|
| `slug` | text | Existing URL slug; do not change. |
| `title` | text | Tool name as the brand writes it. |
| `excerpt` | text | One sentence, at most 160 characters: what it is and for whom. Shown under the H1. |
| `content_html` | HTML | The Overview: 350–600 words. `<p>`, `<h3>`, `<ul>` only (the template supplies the H2 "Overview"). Cover what it is, what it does well, how it has changed recently, how it compares with its closest 2–3 rivals (link them as `/ai-tools/{slug}/` when they exist in the directory list below). |
| `price_type` | `free` / `freemium` / `paid` | |
| `official_url` | URL | Product homepage. |
| `company` | text | e.g. "OpenAI". |
| `platforms` | text | Comma-separated, e.g. "Web, iOS, Android, Windows, macOS". Only platforms with an official app. |
| `verdict` | text | 2–4 sentences: the honest bottom line. |
| `best_for` | lines | 3–5 lines, each a type of user or task. |
| `not_for` | lines | 2–4 lines. |
| `hands_on` | text | Always "" (owner only). |
| `key_features` | lines | 5–8 lines, each "Feature: one short explanation". |
| `use_cases_text` | lines | 4–6 lines. |
| `pros` | lines | 3–5 lines. |
| `cons` | lines | 3–5 lines. |
| `pricing_plans` | lines | One per line: `Plan | Price | What you get`. Price like "$20/month", "$25/user/month (billed annually)", "Free", "Contact sales". Individual plans first, then team/business. API pricing goes in `pricing_detail` only if relevant. |
| `pricing_detail` | text | 1–3 sentences: billing notes, annual vs monthly, usage limits. |
| `pricing_source` | URL | The official pricing page used. |
| `pricing_checked` | `YYYY-MM-DD` | Date you read the pricing page. |
| `tool_faq` | lines | 4–6 lines: `Question | Answer`. No "|" inside text. |
| `seo_title` | text | ≤ 60 characters. |
| `seo_description` | text | 140–155 characters. |
| `sources` | list | Every URL used, each `{"title": "...", "url": "...", "used_for": "..."}`. |
| `notes_for_owner` | text | Anything uncertain, conflicting, or worth a human check. |

Lines fields are JSON strings with `\n` between lines.

## Directory tools that can be linked (as /ai-tools/{slug}/)
pika, heygen, replit, cursor, ideogram, leonardo-ai, deepl-write, notion-ai, grammarly,
microsoft-copilot, google-gemini, adobe-firefly, canva-ai, claude, perplexity-ai, runway-ml,
jasper-ai, github-copilot, midjourney, chatgpt, udio, suno, elevenlabs, descript, capcut

## New tools (not yet in the directory)
Add three extra fields:
| Field | Format | Notes |
|---|---|---|
| `new_tool` | `true` | Marks a page the importer must create (as a draft). |
| `tool_category` | slug | One of: writing-content, image-generation, video-animation, coding-development, productivity, audio-music, research-data, chatbots-assistants, design-ui |
| `use_cases` | list of slugs | Any of: content-creation, image-design, coding-development, marketing, video-production, research-fact-checking, productivity |
