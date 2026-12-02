# Growthline

Growthline stores a metric name, the week, the number, and the note.

![List of Growth Metrics records in Growthline](docs/screenshots/list.svg)

![New Growth form in Growthline](docs/screenshots/form.svg)

![Pocket view of Growthline](docs/screenshots/pocket.svg)

Growthline is the Growth Metrics for a person in Chattogram. The only working list in the admin is **Growth**. Records live in `growth_metrics`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Growthline when they need metric written down before the day moves on. Growthline stores a metric name, the week, the number, and the note. The city on the home page is Chattogram because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Growth, and add a row. Each row is one growth metrics entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Growthline screens, not a shared mock. The list shows saved rows. The form shows a new growth entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Metric, Week, Number, Note.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Metric | `metric` | string | free value |
| Week | `week_of` | date | free value |
| Number | `number` | decimal | free value |
| Note | `note` | text | free value |

- **Metric** (`metric`) is the string a person fills when they are working in Growthline. On the Growth screen it is not optional decoration. Example: Metric 1.
- **Week** (`week_of`) is the date a person fills when they are working in Growthline. On the Growth screen it is not optional decoration. Example: 2026-12-02.
- **Number** (`number`) is the decimal a person fills when they are working in Growthline. On the Growth screen it is not optional decoration. Example: 18.50.
- **Note** (`note`) is the text a person fills when they are working in Growthline. On the Growth screen it is not optional decoration. Example: Notes for note on record 1..

## A worked week

| Metric | Week | Number | Note |
| --- | --- | --- | --- |
| Metric 1 | 2026-12-02 | 18.50 | Notes for note on record 1. |
| Metric 2 | 2026-12-03 | 36.50 | Notes for note on record 2. |
| Metric 3 | 2026-12-04 | 54.50 | Notes for note on record 3. |

Read the first row as a real entry a person in Chattogram would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many growth rows exist.
3. Open **Growth**.
4. Create a row. Start with **Metric**.
5. Fill Week, Number, Note.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Growthline does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on growth metrics.

## Road ahead

- Export the `growth_metrics` table when a person asks for their own copy.
- Remind Chattogram users the day before a dated **Week** falls due.
- Let two people share one Growthline login without overwriting each other's last edit.
- Add a quiet weekly email that lists open growth rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

