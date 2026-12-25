# BoxMatrix Web Archive

A static, locally stored web archive of **boxmatrix.info**, published with
GitHub Pages. The archive itself is downloaded separately and is not fetched
or modified by the build.

## Development

The landing page is written in Markdown and rendered by GitHub Pages using
Jekyll. No local Python environment, theme package, or site generator setup
is required to edit the content.

To preview the site locally, install Ruby and Bundler, then use Jekyll:

```bash
gem install jekyll bundler
cd docs
jekyll serve
```

The preview is available at the local address printed by Jekyll. The archived
website is available at `/boxmatrix.info/index.html`.

## Publishing

Pushes to the `main` branch that change `docs/**` or the Pages workflow
automatically build and deploy the contents of `docs/` to GitHub Pages.
The workflow can also be started manually with `workflow_dispatch`.

GitHub Actions uses Jekyll to render Markdown pages and copies the archived
website files as static assets. It does not download the website or alter
the archived files.

## Adding or updating the archive

1. Create the Wayback copy separately, for example with
   [wayback-machine-downloader](https://pypi.org/project/wayback-machine-downloader/).
2. Copy its contents into `docs/boxmatrix.info/`.
3. Make sure that `docs/boxmatrix.info/index.html` exists.
4. Commit and push the changes to `main`.

## File structure

- `docs/index.md` is the project landing page.
- `docs/boxmatrix.info/` contains the separately downloaded website archive.
- `.github/workflows/gh_page.yml` builds and deploys the site to GitHub Pages.
- `.github/dependabot.yml` keeps GitHub Actions dependencies up to date.

## Rights and licensing

The [LICENSE](./LICENSE) is a general rights notice for the archived
third-party copy. It does not grant a blanket license for archived content;
that content remains subject to its respective rights holders and licensing
terms.
