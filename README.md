<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Introduction rapide

Ce projet est une base Laravel pour pratiquer le routage web et les vues Blade.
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

Ensuite, ouvrez `http://127.0.0.1:8000` dans votre navigateur et testez les routes comme `/salutation`, `/welcome` et `/students/1`.

## Mini lecon : `web.php` et les `views` dans Laravel

Dans Laravel, la route web relie une URL a une action. Cette action peut renvoyer:

- du texte simple (ex: `return 'Laravel';`)
- ou une vue Blade (ex: `return view('salutation');`)

### 1) Le role de `routes/web.php`

Le fichier `routes/web.php` sert a declarer les URLs de votre application.

Exemples presents dans le projet:

- `/salutation` renvoie la vue `resources/views/salutation.blade.php`
- `/welcome` renvoie la vue `resources/views/welcome.blade.php` avec des donnees
- `/students/{id}` renvoie la vue `resources/views/students/show.blade.php` avec un tableau `student`

### 2) Le role des views Blade

Une view Blade est un fichier `.blade.php` dans `resources/views`.

- `view('salutation')` cherche `resources/views/salutation.blade.php`
- `view('students.show')` cherche `resources/views/students/show.blade.php`

Le point (`.`) remplace le slash (`/`) dans le nom de vue.

### 3) Envoyer des donnees de la route vers la vue

Dans la route, vous passez un deuxieme argument a `view()`:

```php
return view('welcome', [
    'title' => 'Bienvenue',
    'teacher' => 'Saliou'
]);
```

Dans la vue Blade, vous affichez les donnees avec `{{ ... }}`:

```blade
{{ $title }}
{{ $teacher }}
```

### 4) Parametres d'URL + affichage

Pour `/students/{id}`, l'`id` est recupere dans la route puis injecte dans les donnees envoyees a la vue:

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

Puis la vue affiche:

```blade
<h2>{{ $student['id'] }}</h2>
<h2>{{ $student['name'] }}</h2>
<h2>{{ $student['email'] }}</h2>
```

### 5) A retenir

- `web.php` = declaration des routes (les points d'entree de votre app)
- `view()` = affichage d'une page
- Blade (`{{ }}`) = affichage securise des variables
- Route + View = base du flux HTTP dans Laravel

