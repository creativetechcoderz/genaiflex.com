import json, re
T={}
T['midjourney']=dict(
 title="Midjourney",
 excerpt="Midjourney is an AI image and video generator known for its artistic style. Its V9 model became the default in December 2026. Plans from $10 a month.",
 content_html="""<p>Midjourney is an AI image generator that is known for striking, artistic results. You type a prompt, Midjourney creates a set of images, and you refine, vary, upscale or edit the ones you like. It started as a Discord bot, but most people now use the Midjourney website, and Discord remains available. Midjourney can also turn images into short videos.</p>
<h3>V9, the current model</h3><p>V9 became Midjourney's default version on 9 December 2026, replacing V8.2. Midjourney says it follows prompts more closely, accepts prompts up to four times longer than V8.2, and renders text more reliably, including longer passages. V9 also adds:</p>
<ul><li>Thinking mode, which puts more reasoning into how an image is composed.</li>
<li>A 4K upscaler that brings images to 4096 pixels and replaces the older upscalers.</li>
<li>Patterns that repeat in one direction, for textiles and backgrounds.</li>
<li>An updated Edit Model that keeps faces and characters more consistent when you edit an image.</li></ul>
<p>Older versions, such as V7 and V8.2, can still be chosen, and the Niji models focus on anime and illustration styles.</p>
<h3>Controlling the look</h3><p>Midjourney gives you many ways to steer results: style references and style codes, image prompts, moodboards, and Personalization, which learns your taste from images you rate. Parameters such as aspect ratio, stylize, chaos and weird change how literal or experimental the output is.</p>
<h3>Plans and commercial use</h3><p>There is no free plan. Every plan includes a monthly amount of Fast GPU time, from 3.3 hours on Basic to 60 hours on Mega. Standard and above add unlimited image generation in the slower Relax mode, and Pro and Mega add unlimited Relax video and Stealth Mode, which keeps your images private. Paying yearly saves 20%. Subscribers can use their images commercially, but a company with more than $1 million a year in gross revenue must be on Pro or Mega.</p>
<h3>How it compares</h3><p><a href="/ai-tools/ideogram/">Ideogram</a> is stronger for designs that depend on text, such as posters and logos. <a href="/ai-tools/adobe-firefly/">Adobe Firefly</a> suits teams working in Adobe apps, and <a href="/ai-tools/leonardo-ai/">Leonardo AI</a> offers a free tier with more production tools. <a href="/ai-tools/chatgpt/">ChatGPT</a> makes images through conversation, which is easier for quick edits but offers less control over style.</p>""",
 price_type="paid", official_url="https://www.midjourney.com/", company="Midjourney",
 platforms="Web, Discord",
 verdict="Midjourney remains one of the best AI image generators for artistic quality and style control, and V9 improves prompt following and text. There is no free plan, so it suits people who will use it regularly. Businesses earning more than $1 million a year must budget for Pro at $60 a month.",
 best_for="Artists, designers and illustrators who want distinctive visuals\nMarketers creating campaign imagery and concept art\nCreators who want fine control over style with references and moodboards\nAnyone who generates images often enough to justify a subscription",
 not_for="People who want a free plan\nUsers who need perfect brand-accurate product photos\nCompanies earning over $1 million a year that only want the Basic plan",
 hands_on="",
 key_features="V9 model: closer prompt following, longer prompts and better text\nThinking mode: more deliberate image composition\n4K upscaler: brings images to 4096 pixels\nEdit Model: edit images while keeping faces and characters consistent\nStyle references, moodboards and Personalization\nImage to video: short videos from your images\nStealth Mode: private generations on Pro and Mega",
 use_cases_text="Concept art for films, games and products\nMarketing and social media visuals\nIllustrations for books, blogs and presentations\nPatterns and textures for design work\nMood boards and style exploration",
 pros="Excellent artistic quality and style range\nStrong style control with references and Personalization\nUnlimited Relax images from the Standard plan\nCommercial use on every plan, within the revenue rule",
 cons="No free plan\nStealth Mode only on Pro and Mega\nCompanies over $1 million revenue must pay for Pro or Mega\nNo official mobile app",
 pricing_plans="Basic | $10/month; $96/year ($8/month) | 3.3 Fast GPU hours a month; no Relax mode\nStandard | $30/month; $288/year ($24/month) | 15 Fast hours a month, unlimited Relax images\nPro | $60/month; $576/year ($48/month) | 30 Fast hours a month, unlimited Relax images and SD video, Stealth Mode\nMega | $120/month; $1,152/year ($96/month) | 60 Fast hours a month, unlimited Relax images and SD video, Stealth Mode",
 pricing_detail="Midjourney has no free plan. Yearly billing saves 20%, and extra Fast GPU time costs $4 an hour. Companies with more than $1 million in yearly gross revenue must use Pro or Mega.",
 pricing_source="https://docs.midjourney.com/hc/en-us/articles/27870484040333-Comparing-Midjourney-Plans",
 tool_faq="""Is Midjourney free? | No. Midjourney has no free plan. The cheapest plan, Basic, costs $10 a month or $96 a year.
What is the latest Midjourney version? | V9, which became the default on 9 December 2026. It follows prompts more closely, accepts longer prompts and renders text more reliably than V8.2.
Can I use Midjourney images commercially? | Yes. Subscribers can use their images commercially, but a company with more than $1 million in gross yearly revenue must subscribe to Pro or Mega.
Can Midjourney make videos? | Yes. Midjourney can turn images into short videos. Pro and Mega include unlimited SD video in Relax mode, and HD video is available from the Standard plan.
Do I need Discord to use Midjourney? | No. You can use Midjourney on its website. Discord is still available if you prefer it.""",
 seo_title="Midjourney Review 2026: V9, Pricing & Commercial Use",
 seo_description="Midjourney V9 became the default in December 2026. See plans from $10 to $120 a month, Fast hours, commercial rules, video, pros, cons and rivals.",
 sources=["https://docs.midjourney.com/hc/en-us/articles/27870484040333-Comparing-Midjourney-Plans","https://docs.midjourney.com/hc/en-us/articles/32199405667853-Version"],
 notes_for_owner="Read through Chrome because docs.midjourney.com blocks automated fetching.")

T['canva-ai']=dict(
 title="Canva AI",
 excerpt="Canva AI brings image generation, writing, video and data tools into Canva's design editor. Free to try, with Pro at $18 a month or $144 a year.",
 content_html="""<p>Canva is a design platform used for social posts, presentations, documents, videos and print. Canva AI is the set of AI tools built into it, so you can generate, edit and write without leaving the design you are working on. Canva says more than 6 million teams use it, and it works in the browser and on Windows, Mac, iPhone, Android and Chromebook.</p>
<h3>What the AI tools do</h3>
<ul><li>A conversational assistant that you can talk to by text or voice to research, brainstorm and create designs.</li>
<li>Image tools that generate images, add to or replace parts of a photo from a prompt, remove unwanted objects, extend an image past its frame and remove backgrounds from images and videos.</li>
<li>Magic Write for drafting and rewriting text, and translation into 100+ languages, one design at a time or in bulk.</li>
<li>Video tools that create short clips from long videos, match cuts to the beat of music, add AI voiceovers and generate cinematic videos (English only).</li>
<li>Code and data tools that build interactive web experiences without coding, answer questions with spreadsheet formulas and turn data into charts.</li>
<li>Music and sound effect generation, and generative tools inside Affinity, the professional design app Canva owns.</li></ul>
<h3>How AI limits work</h3><p>Canva splits its AI tools into two groups. Some, such as Translate and Magic Write, can be used freely within fair use limits. Others draw from a shared monthly AI allowance that resets each month, and heavier tasks such as video use more of it. The free plan has a limited allowance for trying the tools, Pro a high allowance and Business a higher one. If you need more, the AI Pass add-on for Pro and Business gives Canva's largest allowance, and top-ups are available.</p>
<h3>Plans</h3><p>Canva Free includes millions of templates and basic AI access. Pro costs $18 a month or $144 a year for one person and unlocks premium content, background removal, bulk creation and more AI. Business costs $25 a month or $250 a year per person and adds brand controls, advanced insights and a higher AI allowance. Enterprise is priced on request. K-12 schools and non-profits can use most premium features for free.</p>
<h3>How it compares</h3><p><a href="/ai-tools/adobe-firefly/">Adobe Firefly</a> is the closer choice for professionals already using Photoshop and Illustrator. <a href="/ai-tools/microsoft-copilot/">Microsoft Copilot</a> covers documents and slides in Microsoft 365, and <a href="/ai-tools/gamma/">Gamma</a> is faster for AI-built presentations. Canva AI fits best when you want quick, on-brand designs across many formats in one tool.</p>""",
 price_type="freemium", official_url="https://www.canva.com/ai/", company="Canva",
 platforms="Web, Windows, macOS, iOS, Android, Chromebook",
 verdict="Canva AI is the most convenient way for non-designers to add AI to everyday design, because the tools sit inside an editor with millions of templates. Pro at $18 a month covers most individuals, while heavy AI users may hit the shared monthly allowance and need AI Pass. Professional designers may still prefer Adobe's tools for detailed work.",
 best_for="Small businesses and marketers creating social posts and ads\nTeams that need on-brand designs across many formats\nTeachers, students and non-profits, who get premium features free\nNon-designers who want AI help with images, text and video in one place",
 not_for="Professional designers who need advanced photo editing\nHeavy AI users who need a fixed, published usage limit\nTeams fully committed to Adobe's tools",
 hands_on="",
 key_features="AI assistant: research, brainstorm and create designs by text or voice\nImage editing: generate, fill, erase, expand and remove backgrounds\nMagic Write: draft and rewrite text inside designs\nTranslate: 100+ languages, individually or in bulk\nVideo tools: clips from long videos, beat sync and AI voiceovers\nCode and data: interactive experiences without coding, formulas and charts",
 use_cases_text="Designing social media posts and ads\nBuilding presentations and documents\nEditing product photos and removing backgrounds\nTranslating designs for other markets\nCutting long videos into short clips",
 pros="AI tools inside a familiar editor with millions of templates\nUseful free plan and free premium access for schools and non-profits\nApps for web, desktop and mobile\nSome AI tools, like Translate and Magic Write, do not use the AI allowance",
 cons="Most AI tools share a monthly allowance with no published number\nThe largest AI allowance needs the AI Pass add-on\nLess precise than professional design software\nPrices differ by country",
 pricing_plans="Free | Free | Templates, basic design tools and a limited AI allowance\nPro | $18/month; $144/year | Premium content, background remover, bulk creation, high AI allowance, for one person\nBusiness | $25/person/month; $250/person/year | Everything in Pro plus brand controls, advanced insights and a higher AI allowance\nEnterprise | Contact sales | Organisation-wide security, governance and admin controls",
 pricing_detail="US prices excluding tax; yearly billing saves from 16%. The AI Pass add-on for Pro and Business adds Canva's largest AI allowance. K-12 schools and non-profits can use most premium features free.",
 pricing_source="https://www.canva.com/pricing/",
 tool_faq="""Is Canva AI free? | Yes, partly. Canva Free includes a limited AI allowance for trying the AI tools. Pro and Business include much higher allowances.
How much is Canva Pro? | Canva Pro costs $18 a month or $144 a year for one person in the US, before tax. Prices differ by country.
How do Canva's AI limits work? | Some tools, such as Translate and Magic Write, are free to use within fair use limits. Others share a monthly AI allowance that resets each month and varies by plan.
What is Canva AI Pass? | AI Pass is an add-on for Canva Pro and Business that gives Canva's largest AI allowance across its AI tools.
Is Canva free for teachers and non-profits? | Yes. K-12 educational organisations and not-for-profits can use most of Canva's premium features for free.""",
 seo_title="Canva AI Review 2026: Features, AI Limits & Pricing",
 seo_description="Canva AI adds image, writing, video and data tools to Canva. See what is included, how the AI allowance works, Pro at $18 a month, AI Pass, pros and cons.",
 sources=["https://www.canva.com/pricing/?countryCode=us","https://www.canva.com/download/windows/"],
 notes_for_owner="Read through Chrome with the US price view, because canva.com blocks automated fetching and shows rupee prices from India. Canva's pricing page describes AI tools by function; only Magic Write, Translate, Affinity and AI Pass are named, so other feature names are not used.")
items=[]
for slug,d in T.items():
    e={"slug":slug, **{k:v for k,v in d.items() if k not in('sources','notes_for_owner')},"pricing_checked":"2026-12-28"}
    print(slug,len(re.sub('<[^>]+>',' ',e['content_html']).split()),len(e['seo_title']),len(e['seo_description']),len(e['excerpt']))
    full=dict(e); full['sources']=[{"url":u} for u in d['sources']]; full['notes_for_owner']=d['notes_for_owner']
    json.dump(full,open(f'tools/{slug}.json','w',encoding='utf-8'),ensure_ascii=False,indent=1)
    items.append(e)
json.dump({"items":items},open('../genai-flex/updates/2026-12-28-06-midjourney-canva.json','w',encoding='utf-8'),ensure_ascii=False,indent=1)
