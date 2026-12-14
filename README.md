# Portfolio CMS

Laravel application for the Marcellina Septya Safira portfolio. The public page keeps the original beige and brown design from `portofolio-main.zip`; portfolio content is stored in MySQL and managed through a single-admin CMS.

## Runtime

The committed dependency lock currently needs PHP 8.4.1 or newer. The project files do not change the global XAMPP PHP version or Composer dependencies. Run Composer and Artisan with a PHP CLI that satisfies the lockfile.

## Local setup

1. Start MySQL and create a database named `portfolio` (or set `DB_DATABASE` in `.env`). The sample configuration uses `127.0.0.1:3306`, user `root`, and an empty password.
2. Apply the schema, seed the original portfolio content, and create the single admin account:

   ```sh
   php artisan migrate --seed
   ```

3. The admin can also be seeded separately. This seeder refuses to create a second admin:

   ```sh
   php artisan db:seed --class="Database\Seeders\AdminUserSeeder"
   ```

4. Publish the public storage link for uploaded images:

   ```sh
   php artisan storage:link
   ```

5. Start the local server with `php artisan serve`. The public portfolio is at `/`; the admin login is at `/admin/login`.

There is no public registration route. Admin pages require an authenticated user whose `is_admin` flag is true. The seeded admin credentials are `admin@portfolio.local` / `Portofolio!2026Marcellina#Admin`; Laravel stores the password as a hash.

## Content and images

`php artisan migrate --seed` imports the profile, six skills, three projects and their technologies, six achievements, four contact links, and the website settings from the original portfolio. The original image files remain under `public/assets/images`; new uploads use Laravel's public storage disk and are served through `public/storage`.
