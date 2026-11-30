# Conference Website - Web Development mini-project

Team: Ouail Mohamed Djihad DRIS, Khalil RAHAL, Abdessamed HARKAT, Yacine KANNAS

## Installation

1. Start WAMP (green icon).
2. Open http://localhost/phpmyadmin, click **Import**, choose `database.sql`, click **Go**.
3. Open the website: http://localhost/conference
4. Organizer space: http://localhost/conference/admin

Organizer accounts (password for all: `Admin@2026`):

- ouail@conference.dz
- khalil@conference.dz
- abdessamed@conference.dz
- yacine@conference.dz

If the database connection fails, check `db.php` (user `root`, empty password).

## Files

| File | Page | Owner |
|---|---|---|
| `database.sql` | Database (6 tables + demo data) | Ouail |
| `db.php` | Database connection + `clean()` function | Ouail |
| `register.php` | Registration form and its PHP processing | Ouail + Abdessamed |
| `admin/login.php`, `logout.php`, `check.php` | Organizer login | Ouail |
| `admin/index.php` | Dashboard (statistics) | Ouail |
| `admin/registrations.php` | List, search, status, delete | Ouail |
| `admin/edit_registration.php` | Edit a registration | Ouail |
| `index.php` | Home, countdown, presentation, team | Khalil |
| `programme.php`, `speakers.php`, `venue.php`, `faq.php`, `gallery.php` | Public pages | Khalil |
| `header.php`, `footer.php`, `css/style.css` | Layout and design | Khalil |
| `contact.php` | Contact form | Abdessamed |
| `js/script.js` | jQuery: countdown, FAQ, form validation | Abdessamed + Khalil |
| `admin/messages.php` | Contact messages (bonus) | Abdessamed |
| `admin/conference.php` | Edit conference information | Yacine |
| `admin/team.php` | Edit the organizing team | Yacine |
| `admin/programme.php` | Add / edit / delete sessions | Yacine |
| `admin/speakers.php` | Add / edit / delete speakers | Yacine |
| `admin/export.php` | CSV export (bonus) | Yacine |
| `admin/header.php`, `admin/footer.php` | Organizer layout | Yacine |

## Database

| Table | Content |
|---|---|
| `organisateurs` | Organizing team + login accounts |
| `conference_info` | One row with the conference information |
| `programme` | Sessions (title, speaker, room, day, time) |
| `intervenants` | Speakers (name, photo, biography, topic) |
| `inscriptions` | Registrations (status: Pending, Confirmed, Refused) |
| `messages_contact` | Messages from the contact form |

Remaining seats = capacity - (Confirmed + Pending registrations).

## Security (spec 3.9)

- Every field is checked again in PHP.
- `clean()` removes HTML tags; `htmlspecialchars()` is used when displaying data.
- All queries use PDO prepared statements.
- Email checked with `filter_var()`.
- Student certificate: real type checked with `mime_content_type()` (PDF, JPG, PNG), maximum 2 MB, saved in `uploads/attestations/`, only the path is saved in the database.
- Passwords are hashed with `password_hash()` and checked with `password_verify()`.
