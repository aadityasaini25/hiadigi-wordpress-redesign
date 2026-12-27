# HiaDigi website redesign

Everything needed to run the site locally is in this repo: WordPress, the SQLite
database, uploads, plugins, the theme, and a portable PHP (Apple Silicon Macs).

## Set up on a new Mac

1. Install git if needed: `xcode-select --install`
2. Clone the repo (it is private, so sign in to GitHub first) and start the site:

   ```sh
   git clone https://github.com/mayankxsoni/hiadigi-wordpress-redesign.git
   cd hiadigi-wordpress-redesign
   ./bin/serve
   ```

3. Open http://localhost:8088 (keep port 8088: the database stores this address).

The WordPress admin is at http://localhost:8088/wp-admin/, with the same login as before.
On an Intel Mac, replace `.tools/php/php` with an Intel build of PHP that has SQLite.

## Folders

- `hiadigi-theme/`: the theme source (WordPress links to this folder)
- `wordpress/`: local WordPress, including database and uploads
- `docs/`: discovery, final report, QA and SEO files
- `migration/`: page conversion and import scripts
- `dist/`: theme zip, static preview site and the previous version
- `bin/`: `serve` (local server) and `wp` (WP-CLI)
- `tools/`: QA and screenshot scripts

Keep this repo private: it contains the local database and `wp-config.php`.
Stop the local server before committing, so that the database file is complete.
