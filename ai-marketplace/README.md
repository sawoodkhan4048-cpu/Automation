# AI Automation Marketplace

A comprehensive marketplace platform for AI automation solutions, including n8n workflows, Make.com automations, AI agents, and custom coding solutions.

## Features

### 🏠 **Home Page**
- Hero section with call-to-action
- Search and filter functionality for products
- Featured products showcase
- Featured sellers showcase
- Category-based navigation

### 👥 **User Management**
- **Buyer Registration**: Simple registration with basic information
- **Seller Registration**: Extended registration with expertise details, location, and availability
- **Admin Access**: Special admin panel with username: `admin` and password: `123456`
- Role-based access control (Buyer, Seller, Admin)

### 🛍️ **Product Management**
- Product creation and management for sellers
- Support for multiple software types:
  - n8n workflows
  - Make.com automations
  - AI Agents
  - Custom coding solutions
- File upload support (JSON files)
- Thumbnail images
- Pricing and description management

### 💬 **Messaging System**
- Direct messaging between buyers and sellers
- Real-time conversation management
- Unread message notifications

### 📊 **Seller Dashboard**
- Product management
- Order tracking
- Analytics and insights
- Profile management
- Message center

### 🔧 **Admin Dashboard**
- User management
- Seller oversight
- Product moderation
- Order management
- System analytics
- Settings configuration

### 💳 **Payment Integration**
- PayPal integration
- Credit card processing
- Secure file download after purchase

## Technology Stack

- **Backend**: Laravel 11 (PHP)
- **Frontend**: Blade templates with Tailwind CSS
- **Database**: SQLite (configurable to MySQL/PostgreSQL)
- **JavaScript**: Alpine.js for interactivity
- **Styling**: Tailwind CSS + Bootstrap components
- **File Storage**: Laravel Storage with public disk

## Installation & Setup

### Prerequisites
- PHP 8.2+
- Composer
- Node.js & NPM
- SQLite or MySQL

### 1. Clone the Repository
```bash
git clone <repository-url>
cd ai-marketplace
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Environment Configuration
```bash
cp .env.example .env
php artisan key:generate
```

Update `.env` file with your database configuration:
```env
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

### 4. Database Setup
```bash
php artisan migrate:fresh --seed
```

### 5. Storage Setup
```bash
php artisan storage:link
```

### 6. Build Assets
```bash
npm run build
```

### 7. Start Development Server
```bash
php artisan serve
```

## Default Credentials

### Admin Access
- **Email**: admin@admin.com
- **Password**: 123456

### Sample Seller Accounts
- **John Developer**: john@example.com / password
- **Sarah Automation**: sarah@example.com / password
- **Mike Coder**: mike@example.com / password

### Sample Buyer Account
- **Demo Buyer**: buyer@example.com / password

## Project Structure

```
ai-marketplace/
├── app/
│   ├── Http/Controllers/
│   │   ├── AdminController.php      # Admin dashboard management
│   │   ├── AuthController.php       # Authentication & registration
│   │   ├── HomeController.php       # Home page & public views
│   │   ├── ProductController.php    # Product management
│   │   └── SellerController.php     # Seller dashboard
│   ├── Http/Middleware/
│   │   ├── AdminMiddleware.php      # Admin access control
│   │   └── SellerMiddleware.php     # Seller access control
│   └── Models/
│       ├── User.php                 # User model with roles
│       ├── Seller.php               # Seller profile model
│       ├── Product.php              # Product model
│       ├── Order.php                # Order management
│       └── Message.php              # Messaging system
├── database/
│   ├── migrations/                  # Database schema
│   └── seeders/                     # Sample data
├── resources/
│   ├── views/                       # Blade templates
│   │   ├── layouts/                 # Main layout
│   │   ├── auth/                    # Authentication views
│   │   ├── home.blade.php           # Home page
│   │   └── components/              # Reusable components
│   ├── css/                         # Tailwind CSS
│   └── js/                          # JavaScript files
└── routes/
    └── web.php                      # Application routes
```

## Key Features Implementation

### Role-Based Access Control
- Middleware-based access control
- Admin, Seller, and Buyer roles
- Conditional UI elements based on user role

### Product Management
- File upload handling for automation files
- Image thumbnail support
- Software type categorization
- Pricing and description management

### Messaging System
- Real-time conversation management
- Unread message tracking
- User-to-user communication

### Search & Filtering
- Product search by title/description
- Filter by software type
- Price range filtering
- Category-based browsing

## Customization

### Adding New Software Types
1. Update the `software_type` enum in migrations
2. Add new options to registration forms
3. Update product creation forms
4. Modify filtering logic

### Payment Integration
The system is designed to integrate with:
- PayPal API
- Stripe payment processing
- Custom payment gateways

### File Storage
- Configure storage disks in `config/filesystems.php`
- Support for local, S3, or other cloud storage
- Secure file access after purchase

## Security Features

- CSRF protection on all forms
- Role-based middleware protection
- Secure file download after purchase verification
- Input validation and sanitization
- SQL injection prevention through Eloquent ORM

## Performance Considerations

- Database indexing on frequently queried fields
- Eager loading for related models
- Pagination for large datasets
- Asset compilation and optimization

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

For support and questions, please open an issue in the repository or contact the development team.

---

**Built with ❤️ using Laravel, Tailwind CSS, and Alpine.js**
