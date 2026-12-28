# openclinic-stack

> **Status: Early development.** This repository is a minimal package foundation and is **not** a finished product. Nothing here is production-ready, and no features beyond the foundations described below have been implemented.

openclinic-stack is an early-stage, open-source Laravel package foundation intended to eventually support clinic management APIs (appointments, patients, and related workflows). It currently contains only scaffolding: a service provider, configuration, and a single health-check route.

## Requirements

- PHP 8.2 or higher
- Laravel 11 or Laravel 12

## Goals

- Provide a clean, honest, minimal Laravel package foundation for clinic-management software.
- Grow incrementally with transparent, documented progress (see [ROADMAP.md](ROADMAP.md)).
- Keep the code small, reviewable, and free of unverified claims.

## Planned modules

The following modules are **planned only** and are not implemented:

- Clinic administration
- Patient and appointment workflows
- Reliability and adoption tooling (tests, documentation, CI)

See [ROADMAP.md](ROADMAP.md) for the current plan and status of each item.

## Installation

This package is **not published on Packagist**. To try it, clone the repository into your local environment:

```bash
git clone https://github.com/memoDevloper/openclinic-stack.git
```

Then, within your own Laravel 11/12 application, register the service provider (the package's `composer.json` declares `OpenClinic\Stack\ClinicStackServiceProvider` for automatic package discovery once the package is wired into your application's Composer setup).

## ⚠️ Security warning

**This project is not certified, audited, or approved for use with real patient data.** It is an early-development scaffold. Do not store, process, or transmit real patient or other protected health information with this code. By using this repository you accept that it is provided as-is, without warranty.

## Contributing

Contributions are welcome at this early stage:

- Read [ROADMAP.md](ROADMAP.md) to see what is planned and what is incomplete.
- Open an issue first to discuss larger changes.
- Keep changes minimal and focused; this project values honesty about what is and isn't implemented over feature claims.
- Do not add claims, metrics, or features that are not actually implemented in the code.

## Roadmap

See [ROADMAP.md](ROADMAP.md) for the development plan, including foundation, clinic administration, core workflow, and reliability/adoption tasks. All items are currently incomplete.
