---
layout: default
title: BoxMatrix Web Archive
---

# BoxMatrix Web Archive

Welcome to the locally stored web archive of **boxmatrix.info**.

## Archive status

This repository contains a downloaded copy of boxmatrix.info. The archived
website files are kept as a static copy and are not modified by the publishing
process. Content, links, and functionality may depend on the state of the
original website at the time of capture.

## Open the archive

[Open the archived BoxMatrix website](boxmatrix.info/index.html)

## Adding the archive

The archive is stored in `boxmatrix.info/` at the repository root.

To replace or update it:

1. Create a copy of the website separately, for example with
   `wayback-machine-downloader`.
2. Copy the downloaded files into `boxmatrix.info/`.
3. Make sure that `boxmatrix.info/index.html` exists.
4. Commit and push the changes to the `main` branch.

GitHub Pages publishes the repository's configured Pages source. The archive
is served from `boxmatrix.info/` as static files; no website download is
started during publishing.

## About this archive

The archive is a separate, locally stored copy of the original website.
Its HTML, CSS, JavaScript, images, and other assets are delivered as static
files. The landing page is a simple Markdown page rendered by GitHub Pages.
