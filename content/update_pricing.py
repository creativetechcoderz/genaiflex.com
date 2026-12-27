"""Update only the price fields of existing tool pages from pricing-updates.json.

    python -I content/update_pricing.py            # dry run: shows what would change
    python -I content/update_pricing.py --apply    # writes the changes

Login comes from GAF_WP_USER / GAF_WP_APP_PASSWORD (env or Windows user environment),
as for import_tools.py. Old values are saved to content/backups/ first.
"""
import datetime
import json
import pathlib
import sys
import urllib.error

ROOT = pathlib.Path(__file__).resolve().parent
sys.path.insert(0, str(ROOT))  # python -I leaves the script folder off the path
from import_tools import Api, env  # noqa: E402
FIELDS = ["pricing_plans", "pricing_detail", "pricing_source", "pricing_checked"]


def main():
    sys.stdout.reconfigure(encoding="utf-8")
    apply = "--apply" in sys.argv
    data = json.loads((ROOT / "pricing-updates.json").read_text(encoding="utf-8"))
    user, password = env("GAF_WP_USER"), env("GAF_WP_APP_PASSWORD")
    if not user or not password:
        sys.exit("Set GAF_WP_USER and GAF_WP_APP_PASSWORD first.")
    api = Api(env("GAF_WP_URL") or "https://genaiflex.com", user, password)
    backups = {}
    for slug, new in data["tools"].items():
        new = dict(new, pricing_checked=data["checked"])
        found = api.call("GET", f"/ai_tool?slug={slug}&context=edit&status=publish,draft,private&_fields=id,meta")
        if len(found) != 1:
            print(f"{slug}: {len(found)} matches; skipped")
            continue
        post = found[0]
        old = {k: post["meta"].get(k, "") for k in FIELDS}
        changes = {k: new[k] for k in FIELDS if new.get(k) is not None and new[k] != old[k]}
        if not changes:
            print(f"{slug}: already up to date")
            continue
        if not apply:
            print(f"{slug}: would update {', '.join(changes)}")
            continue
        backups[slug] = {"id": post["id"], "meta": old}
        try:
            api.call("POST", f"/ai_tool/{post['id']}", {"meta": changes})
            print(f"{slug}: updated {', '.join(changes)}")
        except urllib.error.HTTPError as err:
            print(f"{slug}: failed ({err.code} {err.read()[:200]!r})")
    if backups:
        out = ROOT / "backups" / f"pricing-{datetime.datetime.now():%Y%m%d-%H%M%S}.json"
        out.parent.mkdir(exist_ok=True)
        out.write_text(json.dumps(backups, ensure_ascii=False, indent=1), encoding="utf-8")
        print("Backup:", out)


if __name__ == "__main__":
    main()
