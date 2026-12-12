---
marp: true
size: 4:3
---

# Project 2 Plan

**Submission Deadline:** December 11

**Find the exact dates yourself** in `Canvas/Information/ASE 230 Schedule`
(HW4, HW5, Midterm 2, Project 2). The dates are not given in this file or in HW4.
Canvas is the official source for exact deadlines.

---

## Course Deadlines (from Canvas)

| Item | Due date |
|---|---|
| HW4 | October 16 |
| HW5 | November 27 |
| Midterm 2 | December 2 |
| Project 2 | December 11 |

---

## Your Project 2 Submission Date

1. **When (Plan):**  December 10
2. **When (Actual):** December 11
3. **Comment:**

---

## Planned API Endpoints

Project 2 re-implements your **Project 1 API** in Laravel. List the **10 resource
endpoints** you will implement. Mark Bearer-token-protected endpoints with `*`
(at least 2 required). `POST /api/login` and `POST /api/logout` are extra and do
not count toward the 10. Leave "Implemented On" blank for now — in Project 2 you
will fill in the actual date you finished each endpoint.

Example format (replace `<resources>` with **your own** resource name):

```txt
* means Bearer token required
GET /api/<resources> → Get all <resources>
GET /api/<resources>/1 → Get one <resource> by ID
POST /api/<resources> → Create a new <resource> *
PUT /api/<resources>/1 → Update a <resource> *
DELETE /api/<resources>/1 → Delete a <resource> *
```

**Do not use `students` / `courses`** (the example domain) — use your own Project 1 domain.
If you use it, **Assignment 4 is graded as 0%**.

Final result: the 9 Project 1 endpoints plus 2 new loan endpoints = **11 resource endpoints**, 7 of them protected (`*`).
`login` and `logout` are extra.

| # | Project 1 endpoint | Laravel endpoint (`/api/...`) | Bearer | Implemented On |
|---|--------------------|-------------------------------|:---:|---|
| – | POST /auth | Route::post('/login', [AuthController::class, 'login']); |  | November 20 |
| – | (new in Project 2) | Route::post('/logout', [AuthController::class, 'logout']); | * | November 20 |
| 1 | GET /books | Route::get('/books', [BookController::class, 'index']); |  | November 15 |
| 2 | GET /books/{id} | Route::get('/books/{book}', [BookController::class, 'show']); |  | November 15 |
| 3 | POST /books | Route::post('/books', [BookController::class, 'store']); | * | November 15 |
| 4 | PUT /books/{id} | Route::put('/books/{book}', [BookController::class, 'update']); | * | November 15 |
| 5 | PATCH /books/{id} | Route::patch('/books/{book}', [BookController::class, 'patch']); | * | November 15 |
| 6 | DELETE /books/{id} | Route::delete('/books/{book}', [BookController::class, 'destroy']); | * | November 15 |
| 7 | GET /summary | Route::get('/summary', [BookController::class, 'summary']); |  | November 15 |
| 8 | GET /lookup?isbn={val} | Route::get('/lookup', [BookController::class, 'lookup']); |  | November 15 |
| 9 | POST /checkout/{id} | Route::post('/checkout/{book}', [LoanController::class, 'checkout']); | * | November 15 |
| 10 | (new in Project 2) | Route::get('/loans', [LoanController::class, 'index']); | * | November 15 |
| 11 | (new in Project 2) | Route::post('/books/{book}/return', [LoanController::class, 'returnBook']); | * | November 15 |

---

## Planned Work

Update this table as the work changes.

| # | Work | Module | Planned | Actual |
|---|---|---|---|---|
| 1 | Rebuild the 9 Project 1 endpoints in Laravel with Eloquent, and add the `loans` endpoints (11 total) | 2 | October 23 | November 15 |
| 2 | Sanctum login, logout, and 7 protected endpoints | 2 | October 30 | November 20 |
| 3 | cURL tests and HTML test client | 2 | November 6 | November 28 |
| 4 | Docker Compose with nginx, php, mysql | 3 | November 13 | November 30 |
| 5 | `setup.sh` tested in a fresh copy | 3 | November 20 | December 2 |
| 6 | Hugo pages for the Library API | 3 | November 27 | December 9 |
| 7 | GitHub Actions publication and a second update | 3 | December 4 | December 11 |

---

## Project 2 Milestones

### Milestone 1: Laravel API and Tests (Module 2)

1. **What:** All 11 endpoints, Eloquent models, migrations, seeders, Sanctum, and both test files work on my computer.
2. **When (Plan):**  November 6
3. **When (Actual):** November 30
4. **Comment:**

---

### Milestone 2: Docker and One-Command Deployment (Module 3)

1. **What:** `bash setup.sh` builds and deploys nginx, php, and mysql from a fresh copy and again on the running stack.
2. **When (Plan):**  November 20
3. **When (Actual):** December 2
4. **Comment:**

---

### Milestone 3: Hugo Site and GitHub Actions (Module 3)

1. **What:** Documentation as Hugo pages, built with `hugo --minify`, published through GitHub Actions, and updated a second time.
2. **When (Plan):**  December 4
3. **When (Actual):** December 11
4. **Comment:**
