# BoxMatrix Web Archive

Zensical-based presentation for a locally stored web archive of boxmatrix.info.
The archive itself is intentionally not downloaded by this repository.

## Development

```bash
python3 -m venv .venv
source .venv/bin/activate
pip install -r zensical.txt
zensical serve
```

Build the deployable static site with:

```bash
zensical build --clean
```

The generated site is written to `site/`. Pushes to `main` are deployed to GitHub Pages
through `.github/workflows/gh_page.yml`.

The GitHub Actions build uses the Python installation provided by `ubuntu-slim` and caches
Pip packages with `actions/cache` based on `zensical.txt`. The workflow can also be started
manually with `workflow_dispatch`.

> [!NOTE]
> The build is fully local and does not download a website automatically.
> The archive is created separately and then copied into the documentation area.

## Adding the archive

Place the separately created copy of boxmatrix.info in its own documentation
subdirectory. The archive entry point must be available there as `index.html`.
The build does not download a website or modify the archived files.

## Features

- Modern Zensical theme
- Responsive header, navigation tabs, sidebars, breadcrumbs, footer and back-to-top button
- Dismissible announcement bar linking to the archived website
- Client-side search for the Markdown project pages
- Static delivery of the unchanged BoxMatrix archive

## File structure

- The project configuration defines the Zensical site and its navigation.
- The documentation area contains the landing page and the separately downloaded archive.
- Theme overrides provide the announcement bar and visual customizations.
- The dependency file pins the Zensical version.
- GitHub Actions build and deploy the site to GitHub Pages.

## Rights and licensing

The [LICENSE](./LICENSE) is a general rights notice for the archived
third-party copy. It does not grant a blanket license for archived content;
that content remains subject to its respective rights holders and licensing
terms.
