# Rapport de Projet : Blog des Lauréats

> Document consolidé généré automatiquement à partir des chapitres modulaires.
> Date de génération : 2026-12-03

---

# Chapitre 1 : Introduction

Ce rapport documente la réalisation du **Sprint 0** du projet **Blog des Lauréats**, mené à Solicode Tanger.

---

## 1. Contexte du Projet

Les anciens apprenants de l'établissement partagent souvent leurs conseils de carrière sur des canaux informels comme WhatsApp ou Discord.
Ces échanges disparaissent vite et ne profitent pas aux promotions suivantes.
En parallèle, les réseaux généralistes comme LinkedIn noient les retours techniques sous un flux d'informations trop large.

Le **Blog des Lauréats** répond à ce besoin en créant un média web officiel, pérenne et structuré.

---

## 2. Objectifs du Sprint 0

Le Sprint 0 dure 10 jours ouvrés (80 heures indicatives) et poursuit quatre objectifs précis :
- **Cadrer le périmètre :** définir les objectifs SMART, le périmètre *In/Out-of-Scope* et la stack technique (`docs/cadrage/note-cadrage.md`, `docs/cadrage/stack-technique.md`).
- **Comprendre les utilisateurs :** conduire des entretiens terrain, formaliser la Carte d'Empathie et modéliser les Personas (`docs/analyse/rapport-empathie.md`, `docs/analyse/empathie.md`, `docs/analyse/personas.md`).
- **Structurer le produit :** formuler la Vision Produit et prioriser le Product Backlog selon MoSCoW (`docs/produit/vision-produit.md`, `scrum/product-backlog.md`).
- **Prototyper et valider l'accueil :** concevoir l'UI Kit, le User Flow et la maquette interactive HTML/CSS validée en Sprint Review 0 (`sprints/pv-review-0.md`).

---

## 3. Démarche Méthodologique

Le projet associe deux démarches complémentaires :
- **Design Thinking :** explorer les besoins réels avant toute ligne de code backend (*Empathie*, *Définition*, *Idéation*, *Prototypage*, *Test*).
- **Scrum :** piloter la valeur par itérations courtes avec des rôles clairs (Product Owner, Scrum Master, Équipe de Développement) et une Definition of Done (DoD) vérifiable.

---

# Chapitre 2 : Cadrage du Projet et Choix de la Stack Technique

Ce chapitre synthétise la planification du Sprint 0, la délimitation du périmètre fonctionnel et les choix technologiques retenus.

---

## 1. Planification du Sprint 0

La feuille d'engagement (`sprints/sprint-0.md`) fixe la gouvernance de l'itération initiale :
- **Sprint Goal :** cadrer le périmètre, comprendre les usagers, ordonner le backlog MoSCoW et livrer la maquette responsive de la page d'accueil.
- **Équipe Scrum :** Product Owner (Groupe 1), Scrum Master (Groupe 3) et Équipe de Développement Full-Stack.
- **Engagement Sprint 0 :** 4 User Stories prioritaires totalisant **11 Story Points** (`US-01`, `US-02`, `US-03`, `US-08`).

---

## 2. Note de Cadrage et Périmètre (In / Out-of-Scope)

La note de cadrage (`docs/cadrage/note-cadrage.md`) distingue strictement les fonctionnalités cibles des exclusions :
- **Fonctionnalités In-Scope (MVP) :**
  - Consultation publique de la page d'accueil avec articles récents et filtres par catégorie.
  - Lecture complète d'un article avec fiche profil du lauréat.
  - Rédaction d'articles par les lauréats avec workflow de modération (*Brouillon*, *Soumis*, *Publié*).
  - Administration des catégories, des utilisateurs et des rôles.
- **Exclusions Out-of-Scope :**
  - Messagerie instantanée ou forum communautaire temps réel.
  - Application mobile native lors des premiers sprints web.
  - Publicité, monétisation ou commentaires anonymes.
- **Contraintes clés :** conformité RGPD, sécurité OWASP, accessibilité WCAG AA et approche mobile-first.

---

## 3. Justification de la Stack Technique

Le dossier technique (`docs/cadrage/stack-technique.md`) valide cinq briques principales :
- **Backend — Laravel 13 (PHP 8.2+) :** architecture MVC découplée avec couche Service, ORM Eloquent et protection native contre les injections SQL et CSRF.
- **Base de données — MySQL :** moteur relationnel fiable pour gérer Articles, Catégories et Utilisateurs.
- **Interface — Tailwind CSS & Preline UI :** composants accessibles et cohérents permettant un prototypage rapide.
- **Réactivité client — Alpine.js :** interactions légères sans complexité SPA lourde (filtres en direct, menu mobile, modale).
- **Sécurité — Policies/Gates & Spatie RBAC :** gestion fine des permissions par rôle (*Administrateur*, *Lauréat*, *Apprenant*).

---

# Chapitre 3 : Analyse des Usagers, Vision Produit et Product Backlog

Ce chapitre présente les résultats de l'immersion terrain, la modélisation des Personas, la Vision Produit et le Product Backlog initial.

---

## 1. Rapport d'Empathie Utilisateurs et Carte d'Empathie

L'immersion menée à Solicode Tanger (`docs/analyse/rapport-empathie.md`) repose sur **10 entretiens individuels** (4 apprenants, 4 lauréats en poste, 2 formateurs).

La Carte d'Empathie (`docs/analyse/empathie.md`) met en lumière quatre constats majeurs :
- **Perte d'information :** les conseils partagés sur WhatsApp ou Discord ne sont pas capitalisés.
- **Manque de temps des lauréats :** maintenir un blog personnel demande trop d'efforts techniques.
- **Besoin de repères locaux :** les apprenants cherchent des témoignages réels sur les entretiens et tests techniques au Maroc.
- **Syndrome de l'imposteur :** les jeunes diplômés ont besoin d'une relecture rassurante avant publication publique.

---

## 2. Modélisation des 3 Personas

Trois profils archétypaux (`docs/analyse/personas.md`) guident les choix de conception :
- **Youssef (Apprenant, 21 ans) :** consulte surtout sur smartphone ; veut comprendre les attentes des recruteurs.
- **Sara (Lauréate Développeuse, 24 ans) :** veut publier un article en moins de 15 minutes et valoriser son profil LinkedIn / GitHub.
- **Karim (Formateur, 36 ans) :** souhaite relire les articles soumis et dynamiser le lien entre promotions.

---

## 3. Vision Produit (Product Goal)

Selon `docs/produit/vision-produit.md`, le **Blog des Lauréats** offre aux promotions de Solicode Tanger une plateforme éditoriale centralisée, modérée et classée par catégories métier.
Elle remplace les échanges éphémères des messageries par un patrimoine technique durable et vérifié.

---

## 4. Product Backlog Initial (MoSCoW)

Le backlog (`scrum/product-backlog.md`) découpe le produit en User Stories respectant les critères INVEST et classées selon MoSCoW :
- **Must Have :** consultation de l'accueil (`US-01`, 3 SP), lecture complète (`US-02`, 2 SP), filtrage par catégorie (`US-03`, 3 SP), authentification (`US-04`, 5 SP), publication et modération (`US-05` à `US-07`), gestion des catégories (`US-08`, 3 SP).
- **Should Have :** profil public enrichi des lauréats et recherche textuelle en temps réel.
- **Could Have :** estimation du temps de lecture et partage direct sur LinkedIn.
- **Won't Have (MVP) :** commentaires publics et messagerie privée.

---

# Chapitre 4 : Conception Graphique, User Flow et Maquette

Ce chapitre décrit l'UI Kit, le parcours utilisateur modélisé et le prototype interactif livré à l'issue du Sprint 0.

---

## 1. UI Kit et Charte Graphique (Preline UI)

La spécification visuelle (`docs/conception/ui-kit.md`) définit un Design System sobre basé sur **Tailwind CSS** et **Preline UI** :
- **Couleur primaire :** `indigo-600` (`#4f46e5`) pour les actions principales et états actifs, avec survol `indigo-700`.
- **Couleurs de catégories :** Émeraude (*Carrière & Insertion*), Ambre (*Technique & Laravel*), Ciel (*Architecture & Méthodologie*), Violet (*Veille & Outils*).
- **Neutres et lisibilité :** fond général `slate-50`, cartes `white` bordées en `slate-200`, texte principal `slate-900`.
- **Accessibilité :** contrastes conformes à la norme **WCAG AA** (ratio supérieur à 4.5:1) et focus clavier visible.

---

## 2. User Flow de la Page d'Accueil

Le parcours utilisateur (`docs/conception/user-flow.md`) structure la navigation en cinq étapes fluides :
- **Atterrissage :** découverte immédiate de la proposition de valeur dans la *Hero Section*.
- **Filtrage et recherche :** sélection d'une catégorie ou saisie d'un mot-clé sans rechargement de page.
- **Sélection :** lecture de l'extrait sur une carte d'article.
- **Consultation :** ouverture de la modale de lecture complète avec profil de l'auteur.
- **États d'erreur :** message clair lorsqu'aucun article ne correspond au filtre actif.

---

## 3. Prototype Interactif de la Page d'Accueil

La maquette a été développée en HTML5, Tailwind CSS, Preline UI et Alpine.js (`docs/conception/maquettes/index.html`, spécifiée dans `docs/conception/maquettes-sprint-1.md`).
Elle intègre six zones fonctionnelles :
- **Zone 1 :** barre de navigation fixe avec recherche temps réel et menu hamburger mobile.
- **Zone 2 :** *Hero Section* avec accroche claire et 4 indicateurs clés (*30+ Lauréats*, *50+ Articles*, *100% Retours réels*, *< 300 ms*).
- **Zone 3 :** barre de filtres interactifs par catégorie gérée par Alpine.js.
- **Zone 4 :** grille responsive de cartes d'articles (1 colonne sur mobile, 2 sur tablette, 3 sur desktop).
- **Zone 5 :** modale de lecture complète présentant l'article et la biographie de l'auteur.
- **Zone 6 :** pied de page institutionnel structuré.

---

# Chapitre 5 : Validation en Sprint Review 0 et Clôture Agile

Ce chapitre retrace la démonstration de la maquette, les tests d'utilisabilité utilisateurs, la décision Go/No-Go et le bilan de rétrospective.

---

## 1. Déroulement de la Sprint Review 0

La revue s'est tenue devant le Product Owner (Groupe 1) avec l'appui du diaporama `presentations/presentation-sprint0.md` et du prototype `docs/conception/maquettes/index.html` (`sprints/pv-review-0.md`).
Cinq scénarios ont été démontrés en direct :
- Chargement rapide de la *Hero Section* et lisibilité du message d'accueil.
- Filtrage instantané par catégorie avec Alpine.js et réinitialisation via "Tous".
- Recherche textuelle en direct sur les titres et thèmes d'articles.
- Ouverture et fermeture de la modale de lecture d'article (*Sara Benjelloun*).
- Basculement responsive en largeur mobile (375px) et ouverture du menu hamburger.

---

## 2. Tests d'Utilisabilité Utilisateurs et Audit DoD

Quatre utilisateurs cibles (3 apprenants et 1 lauréat) ont testé la maquette en autonomie :
- **Compréhension immédiate :** 4 sur 4 comprennent la vocation du blog dès l'arrivée.
- **Interaction et recherche :** 4 sur 4 utilisent les filtres et la modale sans hésitation ni erreur.
- **Ergonomie mobile :** 4 sur 4 valident la lisibilité à 375px sans défilement horizontal.

L'audit de la **Definition of Done** confirme **6 sur 6 critères conformes** (HTML/CSS autonome, responsive, zéro erreur JS, contrastes WCAG AA, alignement documentaire, approbation PO).

---

## 3. Décision Collégiale Go / No-Go

Les 4 User Stories engagées (`US-01`, `US-02`, `US-03`, `US-08`, soit **11 Story Points**) sont acceptées à 100%.
Le Product Owner prononce la décision officielle **GO !** autorisant le passage au **Sprint 1**.

---

## 4. Bilan de la Rétrospective 0

La rétrospective (`sprints/retrospective-0.md`) acte trois engagements d'amélioration continue pour le Sprint 1 :
- **Architecture 2 couches stricte :** isoler toute la logique métier dans des classes `Service` et garder les contrôleurs HTTP sous 50 lignes.
- **Approche Test-First (TDD léger) :** écrire un test fonctionnel Laravel (`php artisan test`) pour chaque route créée.
- **Commits atomiques clairs :** associer un commit conventionnel (`feat:`, `docs:`, `test:`) à chaque étape validée sous validation humaine.

---

# Chapitre 6 : Conclusion et Perspectives

Ce chapitre dresse le bilan global du Sprint 0 et présente les prochaines étapes pour la réalisation applicative.

---

## 1. Bilan du Sprint 0

Le Sprint 0 a atteint l'ensemble de ses objectifs dans la timebox prévue :
- **Cadrage solide :** périmètre *In/Out-of-Scope* verrouillé et stack technique justifiée (*Laravel 13*, *MySQL*, *Tailwind CSS / Preline UI*, *Alpine.js*).
- **Conception centrée utilisateur :** besoins validés sur le terrain auprès de 10 participants (*rapport d'empathie*), 3 Personas réalistes et un Product Backlog MoSCoW ordonné.
- **Incrément visuel éprouvé :** UI Kit complet, User Flow formalisé et maquette interactive HTML/CSS testée et validée à 100% (11/11 SP, décision **GO**).

---

## 2. Enseignements Clés

- **Prototyper tôt réduit les risques :** présenter une maquette HTML/CSS réelle a levé toute ambiguïté fonctionnelle avec le Product Owner dès le Sprint 0.
- **L'immersion terrain évite les suppositions :** les entretiens ont confirmé la priorité du mobile-first et la simplicité d'édition pour les lauréats.
- **La discipline documentaire structure le projet :** l'absence de redondance et les critères d'acceptation testables préparent directement l'écriture des tests automatisés.

---

## 3. Perspectives vers le Sprint 1

Avec le feu vert obtenu en Sprint Review 0, l'équipe engage le **Sprint 1** autour du socle applicatif Laravel :
- Initialiser le squelette Laravel et la connexion MySQL.
- Mettre en place l'architecture en deux couches (Contrôleur mince vers Classe Service).
- Implémenter la première tranche verticale de consultation d'un article (`/articles/{id}`) avec gestion de l'erreur 404 et tests automatisés.

