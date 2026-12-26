# BoxMatrix Web Archive

A locally stored, static snapshot of **boxmatrix.info**, published with
GitHub Pages. The downloaded archive is kept separate from the presentation
layer.

## Repository structure

- `boxmatrix.info/` contains the original downloaded website archive.
- `archive-override/archive-override.css` contains the additional visual
  styling for the published archive and the project landing page.
- `.github/scripts/inject_archive_override.py` adds the stylesheet link and
  repairs root-relative local asset paths in the temporary publishing copy.
- `.github/workflows/pages.yml` builds and deploys the site with GitHub
  Actions.
- `index.html` is the English-language project landing page, served as plain HTML.
- `_config.yml` configures Jekyll and excludes source-only directories from
  its initial output.

## How publishing works

GitHub Actions builds the landing page with Jekyll. It then copies
`boxmatrix.info/` into the generated `_site/boxmatrix.info/` directory and
copies the override stylesheet into `_site/archive-override/`.

The injection script adds a relative stylesheet link to each HTML file in
that temporary copy. It also repairs root-relative local asset references in
HTML, CSS, and JavaScript, including MediaWiki's high-resolution `/w/images/`
`srcset` URLs. The references are rewritten relative to each page so they work
under the repository subpath on GitHub Pages. The original source files in
`boxmatrix.info/` are never rewritten or deleted.

The original BoxMatrix CSS and JavaScript remain available. The override is
loaded after the archived stylesheets so its presentation rules take
precedence where they overlap. The landing page also uses the same stylesheet
for a consistent visual design.

## Local preview

To preview the landing page with Jekyll, install Ruby and Bundler:

```bash
gem install jekyll bundler
jekyll serve
```

The archive overlay is applied by the GitHub Actions publishing workflow.
To test it locally, build the Jekyll site, copy the archive and stylesheet
into the build output, and run the injection script against that copied
archive directory only. Never run the injection script against the source
`boxmatrix.info/` directory.

## Adding or updating the archive

1. Create a fresh Wayback copy separately, for example with
   [wayback-machine-downloader](https://pypi.org/project/wayback-machine-downloader/).
2. Replace the contents of `boxmatrix.info/` with the downloaded files.
3. Make sure that `boxmatrix.info/index.html` exists.
4. Commit and push the changes to `main`.

The next Pages build automatically reapplies the presentation overlay.

## Rights and licensing

The [LICENSE](./LICENSE) is a general rights notice for the archived
third-party copy. It does not grant a blanket license for archived content;
that content remains subject to its respective rights holders and licensing
terms.
