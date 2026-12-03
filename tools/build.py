#!/usr/bin/env python3
"""Build the installable WordPress plugin with Python 3's standard library."""
from pathlib import Path
import hashlib
import sys
import zipfile

root = Path(__file__).resolve().parents[1]
def build_component(folder, slug):
    source = root / folder / slug
    destination = root / 'dist' / (slug + '.zip')
    destination.parent.mkdir(exist_ok=True)
    with zipfile.ZipFile(destination, 'w') as archive:
        for path in sorted(source.rglob('*')):
            if path.is_file():
                entry = zipfile.ZipInfo(path.relative_to(source.parent).as_posix(), (2026, 12, 3, 0, 0, 0))
                entry.external_attr = 0o100644 << 16
                archive.writestr(entry, path.read_bytes(), compress_type=zipfile.ZIP_DEFLATED, compresslevel=9)
    print(hashlib.sha256(destination.read_bytes()).hexdigest(), destination.name)


build_component("plugin", "oca-community")
build_component("theme", "oca-community-theme")
