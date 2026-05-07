# NovusStore — Redesign

Premium e-commerce redesign of the original PHP project. Drop-in replacement: same database, same routes, same backend logic — completely new UI.

## What changed
- **New design system** in `assets/css/style.css` (tokens, components, animations, admin shell)
- **Inter + Space Grotesk** typography, coral accent on warm off-white canvas
- **Reusable layout helpers** in `includes/layout.php` (head, navbar paths, cart count, image src, categories)
- **Single navbar** at `includes/navbar.php` with mega-menu, cart badge, account dropdown, mobile drawer
- **Footer** at `includes/footer.php`
- **New admin shell** with sidebar navigation
- **All pages rebuilt**: home, products list, product detail, cart, login, register, profile, sell, my products, edit product, withdraw, all admin pages

## What did NOT change
- `Connection/connection.php` — same DB credentials
- All POST/GET parameter names — forms post the same fields
- All redirects, session keys, cart logic, auth logic, admin permissions — preserved exactly
- Database schema — unchanged
- File/folder structure — unchanged so existing URLs keep working

## Setup
1. Replace your existing `Projeto/` folder with this one (back up first).
2. Make sure `assets/js/novus.js` and `includes/layout.php` are in place.
3. Open `index.php` in your browser via Apache/XAMPP — the rest works as before.

## Known pre-existing bugs (NOT fixed — preserving functionality as requested)
- `Admin/UserManagement/add_user.php` & `edit_user.php` post `Phone_Number` but DB column is `Phone_number` (lowercase n)
- `categories_management.php` paginates products via a `categories` count
- Login error messages still appear in English in some flows

Tell me if you want any of these patched.
