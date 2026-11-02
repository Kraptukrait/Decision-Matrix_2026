# Decision Matrix – Physics Projects

A web application for evaluating and prioritizing physics project ideas against several criteria. Administrators maintain the project list and the weightings, students view the result as a ranking.

*Built as the result of a bet against the design team. We won the bet 🏆*

## Features

- **Role-based login:** Administrator (can edit) and student (view only)
- **Project management:** add new topics, change ratings, delete projects (with a confirmation prompt)
- **Automatic ranking:** total score calculated from ratings and weights, top 3 highlighted in gold, silver and bronze
- **Color-coded ratings:** scores 1 to 10 on a color scale, with a legend on the page
- **Responsive design:** table layout on laptops, card layout on phones, font sizes and spacing adapt to the screen size
- **No external dependencies:** no CDN links, no frameworks, no external fonts or icons

## Evaluation Criteria

| Criterion | Scale |
|---|---|
| Costs | 1 = high, 10 = low |
| Aha moment | 1 = low, 10 = high |
| Feasibility | 1 = hard, 10 = easy |
| Reversibility | 1 = hard, 10 = easy |
| Time required | 1 = high, 10 = low |

**Calculating the total score:** each rating is multiplied by its weight, and the results are added together. The weights are stored in the table `tbl_prioritaeten`. For the color, the sum is scaled to a range of 1 to 10, relative to the maximum possible score.

## Requirements

- PHP 7.4 or newer (PHP 8.x recommended) with the `mysqli` and `mbstring` extensions
- MySQL or MariaDB
- For local use: XAMPP, WAMP or MAMP

## Installation

1. **Place the repository** in your web directory, e.g. `C:\xampp\htdocs\decision-matrix`.

2. **Import the database:** In phpMyAdmin, import `data.sql`. It creates the database `data_physik`, the tables and sample data.
   > ⚠️ The file first drops an existing database named `data_physik`. Make a backup beforehand if needed.

3. **Configure the connection:** In `common.php`, adjust the constants `DB_HOST`, `DB_USER`, `DB_PASS` and `DB_NAME`. The file contains commented example values for an online server.

4. **Start the app:** open `http://localhost/decision-matrix/` in your browser.

## Login

Users and passwords are defined in the `$users` array in `index.php`. Change them before publishing the app.

| Role | Destination after login |
|---|---|
| Administrator | `matrix.php` (edit) |
| Student | `ansicht.php` (view) |

## Project Structure

```
decision-matrix/
├── index.php      Login with role selection
├── matrix.php     Edit page (administrator only)
├── ansicht.php    View page (all logged-in users, read-only)
├── test.php       Test page with an alternative table schema (administrator only)
├── logout.php     Ends the session
├── board.php      Shared table logic for edit, view and test pages
├── common.php     Database connection, login check, header and footer, messages
├── style.css      Styling and responsive rules
├── app.js         Background animation, typing effect, confirmations, input colors
└── data.sql       Database structure and sample data
```

## Database

| Table | Content |
|---|---|
| `tbl_entscheidungstabelle` | Projects with their ratings (1–10) |
| `tbl_prioritaeten` | Weights of the five criteria |
| `qry_auswertung` | View listing the projects with their total score (not used by the app, but available for direct analysis in the database) |

Table and column names are mapped in the `$SCHEMAS` array in `common.php`. If the schema changes, only this array needs to be updated.

## Security Notes

This is a school project intended for a protected environment. Before any public use, the following should be addressed:

- Store passwords with `password_hash()` and verify them with `password_verify()`, instead of keeping them in plain text in `index.php`
- Do not keep database credentials in the code. Load them from a configuration file outside the web directory
- Remove the test page `test.php` before publishing

Already implemented: access control on all pages, protection against forged form submissions (CSRF token), escaping of HTML output, type checking of all numbers and escaping of text in database queries.

## License

Not yet decided.

## Author

[Kraptukrait](https://github.com/Kraptukrait)
