<div align="center">

<img src="https://capsule-render.vercel.app/api?type=waving&color=gradient&customColorList=6,11,20&height=220&section=header&text=Decision%20Matrix&fontSize=56&fontColor=ffffff&animation=fadeIn&fontAlignY=38&desc=Physics%20Project%20Prioritization&descAlignY=58&descAlign=50" width="100%" alt="Decision Matrix Header"/>

<a href="https://git.io/typing-svg">
  <img src="https://readme-typing-svg.demolab.com?font=Fira+Code&weight=600&size=22&pause=1000&color=36BCF7&center=true&vCenter=true&width=700&lines=Rate+physics+projects;Weight+five+criteria;Find+the+best+topic+%F0%9F%8F%86" alt="Typing SVG" />
</a>

<br/>

![PHP](https://img.shields.io/badge/PHP-7.4%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL%20%2F%20MariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Dependencies](https://img.shields.io/badge/Dependencies-none-success?style=for-the-badge)
![License](https://img.shields.io/badge/License-TBD-lightgrey?style=for-the-badge)

<p><i>Built as the result of a bet against the design team. We won the bet 🏆</i></p>

</div>

---

## ✨ Features

| | Feature | Description |
|:-:|---|---|
| 🔐 | **Role-based login** | Administrator (can edit) and student (view only) |
| 📝 | **Project management** | Add topics, change ratings, delete projects with a confirmation prompt |
| 🥇 | **Automatic ranking** | Total score from ratings and weights, top 3 in gold, silver and bronze |
| 🎨 | **Color-coded ratings** | Scores from 1 to 10 on a color scale, with a legend on the page |
| 📱 | **Responsive design** | Table on laptops, cards on phones, fonts and spacing adapt to the screen |
| 🪶 | **Zero dependencies** | No CDN links, no frameworks, no external fonts or icons |

## 🔄 How it works

```mermaid
flowchart LR
    A[🔑 Login] --> B{Role?}
    B -->|Administrator| C[✏️ matrix.php<br/>edit]
    B -->|Student| D[👀 ansicht.php<br/>view]
    C --> E[🏆 Ranking]
    D --> E
```

## 📊 Evaluation Criteria

| Criterion | Scale |
|---|---|
| 💰 Costs | 1 = high, 10 = low |
| 💡 Aha moment | 1 = low, 10 = high |
| 🛠️ Feasibility | 1 = hard, 10 = easy |
| ↩️ Reversibility | 1 = hard, 10 = easy |
| ⏱️ Time required | 1 = high, 10 = low |

> **Calculating the total score:** each rating is multiplied by its weight, and the results are added together. The weights are stored in the table `tbl_prioritaeten`. For the color, the sum is scaled to a range of 1 to 10, relative to the maximum possible score.

## 🧰 Requirements

- ![PHP](https://img.shields.io/badge/-PHP%207.4%2B-777BB4?style=flat-square&logo=php&logoColor=white) with the `mysqli` and `mbstring` extensions (PHP 8.x recommended)
- ![MySQL](https://img.shields.io/badge/-MySQL%20%2F%20MariaDB-4479A1?style=flat-square&logo=mysql&logoColor=white)
- For local use: XAMPP, WAMP or MAMP

## 🚀 Installation

<details>
<summary><b>Step-by-step guide</b> (click to expand)</summary>

**1. Place the repository** in your web directory, e.g. `C:\xampp\htdocs\decision-matrix`.

**2. Import the database:** In phpMyAdmin, import `data.sql`. It creates the database `data_physik`, the tables and sample data.

> ⚠️ The file first drops an existing database named `data_physik`. Make a backup beforehand if needed.

**3. Configure the connection:** In `common.php`, adjust the constants `DB_HOST`, `DB_USER`, `DB_PASS` and `DB_NAME`. The file contains commented example values for an online server.

**4. Start the app:** open `http://localhost/decision-matrix/` in your browser.

</details>

## 🔑 Login

Users and passwords are defined in the `$users` array in `index.php`. **Change them before publishing the app.**

| Role | Destination after login |
|---|---|
| 🛡️ Administrator | `matrix.php` (edit) |
| 🎓 Student | `ansicht.php` (view) |

## 🗂️ Project Structure

```
decision-matrix/
├── 🔑 index.php      Login with role selection
├── ✏️ matrix.php     Edit page (administrator only)
├── 👀 ansicht.php    View page (all logged-in users, read-only)
├── 🧪 test.php       Test page with alternative table schema (administrator only)
├── 🚪 logout.php     Ends the session
├── 📋 board.php      Shared table logic for edit, view and test pages
├── ⚙️ common.php     Database connection, login check, header, footer, messages
├── 🎨 style.css      Styling and responsive rules
├── ✨ app.js         Background animation, typing effect, confirmations, input colors
└── 🗄️ data.sql       Database structure and sample data
```

## 🗄️ Database

| Table | Content |
|---|---|
| `tbl_entscheidungstabelle` | Projects with their ratings (1–10) |
| `tbl_prioritaeten` | Weights of the five criteria |
| `qry_auswertung` | View listing projects with their total score (not used by the app, but available for direct analysis) |

> Table and column names are mapped in the `$SCHEMAS` array in `common.php`. If the schema changes, only this array needs to be updated.

## 🎬 Demo

<div align="center">

<!-- Record a GIF (e.g. with ScreenToGif or LICEcap) and save it as docs/demo.gif -->
<img src="docs/demo.gif" width="80%" alt="Demo of the Decision Matrix" onerror="this.style.display='none'"/>

</div>

## 🛡️ Security Notes

This is a school project intended for a protected environment. Before any public use:

- [ ] Store passwords with `password_hash()` and verify them with `password_verify()`
- [ ] Do not keep database credentials in the code. Load them from a file outside the web directory
- [ ] Remove the test page `test.php`

**Already implemented:** ✅ access control on all pages · ✅ CSRF protection · ✅ HTML output escaping · ✅ type checking of numbers · ✅ escaped database queries

## 📜 License

Not yet decided.

---

<div align="center">

**Author:** [Kraptukrait](https://github.com/Kraptukrait)

<img src="https://capsule-render.vercel.app/api?type=waving&color=gradient&customColorList=6,11,20&height=120&section=footer" width="100%" alt="Footer"/>

</div>
