<<<<<<< HEAD
# RMMC Library Management System - Database Setup Guide

## 🗄️ **Database Setup Instructions**

### **Step 1: Access phpMyAdmin**
1. Start **XAMPP Control Panel**
2. Start **Apache** and **MySQL** services
3. Open your web browser
4. Go to: `http://localhost/phpmyadmin`

### **Step 2: Create Database**
1. Click on **"New"** in the left sidebar
2. Enter database name: `rmmc_library`
3. Click **"Create"**

### **Step 3: Import Database Structure**
1. Click on the `rmmc_library` database
2. Click on **"Import"** tab
3. Click **"Choose File"** and select `database_setup.sql`
4. Click **"Go"** to import

### **Step 4: Verify Database Setup**
After import, you should see these tables:
- ✅ `users` - User accounts and profiles
- ✅ `books` - Library book catalog
- ✅ `borrowing_records` - Book borrowing history
- ✅ `messages` - User messages and notifications
- ✅ `book_reservations` - Book reservation system
- ✅ `fines` - Fine management

### **Step 5: Test the System**
1. Go to: `http://localhost/RMMC/0.0.php`
2. Try registering a new account
3. Login with test credentials:
   - **Username**: `admin` | **Password**: `password123`
   - **Username**: `librarian1` | **Password**: `password123`
   - **Username**: `student1` | **Password**: `password123`

## 📊 **Database Features**

### **Users Table**
- User authentication and profiles
- Role-based access (admin, librarian, student, faculty, staff)
- Membership types (basic, premium, vip)
- Account status management

### **Books Table**
- Complete book catalog
- ISBN, title, author, publisher
- Category classification
- Copy management (total vs available)
- Book status tracking

### **Borrowing System**
- Track book borrows and returns
- Due date management
- Overdue detection
- Renewal system
- Fine calculation

### **Messaging System**
- User-to-user messaging
- System notifications
- Book reminders
- Overdue notices

### **Advanced Features**
- Book reservations
- Fine management
- Search and filtering
- Pagination
- User activity tracking

## 🔧 **Configuration Files**

### **Database Connection** (`config/database.php`)
- PDO-based database connection
- Error handling and logging
- Prepared statements for security
- Connection pooling

### **Utility Functions** (`config/functions.php`)
- Input sanitization
- Password hashing
- CSRF protection
- User authentication helpers
- Book management functions

## 🚀 **Ready to Use!**

Your RMMC Library Management System now has:
- ✅ **Full Database Integration**
- ✅ **User Authentication**
- ✅ **Book Management**
- ✅ **Borrowing System**
- ✅ **Messaging System**
- ✅ **Search & Filter**
- ✅ **Responsive Design**

## 📝 **Sample Data Included**

The database comes with sample data:
- **3 Users**: admin, librarian1, student1
- **10 Books**: Various categories and authors
- **Sample Messages**: Welcome and notification messages
- **Borrowing Records**: Example borrowing history

## 🔒 **Security Features**

- Password hashing with PHP's `password_hash()`
- SQL injection prevention with prepared statements
- CSRF token protection
- Input sanitization
- Session management
- Role-based access control

## 📱 **Mobile Responsive**

The system works perfectly on:
- Desktop computers
- Tablets
- Mobile phones
- All screen sizes

---

**Your Library Management System is now fully functional with database integration!** 🎉
=======
# RMMC Library Management System - Database Setup Guide

## 🗄️ **Database Setup Instructions**

### **Step 1: Access phpMyAdmin**
1. Start **XAMPP Control Panel**
2. Start **Apache** and **MySQL** services
3. Open your web browser
4. Go to: `http://localhost/phpmyadmin`

### **Step 2: Create Database**
1. Click on **"New"** in the left sidebar
2. Enter database name: `rmmc_library`
3. Click **"Create"**

### **Step 3: Import Database Structure**
1. Click on the `rmmc_library` database
2. Click on **"Import"** tab
3. Click **"Choose File"** and select `database_setup.sql`
4. Click **"Go"** to import

### **Step 4: Verify Database Setup**
After import, you should see these tables:
- ✅ `users` - User accounts and profiles
- ✅ `books` - Library book catalog
- ✅ `borrowing_records` - Book borrowing history
- ✅ `messages` - User messages and notifications
- ✅ `book_reservations` - Book reservation system
- ✅ `fines` - Fine management

### **Step 5: Test the System**
1. Go to: `http://localhost/RMMC/0.0.php`
2. Try registering a new account
3. Login with test credentials:
   - **Username**: `admin` | **Password**: `password123`
   - **Username**: `librarian1` | **Password**: `password123`
   - **Username**: `student1` | **Password**: `password123`

## 📊 **Database Features**

### **Users Table**
- User authentication and profiles
- Role-based access (admin, librarian, student, faculty, staff)
- Membership types (basic, premium, vip)
- Account status management

### **Books Table**
- Complete book catalog
- ISBN, title, author, publisher
- Category classification
- Copy management (total vs available)
- Book status tracking

### **Borrowing System**
- Track book borrows and returns
- Due date management
- Overdue detection
- Renewal system
- Fine calculation

### **Messaging System**
- User-to-user messaging
- System notifications
- Book reminders
- Overdue notices

### **Advanced Features**
- Book reservations
- Fine management
- Search and filtering
- Pagination
- User activity tracking

## 🔧 **Configuration Files**

### **Database Connection** (`config/database.php`)
- PDO-based database connection
- Error handling and logging
- Prepared statements for security
- Connection pooling

### **Utility Functions** (`config/functions.php`)
- Input sanitization
- Password hashing
- CSRF protection
- User authentication helpers
- Book management functions

## 🚀 **Ready to Use!**

Your RMMC Library Management System now has:
- ✅ **Full Database Integration**
- ✅ **User Authentication**
- ✅ **Book Management**
- ✅ **Borrowing System**
- ✅ **Messaging System**
- ✅ **Search & Filter**
- ✅ **Responsive Design**

## 📝 **Sample Data Included**

The database comes with sample data:
- **3 Users**: admin, librarian1, student1
- **10 Books**: Various categories and authors
- **Sample Messages**: Welcome and notification messages
- **Borrowing Records**: Example borrowing history

## 🔒 **Security Features**

- Password hashing with PHP's `password_hash()`
- SQL injection prevention with prepared statements
- CSRF token protection
- Input sanitization
- Session management
- Role-based access control

## 📱 **Mobile Responsive**

The system works perfectly on:
- Desktop computers
- Tablets
- Mobile phones
- All screen sizes

---

**Your Library Management System is now fully functional with database integration!** 🎉
>>>>>>> 84426b9f0b889b663a38bf7f57d0c7a6d23cf628
