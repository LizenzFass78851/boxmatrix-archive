# BoxMatrix Web Archive

A static, locally stored web archive of **boxmatrix.info**, published with
GitHub Pages. The archive is stored directly in the repository and is not
downloaded or modified during publishing.

## Development

The landing page is written in Markdown and rendered by GitHub Pages using
Jekyll. No local Python environment, theme package, or separate site
generator setup is required to edit the content.

To preview the site locally, install Ruby and Bundler, then use Jekyll:

```bash
gem install jekyll bundler
jekyll serve
```

The preview is available at the local address printed by Jekyll. The archived
website is available at `/boxmatrix.info/index.html`.

## Publishing

GitHub Pages publishes the repository's configured Pages source. The landing
page is rendered from `index.md`; the archived website is served as static
files from `boxmatrix.info/`. The publishing process does not download the
website or alter the archived files.

## Adding or updating the archive

1. Create the Wayback copy separately, for example with
   [wayback-machine-downloader](https://pypi.org/project/wayback-machine-downloader/).
2. Copy the downloaded website files into `boxmatrix.info/` at the repository
   root.
3. Make sure that `boxmatrix.info/index.html` exists.
4. Commit and push the changes to `main`.

## File structure

- `index.md` is the project landing page.
- `boxmatrix.info/` contains the separately downloaded website archive,
  including its `index.html`, assets, and subdirectories.

## Rights and licensing

The [LICENSE](./LICENSE) is a general rights notice for the archived
third-party copy. It does not grant a blanket license for archived content;
that content remains subject to its respective rights holders and licensing
terms.
