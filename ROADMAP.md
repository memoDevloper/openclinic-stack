# Roadmap

This roadmap describes the intended direction of openclinic-stack. **All items below are incomplete** unless explicitly marked otherwise. Nothing in this document should be read as a promise, a release plan, or a claim about existing functionality.

Legend: `[ ]` = not started / incomplete.

## 1. Package foundation

- [x] `composer.json` with package metadata, PHP `^8.2`, `illuminate/support ^11.0 || ^12.0`, and PSR-4 autoload (`OpenClinic\Stack\` => `src/`)
- [x] `ClinicStackServiceProvider` that merges and publishes `config/openclinic.php` and loads `routes/api.php`
- [x] `config/openclinic.php` with configurable route prefix (`OPENCLINIC_ROUTE_PREFIX`, default `api/openclinic`) and middleware (`api`)
- [x] Minimal `GET /health` route returning JSON (`name`, `status`, `version`)
- [ ] Automated tests (PHPUnit) for the service provider and health route
- [ ] CI workflow (lint + tests) on pull requests
- [ ] License file (LICENSE) committed to the repository

## 2. Clinic administration (planned, not implemented)

- [ ] Clinic profile configuration (name, timezone, working hours)
- [ ] User and role management scaffolding
- [ ] Branch/location modeling
- [ ] Audit logging foundation

## 3. Core workflows (planned, not implemented)

- [ ] Patient registration data model (schema + migrations)
- [ ] Appointment scheduling endpoints
- [ ] Clinical notes scaffolding
- [ ] Basic reporting endpoints

## 4. Reliability and adoption (planned, not started)

- [ ] Versioned release process (tags, changelog)
- [ ] Documentation site or expanded `docs/` guides
- [ ] Example application demonstrating integration
- [ ] Security review and hardening pass before any real-world use
- [ ] Contribution guide (`CONTRIBUTING.md`)

## Notes

- This project is **not certified for real patient data**. A dedicated security and compliance review is required before that could ever be considered.
- No adoption metrics, download counts, or usage figures are claimed for this project.
