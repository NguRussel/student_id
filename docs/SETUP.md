# Setup & Run Guide

Three ways to run this project, from fastest to most "production-like".
For a live demo/presentation, use **Option A**.

---

## Option A — Docker Compose (fastest, no cloud VM needed)

Requires: Docker Desktop (or Docker Engine + Compose plugin) on your laptop.

```bash
docker compose up -d --build
```

This starts:
| Service | URL |
|---|---|
| App | http://localhost:8080 |
| phpMyAdmin | http://localhost:8081 |
| Prometheus | http://localhost:9090 |
| Grafana | http://localhost:3000 (login: admin / admin) |

The database schema in `db/init.sql` is loaded automatically on first
boot. Stop everything with `docker compose down` (add `-v` to also wipe
the database volume).

Run the smoke test against it:
```bash
BASE_URL=http://localhost:8080 bash tests/smoke_test.sh
```

---

## Option B — Kubernetes (for the "Containerization & Orchestration" demo)

Requires: a cluster — easiest is `minikube` or `kind` on your laptop, no
cloud account needed.

```bash
minikube start
eval $(minikube docker-env)          # build the image directly into minikube
docker build -t student-id-app:latest .

kubectl apply -f k8s/00-namespace.yaml
kubectl apply -f k8s/01-configmap.yaml
kubectl apply -f k8s/02-secret.yaml
kubectl apply -f k8s/03-mysql-pvc.yaml
kubectl create configmap mysql-initdb -n sen3244 --from-file=db/init.sql
kubectl apply -f k8s/04-mysql-deployment.yaml
kubectl apply -f k8s/05-app-deployment.yaml
minikube addons enable metrics-server   # required for the HPA
kubectl apply -f k8s/06-hpa.yaml

kubectl -n sen3244 get pods -w         # wait for everything to be Running
minikube service app-service -n sen3244   # opens the app in your browser
```

Check the autoscaler is live:
```bash
kubectl -n sen3244 get hpa
```

---

## Option C — Ansible (Infrastructure as Code demo)

Provisions Docker + deploys the compose stack on a target machine
declaratively, instead of by hand. Works against `localhost` by default
so it's demoable without a real server.

```bash
cd ansible
ansible-galaxy collection install -r requirements.yml
ansible-playbook -i inventory.ini site.yml --ask-become-pass
```

To target a real remote VM instead of your laptop, edit
`ansible/inventory.ini` (see the example at the bottom of that file).

---

## CI/CD — Jenkins

The `Jenkinsfile` at the repo root defines the pipeline:
`Checkout → Lint → PHPUnit tests → Docker build → (push) → Deploy to
k8s → Smoke test`, with automatic rollback on failure.

To demo it without a full Jenkins server, you can still show the
pipeline stages executing locally:
```bash
composer install
vendor/bin/phpunit --testdox
docker build -t student-id-app:latest .
bash tests/smoke_test.sh
```

If you do have Jenkins available: create a Pipeline job pointing at
this repo, and Jenkins will pick up the `Jenkinsfile` automatically.

---

## Environment variables reference

| Variable | Default (local) | Used by |
|---|---|---|
| `DB_HOST` | `localhost` | `config.php` |
| `DB_PORT` | `3306` | `config.php` |
| `DB_USER` | `root` | `config.php` |
| `DB_PASSWORD` | *(empty)* | `config.php` |
| `DB_NAME` | `id` | `config.php` |

In docker-compose and Kubernetes these are all overridden — see
`docker-compose.yml` and `k8s/01-configmap.yaml` / `k8s/02-secret.yaml`.
