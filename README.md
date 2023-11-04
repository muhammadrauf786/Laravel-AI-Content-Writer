# Laravel AI Content Writer

A lightweight Laravel SaaS application designed for marketers and SEO specialists. Users can generate fully formatted, SEO-optimized blog posts by simply providing a keyword, target length, and desired tone. The app connects to OpenAI and saves the output locally via Eloquent ORM.

## Features
- **Form Submission:** Simple dashboard to input a keyword (e.g., "Best Running Shoes 2026"), tone (e.g., "Professional"), and length.
- **OpenAI Integration:** Utilizes the `openai-php/laravel` community package to generate long-form markdown articles.
- **Asynchronous Generation:** Built with a queue/job architecture in mind to prevent PHP execution timeouts during long LLM inferences.
- **Database Storage:** Saves generated content via Eloquent (`App\Models\Post`).

## Setup & Installation
1. Install dependencies:
   ```bash
   composer install
   ```
2. Copy the environment file and generate the key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Add your OpenAI Key to `.env`:
   ```text
   OPENAI_API_KEY="sk-..."
   ```
4. Run migrations:
   ```bash
   php artisan migrate
   ```
5. Start the server:
   ```bash
   php artisan serve
   ```
