# Project Report: Graduates Blog

> Consolidated document automatically generated from the modular chapters.
> Generation date: 2026-12-03

---

# Chapter 1: Introduction

This report documents the completion of **Sprint 0** of the **Graduates Blog** project, conducted at Solicode Tanger.

---

## 1. Project Context

Former learners often share career advice through informal channels such as WhatsApp or Discord.
These exchanges disappear quickly and do not benefit subsequent cohorts.
At the same time, general-purpose networks such as LinkedIn bury technical feedback in an excessively broad information stream.

The **Graduates Blog** addresses this need by creating an official, lasting, and structured web publication.

---

## 2. Sprint 0 Objectives

Sprint 0 lasts 10 working days (approximately 80 hours) and has four specific objectives:
- **Define the scope:** establish SMART objectives, the In/Out-of-Scope boundaries, and the technical stack (`docs/cadrage/note-cadrage.md`, `docs/cadrage/stack-technique.md`).
- **Understand users:** conduct field interviews, create the Empathy Map, and model Personas (`docs/analyse/rapport-empathie.md`, `docs/analyse/empathie.md`, `docs/analyse/personas.md`).
- **Structure the product:** formulate the Product Vision and prioritize the Product Backlog using MoSCoW (`docs/produit/vision-produit.md`, `scrum/product-backlog.md`).
- **Prototype and validate the landing page:** design the UI Kit and User Flow, and validate the interactive HTML/CSS mockup during Sprint Review 0 (`sprints/pv-review-0.md`).

---

## 3. Methodological Approach

The project combines two complementary approaches:
- **Design Thinking:** explore real needs before writing any backend code (*Empathize*, *Define*, *Ideate*, *Prototype*, *Test*).
- **Scrum:** deliver value through short iterations with clearly defined roles (Product Owner, Scrum Master, Development Team) and a verifiable Definition of Done (DoD).

---

# Chapter 2: Project Scoping and Technical Stack Selection

This chapter summarizes the Sprint 0 plan, the functional scope boundaries, and the selected technologies.

---

## 1. Sprint 0 Planning

The commitment document (`sprints/sprint-0.md`) defines the governance of the initial iteration:
- **Sprint Goal:** define the scope, understand users, order the MoSCoW backlog, and deliver the responsive mockup of the landing page.
- **Scrum Team:** Product Owner (Group 1), Scrum Master (Group 3), and Full-Stack Development Team.
- **Sprint 0 commitment:** 4 prioritized User Stories totaling **11 Story Points** (`US-01`, `US-02`, `US-03`, `US-08`).

---

## 2. Scoping Note and Scope (In / Out-of-Scope)

The scoping note (`docs/cadrage/note-cadrage.md`) clearly distinguishes target features from exclusions:
- **In-Scope Features (MVP):**
  - Public access to the landing page with recent articles and category filters.
  - Full article reading with the graduate profile.
  - Article writing by graduates with a moderation workflow (*Draft*, *Submitted*, *Published*).
  - Administration of categories, users, and roles.
- **Out-of-Scope Exclusions:**
  - Instant messaging or a real-time community forum.
  - A native mobile application during the initial web sprints.
  - Advertising, monetization, or anonymous comments.
- **Key constraints:** GDPR compliance, OWASP security, WCAG AA accessibility, and a mobile-first approach.

---

## 3. Technical Stack Rationale

The technical document (`docs/cadrage/stack-technique.md`) validates five main components:
- **Backend — Laravel 13 (PHP 8.2+):** decoupled MVC architecture with a Service layer, Eloquent ORM, and native protection against SQL and CSRF injection.
- **Database — MySQL:** reliable relational engine for managing Articles, Categories, and Users.
- **Interface — Tailwind CSS & Preline UI:** accessible, consistent components that enable rapid prototyping.
- **Client-side reactivity — Alpine.js:** lightweight interactions without the complexity of a full SPA (live filters, mobile menu, modal).
- **Security — Policies/Gates & Spatie RBAC:** fine-grained permission management by role (*Administrator*, *Graduate*, *Learner*).

---

# Chapter 3: User Analysis, Product Vision, and Product Backlog

This chapter presents the findings from field immersion, Persona modeling, the Product Vision, and the initial Product Backlog.

---

## 1. User Empathy Report and Empathy Map

The immersion conducted at Solicode Tanger (`docs/analyse/rapport-empathie.md`) consisted of **10 individual interviews** (4 learners, 4 employed graduates, and 2 instructors).

The Empathy Map (`docs/analyse/empathie.md`) highlights four major findings:
- **Information loss:** advice shared on WhatsApp or Discord is not preserved.
- **Graduates lack time:** maintaining a personal blog requires too much technical effort.
- **Need for local references:** learners seek real feedback about interviews and technical tests in Morocco.
- **Imposter syndrome:** recent graduates need reassuring feedback before publishing publicly.

---

## 2. Modeling the 3 Personas

Three archetypal profiles (`docs/analyse/personas.md`) guide the design choices:
- **Youssef (Learner, 21):** primarily uses a smartphone and wants to understand employer expectations.
- **Sara (Graduate Developer, 24):** wants to publish an article in under 15 minutes and showcase her LinkedIn / GitHub profile.
- **Karim (Instructor, 36):** wants to review submitted articles and strengthen connections between cohorts.

---

## 3. Product Vision (Product Goal)

According to `docs/produit/vision-produit.md`, the **Graduates Blog** provides the Solicode Tanger cohorts with a centralized, moderated editorial platform organized by professional categories.
It replaces short-lived messaging exchanges with a lasting and verified technical knowledge base.

---

## 4. Initial Product Backlog (MoSCoW)

The backlog (`scrum/product-backlog.md`) breaks the product into User Stories that follow INVEST criteria and are classified using MoSCoW:
- **Must Have:** landing-page access (`US-01`, 3 SP), full reading (`US-02`, 2 SP), category filtering (`US-03`, 3 SP), authentication (`US-04`, 5 SP), publication and moderation (`US-05` to `US-07`), and category management (`US-08`, 3 SP).
- **Should Have:** enriched public graduate profiles and real-time text search.
- **Could Have:** estimated reading time and direct sharing on LinkedIn.
- **Won't Have (MVP):** public comments and private messaging.

---

# Chapter 4: Graphic Design, User Flow, and Mockup

This chapter describes the UI Kit, modeled user journey, and interactive prototype delivered at the end of Sprint 0.

---

## 1. UI Kit and Graphic Charter (Preline UI)

The visual specification (`docs/conception/ui-kit.md`) defines a streamlined design system based on **Tailwind CSS** and **Preline UI**:
- **Primary color:** `indigo-600` (`#4f46e5`) for primary actions and active states, with `indigo-700` hover states.
- **Category colors:** Emerald (*Career & Employment*), Amber (*Technical & Laravel*), Sky (*Architecture & Methodology*), Violet (*Monitoring & Tools*).
- **Neutral colors and readability:** overall background `slate-50`, `white` cards bordered in `slate-200`, and primary text `slate-900`.
- **Accessibility:** contrasts compliant with **WCAG AA** (ratio above 4.5:1) and a visible keyboard focus.

---

## 2. Landing Page User Flow

The user journey (`docs/conception/user-flow.md`) organizes navigation into five smooth steps:
- **Arrival:** immediate discovery of the value proposition in the *Hero Section*.
- **Filtering and search:** selecting a category or entering a keyword without reloading the page.
- **Selection:** reading the excerpt in an article card.
- **Viewing:** opening the full-reading modal with the author's profile.
- **Error states:** displaying a clear message when no article matches the active filter.

---

## 3. Interactive Landing Page Prototype

The mockup was developed in HTML5, Tailwind CSS, Preline UI, and Alpine.js (`docs/conception/maquettes/index.html`, as specified in `docs/conception/maquettes-sprint-1.md`).
It includes six functional areas:
- **Area 1:** fixed navigation bar with real-time search and a mobile hamburger menu.
- **Area 2:** *Hero Section* with a clear message and 4 key indicators (*30+ graduates*, *50+ articles*, *100% real feedback*, *< 300 ms*).
- **Area 3:** interactive category filter bar managed by Alpine.js.
- **Area 4:** responsive article-card grid (1 column on mobile, 2 on tablet, 3 on desktop).
- **Area 5:** full-reading modal presenting the article and the author's biography.
- **Area 6:** structured institutional footer.

---

# Chapter 5: Sprint Review 0 Validation and Agile Closure

This chapter describes the mockup demonstration, user usability tests, the Go/No-Go decision, and the retrospective summary.

---

## 1. Sprint Review 0 Process

The review was held before the Product Owner (Group 1), using the `presentations/presentation-sprint0.md` presentation and the `docs/conception/maquettes/index.html` prototype (`sprints/pv-review-0.md`).
Five scenarios were demonstrated live:
- Fast loading of the *Hero Section* and readability of the welcome message.
- Instant category filtering with Alpine.js and reset using "All".
- Live text search across article titles and topics.
- Opening and closing the article-reading modal (*Sara Benjelloun*).
- Responsive switch to mobile width (375px) and opening of the hamburger menu.

---

## 2. User Usability Tests and DoD Audit

Four target users (3 learners and 1 graduate) tested the mockup independently:
- **Immediate understanding:** 4 out of 4 understood the blog's purpose upon arrival.
- **Interaction and search:** 4 out of 4 used the filters and modal without hesitation or errors.
- **Mobile ergonomics:** 4 out of 4 validated readability at 375px without horizontal scrolling.

The **Definition of Done** audit confirmed **6 out of 6 criteria met** (standalone HTML/CSS, responsive design, no JavaScript errors, WCAG AA contrasts, document alignment, and PO approval).

---

## 3. Collaborative Go / No-Go Decision

The 4 committed User Stories (`US-01`, `US-02`, `US-03`, `US-08`, totaling **11 Story Points**) were accepted 100%.
The Product Owner issued the official **GO!** decision, authorizing the transition to **Sprint 1**.

---

## 4. Sprint 0 Retrospective Summary

The retrospective (`sprints/retrospective-0.md`) recorded three continuous-improvement commitments for Sprint 1:
- **Strict two-layer architecture:** isolate all business logic in `Service` classes and keep HTTP controllers under 50 lines.
- **Test-First approach (lightweight TDD):** write a Laravel functional test (`php artisan test`) for each route created.
- **Clear atomic commits:** associate a conventional commit (`feat:`, `docs:`, `test:`) with each step validated by human review.

---

# Chapter 6: Conclusion and Outlook

This chapter summarizes Sprint 0 and presents the next steps for application development.

---

## 1. Sprint 0 Summary

Sprint 0 achieved all its objectives within the planned timebox:
- **Solid scoping:** In/Out-of-Scope boundaries locked down and technical stack justified (*Laravel 13*, *MySQL*, *Tailwind CSS / Preline UI*, *Alpine.js*).
- **User-centered design:** needs validated in the field with 10 participants (*empathy report*), 3 realistic Personas, and an ordered MoSCoW Product Backlog.
- **Validated visual increment:** complete UI Kit, formalized User Flow, and an interactive HTML/CSS mockup tested and validated at 100% (11/11 SP, **GO** decision).

---

## 2. Key Learnings

- **Early prototyping reduces risks:** presenting a real HTML/CSS mockup resolved every functional ambiguity with the Product Owner as early as Sprint 0.
- **Field immersion avoids assumptions:** interviews confirmed the priority of mobile-first design and simplicity of editing for graduates.
- **Documentation discipline structures the project:** no redundancy and testable acceptance criteria directly prepare the writing of automated tests.

---

## 3. Outlook for Sprint 1

With the approval obtained in Sprint Review 0, the team begins **Sprint 1** around the Laravel application foundation:
- Initialize the Laravel skeleton and MySQL connection.
- Establish the two-layer architecture (thin Controller to Service Class).
- Implement the first vertical slice for viewing an article (`/articles/{id}`), including 404 error handling and automated tests.
