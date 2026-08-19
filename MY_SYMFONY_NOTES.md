# My Symfony Interview Notes

This file is for my preparation. It is not part of the public Launchboard interface.

## The 30-second explanation

Symfony is a PHP framework for building server-side web applications and APIs. It gives structure for handling HTTP requests, routing them to controller code, validating input, organising reusable services, rendering HTML with Twig, and returning JSON for front-end applications such as Angular.

Useful comparison: Angular usually runs in the browser; Symfony runs on the server. They can work together: Angular calls Symfony endpoints, while Symfony handles authentication, validation, business rules, and database access.

## This project: request flow

1. The browser requests `GET /`.
2. Symfony's router sees `#[Route('/', ...)]` on `ShowcaseController::index()`.
3. Symfony constructs the controller arguments it needs, including `Request`, `FeatureCatalog`, and `LaunchPlanGenerator`.
4. The controller creates and handles a `LaunchBriefType` form.
5. On a valid POST, the `LaunchPlanGenerator` service creates tasks; the controller stores them in the session and redirects back to `/`.
6. Twig renders `templates/showcase/index.html.twig` with the form and plan.

## What each folder means

- `src/Controller/`: HTTP endpoints. Keep these small; coordinate rather than hold complex business logic.
- `src/Service/`: reusable business/application logic. `LaunchPlanGenerator` is an example.
- `src/Dto/`: simple data objects. `LaunchBrief` receives form data and defines validation rules.
- `src/Form/`: form field definitions and configuration.
- `templates/`: Twig templates that render HTML.
- `config/`: framework and service configuration.
- `public/`: web server entry point and public assets.

## Key ideas, in my words

### Routing

A route maps an HTTP URL and method to a controller method.

```php
#[Route('/', name: 'app_showcase', methods: ['GET', 'POST'])]
```

Angular equivalent: a route configuration, but Symfony routing happens on the server.

### Controllers

A controller receives the request and returns a response. It should not become a dumping ground for all logic. In this app it handles the form and delegates plan creation to a service.

### Dependency injection / autowiring

Instead of writing `new LaunchPlanGenerator()` in the controller, the service appears as a typed argument:

```php
public function index(LaunchPlanGenerator $planGenerator): Response
```

Symfony creates and injects it automatically. This is very close to injecting a service into an Angular component constructor. It makes classes easier to test and replace.

### Twig

Twig renders HTML on the server. `{{ value }}` prints escaped data. `{% for item in items %}` is control logic. Escaping by default helps prevent XSS.

### Forms and validation

`LaunchBriefType` describes inputs. `LaunchBrief` contains constraints such as `#[Assert\NotBlank]` and `#[Assert\Length]`. After `handleRequest($request)`, `isValid()` means Symfony has mapped and validated submitted data. Symfony also adds CSRF protection for the form.

Angular comparison: `FormGroup` plus `Validators`, but validation runs on the server here. A real application usually validates on both front end and back end.

### Sessions and flash messages

The demo stores the generated plan in the session so it survives the redirect. A flash message is a temporary message stored for the next request only. In production, persistent plans belong in a database.

### JSON API

`/api/features` returns JSON using `$this->json(...)`. An Angular app can call it with `HttpClient`. APIs normally add authentication, authorisation, input validation, pagination, and clear error responses.

## Databases: what to say honestly

Symfony commonly uses Doctrine ORM. You map an entity class to a table, repositories query it, and migrations describe schema changes. The typical direction is controller -> service -> repository -> database. I have only practised the basics, but I understand the role it plays and would be comfortable learning it quickly.

## Interview answers to practise

**Why Symfony?**

“It is a mature, structured PHP framework. It provides routing, dependency injection, validation, security components, templating, and strong conventions without removing flexibility.”

**Controller versus service?**

“A controller handles an HTTP request and chooses the response. A service contains reusable application or business logic. Keeping logic in services makes controllers smaller and testing easier.”

**How would Angular and Symfony work together?**

“Angular could own the browser UI and call JSON endpoints from Symfony. Symfony would provide validation, authentication, authorisation, business rules, and persistence. The contract between them is the API.”

**What is dependency injection?**

“It means a class receives the dependencies it needs instead of constructing them itself. That reduces coupling and makes testing and substitution simpler.”

**What happens when a form is submitted?**

“Symfony maps the request data to an object, runs validation, and if valid the controller calls a service or repository. It usually follows Post/Redirect/Get, so refreshing the page does not resubmit the form.”

## Safe things to say tomorrow

- Be honest that Angular is my stronger experience, then connect what I know to Symfony concepts.
- Say I built this small project to learn the request lifecycle and practise server-side forms/API responses.
- Ask how their application is structured: server-rendered Twig, API plus SPA, or both.
- Do not claim production Doctrine/security experience if I do not have it. Explain the concept, then say I am actively learning the practical details.
