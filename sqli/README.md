# SQLi Mini CTF

Small two-service challenge that showcases a classic SQL injection in a PHP/MySQL login portal. This repository contains everything needed to self-host the task and a short walkthrough so you can verify the solve path.

## Requirements
- Docker and Docker Compose v2 (or `docker compose` plugin) installed locally.
- ~1 GB of free disk space for the MySQL image.

## Hosting the Challenge
1. Clone or unpack the repository on the target machine.
2. From the repository root run:
   ```bash
   docker compose up --build
   ```
   The first run builds the PHP/Apache image under `web/` and initializes the MySQL container with `db/init.sql`.
3. Browse to `http://localhost:8080` (or the host IP if running remotely). The login panel is served by the `web` service, while MySQL listens on port `3307` in case you need to inspect it manually.
4. Shut everything down with `Ctrl+C` (foreground) or `docker compose down` (detached). The seeded database persists in the `db_data` volume.

## Understanding the Vulnerability
- `web/index.php` concatenates raw `$_POST['username']` and `$_POST['password']` straight into an SQL string without escaping or prepared statements.
- Password filtering is optional: if the password field is left blank the query omits the `AND password = ...` clause, making single-parameter injections easier.
- To help CTF players the code trims inline comments correctly: any input containing `--` automatically gets a trailing space, so payloads like `admin' --` remain valid.
- `dashboard.php` reveals the flag `Securinets{enz3l_3al_zori9a}` whenever the authenticated session reports the `admin` role.

## Solving Steps
1. Open the login page at `http://localhost:8080`.
2. Submit the following payload and leave the password field empty:
   ```
   Username: admin' --
   Password:
   ```
   The resulting query becomes:
   ```sql
   SELECT id, username, role FROM users WHERE username = 'admin' -- '
   ```
   Because everything after `--` is treated as a comment, the dangling quote is ignored and the row for `admin` is returned without verifying the password.
3. The application prefers rows with the `admin` role, so the session stores `user=admin` and redirects you to `/dashboard.php`, where the flag is displayed.

You can craft alternative Boolean-based payloads (e.g. `a' OR '1'='1' --`) to dump every row, but the comment-style injection described above is the intended novice-friendly solve path.
