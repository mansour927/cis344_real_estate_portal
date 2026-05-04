# Real Estate Agency Portal
**CIS344 Final Project — Professor Yanilda Peralta Ramos — Spring 2026**

---

## Setup Instructions

### 1. Requirements
- XAMPP (Mac/Windows) with PHP 8.0+ and MySQL

### 2. Import the Database
Open **phpMyAdmin**, click **Import**, select:
```
sql/real_estate_portal.sql
```
Or via terminal:
```bash
mysql -u root -p < sql/real_estate_portal.sql
```

### 3. Configure Database Connection
Open `config/config.php` — defaults are set for XAMPP:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'real_estate_portal_db');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### 4. Place Files in XAMPP
Copy the project folder to:
```
/Applications/XAMPP/htdocs/real-estate-portal/
```

### 5. Run
Visit: `http://localhost/real-estate-portal/`

---

## Demo Accounts
All accounts use password: **`password`**

| Username     | Role   |
|-------------|--------|
| agent_maria | Agent  |
| buyer_james | Buyer  |
| renter_lisa | Renter |

---

## File Structure
```
real-estate-portal/
├── config/
│   └── config.php               # DB credentials and session start
├── classes/
│   ├── Database.php             # PDO connection class
│   └── RealEstateDatabase.php   # All database methods
├── includes/
│   ├── auth.php                 # requireLogin() and requireRole()
│   ├── header.php               # Site header and nav
│   └── footer.php               # Site footer
├── assets/
│   └── style.css                # Stylesheet
├── sql/
│   └── real_estate_portal.sql   # Full database setup script
├── index.php                    # Homepage
├── login.php                    # Login (password_verify)
├── register.php                 # Registration (password_hash)
├── logout.php                   # Session destroy
├── dashboard.php                # Role-based user dashboard
├── properties.php               # Browse listings with city filter
├── property_details.php         # Single property view
├── add_property.php             # Agent: add new listing
├── submit_inquiry.php           # Buyer/Renter: submit inquiry
└── favorites.php                # Buyer/Renter: saved properties
```

---

## Database Design

| Table | Purpose |
|---|---|
| Users | All portal users (agents, buyers, renters) |
| Properties | Property listings with FK to agent |
| Inquiries | Messages from buyers/renters about properties |
| Transactions | Completed sales and rentals |
| Favorites | Properties saved by buyers/renters |

**View:** `PropertyListingView` — joins Properties + Users for display  
**Stored Procedures:** `AddOrUpdateUser`, `ProcessTransaction`  
**Trigger:** `AfterTransactionInsert` — auto-updates property status on transaction insert
