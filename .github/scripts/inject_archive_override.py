#!/usr/bin/env python3
"""Inject the presentation stylesheet and repair root-relative archive URLs.

All modifications are made only in the temporary build copy. The source
boxmatrix.info/ directory in the repository must never be passed to this script.
"""

from __future__ import annotations

import argparse
import os
import re
from pathlib import Path
from urllib.parse import quote, unquote, urlsplit, urlunsplit


MARKER = b'data-archive-override="true"'
HEAD_CLOSE = re.compile(rb"</head\s*>", re.IGNORECASE)
HTML_SUFFIXES = {".html", ".htm"}

# Keep the original markup intact while correcting local absolute paths such
# as /w/images/... that otherwise point to the GitHub Pages domain root.
SRCSET_ATTR = re.compile(
    r'(?P<prefix>\bsrcset\s*=\s*)(?P<quote>["\'])(?P<value>.*?)(?P=quote)',
    re.IGNORECASE | re.DOTALL,
)
URL_ATTR = re.compile(
    r'(?P<prefix>\b(?:href|src|poster|data|action|formaction|xlink:href)\s*=\s*)'
    r'(?P<quote>["\'])(?P<value>.*?)(?P=quote)',
    re.IGNORECASE | re.DOTALL,
)
QUOTED_ROOT_URL = re.compile(r'(?P<quote>["\'])(?P<url>/(?!/)[^"\']+)(?P=quote)')
CSS_URL = re.compile(
    r'url\(\s*(?P<quote>["\']?)(?P<url>/(?!/)[^)"\']+)(?P=quote)\s*\)',
    re.IGNORECASE,
)


def local_relative_url(raw_url: str, source_file: Path, archive_dir: Path) -> str:
    """Map a root-relative URL to the matching file in this local archive."""
    raw_url = raw_url.strip()
    if not raw_url or raw_url.startswith("//"):
        return raw_url

    parts = urlsplit(raw_url)
    if parts.scheme or parts.netloc or not parts.path.startswith("/"):
        return raw_url

    archive_path = (archive_dir / unquote(parts.path).lstrip("/")).resolve()
    try:
        archive_path.relative_to(archive_dir)
    except ValueError:
        return raw_url

    if not archive_path.exists():
        return raw_url

    relative = os.path.relpath(archive_path, start=source_file.parent).replace(os.sep, "/")
    if archive_path.is_dir():
        relative = relative.rstrip("/") + "/"
    elif not relative.startswith("."):
        relative = "./" + relative

    # Preserve common URL punctuation (including MediaWiki namespace colons).
    encoded = quote(relative, safe="/:@!$&'()*+,;=-._~%")
    return urlunsplit(("", "", encoded, parts.query, parts.fragment))


def rewrite_srcset(value: str, source_file: Path, archive_dir: Path) -> tuple[str, int]:
    """Rewrite each URL candidate in a srcset attribute, keeping descriptors."""
    # A data URI may contain commas; do not split such a srcset incorrectly.
    if value.lstrip().lower().startswith("data:"):
        return value, 0

    rewritten = []
    count = 0
    for candidate in value.split(","):
        match = re.match(r"(?P<space>\s*)(?P<url>\S+)(?P<tail>.*)", candidate, re.DOTALL)
        if not match:
            rewritten.append(candidate)
            continue
        new_url = local_relative_url(match.group("url"), source_file, archive_dir)
        if new_url != match.group("url"):
            count += 1
        rewritten.append(match.group("space") + new_url + match.group("tail"))
    return ",".join(rewritten), count


def rewrite_references(content: str, source_file: Path, archive_dir: Path) -> tuple[str, int]:
    """Fix absolute local references in HTML, CSS, and inline scripts."""
    count = 0

    def srcset_sub(match: re.Match[str]) -> str:
        nonlocal count
        value, changed = rewrite_srcset(match.group("value"), source_file, archive_dir)
        count += changed
        return match.group("prefix") + match.group("quote") + value + match.group("quote")

    content = SRCSET_ATTR.sub(srcset_sub, content)

    def attr_sub(match: re.Match[str]) -> str:
        nonlocal count
        old_url = match.group("value")
        new_url = local_relative_url(old_url, source_file, archive_dir)
        if new_url != old_url:
            count += 1
        return match.group("prefix") + match.group("quote") + new_url + match.group("quote")

    content = URL_ATTR.sub(attr_sub, content)

    def quoted_sub(match: re.Match[str]) -> str:
        nonlocal count
        old_url = match.group("url")
        new_url = local_relative_url(old_url, source_file, archive_dir)
        if new_url != old_url:
            count += 1
        return match.group("quote") + new_url + match.group("quote")

    content = QUOTED_ROOT_URL.sub(quoted_sub, content)

    def css_sub(match: re.Match[str]) -> str:
        nonlocal count
        old_url = match.group("url")
        new_url = local_relative_url(old_url, source_file, archive_dir)
        if new_url != old_url:
            count += 1
        return "url(" + match.group("quote") + new_url + match.group("quote") + ")"

    content = CSS_URL.sub(css_sub, content)
    return content, count


def main() -> int:
    parser = argparse.ArgumentParser()
    parser.add_argument("--archive-dir", required=True, type=Path)
    parser.add_argument("--stylesheet", required=True, type=Path)
    args = parser.parse_args()

    archive_dir = args.archive_dir.resolve()
    stylesheet = args.stylesheet.resolve()

    if not archive_dir.is_dir():
        parser.error(f"archive directory does not exist: {archive_dir}")
    if not stylesheet.is_file():
        parser.error(f"stylesheet does not exist: {stylesheet}")

    rewritten_references = 0
    processed_assets = 0
    inserted = 0
    already_present = 0
    without_head = 0

    for asset_file in sorted(archive_dir.rglob("*")):
        if not asset_file.is_file():
            continue

        suffix = asset_file.suffix.lower()
        if suffix in HTML_SUFFIXES or suffix in {".css", ".js"}:
            raw_content = asset_file.read_bytes()
            # surrogateescape ensures unusual legacy bytes survive unchanged.
            content = raw_content.decode("utf-8", errors="surrogateescape")
            content, changed = rewrite_references(content, asset_file, archive_dir)
            rewritten_references += changed
            processed_assets += 1

            encoded_content = content.encode("utf-8", errors="surrogateescape")
            if suffix in HTML_SUFFIXES:
                if MARKER in encoded_content:
                    already_present += 1
                else:
                    match = HEAD_CLOSE.search(encoded_content)
                    if match is None:
                        without_head += 1
                    else:
                        href = os.path.relpath(stylesheet, start=asset_file.parent).replace(os.sep, "/")
                        link = (
                            f'<link rel="stylesheet" href="{href}" '
                            'type="text/css" data-archive-override="true" />'
                        ).encode("ascii")
                        encoded_content = (
                            encoded_content[:match.start()]
                            + b"\n" + link + b"\n"
                            + encoded_content[match.start():]
                        )
                        inserted += 1

            if encoded_content != raw_content:
                asset_file.write_bytes(encoded_content)

    print(
        f"Archive overlay: {inserted} HTML files linked; "
        f"{already_present} already linked; {without_head} without </head>; "
        f"{rewritten_references} root-relative local references repaired across "
        f"{processed_assets} HTML/CSS/JS files."
    )

    if processed_assets == 0:
        raise SystemExit("No HTML, CSS, or JavaScript files found in the copied archive.")

    return 0


if __name__ == "__main__":
    raise SystemExit(main())
