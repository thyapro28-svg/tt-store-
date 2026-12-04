# T.T Store Topup

A small PHP/MySQL gaming top-up store starter.

## Included
- Store homepage with Roblox packages (90, 190 and 400 Robux).
- Customer registration and login.
- Order requests saved with a pending status.
- Customer dashboard to view order history.
- USD/KHR price display switcher on the homepage.

## Run in GitHub Codespaces
1. Open this repository in Codespaces.
2. Open the terminal.
3. Run `php -S 0.0.0.0:8000` from the project folder.
4. Open the forwarded port 8000 preview.

The homepage can be previewed without a database. Registration, login and order submission need a configured MySQL database.

## Database setup
1. Create a MySQL database and a database user with access to it at your hosting provider.
2. Import `database.sql` into that database using the provider's database tool (such as phpMyAdmin).
3. Put the database host, database name, username and password into `config/database.php`.
4. Keep real database credentials private. Never commit them to a public GitHub repository.

## Important
- Orders are requests and remain pending until the store confirms them.
- No live payment gateway or automatic delivery is connected.
- Do not ask customers for their Roblox password.
- Only add a real payment provider after the account owner has completed the provider's official setup and received its integration instructions.
- Mobile Legends and Free Fire are marked coming soon; only the listed Roblox packages can currently be ordered.
