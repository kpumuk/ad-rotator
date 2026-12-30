# Ad Rotator

[![CI](https://github.com/kpumuk/ad-rotator/actions/workflows/ci.yml/badge.svg)](https://github.com/kpumuk/ad-rotator/actions/workflows/ci.yml)
[![WordPress Plug-In Version](https://img.shields.io/wordpress/plugin/v/ad-rotator.svg)](https://wordpress.org/plugins/ad-rotator/)

Ad Rotator is a WordPress widget that shows one randomly chosen piece of HTML from a list on every page load. Separate the pieces with `<!--more-->`. See [readme.txt](readme.txt) for the user documentation.

## Development

Tool versions are pinned with `mise`. The WordPress tests need a MySQL or MariaDB server.

```sh
mise trust
mise install
mise run bootstrap
mise run test
bin/install-wp-tests.sh ad_rotator_test root root localhost 7.2
mise run test-wp
mise run wp-start
```

`mise run test` runs the fast unit tests, which use stand-ins for WordPress. `mise run test-wp` runs the integration tests inside WordPress, using the copy that `bin/install-wp-tests.sh` downloads. `mise run wp-start` starts a local site with the plugin active at `http://localhost:8888`; log in as `admin` with the password `password`.

## Releases

Set the new version in the `adrotator.php` header and the `Stable tag` line of `readme.txt`, then push a plain Git tag such as `2.0.4` from `master`. The release workflow checks that the versions match, removes the files listed in [`.distignore`](.distignore), and publishes the rest to WordPress.org.

To check a tag without publishing it, run the Release workflow by hand and leave `perform_deploy` off, or run:

```sh
DRY_RUN=1 bin/release-wordpress-org.sh 2.0.4
```

The icons, banners, and screenshots for the plugin page live in [`.wordpress-org/assets`](.wordpress-org/assets/). When they change on `master`, the Sync WordPress.org Assets workflow publishes them to the SVN `assets/` directory without a release. The full-size originals in [`.wordpress-org/source`](.wordpress-org/source/) stay in Git only. To check a sync without publishing it, run:

```sh
DRY_RUN=1 bin/sync-wordpress-org-assets.sh
```

Publishing needs the `WPORG_USERNAME` and `WPORG_PASSWORD` secrets in the `wordpress-org` GitHub environment.
