# Laravel Junior Developer Test

## Requirements
- PHP 8.2+
- Composer
- Laravel 11

## Setup Instructions

1. Clone the repository:
   git clone https://github.com/your-username/junior-test.git
   cd junior-test

2. Install dependencies:
   composer install

3. Copy environment file:
   cp .env.example .env

4. Generate app key:
   php artisan key:generate

5. Run migrations:
   php artisan migrate

6. Start the server:
   php artisan serve

## API Endpoints

### Products (Task 1)
| Method | URL | Description |
|--------|-----|-------------|
| GET | /api/products | List all products |
| POST | /api/products | Create a product |
| GET | /api/products/{id} | Show a product |
| PUT | /api/products/{id} | Update a product |
| DELETE | /api/products/{id} | Delete a product |

### Posts (Task 2) — Requires Authentication
| Method | URL | Description |
|--------|-----|-------------|
| GET | /api/posts | Admin sees all, Author sees own |
| POST | /api/posts | Create a post (Author only) |
| DELETE | /api/posts/{id} | Delete a post (Admin only) |

## Logic Solutions (Tasks 3 & 4)
Located in `app/Logic/Solutions.php`

### Task 3 - Longest Substring Without Repeating Characters
- Approach: Sliding window with a hash map
- Time Complexity: O(n)
- Example: Input `"abcabcbb"` → Output `3`

### Task 4 - Group Anagrams
- Approach: Sort characters of each word as a hash key
- Time Complexity: O(n * k log k)
- Example: Input `["eat","tea","tan","ate","nat","bat"]`
- Output: `[["eat","tea","ate"],["tan","nat"],["bat"]]`

## User Roles
- **author** — can create posts and view their own posts only
- **admin** — can view all posts and delete any post