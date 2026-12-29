"""Share images (1200x675) for tool pages, news stories, comparison pages and the site.

Each card shows the page's own headline, so every page has a distinct image instead of
reused stock photos. Output: genai-flex/assets/cards/{tools,news,compare}/{slug}.jpg and
genai-flex/assets/cards/default.jpg. Existing cards are kept unless --force is given.

  python content/make_cards.py            # every card that is missing
  python content/make_cards.py --news     # only news cards (used by publish-news.yml)
  python content/make_cards.py --force    # redraw everything
"""
import json, pathlib, re, runpy, sys
from PIL import Image, ImageDraw, ImageFont

ROOT = pathlib.Path(__file__).resolve().parents[1]
OUT = ROOT / "genai-flex" / "assets" / "cards"
W, H = 1200, 675
FORCE = "--force" in sys.argv

TOPIC_COLOURS = {
    "Model Launches": (124, 116, 224), "Product Updates": (56, 189, 248),
    "Policy & Regulation": (251, 191, 36), "Funding & Business": (52, 211, 153),
    "Research": (244, 114, 182), "Safety & Security": (248, 113, 113),
}
MONTHS = ["January", "February", "March", "April", "May", "June", "July", "August",
          "September", "October", "November", "December"]


def font(size):
    return ImageFont.load_default(size=size)


def wrap(draw, text, fnt, width, max_lines):
    words, lines, line = text.split(), [], ""
    for w in words:
        test = (line + " " + w).strip()
        if draw.textlength(test, font=fnt) <= width:
            line = test
        else:
            lines.append(line)
            line = w
    lines.append(line)
    if len(lines) > max_lines:
        lines = lines[:max_lines]
        while draw.textlength(lines[-1] + "…", font=fnt) > width:
            lines[-1] = lines[-1].rsplit(" ", 1)[0]
        lines[-1] += "…"
    return lines


def card(path, kicker, title, footer, accent=(124, 116, 224)):
    if path.exists() and not FORCE:
        return False
    img = Image.new("RGB", (W, H), (15, 23, 42))
    px = img.load()
    for y in range(H):  # soft diagonal glow in the accent colour
        for x in range(0, W, 4):
            t = max(0.0, 1 - (((x - W) ** 2 + (y + 100) ** 2) ** 0.5) / 1100)
            c = tuple(int(b + (a - b) * t * 0.55) for a, b in zip(accent, (15, 23, 42)))
            for dx in range(4):
                px[x + dx, y] = c
    d = ImageDraw.Draw(img)
    d.rectangle([0, 0, 14, H], fill=accent)
    d.text((80, 70), kicker.upper(), font=font(30), fill=accent, stroke_width=1, stroke_fill=accent)
    size = 72
    while True:
        f = font(size)
        lines = wrap(d, title, f, W - 160, 4)
        if len(lines) <= 3 or size <= 54:
            break
        size -= 6
    y = 150
    for line in lines:
        d.text((80, y), line, font=f, fill=(248, 250, 252), stroke_width=2, stroke_fill=(248, 250, 252))
        y += int(size * 1.22)
    d.line([80, H - 120, W - 80, H - 120], fill=(51, 65, 85), width=2)
    d.text((80, H - 92), "Gen AI Flex", font=font(36), fill=(248, 250, 252), stroke_width=1, stroke_fill=(248, 250, 252))
    d.text((W - 80, H - 88), footer, font=font(28), fill=(203, 213, 225), anchor="ra")
    path.parent.mkdir(parents=True, exist_ok=True)
    img.save(path, "JPEG", quality=86, optimize=True, progressive=True)
    return True


def nice_date(iso):
    y, m, d = iso.split("-")
    return f"{int(d)} {MONTHS[int(m) - 1]} {y}"


def news_cards():
    made = 0
    for f in sorted((ROOT / "content" / "news").glob("*.json")):
        s = json.loads(f.read_text(encoding="utf-8"))
        if s.get("type") != "ai_news" or not s.get("slug"):
            continue
        date = re.match(r"\d{4}-\d{2}-\d{2}", f.name).group(0)
        topic = s.get("news_topic", "AI News")
        made += card(OUT / "news" / f"{s['slug']}.jpg", f"AI News · {topic}", s["title"],
                     nice_date(date), TOPIC_COLOURS.get(topic, (124, 116, 224)))
    return made


CATEGORY_NAMES = {
    "chatbots-assistants": "AI Chatbots & Assistants", "coding-development": "AI Coding Tools",
    "design-ui": "AI Design Tools", "image-generation": "AI Image Generators",
    "productivity": "AI Productivity Tools", "research-data": "AI Research Tools",
    "video-animation": "AI Video Tools", "writing-content": "AI Writing Tools",
    "audio-music": "AI Audio & Music Tools", "marketing-seo": "AI Marketing & SEO Tools",
}


def tool_cards():
    made = 0
    for f in sorted((ROOT / "content" / "tools").glob("*.json")):
        t = json.loads(f.read_text(encoding="utf-8"))
        if not t.get("slug") or not t.get("title"):
            continue
        kicker = "AI Tool Guide" + (" · " + CATEGORY_NAMES[t["tool_category"]] if t.get("tool_category") in CATEGORY_NAMES else "")
        title = f"{t['title']}: plans, prices and who it is for"
        made += card(OUT / "tools" / f"{t['slug']}.jpg", kicker, title, "Prices in USD")
    return made


def compare_cards():
    pages = runpy.run_path(str(ROOT / "content" / "pages" / "build_comparisons.py"), run_name="cards")["PAGES"]
    made = 0
    for p in pages:
        made += card(OUT / "compare" / f"{p['slug']}.jpg", "Side-by-side comparison", p["title"], "Plans and prices in USD", (56, 189, 248))
    return made


if __name__ == "__main__":
    made = news_cards()
    if "--news" not in sys.argv:
        made += tool_cards() + compare_cards()
        made += card(OUT / "default.jpg", "AI tools directory and AI news", "Find, compare and understand the best AI tools", "genaiflex.com")
    print(f"cards written: {made}")
