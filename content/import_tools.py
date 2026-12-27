"""Push reviewed tool pages (content/tools/*.json) to genaiflex.com through the WordPress REST API.

Default is a DRY RUN that only prints what would change. To write, pass --apply.
Existing tools are updated in place. Files with "new_tool": true are created with their
category and use cases; they are published with --publish, otherwise saved as drafts.

Credentials come from environment variables only (never stored in the repo):
  GAF_WP_USER          WordPress username
  GAF_WP_APP_PASSWORD  an Application Password (Users > Profile > Application Passwords)
On Windows, values saved with `setx` are read from the user environment even in shells
opened before they were set.
Optional:
  GAF_WP_URL           default https://genaiflex.com

Usage:
  python -I content/import_tools.py chatgpt claude            # dry run for two tools
  python -I content/import_tools.py --all --apply --publish   # write every file, publish new tools

Each update first saves the tool's current values to content/backups/{slug}-{timestamp}.json.
Needs theme v1.1.1+ on the site (tool fields and gaf_seo_title / gaf_seo_description).
"""
import base64
import datetime
import json
import os
import pathlib
import sys
import urllib.error
import urllib.parse
import urllib.request

ROOT = pathlib.Path(__file__).resolve().parent
META_FIELDS = ["price_type", "official_url", "company", "platforms", "verdict", "best_for", "not_for",
               "hands_on", "key_features", "use_cases_text", "pros", "cons", "pricing_plans",
               "pricing_detail", "pricing_source", "pricing_checked", "tool_faq"]


def env(name):
    value = os.environ.get(name)
    if value or os.name != "nt":
        return value
    try:
        import winreg
        with winreg.OpenKey(winreg.HKEY_CURRENT_USER, "Environment") as key:
            return winreg.QueryValueEx(key, name)[0]
    except OSError:
        return None


class Api:
    def __init__(self, base, user, password):
        self.base = base.rstrip("/") + "/wp-json/wp/v2"
        self.auth = base64.b64encode(f"{user}:{password}".encode()).decode()

    def call(self, method, path, body=None):
        data = json.dumps(body).encode("utf-8") if body is not None else None
        req = urllib.request.Request(self.base + path, data=data, method=method, headers={
            "Authorization": "Basic " + self.auth,
            # Hostinger strips Authorization; theme v1.1.3+ reads this copy instead.
            "X-GAF-Authorization": "Basic " + self.auth,
            "Content-Type": "application/json",
            "User-Agent": "genaiflex-content-import",
        })
        with urllib.request.urlopen(req, timeout=60) as resp:
            return json.loads(resp.read().decode("utf-8"))

    def term_id(self, taxonomy, slug):
        found = self.call("GET", f"/{taxonomy}?slug={urllib.parse.quote(slug)}")
        return found[0]["id"] if found else None


def main():
    sys.stdout.reconfigure(encoding="utf-8")
    args = [a for a in sys.argv[1:] if not a.startswith("--")]
    apply, publish = "--apply" in sys.argv, "--publish" in sys.argv
    files = sorted((ROOT / "tools").glob("*.json")) if "--all" in sys.argv else [ROOT / "tools" / f"{a}.json" for a in args]
    if not files:
        sys.exit(__doc__)

    user, password = env("GAF_WP_USER"), env("GAF_WP_APP_PASSWORD")
    if not user or not password:
        sys.exit("Set GAF_WP_USER and GAF_WP_APP_PASSWORD first (see the top of this file).")
    api = Api(env("GAF_WP_URL") or "https://genaiflex.com", user, password)
    site = (env("GAF_WP_URL") or "https://genaiflex.com").rstrip("/")
    backups = ROOT / "backups"
    backups.mkdir(exist_ok=True)
    print("DRY RUN (nothing is written)" if not apply else "APPLYING CHANGES")

    for path in files:
        page = json.loads(path.read_text(encoding="utf-8"))
        slug = page["slug"]
        meta = {k: page.get(k, "") for k in META_FIELDS}
        meta["gaf_seo_title"] = page["seo_title"]
        meta["gaf_seo_description"] = page["seo_description"]
        body = {"title": page["title"], "excerpt": page["excerpt"], "content": page["content_html"], "meta": meta}

        try:
            found = api.call("GET", f"/ai_tool?slug={slug}&context=edit&status=publish,draft,pending,private")
        except urllib.error.HTTPError as err:
            sys.exit(f"Could not read tools ({err.code}). Check the Application Password and that theme v1.1.3+ is live.")

        if len(found) > 1:
            print(f"{slug}: {len(found)} posts share this slug; skipped")
            continue

        if not found:
            if not page.get("new_tool"):
                print(f"{slug}: not on the site and not marked new_tool; skipped")
                continue
            cat = api.term_id("tool_category", page["tool_category"])
            uses = [i for i in (api.term_id("use_case", s) for s in page.get("use_cases", [])) if i]
            if not cat:
                print(f"{slug}: category {page['tool_category']} not found; skipped")
                continue
            body.update({"slug": slug, "status": "publish" if publish else "draft", "tool_category": [cat], "use_case": uses})
            print(f"{slug}: NEW tool, {body['status']}, category {page['tool_category']}, {len(uses)} use cases")
            if apply:
                try:
                    made = api.call("POST", "/ai_tool", body)
                    print(f"  created post {made['id']}: {made['link']}")
                except urllib.error.HTTPError as err:
                    print(f"  FAILED {err.code}: {err.read()[:300]!r}")
            continue

        post = found[0]
        if (post.get("meta") or {}).get("price_type", None) is None and "company" not in (post.get("meta") or {}):
            sys.exit("The site does not expose the v1.1 tool fields yet. Upload theme v1.1.1 first.")
        changed = [k for k, v in meta.items() if (post.get("meta") or {}).get(k, "") != v]
        print(f"{slug} (post {post['id']}, {post['status']}): {len(changed)} fields change; excerpt and overview replaced")
        if not apply:
            continue
        stamp = datetime.datetime.now().strftime("%Y%m%d-%H%M%S")
        (backups / f"{slug}-{stamp}.json").write_text(json.dumps({
            "id": post["id"], "title": post["title"].get("raw"), "excerpt": post["excerpt"].get("raw"),
            "content": post["content"].get("raw"), "meta": post.get("meta"),
        }, ensure_ascii=False, indent=1), encoding="utf-8")
        try:
            api.call("POST", f"/ai_tool/{post['id']}", body)
            print(f"  updated: {site}/ai-tools/{slug}/")
        except urllib.error.HTTPError as err:
            print(f"  FAILED {err.code}: {err.read()[:300]!r}")


if __name__ == "__main__":
    main()
