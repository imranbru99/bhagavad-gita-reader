# Gitapage

Gitapage keeps one chapter and verse of the Gita, the commentary you used, and the line you want to remember tomorrow.

![List in Gitapage](docs/screenshots/list.svg)

![Form in Gitapage](docs/screenshots/form.svg)

![Pocket view of Gitapage](docs/screenshots/pocket.svg)

Gitapage is a Hinduism desk for **Bhagavad Gita Reader**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Gita** and **Families**.

## The work this week

Diwali 2026 fell on 8 November. Early December is Margashirsha, after the lamps, with Pausha and Makar Sankranti still ahead in January 2027. A temple office still takes tithi and nakshatra from its local panchang, not from a single national clock.

In Gitapage, that week is not a banner. You open **Gita** and write **Chapter and verse** while the date is still true. Gitapage keeps one chapter and verse of the Gita, the commentary you used, and the line you want to remember tomorrow.

## Screens

The three pictures are this product. The list shows saved gita rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Chapter and verse | `verse_ref` | string | written by the steward |
| Read | `read_on` | date | written by the steward |
| Commentary | `commentary` | string | written by the steward |
| Line to keep | `kept_line` | string | written by the steward |
| Language | `language` | select | sanskrit, hindi, english, tamil |
| Will teach | `taught` | bool | written by the steward |
| Note | `note` | text | written by the steward |

**Chapter and verse.** On the Gita form this is the string a steward fills for Gitapage. A saved example from the seeder looks like: Chapter and verse 1.

**Read.** On the Gita form this is the date a steward fills for Gitapage. A saved example from the seeder looks like: 2026-12-02.

**Commentary.** On the Gita form this is the string a steward fills for Gitapage. A saved example from the seeder looks like: Commentary 1.

**Line to keep.** On the Gita form this is the string a steward fills for Gitapage. A saved example from the seeder looks like: Line to keep 1.

**Language.** On the Gita form this is the select a steward fills for Gitapage. A saved example from the seeder looks like: sanskrit.

**Will teach.** On the Gita form this is the bool a steward fills for Gitapage. A saved example from the seeder looks like: yes.

**Note.** On the Gita form this is the text a steward fills for Gitapage. A saved example from the seeder looks like: Notes for note on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Chapter and verse | Read | Commentary | Line to keep | Language | Will teach | Note |
| --- | --- | --- | --- | --- | --- | --- |
| Chapter and verse 1 | 2026-12-02 | Commentary 1 | Line to keep 1 | sanskrit | yes | Notes for note on record 1. |
| Chapter and verse 2 | 2026-12-03 | Commentary 2 | Line to keep 2 | hindi | no | Notes for note on record 2. |
| Chapter and verse 3 | 2026-12-04 | Commentary 3 | Line to keep 3 | english | yes | Notes for note on record 3. |

The seeder writes these three rows, plus three people on the families desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Families** keeps the people around the practice: name, role, temple, a way to reach them, whether they are active, and a short note. Roles for this faith are family, priest, volunteer, student, guest. A record in Gita can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts gita rows and families.
3. Open **Gita**. Edit a seeded row or create one.
4. Fill Chapter and verse, Read, Commentary, Line to keep, Language, Will teach, Note.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Families** and check that the people on the rota are still marked active.

## Honest limits

Tithi changes with the panchang used by the temple. This desk stores the observance you are keeping. It does not compute planetary positions.

Gitapage does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `gita_pages` when a household asks for its own copy.
- Remind stewards the day before a dated **Read** falls due.
- Let two people edit the same Gitapage row without overwriting each other’s last note.
- Keep a weekly digest that lists open gita rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

