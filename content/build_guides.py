"""Refresh the 9 blog guides (29 Dec 2026): tidy pasted markup, add price tables and links.

Prices come from content/tools/*.json, which were checked on official pages on 28-29 Dec 2026.
Writes genai-flex/updates/2026-12-29-06-guides-refresh.json (type post_edit).
"""
import json, os, html
os.chdir(os.path.dirname(os.path.abspath(__file__)))

def tool(slug):
    return json.load(open(f'tools/{slug}.json', encoding='utf-8'))

def plans(slug):
    return [l.split(' | ') for l in tool(slug)['pricing_plans'].split('\n')]

def free_plan(slug):
    p = plans(slug)
    return 'Yes' if p[0][1].strip().lower() == 'free' else 'No'

def entry_paid(slug):
    for name, price, *_ in plans(slug):
        if price.strip().lower() not in ('free', 'contact sales'):
            return f'{name}: {price}'
    return 'Contact sales'

def table(slugs, caption):
    rows = ''.join(
        f'<tr><td><a href="/ai-tools/{s}/">{html.escape(tool(s)["title"])}</a></td><td>{free_plan(s)}</td>'
        f'<td>{html.escape(entry_paid(s))}</td></tr>' for s in slugs)
    return (f'<h2>{caption}</h2>\n<p>Prices are in US dollars, taken from each company\'s official pricing page in December 2026. '
            'They can change, so confirm on the tool\'s own site before you buy. Each name links to our full review.</p>\n'
            f'<table><thead><tr><th>Tool</th><th>Free plan</th><th>First paid plan</th></tr></thead><tbody>{rows}</tbody></table>\n')

COMPARE = {
    'chatgpt-vs-claude-vs-gemini': 'ChatGPT vs Claude vs Gemini',
    'midjourney-vs-adobe-firefly-vs-ideogram': 'Midjourney vs Adobe Firefly vs Ideogram',
    'cursor-vs-github-copilot-vs-replit': 'Grok Build (Cursor) vs GitHub Copilot vs Replit',
    'elevenlabs-vs-descript': 'ElevenLabs vs Descript',
    'runway-vs-pika-vs-heygen': 'Runway vs Pika vs HeyGen',
    'notion-ai-vs-microsoft-copilot': 'Notion AI vs Microsoft Copilot',
}
def compare(slugs, intro='Weighing up two or three tools? These side-by-side comparisons cover plans, prices and the best fit for each:'):
    items = ''.join(f'<li><a href="/{s}/">{COMPARE[s]}</a></li>' for s in slugs)
    return f'<p>{intro}</p>\n<ul>{items}</ul>\n'

E = []
def edit(slug, inserts=(), replace=()):
    E.append({"type": "post_edit", "slug": slug, "cleanup": True,
              "replace": [list(p) for p in replace], "insert_before_h2": [list(i) for i in inserts]})

edit('best-ai-writing-tools-2026', inserts=[
    ('AI Writing Tools Comparison', table(['chatgpt', 'claude', 'jasper-ai', 'copy-ai', 'grammarly', 'notion-ai', 'deepl-write'], 'AI Writing Tool Prices in December 2026')
     + compare(['chatgpt-vs-claude-vs-gemini', 'notion-ai-vs-microsoft-copilot']))])

edit('ai-tools-for-content-creators-guide', inserts=[
    ('Best AI Tools by Content Type', table(['chatgpt', 'claude', 'midjourney', 'canva-ai', 'adobe-firefly', 'runway-ml', 'capcut', 'descript', 'elevenlabs', 'suno', 'udio'], 'Prices for Creator Tools in December 2026')
     + compare(['midjourney-vs-adobe-firefly-vs-ideogram', 'runway-vs-pika-vs-heygen', 'elevenlabs-vs-descript']))])

edit('free-vs-paid-ai-tools-2026', inserts=[
    ('Example: Is a $20 AI Tool Worth It?', table(['chatgpt', 'claude', 'google-gemini', 'perplexity-ai', 'canva-ai', 'grammarly', 'notion-ai', 'suno', 'runway-ml', 'midjourney'], 'Free Plans and First Paid Plans in December 2026')
     + '<p>Most popular AI tools now have a free plan, and the first paid tier of a general assistant usually costs about $20 a month. Midjourney is an exception: it has no free plan at all.</p>\n')])

edit('best-ai-marketing-tools-to-boost-digital-growth-in-2025', inserts=[
    ('Best AI Marketing Tools by Use Case', table(['chatgpt', 'jasper-ai', 'copy-ai', 'canva-ai', 'midjourney', 'synthesia', 'descript', 'zapier', 'notion-ai', 'grammarly', 'elevenlabs', 'perplexity-ai'], 'Prices of Marketing Tools We Review')
     + compare(['chatgpt-vs-claude-vs-gemini', 'midjourney-vs-adobe-firefly-vs-ideogram', 'notion-ai-vs-microsoft-copilot']))])

kling, krea = tool('kling-ai'), tool('krea')
edit('best-ai-video-generators-2026', inserts=[
    ('How to choose the right AI video tool',
     '<h2>6. Kling AI for long, realistic clips</h2>\n<p><strong>Best for:</strong> cinematic scenes, product clips and longer generated shots.</p>\n'
     '<p><a href="/ai-tools/kling-ai/">Kling AI</a> is known for realistic motion and long clips: Kling 4.0 makes up to 30 seconds natively, and Kling 4.5 Preview, live since 14 December 2026, reaches 45 seconds per generation in Draft Mode. It can also add native audio with dialogue. The free plan adds a watermark and does not allow commercial use, so business work needs a paid plan, which starts at $10 a month.</p>\n'
     '<h2>7. Krea for trying many video models in one place</h2>\n<p><strong>Best for:</strong> designers who want to compare several image and video models on one bill.</p>\n'
     '<p><a href="/ai-tools/krea/">Krea</a> brings its own image models together with video models such as Kling, Seedance and MiniMax, plus real-time generation, editing and upscaling. Costs are counted in compute units, and video uses far more units than images, so check how far a plan goes before choosing. Paid plans, from $9 a month, include a commercial licence.</p>\n'
     + table(['runway-ml', 'pika', 'heygen', 'kling-ai', 'krea', 'synthesia', 'capcut', 'canva-ai'], 'AI Video Tool Prices in December 2026')
     + compare(['runway-vs-pika-vs-heygen']))],
    replace=[('Runway and Pika are options to explore for generated visuals,',
              'Runway, Pika and Kling AI are options to explore for generated visuals, Krea for comparing several video models,')])

edit('best-ai-tools-small-business-2026', inserts=[
    ('Start with three business workflows', table(['chatgpt', 'google-gemini', 'microsoft-copilot', 'canva-ai', 'grammarly', 'notion-ai', 'capcut', 'zapier', 'fireflies-ai'], 'What These Tools Cost in December 2026')
     + compare(['chatgpt-vs-claude-vs-gemini', 'notion-ai-vs-microsoft-copilot']))])

edit('how-to-choose-the-right-ai-tool-2026', inserts=[
    ('A simple comparison scorecard', '<h2>Compare popular tools side by side</h2>\n'
     + compare(list(COMPARE), 'To see these checks applied to real products, read our side-by-side comparisons, each with prices taken from official pages in December 2026:'))])

assistants = ['chatgpt', 'google-gemini', 'perplexity-ai', 'claude', 'microsoft-copilot']
check_text = ('<h2>AI Assistants to Check Your Visibility In</h2>\n<p>A simple way to see how AI search treats your brand is to ask the main assistants the questions your customers ask, '
              'then note whether your pages are mentioned or cited. These are the assistants most people use; each links to our review.</p>\n')
for slug in ('best-ai-seo-tools-2026', 'generative-engine-optimization-geo-guide-2026'):
    rows = ''.join(f'<tr><td><a href="/ai-tools/{s}/">{html.escape(tool(s)["title"])}</a></td><td>{free_plan(s)}</td><td>{html.escape(entry_paid(s))}</td></tr>' for s in assistants)
    edit(slug, inserts=[('Frequently asked questions', check_text
        + f'<table><thead><tr><th>Assistant</th><th>Free plan</th><th>First paid plan</th></tr></thead><tbody>{rows}</tbody></table>\n'
        + '<p class="gaf-checked">Prices in US dollars from official pricing pages, checked in December 2026.</p>\n')])

json.dump(E, open('../genai-flex/updates/2026-12-29-06-guides-refresh.json', 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
for e in E:
    print(e['slug'], [i[0] for i in e['insert_before_h2']], len(e['replace']))
print(entry_paid('microsoft-copilot'), '|', entry_paid('jasper-ai'), '|', entry_paid('capcut'), '|', entry_paid('copy-ai'))
