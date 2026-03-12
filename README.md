# Ledger – Deployment Guide


## What's included

| File        | Purpose                                              |
|-------------|------------------------------------------------------|
| index.html  | The full app — no build step, runs in any browser    |
| api.php     | PHP backend — reads/writes data.json on the server   |
| data.json   | Created automatically on first save                  |

---

## Deployment steps

### 1. Upload files
Upload **index.html** and **api.php** to the same folder on your web server
(e.g. `public_html/ledger/` or `www/ledger/`).

### 2. Set folder permissions
The folder where api.php lives must be writable by the web server so it can
create and update data.json:

```bash
chmod 755 /path/to/ledger/          # folder
chmod 644 /path/to/ledger/api.php   # php file
# data.json will be created automatically with correct permissions
```

If data.json already exists:
```bash
chmod 644 /path/to/ledger/data.json
```

### 3. Open the app
Visit `https://yourdomain.com/ledger/` in your browser. That's it.

---

## Security recommendations

Since this is a personal app, you should protect it with a password.
The easiest way on Apache is an `.htaccess` file:

**Create `/path/to/ledger/.htaccess`:**
```apache
AuthType Basic
AuthName "Ledger"
AuthUserFile /path/to/ledger/.htpasswd
Require valid-user
```

**Create the password file** (run this on your server or locally):
```bash
htpasswd -c /path/to/ledger/.htpasswd yourUsername
# Enter your password when prompted
```

This will prompt for a username/password whenever anyone visits the folder.

---

## How data is stored

All data is saved in **data.json** in the same folder as api.php.
The file contains categories, entries, and person names as a single JSON object.

You can back it up at any time by downloading data.json, or use the
**↓ Download** button in the app's History tab to export a human-readable copy.

---

## Troubleshooting

| Symptom                        | Likely cause & fix                                              |
|--------------------------------|-----------------------------------------------------------------|
| Data doesn't save              | Folder not writable — run `chmod 755` on the ledger folder     |
| Blank page                     | Check browser console; confirm index.html and api.php are uploaded |
| "Failed to fetch" error        | api.php missing or PHP not enabled on your host                |
| Data resets on reload          | api.php can't write data.json — check folder permissions       |
