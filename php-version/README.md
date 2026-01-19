# Student Connect Portal - PHP Version

A student portal application converted from Node.js/React to PHP with MySQL database. This application allows students to log in and view their academic profile.

## Directory Structure

```
php-version/
├── config/
│   ├── config.php          # Application configuration
│   ├── database.php        # Database connection class
│   └── session.php         # Session management
├── api/
│   ├── auth.php           # Authentication endpoints (login, logout)
│   └── profile.php        # Student profile endpoints
├── assets/
│   ├── css/
│   │   └── style.css      # Stylesheet
│   └── js/
│       └── app.js         # Client-side JavaScript
├── database.sql           # Database schema and sample data
├── index.php              # Login page
└── profile.php            # Student profile page
```

## Features

- **User Authentication**: Login with username and password
- **Session Management**: Secure session handling with timeout
- **Student Profiles**: View complete student information
- **Academic Information**: Display program, department, semester, and grades
- **Subject Enrollment**: List of enrolled subjects with codes and credits
- **Responsive Design**: Mobile-friendly UI

## Prerequisites

Before you begin, ensure you have:

1. **PHP 7.4 or higher** - [Download](https://www.php.net/downloads)
2. **MySQL Server** - [Download](https://www.mysql.com/downloads/) or use MariaDB
3. **Apache/Nginx or PHP Built-in Server**

## Installation & Setup

### Step 1: Set Up Database

1. **Open MySQL Command Line** or MySQL Workbench/PHPMyAdmin

2. **Import the database schema**:
   ```bash
   mysql -u root -p < database.sql
   ```
   
   Or if you're using PHPMyAdmin:
   - Go to Import tab
   - Select `database.sql` file
   - Click Import

3. **Verify database creation**:
   ```sql
   USE student_connect_portal;
   SHOW TABLES;
   ```

### Step 2: Configure Database Connection

Edit `config/config.php` and update these values if needed:

```php
define('DB_HOST', 'localhost');    // MySQL host
define('DB_USER', 'root');         // MySQL username
define('DB_PASS', '');             // MySQL password (default empty)
define('DB_NAME', 'student_connect_portal');
define('DB_PORT', 3306);           // MySQL port
```

### Step 3: Run the Application

#### Option A: Using PHP Built-in Server (Recommended for Development)

```bash
cd c:\Users\HP\OneDrive\Desktop\Student-Connect-Portal\php-version
php -S localhost:8000
```

Then open your browser and navigate to: **http://localhost:8000**

#### Option B: Using Apache/Nginx

1. Copy the `php-version` folder to your web root:
   - Apache: `C:\xampp\htdocs\` (Windows XAMPP)
   - Nginx: Configure in your nginx config

2. Access via: `http://localhost/php-version/`

## Login Credentials

The database comes with a default test user:

- **Username**: `ishfaq.wani`
- **Password**: `password123`

## API Endpoints

### Authentication

**POST** `/api/auth.php?action=login`
```json
{
  "username": "ishfaq.wani",
  "password": "password123"
}
```

**POST** `/api/auth.php?action=logout`
- Destroys the user session

**GET** `/api/auth.php?action=check-session`
- Checks if user is currently logged in

### Student Profile

**GET** `/api/profile.php`
- Requires active session
- Returns complete student profile with subjects

## Database Schema

### Users Table
```sql
- id (UUID, Primary Key)
- username (Unique)
- password (SHA256 hashed)
- email
- created_at
- updated_at
```

### Students Table
```sql
- id (UUID, Primary Key)
- user_id (Foreign Key to users)
- registration_number (Unique)
- name, father_name, mother_name
- date_of_birth, gender, category, blood_group
- phone, address
- programme, department, semester, batch
- enrollment_year, roll_number
- cgpa, attendance
- created_at, updated_at
```

### Student Subjects Table
```sql
- id (UUID, Primary Key)
- student_id (Foreign Key to students)
- subject_name
- subject_code
- credits
- created_at
```

## Adding More Users

To add new students to the database:

1. Insert user:
```sql
INSERT INTO users (username, password, email) VALUES 
('new.student', SHA2('password123', 256), 'new@student.edu.in');
```

2. Get the user_id:
```sql
SELECT id FROM users WHERE username = 'new.student';
```

3. Insert student profile:
```sql
INSERT INTO students (user_id, registration_number, name, ...) VALUES 
('user-uuid-here', 'REG-12345', 'Student Name', ...);
```

4. Add subjects:
```sql
INSERT INTO student_subjects (student_id, subject_name, subject_code, credits) VALUES 
('student-uuid-here', 'Subject Name', 'CODE-101', 4);
```

## Features Implemented

✅ User Authentication (Login/Logout)  
✅ Session Management with Auto-timeout  
✅ Student Profile Display  
✅ Academic Information  
✅ Subject Enrollment Display  
✅ Responsive Design  
✅ Error Handling  
✅ CSRF Protection (Session-based)  
✅ Password Hashing (SHA256)  
✅ Database Connection Pooling  

## Security Notes

1. **Production Deployment**:
   - Change default database password
   - Use HTTPS
   - Enable PHP error logging
   - Disable `display_errors`
   - Use prepared statements (already implemented)
   - Add CSRF tokens to forms

2. **Database Security**:
   - Create dedicated database user with limited permissions
   - Use strong passwords
   - Regular backups
   - Enable SSL for database connections

3. **Application Security**:
   - All queries use prepared statements
   - Password hashed with SHA256
   - Session timeout enabled
   - Input validation on both client and server

## Troubleshooting

### Issue: "Connection failed: php_network_getaddresses"
- **Solution**: Ensure MySQL server is running
  ```bash
  # Windows
  net start MySQL80
  
  # Or use Services.msc to start MySQL
  ```

### Issue: "Access denied for user 'root'@'localhost'"
- **Solution**: Update `config/config.php` with correct credentials

### Issue: "database not found"
- **Solution**: Run `database.sql` to create the database:
  ```bash
  mysql -u root -p < database.sql
  ```

### Issue: "Session not working"
- **Solution**: Ensure PHP is configured correctly
  - Check `php.ini` for session.save_path
  - Verify permissions on session directory

## Performance Optimization

- Database queries use prepared statements
- Session caching enabled
- CSS and JS are minified in production
- Image lazy loading on profile page

## Future Enhancements

- [ ] Password reset functionality
- [ ] User profile editing
- [ ] Grade management
- [ ] Attendance tracking
- [ ] Email notifications
- [ ] Two-factor authentication
- [ ] Audit logging
- [ ] Admin dashboard
- [ ] File upload (documents/certificates)

## Support

For issues or questions:

1. Check the troubleshooting section above
2. Verify all configuration settings
3. Check browser console for JavaScript errors
4. Review PHP error logs

## License

This project is licensed under the MIT License.

## Author

Student Connect Portal - PHP Version
Created January 2026

---

**Note**: This is a development version. For production use, implement additional security measures and optimize database queries.
