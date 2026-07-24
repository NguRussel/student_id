# Student ID Card Generator — SEN3244 Software Architecture

A web application for student self-registration, login, and generation of
printable student ID cards, delivered as a containerized, orchestrated,
CI/CD-deployed, monitored system.

## Quick start

```bash
docker compose up -d --build
```
Then open http://localhost:8080. Full instructions (including
Kubernetes and Ansible) are in [`docs/SETUP.md`](docs/SETUP.md).

## Project structure

```
.
├── *.php, *.html          # Application (presentation + controllers)
├── config.php              # Centralized, env-driven DB configuration
├── src/Validator.php       # Testable business-rule / validation layer
├── db/init.sql             # Database schema (auto-loaded on first boot)
├── Dockerfile               # App container image
├── docker-compose.yml       # Local stack: app + MySQL + monitoring
├── k8s/                     # Kubernetes manifests (Deployment/Service/HPA/etc.)
├── ansible/                 # Infrastructure-as-Code playbook
├── Jenkinsfile               # CI/CD pipeline
├── monitoring/               # Prometheus + Grafana configuration
├── tests/                    # PHPUnit unit tests + smoke test script
└── docs/
    ├── ARCHITECTURE.md       # Architecture structures & quality attributes
    ├── SETUP.md               # How to run every part of this project
    └── SCRUM.md               # Sprint backlog / Scrum artifacts
```

## Rubric → deliverable map

| Evaluation criterion | Where to look |
|---|---|
| Infrastructure Setup | `docker-compose.yml`, `k8s/`, `ansible/` |
| Application of Scrum | `docs/SCRUM.md` |
| CI/CD Pipeline (Jenkins) | `Jenkinsfile` |
| Continuous Monitoring | `monitoring/`, Grafana at :3000 |
| Infrastructure as Code (Ansible) | `ansible/site.yml` |
| Testing & QA | `tests/php/ValidatorTest.php`, `tests/smoke_test.sh` |
| Containerization & Orchestration | `Dockerfile`, `k8s/` |
| Architecture Structures & Characteristics | `docs/ARCHITECTURE.md` |
| Project Documentation | `docs/` (this whole folder) |

## Tech stack

PHP 8.2 (Apache) · MySQL 8 · Docker & Docker Compose · Kubernetes ·
Jenkins · Ansible · Prometheus & Grafana · PHPUnit
