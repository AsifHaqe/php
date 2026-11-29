# Healthcare Project – Module 3 Updated Build

## Run locally

1. Extract this ZIP and open the `php-main` folder in VS Code.
2. Copy `.env.example` to `.env` if `.env` does not already exist.
3. Configure the database values in `.env` to match your local MySQL database.
4. Install PHP dependencies and generate the application key:

   ```bash
   composer install
   php artisan key:generate
   ```

5. Install and compile frontend assets (recommended):

   ```bash
   npm install
   npm run build
   ```

   The login/register guest layout has a Tailwind CDN fallback if the Vite manifest has not yet been generated. Building assets locally is still recommended for normal use.

6. Run database migrations, then start Laravel:

   ```bash
   php artisan migrate
   php artisan serve
   ```

   Back up your database before running migrations against an existing database.

## Where to find Module 3

- Admin dashboard: Staff Management, Salary Management, and Payroll are in the admin sidebar.
- Doctor account: after an active doctor account logs in, the application redirects to the doctor's daily schedule.
- Public website: approved and active doctors are displayed in the existing homepage doctor section.

The admin pages require a user whose `usertype` is `1`. Doctor accounts use `usertype` `2`. Normal registered patient accounts use the existing default user type.

## Navigation fixes

The existing static About Us, Doctors, Contact, and M.H.P pages are kept in `public/html`. The homepage navigation now points to those actual files, and their Home links return to the Laravel homepage. The visual design and page content have not been redesigned.
