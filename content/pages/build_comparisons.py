"""Builds the head-to-head comparison pages from the verified tool data in content/tools/.

Every price and plan in the tables comes from content/tools/{slug}.json (official pricing
pages, checked on the date in pricing_checked). The prose here is written by hand.
Output: genai-flex/updates/<date>-NN-comparisons.json (type: page) and content/pages/compare-*.html.
"""
import json, re, html, pathlib, sys

ROOT = pathlib.Path(__file__).resolve().parents[2]
TOOLS = ROOT / "content" / "tools"


def tool(slug):
    return json.loads((TOOLS / f"{slug}.json").read_text(encoding="utf-8"))


def plans(t):
    out = []
    for line in t.get("pricing_plans", "").splitlines():
        parts = [p.strip() for p in line.split("|")]
        if len(parts) >= 3 and parts[0]:
            out.append(parts)
    return out


def e(s):
    return html.escape(s, quote=False)


def name(slug):
    return {"cursor": "Grok Build (Cursor)", "runway-ml": "Runway"}.get(slug, tool(slug)["title"])


def plan_table(slugs):
    """One table per tool: every published plan with price and what you get."""
    blocks = []
    for s in slugs:
        t = tool(s)
        rows = "".join(
            f"<tr><td>{e(p[0])}</td><td>{e(p[1])}</td><td>{e(p[2])}</td></tr>" for p in plans(t)
        )
        blocks.append(
            f'<h3>{e(name(s))} plans</h3>\n<table><thead><tr><th>Plan</th><th>Price (USD)</th><th>What you get</th></tr></thead><tbody>{rows}</tbody></table>\n'
            f'<p>Source: <a href="{e(t["pricing_source"])}" rel="nofollow noopener" target="_blank">{e(name(s))} official pricing</a>, checked {t["pricing_checked"]}. Full review: <a href="/ai-tools/{s}/">{e(name(s))} review</a>.</p>'
        )
    return "\n".join(blocks)


def summary_table(slugs, rows):
    head = "".join(f"<th>{e(name(s))}</th>" for s in slugs)
    body = ""
    for label, values in rows:
        body += f"<tr><th scope=\"row\">{e(label)}</th>" + "".join(f"<td>{e(v)}</td>" for v in values) + "</tr>"
    return f"<table><thead><tr><th></th>{head}</tr></thead><tbody>{body}</tbody></table>"


def faq(items):
    return "\n".join(f"<h3>{e(q)}</h3>\n<p>{e(a)}</p>" for q, a in items)


def checked(slugs):
    return max(tool(s)["pricing_checked"] for s in slugs)


PAGES = []

# 1. ChatGPT vs Claude vs Gemini ------------------------------------------------------------
s1 = ["chatgpt", "claude", "google-gemini"]
PAGES.append(dict(
    slug="chatgpt-vs-claude-vs-gemini",
    title="ChatGPT vs Claude vs Gemini: Which AI Assistant Should You Use?",
    seo_title="ChatGPT vs Claude vs Gemini (2026): Plans and Prices",
    seo_description="ChatGPT, Claude and Gemini compared: free plans, paid plans from $4.99 to $500 a month, strengths, limits and which AI assistant suits your work best.",
    tools=s1,
    intro="""<p>ChatGPT, Claude and Google Gemini are the three most used general AI assistants. All three have a free plan, a main paid plan at about $20 a month and premium tiers for heavy users. The right choice depends less on raw quality, which is close at the top, and more on where you work, how you use AI every day and how much usage you need.</p>""",
    summary=summary_table(s1, [
        ("Made by", ["OpenAI", "Anthropic", "Google"]),
        ("Free plan", ["Yes, may show ads", "Yes, usage resets every 5 hours", "Yes, with 15 GB storage"]),
        ("Cheapest paid plan", ["Go, $8/month (US price)", "Pro, $20/month", "Google AI Plus, $4.99/month"]),
        ("Main paid plan", ["Plus, $20/month", "Pro, $20/month", "Google AI Pro, $19.99/month"]),
        ("Top individual plan", ["Pro 500, $500/month", "Ultra, $200/month", "Google AI Ultra 20x, $199.99/month"]),
        ("Strongest at", ["All-round use: chat, images, voice, agents", "Long documents, writing and coding", "Gmail, Docs and Drive, plus storage"]),
        ("Apps", ["Web, iOS, Android, Windows, macOS", "Web, iOS, Android, Windows, macOS", "Web, iOS, Android, Windows, macOS"]),
    ]),
    choose="""<h2>Which one should you choose?</h2>
<ul>
<li><strong>Choose ChatGPT</strong> if you want one assistant for almost everything: writing, research, images, voice, coding with Codex and agent tasks. Its free plan is the most complete, and Plus at $20 a month is the usual upgrade.</li>
<li><strong>Choose Claude</strong> if your work is mostly long documents, careful writing, data files or coding with Claude Code. The free plan already includes web search, file creation and Artifacts. Usage caps apply on every plan, and Anthropic does not publish exact message counts.</li>
<li><strong>Choose Gemini</strong> if you live in Gmail, Google Docs and Google Drive. Google AI Plus at $4.99 a month is the cheapest way into higher limits, and every paid plan adds Google cloud storage.</li>
</ul>
<p>Many people use two of them: a main paid assistant and a second one on its free plan for a different view on important work.</p>""",
    details="""<h2>How they differ</h2>
<h3>Everyday use</h3>
<p>ChatGPT covers the widest range of tasks in one app, including image creation, voice conversations, deep research and agents that act on your behalf. Gemini is built into Google's apps, so it can work with your email, documents and files where they already are. Claude focuses on reading, writing and reasoning over long material, and it adds Claude Code for software work.</p>
<h3>Limits and paid tiers</h3>
<p>All three set usage limits that rise with each paid tier. ChatGPT shares one allowance across chat and Codex, Claude resets usage every five hours and weekly, and Gemini's tiers are described as multiples of Pro usage. Heavy users should compare the top tiers rather than the $20 plans: ChatGPT Pro starts at $100 a month, Claude Max at $100 and Google AI Ultra at $99.99.</p>
<h3>Work and teams</h3>
<p>All three sell business plans with admin controls and data protection. The best fit usually follows your office software: Google Workspace teams lean to Gemini, while teams that want a standalone assistant pick ChatGPT or Claude. If your company runs on Microsoft 365, also look at <a href="/ai-tools/microsoft-copilot/">Microsoft Copilot</a>.</p>""",
    faqs=[
        ("Which is best for free: ChatGPT, Claude or Gemini?", "All three have useful free plans. ChatGPT's covers the most features, Gemini's adds 15 GB of storage and Claude's includes web search and file creation. Try the one that fits the apps you already use."),
        ("Are ChatGPT Plus, Claude Pro and Google AI Pro the same price?", "Nearly. ChatGPT Plus and Claude Pro cost $20 a month and Google AI Pro costs $19.99 a month in the US. Claude Pro is also $200 a year, about $17 a month."),
        ("Which is best for coding?", "ChatGPT includes the Codex coding agent and Claude includes Claude Code on paid plans. For coding inside your editor, also compare dedicated tools such as GitHub Copilot."),
        ("Can I use more than one?", "Yes. Many people pay for one assistant and keep a second on its free plan to check important answers or for tasks it handles better."),
    ],
))

# 2. Midjourney vs Adobe Firefly vs Ideogram ---------------------------------------------------
s2 = ["midjourney", "adobe-firefly", "ideogram"]
PAGES.append(dict(
    slug="midjourney-vs-adobe-firefly-vs-ideogram",
    title="Midjourney vs Adobe Firefly vs Ideogram: Best AI Image Generator for You",
    seo_title="Midjourney vs Firefly vs Ideogram: AI Image Tools Compared",
    seo_description="Midjourney, Adobe Firefly and Ideogram compared: plans from $9.99 a month, free options, commercial use, text in images and which image tool suits you.",
    tools=s2,
    intro="""<p>Midjourney, Adobe Firefly and Ideogram are three of the most popular AI image generators, and each is strongest at something different. Midjourney is known for artistic quality and style control, Firefly for working inside Adobe's apps with commercially safe models, and Ideogram for images that contain readable text, such as posters and logos.</p>""",
    summary=summary_table(s2, [
        ("Made by", ["Midjourney", "Adobe", "Ideogram"]),
        ("Free option", ["No free plan", "Yes, limited daily generations", "No; pay as you go from $10"]),
        ("Cheapest plan", ["Basic, $10/month", "Firefly Standard, $9.99/month", "Plus, $20/month (or $10 pay as you go)"]),
        ("Mid plan", ["Standard, $30/month", "Firefly Pro, $19.99/month", "Pro, $60/month"]),
        ("Strongest at", ["Artistic style and image quality", "Adobe apps and commercial safety", "Text in images and design layouts"]),
        ("Where you use it", ["Web, Discord", "Web, mobile and inside Adobe apps", "Web, iOS, API"]),
    ]),
    choose="""<h2>Which one should you choose?</h2>
<ul>
<li><strong>Choose Midjourney</strong> for distinctive, artistic images and fine style control with references and moodboards. There is no free plan, and businesses earning more than $1 million a year need the Pro plan or higher.</li>
<li><strong>Choose Adobe Firefly</strong> if you already work in Photoshop, Illustrator or Premiere, or if your company wants commercially safe Adobe models. It also gives access to partner models under one subscription.</li>
<li><strong>Choose Ideogram</strong> for posters, logos, social graphics and product designs where the words in the image must be right. Pay as you go keeps the entry cost low, but images are public unless you subscribe.</li>
</ul>""",
    details="""<h2>How they differ</h2>
<h3>Image quality and style</h3>
<p>Midjourney is the usual pick for concept art, illustration and campaign visuals with a strong look. Firefly aims for clean, usable results that fit into a design workflow. Ideogram's strength is typography: it handles headlines, labels and short text inside images better than most tools.</p>
<h3>Commercial use</h3>
<p>All three allow commercial use on paid plans, with conditions. Midjourney sets the plan by company revenue, Adobe positions its own Firefly models as commercially safe, and Ideogram's pay-as-you-go images are public. Check each tool's current terms before using images in paid campaigns.</p>
<h3>Credits and limits</h3>
<p>Midjourney sells Fast GPU hours, with unlimited Relax images from the Standard plan. Firefly and Ideogram use credits, and video or premium models use them faster. If you need video as well as images, also look at <a href="/ai-tools/runway-ml/">Runway</a>.</p>""",
    faqs=[
        ("Which AI image generator is free?", "Adobe Firefly has a free plan with limited daily generations. Midjourney has no free plan, and Ideogram ended free credits for new users, though pay as you go starts at $10."),
        ("Which is best for text in images?", "Ideogram is built for images with readable text, such as posters, logos and social graphics."),
        ("Which is best for Photoshop users?", "Adobe Firefly, because it works inside Photoshop, Illustrator, Premiere and Adobe Express."),
        ("Can I use the images commercially?", "Yes on paid plans, with conditions that differ by tool, such as Midjourney's revenue rule and public images on Ideogram's pay as you go. Check each tool's terms before use."),
    ],
))

# 3. Cursor (Grok Build) vs GitHub Copilot vs Replit -----------------------------------------
s3 = ["cursor", "github-copilot", "replit"]
PAGES.append(dict(
    slug="cursor-vs-github-copilot-vs-replit",
    title="Cursor (Grok Build) vs GitHub Copilot vs Replit: Best AI Coding Tool",
    seo_title="Cursor vs GitHub Copilot vs Replit: AI Coding Tools 2026",
    seo_description="Grok Build (formerly Cursor), GitHub Copilot and Replit compared: plans from $8 a month, free options, agents and which AI coding tool fits how you build.",
    tools=s3,
    intro="""<p>Cursor, now called Grok Build, GitHub Copilot and Replit all help you write software with AI, but they work in different ways. Grok Build is a full AI code editor, Copilot adds AI to the editor you already use, and Replit runs everything in the cloud, from writing the app to hosting it. The best choice depends on whether you are a working developer, a team on GitHub or someone who wants to build an app without setting anything up.</p>""",
    summary=summary_table(s3, [
        ("Made by", ["SpaceXSI (Anysphere)", "GitHub (Microsoft)", "Replit"]),
        ("Free plan", ["Yes, limited requests", "Yes, 2,000 completions a month", "No (paid plans from $20)"]),
        ("Cheapest paid plan", ["Plus, $8/month", "Pro, $10/month", "Core, $20/month"]),
        ("Higher plan", ["Premium, $30/month", "Pro+, $39/month", "Pro, $100/month"]),
        ("How it works", ["Standalone AI code editor", "Inside VS Code, JetBrains and more", "Cloud workspace with hosting"]),
        ("Best for", ["Developers who want agent-first editing", "Developers and teams on GitHub", "Building and hosting apps fast"]),
    ]),
    choose="""<h2>Which one should you choose?</h2>
<ul>
<li><strong>Choose GitHub Copilot</strong> if you want AI inside the editor you already use and your code lives on GitHub. The $10 Pro plan covers most individual developers, and students and open-source maintainers may qualify for free access.</li>
<li><strong>Choose Grok Build (Cursor)</strong> if you want an editor built around AI agents that change many files at once. Note that Claude, GPT and Gemini models now cost extra, and cloud agents start at the $30 Premium plan.</li>
<li><strong>Choose Replit</strong> if you want to go from an idea to a working, hosted app without setting up a computer. Costs grow with how much you build, so set a budget limit early.</li>
</ul>""",
    details="""<h2>How they differ</h2>
<h3>Where the AI works</h3>
<p>Copilot fits into VS Code, Visual Studio, JetBrains, Xcode and other editors, so you keep your setup. Grok Build replaces your editor with its own, and it can bring your VS Code extensions and settings across. Replit moves the whole project to its cloud, including the database, login and hosting.</p>
<h3>Models and pricing</h3>
<p>Copilot's paid plans include monthly AI credits and a choice of models from several companies, with premium models on Pro+ and above. Grok Build's X Subscription includes its own Grok and Composer models, while third-party models are billed separately. Replit uses monthly credits that cover AI and cloud services.</p>
<h3>Teams</h3>
<p>Copilot Business and Enterprise suit companies already on GitHub. Replit Enterprise adds SSO and private networking, and Grok Build offers team features such as cloud agents and code review. For prototypes and simple apps, also see <a href="/ai-tools/lovable/">Lovable</a>.</p>""",
    faqs=[
        ("Is Cursor the same as Grok Build?", "Yes. Cursor is now called Grok Build and is sold through the X Subscription plans, from $8 a month for Plus."),
        ("Which AI coding tool has the best free plan?", "GitHub Copilot Free includes 2,000 code completions a month plus limited chat and agent use. Grok Build also has a limited free tier, while Replit has no free plan."),
        ("Which is best for beginners?", "Replit, because it needs no setup and can host the app for you. Copilot and Grok Build suit people who already write code."),
        ("Can I use Claude or GPT models in these tools?", "Copilot includes models from several companies in its plans. In Grok Build, Claude, GPT and Gemini models are billed separately on top of the subscription."),
    ],
))

# 4. ElevenLabs vs Descript ------------------------------------------------------------------
s4 = ["elevenlabs", "descript"]
PAGES.append(dict(
    slug="elevenlabs-vs-descript",
    title="ElevenLabs vs Descript: Which AI Audio Tool Is Right for You?",
    seo_title="ElevenLabs vs Descript (2026): AI Voice and Audio Compared",
    seo_description="ElevenLabs and Descript compared: free plans, paid plans from $6 a month, voice cloning, dubbing and editing, and which AI audio tool suits your work.",
    tools=s4,
    intro="""<p>ElevenLabs and Descript are both used for AI audio, but they solve different problems. ElevenLabs creates speech: lifelike voiceovers, voice clones, dubbing and voice agents. Descript edits recordings: you change the transcript and the audio or video changes with it. Many podcasters and video creators end up using both.</p>""",
    summary=summary_table(s4, [
        ("Made by", ["ElevenLabs", "Descript"]),
        ("Free plan", ["Yes, 10,000 credits a month", "Yes, 60 media minutes a month"]),
        ("Cheapest paid plan", ["Starter, $6/month", "Hobbyist, $16/person/month billed yearly"]),
        ("Popular plan", ["Creator, $22/month", "Creator, $24/person/month billed yearly"]),
        ("Main job", ["Create speech, voices and dubbing", "Edit podcasts and talking-head video"]),
        ("Apps", ["Web, API", "Windows, macOS, Web"]),
    ]),
    choose="""<h2>Which one should you choose?</h2>
<ul>
<li><strong>Choose ElevenLabs</strong> if you need narration, voiceovers, voice cloning, dubbing into other languages or a voice agent for your app. Commercial use and instant voice cloning start at the $6 Starter plan.</li>
<li><strong>Choose Descript</strong> if you record podcasts, interviews or talking-head videos and want to edit them quickly by editing text. Studio Sound and filler-word removal save time on spoken content.</li>
<li><strong>Use both</strong> if you produce shows: record and edit in Descript, and use ElevenLabs for intros, corrections in a cloned voice or translated versions.</li>
</ul>""",
    details="""<h2>How they differ</h2>
<h3>Creating audio versus editing it</h3>
<p>ElevenLabs turns text into speech and also offers speech to text, music and more through the same monthly credits. Descript starts from your own recordings, transcribes them and lets you cut, rearrange and clean up audio and video by editing the words.</p>
<h3>Limits</h3>
<p>ElevenLabs plans are measured in credits per month, with higher plans adding professional voice cloning and better API audio. Descript plans are measured in media hours and AI credits, with 4K export and its Underlord assistant from the Creator plan.</p>
<h3>For developers and teams</h3>
<p>ElevenLabs has a well-documented API for voice agents and apps. Descript's Business plan adds brand controls, translation and dubbing for teams. For AI music rather than speech, see <a href="/ai-tools/suno/">Suno</a>.</p>""",
    faqs=[
        ("Is ElevenLabs or Descript better for podcasts?", "Descript is better for editing recorded podcasts. ElevenLabs is better for creating narration or translated versions with AI voices."),
        ("Which is cheaper?", "ElevenLabs Starter is $6 a month. Descript Hobbyist is $16 per person a month billed yearly, or $24 billed monthly."),
        ("Can both clone my voice?", "ElevenLabs offers instant voice cloning from Starter and professional cloning from Creator. Descript focuses on editing your existing recordings."),
        ("Do they have free plans?", "Yes. ElevenLabs gives 10,000 credits a month and Descript gives 60 media minutes a month for free."),
    ],
))

# 5. Runway vs Pika vs HeyGen ----------------------------------------------------------------
s5 = ["runway-ml", "pika", "heygen"]
PAGES.append(dict(
    slug="runway-vs-pika-vs-heygen",
    title="Runway vs Pika vs HeyGen: Which AI Video Tool Should You Use?",
    seo_title="Runway vs Pika vs HeyGen (2026): AI Video Tools Compared",
    seo_description="Runway, Pika and HeyGen compared: free plans, paid plans from $10 a month, credits, commercial use and which AI video tool fits films, social or training.",
    tools=s5,
    intro="""<p>Runway, Pika and HeyGen all make video with AI, but for different kinds of video. Runway is a creative studio for generated footage and visual effects, Pika is quick and playful for social clips, and HeyGen makes presenter videos with lifelike avatars that speak in many languages.</p>""",
    summary=summary_table(s5, [
        ("Made by", ["Runway AI", "Pika (Mellis, Inc.)", "HeyGen"]),
        ("Free plan", ["Yes, 125 one-time credits", "Yes, credit packs only, no commercial use", "Yes, 3 watermarked videos a month"]),
        ("Cheapest paid plan", ["Standard, $15/month", "Starter, $10/month", "Creator, $29/month"]),
        ("Higher plan", ["Pro, $35/month", "Creator, $35/month", "Pro, $49/month"]),
        ("Best at", ["Cinematic footage and editing video", "Fast effects and social clips", "Avatar and presenter videos"]),
        ("Apps", ["Web, iOS, Android, API", "Web, iOS, Android, API", "Web, API"]),
    ]),
    choose="""<h2>Which one should you choose?</h2>
<ul>
<li><strong>Choose Runway</strong> for creative and cinematic work: generating shots, changing existing footage and visual effects, with several video models in one app.</li>
<li><strong>Choose Pika</strong> for quick, eye-catching clips for social media and simple product promos. Commercial use needs the Starter plan or higher.</li>
<li><strong>Choose HeyGen</strong> for training, onboarding, sales and explainer videos with a presenter, including lip-synced translation into other languages.</li>
</ul>""",
    details="""<h2>How they differ</h2>
<h3>Kind of video</h3>
<p>Runway and Pika generate scenes from text or images, while HeyGen puts a talking avatar, or a digital copy of you, in front of the camera. If your video needs a person explaining something, HeyGen is the closer fit. If it needs visuals and motion, look at Runway or Pika.</p>
<h3>Credits</h3>
<p>All three use credits, and premium models and longer videos use them faster. Runway's Max plan rolls unused credits over for one month. HeyGen's plans also set a maximum video length, from 1 minute on the free plan to 60 minutes on Business.</p>
<h3>Commercial use</h3>
<p>Paid plans on all three allow commercial use. Pika's free plan does not, and HeyGen's free videos carry a watermark. For editing talking-head videos you have already filmed, see <a href="/ai-tools/descript/">Descript</a>.</p>""",
    faqs=[
        ("Which AI video tool is best for YouTube or TikTok clips?", "Pika is built for quick social clips and effects. Runway suits more cinematic shots, and HeyGen suits presenter videos."),
        ("Which is cheapest?", "Pika Starter is $10 a month, Runway Standard is $15 a month and HeyGen Creator is $29 a month."),
        ("Can I make a video of myself without filming?", "Yes, with HeyGen, which creates an avatar of you that can present and speak other languages."),
        ("Do they have free plans?", "Yes, but limited: Runway gives 125 one-time credits, Pika sells credit packs without monthly credits, and HeyGen allows 3 watermarked videos a month."),
    ],
))

# 6. Notion AI vs Microsoft Copilot ----------------------------------------------------------
s6 = ["notion-ai", "microsoft-copilot"]
PAGES.append(dict(
    slug="notion-ai-vs-microsoft-copilot",
    title="Notion AI vs Microsoft Copilot: Which Workplace AI Fits Your Team?",
    seo_title="Notion AI vs Microsoft Copilot (2026): Plans and Prices",
    seo_description="Notion AI and Microsoft Copilot compared: which plans include AI, prices from free to $20 a seat, agents, meeting notes and which one suits your team.",
    tools=s6,
    intro="""<p>Notion AI and Microsoft Copilot both bring AI into everyday work, but inside different tools. Notion AI works across your Notion docs, wikis and projects. Microsoft Copilot works inside Word, Excel, PowerPoint, Outlook and Teams. For most teams the decision follows the software they already use.</p>""",
    summary=summary_table(s6, [
        ("Made by", ["Notion Labs", "Microsoft"]),
        ("Free option", ["Limited AI trial only", "Free Copilot app with a Microsoft account"]),
        ("Plans with full AI", ["Business, from $20/seat/month", "Microsoft 365 Personal, $9.99/month, and higher"]),
        ("Works inside", ["Notion pages, databases and Slack", "Word, Excel, PowerPoint, Outlook, OneNote"]),
        ("Best for", ["Teams that run on Notion", "People and companies on Microsoft 365"]),
        ("Apps", ["Web, Windows, macOS, iOS", "Web, Windows, macOS, iOS, Android"]),
    ]),
    choose="""<h2>Which one should you choose?</h2>
<ul>
<li><strong>Choose Notion AI</strong> if your team already keeps its docs, wikis and projects in Notion. The Business plan adds agents that build pages and databases, team agents in Slack and meeting notes, but the full AI features need Business or Enterprise.</li>
<li><strong>Choose Microsoft Copilot</strong> if you work in Word, Excel, Outlook and Teams. Individuals get Copilot in the Office apps from Microsoft 365 Personal, and businesses can ground it in their own email, files and meetings.</li>
</ul>
<p>Teams on Google Workspace should also compare <a href="/ai-tools/google-gemini/">Google Gemini</a>, which is built into Gmail and Docs.</p>""",
    details="""<h2>How they differ</h2>
<h3>Where your work lives</h3>
<p>Notion AI can only help with what is in Notion and the apps you connect to it. Copilot reaches into Microsoft 365 files, email and meetings. Moving to either one just for its AI is rarely worth it: pick the one that matches your current workspace.</p>
<h3>Pricing</h3>
<p>Notion includes full AI only from the Business plan at $20 per seat a month, with monthly AI credits per seat. Microsoft includes Copilot in its consumer Microsoft 365 plans from $9.99 a month and sells business plans separately. Family plans give Copilot features to the subscription owner only.</p>
<h3>For IT teams</h3>
<p>Both offer enterprise controls. Notion Enterprise adds Enterprise Search, SCIM and zero data retention with AI providers, while Microsoft's business plans add admin, compliance and data protection features.</p>""",
    faqs=[
        ("Is Notion AI free?", "Only as a limited trial on the Free and Plus plans. Full Notion AI is included from the Business plan at $20 per seat a month."),
        ("Is Microsoft Copilot free?", "The Copilot app is free with a Microsoft account, within capacity limits. Copilot in Word, Excel and Outlook needs a Microsoft 365 plan, from $9.99 a month for Personal."),
        ("Which is better for meeting notes?", "Both can help. Notion Business includes Notion Notetaker, which saves notes in your workspace, while Copilot works with meetings in Microsoft Teams on business plans."),
        ("Can I use both?", "Yes, but most teams choose the one that matches where their documents already live, to avoid paying twice."),
    ],
))


def build(p):
    s = p["tools"]
    body = (
        p["intro"]
        + "\n<h2>Quick comparison</h2>\n" + p["summary"]
        + f'\n<p>Prices are US prices from each official pricing page, checked {checked(s)}. Plans change often, so confirm on the official site before you buy.</p>\n'
        + p["choose"] + "\n" + p["details"]
        + "\n<h2>All plans and prices</h2>\n" + plan_table(s)
        + "\n<h2>Frequently asked questions</h2>\n" + faq(p["faqs"])
        + "\n<h2>How we compared</h2>\n<p>We compared each tool's official pricing pages, help centres and product announcements. We did not run our own benchmark tests, and no company paid to be included or ranked. Read how we work in our <a href=\"/editorial-policy/\">editorial policy</a>.</p>"
    )
    return body


if __name__ == "__main__":
    date = sys.argv[1] if len(sys.argv) > 1 else "2026-12-29"
    nn = sys.argv[2] if len(sys.argv) > 2 else "02"
    items = []
    for p in PAGES:
        content = build(p)
        words = len(re.sub(r"<[^>]+>", " ", content).split())
        print(f'{p["slug"]:42} words={words} seo_title={len(p["seo_title"])} desc={len(p["seo_description"])}')
        (ROOT / "content" / "pages" / f'compare-{p["slug"]}.html').write_text(content, encoding="utf-8")
        items.append({"type": "page", "slug": p["slug"], "title": p["title"], "content_html": content,
                      "seo_title": p["seo_title"], "seo_description": p["seo_description"]})
    out = ROOT / "genai-flex" / "updates" / f"{date}-{nn}-comparisons.json"
    out.write_text(json.dumps(items, ensure_ascii=False, indent=1), encoding="utf-8")
    print("wrote", out)
