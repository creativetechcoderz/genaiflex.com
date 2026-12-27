"""Combine reviewed tool pages into one file for Tools > Import Tool Pages in wp-admin.

Usage: python -I content/build_bundle.py [slug ...] [--exclude slug,slug]
Without slugs, every content/tools/*.json is included. Writes content/tool-pages-bundle.json.
"""
import datetime
import json
import pathlib
import sys

ROOT = pathlib.Path(__file__).resolve().parent
args = sys.argv[1:]
exclude = set()
if "--exclude" in args:
    i = args.index("--exclude")
    exclude = set(args[i + 1].split(","))
    del args[i:i + 2]
files = [ROOT / "tools" / f"{s}.json" for s in args] if args else sorted((ROOT / "tools").glob("*.json"))
tools = [json.loads(f.read_text(encoding="utf-8")) for f in files]
tools = [t for t in tools if t["slug"] not in exclude]
out = ROOT / "tool-pages-bundle.json"
out.write_text(json.dumps({"generated": datetime.datetime.now().isoformat(timespec="seconds"), "tools": tools}, ensure_ascii=False), encoding="utf-8")
print(f"{len(tools)} tools -> {out}")
print(", ".join(t["slug"] for t in tools))
