#!/usr/bin/env python3
"""Verify the release manifest and expand the upstream source into a new directory."""
import argparse
import hashlib
from pathlib import Path, PurePosixPath
import shutil
import zipfile

parser = argparse.ArgumentParser(description=__doc__)
parser.add_argument("destination", type=Path, help="New or empty destination directory")
args = parser.parse_args()
target = args.destination.resolve()
root = Path(__file__).resolve().parents[1]
if target.exists() and (not target.is_dir() or any(target.iterdir())):
    parser.error("Choose a new or empty destination")
manifest = {}
for entry in (root / "SHA256SUMS").read_text().splitlines():
    digest, name = entry.split("  ", 1)
    manifest[name] = digest
archives = sorted((root / "source").glob("*.zip"))
if not archives:
    parser.error("Missing source archives")
for archive in archives:
    if hashlib.sha256(archive.read_bytes()).hexdigest() != manifest.get("source/" + archive.name):
        parser.error("Checksum mismatch for " + archive.name)
target.mkdir(parents=True, exist_ok=True)
count = 0
for archive in archives:
    with zipfile.ZipFile(archive) as handle:
        for entry in handle.infolist():
            name = PurePosixPath(entry.filename)
            if name.is_absolute() or ".." in name.parts or "\\" in entry.filename or name.parts[0] not in {"theme", "plugins", "overrides"}:
                parser.error("Unexpected path in " + archive.name)
            path = target.joinpath(*name.parts)
            path.parent.mkdir(parents=True, exist_ok=True)
            with handle.open(entry) as source, path.open("xb") as dest:
                shutil.copyfileobj(source, dest)
            count += 1
print(f"Extracted {count} source files to {target}")
