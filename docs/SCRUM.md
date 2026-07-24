# Scrum Application Log

**Team roles:** Scrum Master + Product Owner (2-person team, both also acted
as developers — typical for a small student team; fill in names/registration
numbers on the evaluation form's Group Information table).

**Sprint length:** used short sprints so we could pivot decisions once we
saw whether the exam rubric needed a hosted app or a fully orchestrated
DevOps pipeline.

## Product Backlog (prioritized)

| # | User Story | Priority | Status |
|---|---|---|---|
| 1 | As a student, I can sign up with matricule/email/password | High | Done |
| 2 | As a student, I can log in securely | High | Done |
| 3 | As a student, I can submit my details + photo and generate an ID card | High | Done |
| 4 | As a student, I can view/delete my card generation history | Medium | Done |
| 5 | As a dev, the app runs identically in dev/CI/prod via env config | High | Done |
| 6 | As a dev, the app is containerized (Docker) | High | Done |
| 7 | As a dev, the app deploys and scales on Kubernetes | High | Done |
| 8 | As a dev, commits trigger an automated build/test/deploy pipeline | Medium | Done |
| 9 | As an ops engineer, server setup is scripted (Ansible), not manual | Medium | Done |
| 10 | As an ops engineer, I can see live app/DB health (Prometheus/Grafana) | Medium | Done |
| 11 | As a dev, core validation logic has automated tests | Medium | Done |
| 12 | As a grader, the architecture and trade-offs are documented | Medium | Done |

## Sprint 1 — Core application (Stories 1–4)
- Sprint Goal: a student can sign up, log in, and generate an ID card end-to-end.
- Scrum Master ran a short daily check-in between the two members to
  unblock DB/schema mismatches (the signup table changed shape twice —
  see `db/init.sql` consolidation notes).
- Retro takeaway: the four separate/conflicting `.sql` files created
  confusion — consolidated into one `db/init.sql` early in Sprint 2.

## Sprint 2 — Infrastructure & delivery (Stories 5–9)
- Sprint Goal: package the app so it runs the same way anywhere and
  deploys through a pipeline instead of manual file copying.
- Product Owner prioritized Docker + Kubernetes above Ansible, since
  containerization unblocks every later story (CI/CD, monitoring, IaC
  all assume an image exists).

## Sprint 3 — Observability, testing, documentation (Stories 10–12)
- Sprint Goal: make the system's health visible and its design
  explainable/defensible for the project defense.
- Definition of Done for this sprint: `docker compose up` gives a
  reviewer a fully working, monitored, tested system in one command.

## Board snapshot (end of project)

```
TO DO          IN PROGRESS         DONE
                                    Signup/Login
                                    ID card generation
                                    History view
                                    Dockerization
                                    K8s manifests + HPA
                                    Jenkins pipeline
                                    Ansible playbook
                                    Prometheus/Grafana
                                    PHPUnit tests
                                    Architecture docs
```
