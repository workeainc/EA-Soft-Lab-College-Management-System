# 🎓 College Management System

[![Website](https://img.shields.io/badge/Website-easoftlab.com-blue.svg)](https://www.easoftlab.com/)
[![GitHub](https://img.shields.io/badge/GitHub-workeainc-grey.svg)](https://github.com/workeainc)
[![Email](https://img.shields.io/badge/Email-contact@easoftlab.com-red.svg)](mailto:contact@easoftlab.com)

<div align="center">
  <img src="https://img.shields.io/badge/PHP-7.4+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP Version">
  <img src="https://img.shields.io/badge/MySQL-5.7+-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL Version">
  <img src="https://img.shields.io/badge/Bootstrap-3.3.7-563D7C?style=for-the-badge&logo=bootstrap&logoColor=white" alt="Bootstrap Version">
  <img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge" alt="License">
</div>

---

## 📋 Table of Contents

- [Overview](#-overview)
- [Features](#-features)
- [Technology Stack](#-technology-stack)
- [Installation](#-installation)
- [Configuration](#-configuration)
- [Usage](#-usage)
- [Database Schema](#-database-schema)
- [API Documentation](#-api-documentation)
- [Security Features](#-security-features)
- [Contributing](#-contributing)
- [Support](#-support)
- [License](#-license)

---

## 🎯 Overview

The **College Management System** is a comprehensive web-based application designed to streamline educational institution management. Built by **EA Soft Lab**, this system provides institutions with powerful tools to manage students, faculty, courses, and academic records efficiently.

### Key Highlights

- 🏫 **Complete Academic Management** - Handle students, teachers, subjects, and scores
- 🔐 **Role-based Access Control** - Admin and visitor user roles
- 📊 **Real-time Data Management** - Add, update, delete, and search records
- 📱 **Responsive Design** - Works seamlessly on desktop and mobile devices
- 🎨 **Modern UI/UX** - Bootstrap-based responsive interface
- 🔍 **Advanced Search** - Quick search and filter capabilities

---

## ✨ Features

### 👥 Student Management
- ✅ Student registration and profile management
- ✅ Personal information tracking (DOB, address, contact details)
- ✅ Gender and demographic information
- ✅ Search and filter students by name
- ✅ Bulk operations and data export

### 👨‍🏫 Faculty Management
- ✅ Teacher registration and profile management
- ✅ Academic qualifications tracking
- ✅ Salary and employment information
- ✅ Marital status and personal details
- ✅ Department and subject assignments

### 📚 Academic Management
- ✅ Subject creation and management
- ✅ Faculty-subject assignments
- ✅ Semester-wise course organization
- ✅ Faculty and department associations

### 📊 Grade Management
- ✅ Student score entry and tracking
- ✅ Midterm and final exam scores
- ✅ Subject-wise grade management
- ✅ Student performance analytics

### 🏢 Administrative Features
- ✅ User authentication and authorization
- ✅ Role-based access control
- ✅ System administration tools
- ✅ Data backup and recovery

---

## 🛠 Technology Stack

### Backend
- **PHP 7.4+** - Server-side scripting
- **MySQL 5.7+** - Database management
- **MySQLi** - Database connectivity

### Frontend
- **HTML5** - Markup language
- **CSS3** - Styling and layout
- **Bootstrap 3.3.7** - Responsive framework
- **JavaScript** - Client-side functionality
- **jQuery** - DOM manipulation

### Additional Libraries
- **Glyphicons** - Icon library
- **Custom CSS** - Enhanced styling
- **Font Awesome** - Icon support

---

## 🚀 Installation

### Prerequisites

- **Web Server**: Apache/Nginx
- **PHP**: Version 7.4 or higher
- **MySQL**: Version 5.7 or higher
- **Web Browser**: Chrome, Firefox, Safari, Edge

### Step-by-Step Installation

1. **Clone the Repository**
   ```bash
   git clone https://github.com/workeainc/college-management-system.git
   cd college-management-system
   ```

2. **Database Setup**
   ```bash
   # Import the database schema
   mysql -u root -p < assignment.sql
   ```

3. **Configure Database Connection**
   ```php
   // Edit conection/connect.php
   $connection = mysqli_connect("localhost", "your_username", "your_password", "assignment");
   ```

4. **Set Permissions**
   ```bash
   chmod 755 -R .
   chmod 777 -R uploads/
   ```

5. **Access the Application**
   ```
   http://localhost/college-management-system/
   ```

### Default Login Credentials

| Role | Username | Password |
|------|----------|----------|
| Admin | `admin` | `admin` |
| Visitor | `everyone` | `viewonly` |

---

## ⚙️ Configuration

### Database Configuration

Update the database connection settings in `conection/connect.php`:

```php
<?php
$connection = mysqli_connect(
    "localhost",    // Host
    "root",         // Username
    "",             // Password
    "assignment"    // Database name
);

if (!$connection) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
```

### Application Settings

Configure application settings in the main files:
- **Session Management**: Automatic session handling
- **Error Reporting**: Configure in `php.ini`
- **File Uploads**: Set upload limits in `php.ini`

---

## 📖 Usage

### Getting Started

1. **Login**: Access the system using provided credentials
2. **Navigation**: Use the dropdown menu to access different modules
3. **Data Entry**: Add new records using entry forms
4. **Data Management**: View, edit, or delete existing records
5. **Search**: Use search functionality to find specific records

### User Roles

#### Admin (Creator)
- Full access to all modules
- Can add, edit, delete records
- System administration privileges

#### Visitor
- Read-only access
- Can view records but cannot modify
- Limited functionality

### Module Overview

| Module | Description | Access Level |
|--------|-------------|--------------|
| Students | Manage student records | Admin/Visitor |
| Teachers | Manage faculty records | Admin/Visitor |
| Subjects | Manage course subjects | Admin/Visitor |
| Scores | Manage student grades | Admin/Visitor |
| Faculties | Manage departments | Admin/Visitor |
| Users | User management | Admin only |

---

## 🗄️ Database Schema

### Core Tables

#### `stu_tbl` - Student Information
```sql
CREATE TABLE stu_tbl (
    stu_id INT PRIMARY KEY AUTO_INCREMENT,
    f_name VARCHAR(50) NOT NULL,
    l_name VARCHAR(50) NOT NULL,
    gender CHAR(10) NOT NULL,
    dob DATE NOT NULL,
    pob VARCHAR(100) NOT NULL,
    address VARCHAR(100) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    email VARCHAR(70) NOT NULL,
    note VARCHAR(100) NOT NULL
);
```

#### `teacher_tbl` - Faculty Information
```sql
CREATE TABLE teacher_tbl (
    teacher_id INT PRIMARY KEY AUTO_INCREMENT,
    f_name VARCHAR(30) NOT NULL,
    l_name VARCHAR(30) NOT NULL,
    gender CHAR(10) NOT NULL,
    dob DATE NOT NULL,
    pob VARCHAR(100) NOT NULL,
    address VARCHAR(100) NOT NULL,
    degree VARCHAR(50) NOT NULL,
    salary FLOAT NOT NULL,
    married CHAR(10) NOT NULL,
    phone VARCHAR(50) NOT NULL,
    email VARCHAR(50) NOT NULL,
    note VARCHAR(100) NOT NULL
);
```

#### `sub_tbl` - Subject Management
```sql
CREATE TABLE sub_tbl (
    sub_id INT PRIMARY KEY AUTO_INCREMENT,
    faculties_id INT NOT NULL,
    teacher_id INT NOT NULL,
    semester VARCHAR(10) NOT NULL,
    sub_name VARCHAR(100) NOT NULL,
    note VARCHAR(100) NOT NULL
);
```

#### `stu_score_tbl` - Grade Management
```sql
CREATE TABLE stu_score_tbl (
    ss_id INT PRIMARY KEY AUTO_INCREMENT,
    stu_id INT NOT NULL,
    faculties_id INT NOT NULL,
    sub_id INT NOT NULL,
    miderm FLOAT NOT NULL,
    final FLOAT NOT NULL,
    note VARCHAR(100) NOT NULL
);
```

---

## 🔒 Security Features

### Authentication & Authorization
- ✅ **Session Management**: Secure session handling
- ✅ **Role-based Access**: Admin and visitor roles
- ✅ **SQL Injection Protection**: MySQLi prepared statements
- ✅ **Input Sanitization**: Data validation and sanitization

### Data Protection
- ✅ **Password Security**: User authentication system
- ✅ **Data Validation**: Input validation and sanitization
- ✅ **Error Handling**: Secure error management
- ✅ **Access Control**: Role-based permissions

### Best Practices
- ✅ **Secure Coding**: Following PHP security guidelines
- ✅ **Database Security**: Parameterized queries
- ✅ **Session Security**: Proper session management
- ✅ **Input Validation**: Comprehensive data validation

---

## 🤝 Contributing

We welcome contributions from the community! Here's how you can help:

### How to Contribute

1. **Fork the Repository**
   ```bash
   git fork https://github.com/workeainc/college-management-system.git
   ```

2. **Create a Feature Branch**
   ```bash
   git checkout -b feature/your-feature-name
   ```

3. **Make Your Changes**
   - Follow coding standards
   - Add appropriate comments
   - Test your changes

4. **Commit Your Changes**
   ```bash
   git commit -m "Add: Your feature description"
   ```

5. **Push to Your Fork**
   ```bash
   git push origin feature/your-feature-name
   ```

6. **Create a Pull Request**
   - Describe your changes
   - Reference any related issues
   - Request review from maintainers

### Contribution Guidelines

- Follow PHP PSR standards
- Add comprehensive comments
- Include unit tests for new features
- Update documentation as needed
- Ensure backward compatibility

---

## 📞 Support

**EA Soft Lab** - *A sister concern of EA Inc.*

### Professional Software Development & Consulting

| **Channel** | **Link** | **Response Time** |
|-------------|----------|-------------------|
| **🌐 Website** | [www.easoftlab.com](https://www.easoftlab.com/) | 24 hours |
| **📧 Email** | [contact@easoftlab.com](mailto:contact@easoftlab.com) | 24 hours |
| **💬 Telegram** | [@emranulhsn](https://t.me/emranulhsn) | 2-4 hours |
| **📱 WhatsApp** | [+8801973772272](https://wa.me/8801973772272) | 2-4 hours |
| **🐛 Issues** | [GitHub Issues](https://github.com/workeainc/college-management-system/issues) | 48 hours |

### 📞 Get Help

- **Technical Support**: For installation and configuration issues
- **Feature Requests**: Suggest new features and improvements
- **Bug Reports**: Report bugs and issues
- **Custom Development**: Request custom modifications
- **Consulting Services**: Professional software consulting

---

## 📄 License

This project is licensed under the **MIT License** - see the [LICENSE](LICENSE) file for details.

```
MIT License

Copyright (c) 2024 EA Soft Lab

Permission is hereby granted, free of charge, to any person obtaining a copy
of this software and associated documentation files (the "Software"), to deal
in the Software without restriction, including without limitation the rights
to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
copies of the Software, and to permit persons to whom the Software is
furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all
copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE
SOFTWARE.
```

---

## 🏆 Acknowledgments

- **EA Soft Lab** - Development and maintenance
- **EA Inc.** - Parent company and support
- **Bootstrap Team** - UI framework
- **PHP Community** - Language and ecosystem
- **MySQL Team** - Database system
- **Open Source Community** - Inspiration and support

---

<div align="center">
  <p><strong>Made with ❤️ by EA Soft Lab</strong></p>
  <p><em>A sister concern of EA Inc.</em></p>
  <p>Professional Software Development & Consulting</p>
  
  [![Website](https://img.shields.io/badge/Website-easoftlab.com-blue.svg)](https://www.easoftlab.com/)
  [![Email](https://img.shields.io/badge/Email-contact@easoftlab.com-red.svg)](mailto:contact@easoftlab.com)
  [![GitHub](https://img.shields.io/badge/GitHub-workeainc-grey.svg)](https://github.com/workeainc)
</div>
