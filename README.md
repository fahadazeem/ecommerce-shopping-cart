# Laravel E-Commerce Shopping Cart

A modern, full-featured e-commerce shopping cart application built with Laravel 12, Livewire 3, and Tailwind CSS. This application provides a complete shopping experience with user authentication, product management, shopping cart, checkout, and order tracking.

![Laravel](https://img.shields.io/badge/Laravel-12.0-FF2D20?style=for-the-badge&logo=laravel)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php)
![Livewire](https://img.shields.io/badge/Livewire-3.6.4-4F5B93?style=for-the-badge&logo=livewire)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css)

## Features

### Shopping Experience
- **Product Catalog**: Browse through 100+ pre-seeded products across multiple categories
- **Advanced Search**: Real-time product search functionality
- **Shopping Cart**: Add, remove, and update cart items
- **Stock Management**: Real-time stock tracking with low stock alerts
- **Responsive Design**: Mobile-first design that works on all devices

### User Management
- **Authentication**: Complete user registration and login system
- **Email Verification**: Secure email verification for new accounts
- **Profile Management**: User profile editing and management
- **Dark Mode**: Toggle between light and dark themes

### Order Management
- **Checkout Process**: Complete order placement with address management
- **Order History**: View all past orders with detailed information
- **Order Details**: Comprehensive order tracking and status updates
- **Order Numbers**: Unique order numbering system (ORD-YYYYMMDD-XXXXXX)

### Technical Features
- **Livewire Components**: Reactive UI components for seamless user experience
- **Background Jobs**: Queue-based low stock alerts
- **Database Migrations**: Structured database schema with relationships
- **Seeders**: Pre-populated sample data for quick testing
- **Testing Suite**: Comprehensive test coverage with Pest

## Quick Start

### Prerequisites
- PHP 8.2 or higher
- Composer
- Node.js & npm
- MySQL/PostgreSQL database

### Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd ecommerce-shopping-cart
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Database Configuration**
   - Update your `.env` file with database credentials
   - Run migrations and seeders:
   ```bash
   php artisan migrate --seed
   ```

6. **Build Assets**
   ```bash
   npm run build
   ```

7. **Start the Development Server**
   ```bash
   # Or using PHP's built-in server
   php artisan serve
   ```

8. **Access the Application**
   - Visit `http://localhost:8000`/ `http://127.0.0.1:8000/`
   - Register a new account or login
   - Start shopping!

## Database Schema

### Core Models
- **User**: Customer accounts with authentication
- **Product**: Catalog items with pricing and stock
- **CartItem**: Shopping cart contents
- **Order**: Purchase records with status tracking
- **OrderItem**: Individual items within orders
- **Address**: Shipping and billing addresses

## UI Components

### Livewire Components
- **ProductList**: Product catalog with search and filtering
- **Cart**: Shopping cart management
- **Checkout**: Order placement workflow
- **Orders**: Order history display
- **OrderDetail**: Individual order information

### Volt Pages
- Authentication pages (login, register, verify-email)
- User profile management
- Logout functionality

## Testing

Run the test suite using Pest:

```bash
# Run all tests
php artisan test
```

## Development Scripts

The project includes several helpful npm and Composer scripts:

```bash
# Development
npm run dev          # Start Vite dev server
composer run dev     # Start all services (server, queue, logs, vite)

# Production
npm run build        # Build assets for production

# Setup
composer run setup   # Complete project setup (install deps, migrate, seed, build)
```

## Project Structure

```
├── app/
│   ├── Http/Controllers/     # HTTP controllers
│   ├── Jobs/                 # Background jobs
│   ├── Livewire/             # Livewire components
│   │   ├── Actions/          # Reusable actions
│   │   ├── Cart.php
│   │   ├── Checkout.php
│   │   ├── Orders.php
│   │   └── ProductList.php
│   └── Models/               # Eloquent models
├── database/
│   ├── migrations/           # Database migrations
│   └── seeders/              # Database seeders
├── resources/
│   ├── css/                  # Stylesheets
│   ├── js/                   # JavaScript files
│   └── views/                # Blade templates
│       ├── livewire/         # Livewire component views
│       └── layouts/          # Application layouts
├── routes/
│   ├── auth.php              # Authentication routes
│   └── web.php               # Web routes
└── tests/                    # Test files
```

## Security Features

- **CSRF Protection**: All forms protected against cross-site request forgery
- **Input Validation**: Comprehensive validation on all user inputs
- **SQL Injection Prevention**: Parameterized queries via Eloquent ORM
- **XSS Protection**: Blade templating engine escapes output
- **Session Security**: Secure session management with regeneration

## Performance Optimizations

- **Lazy Loading**: Efficient database queries with relationship loading
- **Caching**: Application caching for improved performance
- **Asset Optimization**: Vite bundling and minification
- **Queue Processing**: Background job processing for better UX

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## Acknowledgments

- [Laravel](https://laravel.com/) - The PHP framework
- [Livewire](https://laravel-livewire.com/) - Reactive components
- [Tailwind CSS](https://tailwindcss.com/) - Utility-first CSS framework
- [Alpine.js](https://alpinejs.dev/) - Lightweight JavaScript framework

---

**Built with Passion using Laravel & Livewire**
