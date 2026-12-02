# Franchise

Franchise tracks a unit, the owner, the fee, and the last audit date.

![List of Franchise Tools records in Franchise](docs/screenshots/list.svg)

![New Franchise form in Franchise](docs/screenshots/form.svg)

![Pocket view of Franchise](docs/screenshots/pocket.svg)

Franchise is the Franchise Tools for a person in Penang. The only working list in the admin is **Franchise**. Records live in `franchise_units`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Franchise when they need unit written down before the day moves on. Franchise tracks a unit, the owner, the fee, and the last audit date. The city on the home page is Penang because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Franchise, and add a row. Each row is one franchise tools entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Franchise screens, not a shared mock. The list shows saved rows. The form shows a new franchise entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Unit, Owner, Fee, Last audit.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Unit | `unit` | string | free value |
| Owner | `owner` | string | free value |
| Fee | `fee` | decimal | free value |
| Last audit | `last_audit` | date | free value |

- **Unit** (`unit`) is the string a person fills when they are working in Franchise. On the Franchise screen it is not optional decoration. Example: Unit 1.
- **Owner** (`owner`) is the string a person fills when they are working in Franchise. On the Franchise screen it is not optional decoration. Example: Owner 1.
- **Fee** (`fee`) is the decimal a person fills when they are working in Franchise. On the Franchise screen it is not optional decoration. Example: 18.50.
- **Last audit** (`last_audit`) is the date a person fills when they are working in Franchise. On the Franchise screen it is not optional decoration. Example: 2026-12-02.

## Sample entries

| Unit | Owner | Fee | Last audit |
| --- | --- | --- | --- |
| Unit 1 | Owner 1 | 18.50 | 2026-12-02 |
| Unit 2 | Owner 2 | 36.50 | 2026-12-03 |
| Unit 3 | Owner 3 | 54.50 | 2026-12-04 |

Read the first row as a real entry a person in Penang would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many franchise rows exist.
3. Open **Franchise**.
4. Create a row. Start with **Unit**.
5. Fill Owner, Fee, Last audit.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Franchise does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on franchise tools.

## Later

- Export the `franchise_units` table when a person asks for their own copy.
- Remind Penang users the day before a dated **Owner** falls due.
- Let two people share one Franchise login without overwriting each other's last edit.
- Add a quiet weekly email that lists open franchise rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

