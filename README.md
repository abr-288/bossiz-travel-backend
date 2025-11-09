# Bossiz Travel - Backend API

Complete Laravel 11 backend API for the Bossiz Travel SaaS platform.

## Features

- **Authentication**: JWT-based authentication with role management (Admin, Agent, Client)
- **Flight Booking**: Integration with RapidAPI for flight search and booking
- **Hotel Booking**: Hotel search and reservation system
- **Car Rental**: Car rental booking system
- **Cruises & Circuits**: Tour packages and cruise bookings
- **Payment Processing**: CinetPay integration for secure payments
- **Email Notifications**: Automated email system for confirmations
- **Dashboard**: Admin and client dashboards with statistics
- **Reviews**: User review system for all services
- **Loyalty Points**: Reward system for customers

## Tech Stack

- Laravel 11
- PHP 8.4
- MySQL
- JWT Authentication (tymon/jwt-auth)
- RapidAPI Integration
- CinetPay Payment Gateway
- Laravel Mail
- DomPDF for receipts

## Installation

### Prerequisites

- PHP 8.4 or higher
- Composer
- MySQL 8.0 or higher
- WAMP/XAMPP (for Windows)

### Setup Steps

1. **Clone the repository**
```bash
git clone <repository-url>
cd bossiz-backend
```

2. **Install dependencies**
```bash
composer install
```

3. **Environment configuration**
```bash
cp .env.example .env
```

4. **Configure your .env file**
```env
DB_DATABASE=bossiz_travel
DB_USERNAME=root
DB_PASSWORD=your_password

RAPIDAPI_KEY=your_rapidapi_key
CINETPAY_API_KEY=your_cinetpay_api_key
CINETPAY_SITE_ID=your_site_id
CINETPAY_SECRET_KEY=your_secret_key

MAIL_HOST=smtp.mailtrap.io
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
```

5. **Generate application key**
```bash
php artisan key:generate
```

6. **Generate JWT secret**
```bash
php artisan jwt:secret
```

7. **Run migrations**
```bash
php artisan migrate
```

8. **Create storage link**
```bash
php artisan storage:link
```

9. **Start the development server**
```bash
php artisan serve
```

The API will be available at `http://localhost:8000`

## API Documentation

### Authentication Endpoints

- `POST /api/register` - Register new user
- `POST /api/login` - Login user
- `GET /api/me` - Get authenticated user
- `POST /api/logout` - Logout user
- `POST /api/refresh` - Refresh JWT token

### Flight Endpoints

- `GET /api/flights` - List all flights
- `POST /api/flights/search` - Search flights
- `GET /api/flights/{id}` - Get flight details

### Hotel Endpoints

- `GET /api/hotels` - List all hotels
- `POST /api/hotels/search` - Search hotels
- `GET /api/hotels/{id}` - Get hotel details

### Car Endpoints

- `GET /api/cars` - List all cars
- `POST /api/cars/search` - Search cars
- `GET /api/cars/{id}` - Get car details

### Cruise Endpoints

- `GET /api/cruises` - List all cruises
- `GET /api/cruises/{id}` - Get cruise details

### Circuit Endpoints

- `GET /api/circuits` - List all circuits
- `GET /api/circuits/{id}` - Get circuit details

### Booking Endpoints (Protected)

- `GET /api/bookings` - Get user bookings
- `POST /api/bookings` - Create new booking
- `GET /api/bookings/{id}` - Get booking details
- `POST /api/bookings/{id}/cancel` - Cancel booking

### Payment Endpoints (Protected)

- `GET /api/payments` - Get user payments
- `POST /api/payments/initialize` - Initialize payment
- `GET /api/payments/{id}` - Get payment details
- `GET /api/payments/status/{transactionId}` - Check payment status

### Dashboard Endpoints (Protected)

- `GET /api/dashboard/client` - Client dashboard data
- `GET /api/dashboard/admin` - Admin dashboard data (Admin only)

### Review Endpoints

- `GET /api/reviews` - Get reviews for an item
- `POST /api/reviews` - Create review (Protected)

## Database Schema

### Users
- id, name, email, password, role, phone, country, language, loyalty_points, is_active

### Flights
- id, flight_number, airline, departure/arrival details, price, currency

### Hotels
- id, name, description, city, country, stars, rating, price_per_night

### Cars
- id, brand, model, category, seats, transmission, price_per_day

### Cruises
- id, name, cruise_line, ship_name, departure/arrival ports, duration, price

### Circuits
- id, name, destination, duration, itinerary, price_per_person

### Bookings
- id, user_id, bookable_type, bookable_id, status, total_price, booking_reference

### Payments
- id, booking_id, user_id, transaction_id, amount, currency, status, receipt_path

### Reviews
- id, user_id, reviewable_type, reviewable_id, rating, comment

## Email Templates

The system sends automated emails for:
- Welcome email (registration)
- Booking confirmation
- Payment confirmation (with PDF receipt)

Templates are available in both French and English.

## Security Features

- JWT authentication
- Password hashing
- CSRF protection
- XSS protection
- SQL injection prevention
- Rate limiting
- Input validation
- Secure API key storage

## Testing

```bash
php artisan test
```

## Deployment

For production deployment:

1. Set `APP_ENV=production` in .env
2. Set `APP_DEBUG=false`
3. Configure production database
4. Set up production mail server
5. Configure CinetPay in production mode
6. Set up SSL certificate (HTTPS)
7. Configure CORS for frontend domain

## Support

For issues or questions, contact: support@bossiz.com

## License

Proprietary - Bossiz Travel © 2024
