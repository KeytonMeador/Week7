# Video Game Store Lab

Files added:

- `index.php` - Upload form for a CSV file
- `upload.php` - Handles upload and saves to `data/games.csv`
- `view.php` - Reads `data/games.csv` and displays a table
- `includes/functions.php` - Helper functions: `esc_html`, `read_csv_rows`, `write_csv_rows`
- `data/games.csv` - Sample CSV with a few rows

How to run locally (requires PHP installed):

Open a terminal in this folder (`video_store_lab`) and run:

```powershell
php -S localhost:8000
```

Then open http://localhost:8000 in your browser.

If `php` is not available in your PATH, install PHP or use your web server (XAMPP, WAMP, IIS) and place this folder under the document root.
