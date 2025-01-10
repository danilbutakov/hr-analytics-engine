# HR-Analytics Engine

A distributed SaaS platform for HR departments to collect, analyze, and predict employee turnover and engagement using DDD, Event Sourcing, and modern PHP 8.4 features.

## Project Overview

HR-Analytics Engine is built to handle complex organizational data across multiple sources (time tracking, engagement surveys, LMS). It uses a modular monolith approach with Domain-Driven Design (DDD) to ensure business logic remains isolated and testable.

### Key Features
- **DDD & Clean Architecture:** Separation of concerns into Domain, Application, and Infrastructure layers.
- **Event Sourcing:** Every status change of an employee is recorded as a sequence of immutable events.
- **PHP 8.4 Features:** Heavy use of Property Hooks, Readonly Classes, and modern syntax for clean code.
- **Polyglot Persistence:** PostgreSQL for relational data (companies, users), MongoDB for flexible survey schemas, and ClickHouse for analytical reporting.
- **Resilience:** Implements the Circuit Breaker pattern for external integrations and MongoDB availability.

## Tech Stack
- **Language:** PHP 8.4
- **Framework:** Laravel 11
- **Databases:** PostgreSQL, MongoDB, ClickHouse
- **Message Broker:** Apache Kafka
- **Cache:** Redis
- **Testing:** Pest PHP
- **Infrastructure:** Docker, Kubernetes (Helm charts)

## Architecture

- `src/Domain`: Pure business logic (Entities, Value Objects, Domain Events).
- `src/Application`: Use cases, DTOs, and Command handlers.
- `src/Infrastructure`: Database implementations, Messaging, and External clients.
- `app/Http`: Delivery mechanism (API controllers, Middleware).

## Personal Contribution
- Designed the core DDD architecture and event-driven synchronization between services.
- Implemented a custom Event Sourcing engine for employee lifecycle tracking.
- Developed a robust Circuit Breaker component to handle high-latency external dependencies.
- Configured complex CI/CD pipelines with static analysis (PHPStan Level 9) and Rector for automated refactoring.
