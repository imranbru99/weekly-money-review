# Moneyfriday

Moneyfriday is a Friday note: what surprised you, what to cut, and the week total.

![List of Weekly Money Review records in Moneyfriday](docs/screenshots/list.svg)

![New Friday form in Moneyfriday](docs/screenshots/form.svg)

![Pocket view of Moneyfriday](docs/screenshots/pocket.svg)

Moneyfriday is the Weekly Money Review for a person in Helsinki. The only working list in the admin is **Friday**. Records live in `money_reviews`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Moneyfriday when they need week of written down before the day moves on. Moneyfriday is a Friday note: what surprised you, what to cut, and the week total. The city on the home page is Helsinki because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Friday, and add a row. Each row is one weekly money review entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Moneyfriday screens, not a shared mock. The list shows saved rows. The form shows a new friday entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Week of, Surprised by, Cut next, Week total.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Week of | `week_of` | date | free value |
| Surprised by | `surprised` | text | free value |
| Cut next | `cut_next` | string | free value |
| Week total | `week_total` | decimal | free value |

- **Week of** (`week_of`) is the date a person fills when they are working in Moneyfriday. On the Friday screen it is not optional decoration. Example: 2026-12-02.
- **Surprised by** (`surprised`) is the text a person fills when they are working in Moneyfriday. On the Friday screen it is not optional decoration. Example: Notes for surprised by on record 1..
- **Cut next** (`cut_next`) is the string a person fills when they are working in Moneyfriday. On the Friday screen it is not optional decoration. Example: Cut next 1.
- **Week total** (`week_total`) is the decimal a person fills when they are working in Moneyfriday. On the Friday screen it is not optional decoration. Example: 18.50.

## A worked week

| Week of | Surprised by | Cut next | Week total |
| --- | --- | --- | --- |
| 2026-12-02 | Notes for surprised by on record 1. | Cut next 1 | 18.50 |
| 2026-12-03 | Notes for surprised by on record 2. | Cut next 2 | 36.50 |
| 2026-12-04 | Notes for surprised by on record 3. | Cut next 3 | 54.50 |

Read the first row as a real entry a person in Helsinki would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many friday rows exist.
3. Open **Friday**.
4. Create a row. Start with **Week of**.
5. Fill Surprised by, Cut next, Week total.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Moneyfriday does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on weekly money review.

## Road ahead

- Export the `money_reviews` table when a person asks for their own copy.
- Remind Helsinki users the day before a dated **Surprised by** falls due.
- Let two people share one Moneyfriday login without overwriting each other's last edit.
- Add a quiet weekly email that lists open friday rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

