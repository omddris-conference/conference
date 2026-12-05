# Conference Website - Web Development mini-project

Team: Ouail Mohamed Djihad DRIS (team leader), Khalil RAHAL, Abdessamed HARKAT, Yacine KANNAS

Team repository on GitHub: https://github.com/omddris-conference/conference (private)

Teacher review: Sunday 6 December 2026

---

## 1. Who owns which files

Each member changes only their own files. On GitHub, an automatic check (`check-files`) turns a pull request red if a member changes a file that is not theirs.

| File | Page | Owner |
|---|---|---|
| `database.sql` | Database (6 tables + demo data) | Ouail |
| `db.php` | Database connection only | Ouail |
| `functions.php` | Conference info (`$conf`) and shared functions: `clean()`, `takenSeats()`, `remainingSeats()`, `hasSeatLimit()`, `lockSeats()`, `unlockSeats()` | Ouail |
| `admin/admin_functions.php` | Organizer-only functions: `takesSeat()`, `statusChangeError()`, `promoteWaitingList()`, `setFlash()`, `showFlash()`, `statusBadge()` | Ouail |
| `register.php` | Registration form and its PHP processing | Ouail |
| `admin/login.php`, `logout.php`, `check.php` | Organizer login | Ouail |
| `admin/index.php` | Dashboard (statistics) | Ouail |
| `admin/registrations.php`, `edit_registration.php` | List, search, status, edit, delete | Ouail |
| `admin/conference.php`, `team.php`, `programme.php`, `speakers.php` | Edit the conference content | Ouail |
| `admin/messages.php`, `export.php` | Contact messages and CSV export (bonus) | Ouail |
| `js/admin.js` | Delete confirmation in the organizer space | Ouail |
| `index.php`, `js/home.js` | Home page and countdown | Khalil |
| `programme.php` | Programme | Khalil |
| `speakers.php` | Speakers | Khalil |
| `venue.php` | Venue and map | Abdessamed |
| `faq.php`, `js/faq.js` | FAQ | Abdessamed |
| `gallery.php`, `images/gallery/` | Photo gallery | Abdessamed |
| `contact.php`, `js/contact.js` | Contact form | Abdessamed |
| `header.php`, `footer.php` | Menu and footer of the public pages | Yacine |
| `admin/header.php`, `admin/footer.php` | Menu of the organizer space | Yacine |
| `css/style.css`, `images/avatar.png` | Design of every page (computer and phone) | Yacine |
| `js/register.js` | Registration form checks in jQuery | Yacine |

Need a change in a file that is not yours (for example a style in `css/style.css`)? Ask its owner in the group chat.

The design uses **Bootstrap 5** (classes such as `container`, `row`, `col-md-6`, `card`, `btn`, `form-control`, `table`, `alert`, `badge`). `css/bootstrap.min.css`, `js/bootstrap.bundle.min.js` and `js/jquery.min.js` are library files: nobody edits them. Our own styles go in `css/style.css`.

---

## 2. Team members: one-time setup (XAMPP + Git)

Do these steps once, in this order. It takes about 30 minutes.
In every command and address below, replace `YOUR_USERNAME` with your own GitHub username.

### Step 1 - Install XAMPP (Apache + PHP + MySQL)

1. Go to https://www.apachefriends.org and download **XAMPP for Windows** (PHP 8 version).
2. Run the installer. Keep the default folder `C:\xampp`. Keep the default components (Apache, MySQL, PHP, phpMyAdmin).
3. If Windows Firewall asks, click **Allow access**.
4. Open the **XAMPP Control Panel** (Start menu).
5. Click **Start** next to **Apache** and next to **MySQL**. Both names must turn green.
6. Check: open http://localhost in your browser. The XAMPP welcome page must appear.

Important: do not run WAMP and XAMPP at the same time; they use the same ports.

### Step 2 - Install Git and prepare VS Code

1. Download **Git for Windows** from https://git-scm.com/download/win and install it with the default options.
2. Open VS Code. Open Extensions (Ctrl+Shift+X), search **GitHub Pull Requests** (publisher: GitHub) and install it.
3. Open a terminal in VS Code (menu **Terminal > New Terminal**) and type these two lines once, with your own name and the email of your GitHub account:

```bash
git config --global user.name "Your Name"
git config --global user.email "your-github-email@example.com"
```

Every commit is signed with this name, so the team leader and the teacher can see who wrote what.

### Step 3 - Join the team on GitHub

1. Open the email from GitHub inviting you to join **omddris-conference** and click **Join omddris-conference**.
   No email? Open https://github.com/orgs/omddris-conference/invitation while signed in and click **Join**.
2. Check: https://github.com/omddris-conference/conference opens and shows the project files.

You can read the team repository, but you cannot change it directly. You work in your own copy (a fork) and send your changes with pull requests.

### Step 4 - Create your fork

1. On https://github.com/omddris-conference/conference click **Fork** (top-right).
2. Owner: your account. Repository name: keep `conference`. Click **Create fork**.
3. Your fork is now at `https://github.com/YOUR_USERNAME/conference`.

### Step 5 - Download your fork into XAMPP (clone)

1. In VS Code press **Ctrl+Shift+P**, type **Git: Clone** and press Enter.
2. Paste the address of **your fork**: `https://github.com/YOUR_USERNAME/conference.git` and press Enter.
   Do not use the team address `omddris-conference/conference`: you cannot send changes to it.
3. In the folder window choose `C:\xampp\htdocs` and click **Select as Repository Destination**.
4. If a browser window asks you to sign in to GitHub, sign in and click **Authorize**.
5. When VS Code asks "Would you like to open the cloned repository?", click **Open**.

The project is now in `C:\xampp\htdocs\conference`.

### Step 6 - Create the database and open the site

1. In the XAMPP Control Panel, Apache and MySQL must be green.
2. Open http://localhost/phpmyadmin, click **Import**, choose `C:\xampp\htdocs\conference\database.sql`, click **Import** at the bottom.
3. Open http://localhost/conference: the home page with the countdown must appear.
4. Open http://localhost/conference/admin and log in with your account (see "Organizer accounts" in section 4).

`db.php` already uses the XAMPP default settings (user `root`, no password), so you have nothing to change.

### Step 7 - Check that everything is ready

- The bottom-left corner of VS Code shows `main`.
- The Source Control panel (Ctrl+Shift+G) shows no changes.
- Tell Ouail in the group chat that you are ready.

---

## 3. Team members: daily work

Follow this routine for every task. One task = one pull request. Wait until your pull request is merged before starting the next one.

1. **Start XAMPP.** Open the XAMPP Control Panel and start **Apache** and **MySQL**.
2. **Update your fork on GitHub.** Open `https://github.com/YOUR_USERNAME/conference` and click **Sync fork > Update branch**. If it says "This branch is not behind", there is nothing to do.
3. **Update your PC.** In VS Code, Source Control (Ctrl+Shift+G) > **...** menu > **Pull**.
   If Ouail says `database.sql` changed, import it again in phpMyAdmin (Step 6.2).
4. **Work.** Change only your own files (table in section 1). Save with Ctrl+S.
5. **Test.** Open your page at http://localhost/conference and press **Ctrl+F5** to reload it with your latest CSS and JavaScript.
6. **Commit.** In Source Control, type a short message that says what you did (for example "Add real gallery photos") and click **Commit**. If VS Code asks to stage all changes, click **Yes**.
7. **Send to your fork.** Click **Sync Changes**.
8. **Open a pull request.** On `https://github.com/YOUR_USERNAME/conference` click **Contribute > Open pull request**. Check the line at the top: base repository `omddris-conference/conference`, base `main`, head repository `YOUR_USERNAME/conference`, compare `main`. Write a title and click **Create pull request**.
9. **Wait for green.** On the pull request page, the `check-files` check runs within a minute.
   - Green: tell Ouail it is ready. He reads it and merges it.
   - Red: click **Details** to see the `NOT ALLOWED` file, undo your change to that file, then commit and sync again. The same pull request updates by itself.
10. **After Ouail merges**, start again at step 2 for your next task.

### Common problems

| Problem | Fix |
|---|---|
| Apache does not start (port 80 is busy) | Close Skype and any other web server (WAMP, IIS). Or in XAMPP: Apache **Config > httpd.conf**, change `Listen 80` to `Listen 8080`, save, start Apache, and use http://localhost:8080/conference |
| MySQL does not start (port 3306 is busy) | Stop the other MySQL server (for example WAMP) and start MySQL again in XAMPP |
| "Database connection error" on the site | Start MySQL in XAMPP, then import `database.sql` (Step 6.2) |
| "Permission denied" or "403" when you click Sync Changes | Your PC is linked to the team repository instead of your fork. In the VS Code terminal: `git remote set-url origin https://github.com/YOUR_USERNAME/conference.git`, then sync again |
| `check-files` is red | You changed a file that is not yours. Undo it, commit, sync |
| "Your local changes would be overwritten" when you pull | Commit your work first (steps 6 and 7), then pull |
| My change does not appear in the browser | Press Ctrl+F5. Check that you saved the file and that it is in `C:\xampp\htdocs\conference` |
| Sync fork offers "Discard commits" | Click it only if all your work is already merged; otherwise ask Ouail |

---

## 4. Database

| Table | Content |
|---|---|
| `organisateurs` | Organizing team + login accounts |
| `conference_info` | One row with the conference information |
| `programme` | Sessions (title, speaker, room, day, time) |
| `intervenants` | Speakers (name, photo, biography, topic) |
| `inscriptions` | Registrations (status: Pending, Confirmed, Refused, Waiting) |
| `messages_contact` | Messages from the contact form |

### Organizer accounts

`database.sql` creates one account per team member. Log in at http://localhost/conference/admin.

| Organizer | Role | Email | Password |
|---|---|---|---|
| Ouail Mohamed Djihad DRIS | General Chair | `ouail@conference.dz` | `Admin@2026` |
| Khalil RAHAL | Communication Chair | `khalil@conference.dz` | `Admin@2026` |
| Abdessamed HARKAT | Registration Chair | `abdessamed@conference.dz` | `Admin@2026` |
| Yacine KANNAS | Program Chair | `yacine@conference.dz` | `Admin@2026` |

Passwords are stored hashed with `password_hash()` and checked with `password_verify()` in `admin/login.php`.

### Remaining seats and waiting list

Remaining seats = capacity - (Confirmed + Pending registrations).

The capacity can be left empty in the organizer space (Conference information): seats are then unlimited, nobody goes to the waiting list, and the remaining seats are not shown on the public pages.

Waiting list (bonus 3.11): when there are no seats left, a new registration is saved with the status `Waiting` (shown as "Waiting list"). When a seat becomes free (a registration is refused, deleted or the capacity is increased or emptied), `promoteWaitingList()` in `admin/admin_functions.php` moves the oldest waiting registrations to `Pending`.

## 5. Security (spec 3.9)

- Every field is checked again in PHP.
- `clean()` removes HTML tags; `htmlspecialchars()` is used when displaying data.
- All queries use PDO prepared statements.
- Email checked with `filter_var()`.
- Student certificate: real type checked with `mime_content_type()` (PDF, JPG, PNG), maximum 2 MB, saved in `uploads/attestations/`, only the path is saved in the database.
- Passwords are hashed with `password_hash()` and checked with `password_verify()`.