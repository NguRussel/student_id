# Architecture — Student ID Card Generator (SEN3244)

## 1. System context

A web application that lets students self-register, log in, submit their
details and photo, and generate/download a printable ID card. Records are
kept per-user in a "history" view backed by MySQL.

## 2. Architectural style

**Layered (N-tier) monolith**, containerized and deployed as a horizontally
scalable set of stateless application pods in front of a single stateful
database tier.

```
┌─────────────────────────────────────────────┐
│  Presentation layer                          │
│  index.html, login.html, signup.html,        │
│  dashboard.html, history.php (views)         │
└───────────────────┬───────────────────────────┘
                     │ HTTP POST
┌───────────────────▼───────────────────────────┐
│  Controller / entry-point layer                │
│  signup.php, connect.php, connect_info.php,     │
│  delete_history.php, card.php                  │
└───────────────────┬───────────────────────────┘
                     │ calls
┌───────────────────▼───────────────────────────┐
│  Validation / business-rule layer               │
│  src/Validator.php  (pure functions, unit tested)│
└───────────────────┬───────────────────────────┘
                     │ calls
┌───────────────────▼───────────────────────────┐
│  Data access layer                              │
│  config.php  (get_db_connection(), env-driven)  │
└───────────────────┬───────────────────────────┘
                     │ mysqli
┌───────────────────▼───────────────────────────┐
│  Data layer — MySQL (signup, students_info)     │
└─────────────────────────────────────────────────┘
```

This is a **refactor in progress, not a finished layering**: `card.php`,
`dashboard.php` and `history.php` still mix presentation, SQL, and control
flow in one file, which is the honest starting point of most student CRUD
apps. `Validator.php` and `config.php` are the first extracted seams; the
recommended next step (see "Known limitations" below) is to keep pulling
SQL out of the controller scripts into a small data-access class per
entity (`SignupRepository`, `StudentInfoRepository`).

## 3. Quality attributes (architecture characteristics) targeted

| Attribute | How it's addressed |
|---|---|
| **Scalability** | App tier is stateless (session data only, no local file writes) and runs as a Kubernetes Deployment with 2+ replicas behind a Service, plus an HPA that scales 2→6 pods on CPU load. |
| **Availability** | Liveness/readiness probes on both the app and MySQL pods; Jenkins pipeline auto-rolls back a deployment on failed smoke test. |
| **Portability** | The app never hardcodes an environment. `config.php` reads `DB_HOST/DB_USER/...` from the environment, so the same Docker image runs unmodified in docker-compose, Kubernetes, or Jenkins. |
| **Testability** | Business rules (signup validation) were extracted into a dependency-free class specifically so they can be unit tested without a database or web server. |
| **Observability** | Prometheus scrapes MySQL (`mysqld-exporter`) and Apache (`apache-exporter`) metrics; Grafana dashboards visualize traffic and DB health in real time. |
| **Security** | Passwords are hashed with `password_hash()`/verified with `password_verify()`; all user input is escaped with `mysqli_real_escape_string()`; the Prometheus DB user has read-only `PROCESS`/`REPLICATION CLIENT` grants only; K8s secrets are separated from config. |
| **Repeatability / Consistency** | Infrastructure (Ansible) and deployment (Kubernetes manifests, Jenkinsfile) are all declarative and version-controlled — "clone repo → one command → running system" on any machine. |

## 4. Known limitations (be upfront about these in Q&A)

- `card.php`, `dashboard.php`, `history.php` are not yet split into
  separate controller/service/repository files — they're the next
  refactor candidates.
- MySQL runs as a single pod (no replication/failover) — acceptable for
  a coursework deployment, would need a StatefulSet + replica set for
  production availability.
- No automated frontend/UI tests (Selenium/Cypress) — only backend
  PHPUnit tests and smoke tests exist.
- Secrets committed in `k8s/02-secret.yaml` are placeholders for demo
  purposes only — see the comment in that file.

Being able to name these limitations accurately, and explain *why* they
were acceptable trade-offs given the project timeline, is itself a
demonstration of architectural judgement for the "Architecture
Structures & Characteristics" grading item.
