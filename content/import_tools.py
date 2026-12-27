"""Push reviewed tool pages (content/tools/*.json) to genaiflex.com through the WordPress REST API.

Default is a DRY RUN that only prints what would change. To write, pass --apply.

Credentials come from environment variables only (never stored in the repo):
  GAF_WP_USER          WordPress username
  GAF_WP_APP_PASSWORD  an Application Password (Users > Profile > Application Passwords)
Optional:
  GAF_WP_URL           default https://genaiflex.com

Usage:
  python -I content/import_tools.py chatgpt claude          # dry run for two tools
  python -I content/import_tools.py --all --apply           # write every file

Each write first saves the tool's current values to content/backups/{slug}-{timestamp}.json.
Needs theme v1.1.0+ (fields) and v1.1.1+ (gaf_seo_title / gaf_seo_description).
"""
import base64
import datetime
import json
import os
import pathlib
import sys
import urllib.error
import urllib.request

ROOT = pathlib.Path(__file__).resolve().parent
META_FIELDS = ["price_type", "official_url", "company", "platforms", "verdict", "best_for", "not_for",
               "hands_on", "key_features", "use_cases_text", "pros", "cons", "pricing_plans",
               "pricing_detail", "pricing_source", "pricing_checked", "tool_faq"]


def request(method, url, auth, body=None):
    data = json.dumps(body).encode("utf-8") if body is not None else None
    req = urllib.request.Request(url, data=data, method=method, headers={
        "Authorization": "Basic " + auth,
        "Content-Type": "application/json",
        "User-Agent": "genaiflex-content-import",
    })
    with urllib.request.urlopen(req, timeout=60) as resp:
        return json.loads(resp.read().decode("utf-8"))


def main():
    sys.stdout.reconfigure(encoding="utf-8")
    args = [a for a in sys.argv[1:] if not a.startswith("--")]
    apply = "--apply" in sys.argv
    files = sorted((ROOT / "tools").glob("*.json")) if "--all" in sys.argv else [ROOT / "tools" / f"{a}.json" for a in args]
    if not files:
        sys.exit(__doc__)

    user, password = os.environ.get("GAF_WP_USER"), os.environ.get("GAF_WP_APP_PASSWORD")
    if not user or not password:
        sys.exit("Set GAF_WP_USER and GAF_WP_APP_PASSWORD first.")
    base = os.environ.get("GAF_WP_URL", "https://genaiflex.com").rstrip("/")
    auth = base64.b64encode(f"{user}:{password}".encode()).decode()
    backups = ROOT / "backups"
    backups.mkdir(exist_ok=True)

    for path in files:
        page = json.loads(path.read_text(encoding="utf-8"))
        slug = page["slug"]
        found = request("GET", f"{base}/wp-json/wp/v2/ai_tool?slug={slug}&context=edit&status=any", auth)
        if len(found) != 1:
            print(f"{slug}: expected 1 post, found {len(found)}; skipped")
            continue
        post = found[0]
        meta = {k: page.get(k, "") for k in META_FIELDS}
        meta["gaf_seo_title"] = page["seo_title"]
        meta["gaf_seo_description"] = page["seo_description"]
        body = {"excerpt": page["excerpt"], "content": page["content_html"], "meta": meta}

        changed = [k for k, v in meta.items() if (post.get("meta") or {}).get(k, "") != v]
        print(f"{slug} (post {post['id']}): {len(changed)} fields change: {', '.join(changed) or 'none'}; excerpt and overview replaced")
        if not apply:
            continue
        stamp = datetime.datetime.now().strftime("%Y%m%d-%H%M%S")
        (backups / f"{slug}-{stamp}.json").write_text(json.dumps({
            "id": post["id"], "excerpt": post["excerpt"].get("raw"), "content": post["content"].get("raw"),
            "meta": post.get("meta"),
        }, ensure_ascii=False, indent=1), encoding="utf-8")
        try:
            request("POST", f"{base}/wp-json/wp/v2/ai_tool/{post['id']}", auth, body)
            print(f"  updated: {base}/ai-tools/{slug}/")
        except urllib.error.HTTPError as err:
            print(f"  FAILED {err.code}: {err.read()[:300]!r}")


if __name__ == "__main__":
    main()
