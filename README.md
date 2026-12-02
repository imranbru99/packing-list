# Packlist

Packlist is an item for a named trip, packed or not, and the bag it goes in.

![List of Packing List records in Packlist](docs/screenshots/list.svg)

![New Pack form in Packlist](docs/screenshots/form.svg)

![Pocket view of Packlist](docs/screenshots/pocket.svg)

Packlist is the Packing List for a person in Colombo. The only working list in the admin is **Pack**. Records live in `pack_items`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Packlist when they need trip written down before the day moves on. Packlist is an item for a named trip, packed or not, and the bag it goes in. The city on the home page is Colombo because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Pack, and add a row. Each row is one packing list entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Packlist screens, not a shared mock. The list shows saved rows. The form shows a new pack entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Trip, Item, Bag, Packed.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Trip | `trip` | string | free value |
| Item | `item` | string | free value |
| Bag | `bag` | select | cabin, checked, day |
| Packed | `packed` | bool | free value |

- **Trip** (`trip`) is the string a person fills when they are working in Packlist. On the Pack screen it is not optional decoration. Example: Trip 1.
- **Item** (`item`) is the string a person fills when they are working in Packlist. On the Pack screen it is not optional decoration. Example: Item 1.
- **Bag** (`bag`) is the select a person fills when they are working in Packlist. On the Pack screen it is not optional decoration. Example: cabin.
- **Packed** (`packed`) is the bool a person fills when they are working in Packlist. On the Pack screen it is not optional decoration. Example: yes.

## A worked week

| Trip | Item | Bag | Packed |
| --- | --- | --- | --- |
| Trip 1 | Item 1 | cabin | yes |
| Trip 2 | Item 2 | checked | no |
| Trip 3 | Item 3 | day | yes |

Read the first row as a real entry a person in Colombo would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many pack rows exist.
3. Open **Pack**.
4. Create a row. Start with **Trip**.
5. Fill Item, Bag, Packed.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Packlist does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on packing list.

## Road ahead

- Export the `pack_items` table when a person asks for their own copy.
- Remind Colombo users the day before a dated **Item** falls due.
- Let two people share one Packlist login without overwriting each other's last edit.
- Add a quiet weekly email that lists open pack rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

