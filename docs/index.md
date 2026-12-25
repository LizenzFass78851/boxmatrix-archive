---
hide:
  - toc
---

# BoxMatrix Web Archive

Welcome to the locally stored web archive of **boxmatrix.info**.

!!! warning "Archive status"
    This project contains a downloaded copy of boxmatrix.info. Zensical does
    not modify the archived files. Content, links, and functionality may depend
    on the state of the original website at the time of capture.

!!! info "Archive not included yet"
    Place the copy created with `wayback-machine-downloader` in
    `docs/boxmatrix.info/`. The download is intentionally not part of this
    project and is never started automatically by the build.

## Open the archive

[Open the archived BoxMatrix website](boxmatrix.info/index.html){ .md-button .md-button--primary }

The Zensical navigation, search, and notices belong to the project landing
page. The web archive remains an unchanged static copy and is served directly
from its archive directory.

## Local preview

```bash
python3 -m venv .venv
source .venv/bin/activate
pip install -r zensical.txt
zensical serve
```

The project landing page is then available at the address printed by Zensical.
The archive is available at `/boxmatrix.info/index.html`.

## Adding the archive

1. Create the Wayback copy separately.
2. Copy its contents to `docs/boxmatrix.info/`.
3. Make sure that `docs/boxmatrix.info/index.html` exists.
4. Build or publish the site with Zensical.

The archive is not included in Zensical's search because it consists of static
HTML, CSS, JavaScript, and asset files. The search indexes the Markdown pages
of this project.
