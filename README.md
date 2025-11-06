# WEB_IKU3

![CodeIgniter](https://img.shields.io/badge/CodeIgniter-4.x-orange?style=for-the-badge&logo=codeigniter)
![PHP](https://img.shields.io/badge/PHP-7.4%2B-blue?style=for-the-badge&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-blue?style=for-the-badge&logo=mysql)
![License](https://img.shields.io/github/license/yourusername/WEB_IKU3?style=for-the-badge)
![Version](https://img.shields.io/badge/version-1.0.0-blue?style=for-the-badge)
![Build](https://img.shields.io/badge/build-passing-brightgreen?style=for-the-badge)

> A web application built with CodeIgniter 4 framework for [Add your project purpose here]

## Table of Contents

- [About](#about)
- [Features](#features)
- [Prerequisites](#prerequisites)
- [Installation](#installation)
- [Configuration](#configuration)
- [Usage](#usage)
- [Project Structure](#project-structure)
- [API Documentation](#api-documentation)
- [Testing](#testing)
- [Deployment](#deployment)
- [Contributing](#contributing)
- [License](#license)
- [Support](#support)

## About

**WEB_IKU3** is a robust web application built using the CodeIgniter 4 framework. This project leverages the power of CodeIgniter's lightweight architecture to deliver a fast, scalable, and secure web solution. The application is designed to [add your specific project description and purpose here].

### Features

- 🚀 **Fast Performance**: Optimized with CodeIgniter 4's efficient core
- 🔐 **Security**: Built-in security features including CSRF protection and XSS filtering
- 📊 **Database Integration**: Supports MySQL, PostgreSQL, and SQLite
- 📱 **Responsive Design**: Works seamlessly across devices
- 🛠 **Modular Architecture**: Clean and maintainable code structure
- 📚 **Comprehensive Documentation**: Well-documented codebase
- 🔌 **API Ready**: RESTful API endpoints available
- 🧪 **Testing Ready**: Unit testing configured with PHPUnit

## Prerequisites

Before you begin, ensure you have met the following requirements:

- PHP version **7.4** or higher (recommended version 8.0+)
- Composer (dependency manager for PHP)
- Web server (Apache/Nginx)
- Database server (MySQL 5.7+, PostgreSQL, or SQLite)
- Git (for version control)

### Required PHP Extensions

```bash
- intl
- mbstring
- json (enabled by default)
- mysqlnd (if using MySQL)
- libcurl (if using HTTP\CURLRequest)
```

## Installation

### 1. Clone the Repository

```bash
git clone [repository-url]
cd WEB_IKU3
```

### 2. Install Dependencies

```bash
composer install
npm install  # or yarn install
```

### 3. Environment Configuration

Copy the `.env.example` file to `.env` and customize it for your environment:

```bash
cp env .env
```

### 4. Database Setup

1. Create a database for the application
2. Update the database credentials in your `.env` file:

```env
database.default.hostname = localhost
database.default.database = your_database_name
database.default.username = your_database_username
database.default.password = your_database_password
```

### 5. Run Migrations and Seeds

```bash
php spark migrate
php spark db:seed UserSeeder
```

### 6. Start the Development Server

```bash
php spark serve
```

Your application will be accessible at `http://localhost:8080`

## Configuration

### Environment Variables

The application uses a `.env` file for configuration. Key settings include:

```env
# Application
app.baseURL = "http://localhost:8080"
app.appName = "WEB_IKU3"
app.debug = true

# Database
database.default.hostname = localhost
database.default.database = web_iku3
database.default.username = root
database.default.password = 

# Security
app.CSRFProtection = true
app.CSPEnabled = false

# Email Configuration
email.fromEmail = "noreply@webiku3.com"
email.SMTPHost = "smtp.example.com"
email.SMTPUser = "your-username"
email.SMTPPass = "your-password"
```

### Directory Permissions

Ensure the following directories are writable:

```bash
writable/
writable/cache/
writable/logs/
writable/session/
writable/uploads/
```

## Usage

### Running the Application

Start the development server with:

```bash
php spark serve
```

For production, configure your web server to point to the `public/` directory.

### Common Commands

```bash
# Clear all caches
php spark cache:clear

# Generate a new controller
php spark make:controller ControllerName

# Generate a new model
php spark make:model ModelName

# Run database migrations
php spark migrate

# Rollback migrations
php spark migrate:rollback

# Create a new migration
php spark make:migration MigrationName

# Generate a new database seeder
php spark make:seeder SeederName
```

### Routing

The application uses CodeIgniter's routing system. Define routes in `app/Config/Routes.php`:

```php
$routes->get('/', 'Home::index');
$routes->get('users', 'UserController::index');
$routes->post('users', 'UserController::create');
```

## Project Structure

```
WEB_IKU3/
├── app/                    # Application code
│   ├── Config/            # Configuration files
│   ├── Controllers/       # Controllers
│   ├── Models/            # Models
│   ├── Views/             # View files
│   ├── Libraries/         # Custom libraries
│   ├── Helpers/           # Helper functions
│   └── Filters/           # Request filters
├── public/                # Web root directory
│   ├── css/               # CSS files
│   ├── js/                # JavaScript files
│   ├── images/            # Image files
│   └── index.php          # Main entry point
├── writable/              # Writable directories
│   ├── cache/             # Cache files
│   ├── logs/              # Log files
│   ├── session/           # Session files
│   └── uploads/           # Uploaded files
├── tests/                 # Test files
├── vendor/                # Composer dependencies
├── .env                   # Environment configuration
└── spark                  # CodeIgniter CLI tool
```

## API Documentation

This application supports RESTful API endpoints. The API routes follow this structure:

### Authentication
- `POST /api/login` - User login
- `POST /api/register` - User registration
- `POST /api/logout` - User logout

### User Management
- `GET /api/users` - Get all users
- `GET /api/users/{id}` - Get user by ID
- `POST /api/users` - Create new user
- `PUT /api/users/{id}` - Update user by ID
- `DELETE /api/users/{id}` - Delete user by ID

### Sample API Request

```bash
curl -X GET \
  http://localhost:8080/api/users \
  -H 'Accept: application/json' \
  -H 'Authorization: Bearer YOUR_ACCESS_TOKEN'
```

## Testing

The application includes unit tests using PHPUnit. To run the tests:

```bash
# Run all tests
php vendor/bin/phpunit

# Run tests with coverage
php vendor/bin/phpunit --coverage-html build/coverage

# Run a specific test file
php vendor/bin/phpunit tests/unit/ExampleTest.php
```

## Deployment

### Production Deployment

1. Set your environment to production:
   ```env
   CI_ENVIRONMENT = production
   app.debug = false
   ```

2. Set your production base URL:
   ```env
   app.baseURL = "https://yourdomain.com"
   ```

3. Configure your web server to point to the `public/` directory

4. Set proper directory permissions:
   ```bash
   chmod -R 755 writable/
   ```

### Server Configuration

#### Apache (.htaccess)

The application includes the necessary Apache configuration in the `public/.htaccess` file.

#### Nginx

For Nginx, use the following configuration:

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /path/to/WEB_IKU3/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php$is_args$args;
    }

    location ~ \.php$ {
        fastcgi_pass 127.0.0.1:9000;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

## Contributing

We welcome contributions to WEB_IKU3! Here's how you can help:

1. Fork the project
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

### Code Standards

- Follow the [PSR-12](https://www.php-fig.org/psr/psr-12/) coding standard
- Use 4 spaces for indentation (no tabs)
- Keep lines under 120 characters
- Write clear commit messages following [Conventional Commits](https://www.conventionalcommits.org/)

### Development Guidelines

- Write tests for new features
- Document new functions and classes
- Follow the existing code style
- Ensure all tests pass before submitting a pull request

## License

This project is licensed under the [MIT License](LICENSE) - see the LICENSE file for details.

```
MIT License

Copyright (c) 2025 [Your Name/Organization]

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

## Support

If you encounter any issues or have questions about the application, please:

- Check the [CodeIgniter 4 User Guide](https://codeigniter4.github.io/userguide/)
- Review the [official CodeIgniter forums](https://forum.codeigniter.com/)
- Create an [issue](https://github.com/yourusername/WEB_IKU3/issues) on GitHub

### Need Help?

For additional support:
- **Email**: [your-email@domain.com]
- **GitHub Issues**: [Create a new issue](https://github.com/yourusername/WEB_IKU3/issues/new)

---

<div align="center">

**WEB_IKU3** © 2025 | Built with ❤️ using [CodeIgniter 4](https://codeigniter.com)

[![GitHub stars](https://img.shields.io/github/stars/yourusername/WEB_IKU3?style=social)](https://github.com/yourusername/WEB_IKU3/stargazers)
[![GitHub forks](https://img.shields.io/github/forks/yourusername/WEB_IKU3?style=social)](https://github.com/yourusername/WEB_IKU3/network/members)

</div>