---
marp: true
theme: default
paginate: true
size: 16:9
style: |
  section {
    font-family: "Aptos", "Segoe UI", sans-serif;
    background: #F7F9FC;
    color: #172033;
    padding: 48px 64px;
    font-size: 22px;
  }
  h1, h2, h3 { color: #12304A; }
  h1 {
    font-size: 1.9em;
    border-bottom: 5px solid #16A6A1;
    padding-bottom: 10px;
  }
  h2 { font-size: 1.25em; }
  h3 { font-size: 1em; }
  strong { color: #087E8B; }
  ul, ol { line-height: 1.45; }
  li { margin-bottom: 7px; }
  code {
    background: #E8EEF5;
    color: #087E8B;
    border-radius: 4px;
    padding: 2px 6px;
  }
  pre {
    background: #E8EEF5;
    border-left: 5px solid #16A6A1;
    padding: 12px 16px;
    font-size: 0.78em;
  }
  table {
    width: 100%;
    font-size: 0.8em;
    border-collapse: collapse;
  }
  th {
    background: #12304A;
    color: #FFFFFF;
    text-align: left;
    padding: 8px 10px;
  }
  td { padding: 8px 10px; border: 1px solid #D6DEE8; }
  section.title {
    background: #12304A;
    color: #F7F9FC;
    text-align: center;
    justify-content: center;
  }
  section.title h1 {
    color: #FFFFFF;
    border-bottom-color: #16A6A1;
  }
  section.title h2 { color: #C7D7E5; }
  section.title strong { color: #16A6A1; }
  section.summary { background: #EAF7F6; }
---

<!-- _class: title -->

# LAB-CODE-SOLID

## Mieux organiser le code PHP

**Étudiant :** El Faquihi Ayoub  
**Encadrant :** ES-SARRAJ Fouad  
**Centre :** Solicode Tanger — OFPPT

<!--
Bonjour. Cette présentation explique les principes SOLID en PHP.
Nous allons voir cinq règles pour mieux organiser un programme.
Nous commençons avec le programme du jour.
-->

---

# AUJOURD'HUI

- Comprendre une règle à la fois.
- Voir cette règle dans un catalogue de podcasts.
- Lancer un exemple PHP et vérifier son résultat.

<!--
Cette diapositive présente notre travail aujourd'hui.
Nous étudions une règle simple, puis nous lançons un exemple.
Cette méthode prépare l'explication du problème.
-->

---

# POURQUOI CES RÈGLES ?

- Un programme grandit avec le projet.
- Des classes trop liées sont difficiles à changer.
- Un petit changement peut alors casser une autre fonction.
- SOLID donne cinq repères pour organiser ce code.

<!--
Voici pourquoi une bonne organisation du code est utile.
Avec SOLID, nous pouvons changer une partie sans casser les autres.
Nous allons maintenant découvrir le nom de ces cinq règles.
-->

---

# QUE VEUT DIRE « SOLID » ?

- **S** — Single Responsibility Principle
- **O** — Open/Closed Principle
- **L** — Liskov Substitution Principle
- **I** — Interface Segregation Principle
- **D** — Dependency Inversion Principle

Chaque lettre représente un principe de conception.

<!--
Cette diapositive explique le mot SOLID.
Chaque lettre correspond à un principe de programmation.
Nous commençons avec la première lettre, SRP.
-->

---

# S — UNE CLASSE, UN RÔLE

## SRP : Single Responsibility Principle

**Objectif :** une classe a une responsabilité principale.

Exemple : le catalogue reçoit les données d'un podcast.

- `Podcast` garde le titre, l'animateur et la durée.
- `PodcastValidator` vérifie les données du formulaire.

La validation peut changer sans changer l'objet `Podcast`.

<!--
Nous voici au principe SRP.
Une classe doit avoir un seul rôle principal.
Voyons maintenant comment tester ce principe.
-->

---

# SRP — LE TEST

```php
$errors = $validator->validate($input);
$podcast = new Podcast('PHP simple', 'Ayoub', 600);
```

- Les données correctes donnent zéro erreur.
- Les données incorrectes donnent trois erreurs.
- L'objet `Podcast` garde les informations.

**À retenir :** séparer les rôles rend les changements plus simples.

Exemple : `01-srp/example.php`

<!--
Cette diapositive montre un exemple de SRP.
Le validateur contrôle les données, tandis que Podcast garde les données.
Nous passons maintenant au principe OCP.
-->

---

# O — AJOUTER UNE RÈGLE

## OCP : Open/Closed Principle

**Objectif :** ajouter un comportement sans réécrire le code stable.

Dans le catalogue, on veut chercher par catégorie ou par titre.

- `PodcastSearch` effectue la recherche.
- Chaque filtre suit le contrat `PodcastFilter`.
- `CategoryFilter` et `TitleFilter` sont des filtres différents.

On peut ajouter un filtre sans modifier `PodcastSearch`.

<!--
Nous étudions maintenant le principe OCP.
Le moteur de recherche reste stable quand nous ajoutons une règle.
Voyons un exemple concret de recherche.
-->

---

# OCP — LE TEST

```php
$results = $search->find($podcasts, [
    new CategoryFilter('Développement'),
    new TitleFilter('Laravel'),
]);
```

Le moteur applique les deux règles.
Le résultat contient seulement « PHP et Laravel ».

**À retenir :** ajouter une règle ne demande pas de changer le moteur.

Exemple : `02-ocp/example.php`

<!--
Cette diapositive teste deux filtres.
Le moteur combine les filtres sans changer son code.
Nous allons voir maintenant la substitution des classes.
-->

---

# L — GARDER LE MÊME CONTRAT

## LSP : Liskov Substitution Principle

**Objectif :** une classe enfant peut remplacer sa classe parent.

Le catalogue contient des podcasts interview et solo.

- `Podcast` définit le titre, l'animateur et la ligne de catalogue.
- `InterviewPodcast` et `SoloPodcast` sont deux types de podcast.
- `showPodcast()` accepte un objet `Podcast`.

La fonction affiche les deux types sans changer.

<!--
Nous abordons le principe LSP.
Une classe enfant doit garder le comportement de sa classe parent.
Nous allons tester cette règle avec une fonction unique.
-->

---

# LSP — LE TEST

```php
function showPodcast(Podcast $podcast): string
{
    return $podcast->getDirectoryLine();
}
```

La même fonction affiche un podcast interview et un podcast solo.
Chaque type garde le titre et le nom de l'animateur.

**À retenir :** une classe enfant doit respecter les règles de son parent.

Exemple : `03-lsp/example.php`

<!--
Cette diapositive présente le test de LSP.
La fonction accepte deux types différents grâce au même contrat.
Nous allons maintenant séparer les interfaces.
-->

---

# I — UNE INTERFACE UTILE

## ISP : Interface Segregation Principle

**Objectif :** ne pas obliger une classe à utiliser des méthodes inutiles.

Le catalogue sépare deux actions :

- `PodcastReader` permet de lire les podcasts.
- `PodcastWriter` permet d'en ajouter.

La page publique utilise seulement `PodcastReader`.
La partie admin peut aussi ajouter un podcast avec `PodcastWriter`.

<!--
Nous étudions maintenant le principe ISP.
Chaque classe utilise seulement les méthodes dont elle a besoin.
Voyons comment la page publique reçoit son lecteur.
-->

---

# ISP — LE TEST

```php
final class PublicPodcastPage
{
    public function __construct(
        private readonly PodcastReader $catalog
    ) {}
}
```

`PublicPodcastPage` reçoit un lecteur.
La page n'a pas besoin d'une fonction pour modifier les données.

**À retenir :** créer de petites interfaces selon les besoins.

Exemple : `04-isp/example.php`

<!--
Cette diapositive montre une interface limitée.
La page publique reçoit seulement les fonctions de lecture.
Nous passons au dernier principe, DIP.
-->

---

# D — DÉPENDRE D'UN CONTRAT

## DIP : Dependency Inversion Principle

**Objectif :** le service métier dépend d'une interface, pas d'un stockage précis.

- `AddPodcastToDirectory` utilise `PodcastRepository`.
- Le dépôt en mémoire respecte cette interface.
- Un dépôt de base de données peut aussi la respecter.

Le service n'a pas besoin de connaître le type de stockage.

<!--
Nous abordons le principe DIP.
Le service dépend d'une interface, pas d'un stockage précis.
Nous allons voir son test avec un dépôt en mémoire.
-->

---

# DIP — LE TEST

```php
$repository = new InMemoryPodcastRepository();
$addPodcast = new AddPodcastToDirectory($repository);

$addPodcast->add('PHP pour débuter', 'Ayoub');
```

Le service enregistre le podcast via le contrat.
On peut remplacer le dépôt sans réécrire le service.

**À retenir :** le service connaît l'interface, pas les détails du stockage.

Exemple : `05-dip/example.php`

<!--
Cette diapositive teste le principe DIP.
Le service utilise un contrat et non une classe de stockage.
Nous allons maintenant comparer les cinq principes.
-->

---

# LES PRINCIPES EN UN COUP D'ŒIL

| Principe | Question simple | Exemple |
| --- | --- | --- |
| SRP | La classe a-t-elle un seul rôle ? | Données et validation séparées |
| OCP | Peut-on ajouter une règle sans réécrire le moteur ? | Filtres de recherche |
| LSP | Le type enfant respecte-t-il le contrat ? | Podcast interview ou solo |
| ISP | L'interface contient-elle seulement les actions utiles ? | Lire séparé d'écrire |
| DIP | Le service dépend-il d'un contrat ? | Dépôt défini par interface |

<!--
Cette diapositive résume les cinq principes.
Chaque principe répond à une question simple sur le code.
Nous allons maintenant lancer les exemples PHP.
-->

---

# LANCER ET VÉRIFIER

Depuis la racine du dépôt, lancez un exemple :

```bash
php -d xdebug.mode=off Labs/lab-code-solid/01-srp/example.php
```

- Vérifiez aussi les dossiers `02-ocp` à `05-dip`.
- Chaque ligne `[OK]` indique un test réussi.
- `resultats.md` résume les vérifications des cinq exemples.

<!--
Cette diapositive explique comment lancer un test.
Chaque commande vérifie un principe SOLID.
Nous terminons avec les cinq règles à retenir.
-->

---

<!-- _class: summary -->

# À RETENIR

- **SRP :** séparer les responsabilités.
- **OCP :** permettre d'ajouter des règles.
- **LSP :** respecter le contrat parent.
- **ISP :** créer des interfaces utiles et petites.
- **DIP :** dépendre d'une interface.

Les exemples sont dans `Labs/lab-code-solid/`.

<!--
Nous terminons avec les cinq idées principales.
Séparez les rôles, ajoutez des règles et utilisez des contrats.
Gardez cette démarche pour vos futurs projets PHP.
-->
