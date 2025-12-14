# Database Setup Guide

## Current Setup: SQLite (Default)

The application currently uses **SQLite**, which is a file-based database. **No setup is required** - it works automatically!

- Database file location: `data/analyses.db`
- Automatically created on first use
- No MySQL/phpMyAdmin needed

## Option: Switch to MySQL/phpMyAdmin

If you prefer to use MySQL (which you can manage via phpMyAdmin), follow these steps:

### Step 1: Create Database in phpMyAdmin

1. Open phpMyAdmin (usually at `http://localhost/phpmyadmin`)
2. Click "New" to create a new database
3. Name it: `sentiment_analyzer`
4. Choose collation: `utf8mb4_unicode_ci`
5. Click "Create"

### Step 2: Update Code to Use MySQL

1. Open `public/submit.php`
   - Comment out: `require_once __DIR__ . '/../src/Database.php';`
   - Uncomment: `require_once __DIR__ . '/../src/DatabaseMySQL.php';`
   - Comment out: `use App\Database;`
   - Uncomment: `use App\DatabaseMySQL;`
   - Change: `new Database()` to `new DatabaseMySQL()`

2. Open `public/admin.php`
   - Make the same changes as above

### Step 3: Configure Database Credentials (if needed)

If your MySQL credentials are different from the defaults, edit `src/DatabaseMySQL.php`:

```php
$this->host = 'localhost';        // Your MySQL host
$this->dbname = 'sentiment_analyzer'; // Database name
$this->username = 'root';          // Your MySQL username
$this->password = '';              // Your MySQL password
```

### Step 4: Test

1. Submit a sentiment analysis on the homepage
2. Check phpMyAdmin - you should see the `analyses` table with data

## Which Should I Use?

- **SQLite (Current)**: 
  - ✅ No setup needed
  - ✅ Works immediately
  - ✅ Good for development and small projects
  - ❌ Not accessible via phpMyAdmin

- **MySQL**:
  - ✅ Accessible via phpMyAdmin
  - ✅ Better for production
  - ✅ Can handle more concurrent users
  - ❌ Requires MySQL setup
  - ❌ Requires database creation

**Recommendation**: Stick with SQLite unless you specifically need MySQL features or phpMyAdmin access.

