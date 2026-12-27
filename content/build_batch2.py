import json, re
P = json.load(open('pricing-updates.json', encoding='utf-8'))['tools']
T = {}

T['elevenlabs'] = dict(
 title="ElevenLabs",
 excerpt="ElevenLabs makes AI voices for narration, dubbing, music, transcription and voice agents, with a free plan and paid plans from $6 a month.",
 content_html="""<p>ElevenLabs is an AI audio company best known for lifelike text to speech. It has grown into a full audio platform used by creators, publishers and developers, and it now sells its products in three groups: ElevenCreative, a web app for making voiceovers, music and dubs without code; ElevenAgents, for building voice agents that answer calls and chats; and ElevenAPI, which gives developers the same models through an API and SDKs.</p>
<h3>What you can make</h3>
<ul><li>Narration and voiceovers in a large library of voices, or in a cloned copy of your own voice.</li>
<li>Dubbing that translates a video's speech into another language while keeping the speaker's voice.</li>
<li>Music and sound effects from a text prompt.</li>
<li>Transcripts with Scribe, its speech-to-text model, which can label up to 32 speakers.</li>
<li>Voice agents for phone lines and websites, with a knowledge base and phone integration.</li></ul>
<h3>Models</h3><p>Eleven v4, released in September 2026, is the company's most expressive speech model and covers 90+ languages. Eleven v4 Turbo and Flash v2.5 trade some expression for speed, with a median delay of around 100 milliseconds, which matters for live agents. Older models such as Multilingual v2 remain available. In December 2026 ElevenLabs also launched ElevenAI, a desktop app for meeting notes and dictation.</p>
<h3>How pricing works</h3><p>Every plan comes with monthly credits that are shared across products. On the web, text to speech costs one credit per character, so the free plan's 10,000 credits a month cover roughly 10,000 characters of speech. The Starter plan ($6 a month) adds a commercial licence and instant voice cloning; Creator ($22) adds professional voice cloning, which builds a closer copy of a voice from longer recordings. Unused credits roll over for up to two months.</p>
<h3>How it compares</h3><p>For dubbing and translating videos with an on-screen presenter, <a href="/ai-tools/heygen/">HeyGen</a> handles both the face and the voice. <a href="/ai-tools/descript/">Descript</a> is the better choice if you mainly need to edit recordings and only occasionally fix a word with an AI voice. For music alone, <a href="/ai-tools/suno/">Suno</a> is built around full songs. ElevenLabs stands out when the voice itself is the product: audiobooks, narration, localisation and voice agents.</p>""",
 price_type="freemium", official_url="https://elevenlabs.io/", company="ElevenLabs",
 platforms="Web, API (Python, TypeScript and other SDKs)",
 verdict="ElevenLabs is the leading choice when voice quality matters, from narration and dubbing to real-time voice agents. The free plan is enough to try it, but commercial use and voice cloning start at $6 a month, and heavy users should watch credit costs. Developers get the same models through a well-documented API.",
 best_for="Creators who need natural narration and voiceovers\nPublishers and studios dubbing content into other languages\nDevelopers building voice agents and phone assistants\nTeams that want transcription and speech in one place",
 not_for="People who need full video editing rather than audio\nAnyone who only needs occasional, basic text to speech\nUsers who want unlimited generation for a flat fee",
 hands_on="",
 key_features="Text to speech: expressive voices in 90+ languages with Eleven v4\nVoice cloning: instant clones from Starter, professional clones from Creator\nDubbing: translate speech in videos while keeping the speaker's voice\nScribe speech to text: transcripts with labels for up to 32 speakers\nMusic and sound effects: generated from text prompts\nElevenAgents: voice agents for phone and web with a knowledge base\nAPI and SDKs: Python, TypeScript and other languages",
 use_cases_text="Narrating videos, courses and audiobooks\nDubbing YouTube videos and films into other languages\nBuilding customer service voice agents\nTranscribing interviews and meetings\nCreating sound effects and background music for content",
 pros="Some of the most natural-sounding AI voices available\nOne credit balance covers speech, music, dubbing and transcription\nFree plan with 10,000 credits a month\nStrong API and developer tools",
 cons="Commercial use needs a paid plan\nCredits can run out quickly on long projects\nThe product range is large and can be confusing at first\nNo mobile app was confirmed on its official pages",
 tool_faq="""Is ElevenLabs free? | Yes. The free plan gives 10,000 credits a month, roughly 10,000 characters of text to speech, but it does not include a commercial licence.
How much does ElevenLabs cost? | Paid plans start at $6 a month for Starter and go up to $990 a month for Business, with Enterprise priced on request. Yearly billing gives two months free.
Can I use ElevenLabs voices commercially? | Yes, on any paid plan from Starter upwards, which includes a commercial licence. The free plan does not.
How many languages does ElevenLabs support? | Its newest speech model, Eleven v4, supports 90+ languages. Older models support fewer, for example 29 for Multilingual v2.
Can ElevenLabs clone my voice? | Yes. Instant voice cloning comes with Starter, and professional voice cloning, made from longer recordings, comes with Creator and above.""",
 seo_title="ElevenLabs Review 2026: Pricing, Voices & Features",
 seo_description="ElevenLabs offers AI voices, cloning, dubbing, music and voice agents. See plans from free to $990 a month, credits, Eleven v4, pros, cons and rivals.",
 sources=["https://elevenlabs.io/pricing","https://elevenlabs.io/","https://elevenlabs.io/docs/overview","https://elevenlabs.io/blog/eleven-v4","https://elevenlabs.io/blog/elevenai"],
 notes_for_owner="iOS/Android apps and ElevenReader were not mentioned on the pages read, so platforms list only web and API. The homepage and docs give different voice library sizes (17,500+ vs 10,000+), so no number is used.")

T['suno'] = dict(
 title="Suno",
 excerpt="Suno turns a text prompt or your own lyrics into full songs with vocals. Free to try, with commercial rights on paid plans from $10 a month.",
 content_html="""<p>Suno is an AI music generator that writes and produces complete songs, with vocals, lyrics and instruments, from a short description or from lyrics you supply. It runs on the web and has apps for iPhone and Android, and it has become one of the most widely used AI music tools.</p>
<h3>Models</h3><p>Suno's current models are the v6 family. v6 arrived in September 2026 and v6.1, with clearer vocals and more control, began rolling out to subscribers in December 2026. Free users get v6-mini, a faster and lighter version, while Pro and higher plans get the full v6 and v6.1 models, including "wild" versions meant for experimenting. Suno says v6 was developed with music industry partners including Warner Music Group, BMG and Believe.</p>
<h3>What you can do</h3>
<ul><li>Write lyrics with Suno's help, or edit a single line without regenerating the whole song.</li>
<li>Remix songs: extend them, make covers or change the speed.</li>
<li>Save a consistent vocalist as a Voice, or record a few seconds of your own voice and have it sing (Pro and up).</li>
<li>Split songs into stems such as vocals and instruments (Pro and up).</li>
<li>Arrange, edit and mix in Suno Studio, a music editor that runs in the browser with MIDI, effects and automation (Premier and Platinum).</li></ul>
<h3>Rights and downloads</h3><p>The most important difference between plans is what you may do with the music. Songs made on the free plan are for personal, non-commercial use only, and upgrading later does not make them commercial. Songs downloaded while you have a paid plan come with commercial use rights, so you can release them on streaming services. Paid plans also set a monthly download limit: 20 on Pro, 60 on Premier and 120 on Platinum.</p>
<h3>How it compares</h3><p><a href="/ai-tools/udio/">Udio</a> is the closest rival for full songs from a prompt. <a href="/ai-tools/elevenlabs/">ElevenLabs</a> also makes music and sound effects but is mainly a voice platform. If you need background music for videos rather than songs to release, an editor with a stock library, such as <a href="/ai-tools/descript/">Descript</a> or <a href="/ai-tools/capcut/">CapCut</a>, may be simpler. Suno is the better pick when the song itself is the goal.</p>""",
 price_type="freemium", official_url="https://suno.com/", company="Suno",
 platforms="Web, iOS, Android, macOS (Bridge, beta)",
 verdict="Suno is the easiest way to get a finished-sounding song from a prompt, and the v6 models made it more controllable. The free plan is fine for fun, but anything you want to publish or earn from needs a paid plan from the start, because free songs never gain commercial rights. Producers who want to edit in depth should look at Premier for Suno Studio.",
 best_for="Creators who want original songs for videos and social media\nMusicians sketching ideas and demos quickly\nHobbyists who want to turn their own lyrics into songs\nProducers who want stems and a browser-based editor",
 not_for="Anyone who wants to release free-plan songs commercially\nUsers who need unlimited downloads\nProfessionals who need full control of every instrument from the start",
 hands_on="",
 key_features="Song generation: full songs with vocals from a prompt or your lyrics\nv6 and v6.1 models: clearer vocals and more control on paid plans\nVoices: keep a consistent singer or use your own recorded voice\nRemix: extend, cover and change speed\nStem separation: split vocals and instruments (Pro and up)\nSuno Studio: browser music editor with MIDI and effects (Premier and up)",
 use_cases_text="Making original music for YouTube, TikTok and Reels\nTurning your own lyrics into finished songs\nSketching song ideas and demos\nCreating covers and remixes of your own tracks\nExporting stems to finish a song in another editor",
 pros="Produces complete songs with vocals in minutes\nFree plan with 50 credits a day\nApps for web, iPhone and Android\nCommercial rights on all paid plans",
 cons="Free-plan songs can never be used commercially\nMonthly download limits on every paid plan\nSuno Studio needs Premier at $30 a month\nCredits do not carry over to the next month",
 tool_faq="""Is Suno free? | Yes. The free plan gives 50 credits a day and the v6-mini model, but songs made on it are for personal, non-commercial use only.
Can I use Suno songs commercially? | Yes, if you make and download them while on a paid plan. Songs made on the free plan stay non-commercial even if you upgrade later.
What is the latest Suno model? | v6.1, which began rolling out to subscribers in December 2026. It builds on v6, released in September 2026. Free users get v6-mini.
How much does Suno Pro cost? | Pro costs $10 a month, or $8 a month billed yearly ($96 a year), and includes 2,500 credits and 20 downloads a month.
What is Suno Studio? | A music editor that runs in the browser, with MIDI, effects and automation, for arranging and mixing songs. It comes with the Premier and Platinum plans.""",
 seo_title="Suno Review 2026: AI Song Maker, Pricing & Rights",
 seo_description="Suno makes full songs with vocals from a prompt. See the v6 models, plans from free to $120 a month, download limits, rights, pros and cons.",
 sources=["https://suno.com/pricing","https://suno.com/","https://suno.com/blog/introducing-v6","https://suno.com/blog/suno-updates-tos","https://help.suno.com/en/categories/550145-rights-ownership"],
 notes_for_owner="Suno's homepage FAQ gives different numbers (for example 'up to 10 songs a day' free, '500 songs a month' Pro) from the pricing page's credits; the pricing page figures are used.")

T['runway-ml'] = dict(
 title="Runway",
 excerpt="Runway is an AI video platform for generating and editing video with its Gen-4.5 and Aleph models. Free to try, paid plans from $12 a month billed yearly.",
 content_html="""<p>Runway is one of the best-known AI video companies, used by filmmakers, agencies and social media creators to generate and change video with AI. Its web app brings together Runway's own models and many models from other companies, all paid for with one credit balance, so you can compare results from different models on the same project. Runway's website has moved from runwayml.com to runway.com.</p>
<h3>Runway's own models</h3>
<ul><li>Gen-4.5 generates video and is Runway's flagship model. It costs 12 credits per second of video.</li>
<li>Gen-4 Video and Gen-4 Video Turbo are earlier generation models; Turbo is cheaper at 5 credits per second.</li>
<li>Aleph and Aleph 2.0 change existing video, for example altering objects, angles or style in a clip you already have.</li>
<li>Act-Two transfers a performance, such as facial expressions and movement, onto a character.</li>
<li>Gen-4 Image creates still images at 8 credits each.</li></ul>
<p>The same app also offers third-party models, including Google's Veo 3.1 with audio, Kling and Seedance, plus audio tools for voice dubbing and sound effects. Runway's research team is also working on world models and real-time video, such as its General World Model (GWM-1) and Runway Characters for live video conversations.</p>
<h3>Plans and credits</h3><p>The free plan gives 125 credits once, enough for about ten seconds of Gen-4.5 video. Paid plans give a monthly credit allowance: 625 on Standard, 2,250 on Pro and 9,500 on Max. Paid plans remove watermarks and add 4K upscaling, and higher tiers add more storage, more projects and more generations at the same time. Credits on Standard and Pro do not roll over, while Max carries unused credits forward for one month. You can buy extra credits that never expire.</p>
<h3>Apps and integrations</h3><p>Runway works in the browser and has apps for iPhone and Android. Developers can use its models through an API, and there are plugins for Adobe After Effects, Premiere Pro and DaVinci Resolve.</p>
<h3>How it compares</h3><p><a href="/ai-tools/pika/">Pika</a> is a simpler, cheaper option for short social clips. <a href="/ai-tools/google-gemini/">Google Gemini</a> gives access to Google's Veo video models inside a general assistant. For presenter-style videos with an avatar, <a href="/ai-tools/heygen/">HeyGen</a> or <a href="/ai-tools/synthesia/">Synthesia</a> fit better.</p>""",
 price_type="freemium", official_url="https://runway.com/", company="Runway AI",
 platforms="Web, iOS, Android, API",
 verdict="Runway is a strong all-round choice for creative AI video, combining its own Gen-4.5 and Aleph models with third-party models in one app. Video generation uses credits quickly, so Standard suits light use and serious projects need Pro or Max. Its video editing tools, such as Aleph, set it apart from simple text-to-video apps.",
 best_for="Filmmakers and agencies creating AI video and visual effects\nCreators who want several video models in one app\nEditors who want to change existing footage with AI\nDevelopers who want video generation through an API",
 not_for="People who need presenter or avatar videos\nBeginners who want unlimited generation for a flat fee\nAnyone who needs long videos in a single generation",
 hands_on="",
 key_features="Gen-4.5: Runway's flagship text and image to video model\nAleph 2.0: edits existing video, such as objects, angles and style\nAct-Two: transfers facial performance and movement to a character\nThird-party models: Veo 3.1, Kling, Seedance and more in one app\n4K upscaling and watermark-free export on paid plans\nAPI and plugins for After Effects, Premiere Pro and DaVinci Resolve",
 use_cases_text="Creating short films, music videos and ads\nAdding effects or changing scenes in existing footage\nTurning storyboards and images into moving shots\nProducing social media video at scale\nBuilding video generation into apps through the API",
 pros="Own models plus third-party models in one place\nVideo editing tools, not just generation\nApps for web, iPhone and Android\nExtra credits you buy never expire",
 cons="Credits run out fast with Gen-4.5 at 12 credits a second\nStandard and Pro credits do not roll over\nFree plan credits are one-time only\nMaximum clip length is not clearly stated on the pricing page",
 tool_faq="""Is Runway free? | Runway has a free plan with 125 one-time credits, about ten seconds of Gen-4.5 video, and 5GB of storage. Monthly credits start with the Standard plan.
How much does Runway cost? | Standard costs $15 a month or $12 a month billed yearly, Pro $35 or $28, and Max $95 or $76. Team plans cost $69 per seat a month.
What is Runway Gen-4.5? | Gen-4.5 is Runway's main video generation model. It creates video from text or images and costs 12 credits per second of video.
What is Runway Aleph? | Aleph is Runway's model for changing existing video, for example adding or removing objects or changing the style of a clip. Aleph 2.0 costs 28 credits per second.
Does Runway have an API? | Yes. Developers can use Runway's models through its API, priced separately per second of video or per image.""",
 seo_title="Runway Review 2026: Gen-4.5, Aleph, Pricing & Credits",
 seo_description="Runway generates and edits video with Gen-4.5, Aleph and third-party models. See plans from free to $95 a month, credit costs, pros, cons and rivals.",
 sources=["https://runway.com/pricing","https://runway.com/","https://runway.com/research"],
 notes_for_owner="help.runwayml.com blocked the page reader, so maximum clip length and release dates are not stated. Runway's main site is now runway.com (runwayml.com redirects); official_url updated to runway.com.")

T['heygen'] = dict(
 title="HeyGen",
 excerpt="HeyGen creates presenter videos with AI avatars and translates videos into 175+ languages with lip-sync. Free to try, paid plans from $29 a month.",
 content_html="""<p>HeyGen is an AI video platform best known for avatars: realistic digital presenters that read your script on camera. You can pick from hundreds of ready-made presenters or create a custom avatar of yourself, then produce training videos, sales messages, explainers and social clips without filming. HeyGen says more than 100,000 businesses use it.</p>
<h3>Avatars</h3><p>HeyGen's newest avatar model, Avatar 6, launched in November 2026. It renders every frame in native 2K, adds gestures that fit the script, and can put two avatars in one conversation. A custom video avatar of you can be made from a short recording, and HeyGen's Identity Vault lets you verify yourself so that no one else can create an avatar of you on the platform. The free plan includes one custom video avatar and more than 500 stock presenters.</p>
<h3>Translation and voice</h3><p>Video Translation dubs an existing video into another language and matches the speaker's lip movements to the new audio. Paid plans cover more than 175 languages and dialects; the free plan covers 30+. HeyGen Voice can learn your voice from a 60-second recording, and the Pro plan adds a professional voice clone.</p>
<h3>More than avatars</h3><p>HeyGen has broadened into a general AI video tool. Video Agent turns a single prompt into a finished video, and paid plans include other companies' models, such as Google's Veo 3.1, for generated footage. Developers can build on HeyGen through its API and an MCP server, and the Business plan adds SCORM export for learning platforms plus integrations with Zapier, Make and HubSpot.</p>
<h3>Plans</h3><p>The free plan allows three watermarked videos a month of up to one minute each. Creator ($29 a month) removes the branding and allows videos of up to 30 minutes in 1080p; Pro ($49) adds 4K export and more credits; Business ($149, plus $20 per extra seat) allows 60-minute videos, five custom avatars and single sign-on. Paid plans use credits, and the number a video needs depends on the model and its length.</p>
<h3>How it compares</h3><p><a href="/ai-tools/synthesia/">Synthesia</a> is HeyGen's closest rival and is popular for corporate training. For creative footage rather than presenters, <a href="/ai-tools/runway-ml/">Runway</a> is a better fit, and <a href="/ai-tools/elevenlabs/">ElevenLabs</a> is the stronger choice if you need audio-only dubbing or voiceovers.</p>""",
 price_type="freemium", official_url="https://www.heygen.com/", company="HeyGen",
 platforms="Web, API",
 verdict="HeyGen is one of the best tools for presenter-led video without a camera, with realistic avatars, strong lip-synced translation and a usable free plan. Serious use starts at $29 a month, and credit costs vary by model and length, so heavy users should check usage. Teams producing training or sales video at scale will want Business for longer videos and SSO.",
 best_for="Businesses producing training, onboarding and sales videos\nCreators who want to appear on camera without filming\nTeams translating videos into many languages with lip-sync\nLearning teams that need SCORM export",
 not_for="Filmmakers who want cinematic, generated footage\nAnyone who needs videos longer than one minute for free\nPeople uncomfortable creating a digital copy of themselves",
 hands_on="",
 key_features="Avatar 6: native 2K avatars with gestures that fit the script\nCustom video avatars: a digital presenter made from your recording\nVideo Translation: 175+ languages and dialects with lip-sync\nHeyGen Voice: voice cloning from a 60-second recording\nVideo Agent: a finished video from a single prompt\nAPI and MCP: build avatar video into your own tools",
 use_cases_text="Training and onboarding videos\nPersonalised sales and marketing messages\nTranslating existing videos for global audiences\nExplainer and product videos without filming\nCourse content exported to learning platforms",
 pros="Realistic avatars with native 2K output\nLip-synced translation into 175+ languages\nFree plan with a custom avatar\nIdentity Vault protects your likeness",
 cons="Free videos are watermarked and limited to one minute\nCredit use varies by model and length\nYearly prices are only shown for the Creator plan\nNo mobile app was confirmed on its official pages",
 tool_faq="""Is HeyGen free? | Yes. The free plan allows three watermarked videos a month, up to one minute each, with Avatar 6, one custom video avatar and 500+ stock presenters.
How much does HeyGen cost? | Creator costs $29 a month ($24 a month billed yearly), Pro $49 a month and Business $149 a month plus $20 per extra seat. Enterprise is priced on request.
How many languages can HeyGen translate into? | Paid plans translate videos into 175+ languages and dialects with lip-sync. The free plan supports 30+ languages.
Can I make an avatar of myself in HeyGen? | Yes. You can create a custom video avatar from a recording of yourself, and Identity Vault can stop others from making an avatar of you on HeyGen.
What is HeyGen Avatar 6? | HeyGen's newest avatar model, launched in November 2026. It renders every frame in native 2K and adds gestures matched to the script.""",
 seo_title="HeyGen Review 2026: AI Avatars, Translation & Pricing",
 seo_description="HeyGen makes AI avatar videos and lip-synced translations in 175+ languages. See Avatar 6, plans from free to $149 a month, credits, pros, cons and rivals.",
 sources=["https://www.heygen.com/pricing","https://www.heygen.com/","https://www.heygen.com/models/heygen-avatar-6","https://help.heygen.com/"],
 notes_for_owner="HeyGen's pricing page was served in the India locale with $ prices; it is assumed these are USD. iOS/Android apps were not confirmed, so platforms list only web and API.")

T['descript'] = dict(
 title="Descript",
 excerpt="Descript edits video and podcasts by editing the transcript, with an AI co-editor called Underlord. Free to try, paid plans from $16 a month billed yearly.",
 content_html="""<p>Descript is a video and audio editor built around a simple idea: you edit the recording by editing its transcript. You record or upload a video, Descript transcribes it, and deleting a sentence from the text removes it from the video. That makes it popular with podcasters, YouTubers, educators and marketing teams who work with talking-head and interview content.</p>
<h3>AI features</h3>
<ul><li>Underlord is Descript's AI co-editor. You describe what you want, such as tightening a video or making clips, and it carries out the edits, which you can then adjust.</li>
<li>Studio Sound removes background noise and improves voice quality in one click.</li>
<li>Remove Filler Words and Remove Retakes clean up ums, ahs and repeated takes automatically.</li>
<li>Eye Contact adjusts your gaze so you appear to look at the camera while reading a script.</li>
<li>AI speech turns a script into a voiceover with stock AI voices or a clone of your own voice, and can regenerate a misspoken word.</li>
<li>Translation creates captions in 61 languages and dubbed audio in 30, with lip-sync.</li></ul>
<h3>Recording and clips</h3><p>Descript also records your screen and camera, hosts remote recording sessions with guests, and cuts long videos into short clips for social media. It includes captions, templates, green screen and automatic multicam editing.</p>
<h3>Plans and limits</h3><p>Plans are limited by media hours (how much recording you can upload or transcribe each month) and AI credits. The free plan gives one hour a month and 100 one-time AI credits. Hobbyist ($16 a month billed yearly) gives 10 hours and 400 credits with 1080p export without a watermark; Creator ($24) gives 30 hours, 800 credits and 4K export; Business ($50) gives 40 hours, 1,500 credits and team features. Creator and Business can buy top-ups.</p>
<h3>Where it works</h3><p>Descript has desktop apps for Windows 11 and macOS 14 or newer, and a web app. Developers can use its API and MCP connection.</p>
<h3>How it compares</h3><p><a href="/ai-tools/capcut/">CapCut</a> is cheaper and better for short, effects-heavy social video. <a href="/ai-tools/elevenlabs/">ElevenLabs</a> offers stronger voice generation if audio is the main product. <a href="/ai-tools/heygen/">HeyGen</a> suits videos where you want an AI presenter instead of filming yourself. Descript is the best fit when you record real people talking and want to edit that quickly.</p>""",
 price_type="freemium", official_url="https://www.descript.com/", company="Descript",
 platforms="Windows, macOS, Web",
 verdict="Descript is one of the fastest ways to edit spoken video and podcasts, because cutting text cuts the recording. Underlord, Studio Sound and filler-word removal save real time on interview and talking-head content. Watch the media-hour limits: Hobbyist suits occasional creators, while weekly podcasters and teams will need Creator or Business.",
 best_for="Podcasters editing interviews and episodes\nYouTubers and educators making talking-head videos\nMarketing teams turning long videos into short clips\nPeople who find timeline editors hard to learn",
 not_for="Editors who need advanced effects and colour grading\nCreators who mainly make music or effects-heavy short videos\nUsers who need a full mobile editing app",
 hands_on="",
 key_features="Text-based editing: edit the video by editing its transcript\nUnderlord: AI co-editor that carries out edits you describe\nStudio Sound: one-click noise removal and voice enhancement\nFiller word and retake removal\nEye Contact: corrects your gaze toward the camera\nAI speech and voice cloning for voiceovers and fixes\nTranslation: captions in 61 languages, dubbing in 30",
 use_cases_text="Editing podcast episodes and interviews\nMaking YouTube and course videos\nCutting long recordings into social media clips\nRecording remote guests and screen recordings\nTranslating videos for other markets",
 pros="Editing text is faster than working on a timeline\nStrong audio clean-up with Studio Sound\nRecording, editing and clips in one app\nFree plan to try the full workflow",
 cons="Media-hour limits can be tight for heavy users\nThe free plan has only one hour a month\nAI features use credits that can run out\nNo mobile apps were confirmed on its official pages",
 tool_faq="""Is Descript free? | Yes. The free plan gives one media hour a month and 100 one-time AI credits so you can try text-based editing and the AI tools.
How much does Descript cost? | Hobbyist costs $16 a month billed yearly ($24 monthly), Creator $24 ($35 monthly) and Business $50 ($65 monthly), per person. Enterprise is priced on request.
What is Underlord in Descript? | Underlord is Descript's AI co-editor. You describe the edit you want and it makes the changes, which you can then review and adjust.
Does Descript work on Windows? | Yes. Descript has desktop apps for Windows 11 and macOS 14 or newer, as well as a web app.
Can Descript translate videos? | Yes. It translates captions into 61 languages and dubs audio into 30 languages, with lip-sync.""",
 seo_title="Descript Review 2026: Pricing, Underlord & AI Features",
 seo_description="Descript edits video and podcasts by editing text. See Underlord, Studio Sound, translation, plans from free to $50 a month, limits, pros and cons.",
 sources=["https://www.descript.com/pricing","https://www.descript.com/","https://help.descript.com/","https://www.descript.com/download"],
 notes_for_owner="The pricing page does not label which price in each pair is monthly or yearly; the lower one is taken as the yearly rate (the page advertises up to 35% savings). iOS/Android apps were not confirmed.")

items=[]
for slug,d in T.items():
    p=P[slug]
    e={"slug":slug, **{k:v for k,v in d.items() if k not in('sources','notes_for_owner')},
       "pricing_plans":p['pricing_plans'],"pricing_detail":p['pricing_detail'],"pricing_source":p['pricing_source'],"pricing_checked":"2026-12-28"}
    w=len(re.sub('<[^>]+>',' ',e['content_html']).split())
    print(slug,'words',w,'title',len(e['seo_title']),'desc',len(e['seo_description']),'exc',len(e['excerpt']))
    full=dict(e); full['sources']=[{"url":u} for u in d['sources']]; full['notes_for_owner']=d['notes_for_owner']
    json.dump(full,open(f'tools/{slug}.json','w',encoding='utf-8'),ensure_ascii=False,indent=1)
    items.append(e)
json.dump({"items":items},open('../genai-flex/updates/2026-12-28-05-tools-batch2.json','w',encoding='utf-8'),ensure_ascii=False,indent=1)
