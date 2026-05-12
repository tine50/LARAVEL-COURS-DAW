<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>


## Introduction rapide

Ce projet est une base Laravel pour pratiquer le **routage web**, les **contrôleurs**, les **vues Blade**, les **layouts** (structure commune des pages) et les **assets** (CSS, JS). Le fichier `routes/web.php` relie les URLs soit à des fonctions anonymes (closures), soit à des méthodes de contrôleurs dans `app/Http/Controllers/`.

Pour bien demarrer, executez ces commandes:

```bash
# Installation des dependances PHP
composer install

# Installation des dependances front (JS/CSS)
npm install

# Configuration Laravel
cp .env.example .env
php artisan key:generate

# Lancement du serveur
php artisan serve
```

Si vous utilisez **Vite** pour compiler les fichiers déclarés dans `vite.config.js` (`resources/css/app.css`, `resources/js/app.js`), lancez dans un second terminal :

```bash
npm run dev
```

Ensuite, ouvrez `http://127.0.0.1:8000` dans votre navigateur.

Exemples d’URLs à tester dans ce projet:

- routes en closure : `/`, `/salutation`, `/welcome`, `/students/1`, `/courses/list`, prefix `admin/…`
- contrôleur utilisateur : `/user/1`
- contrôleur photos : `/photos/popular`, `/photos` (resource — voir la section dédiée)

Pour lister toutes les routes enregistrées : `php artisan route:list`.

---

## Mini lecon : `web.php`, `controllers`, `views`, `layouts` et `assets`

### 1) Le role de `routes/web.php`

Le fichier `routes/web.php` declare les points d’entrée HTTP : pour chaque URL (méthode + chemin), Laravel sait quoi exécuter.

L’action peut être :

- une **closure** (fonction passée directement à `Route::get`, etc.) ;
- une **méthode de contrôleur** : `[NomController::class, 'nomMethode']`.

Exemples avec closures (toujours dans ce fichier) :

- `/salutation` → vue `resources/views/salutation.blade.php`
- `/welcome` → vue `welcome` avec des données (`title`, `teacher`)
- `/students/{id}` → vue `students.show` avec un tableau `student`

### 2) Pourquoi utiliser un contrôleur ?

Quand la logique grossit (plusieurs actions, réutilisation, tests), on déplace le code dans une classe sous `app/Http/Controllers/`. La route ne fait plus que **diriger** vers une méthode.

Syntaxe typique :

```php
Route::get('/user/{id}', [UserController::class, 'show']);
```

Cela appelle `UserController::show($id)`.

### 3) Exemple : `UserController`

Le contrôleur `app/Http/Controllers/UserController.php` expose une méthode `show` qui renvoie la vue `user.profile` avec un tableau `user` :

```php
public function show(string $id) {
    return view('user.profile', [
        'user' => [
            'id' => $id,
            'name' => "utilisateur $id",
            'email' => 'user'. $id . "@gmail.com"
        ]
    ]);
}
```

La vue correspondante est `resources/views/user/profile.blade.php` (affichage avec `{{ $user['id'] }}`, etc.).

### 4) Exemple : `PhotoController` et routes resource

Dans `routes/web.php` :

```php
Route::get('photos/popular', [PhotoController::class, 'popular']);
Route::resource('photos', PhotoController::class);
```

- **`photos/popular`** → méthode personnalisée `popular()` sur `PhotoController`.
- **`Route::resource('photos', PhotoController::class)`** enregistre en une fois les routes REST habituelles pour une ressource `photos` (liste, création, affichage d’un élément, édition, mise à jour, suppression). Les méthodes du contrôleur (`index`, `create`, `store`, `show`, etc.) sont prévues pour correspondre à ces routes ; vous pouvez les compléter au fur et à mesure du cours.

Pour voir les URLs exactes et les noms de routes : `php artisan route:list`.

### 5) Le role des views Blade

Une vue Blade est un fichier `.blade.php` dans `resources/views`.

- `view('salutation')` → `resources/views/salutation.blade.php`
- `view('students.show')` → `resources/views/students/show.blade.php`
- `view('user.profile')` → `resources/views/user/profile.blade.php`

Le point (`.`) remplace le slash (`/`) dans le nom de vue.

Données passées depuis la route ou le contrôleur :

```php
return view('welcome', [
    'title' => 'Bienvenue',
    'teacher' => 'Saliou'
]);
```

Dans la vue :

```blade
{{ $title }}
{{ $teacher }}
```

### 6) Parametres d’URL + affichage (closure)

Sur `/students/{id}`, l’`id` est récupéré dans la closure puis injecté dans les données envoyées à la vue :

```php
Route::get('/students/{id}', function(string $id) {
    return view('students.show', [
        'student' => [
            'id' => $id,
            'name' => 'Niass',
            'email' => 'niass@gmail.com'
        ]
    ]);
});
```

### 7) Layouts Blade : structure commune des pages

Pour éviter de répéter le même HTML (en-tête, pied de page, balises `<html>`) sur chaque page, Laravel utilise des **layouts** et des **vues enfants**.

Dans ce projet, le layout principal est **`resources/views/layouts/app.blade.php`**. Il définit la « coque » de la page :

- **`@yield('title')`** : zone où chaque page injecte son titre (avec une valeur par défaut possible : `@yield('title', 'Page layout')`).
- **`@yield('content')`** : zone où le contenu principal de la page est injecté.
- **`@include('partials.header')`** et **`@include('partials.footer')`** : inclusion de fragments réutilisables (`resources/views/partials/header.blade.php`, `footer.blade.php`).

Une page concrète **étend** ce layout et remplit les zones nommées avec **`@section`** :

```blade
@extends('layouts.app')

@section('title', 'Page profil')

@section('content')
    {{-- contenu spécifique à la page --}}
@endsection
```

Exemple réel : **`resources/views/user/profile.blade.php`** utilise `@extends('layouts.app')` et `@section('content')` pour n’écrire que le contenu du profil.

### 8) Assets : CSS, JS et dossier `public/`

Les fichiers **statiques** servis tels quels (images, CSS, JS déjà prêts) se placent en général sous **`public/`**. Le navigateur les demande avec une URL du type `/css/style.css`.

Dans Blade, la fonction **`asset('chemin/relatif/depuis/public')`** génère l’URL correcte, y compris si l’application est dans un sous-dossier :

```blade
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<script src="{{ asset('js/app.js') }}"></script>
```

C’est ce que fait le layout **`layouts/app.blade.php`** pour charger **`public/css/style.css`** et **`public/js/app.js`**.

**À distinguer :**

| Approche | Rôle |
|----------|------|
| **`asset('…')`** + fichiers dans **`public/`** | Fichiers statiques servis directement ; simple pour débuter ou pour des assets déjà compilés. |
| **Vite** (`vite.config.js`, `resources/css/app.css`, `resources/js/app.js`) | Compilation et rechargement à chaud en développement ; en production, `npm run build` produit des fichiers versionnés. Dans une vue, on utilise souvent **`@vite(['resources/css/app.css', 'resources/js/app.js'])`** dans le `<head>` quand on bascule sur cette chaîne. |

Ce projet contient les **deux** : le layout actuel pointe vers **`public/`** via `asset()`, et la config **Vite** est prête si vous voulez centraliser le front dans **`resources/css`** et **`resources/js`**.

### 9) A retenir

- **`web.php`** : déclaration des routes (closures et/ou contrôleurs).
- **Contrôleur** : classe qui regroupe la logique par ressource ou domaine (`UserController`, `PhotoController`, …).
- **`[Controller::class, 'methode']`** : liaison route → méthode.
- **`Route::resource`** : jeu de routes CRUD pour une ressource.
- **`view()`** : rendu d’une page Blade ; **`{{ }}`** : affichage des variables.
- **Layout** : `@extends`, `@section`, `@yield`, **`@include`** pour factoriser l’HTML.
- **Assets** : **`public/`** + **`asset()`** pour les URLs ; **Vite** pour compiler `resources/css` et `resources/js` si vous l’activez dans le layout.
- Chaîne typique : **requête HTTP → route → (contrôleur) → vue Blade (éventuellement layout) → réponse HTML**.
