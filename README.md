# R1MC MIS — Car Pass Record Management System

A local, spreadsheet-styled web app for managing parking car pass records
(Control No., OR No., Employee ID/Name, Office/Department, Plate No., Model,
Color, Installation Date). Built with **PHP + MySQL**, no frameworks required.

## What's included
```
r1mc-carpass-system/
├── database/
│   └── car_pass_db.sql     ← run this to create the DB + all 358 records
├── assets/
│   ├── style.css            ← navy-blue theme matched to the R1MC MIS ID System
│   └── images/
│       ├── r1mc-logo.png    ← Region 1 Medical Center seal (used in the header)
│       └── hospital-bg.jpg  ← hospital building photo (used as the page background)
├── config.php               ← DB connection settings
├── index.php                 ← main record list (search, filter, sort)
├── add.php                    ← add new record
├── edit.php                   ← edit existing record
├── delete.php                 ← delete (with confirmation)
└── README.md
```

The database is pre-loaded with **358 real records** (Control No. 2025-001 through 2025-512) transcribed from the master car pass list. A few hundred fully-blank reserved control numbers (e.g. 2025-298 to 2025-332, 2025-394 to 2025-511) were left out of the import since they contain no data yet — add them anytime with **+ New Record**.

## Setup (Windows / Mac / Linux)

1. **Install a local server stack** if you don't have one already:
   - [XAMPP](https://www.apachefriends.org/) (recommended, has Apache + MySQL + PHP)
   - or WAMP / MAMP

2. **Copy the project folder** into your server's web root:
   - XAMPP: `C:\xampp\htdocs\r1mc-carpass-system` (Windows) or `/Applications/XAMPP/htdocs/r1mc-carpass-system` (Mac)

3. **Start Apache and MySQL** from the XAMPP Control Panel.

4. **Create the database:**
   - Open `http://localhost/phpmyadmin`
   - Click **Import** → choose `database/car_pass_db.sql` → **Go**
   - This creates the `car_pass_db` database, the `car_passes` table, and loads the 34 sample records.

5. **Check `config.php`** — the defaults (`localhost` / `root` / no password) match a fresh XAMPP install. Edit if your MySQL uses different credentials.

6. **Open the app:**
   `http://localhost/r1mc-carpass-system/index.php`

## Features

- **Spreadsheet-style table view** of all car pass records, sortable by any column (click column headers)
- **Search** by control no., employee name, plate no., employee ID, or OR no.
- **Filter** by Office/Department
- **Add / Edit / Delete** records with validation (Control No. must be unique, Employee Name required)
- Data stored in MySQL — persists across sessions, fully editable directly in phpMyAdmin too if needed

## Extending it later

- Add authentication (login) if multiple staff will use it
- Add CSV/Excel export
- Add a photo/upload field for the car pass sticker or ID
- Add pagination if the record count grows very large
