# 📦 Item Pricing & Hierarchical Commission API in Laravel

[![Laravel Version](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=flat&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP Version](https://img.shields.io/badge/PHP-8.4-777BB4?style=flat&logo=php&logoColor=white)](https://php.net)
[![OAuth2](https://img.shields.io/badge/Auth-Laravel%20Passport-blue?style=flat)](https://laravel.com/docs/passport)
[![Architecture](https://img.shields.io/badge/Pattern-Service%20Layer-success?style=flat)](#architecture)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

A high-performance, modular RESTful API built with **Laravel 12** and **Laravel Passport (OAuth2)**. Designed for financial calculation of multi-tier product pricing, custom profit margins, and dynamic role/user-based commissions.

---

## 🌟 Key Features

- **Service Layer Architecture**: Clean separation of business concerns (`ItemService`, `PercentageService`, `CommissionService`, `ItemPercentageService`).
- **OAuth2 Token Authentication**: Powered by Laravel Passport with role scopes (`admin`, `user`).
- **Hierarchical Commission System**:
  1. Priority 1: User-specific commission (`user_id`).
  2. Priority 2: Role-based commission (`role`).
  3. Fallback: 0% default.
- **Dynamic Multi-Tier Pricing Calculation**: Calculates new retail price, base profit, percentage profit, and commission profit for multiple items and margin tiers simultaneously.
- **Strict FormRequest Validation**: Deep array validation with custom error messages for input parameters (`items.*.percentages.*`).
- **PHP 8 Enums**: Type-safe role enumeration (`RoleEnum`).
- **Interactive Live API Playground**: Built-in developer dashboard at `/` for testing and visualizing calculations in real-time.

---

## 🏗️ Architecture & Calculation Formula

### Pricing Formula:
$$\text{New Price} = \text{Round}\left( \text{Original Price} \times \left(1 + \frac{\text{Markup \%}}{100} + \frac{\text{Commission \%}}{100}\right) \right)$$

### Profit Breakdown:
- **Total Profit**: $\text{New Price} - \text{Original Price}$
- **Percentage Profit**: $\left(\frac{\text{Markup \%}}{100}\right) \times \text{Original Price}$
- **Commission Profit**: $\left(\frac{\text{Commission \%}}{100}\right) \times \text{Original Price}$

---

## 🚀 API Endpoints

| Method | Endpoint | Description | Auth Required |
|---|---|---|---|
| `POST` | `/api/login` | Authenticate & retrieve Bearer Token with Scopes | ❌ No |
| `GET` | `/api/item` | List all catalog items | ❌ No |
| `POST` | `/api/item` | Create a new product item | ❌ No |
| `GET` | `/api/percentage` | List configured profit percentages | ❌ No |
| `POST` | `/api/percentage` | Store a new markup percentage | ❌ No |
| `GET` | `/api/commission` | List commission rules | ❌ No |
| `POST` | `/api/commission` | Set commission by user or role | ❌ No |
| `POST` | `/api/calculate-items` | Execute multi-tier dynamic pricing | 🔒 **Bearer Token (auth:api)** |

### Example Request (`POST /api/calculate-items`)
```json
{
  "items": [
    {
      "item_id": 1,
      "percentages": [10, 25, 50]
    }
  ]
}
```

### Example Response (`200 OK`)
```json
{
  "1": {
    "item_name": "Laptop Dell XPS",
    "original_price": 50000000,
    "prices": {
      "10": {
        "new_price": 57500000,
        "total_profit": 7500000,
        "percentage_profit": 5000000,
        "commission_profit": 2500000
      },
      "25": {
        "new_price": 65000000,
        "total_profit": 15000000,
        "percentage_profit": 12500000,
        "commission_profit": 2500000
      },
      "50": {
        "new_price": 77500000,
        "total_profit": 27500000,
        "percentage_profit": 25000000,
        "commission_profit": 2500000
      }
    }
  }
}
```

---

## 💻 Installation & Setup

1. **Clone the repository:**
   ```bash
   git clone https://github.com/nargesss82/item-pricing-api-in-laravel.git
   cd item-pricing-api-in-laravel
   ```

2. **Install Composer dependencies:**
   ```bash
   composer install
   ```

3. **Environment Setup:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Run Database Migrations & Passport Setup:**
   ```bash
   php artisan migrate
   php artisan passport:client --personal --name="Pricing Client"
   ```

5. **Start Development Server:**
   ```bash
   php artisan serve
   ```
   Visit `http://localhost:8000` to access the interactive API Playground.
