# Fruitkha - Laravel E-commerce Website

A complete Laravel e-commerce website for selling fresh fruits and vegetables, converted from HTML template to a fully functional Laravel application.

## Features

- **Home Page**: Hero section, featured products, testimonials, latest news
- **Shop**: Product listing with filtering and pagination
- **Product Details**: Individual product pages with related products
- **Shopping Cart**: Add, remove, and update cart items
- **Checkout**: Order processing (placeholder)
- **News/Blog**: Articles with comments system
- **Contact Form**: Contact us with email functionality
- **About Page**: Company information and team
- **Responsive Design**: Mobile-friendly interface

## Technologies Used

- **Backend**: Laravel 12.x
- **Frontend**: HTML5, CSS3, JavaScript, jQuery
- **Database**: SQLite (default), MySQL/PostgreSQL supported
- **Styling**: Bootstrap 4, Custom CSS
- **Icons**: Font Awesome

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd fruitkha-laravel
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database setup**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

5. **Start the server**
   ```bash
   php artisan serve
   ```

6. **Access the website**
   Open your browser and go to `http://localhost:8000`

## Database Structure

### Products Table
- `id` - Primary key
- `name` - Product name
- `description` - Product description
- `price` - Product price
- `image` - Product image filename
- `category` - Product category
- `featured` - Featured product flag
- `stock` - Available stock quantity
- `created_at`, `updated_at` - Timestamps

### News Table
- `id` - Primary key
- `title` - Article title
- `excerpt` - Article excerpt
- `content` - Article content
- `image` - Article image filename
- `slug` - URL slug
- `published` - Publication status
- `created_at`, `updated_at` - Timestamps

### Contacts Table
- `id` - Primary key
- `name` - Contact name
- `email` - Contact email
- `phone` - Contact phone
- `subject` - Message subject
- `message` - Message content
- `read` - Read status
- `created_at`, `updated_at` - Timestamps

## Routes

- `GET /` - Home page
- `GET /about` - About page
- `GET /shop` - Shop page
- `GET /shop/{id}` - Product details
- `GET /news` - News listing
- `GET /news/{id}` - News article
- `GET /contact` - Contact page
- `POST /contact` - Submit contact form
- `GET /cart` - Shopping cart
- `GET /cart/add/{id}` - Add to cart
- `PATCH /cart/update` - Update cart
- `DELETE /cart/remove/{id}` - Remove from cart
- `GET /checkout` - Checkout page

## Controllers

- `HomeController` - Home page logic
- `ShopController` - Shop and product logic
- `CartController` - Shopping cart functionality
- `NewsController` - News articles
- `ContactController` - Contact form handling
- `AboutController` - About page

## Models

- `Product` - Product management
- `News` - News articles
- `Contact` - Contact messages

## Customization

### Adding New Products
1. Add product data to the seeder or create through admin panel
2. Upload product images to `public/assets/img/products/`
3. Update product categories as needed

### Styling
- Main styles: `public/assets/css/main.css`
- Custom styles: `public/assets/css/custom.css`
- Responsive styles: `public/assets/css/responsive.css`

### Configuration
- Update contact information in views
- Modify shipping costs in `CartController`
- Update email settings in `.env`

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Submit a pull request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

For support, email support@fruitkha.com or create an issue in the repository.