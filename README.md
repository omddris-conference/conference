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
| `register.php` | Registration form and its PHP processing | Ouail |
| `contact.php` | Contact form and saving messages | Ouail |
| `admin/login.php`, `logout.php`, `check.php` | Organizer login | Ouail |
| `admin/index.php` | Dashboard (statistics) | Ouail |
| `admin/registrations.php`, `edit_registration.php` | List, search, status, edit, delete | Ouail |
| `admin/conference.php`, `team.php`, `programme.php`, `speakers.php` | Edit the conference content | Ouail |
| `admin/messages.php`, `export.php` | Contact messages and CSV export (bonus) | Ouail |
| `index.php` | Home, countdown, presentation, team | Khalil |
| `programme.php`, `speakers.php`, `venue.php` | Programme, speakers, venue map | Khalil |
| `js/script.js` | jQuery: countdown, FAQ, form checks, delete confirmation | Abdessamed |
| `faq.php` | FAQ page | Abdessamed |
| `header.php`, `footer.php` | Menu and footer of the public pages | Abdessamed |
| `css/style.css` | Design of every page (computer and phone) | Yacine |
| `images/`, `gallery.php` | Photos and gallery page | Yacine |
| `admin/header.php`, `admin/footer.php` | Menu of the organizer space | Yacine |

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
