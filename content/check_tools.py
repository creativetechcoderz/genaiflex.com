"""Check tool page JSON files against STYLE-GUIDE.md and build an HTML review preview.

Usage:  python -I content/check_tools.py [preview.html]
Checks every content/tools/*.json; writes the preview when a path is given.
"""
import html
import json
import pathlib
import re
import sys

ROOT = pathlib.Path(__file__).resolve().parent
TOOLS = sorted((ROOT / "tools").glob("*.json"))
REQUIRED = ["slug", "title", "excerpt", "content_html", "price_type", "official_url", "company",
            "platforms", "verdict", "best_for", "not_for", "hands_on", "key_features", "use_cases_text",
            "pros", "cons", "pricing_plans", "pricing_detail", "pricing_source", "pricing_checked",
            "tool_faq", "seo_title", "seo_description", "sources", "notes_for_owner"]
HYPE = ["revolutionary", "game-changer", "game changer", "unleash", "supercharge", "cutting-edge",
        "seamless", "unlock the power", "in today's fast-paced", "elevate your"]


def lines(value):
    return [l.strip() for l in str(value).splitlines() if l.strip()]


def check(data):
    problems = []
    for key in REQUIRED:
        if key not in data:
            problems.append(f"missing field {key}")
    if problems:
        return problems
    if len(data["seo_title"]) > 60:
        problems.append(f"seo_title {len(data['seo_title'])} chars (max 60)")
    if not 140 <= len(data["seo_description"]) <= 160:
        problems.append(f"seo_description {len(data['seo_description'])} chars (want 140-155)")
    if len(data["excerpt"]) > 160:
        problems.append(f"excerpt {len(data['excerpt'])} chars (max 160)")
    if data["price_type"] not in ("free", "freemium", "paid"):
        problems.append("price_type must be free/freemium/paid")
    if data["hands_on"]:
        problems.append("hands_on must be empty (owner only)")
    if not re.fullmatch(r"\d{4}-\d{2}-\d{2}", data["pricing_checked"]):
        problems.append("pricing_checked must be YYYY-MM-DD")
    words = len(re.sub(r"<[^>]+>", " ", data["content_html"]).split())
    if not 300 <= words <= 700:
        problems.append(f"content_html {words} words (want 350-600)")
    if re.search(r"<(?!/?(p|h3|ul|ol|li|a|strong|em)\b)[a-z]", data["content_html"]):
        problems.append("content_html uses tags other than p/h3/ul/li/a/strong/em")
    for line in lines(data["pricing_plans"]):
        if line.count("|") != 2:
            problems.append(f"pricing line needs 3 parts: {line[:60]}")
    for line in lines(data["tool_faq"]):
        if line.count("|") != 1:
            problems.append(f"FAQ line needs exactly one '|': {line[:60]}")
    for key, low, high in [("best_for", 3, 5), ("not_for", 2, 4), ("key_features", 5, 8),
                           ("use_cases_text", 4, 6), ("pros", 3, 5), ("cons", 3, 5), ("tool_faq", 4, 6)]:
        n = len(lines(data[key]))
        if not low <= n <= high:
            problems.append(f"{key} has {n} lines (want {low}-{high})")
    text = json.dumps(data, ensure_ascii=False).lower()
    for word in HYPE:
        if word in text:
            problems.append(f"hype word: {word}")
    if not data["sources"]:
        problems.append("no sources")
    return problems


def ul(value):
    return "<ul>" + "".join(f"<li>{html.escape(l)}</li>" for l in lines(value)) + "</ul>"


def preview(pages):
    out = ["<!DOCTYPE html><html lang='en'><head><meta charset='utf-8'><meta name='viewport' content='width=device-width,initial-scale=1'>",
           "<title>Tool pages for review</title><style>",
           "body{font:16px/1.65 system-ui,sans-serif;color:#1e293b;background:#f5f7fb;margin:0}main{max-width:900px;margin:0 auto;padding:24px}",
           "nav{position:sticky;top:0;background:#fff;border-bottom:1px solid #e2e8f0;padding:10px 24px;z-index:1}nav a{margin-right:14px}",
           "article{background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:28px;margin:24px 0}h1{margin:.2em 0}",
           ".seo{background:#f1f5f9;border-radius:10px;padding:12px 14px;font-size:14px}.seo b{color:#1a0dab}",
           ".verdict{background:#f4f3ff;border:1px solid #dcd9fb;border-radius:12px;padding:14px 18px}",
           ".grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}table{border-collapse:collapse;width:100%}th,td{border:1px solid #e2e8f0;padding:8px 10px;text-align:left;vertical-align:top}",
           ".notes{background:#fff7ed;border:1px solid #fed7aa;border-radius:10px;padding:12px 14px}.bad{color:#b91c1c}.ok{color:#15803d}small{color:#64748b}",
           "@media(max-width:640px){.grid{grid-template-columns:1fr}}</style></head><body>",
           "<nav>" + "".join(f"<a href='#{html.escape(p['slug'])}'>{html.escape(p['title'])}</a>" for p, _ in pages) + "</nav><main>",
           "<p>Draft tool pages for review. Nothing here is on the live site yet. Orange boxes are notes for you to check.</p>"]
    for p, problems in pages:
        e = html.escape
        out.append(f"<article id='{e(p['slug'])}'>")
        out.append(f"<div class='seo'>Google result preview:<br><b>{e(p['seo_title'])}</b><br>genaiflex.com/ai-tools/{e(p['slug'])}/<br>{e(p['seo_description'])}</div>")
        out.append(f"<h1>{e(p['title'])}</h1><p>{e(p['excerpt'])}</p>")
        out.append(f"<p><small>{e(p['price_type'].title())} · {e(p['company'])} · {e(p['platforms'])} · pricing checked {e(p['pricing_checked'])}</small></p>")
        out.append(f"<div class='verdict'><h2>Our Verdict</h2><p>{e(p['verdict'])}</p><div class='grid'><div><h3>Best for</h3>{ul(p['best_for'])}</div><div><h3>Not ideal for</h3>{ul(p['not_for'])}</div></div></div>")
        out.append(f"<h2>Overview</h2>{p['content_html']}")
        out.append(f"<h2>Key Features</h2>{ul(p['key_features'])}<h2>Use Cases</h2>{ul(p['use_cases_text'])}")
        out.append(f"<div class='grid'><div><h2>Strengths</h2>{ul(p['pros'])}</div><div><h2>Considerations</h2>{ul(p['cons'])}</div></div>")
        rows = "".join("<tr>" + "".join(f"<td>{e(c.strip())}</td>" for c in l.split("|")) + "</tr>" for l in lines(p["pricing_plans"]))
        out.append(f"<h2>{e(p['title'])} Pricing</h2><table><tr><th>Plan</th><th>Price (USD)</th><th>What you get</th></tr>{rows}</table><p>{e(p['pricing_detail'])}</p>")
        out.append(f"<p><small>Source: <a href='{e(p['pricing_source'])}'>{e(p['pricing_source'])}</a></small></p>")
        faq = "".join(f"<h3>{e(l.split('|')[0].strip())}</h3><p>{e(l.split('|',1)[1].strip())}</p>" for l in lines(p["tool_faq"]) if "|" in l)
        out.append(f"<h2>Frequently Asked Questions</h2>{faq}")
        src = "".join(f"<li><a href='{e(s.get('url',''))}'>{e(s.get('title',''))}</a> <small>{e(s.get('used_for',''))}</small></li>" for s in p["sources"])
        out.append(f"<h2>Sources used</h2><ol>{src}</ol>")
        if p.get("notes_for_owner"):
            out.append(f"<div class='notes'><b>Notes for you:</b> {e(p['notes_for_owner'])}</div>")
        status = "<p class='ok'>Passes the style-guide checks.</p>" if not problems else "<p class='bad'>Check problems: " + e("; ".join(problems)) + "</p>"
        out.append(status + "</article>")
    out.append("</main></body></html>")
    return "\n".join(out)


def main():
    sys.stdout.reconfigure(encoding="utf-8")
    pages, failed = [], False
    for path in TOOLS:
        try:
            data = json.loads(path.read_text(encoding="utf-8"))
        except json.JSONDecodeError as err:
            print(f"{path.name}: INVALID JSON {err}")
            failed = True
            continue
        problems = check(data)
        failed |= bool(problems)
        print(f"{path.name}: " + ("OK" if not problems else "; ".join(problems)))
        if "slug" in data:
            pages.append((data, problems))
    if len(sys.argv) > 1 and pages:
        pathlib.Path(sys.argv[1]).write_text(preview(pages), encoding="utf-8")
        print("preview written:", sys.argv[1])
    sys.exit(1 if failed else 0)


if __name__ == "__main__":
    main()
