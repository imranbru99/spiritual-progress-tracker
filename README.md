# Pathmark

Pathmark reviews one week of practice, the tradition you were following, the minutes, and the obstacle you will name honestly.

![List in Pathmark](docs/screenshots/list.svg)

![Form in Pathmark](docs/screenshots/form.svg)

![Pocket view of Pathmark](docs/screenshots/pocket.svg)

Pathmark is a Multi-faith desk for **Spiritual Progress Tracker**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Progress** and **Circle**.

## The work this week

The first week of December 2026 holds Advent, Hanukkah from sunset on 4 December, and Bodhi Day on 8 December. Ramadan 1448 is expected in February 2027, subject to moon sighting. Each row in this desk keeps the tradition's own calendar beside the Gregorian date.

In Pathmark, that week is not a banner. You open **Progress** and write **Week** while the date is still true. Pathmark reviews one week of practice, the tradition you were following, the minutes, and the obstacle you will name honestly.

## Screens

The three pictures are this product. The list shows saved progress rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Week | `week_label` | string | written by the steward |
| Week of | `week_of` | date | written by the steward |
| Tradition | `tradition` | string | written by the steward |
| Minutes | `minutes` | int | written by the steward |
| Obstacle | `obstacle` | string | written by the steward |
| Kept the aim | `kept` | bool | written by the steward |
| Review | `review` | text | written by the steward |

**Week.** On the Progress form this is the string a steward fills for Pathmark. A saved example from the seeder looks like: Week 1.

**Week of.** On the Progress form this is the date a steward fills for Pathmark. A saved example from the seeder looks like: 2026-12-02.

**Tradition.** On the Progress form this is the string a steward fills for Pathmark. A saved example from the seeder looks like: Tradition 1.

**Minutes.** On the Progress form this is the int a steward fills for Pathmark. A saved example from the seeder looks like: 3.

**Obstacle.** On the Progress form this is the string a steward fills for Pathmark. A saved example from the seeder looks like: Obstacle 1.

**Kept the aim.** On the Progress form this is the bool a steward fills for Pathmark. A saved example from the seeder looks like: yes.

**Review.** On the Progress form this is the text a steward fills for Pathmark. A saved example from the seeder looks like: Notes for review on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Week | Week of | Tradition | Minutes | Obstacle | Kept the aim | Review |
| --- | --- | --- | --- | --- | --- | --- |
| Week 1 | 2026-12-02 | Tradition 1 | 3 | Obstacle 1 | yes | Notes for review on record 1. |
| Week 2 | 2026-12-03 | Tradition 2 | 7 | Obstacle 2 | no | Notes for review on record 2. |
| Week 3 | 2026-12-04 | Tradition 3 | 11 | Obstacle 3 | yes | Notes for review on record 3. |

The seeder writes these three rows, plus three people on the circle desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Circle** keeps the people around the practice: name, role, community, a way to reach them, whether they are active, and a short note. Roles for this faith are member, guide, host, student, guest. A record in Progress can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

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
2. Sign in. The dashboard counts progress rows and circle.
3. Open **Progress**. Edit a seeded row or create one.
4. Fill Week, Week of, Tradition, Minutes, Obstacle, Kept the aim, Review.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Circle** and check that the people on the rota are still marked active.

## Honest limits

Traditions are not merged into one liturgy. A row names its tradition and its own date.

Pathmark does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `path_weeks` when a household asks for its own copy.
- Remind stewards the day before a dated **Week of** falls due.
- Let two people edit the same Pathmark row without overwriting each other’s last note.
- Keep a weekly digest that lists open progress rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

