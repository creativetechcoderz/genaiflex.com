"""Batch 5: eight new major tools (facts checked on official pages, 29 Dec 2026)."""
import json, re, os
os.chdir(os.path.dirname(os.path.abspath(__file__)))
T = {}
def tool(slug, **k): T[slug] = k

tool('bolt', title="Bolt", tool_category="coding-development", use_cases=["coding-development", "productivity"],
 excerpt="Bolt builds web and mobile apps from a chat prompt, with hosting and a database built in. Free to start, Pro from $25 a month.",
 content_html="""<p>Bolt, made by StackBlitz, is an AI app builder that runs in your browser. You describe what you want, such as a website, dashboard, online shop or internal tool, and Bolt writes the code, shows a live preview and publishes the result. It is built for founders, designers and product teams as much as for developers, and nothing needs to be installed.</p>
<h3>How it builds</h3><p>Bolt chooses the AI model for each task itself. You pick between two agents: Standard, available to everyone, and Max, which is reserved for Pro users and meant for harder builds. Bolt's release notes list Anthropic's Claude Sonnet 4.6 as the default model and Claude Opus 4.7 as its most capable option. Plan Mode lets you agree on an approach before any code is written, and you can queue up to 20 prompts.</p>
<h3>Backend and publishing</h3><p>Bolt Cloud supplies the parts an app needs behind the scenes: hosting on a bolt.host address, custom domains, and Bolt Database, a Postgres database with sign-in, file storage and server functions. You can use Supabase as the database instead or publish to Netlify. For phones, Bolt works with Expo to build native iPhone and Android apps that can go to the app stores.</p>
<h3>Recent additions in 2026</h3>
<ul><li>Real-time multiplayer editing with Viewer, Editor and Co-owner roles (April).</li>
<li>Bolt Slides for building presentations, with PDF export (July and September).</li>
<li>A security audit for paid plans, and Safari support (July to August).</li>
<li>Visual edits in the preview, and comments that are sent to Bolt as changes (September to October).</li>
<li>Phone browser support for previews, publishing and version history (October).</li></ul>
<h3>Plans and ownership</h3><p>Bolt measures work in tokens. The free plan gives 1 million tokens a month with a 300,000 daily cap, while Pro starts at $25 a month for 10 million tokens with no daily cap. Unused paid tokens stay valid for two months. Bolt says the code you create is yours to use for any legal purpose, including commercial work. Model training on your content is on by default outside the EU, UK and Switzerland, and you can switch it off in settings.</p>
<h3>How it compares</h3><p><a href="/ai-tools/lovable/">Lovable</a> and <a href="/ai-tools/v0/">v0</a> are its closest rivals for building apps from a prompt, and <a href="/ai-tools/replit/">Replit</a> adds its own agent and cloud. Developers who prefer AI help inside their own editor usually choose <a href="/ai-tools/github-copilot/">GitHub Copilot</a> or <a href="/ai-tools/windsurf/">Devin Desktop</a>.</p>""",
 price_type="freemium", official_url="https://bolt.new/", company="StackBlitz",
 platforms="Web (desktop and phone browsers)",
 verdict="Bolt is one of the quickest ways to turn an idea into a published web or mobile app, with hosting and a database included from the free plan. Token use grows with project size, so larger apps need Pro. Teams that want to keep their own editor and infrastructure may prefer an AI coding assistant instead.",
 best_for="Founders building a first product or prototype\nDesigners turning Figma frames into working apps\nSmall businesses making websites, shops and internal tools\nTeams that want shared projects with real-time editing",
 not_for="Developers who want AI inside their own editor\nLarge apps on the free plan, which caps tokens daily\nAnyone who needs refunds, as subscriptions are non-refundable",
 hands_on="",
 key_features="Prompt to app: web apps, sites, stores and dashboards from a description\nStandard and Max agents: Bolt picks the model for each task\nBolt Cloud: hosting, custom domains and a built-in Postgres database\nMobile apps: native iPhone and Android apps through Expo\nIntegrations: GitHub, Figma, Supabase, Netlify, Stripe and MCP servers\nBolt Slides: build presentations by prompt\nMultiplayer editing and team templates",
 use_cases_text="Building a minimum viable product to test with users\nCreating marketing websites and online stores\nMaking dashboards and internal tools\nTurning Figma designs into working apps\nBuilding slide decks with Bolt Slides",
 pros="Free plan includes hosting and databases\nNothing to install; works in the browser\nYou own the code, including for commercial use\nUnused paid tokens roll over for two months",
 cons="Free plan has a 300,000 daily token cap\nThe Max agent needs a Pro plan\nBigger projects use more tokens per message\nSubscriptions are non-refundable",
 pricing_plans="Free | Free | 1M tokens a month (300K a day), public and private projects, up to 3 collaborators, hosting and databases\nPro | From $25/month; $216/year for 10M tokens | 10M+ tokens a month with rollover, no daily limit, custom domains, Max agent, branding removed\nTeams | $30/user/month | Everything in Pro with 10M tokens per seat, admin controls, SSO, design systems and private NPM registries\nEnterprise | Contact sales | Usage-based tokens, audit logs, dedicated infrastructure and account manager",
 pricing_detail="Yearly billing saves up to 28%. Larger Pro token tiers cost more; check the in-app billing page for exact tier prices. Unused paid tokens last two months; free tokens do not roll over.",
 pricing_source="https://bolt.new/pricing",
 tool_faq="""Is Bolt free? | Yes. The free plan gives 1 million tokens a month, up to 300,000 a day, with hosting and databases included. Custom domains and the Max agent need a paid plan.
How much does Bolt Pro cost? | Pro starts at $25 a month for 10 million tokens, or $216 a year. Higher token tiers cost more.
Who owns the code Bolt creates? | You do. Bolt says code made with Bolt is your own and can be used for any legal purpose, including commercial use.
Can Bolt build mobile apps? | Yes. Bolt works with Expo to build native iPhone and Android apps from a prompt, which can then be published to the app stores.
Which AI models does Bolt use? | Bolt routes tasks to models automatically. Its release notes name Claude Sonnet 4.6 as the default and Claude Opus 4.7 as the most capable option.""",
 seo_title="Bolt Review 2026: AI App Builder, Tokens & Pricing",
 seo_description="Bolt builds web and mobile apps from a prompt, with hosting and a database included. See the free plan, Pro and Teams prices, tokens, pros and cons.",
 sources=["https://bolt.new/pricing", "https://bolt.new/", "https://support.bolt.new/account/tokens.md", "https://support.bolt.new/account/billing.md", "https://support.bolt.new/account/corporate-commercial.md", "https://support.bolt.new/release-notes.md"],
 notes_for_owner="Pro token tiers above 10M are described inconsistently in Bolt's help examples, so only the 10M tier price is given. Teams yearly price was not shown.")

tool('v0', title="v0", tool_category="coding-development", use_cases=["coding-development", "image-design"],
 excerpt="v0 by Vercel builds full-stack Next.js apps from prompts and publishes them to Vercel. Free with 7 messages a day; Plus is $30 a user a month.",
 content_html="""<p>v0 is Vercel's AI agent for building websites, apps and AI agents from a chat. You describe what you need and v0 writes real code, shows a live preview and can publish the app to Vercel or open a pull request on GitHub. It started as a tool for generating user interfaces and now builds full-stack apps with databases, API routes and sign-in.</p>
<h3>What it produces</h3><p>v0 writes apps with Next.js, React, TypeScript, Tailwind CSS and shadcn/ui, so the output fits a common, modern stack that developers can keep working on. Previews run in a Vercel Sandbox virtual machine, which means back-end code and environment variables work before you publish. The agent can search the web, open its own app in a browser to check its work, fix errors and run terminal commands with your permission.</p>
<h3>Design and collaboration</h3>
<ul><li>Design Mode lets you change the preview visually, and Annotations let you point at the part to change.</li>
<li>Figma designs can be inspected directly, and design systems keep output on brand.</li>
<li>GitHub sync works on branches and pull requests and never pushes straight to your main branch.</li>
<li>Integrations include Neon, Supabase, Upstash, Stripe, Shopify and Snowflake, plus MCP servers such as Linear, Notion, Sentry and Slack.</li></ul>
<h3>Models and credits</h3><p>v0 runs its own model tiers: v0 Mini for speed, v0 Pro for balance, v0 Max for the hardest work and v0 Max Fast for quicker output. Paid plans include monthly credits, and each message costs credits depending on the model. Monthly credits roll over for 65 days. Since September 2026 you can also connect a ChatGPT Plus or Pro plan.</p>
<h3>Plans, privacy and rights</h3><p>The free plan allows 7 messages a day, and new users get a one-time $5 credit. Plus costs $30 per user a month and Business $100 per user a month. Vercel says it does not own the code v0 generates. Prompts from Free and Plus users may be used to improve models; Business has training turned off by default and Enterprise data is never used.</p>
<h3>How it compares</h3><p><a href="/ai-tools/bolt/">Bolt</a> and <a href="/ai-tools/lovable/">Lovable</a> also build apps from prompts with hosting included, while <a href="/ai-tools/replit/">Replit</a> runs everything on its own cloud. v0 suits teams already on Vercel and Next.js, and anyone who wants a polished interface fast.</p>""",
 price_type="freemium", official_url="https://v0.app/", company="Vercel",
 platforms="Web, iOS",
 verdict="v0 is a strong choice for building polished web apps on a modern stack, especially for teams already using Vercel. The free plan is fine for trying it, but 7 messages a day runs out quickly. Plus is priced per user, so solo builders should compare it with Bolt and Lovable first.",
 best_for="Developers and teams already on Vercel and Next.js\nDesigners turning ideas or Figma files into working interfaces\nProduct teams prototyping full-stack apps\nStartups that want GitHub pull requests rather than locked-in code",
 not_for="Free users who need more than 7 messages a day\nTeams that need a stack other than Next.js and React\nAnyone who wants training excluded on Free or Plus",
 hands_on="",
 key_features="Prompt to full-stack app: UI, API routes, database and sign-in\nLive previews in a Vercel Sandbox VM\nOne-click publish to Vercel with custom domains\nGitHub branches and pull requests\nDesign Mode and Annotations for visual changes\nv0 Mini, Pro, Max and Max Fast models\niOS app for prompting and previews on the go",
 use_cases_text="Building landing pages and marketing sites\nPrototyping SaaS products and dashboards\nCreating AI chat apps and agents\nTurning Figma designs into React code\nAdding features to an existing GitHub repository",
 pros="Clean, standard code you can keep and extend\nDeploys straight to Vercel\nWorks with existing GitHub repositories\nMonthly credits roll over for 65 days",
 cons="Free plan limited to 7 messages a day\nPaid plans are priced per user\nPrompts may be used for training on Free and Plus\nTied mainly to the Next.js and React stack",
 pricing_plans="Free | Free | 7 messages a day, Design Mode, GitHub sync, deploy to Vercel; one-time $5 credit for new users\nPlus | $30/user/month | $30 monthly credits per user, $2 daily login credits, extra credits, team sharing and shared credit pool\nBusiness | $100/user/month | Plus features with training opt-out by default\nEnterprise | Contact sales | SAML SSO, role-based access, priority access, SLAs, spend caps, data never used for training",
 pricing_detail="Prices exclude tax. Credit cost per message depends on the model. Monthly credits expire after 65 days and bought credits after one year. The older Premium plan is no longer offered to new users.",
 pricing_source="https://v0.app/pricing",
 tool_faq="""Is v0 free? | Yes. The free plan allows 7 messages a day and includes Design Mode, GitHub sync and publishing to Vercel. New users also get a one-time $5 credit.
How much does v0 cost? | Plus costs $30 per user a month and Business $100 per user a month. Enterprise is priced on request.
Who owns code generated by v0? | Vercel says it does not own the code v0 generates from your prompts. You are responsible for checking it is suitable for commercial use.
Does v0 use my prompts for training? | On Free and Plus, prompts may be used to improve models. Business has training off by default, and Enterprise data is never used.
What does v0 build with? | Next.js, React, TypeScript, Tailwind CSS and shadcn/ui, with the AI SDK for AI features.""",
 seo_title="v0 by Vercel Review 2026: AI App Builder & Pricing",
 seo_description="v0 by Vercel builds full-stack Next.js apps from prompts and deploys them to Vercel. See free limits, Plus and Business prices, models, pros and cons.",
 sources=["https://v0.app/pricing", "https://v0.app/", "https://v0.app/docs/faqs", "https://v0.app/docs/pricing", "https://v0.app/ios", "https://v0.app/changelog", "https://v0.app/docs/teams"],
 notes_for_owner="Yearly prices were not shown on v0's pages. The pricing page also showed '$90' next to Plus, likely a struck-through price; the docs say $30.")

tool('windsurf', title="Devin Desktop (formerly Windsurf)", tool_category="coding-development", use_cases=["coding-development"],
 excerpt="Devin Desktop, formerly Windsurf, is Cognition's AI code editor and agent command center. Free plan available; Pro costs $20 a month.",
 content_html="""<p>Devin Desktop is the new name for Windsurf, the AI code editor. It is made by Cognition, the company behind the Devin coding agent, and windsurf.com now redirects to Devin's site. The product combines a full code editor based on VS Code with a command center for running AI coding agents, both on your own computer and in the cloud.</p>
<h3>Agents in one place</h3><p>Devin Local is the agent that works inside the editor on your machine, and Devin Cloud runs agents on remote machines so they can work in parallel while you do something else. The Agent Command Center shows all of these sessions in tabs. Devin Review handles code review, and Devin Bots can respond to requests from team tools on higher plans. Tab completions and inline edits remain unlimited, even on the free plan.</p>
<h3>Models</h3><p>Pro gives access to frontier models from OpenAI, Anthropic, Google and SpaceXAI, alongside Cognition's own SWE models, one of which is free to use on Pro. Fusion pairs a lead model with a faster helper model to split up the work. You can also sign in with ChatGPT so that GPT usage is billed to a ChatGPT Plus or Pro plan.</p>
<h3>Recent additions</h3>
<ul><li>A built-in browser tab, which admins can limit to approved sites (November and December 2026).</li>
<li>Devin Bots on Max, Teams and Enterprise (November 2026).</li>
<li>Computer use for Devin Local sessions on macOS, Windows and Linux (21 December 2026).</li>
<li>Remote SSH agent hosts, including Windows machines.</li></ul>
<h3>Plans</h3><p>The free plan has a light agent quota and limited models. Pro costs $20 a month with full model access and cloud agents, and Max costs $200 a month for much higher quotas. Teams is a flat $80 a month for shared credits across up to 100 members, with single sign-on and usage controls. Extra usage on Pro is charged at API prices.</p>
<h3>How it compares</h3><p><a href="/ai-tools/cursor/">Grok Build (formerly Cursor)</a> is its closest rival as an AI-first editor. <a href="/ai-tools/github-copilot/">GitHub Copilot</a> works inside editors you already use, and <a href="/ai-tools/openai-codex/">OpenAI Codex</a> suits people who already pay for ChatGPT. Devin Desktop stands out for managing local and cloud agents from one window.</p>""",
 price_type="freemium", official_url="https://devin.ai/desktop", company="Cognition",
 platforms="macOS, Windows, Linux",
 verdict="Devin Desktop keeps what made Windsurf popular, a capable AI editor with unlimited completions, and adds Cognition's local and cloud agents on top. The $20 Pro plan is competitive, but quotas are not published as numbers, so heavy users should watch usage. Former Windsurf users will find a familiar editor under a new name.",
 best_for="Developers who want an AI-first code editor\nTeams running several coding agents in parallel\nFormer Windsurf users continuing with the same editor\nCompanies that want flat team pricing with shared credits",
 not_for="Developers who want to stay in JetBrains or another editor\nAnyone who needs exact, published usage quotas\nUsers who want a free plan with full model access",
 hands_on="",
 key_features="Devin Local: an agent working in the editor on your machine\nDevin Cloud: agents running in parallel on remote machines\nAgent Command Center: every session in one window\nUnlimited Tab completions and inline edits on all plans\nFusion: a lead model paired with a faster helper model\nComputer use, built-in browser and remote SSH hosts\nIntegrations with Slack, Linear, Jira, Notion, Sentry and Figma",
 use_cases_text="Writing and refactoring code with an AI agent\nRunning background agents on separate tasks\nReviewing pull requests with Devin Review\nWorking on remote machines over SSH\nAutomating requests from team tools with Devin Bots",
 pros="Free plan with unlimited completions\nLocal and cloud agents in one app\nApps for macOS, Windows and Linux\nFlat $80 Teams price for up to 100 members",
 cons="Quotas are described but not given as numbers\nThe Windsurf name change may confuse existing users\nExtra Pro usage is charged at API prices\nMax costs $200 a month",
 pricing_plans="Free | Free | Light agent quota, limited models, unlimited Tab completions and inline edits\nPro | $20/month | Full model access, cloud agents, free SWE model, higher quotas; extra usage at API prices\nMax | $200/month | Much higher quotas, more concurrent sessions, Devin Bots\nTeams | $80/month (flat) | Shared credits for up to 100 members, SSO, usage tiers, centralized billing, Devin Bots\nEnterprise | Contact sales | Unlimited seats, SCIM, role-based access, dedicated deployment and support",
 pricing_detail="Prices are in USD. Pro allowances refresh daily and weekly, Max weekly. Cognition does not publish numeric quotas or yearly prices on its pricing page.",
 pricing_source="https://devin.ai/pricing",
 tool_faq="""What happened to Windsurf? | Windsurf has been renamed Devin Desktop. It is made by Cognition, and windsurf.com now redirects to Devin's website.
Is Devin Desktop free? | Yes. The free plan includes a light agent quota, limited models and unlimited Tab completions and inline edits.
How much does Devin Desktop cost? | Pro costs $20 a month and Max $200 a month. Teams is a flat $80 a month for shared credits across up to 100 members.
Which models does Devin Desktop use? | Pro includes frontier models from OpenAI, Anthropic, Google and SpaceXAI, plus Cognition's own SWE models. You can also link a ChatGPT plan for GPT usage.
Does it run on Windows and Linux? | Yes. Devin Desktop runs on macOS, Windows and Linux, and supports remote SSH and WSL hosts.""",
 seo_title="Devin Desktop (Windsurf) Review 2026: Plans & Pricing",
 seo_description="Windsurf is now Devin Desktop, Cognition's AI code editor with local and cloud agents. See Free, Pro, Max and Teams prices, models, pros and cons.",
 sources=["https://devin.ai/pricing", "https://devin.ai/desktop", "https://docs.devin.ai/desktop/changelog", "https://windsurf.com/"],
 notes_for_owner="Slug kept as 'windsurf' because people still search for that name. Cognition's pages do not say when or how it took over Windsurf, so the page only says Cognition makes it.")

tool('openai-codex', title="OpenAI Codex", tool_category="coding-development", use_cases=["coding-development", "productivity"],
 excerpt="OpenAI Codex is a coding agent included with ChatGPT plans, working in the desktop app, CLI, IDE, web and iOS. Plus costs $20 a month.",
 content_html="""<p>Codex is OpenAI's coding agent. It reads your code, writes and edits files, runs commands and tests, and can work on several tasks in parallel. Codex is part of ChatGPT rather than a separate subscription: every ChatGPT plan includes it in some form, from Free and Go upwards, with more usage and features on paid plans.</p>
<h3>Where you can use it</h3>
<ul><li>The ChatGPT desktop app, where Codex has its own mode, on macOS and Windows, with a Linux version in preview.</li>
<li>The Codex CLI in your terminal, signed in with your ChatGPT account.</li>
<li>An extension for VS Code and most editors built on it, plus integrations for JetBrains IDEs and Xcode.</li>
<li>Codex Cloud, which runs tasks on OpenAI-managed machines, available on Plus, Pro, Business, Enterprise and Education plans.</li>
<li>ChatGPT on the web and the iOS app, for starting and following tasks away from your desk.</li></ul>
<h3>Models</h3><p>Codex runs on OpenAI's GPT-6 family. GPT-6.3 Astra, released on 11 December 2026, is the newest, and lighter models such as GPT-6 Luna serve free users. Older GPT-5.6 models are being switched over to newer ones from 23 December 2026. With an API key instead of a ChatGPT sign-in, Codex is billed at standard API rates.</p>
<h3>What changed in 2026</h3><p>Codex gained native Windows support in March, a Chrome extension in May, Codex chats on iOS in June and a merged Codex mode inside the ChatGPT desktop app in July. Reusable cloud environments and GitLab projects followed in the autumn. On 23 December 2026 OpenAI added sound generation, so Codex can now create sound effects, ambience, instrumental music and speech for projects on paid plans.</p>
<h3>Usage and plans</h3><p>Plus costs $20 a month and Pro starts at $100 a month. On Plus and Business Standard, Codex usage is shared with ChatGPT and has both a five-hour limit and a weekly limit; Pro plans have only a weekly limit. OpenAI gives usage as estimated ranges per model rather than fixed numbers, and you can check what is left in settings or with /status in the CLI.</p>
<h3>How it compares</h3><p><a href="/ai-tools/claude/">Claude</a> offers Claude Code as a similar agent, and <a href="/ai-tools/github-copilot/">GitHub Copilot</a> fits teams living in GitHub. <a href="/ai-tools/windsurf/">Devin Desktop</a> and <a href="/ai-tools/cursor/">Grok Build</a> are editor-first alternatives. Codex is the natural pick if you already pay for <a href="/ai-tools/chatgpt/">ChatGPT</a>.</p>""",
 price_type="freemium", official_url="https://openai.com/codex/", company="OpenAI",
 platforms="macOS, Windows, Linux (preview), Web, iOS, VS Code, JetBrains, Xcode, CLI",
 verdict="Codex is one of the most complete coding agents available, and it comes with ChatGPT plans many people already have. Plus is enough to try it seriously, while heavy daily use points to Pro. Limits are given as ranges, so expect some variation in how far your plan goes.",
 best_for="Developers who already pay for ChatGPT\nTeams wanting agents in the terminal, editor and cloud\nEngineers who delegate tasks to run in parallel\nWindows, macOS and Linux users alike",
 not_for="Users who need fixed, published usage numbers\nFree users who need Codex Cloud\nTeams that want a coding tool separate from ChatGPT",
 hands_on="",
 key_features="Coding agent that edits files, runs commands and tests\nCodex CLI, IDE extension and ChatGPT desktop app\nCodex Cloud: tasks on OpenAI-managed machines\nGPT-6 models, including GPT-6.3 Astra\nPull request review and shipping in the app\nSound generation for projects on paid plans\nStart and follow tasks from the web and iOS",
 use_cases_text="Building and refactoring features across a codebase\nFixing bugs and writing tests\nReviewing pull requests\nRunning several coding tasks in parallel in the cloud\nAdding sound to games and animations",
 pros="Included with ChatGPT plans, even Free\nWorks in the terminal, editor, desktop, web and iOS\nNative apps for Windows, macOS and Linux\nCloud tasks run while you work on other things",
 cons="Usage limits are shared with ChatGPT\nLimits are given as estimated ranges\nCodex Cloud is not on Free or Go\nHeavy use points to Pro at $100 a month or more",
 pricing_plans="Free | Free | Codex with GPT-6 Luna in the desktop app, subject to rollout; no Codex Cloud\nGo | $8/month (US price; varies by region) | Same Codex model access as Free; no Codex Cloud\nPlus | $20/month | Codex in the app, CLI, IDE, web and iOS, Codex Cloud, five-hour and weekly limits\nPro | From $100/month ($100, $200 or $500 tiers) | Much more usage, weekly limit only, Ultrafast on eligible tiers\nBusiness | $25/user/month, or $20/user/month billed annually | Codex for teams with admin controls\nEnterprise and Edu | Contact sales | Flexible credit-based usage",
 pricing_detail="Codex has no separate subscription: it uses your ChatGPT plan's shared allowance. Using Codex with an API key is billed at OpenAI API rates instead.",
 pricing_source="https://help.openai.com/en/articles/11369540-using-codex-with-your-chatgpt-plan",
 tool_faq="""Is OpenAI Codex free? | Yes, in a limited form. Codex is included on ChatGPT Free and Go with GPT-6 Luna in the desktop app. Codex Cloud needs Plus or higher.
How much does Codex cost? | Codex comes with ChatGPT plans: Plus costs $20 a month and Pro starts at $100 a month. Business costs $25 per user a month, or $20 billed annually.
Where can I use Codex? | In the ChatGPT desktop app on macOS, Windows and Linux (preview), the Codex CLI, VS Code and similar editors, JetBrains IDEs, Xcode, the web and iOS.
Which model does Codex use? | Codex runs on OpenAI's GPT-6 models. GPT-6.3 Astra, released on 11 December 2026, is the newest.
What are the Codex usage limits? | On Plus and Business Standard, usage has a five-hour limit and a weekly limit shared with ChatGPT. Pro plans have only a weekly limit.""",
 seo_title="OpenAI Codex Review 2026: Plans, Limits & Pricing",
 seo_description="OpenAI Codex is a coding agent included with ChatGPT plans. See where it works, GPT-6 models, usage limits, Plus and Pro prices, pros and cons.",
 sources=["https://openai.com/codex/", "https://help.openai.com/en/articles/11369540-using-codex-with-your-chatgpt-plan", "https://learn.chatgpt.com/docs/pricing", "https://learn.chatgpt.com/codex/models", "https://learn.chatgpt.com/codex/whats-new", "https://learn.chatgpt.com/codex/ide", "https://help.openai.com/en/articles/20001764-generating-sound-in-chatgpt-and-codex"],
 notes_for_owner="Plan prices match the ChatGPT page checked on 28 Dec 2026. Per-model usage ranges are not listed because they were read only from summaries of OpenAI's docs.")

tool('copy-ai', title="Copy.ai", tool_category="marketing-seo", use_cases=["marketing", "content-creation", "productivity"],
 excerpt="Copy.ai is an AI platform for sales and marketing teams, with workflows, agents and chat. Chat starts at $29 a month for five seats.",
 content_html="""<p>Copy.ai started as an AI copywriting tool and now presents itself as an AI-native go-to-market (GTM) platform. Instead of only writing ad copy and blog posts, it helps sales, marketing and operations teams automate the repetitive work around winning customers, from researching prospects to producing content at scale. It says more than 17 million people have used it.</p>
<h3>The main parts</h3>
<ul><li>Chat for one-off tasks, with unlimited words on every plan.</li>
<li>Workflows that turn a team's process into repeatable, multi-step AI automations.</li>
<li>Actions, the building blocks of workflows, which need no AI expertise.</li>
<li>Copy Agents, AI agents that make small decisions toward a goal within set limits, such as finding prospects or researching a topic.</li>
<li>Tables, a data layer that brings different sources together to feed automations.</li>
<li>Infobase and Brand Voice, which store company facts and tone so output stays on brand.</li></ul>
<h3>Models and integrations</h3><p>Copy.ai does not tie you to one AI provider: it offers models from OpenAI, Anthropic and Google, and uses Perplexity for some research tasks. It connects to sales and work tools such as Salesforce, HubSpot, Gong, Outreach, Salesloft, Zapier, Google Docs and Microsoft OneDrive, and Enterprise customers get API access with bulk workflow runs.</p>
<h3>Who it is for</h3><p>The pricing makes the focus clear. The Chat plan, at $29 a month or $24 billed yearly, covers five seats and suits small teams that mainly want an AI writing assistant with access to several models. The workflow plans start at $1,000 a month billed yearly and are aimed at larger sales and marketing organisations that want to automate whole processes. Workflow credits depend on the number of steps and the amount of content in each run.</p>
<h3>How it compares</h3><p><a href="/ai-tools/jasper-ai/">Jasper</a> is its closest rival for brand-aware marketing content. Teams that only need a general writing assistant may get more for less from <a href="/ai-tools/chatgpt/">ChatGPT</a> or <a href="/ai-tools/claude/">Claude</a>, and <a href="/ai-tools/zapier/">Zapier</a> is an alternative for automating tasks across apps. Copy.ai stands out when the goal is to automate sales and marketing workflows end to end.</p>""",
 price_type="paid", official_url="https://www.copy.ai/", company="CopyAI, Inc.",
 platforms="Web",
 verdict="Copy.ai has moved from a simple copywriting tool to a platform for automating sales and marketing work. The Chat plan is good value for a small team that wants several AI models in one place. The workflow plans are a big step up in price and make sense only for larger teams with processes to automate.",
 best_for="Small marketing teams sharing an AI writing assistant\nSales teams automating prospect research\nMarketing teams producing content at scale\nCompanies wanting AI connected to Salesforce or HubSpot",
 not_for="Solo writers who need only one seat\nSmall teams that want workflow automation on a small budget\nAnyone who needs a mobile or desktop app",
 hands_on="",
 key_features="Chat: unlimited words with OpenAI, Anthropic and Google models\nWorkflows: multi-step AI automations of team processes\nCopy Agents: goal-driven agents working within limits\nInfobase and Brand Voice: company facts and tone\nTables: data from several sources in one place\nIntegrations with Salesforce, HubSpot, Gong, Outreach and Zapier",
 use_cases_text="Writing marketing copy, emails and social posts\nResearching prospects and accounts\nCreating content at scale from templates\nAutomating sales outreach preparation\nKeeping content consistent with brand guidelines",
 pros="Chat plan includes five seats\nUnlimited words in chat on every plan\nChoice of models from several AI companies\nStrong integrations with sales tools",
 cons="Workflow plans start at $1,000 a month\nGrowth and higher plans are billed yearly\nNo mobile or desktop apps\nWorkflow credit use varies by task",
 pricing_plans="Chat | $29/month; $24/month billed yearly | 5 seats, unlimited words in chat, unlimited projects, models from OpenAI, Anthropic and Google\nGrowth | $1,000/month billed yearly ($12,000/year) | 75 seats, unlimited chat words, 20,000 workflow credits a month\nExpansion | $2,000/month billed yearly ($24,000/year) | 150 seats, 45,000 workflow credits a month\nScale | $3,000/month billed yearly ($36,000/year) | 200 seats, 75,000 workflow credits a month\nEnterprise | Contact sales | Guided setup, API access and bulk runs, unlimited custom workflows, dedicated support",
 pricing_detail="Yearly billing saves 20% on Chat. Credits measure computing power, and the number a workflow uses depends on its steps and content. Self-serve plans can be changed at any time with prorated billing.",
 pricing_source="https://www.copy.ai/prices",
 tool_faq="""How much does Copy.ai cost? | The Chat plan costs $29 a month, or $24 a month billed yearly, for five seats. Workflow plans start at $1,000 a month billed yearly.
What is Copy.ai used for? | Copy.ai is used by sales and marketing teams to write content, research prospects and automate repeated go-to-market tasks with workflows and agents.
Which AI models does Copy.ai use? | Copy.ai offers models from OpenAI, Anthropic and Google, and uses Perplexity for some research tasks.
What are workflow credits? | Credits measure the computing power used when workflows run. The number used depends on how many steps a workflow has and how much content it handles.
Does Copy.ai integrate with Salesforce? | Yes. Copy.ai connects to Salesforce and HubSpot, as well as Gong, Outreach, Salesloft, Zapier, Google Docs and OneDrive.""",
 seo_title="Copy.ai Review 2026: GTM AI Platform, Plans & Pricing",
 seo_description="Copy.ai is an AI platform for sales and marketing teams, with chat, workflows and agents. See Chat and workflow plan prices, features, pros and cons.",
 sources=["https://www.copy.ai/prices", "https://www.copy.ai/", "https://www.copy.ai/platform/copy-agents", "https://www.copy.ai/changelog", "https://www.copy.ai/blog/the-worlds-first-gtm-ai-platform"],
 notes_for_owner="Copy.ai's support pages sit on fullcast.com, but no official page states a merger or acquisition, so none is mentioned. A blog banner mentions 2,000 free words a month, but the pricing page shows no free plan, so price_type is paid.")

tool('krea', title="Krea", tool_category="image-generation", use_cases=["image-design", "video-production", "content-creation"],
 excerpt="Krea is an AI suite for images and video, with real-time generation, editing, upscaling and many models. Free to try; Basic from $9 a month.",
 content_html="""<p>Krea is an AI creative suite for generating, editing and enhancing images and video. It brings Krea's own models and many leading models from other companies into one web app, so designers and creators can switch between them without separate subscriptions. Krea says it has 30 million users.</p>
<h3>Main tools</h3>
<ul><li>Realtime: draw shapes or stream your camera and watch the image update live.</li>
<li>Image and video generation with a wide choice of models.</li>
<li>Krea Edit: change part of an image, recolour it or relight it.</li>
<li>Enhancer: upscale images, up to 22K on paid plans, and add detail.</li>
<li>LoRA training: teach a model your style, product or character from your own images.</li>
<li>Nodes: build visual workflows, now with an agent that can create them from a prompt, plus 3D and lip-sync models.</li></ul>
<h3>Models</h3><p>Krea's own models include Krea 2, a family of image models released in May 2026, and Krea 3, an image editing model announced on 15 October 2026 that edits at native 2K and takes up to six reference images. Alongside them, Krea offers third-party models such as Nano Banana, GPT Image 2, Seedream, Ideogram, Seedance, Kling and MiniMax, which makes it a practical place to compare models side by side.</p>
<h3>Recent additions in 2026</h3><p>Krea added voice mode and a redesign in March, Generative Sliders in June, plugins for Photoshop, Illustrator, After Effects, Premiere Pro, DaVinci Resolve and Blender in October, an Ad Studio and multiplayer Nodes later that month, and Krea Bots in December. Developers can use Krea's models through its API, with no monthly minimum.</p>
<h3>Plans and rights</h3><p>Krea uses compute units: each generation, upscale or training run costs units depending on the model. The free plan gives some units at sign-up, while Basic costs $9 a month for 5,000 units and Pro $35 for 20,000. All paid plans include a commercial licence. Krea often runs promotions, so prices on its plan cards can be lower than the list prices.</p>
<h3>How it compares</h3><p><a href="/ai-tools/leonardo-ai/">Leonardo AI</a> is a close rival as a multi-model image suite. <a href="/ai-tools/midjourney/">Midjourney</a> is known for its own distinctive look, and <a href="/ai-tools/adobe-firefly/">Adobe Firefly</a> fits teams in Creative Cloud. Krea stands out for real-time generation and the number of models in one place.</p>""",
 price_type="freemium", official_url="https://www.krea.ai/", company="Krea",
 platforms="Web, API",
 verdict="Krea is one of the most flexible AI image and video tools, with real-time generation, strong editing and upscaling, and many top models in one app. Compute units make costs depend on which models you use, so video work can use a plan quickly. Commercial use needs a paid plan, which starts at a low price.",
 best_for="Designers who want many image and video models in one place\nCreators who like to sketch and see results in real time\nBrands training custom styles or products with LoRAs\nEditors who need high-resolution upscaling",
 not_for="Users who want a fixed number of images a month\nHeavy video users on the Basic plan\nAnyone who needs a mobile app",
 hands_on="",
 key_features="Realtime: live image updates as you draw or stream\nKrea 2 and Krea 3: Krea's own image and editing models\nThird-party models: Nano Banana, GPT Image 2, Seedance, Kling and more\nEnhancer: upscaling up to 22K\nLoRA training on your own images\nNodes: visual workflows with an agent\nPlugins for Photoshop, Premiere Pro, DaVinci Resolve and Blender",
 use_cases_text="Creating concept art and design ideas\nEditing and relighting product photos\nUpscaling images for print\nTraining a model on a brand style\nMaking short videos with leading video models",
 pros="Many leading models under one plan\nReal-time generation is quick for exploring ideas\nCommercial licence on all paid plans\nPlugins for major creative apps",
 cons="Compute units make costs hard to predict\nBasic includes only selected video models\nUnits on Basic, Pro and Max do not roll over\nPlan prices change often with promotions",
 pricing_plans="Free | Free | Free compute units at sign-up, then pay as you go\nBasic | $9/month; $5.25/month billed yearly | 5,000 units a month, commercial licence, LoRA training, selected video models\nPro | $35/month; $21/month billed yearly | 20,000 units a month, all video models, more concurrent jobs\nMax | From $70/month; from $42/month billed yearly | 40,000 to 100,000 units a month, unlimited LoRA training\nBusiness | From $50/month; from $40/month billed yearly | 20,000 to 1.5M units, up to 50 seats, SSO, priority support, units roll over\nEnterprise | Contact sales | SOC 2, SSO, custom terms, indemnification",
 pricing_detail="List prices from Krea's pricing FAQ; plan cards often show promotional prices. Extra units cost $19.99 for 10,000 and last 90 days. A 5-second 720p Seedance 2.5 video uses about 856 units.",
 pricing_source="https://www.krea.ai/pricing",
 tool_faq="""Is Krea free? | Yes. You get free compute units when you sign up and can pay as you go after that. Paid plans start with Basic at $9 a month.
Can I use Krea images commercially? | Yes, on paid plans. Basic, Pro, Max, Business and Enterprise all include a commercial licence.
What are Krea compute units? | Units pay for generations, upscales, edits and training. Different models cost different amounts, and video uses far more units than images.
Which models does Krea offer? | Krea's own Krea 2 and Krea 3 models, plus third-party models such as Nano Banana, GPT Image 2, Seedream, Ideogram, Seedance, Kling and MiniMax.
Does Krea have an API? | Yes. Developers can use Krea's models through its API, with no monthly minimum or seat fee.""",
 seo_title="Krea Review 2026: AI Image & Video Suite, Pricing",
 seo_description="Krea offers real-time AI image generation, editing, upscaling and many video models. See Krea 3, compute units, plan prices from $9, pros and cons.",
 sources=["https://www.krea.ai/pricing", "https://www.krea.ai/", "https://www.krea.ai/blog", "https://www.krea.ai/blog/introducing-krea-3", "https://www.krea.ai/blog/krea-2-api-launch", "https://www.krea.ai/docs/"],
 notes_for_owner="Krea's plan cards show promotional prices that differ from the FAQ list prices; the FAQ list prices are used. The free plan's unit amount is not published.")

tool('kling-ai', title="Kling AI", tool_category="video-animation", use_cases=["video-production", "image-design", "content-creation"],
 excerpt="Kling AI makes videos and images from text or pictures, with native audio and clips up to 45 seconds. Free plan; paid plans from $10 a month.",
 content_html="""<p>Kling AI is an AI video and image generator. You describe a scene or upload a picture, and Kling turns it into a video clip, with sound and dialogue if you want them. It has become one of the most widely used video models, both in its own app and inside other creative tools.</p>
<h3>Models</h3><p>Kling released several generations in 2026. The Kling 3.0 series arrived in January with native audio, multi-shot scenes and 4K output, followed by Motion Control in March and a faster 3.0 Turbo in June. Kling 4.0 launched in October with native 30-second clips, multiple keyframes and Omni Reference. Kling 4.5 Preview went live on 14 December 2026, with better handling of fast motion and acting, and up to 45 seconds per generation in Draft Mode. For still images, Kling Image 4.0 arrived in November with stronger text rendering and sets of matching images.</p>
<h3>What you can make</h3>
<ul><li>Text to video and image to video, including start and end frames.</li>
<li>Native audio with dialogue in Chinese, English, Japanese, Korean and Spanish.</li>
<li>Elements: keep a character consistent using two to four reference images or a short video.</li>
<li>Multi-shot videos with several camera angles in one generation.</li>
<li>Motion Control, which copies movement and facial expressions from a reference.</li>
<li>Video editing, image generation and a canvas for building projects.</li></ul>
<h3>Credits</h3><p>Everything is paid for in credits, priced per second of video. With Kling Video 3.0, for example, a 1080p clip with native audio costs 12 credits a second, so a 5-second clip uses 60 credits. Paid plans include monthly credits, and higher plans lower the cost per credit. Kling often runs offers, such as a 30% discount on the first month.</p>
<h3>Rights and rules</h3><p>Paid plans remove the Kling watermark and allow commercial use of what you make. The free Basic plan includes neither. Kling AI's terms are set by Kling AI Pte. Ltd. in Singapore and give the company a broad licence to use your inputs and outputs, which is worth reading before uploading sensitive material.</p>
<h3>How it compares</h3><p><a href="/ai-tools/runway-ml/">Runway</a> offers more editing tools for professionals, and <a href="/ai-tools/pika/">Pika</a> bundles Kling with other models under one plan. For presenter videos, <a href="/ai-tools/heygen/">HeyGen</a> is the better fit. Kling stands out for realistic motion and long clips.</p>""",
 price_type="freemium", official_url="https://kling.ai/", company="Kling AI Pte. Ltd.",
 platforms="Web, Windows, macOS, API",
 verdict="Kling AI is one of the strongest AI video generators, with realistic motion, native audio and clips far longer than most rivals. Paid plans are needed for commercial use and watermark-free videos, and credits go quickly at high resolution. Check the current offer, as first-month discounts change the price you pay.",
 best_for="Creators making cinematic short videos\nMarketers producing product and ad clips\nFilmmakers testing scenes and shots\nSocial media creators who want realistic motion",
 not_for="Free users who need commercial rights\nAnyone who wants predictable costs for long 4K clips\nUsers uncomfortable with Kling's broad content licence",
 hands_on="",
 key_features="Kling 4.5 Preview: up to 45 seconds per generation in Draft Mode\nKling 4.0: native 30-second clips with multiple keyframes\nNative audio with dialogue in five languages\nElements: consistent characters from reference images or video\nMotion Control: copy movement and expressions\nKling Image 4.0: images with strong text rendering\n1080p and 4K video on paid plans",
 use_cases_text="Creating short films and scene tests\nMaking product videos and ads\nAnimating still images\nProducing social media clips with sound\nKeeping a character consistent across shots",
 pros="Long clips, up to 45 seconds with Kling 4.5 Preview\nNative audio and dialogue\nCommercial use and no watermark on paid plans\nHigher plans lower the cost per credit",
 cons="Free plan has a watermark and no commercial use\nCredits go fast at 1080p and 4K\nFrequent promotions make prices hard to compare\nTerms give Kling a broad licence to your content",
 pricing_plans="Basic | Free | Limited features; watermark; no commercial use\nStandard | $10/month | 660 credits a month, 1080p and 4K video, watermark removal, commercial use\nPro | $37/month | 3,000 credits a month, more elements and faster generation\nPremier | $207/month | 18,000 credits a month, fastest generation\nUltra+ | $619/month | 57,000 credits a month, lowest cost per credit, beta invites",
 pricing_detail="Monthly list prices; the first month is often 30% off, and yearly billing saves up to 34%. Credits are charged per second of video and vary by model, resolution and audio. Business plans are also offered.",
 pricing_source="https://kling.ai/app/membership/membership-plan",
 tool_faq="""Is Kling AI free? | Yes. The Basic plan is free, but videos carry a watermark and cannot be used commercially. Paid plans start at $10 a month.
Can I use Kling AI videos commercially? | Yes, on paid plans. Standard, Pro, Premier and Ultra+ include commercial use and remove the Kling watermark.
What is the latest Kling model? | Kling 4.5 Preview, live since 14 December 2026. It improves fast motion and acting and can make up to 45 seconds per generation in Draft Mode.
How long can Kling videos be? | Kling 3.0 makes 3 to 15 seconds per generation, Kling 4.0 up to 30 seconds and Kling 4.5 Preview up to 45 seconds in Draft Mode.
How do Kling credits work? | Videos are charged per second. A 1080p Kling 3.0 clip with native audio costs 12 credits a second, so 5 seconds uses 60 credits.""",
 seo_title="Kling AI Review 2026: Kling 4.5, Plans & Pricing",
 seo_description="Kling AI makes videos with native audio and clips up to 45 seconds. See Kling 4.5 Preview, credits, plans from free to $619 a month, pros and cons.",
 sources=["https://kling.ai/app/membership/membership-plan", "https://kling.ai/", "https://kling.ai/release-note/release-history", "https://kling.ai/quickstart/klingai-video-3-model-user-guide", "https://kling.ai/docs/user-policy"],
 notes_for_owner="Prices read in Chrome from Kling's membership page on 29 Dec 2026 (first month 30% off; the page also shows a lower 'then' price whose terms are unclear, so list prices are used). The Kuaishou link is not stated on Kling's pages, so it is not mentioned. Free daily credit amounts were not shown.")

tool('meta-ai', title="Meta AI", tool_category="chatbots-assistants", use_cases=["productivity", "content-creation", "research-fact-checking"],
 excerpt="Meta AI is Meta's free AI assistant in WhatsApp, Instagram, Facebook, Messenger, its own app and AI glasses, powered by Muse Spark.",
 content_html="""<p>Meta AI is the AI assistant built into Meta's apps. You can chat with it in WhatsApp, Instagram, Facebook and Messenger, use the standalone Meta AI app on iPhone, Android and the web, or talk to it through Meta's AI glasses. For most people it is free, and because it lives inside apps they already use, it is one of the most widely available assistants in the world.</p>
<h3>Models</h3><p>Meta AI runs on Meta's Muse family of models, led by Muse Spark, which Meta calls its most capable model so far. Newer versions such as Muse Spark 1.3 improve agent and coding tasks. On 16 December 2026 Meta announced Muse Image 2 for creating and editing images and Muse Video 2 for clips of up to 30 seconds with sound. Images and videos carry Meta's invisible Content Seal watermark.</p>
<h3>What it can do</h3>
<ul><li>Answer questions in an Instant mode or think through harder problems in a Thinking mode.</li>
<li>Hold voice conversations in 13 languages, and answer questions about what your camera sees with Live AI.</li>
<li>Read photos, files and documents, and show charts and tables.</li>
<li>Create and edit images, for example changing a background, lighting or outfit.</li>
<li>Run deep research with cited reports, scheduled tasks and daily briefings from your email and calendar.</li>
<li>Help businesses through connected Instagram professional accounts, Meta Ads Manager and Google Workspace.</li></ul>
<h3>Where it works</h3><p>The Meta AI app is on iPhone and Android, with a Mac version in beta that can look at any window on your desktop. It also works on the web, inside Meta's social and messaging apps, and on Ray-Ban Meta, Oakley Meta and Meta Ray-Ban Display glasses. Availability of features varies by country.</p>
<h3>Privacy</h3><p>Meta offers Incognito Chats, which it says are processed in a secure environment that no one, including Meta, can access. Meta AI can cite public posts from Instagram, Facebook and Threads. Parents using Teen Account supervision can see the topics their teen has asked Meta AI about in the past seven days.</p>
<h3>Meta AI and Muse</h3><p>Meta also runs Muse, a separate personal AI agent app launched in September 2026 that can carry out tasks for you. Both share the same models. Meta One, a subscription, offers higher AI usage and extra tools for creators and businesses.</p>
<h3>How it compares</h3><p><a href="/ai-tools/chatgpt/">ChatGPT</a>, <a href="/ai-tools/google-gemini/">Google Gemini</a> and <a href="/ai-tools/claude/">Claude</a> offer deeper paid plans for work. <a href="/ai-tools/grok/">Grok</a> is built into X in a similar way. Meta AI's strength is convenience: it is already in the apps billions of people use every day.</p>""",
 price_type="free", official_url="https://ai.meta.com/meta-ai/", company="Meta",
 platforms="Web, iOS, Android, macOS (beta), WhatsApp, Instagram, Facebook, Messenger, AI glasses",
 verdict="Meta AI is the easiest assistant to reach for anyone already on WhatsApp, Instagram or Facebook, and it is free for everyday use. It covers chat, voice, images and research well. People who need advanced work features or clear limits may prefer a dedicated paid assistant.",
 best_for="People who want AI inside WhatsApp, Instagram and Messenger\nOwners of Ray-Ban Meta and other Meta glasses\nCasual users who want a free assistant\nSmall businesses managing Instagram and ads",
 not_for="Teams that need admin controls and data agreements\nUsers who want to avoid Meta's apps\nPeople who need guaranteed features in every country",
 hands_on="",
 key_features="Muse Spark models with Instant and Thinking modes\nVoice conversations in 13 languages and Live AI\nImage creation and editing with Muse Image 2\nDeep research with cited reports\nScheduled tasks and daily briefings\nIncognito Chats\nWorks in WhatsApp, Instagram, Facebook, Messenger and glasses",
 use_cases_text="Getting quick answers inside messaging apps\nCreating and editing images for social posts\nPlanning trips and finding local recommendations\nResearching topics with cited reports\nAsking about what you see through Meta glasses",
 pros="Free for everyday use\nBuilt into apps billions of people already use\nApps for iPhone, Android, web and Mac (beta)\nStrong voice and camera features with glasses",
 cons="Features vary by country\nNo published price for Meta One\nFewer workplace controls than business assistants\nRelies on accounts in Meta's apps",
 pricing_plans="Meta AI | Free | Chat, voice, image creation and editing, deep research in Meta's apps, the Meta AI app and glasses\nMeta One | Price not published on Meta's pages | Subscription with higher AI usage and tools for creators and businesses",
 pricing_detail="Meta AI is free. Meta One is a paid subscription for higher usage; Meta's announcements do not list a USD price, so check the app in your country.",
 pricing_source="https://ai.meta.com/meta-ai/assistant/",
 tool_faq="""Is Meta AI free? | Yes. Meta AI is free in WhatsApp, Instagram, Facebook, Messenger, the Meta AI app and on Meta's AI glasses. Meta One offers higher usage for a fee.
What model powers Meta AI? | Meta AI runs on Meta's Muse family of models, led by Muse Spark. Muse Image 2 and Muse Video 2 handle images and video.
Where can I use Meta AI? | In WhatsApp, Instagram, Facebook and Messenger, in the Meta AI app for iPhone, Android and the web, in a Mac beta, and on Ray-Ban Meta and Oakley Meta glasses.
Can Meta AI create images? | Yes. Meta AI can create and edit images, for example changing a background or lighting. Meta marks them with an invisible Content Seal watermark.
What is the difference between Meta AI and Muse? | Meta AI is the assistant in Meta's apps. Muse is a separate personal AI agent app launched in September 2026. Both use the same Muse models.""",
 seo_title="Meta AI Review 2026: Features, Models & Where to Use It",
 seo_description="Meta AI is Meta's free assistant in WhatsApp, Instagram, Facebook, its own app and AI glasses. See Muse Spark, features, privacy, pros and cons.",
 sources=["https://ai.meta.com/", "https://ai.meta.com/meta-ai/assistant/", "https://about.fb.com/news/2026/12/meta-2026-highlights-ai-glasses-data-centers-muse-youth-well-being/", "https://about.fb.com/news/2026/09/introducing-muse-personal-ai-agent", "https://about.fb.com/news/2026/12/introducing-muse-image-2-muse-video-2-new-ai-features/"],
 notes_for_owner="meta.ai blocks automated reading, so facts come from ai.meta.com and Meta's newsroom. No Meta One price was published. Muse could be added later as a separate tool page.")

items = []
for slug, d in T.items():
    e = {"slug": slug, "new_tool": True, **{k: v for k, v in d.items() if k not in ('sources', 'notes_for_owner')}, "pricing_checked": "2026-12-29"}
    words = len(re.sub('<[^>]+>', ' ', e['content_html']).split())
    print(f"{slug:14} words={words} title={len(e['seo_title'])} desc={len(e['seo_description'])} excerpt={len(e['excerpt'])}")
    full = dict(e); full['sources'] = [{"url": u} for u in d['sources']]; full['notes_for_owner'] = d['notes_for_owner']
    json.dump(full, open(f'tools/{slug}.json', 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
    items.append(e)
json.dump({"items": items}, open('../genai-flex/updates/2026-12-29-04-tools-batch5.json', 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
