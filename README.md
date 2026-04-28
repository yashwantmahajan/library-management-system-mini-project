# Library Management System

A mini-project Library Management System built with **PHP**, **MySQL**, and **HTML/CSS**.

## Features

- 📚 **Book Management** — Add, view, and manage library books
- 👤 **Member Management** — Register and manage library members
- 📤 **Issue Books** — Issue books to members with due dates
- 📥 **Return Books** — Process book returns
- 💰 **Fine Management** — Automatically calculate fines for overdue books
- 📊 **Reports** — View issue/return records and fine reports

## Tech Stack

| Layer    | Technology        |
|----------|-------------------|
| Frontend | HTML, CSS, JavaScript |
| Backend  | PHP               |
| Database | MySQL             |

## Project Structure

```
Library Management System/
├── actions/            # Form action handlers
├── assets/
│   ├── css/            # Stylesheets
│   └── js/             # JavaScript files
├── config/             # Database configuration
├── database/           # SQL schema
├── index.php           # Dashboard
├── books.php           # Books list
├── add_book.php        # Add new book
├── members.php         # Members list
├── add_member.php      # Add new member
├── issue_book.php      # Issue a book
├── return_book.php     # Return a book
├── fines.php           # Fine management
└── reports.php         # Reports page
```

## Setup Instructions

1. **Clone the repository**
   ```bash
   git clone https://github.com/yashwantmahajan/library-management-system-mini-project.git
   ```

2. **Move to your web server's root directory** (e.g., `htdocs` for XAMPP)

3. **Import the database**
   - Open `phpMyAdmin`
   - Create a database (e.g., `library_db`)
   - Import the SQL file from the `database/` folder

4. **Configure the database connection**
   - Edit `config/db_config.php` with your database credentials

5. **Run the project**
   - Start Apache and MySQL via XAMPP/WAMP
   - Navigate to `http://localhost/Library Management System/`

## License

This project is for educational purposes.
