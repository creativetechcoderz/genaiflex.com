import json, re
T={}
def tool(slug, **k): T[slug]=k

tool('replit', title="Replit",
 excerpt="Replit builds and hosts apps from a plain-English description with its AI Agent, with database, login and hosting included. Core from $20 a month.",
 content_html="""<p>Replit is a browser-based platform for building software with AI. You describe the app, website or tool you want in plain English, and Replit Agent plans it, writes the code, sets up a database and login, and publishes it. Everything runs on Replit's own cloud, so there is nothing to install. It is aimed as much at founders, product managers and small businesses as at professional developers.</p>
<h3>What the Agent can do</h3><p>Agent breaks work into tasks that run in the background and can work on several at once. It offers a free mode for everyday requests and paid Power and Max modes for harder builds, with Replit asking for confirmation before a paid action starts. Recent additions include:</p>
<ul><li>Cloud Agents (October 2026), which turn an idea into a tested pull request on GitHub or GitLab and can review pull requests.</li>
<li>Replit Missions (November 2026), groups of agents that work toward a goal within a budget you set.</li>
<li>A Monitoring Agent that investigates production alerts, then makes and deploys fixes.</li>
<li>Native iPhone and Android app building, with testing through Expo Go.</li></ul>
<h3>Built-in infrastructure</h3><p>Apps built on Replit come with hosting, a database, authentication and monitoring, and you can publish them in one click. Pro plans can roll a database back up to 28 days. Enterprise customers can run Replit in their own Azure, Google Cloud or AWS account and connect it to private networks.</p>
<h3>How pricing works</h3><p>Core ($20 a month) and Pro ($100 a month) each include monthly credits that pay for the more powerful AI modes and for cloud services such as published apps, storage and databases. Work in the paid modes uses effort-based pricing, so a simple request costs less than a large build. Third-party models such as Claude, GPT and Gemini are charged at their public API rates from your credits. You can set budget limits and usage alerts, and Pro credits roll over for two months.</p>
<h3>Where it works</h3><p>Replit runs in the browser and has desktop apps for Windows and macOS and mobile apps for iPhone and Android.</p>
<h3>How it compares</h3><p><a href="/ai-tools/lovable/">Lovable</a> is a close rival for building web apps from a prompt. Developers who want AI help in their own editor and repository may prefer <a href="/ai-tools/github-copilot/">GitHub Copilot</a> or <a href="/ai-tools/cursor/">Grok Build (formerly Cursor)</a>. Replit's advantage is that building, hosting and running the app all happen in one place.</p>""",
 price_type="paid", official_url="https://replit.com/", company="Replit",
 platforms="Web, Windows, macOS, iOS, Android",
 verdict="Replit is one of the fastest ways to go from an idea to a working, hosted app without setting anything up, and its agents now reach into code review and production monitoring. Costs depend on how much you build, so set a budget limit early. Professional teams with their own stack may prefer an AI coding tool inside their existing editor.",
 best_for="Founders and small businesses building internal tools or first products\nProduct managers prototyping ideas without engineering help\nDevelopers who want hosting, database and login handled for them\nTeams that want agents to fix production issues and review pull requests",
 not_for="Developers who want to keep working in their own editor and hosting\nAnyone who needs a fixed, predictable monthly cost for heavy AI use\nLarge codebases that cannot be moved to Replit's cloud",
 hands_on="",
 key_features="Replit Agent: builds apps from a description, with tasks running in parallel\nFree, Power and Max modes: pay more only for harder requests\nBuilt-in hosting, database, authentication and monitoring\nCloud Agents: pull requests and code review on GitHub and GitLab\nMissions: groups of agents working to a goal within a budget\nMobile app building for iPhone and Android",
 use_cases_text="Building internal tools, dashboards and simple SaaS products\nPrototyping product ideas to test with users\nPublishing websites and web apps with one click\nAutomating code review and bug fixes\nBuilding native mobile apps",
 pros="Build, host and run an app in one place\nNo local setup needed\nBudget limits and confirmation before paid actions\nApps for desktop and mobile",
 cons="Costs vary with effort, which makes heavy use hard to predict\nThird-party models are charged at API rates from your credits\nThe Starter plan is no longer offered to new users\nApps are tied to Replit's hosting unless you move them",
 pricing_plans="Core | $20/month; $18/month billed yearly | Monthly credits for powerful models and cloud services, unlimited workspaces, one-click publishing\nPro | $100/month; $90/month billed yearly | $100 of monthly credits, premium support, up to 15 collaborators, 28-day database rollback\nEnterprise | Contact sales | SSO, SCIM, audit logs, private networking, bring your own cloud",
 pricing_detail="Prices exclude tax. Credits pay for paid AI modes and cloud services; extra usage is pay-as-you-go, with budget limits and alerts. Pro credits roll over for two months.",
 pricing_source="https://replit.com/pricing",
 tool_faq="""How much does Replit cost? | Replit Core costs $20 a month ($18 billed yearly) and Pro costs $100 a month ($90 billed yearly). Enterprise is priced on request. Extra usage beyond the included credits is pay-as-you-go.
What is Replit Agent? | Replit Agent builds apps from a plain-English description. It writes the code, sets up the database and login, and publishes the app on Replit's hosting.
Can Replit build mobile apps? | Yes. Replit Agent can build native iPhone and Android apps, which you can test with Expo Go and submit to the app stores.
How does Replit charge for AI? | Each plan includes monthly credits. Free mode covers everyday requests, while Power and Max modes use effort-based pricing, and Replit asks before a paid action starts.
Does Replit host my app? | Yes. Apps are hosted on Replit with a built-in database, authentication and monitoring, and you can publish them in one click.""",
 seo_title="Replit Review 2026: Agent, Pricing & App Hosting",
 seo_description="Replit Agent builds and hosts apps from a description. See Core and Pro pricing, how credits and effort-based pricing work, Cloud Agents, pros and cons.",
 sources=["https://replit.com/pricing","https://replit.com/","https://docs.replit.com/billing/ai-billing.md","https://replit.com/blog/"],
 notes_for_owner="Agent version number (Agent 4) appears only in testimonials, so no version number is used.")

tool('ideogram', title="Ideogram",
 excerpt="Ideogram is an AI image generator known for accurate text in images, now on its Ideogram 4.6 model. Credits from $10, plans from $16 a month.",
 content_html="""<p>Ideogram is an AI image platform, founded in 2023 and based in Toronto, that made its name by getting text right inside images. Posters, logos, packaging, social graphics and t-shirt designs are where it stands out, because words come out spelled correctly far more often than with many rivals. It also runs video models from other companies and offers an API.</p>
<h3>Models</h3><p>Ideogram 4.6, released on 19 November 2026, is the current model. It can create images at up to 4K, takes up to five reference images, and has four quality levels, so you can trade cost for detail. An open-weight version, Ideogram 4.6 Dev, followed in December 2026 for people who want to run it themselves; commercial use of it is free only for businesses under $1 million in yearly revenue. Older models remain available, and Ideogram 3.0 is still the one to use for style presets, negative prompts and colour palettes.</p>
<h3>Editing and production tools</h3>
<ul><li>Precise Edit changes a selected area from a text prompt.</li>
<li>Studio can extend an image past its edges, change its shape and repaint one part (formerly called Magic Fill).</li>
<li>Character keeps the same face across images from one to five reference photos.</li>
<li>Batch generation creates up to 500 images from a list or spreadsheet.</li>
<li>Custom models learn your style from 15 to 100 of your own images.</li>
<li>Upscaling, transparent backgrounds, editable text layers and SVG vector output.</li></ul>
<h3>Plans, privacy and rights</h3><p>New accounts no longer get free credits: since 26 November 2026 you need to buy credits or subscribe to generate. Pay-as-you-go credits start at $10 and cost one cent each. Subscriptions start with Plus at $16 a month billed yearly. Images made on Plus and higher plans stay private until you publish them; pay-as-you-go images are public. Ideogram does not claim ownership of your images and allows commercial use.</p>
<h3>How it compares</h3><p><a href="/ai-tools/midjourney/">Midjourney</a> is stronger for artistic and cinematic images. <a href="/ai-tools/canva-ai/">Canva AI</a> fits people who want to drop generated images into templates, and <a href="/ai-tools/adobe-firefly/">Adobe Firefly</a> suits teams that need Adobe's commercial safety and Creative Cloud. For designs with lettering, Ideogram is often the first choice.</p>""",
 price_type="paid", official_url="https://ideogram.ai/", company="Ideogram",
 platforms="Web, iOS, API",
 verdict="Ideogram is one of the best AI image tools for anything with words in it, and Ideogram 4.6 adds 4K output and stronger editing. The end of free credits for new users means you pay from the first image, though pay-as-you-go keeps the entry cost at $10. Choose a subscription if you need private images.",
 best_for="Designers making posters, logos and social graphics with text\nPrint-on-demand sellers creating t-shirt and product designs\nMarketers producing many variations with batch generation\nDevelopers adding image generation through an API",
 not_for="New users who want a free plan\nPeople who need private images without a subscription\nArtists focused on painterly or cinematic styles",
 hands_on="",
 key_features="Ideogram 4.6: up to 4K images with up to five reference images\nAccurate text in images for posters, logos and packaging\nPrecise Edit and Studio: edit, extend, reframe and repaint images\nCharacter: consistent faces from one to five reference photos\nBatch generation: up to 500 images from a list or spreadsheet\nCustom models trained on your own images\nAPI, MCP server and Adobe Illustrator plugin",
 use_cases_text="Designing posters, flyers and social media graphics\nCreating logos and brand concepts\nMaking print-on-demand designs\nEditing product photos\nGenerating large batches of ad variations",
 pros="Reliable text rendering inside images\nPay-as-you-go option from $10 with no subscription\nStrong editing and batch tools\nCommercial use allowed, with private images on paid plans",
 cons="No free credits for new accounts since November 2026\nPay-as-you-go images are public\nNo Android app confirmed\nSubscription credits do not roll over",
 pricing_plans="Pay as you go | From $10 in credits | No subscription; 1 cent per credit; credits last 365 days; images are public\nPlus | $20/month; $16/month billed yearly | $24 in credits a month, private generations\nPro | $60/month; $48/month billed yearly | $75 in credits a month, private generations\nMax | $125/month; $99/month billed yearly | $160 in credits a month, private generations\nTeam | $30/user/month; $24/user/month billed yearly | $36 in credits per user a month, minimum two users\nEnterprise | Contact sales | Custom models, on-premises hosting, SSO, indemnity",
 pricing_detail="Prices are in US dollars and exclude tax. New accounts created from 26 November 2026 get no free credits, subscriptions have no free trial, and subscription credits do not roll over.",
 pricing_source="https://ideogram.ai/pricing/",
 tool_faq="""Is Ideogram free? | Not for new users. Accounts created since 26 November 2026 get no free credits, so you need to buy credits (from $10) or subscribe to generate images.
What is the latest Ideogram model? | Ideogram 4.6, released on 19 November 2026. It creates images up to 4K and accepts up to five reference images. An open-weight Dev version followed in December 2026.
Can I use Ideogram images commercially? | Yes. Ideogram does not claim ownership of your images and allows commercial use, though you are responsible for not infringing others' rights.
Are my Ideogram images private? | On Plus, Pro, Max, Team and Enterprise plans, new images stay private until you publish them. Images made with pay-as-you-go credits are public.
Does Ideogram have an API? | Yes. The API is paid from prepaid credits with no subscription needed, and Ideogram 4.6 images start at $0.008 each.""",
 seo_title="Ideogram Review 2026: Ideogram 4.6, Pricing & Credits",
 seo_description="Ideogram makes AI images with accurate text. See Ideogram 4.6, pay-as-you-go and plan prices, the end of free credits, privacy, pros and cons.",
 sources=["https://ideogram.ai/pricing/","https://ideogram.ai/models/4.6/","https://ideogram.ai/llm-info/","https://docs.ideogram.ai/plans-and-billing/available-plans"],
 notes_for_owner="Ideogram removed free credits for new accounts on 26 November 2026; price_type changed to paid.")

tool('pika', title="Pika",
 excerpt="Pika is an AI video, image and sound platform with its own models plus Veo, Kling and Seedance. Free to try, paid plans from $8 a month billed yearly.",
 content_html="""<p>Pika is an AI creative platform for video, images and sound. It relaunched in September 2026 as "the new Pika", which brings Pika's own models and many models from other companies into one app. You pick an app for the job you want, such as adding an object to a video, and Pika runs the model behind it.</p>
<h3>Models</h3><p>Pika's own models are Pika 2.5 for video, Pika H3 Flex, a newer open-weight video model that makes 5 to 15 second clips with built-in audio, and Pika Audio. The platform also offers models from other companies, including Google's Veo 3.1, Kling, Seedance, Wan, MiniMax and Gemini Omni. Every model and app is available on every plan; what changes is how many credits you get.</p>
<h3>Apps</h3>
<ul><li>Pikaffects turns a photo into an effect video, for example melting or squishing an object.</li>
<li>Pikadditions adds a person, object or element into an existing video.</li>
<li>Pikaframes turns two to five still images into a video with transitions between them.</li>
<li>Swap Anything changes subjects, outfits or settings in a clip.</li>
<li>Video Studio builds multi-shot videos of up to 30 seconds with consistent characters and products.</li>
<li>Music, speech and sound effect studios add audio.</li></ul>
<h3>Plans, credits and rights</h3><p>All downloads on current plans, including the free plan, come without a watermark. The free plan has no monthly credits, but you can buy credit packs. Commercial use needs a paid plan: Starter, Creator or Fancy. Costs depend on the model; Pika gives the example of a five-second 720p Seedance clip using about 116 credits, around $1.93 on Starter. Monthly credits do not carry over, while top-up credits last 365 days.</p>
<h3>Where it works</h3><p>Pika runs on the web and has an iPhone app. Android users download the app directly from Pika's site, as it is not on Google Play. Pika also works inside ChatGPT, Claude and Codex through plugins, and offers a separate developer API.</p>
<h3>How it compares</h3><p><a href="/ai-tools/runway-ml/">Runway</a> offers more professional editing tools and its own Gen-4.5 model. <a href="/ai-tools/capcut/">CapCut</a> is better for full editing of social videos. For presenter videos, <a href="/ai-tools/heygen/">HeyGen</a> is the better fit. Pika stands out for quick, playful effects and access to many models on one bill.</p>""",
 price_type="freemium", official_url="https://pika.art/", company="Pika (Mellis, Inc.)",
 platforms="Web, iOS, Android (direct download), API",
 verdict="Pika is a fun and flexible AI video platform, with quick effect apps and many top models under one credit balance. The free plan has no watermark but no monthly credits or commercial rights, so anyone posting for a business needs Starter or above. Watch credit costs, as premium third-party models use credits fast.",
 best_for="Social media creators who want eye-catching effects quickly\nCreators who want to try several video models in one app\nMarketers making short product and promo clips\nPeople who want playful edits to their own photos and videos",
 not_for="Free users who need commercial rights\nEditors who need a full timeline editor\nAndroid users who only install apps from Google Play",
 hands_on="",
 key_features="Pika 2.5 and Pika H3 Flex: Pika's own video models, H3 Flex with built-in audio\nThird-party models: Veo 3.1, Kling, Seedance, Wan, MiniMax and more\nPikaffects: effect videos from a single photo\nPikadditions: add objects or people to an existing video\nPikaframes: videos from two to five keyframes\nVideo Studio: multi-shot videos up to 30 seconds\nMusic, speech and sound effect studios",
 use_cases_text="Creating short social videos and effects\nAdding products or characters into existing clips\nTurning images into animated sequences\nMaking promo clips with sound\nTesting different video models on the same idea",
 pros="No watermark, even on the free plan\nMany video models under one credit balance\nQuick, easy effect apps\nWorks inside ChatGPT, Claude and Codex",
 cons="Commercial use needs a paid plan\nFree plan has no monthly credits\nCredits run out fast with premium models\nAndroid app is not on Google Play",
 pricing_plans="Free | Free | Buy credit packs as needed; no monthly credits; no commercial licence\nStarter | $10/month; $8/month billed yearly | 600 credits a month, commercial licence\nCreator | $35/month; $28/month billed yearly | 2,600 credits a month, commercial licence\nFancy | From $95/month; from $76/month billed yearly | 8,550+ credits a month, commercial licence\nEnterprise | Contact sales | Custom pricing and terms",
 pricing_detail="Prices are in USD. Top-up credits cost $1 per 60 credits (minimum $25) and last 365 days; monthly plan credits do not carry over. Payments are non-refundable.",
 pricing_source="https://pika.art/pricing",
 tool_faq="""Is Pika free? | Yes. The free plan lets you use every app and model and download without a watermark, but it has no monthly credits, so you buy credit packs, and it has no commercial licence.
Can I use Pika videos commercially? | Yes, on a paid plan: Starter, Creator or Fancy. The free plan does not include commercial use, even if you buy credit packs.
Does Pika add a watermark? | No. Downloads on current plans, including the free plan, are watermark-free.
What models does Pika use? | Pika's own Pika 2.5 and Pika H3 Flex, plus models from other companies such as Veo 3.1, Kling, Seedance, Wan and MiniMax.
Is Pika on Android? | Yes, but Pika does not publish on Google Play. Android users download the app from Pika's own website.""",
 seo_title="Pika Review 2026: AI Video Apps, Models & Pricing",
 seo_description="Pika offers AI video effects and models like Veo 3.1 and Kling in one app. See plans from free to $95 a month, credits, commercial rights, pros and cons.",
 sources=["https://pika.art/pricing","https://pika.art/","https://pika.art/faq","https://pika.art/blog/welcome-to-the-new-pika","https://pika.art/download"],
 notes_for_owner="The Pikaframes page mentions Starter with 900 credits, the pricing page says 600; the pricing page is used.")

tool('jasper-ai', title="Jasper",
 excerpt="Jasper is an AI marketing platform with brand-aware agents for content, SEO and campaigns. Pro costs $59 a month billed yearly, with a 7-day trial.",
 content_html="""<p>Jasper began as an AI copywriting tool and has become an AI platform for marketing teams. Its focus is content that stays on brand: you give Jasper your brand voice, style guide, audiences and product facts once, and its agents use them in everything they write. Jasper says it serves more than 100,000 customers and was named a Leader in the Forrester Wave for content creation in late 2026.</p>
<h3>How it works</h3><p>Jasper IQ stores your brand voice, style rules, audience profiles and product knowledge, and applies them to every output. On top of it sit more than 100 ready-made marketing agents for tasks such as SEO and generative engine optimisation (GEO) content, campaigns, email, social posts, personalisation and research. Canvas is the workspace where you create and edit content, and the Business plan adds a no-code builder for your own agents and Jasper Grid for working at scale.</p>
<h3>Recent additions</h3>
<ul><li>A GEO Agent and GEO Hub (June 2026) for content that performs in AI search.</li>
<li>Product IQ (August 2026), which keeps product facts accurate across content.</li>
<li>Multiple Audiences (October 2026), writing for up to four audiences in one go.</li>
<li>Newer models in its Agent Studio, including GPT-6 and Claude Opus 5.5.</li>
<li>Integrations with Asana, monday.com, Jira, Webflow, Semrush, Google Search Console and Slack, plus a Jasper connector for Claude.</li></ul>
<h3>Images</h3><p>Jasper also includes image tools for marketing work: image generation and editing, background removal and replacement, text removal, upscaling and product packshots.</p>
<h3>Plans and privacy</h3><p>Pro costs $69 a month, or $59 a month billed yearly, for one seat, with a 7-day free trial. More than one user means moving to the Business plan, which is priced on request with a 12-month minimum and adds custom agents, API access, unlimited brand voices and admin controls. Jasper says customer data is not used to train AI models, and it holds SOC 2 Type II certification.</p>
<h3>How it compares</h3><p>General assistants such as <a href="/ai-tools/chatgpt/">ChatGPT</a> and <a href="/ai-tools/claude/">Claude</a> cost less and can write marketing copy, but they do not manage brand voice, audiences and approvals for a team. <a href="/ai-tools/grammarly/">Grammarly</a> helps polish and keep tone consistent but is not built for producing campaigns. Jasper makes most sense for marketing teams that publish a lot and need it to sound like one brand.</p>""",
 price_type="paid", official_url="https://www.jasper.ai/", company="Jasper AI",
 platforms="Web, Chrome and Edge extension, API (Business)",
 verdict="Jasper is a strong choice for marketing teams that need a lot of on-brand content, with brand knowledge, agents and integrations that general chatbots lack. It is expensive for individuals, and any team of two or more must move to the custom-priced Business plan. Solo marketers will usually get more value from a general AI assistant.",
 best_for="Marketing teams producing high volumes of on-brand content\nCompanies with several brands, products or audiences\nTeams focused on SEO and visibility in AI search\nOrganisations that need admin controls and integrations",
 not_for="Individuals on a tight budget\nSmall teams of two or three who do not want an annual contract\nPeople who only need occasional writing help",
 hands_on="",
 key_features="Jasper IQ: stores brand voice, style guides, audiences and product facts\n100+ marketing agents for SEO, GEO, campaigns, email and social\nCanvas: workspace for creating and editing content\nCustom agents and Jasper Grid on the Business plan\nImage tools: generation, editing, background removal and packshots\nIntegrations with Webflow, Semrush, Slack, Jira and more",
 use_cases_text="Writing blog posts and SEO content in a brand voice\nCreating campaign assets across channels\nPersonalising content for different audiences\nOptimising content for AI search engines\nProducing product images and packshots",
 pros="Keeps content consistent with brand voice and product facts\nLarge library of ready-made marketing agents\nStrong integrations with marketing tools\nCustomer data is not used to train AI models",
 cons="Pro is limited to one seat\nTeams must move to custom-priced Business with a 12-month minimum\nMore expensive than general AI assistants\nAPI access only on Business",
 pricing_plans="Pro | $69/month; $59/month billed yearly | One seat, Canvas, marketing agents, 2 brand voices, 5 knowledge assets, 3 audiences\nBusiness | Contact sales | Custom agents, Jasper Grid, unlimited brand voices and knowledge, API access, admin controls; 12-month minimum",
 pricing_detail="Prices are in USD. Pro has a 7-day free trial and yearly billing is a 12-month commitment. Teams with more than one user need the Business plan; non-profits can get 20% off.",
 pricing_source="https://www.jasper.ai/pricing",
 tool_faq="""How much does Jasper cost? | Jasper Pro costs $69 a month, or $59 a month billed yearly, for one seat. The Business plan for teams is priced on request with a 12-month minimum.
Does Jasper have a free trial? | Yes. You can try the Pro plan free for 7 days.
Can a team use Jasper Pro? | Pro includes one seat. Teams with more than one user need the Business plan.
What is Jasper IQ? | Jasper IQ stores your brand voice, style guide, audience profiles and product knowledge, and applies them to everything Jasper creates.
Does Jasper train AI on my content? | Jasper says customer data is not used to train AI models.""",
 seo_title="Jasper AI Review 2026: Pricing, Agents & Brand Voice",
 seo_description="Jasper is an AI marketing platform with brand-aware agents. See Pro at $59 a month billed yearly, the Business plan, Jasper IQ, GEO tools, pros and cons.",
 sources=["https://www.jasper.ai/pricing","https://www.jasper.ai/","https://www.jasper.ai/blog"],
 notes_for_owner="Jasper's help centre blocked the page reader.")

tool('adobe-firefly', title="Adobe Firefly",
 excerpt="Adobe Firefly creates and edits images, video, audio and vectors with Adobe's commercially safe models plus Google, OpenAI and other partner models.",
 content_html="""<p>Adobe Firefly is Adobe's AI creative studio. It creates and edits images, video, audio and vector graphics from text prompts, and it connects to Photoshop, Illustrator, Premiere, Lightroom and Adobe Express so you can carry results into the rest of your work. It runs on the web and has apps for iPhone and Android.</p>
<h3>Models</h3><p>Firefly offers Adobe's own models, including Firefly Image 5 and the Firefly Video Model, alongside partner models from other companies: Google's Gemini and Nano Banana, OpenAI's GPT Image, FLUX, Runway, Kling, Luma AI and ElevenLabs for audio. Adobe says its own models are trained on licensed and public domain content, never on what you create or upload, and that their output is safe for commercial use. For partner models, Adobe says you are responsible for checking whether the output suits your project. Generated files carry Content Credentials that show AI was used.</p>
<h3>What you can make</h3>
<ul><li>Images from text, sketches or other images, plus Generative Fill, Generative Expand, object removal, background removal and upscaling.</li>
<li>Video from text or images, a multitrack video editor, upscaling and video translation.</li>
<li>Audio: text to speech, music, sound effects and dubbing in 20+ languages.</li>
<li>Firefly Boards, an infinite canvas for mood boards and storyboards with an AI assistant and Adobe's Creative Agent.</li>
<li>Vector graphics and designs for print and motion.</li></ul>
<h3>Credits and plans</h3><p>Paid plans include unlimited standard image and vector generation; premium features such as video, audio and partner models use generative credits, which reset each month and do not roll over. Firefly Standard ($9.99 a month) includes 2,000 credits, Firefly Pro ($19.99) 4,000 credits plus Photoshop on web and mobile, and Firefly Pro Plus ($49.99) 10,000 credits. The free plan has limited daily generations. New purchases can be cancelled within 14 days for a full refund.</p>
<h3>How it compares</h3><p><a href="/ai-tools/midjourney/">Midjourney</a> is often preferred for artistic images, and <a href="/ai-tools/runway-ml/">Runway</a> for creative video. <a href="/ai-tools/canva-ai/">Canva AI</a> is simpler for quick social designs. Firefly's advantages are its commercial-safety approach, many models in one place and close links to Adobe's apps. For a designer who already pays for Creative Cloud, it is often the easiest way to add AI to existing work.</p>""",
 price_type="freemium", official_url="https://www.adobe.com/products/firefly.html", company="Adobe",
 platforms="Web, iOS, Android, inside Photoshop, Illustrator, Premiere, Lightroom and Adobe Express",
 verdict="Adobe Firefly is the natural choice for creatives already using Adobe apps, with commercially safe Adobe models and leading partner models in one place. Unlimited standard images on paid plans are good value, but video, audio and partner models use credits quickly. Check partner model outputs yourself, as Adobe's commercial-safety promise covers its own models.",
 best_for="Designers and photographers working in Photoshop and Adobe apps\nBrands that want commercially safe AI images\nCreative teams that want many AI models under one subscription\nVideo and audio creators who need translation and dubbing",
 not_for="People who only need occasional free images\nUsers who want unlimited video generation\nCreators who never use Adobe's other apps",
 hands_on="",
 key_features="Firefly Image 5 and Firefly Video Model: Adobe's own commercially safe models\nPartner models from Google, OpenAI, FLUX, Runway, Kling, Luma AI and ElevenLabs\nGenerative Fill and Expand, object and background removal, upscaling\nVideo generation, editing and translation\nAudio: text to speech, music, sound effects and dubbing\nFirefly Boards: mood boards and storyboards with an AI assistant",
 use_cases_text="Creating and editing marketing images\nExtending and fixing photos with Generative Fill\nProducing short videos and storyboards\nDubbing and translating video into other languages\nCreating vector graphics and print designs",
 pros="Adobe's own models are trained on licensed content and marked safe for commercial use\nMany leading partner models in one app\nUnlimited standard image generation on paid plans\nWorks closely with Photoshop, Premiere and Express",
 cons="Video, audio and partner models use limited credits\nCredits do not roll over\nCommercial safety does not cover partner model outputs\nIP indemnity is only for eligible enterprise customers",
 pricing_plans="Free | Free | Limited daily image and video generations\nFirefly Standard | $9.99/month | 2,000 generative credits a month (up to 400 images or 20 five-second videos)\nFirefly Pro | $19.99/month | 4,000 generative credits a month, Photoshop on web and mobile, Adobe Express Premium\nFirefly Pro Plus | $49.99/month | 10,000 generative credits a month (up to 2,000 images or 100 five-second videos)",
 pricing_detail="US prices. Paid plans include unlimited standard image and vector generation; video, audio and partner models use credits, which reset monthly. Team plans are also sold, and new purchases can be cancelled within 14 days for a full refund.",
 pricing_source="https://www.adobe.com/products/firefly/plans.html",
 tool_faq="""Is Adobe Firefly free? | Yes, with limits. The free plan gives limited daily image and video generations and limited access to partner models.
How much does Adobe Firefly cost? | In the US, Firefly Standard costs $9.99 a month, Pro $19.99 and Pro Plus $49.99. Team plans are also available.
Is Adobe Firefly safe for commercial use? | Adobe says output from its own Firefly models is safe for commercial use. For partner models, such as Google or OpenAI models, you must check the output suits your project.
Which AI models are in Firefly? | Adobe's Firefly Image 5 and Firefly Video Model, plus partner models from Google, OpenAI, FLUX, Runway, Kling, Luma AI and ElevenLabs.
What are generative credits? | Credits pay for premium features such as video, audio and partner models. They reset each month and do not roll over, while standard image generation is unlimited on paid plans.""",
 seo_title="Adobe Firefly Review 2026: Models, Credits & Pricing",
 seo_description="Adobe Firefly makes images, video and audio with Adobe and partner AI models. See plans from free to $49.99 a month, credits, commercial safety and more.",
 sources=["https://www.adobe.com/products/firefly/plans.html","https://www.adobe.com/products/firefly.html","https://blog.adobe.com/en/publish/2026/11/10/adobe-firefly-premiere-mobile-ways-create-videos-edit-content-perfect-soundtrack-stories"],
 notes_for_owner="US prices read through Chrome with country=US. Billing term for individual prices (monthly vs annual) is not stated on the plans page.")

tool('deepl-write', title="DeepL Write",
 excerpt="DeepL Write corrects and improves your writing with style and tone options. Free to try, with Write Pro as an add-on or included in DeepL Business.",
 content_html="""<p>DeepL Write is the writing assistant from DeepL, the company best known for its AI translator. It fixes spelling, grammar and punctuation, suggests alternative words and sentences, and rewrites text in a chosen style and tone. It is aimed at people writing in English or another European language who want clear, natural text, including non-native speakers.</p>
<h3>What it does</h3>
<ul><li>Corrects errors as you type and explains improvements.</li>
<li>Suggests alternative words and phrasing so you can choose your own wording.</li>
<li>Rewrites text in styles such as business, academic and casual, and tones such as friendly, diplomatic and enthusiastic.</li>
<li>Applies shared style rules, so a team's writing follows the same conventions.</li></ul>
<p>DeepL's product page lists English, German, French, Spanish, Italian and Portuguese, with more languages coming.</p>
<h3>Free and Write Pro</h3><p>You can use DeepL Write for free in the browser. Write Pro adds the full feature set and works wherever you write, including Google Workspace and Microsoft 365, through the desktop apps, browser extensions for Chrome, Firefox and Edge, and add-ins for Word and Outlook. Write Pro is sold as an add-on to the DeepL Individual and Team plans and is included in the Business plan.</p>
<h3>Privacy</h3><p>For paying subscribers, DeepL says texts are stored only temporarily, as needed to provide the service, then deleted, and are never used to train its AI models. DeepL describes its processes and infrastructure as certified to ISO 27001 and SOC 2 Type II, which matters for companies with strict data rules, and Write Pro adds admin controls such as audit logs and custom encryption keys.</p>
<h3>Recent changes</h3><p>DeepL has been expanding beyond its own apps: in September 2026 it became available inside Microsoft Copilot, ChatGPT and Claude through MCP, and its Voice product now keeps your own voice when translating speech in real time.</p>
<h3>How it compares</h3><p><a href="/ai-tools/grammarly/">Grammarly</a> covers more apps and adds AI agents and plagiarism checks, but DeepL Write is a strong choice if you also translate or write in several European languages. General assistants such as <a href="/ai-tools/chatgpt/">ChatGPT</a> and <a href="/ai-tools/claude/">Claude</a> can rewrite text too, but without DeepL's focused editing interface and data controls. If you only need quick fixes, the free version is enough to judge whether the suggestions suit your writing.</p>""",
 price_type="freemium", official_url="https://www.deepl.com/en/write", company="DeepL",
 platforms="Web, Windows, macOS, iOS, Android, Chrome, Firefox and Edge extensions, Word and Outlook add-ins",
 verdict="DeepL Write is a clean, accurate writing assistant, especially useful for people who write in more than one European language or already use DeepL Translator. The free version is good for occasional checks, while Write Pro is best value for teams on DeepL's Business plan, where it is included. Grammarly offers broader features if you write mainly in English.",
 best_for="Non-native speakers writing in English or European languages\nTeams already using DeepL Translator\nBusinesses that need strict data handling for written text\nWriters who want style and tone suggestions without heavy AI rewriting",
 not_for="People who need plagiarism checks or AI detection\nWriters working mainly in Asian languages\nUsers who want long drafts written from scratch",
 hands_on="",
 key_features="Error correction: spelling, grammar and punctuation as you type\nWord and sentence alternatives\nStyles and tones: business, academic, casual, friendly, diplomatic and more\nShared style rules for teams\nWorks in Google Workspace and Microsoft 365 with Write Pro\nPrivacy: Pro texts are not used for training and are deleted after processing",
 use_cases_text="Polishing emails and business documents\nImproving texts written in a second language\nKeeping team writing consistent with style rules\nAdjusting the tone of messages to clients\nChecking academic writing",
 pros="Natural, accurate suggestions in several European languages\nFree version for occasional use\nStrong privacy for paying customers\nWorks with DeepL Translator in the same apps",
 cons="Fewer supported languages than DeepL Translator\nWrite Pro is a paid add-on on Individual and Team plans\nNo plagiarism checker or AI detector\nFull features need a subscription",
 pricing_plans="Free | Free | DeepL Write in the browser with free-plan limits\nDeepL Individual + Write Pro | $8.74/month plus $7.49/month for Write Pro, billed yearly | Write Pro as an add-on to DeepL Pro Individual\nDeepL Team + Write Pro | $28.74/user/month plus $7.49/user/month for Write Pro, billed yearly | Write Pro as an add-on for teams\nDeepL Business | $57.49/user/month billed yearly | Write Pro included, with admin and security features\nEnterprise | Contact sales | Custom pricing",
 pricing_detail="US prices. Monthly billing costs more: Individual $10.49, Team $34.49 and Business $68.99 per user, with Write Pro at $9.49 as an add-on. Yearly billing saves 16%, and Individual and Team have a 30-day free trial.",
 pricing_source="https://www.deepl.com/en/pro",
 tool_faq="""Is DeepL Write free? | Yes. You can use DeepL Write for free in the browser. Write Pro adds the full feature set, integrations and stronger data protection.
How much does DeepL Write Pro cost? | In the US, Write Pro is a $7.49 per user per month add-on (billed yearly) to DeepL Individual or Team, and it is included in DeepL Business at $57.49 per user per month billed yearly.
Which languages does DeepL Write support? | DeepL's product page lists English, German, French, Spanish, Italian and Portuguese, with more languages coming.
Does DeepL store my texts? | For paying subscribers, DeepL stores texts only temporarily as needed to provide the service, then deletes them, and never uses them to train its AI.
Does DeepL Write work in Word and Google Docs? | Yes, with Write Pro. It works in Microsoft 365 and Google Workspace through DeepL's add-ins and browser extensions.""",
 seo_title="DeepL Write Review 2026: Write Pro Pricing & Features",
 seo_description="DeepL Write fixes grammar and improves style and tone. See free vs Write Pro, US prices from $7.49 a month as an add-on, languages, privacy, pros and cons.",
 sources=["https://www.deepl.com/en/write","https://www.deepl.com/en/pro","https://www.deepl.com/en/products/write","https://www.deepl.com/en/blog"],
 notes_for_owner="US prices read through Chrome by choosing United States (USD) on the pricing page. The language list on the product page (6 languages) differs from a 2024 blog post listing more; the current product page is used.")

tool('leonardo-ai', title="Leonardo.Ai",
 excerpt="Leonardo.Ai is an AI platform for images, video, editing and upscaling with 80+ models. Free with 150 daily tokens, paid plans from $10 a month billed yearly.",
 content_html="""<p>Leonardo.Ai is a generative AI platform for creators and businesses that covers images, video, editing and upscaling. It gives access to more than 80 models on paid plans and lets you train your own models on your style. Leonardo connects with Canva, and its help centre explains how to take Leonardo images into Canva for further editing.</p>
<h3>What you can do</h3>
<ul><li>Create images from prompts or from your own trained models, tailored to a style or brand.</li>
<li>Turn still images into video and animation for social posts, stories and product content.</li>
<li>Edit images and video while keeping characters, composition and style, with tools such as Character Reference for consistent people.</li>
<li>Upscale images for print and high-resolution screens.</li>
<li>Generate 3D content and use real-time canvas tools.</li>
<li>Build Leonardo into your own products with its API.</li></ul>
<h3>Ownership and privacy</h3><p>Leonardo allows commercial use on every plan, including Free. Ownership depends on how an image was made: anything made with paid tokens or while subscribed belongs to you, while images made only with free daily tokens belong to Leonardo, which gives you a permanent, royalty-free licence to use them, including commercially. Anyone can generate privately, including free users, and Leonardo says it does not use private content to train AI models without your consent. Public content can be used by Leonardo, including for training.</p>
<h3>Plans</h3><p>The free plan gives 150 fast tokens a day with automatic model choice and public creations. Essential ($12 a month, or $10 billed yearly) gives 8,500 tokens a month, access to 80+ models and private creations. Premium ($30, or $24 yearly) gives 25,000 tokens and unlimited relaxed image generation on selected models, and Ultimate ($60, or $48 yearly) gives 60,000 tokens. Team plans start at $24 per seat a month. Unused tokens go into a token bank up to three times your monthly amount.</p>
<h3>How it compares</h3><p><a href="/ai-tools/midjourney/">Midjourney</a> is a favourite for artistic images but has no free plan. <a href="/ai-tools/ideogram/">Ideogram</a> is stronger for text in images, and <a href="/ai-tools/adobe-firefly/">Adobe Firefly</a> fits teams working in Adobe apps. Leonardo stands out for its free daily tokens, custom models and production tools.</p>""",
 price_type="freemium", official_url="https://leonardo.ai/", company="Leonardo.Ai",
 platforms="Web, mobile and desktop apps, API",
 verdict="Leonardo.Ai is a versatile, good-value platform for images and video, with a usable free plan, custom models and many models on paid plans. Pay attention to ownership: images made only with free tokens belong to Leonardo, even though you may use them commercially. Regular creators will get the most from Premium's unlimited relaxed generation.",
 best_for="Creators who want a free daily allowance to experiment\nGame artists and designers who train custom models on their style\nSocial media creators who need images and short videos\nTeams that want shared tokens and private team generation",
 not_for="Anyone who needs to own free-plan images outright\nUsers who want a single simple model rather than many choices\nPeople who need perfect text inside images",
 hands_on="",
 key_features="80+ models on paid plans, with automatic model choice on Free\nCustom models trained on your own images\nImage to video and motion tools\nEditing that keeps characters, composition and style\nUpscaling for print and high-resolution delivery\nPrivate generation for all users\nAPI for developers",
 use_cases_text="Creating concept art and game assets\nProducing social media images and short videos\nEditing product images\nTraining a model on a brand or art style\nUpscaling images for print",
 pros="Free plan with 150 tokens a day\nCommercial use allowed on every plan\nPrivate generation available to everyone\nUnused tokens build up in a token bank",
 cons="Free-plan images belong to Leonardo, not to you\nModel choice is automatic only on Free\nToken costs vary by model and setting\nMany options can overwhelm beginners",
 pricing_plans="Free | Free | 150 fast tokens a day, automatic model choice, public creations\nEssential | $12/month; $10/month billed yearly | 8,500 fast tokens a month, 80+ models, private creations, 10 custom models\nPremium | $30/month; $24/month billed yearly | 25,000 fast tokens a month, unlimited relaxed image generation on selected models, 20 custom models\nUltimate | $60/month; $48/month billed yearly | 60,000 fast tokens a month, unlimited relaxed image generation, 50 custom models\nTeam | From $24/seat/month | Shared tokens, private team generations, unlimited relaxed image and video generation on selected models",
 pricing_detail="Prices exclude tax; yearly billing saves up to 20%. Unused paid tokens roll into a token bank up to three times the monthly amount, and top-up tokens can be bought on paid plans.",
 pricing_source="https://leonardo.ai/pricing/",
 tool_faq="""Is Leonardo.Ai free? | Yes. The free plan gives 150 fast tokens a day, with automatic model choice and public creations by default.
Can I use Leonardo.Ai images commercially? | Yes, on every plan including Free. Images made with paid tokens or while subscribed belong to you; images made only with free tokens belong to Leonardo but come with a royalty-free licence for commercial use.
How much does Leonardo.Ai cost? | Essential costs $12 a month ($10 billed yearly), Premium $30 ($24) and Ultimate $60 ($48). Team plans start at $24 per seat a month.
Are my Leonardo.Ai images private? | You can generate privately on any plan, including Free. Leonardo says it does not use private content to train AI without consent, while public content may be used for training.
Can I train my own model on Leonardo.Ai? | Yes. Paid plans let you train personal AI models on your own images: 10 on Essential, 20 on Premium and 50 on Ultimate.""",
 seo_title="Leonardo.Ai Review 2026: Pricing, Tokens & Ownership",
 seo_description="Leonardo.Ai makes AI images and video with 80+ models. See the free plan's 150 daily tokens, paid plans from $10 a month, ownership rules, pros and cons.",
 sources=["https://leonardo.ai/pricing/","https://leonardo.ai/","https://intercom.help/leonardo-ai/en/articles/8044018-commercial-use-and-ownership","https://intercom.help/leonardo-ai/en/articles/8044029-private-public-images"],
 notes_for_owner="Prices read through Chrome (leonardo.ai blocks automated fetching). Canva ownership of Leonardo was not stated on the pages read, so the page only mentions the Canva editing link. Platform icons on the pricing page show web, Apple, Windows and Android, so platforms are given generally.")

tool('udio', title="Udio",
 excerpt="Udio is an AI music generator that makes songs from prompts and lyrics. Free daily credits, Standard from $8 a month billed yearly. Downloads are disabled.",
 content_html="""<p>Udio is an AI music generator that creates songs with vocals and instruments from a text prompt or your own lyrics. Each generation produces a pair of songs, which you can extend, remix, edit or use as the starting point for new tracks. It runs on the web and has an iPhone app.</p>
<h3>A platform in transition</h3><p>Udio is changing how it works. In October 2025 it announced a partnership with Universal Music Group, and in November 2025 a licensing agreement with Warner Music Group that also settled their copyright lawsuit. Udio says these agreements let it train new models on the labels' music and work with their artists, and that it is building a new music service around them. As part of the change, downloading audio, video and stems was switched off, and Udio's help centre still lists downloads as disabled. Songs can still be shared through udio.com links that anyone can open.</p>
<h3>Features</h3>
<ul><li>Song creation from prompts or lyrics, in 32-second or 130-second generations.</li>
<li>Extend, remix and inpaint, which regenerates one section of a song.</li>
<li>Voices, to create songs with Udio's voice library or save and reuse your own voices.</li>
<li>Sessions, a timeline view for editing songs.</li>
<li>Styles, which use an existing song as a style reference.</li>
<li>Editing of music and lyrics, songs from uploaded audio, and custom cover art on paid plans.</li></ul>
<h3>Plans</h3><p>The free plan gives 10 credits a day, up to 100 a month, and three full-length songs a day. Standard ($10 a month, or $8 billed yearly) gives 2,400 credits a month and unlocks editing, audio uploads and voice control, with a free trial. Pro ($30, or $24 billed yearly) gives 6,000 credits and the highest limits. Monthly credits do not roll over, but extra credits you buy never expire, and students can get a discount.</p>
<h3>How it compares</h3><p><a href="/ai-tools/suno/">Suno</a> is Udio's closest rival and, unlike Udio at present, lets paid users download songs and use them commercially. <a href="/ai-tools/elevenlabs/">ElevenLabs</a> also makes music alongside its voice tools. Until Udio's new service launches, it suits experimenting and sharing on its own platform more than producing tracks to release.</p>""",
 price_type="freemium", official_url="https://www.udio.com/", company="Udio",
 platforms="Web, iOS",
 verdict="Udio still makes high-quality songs and has useful editing tools, but downloads are disabled while it moves to a new licensed service with Universal and Warner. That makes it hard to recommend for anyone who needs to release or reuse their music today. Keep an eye on it for its next launch, and use Suno if you need downloads now.",
 best_for="Hobbyists who want to create and share songs online\nMusic fans curious about AI music made with major-label partnerships\nCreators experimenting with lyrics and song ideas",
 not_for="Anyone who needs to download songs or stems\nCreators who want to release AI songs commercially today\nProducers who need to finish tracks in other software",
 hands_on="",
 key_features="Song generation from prompts or lyrics, two songs per generation\nExtend, remix and inpaint sections of a song\nVoices: Udio's voice library or your own saved voices\nSessions: timeline editing view\nStyles: use a song as a style reference\nSharing through public udio.com links",
 use_cases_text="Sketching song ideas from lyrics\nExperimenting with genres and styles\nRemixing and extending your own creations\nSharing songs with friends through links",
 pros="High-quality vocals and production\nFree daily credits with no card needed\nUseful editing tools such as inpainting and Sessions\nLicensing agreements with Universal and Warner",
 cons="Downloads of audio, video and stems are disabled\nCommercial use of songs is unclear during the transition\nNo Android app confirmed\nMonthly credits do not roll over",
 pricing_plans="Free | Free | 10 credits a day and 100 a month, up to 3 full-length songs a day\nStandard | $10/month; $8/month billed yearly ($96/year) | 2,400 credits a month, editing, audio uploads, voice control, free trial\nPro | $30/month; $24/month billed yearly ($288/year) | 6,000 credits a month, highest generation limits, all features",
 pricing_detail="Prices in USD; tax may apply. Monthly credits do not roll over; extra credits cost $3 for 100 or $25 for 1,000 and never expire. Students can get a discount.",
 pricing_source="https://www.udio.com/pricing",
 tool_faq="""Can I download songs from Udio? | Not at the moment. Udio disabled downloads of audio, video and stems in October 2025 as part of its partnership with Universal Music Group, and its help centre still lists them as disabled.
Is Udio free? | Yes. The free plan gives 10 credits a day, up to 100 a month, and up to three full-length songs a day.
How much does Udio cost? | Standard costs $10 a month ($8 billed yearly) and Pro $30 a month ($24 billed yearly).
Did Udio settle with record labels? | Yes. Udio announced a partnership with Universal Music Group in October 2025 and a licensing agreement with Warner Music Group in November 2025 that settled their copyright case.
What is the difference between Udio and Suno? | Both make full songs from prompts. Suno currently lets paid users download songs and use them commercially, while Udio's downloads are disabled during its transition.""",
 seo_title="Udio Review 2026: Pricing, Downloads & Label Deals",
 seo_description="Udio makes AI songs from prompts and lyrics. See plans from $8 a month, why downloads are disabled, the Universal and Warner deals and more.",
 sources=["https://www.udio.com/pricing","https://help.udio.com/en/articles/10739134-credits-and-credit-limits","https://www.udio.com/blog/a-new-era","https://www.udio.com/blog/udio-warner"],
 notes_for_owner="Prices read through Chrome. Udio's blog shows no 2026 posts; the help centre still says downloads are disabled. Commercial-use rules during the transition were not found, so the page says they are unclear.")

tool('capcut', title="CapCut",
 excerpt="CapCut is a free video and photo editor with AI captions, AI video generation, background removal and text to speech, on desktop, web and mobile.",
 content_html="""<p>CapCut is a video and photo editor for social media creators and businesses, available on Windows, macOS, the web, iPhone and Android. It combines a full editing timeline with a large set of AI tools, and it is free to start with no credit card. Paid plans, mainly CapCut Pro, unlock more features.</p>
<h3>AI tools</h3>
<ul><li>Auto captions that generate, translate and style subtitles.</li>
<li>An AI video generator that turns a script or image into a video you can then edit, plus Script to Video and Auto Reframe on desktop.</li>
<li>Background removal for images and video in one click.</li>
<li>Text to speech in 40+ languages, custom voices and voice enhancement.</li>
<li>Lip sync and AI dialogue scenes.</li>
<li>Auto Cut, which trims clips to music beats, speech pauses or a text prompt, and EditPilot, an AI editing assistant.</li></ul>
<p>CapCut also gives access to video and image models from other companies, including Seedance, Sora 2, Veo 3.1, Kling, Nano Banana Pro and GPT Image 2, for generating footage and images inside the editor.</p>
<h3>Plans and pricing</h3><p>CapCut does not publish one global price list. Its help centre says the price of CapCut Pro depends on your region, device and current promotions, and that Pro is usually offered with monthly and yearly billing. Check the price shown in the app or on CapCut's site for your country. CapCut Pro unlocks its benefits across mobile, desktop and web, while a cheaper Standard plan, offered only in some regions, works in the mobile app only. CapCut Teams is available for businesses.</p>
<h3>Watermarks</h3><p>CapCut's help centre says a watermark usually comes from a default ending clip or a template element rather than from the export itself, and these can generally be removed before exporting. If a watermark still appears, check the template and the clip at the end of your timeline first.</p>
<h3>How it compares</h3><p><a href="/ai-tools/descript/">Descript</a> is better for editing talking-head videos and podcasts by transcript. <a href="/ai-tools/runway-ml/">Runway</a> and <a href="/ai-tools/pika/">Pika</a> focus on AI-generated footage rather than editing. CapCut is the most complete all-round free editor for short-form social video, and because projects sync across phone, desktop and web, you can start an edit on one device and finish it on another with Pro.</p>""",
 price_type="freemium", official_url="https://www.capcut.com/", company="CapCut",
 platforms="Windows, macOS, Web, iOS, Android",
 verdict="CapCut is one of the best free editors for short social videos, with strong AI captions, background removal and access to leading video models. Pricing for Pro varies by country and promotion, so check the price in the app before subscribing. Long-form and podcast editors may prefer Descript.",
 best_for="TikTok, Reels and Shorts creators\nSmall businesses making social video ads\nBeginners who want a free editor with AI help\nCreators who edit on both phone and computer",
 not_for="Professional editors who need advanced colour and audio tools\nPodcasters who prefer editing by transcript\nBuyers who need a fixed, published global price",
 hands_on="",
 key_features="Auto captions: generate, translate and style subtitles\nAI video generator: video from a script or image\nBackground remover for images and video\nText to speech in 40+ languages and custom voices\nAuto Cut and EditPilot AI editing assistants\nThird-party models such as Seedance, Sora 2, Veo 3.1 and Kling",
 use_cases_text="Editing TikTok, Reels and YouTube Shorts\nAdding captions and translations to videos\nCreating social video ads\nTurning scripts into videos\nRemoving backgrounds from product videos",
 pros="Free to start with no credit card\nApps for desktop, web and mobile\nWide range of AI tools in a full editor\nAccess to leading third-party video models",
 cons="No published global price for Pro\nStandard plan works on mobile only and only in some regions\nSome features need Pro\nPrices can change with regional promotions",
 pricing_plans="Free | Free | Editor and many AI tools; no credit card required\nStandard | Varies by region | Available only in some regions; benefits in the mobile app only\nPro | Varies by region | Monthly and yearly options; benefits across mobile, desktop and web\nTeams | Varies by region | Shared workspace for businesses",
 pricing_detail="CapCut does not publish a fixed global price: it says Pro pricing depends on region, device and promotions. Check the price shown in the app for your country. Subscriptions renew automatically.",
 pricing_source="https://www.capcut.com/help/how-much-does-capcut-pro-cost",
 tool_faq="""Is CapCut free? | Yes. You can use CapCut's editor and many AI tools for free without a credit card. CapCut Pro unlocks more features.
How much does CapCut Pro cost? | CapCut does not publish one global price. It says the price depends on your region, device and current promotions, so check the price shown in the app or on its site.
Does CapCut add a watermark? | CapCut says a watermark usually comes from a default ending clip or template element rather than from the export itself, and these can generally be removed before exporting.
Does CapCut Pro work on desktop and mobile? | Yes. CapCut Pro benefits apply across the mobile app, desktop apps and web editor. The Standard plan works in the mobile app only.
What AI features does CapCut have? | Auto captions, an AI video generator, background removal, text to speech in 40+ languages, lip sync, Auto Cut and access to models such as Veo 3.1 and Sora 2.""",
 seo_title="CapCut Review 2026: AI Features, Plans & Pricing",
 seo_description="CapCut is a free video editor with AI captions, video generation and background removal. See its AI tools, Pro and Standard plans, pricing, pros and cons.",
 sources=["https://www.capcut.com/","https://www.capcut.com/tools/","https://www.capcut.com/help/how-much-does-capcut-pro-cost","https://www.capcut.com/help/capcut-subscription-multi-platform","https://www.capcut.com/help/remove-watermark-when-exporting-video"],
 notes_for_owner="CapCut publishes no fixed USD price, so the page explains that pricing varies by region. ByteDance ownership was not stated on the pages read, so company is given as CapCut.")

items=[]
for slug,d in T.items():
    e={"slug":slug, **{k:v for k,v in d.items() if k not in('sources','notes_for_owner')},"pricing_checked":"2026-12-28"}
    print(slug,len(re.sub('<[^>]+>',' ',e['content_html']).split()),len(e['seo_title']),len(e['seo_description']),len(e['excerpt']))
    full=dict(e); full['sources']=[{"url":u} for u in d['sources']]; full['notes_for_owner']=d['notes_for_owner']
    json.dump(full,open(f'tools/{slug}.json','w',encoding='utf-8'),ensure_ascii=False,indent=1)
    items.append(e)
json.dump({"items":items},open('../genai-flex/updates/2026-12-28-07-tools-batch4.json','w',encoding='utf-8'),ensure_ascii=False,indent=1)
